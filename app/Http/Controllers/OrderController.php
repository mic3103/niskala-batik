<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class OrderController extends Controller
{
    private const SHIPPING_SERVICES = [
        'JNE',
        'J&T Express',
        'SiCepat',
        'AnterAja',
        'Pos Indonesia',
        'TIKI',
        'Ninja Xpress',
    ];

    public function index(Request $request): View
    {
        $query = Order::with(['items.product', 'user'])->latest('createdAt');
        if ($request->user()->isAdmin()) {
            $orders = $query->paginate(12);
        } else {
            $orders = $query->where('userID', $request->user()->userID)->paginate(12);
        }

        return view('dashboard.orders', [
            'orders' => $orders,
            'shippingServices' => self::SHIPPING_SERVICES,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'orderStatus' => ['required', 'in:pending,processing,shipped,completed'],
            'paymentStatus' => ['required', 'in:unpaid,paid,expired'],
            'jasaKirim' => ['nullable', Rule::in(self::SHIPPING_SERVICES)],
            'kodeLacak' => ['nullable', 'string', 'max:70'],
        ]);

        if ($validated['paymentStatus'] === 'paid' && $order->paymentStatus !== 'paid') {
            $validated['paidConfirmed'] = now();
        }

        $order->update($validated);

        return redirect()->route('dashboard.orders.index')->with('status', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $paymentProofPath = $order->storedPaymentProofPath();
        $order->delete();

        if ($paymentProofPath !== null && ! Storage::disk('public')->delete($paymentProofPath)) {
            throw new RuntimeException('Transaksi berhasil dihapus, tetapi bukti pembayarannya gagal dihapus dari penyimpanan.');
        }

        return redirect()->route('dashboard.orders.index')->with('status', 'Transaksi berhasil dihapus.');
    }
}
