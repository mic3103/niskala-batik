<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\QrisPayload;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    public function create(Request $request, QrisPayload $qrisPayload): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        if ($cart === []) {
            return redirect()->route('products.index')->withErrors(['cart' => 'Keranjang belanja masih kosong.']);
        }

        $cartData = $this->cartData($cart);
        if ($cartData === null || $this->hasInsufficientStock($cartData['items'])) {
            return redirect()->route('products.index')->withErrors(['cart' => 'Stok produk berubah. Periksa kembali keranjang Anda.']);
        }

        try {
            $payload = $qrisPayload->forAmount($cartData['total']);
        } catch (InvalidArgumentException $exception) {
            return redirect()->route('products.index')->withErrors(['cart' => $exception->getMessage()]);
        }

        $request->session()->put('checkout_total', $cartData['total']);
        $qrCode = QrCode::create($payload)->setSize(300)->setMargin(12);
        $qrImage = (new SvgWriter)->write($qrCode)->getDataUri();

        return view('checkout', [
            'cartItems' => $cartData['items'],
            'total' => $cartData['total'],
            'qrisPayload' => $payload,
            'qrImage' => $qrImage,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shippingAddress' => ['required', 'string', 'max:10000'],
            'paid_confirmation' => ['accepted'],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $cart = $request->session()->get('cart', []);
        if ($cart === []) {
            return redirect()->route('products.index')->withErrors(['cart' => 'Keranjang belanja masih kosong.']);
        }

        $paymentProofPath = $validated['payment_proof']->store('payment-proofs', 'public');
        if (! is_string($paymentProofPath)) {
            throw new RuntimeException('Bukti pembayaran gagal disimpan.');
        }

        try {
            $order = DB::transaction(function () use ($request, $cart, $validated, $paymentProofPath): Order {
                $cartData = $this->cartData($cart, true);
                if ($cartData === null || $this->hasInsufficientStock($cartData['items'])) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok produk berubah. Periksa kembali keranjang Anda.',
                    ]);
                }

                if ((int) $request->session()->get('checkout_total', -1) !== $cartData['total']) {
                    throw ValidationException::withMessages([
                        'cart' => 'Total belanja berubah. Muat ulang halaman pembayaran dan pindai QRIS yang baru.',
                    ]);
                }

                $order = Order::create([
                    'orderCode' => 'NB-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                    'userID' => $request->user()->userID,
                    'shippingAddress' => $validated['shippingAddress'],
                    'phoneNumber' => $request->user()->phoneNumber,
                    'totalAmount' => $cartData['total'],
                    'paymentMethod' => 'qris',
                    'paymentStatus' => 'unpaid',
                    'orderStatus' => 'pending',
                    'buktibayarURL' => Storage::disk('public')->url($paymentProofPath),
                ]);

                foreach ($cartData['items'] as $item) {
                    OrderItem::create([
                        'orderID' => $order->orderID,
                        'productID' => $item['product']->productID,
                        'quantity' => $item['quantity'],
                        'price' => $item['product']->price,
                        'subtotal' => $item['subtotal'],
                    ]);
                    $item['product']->decrement('stock', $item['quantity']);
                }

                return $order;
            });
        } catch (Throwable $exception) {
            if (! Storage::disk('public')->delete($paymentProofPath)) {
                report(new RuntimeException('Bukti pembayaran yatim gagal dihapus setelah checkout dibatalkan.', 0, $exception));
            }

            throw $exception;
        }

        $request->session()->forget(['cart', 'checkout_total']);

        return redirect()->route('dashboard.orders.index')
            ->with('status', "Pesanan {$order->orderCode} dikirim. Pembayaran menunggu verifikasi admin.");
    }

    /**
     * @param  array<int|string, int>  $cart
     * @return array{items: list<array{product: Product, quantity: int, subtotal: int}>, total: int}|null
     */
    private function cartData(array $cart, bool $lock = false): ?array
    {
        $query = Product::whereIn('productID', array_keys($cart));
        if ($lock) {
            $query->lockForUpdate();
        }
        $products = $query->get()->keyBy('productID');
        if ($products->count() !== count($cart)) {
            return null;
        }

        $items = [];
        $total = 0;
        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);
            if (! $product || ! is_int($quantity) || $quantity < 1) {
                return null;
            }

            $subtotal = (int) $product->price * $quantity;
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return ['items' => $items, 'total' => $total];
    }

    /**
     * @param  list<array{product: Product, quantity: int, subtotal: int}>  $items
     */
    private function hasInsufficientStock(array $items): bool
    {
        foreach ($items as $item) {
            if ($item['product']->stock < $item['quantity']) {
                return true;
            }
        }

        return false;
    }
}
