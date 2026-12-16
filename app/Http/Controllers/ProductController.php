<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductController extends Controller
{
    public function catalog(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $cart = $request->session()->get('cart', []);
        $cartProducts = Product::whereIn('productID', array_keys($cart))->get()->keyBy('productID');
        $cartItems = collect($cart)->map(function (int $quantity, int|string $productId) use ($cartProducts): ?array {
            $product = $cartProducts->get($productId);

            if (! $product) {
                return null;
            }

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
            ];
        })->filter()->values();

        return view('product', [
            'products' => Product::query()
                ->when($search !== '', fn ($query) => $query->where('productName', 'like', "%{$search}%"))
                ->orderBy('productName')
                ->paginate(12)
                ->withQueryString(),
            'search' => $search,
            'cartItems' => $cartItems,
            'cartCount' => $cartItems->sum('quantity'),
            'cartTotal' => $cartItems->sum('subtotal'),
        ]);
    }

    public function index(): View
    {
        return view('dashboard.products', [
            'products' => Product::orderBy('productName')->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedProduct($request, true);
        $image = $validated['image'];
        unset($validated['image']);
        $validated['imgURL'] = $this->storeImage($image);

        Product::create($validated);

        return redirect()->route('dashboard.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validatedProduct($request);
        if (($validated['image'] ?? null) instanceof UploadedFile) {
            $validated['imgURL'] = $this->storeImage($validated['image']);
        }
        unset($validated['image']);

        $product->update($validated);

        return redirect()->route('dashboard.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $imagePath = $product->storedImagePath();
        $product->delete();

        if ($imagePath !== null && ! Storage::disk('public')->delete($imagePath)) {
            throw new RuntimeException('Produk berhasil dihapus, tetapi gambarnya gagal dihapus dari penyimpanan.');
        }

        return redirect()->route('dashboard.products.index')->with('status', 'Produk berhasil dihapus.');
    }

    /**
     * @return array{productName: string, stock: int, price: int, image?: UploadedFile|null}
     */
    private function validatedProduct(Request $request, bool $isNew = false): array
    {
        return $request->validate([
            'productName' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:1', 'max:9999999999'],
            'image' => [$isNew ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function storeImage(UploadedFile $image): string
    {
        $imagePath = $image->store('products', 'public');
        if (! is_string($imagePath)) {
            throw new RuntimeException('Gambar produk gagal disimpan.');
        }

        return Storage::disk('public')->url($imagePath);
    }
}
