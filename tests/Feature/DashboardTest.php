<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function makeDashboardUser(string $username, string $role, ?string $phoneNumber = null): User
{
    return User::create([
        'username' => $username,
        'phoneNumber' => $phoneNumber,
        'password' => 'password',
        'address' => 'Jakarta',
        'role' => $role,
    ]);
}

test('admin can access store analytics and manage products', function () {
    $admin = makeDashboardUser('admin-batik', 'admin', '081234567801');
    Storage::fake('public');

    $this->actingAs($admin)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('Dashboard Admin')
        ->assertSee('ANALISA PRODUK')
        ->assertSee('Kelola Produk')
        ->assertSee('Kelola Transaksi');

    $this->post(route('dashboard.products.store'), [
        'productName' => 'Batik Kawung',
        'image' => UploadedFile::fake()->createWithContent(
            'kawung.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lxsAAAAASUVORK5CYII='),
        ),
        'stock' => 8,
        'price' => 250000,
    ])->assertRedirect(route('dashboard.products.index'));

    $product = Product::firstOrFail();
    $this->assertSame('Batik Kawung', $product->productName);
    $this->assertStringContainsString('/storage/products/', $product->imgURL);
    $imagePath = substr(parse_url($product->imgURL, PHP_URL_PATH), strlen('/storage/'));
    Storage::disk('public')->assertExists($imagePath);

    $this->put(route('dashboard.products.update', $product), [
        'productName' => 'Batik Kawung Premium',
        'image' => UploadedFile::fake()->createWithContent(
            'kawung-premium.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lxsAAAAASUVORK5CYII='),
        ),
        'stock' => 5,
        'price' => 300000,
    ])->assertRedirect(route('dashboard.products.index'));

    $updatedProduct = $product->fresh();
    $this->assertSame('Batik Kawung Premium', $updatedProduct->productName);
    $updatedImagePath = substr(parse_url($updatedProduct->imgURL, PHP_URL_PATH), strlen('/storage/'));
    Storage::disk('public')->assertExists($updatedImagePath);

    $order = Order::create([
        'orderCode' => 'NB-ADMIN-001',
        'userID' => $admin->userID,
        'shippingAddress' => 'Jakarta',
        'phoneNumber' => $admin->phoneNumber,
        'totalAmount' => 300000,
        'paymentMethod' => 'qris',
        'paymentStatus' => 'unpaid',
        'orderStatus' => 'pending',
    ]);

    $this->travelTo('2026-12-16 10:11:12');
    $this->patch(route('dashboard.orders.update', $order), [
        'orderStatus' => 'processing',
        'paymentStatus' => 'paid',
        'jasaKirim' => 'JNE',
        'kodeLacak' => 'JNE-TRACK-123',
    ])->assertRedirect(route('dashboard.orders.index'));

    $updatedOrder = $order->fresh();
    expect($updatedOrder->paidConfirmed->toDateTimeString())->toBe('2026-12-16 10:11:12')
        ->and($updatedOrder->jasaKirim)->toBe('JNE')
        ->and($updatedOrder->kodeLacak)->toBe('JNE-TRACK-123');

    $this->get(route('dashboard.orders.index'))
        ->assertOk()
        ->assertSee('081234567801')
        ->assertSee('JNE')
        ->assertSee('JNE-TRACK-123')
        ->assertSee('16 Dec 2026, 17:11');
    $this->travelBack();

    OrderItem::create([
        'orderID' => $order->orderID,
        'productID' => $product->productID,
        'quantity' => 2,
        'price' => 150000,
        'subtotal' => 300000,
    ]);

    $this->get(route('dashboard.orders.index'))
        ->assertOk()
        ->assertSee('Batik Kawung Premium')
        ->assertSee('2 × Rp 150.000');

    $this->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('Batik Kawung Premium')
        ->assertSee('2 terjual')
        ->assertSee('Rp 300.000');
});

test('user can edit profile and only sees their own transactions', function () {
    $user = makeDashboardUser('pelanggan', 'user');
    $otherUser = makeDashboardUser('pelanggan-lain', 'user');
    $usersOrder = Order::create([
        'orderCode' => 'NB-USER-001',
        'userID' => $user->userID,
        'shippingAddress' => 'Jakarta',
        'totalAmount' => 125000,
        'paymentMethod' => 'qris',
        'paymentStatus' => 'unpaid',
        'orderStatus' => 'processing',
    ]);
    Order::create([
        'orderCode' => 'NB-OTHER-001',
        'userID' => $otherUser->userID,
        'shippingAddress' => 'Bandung',
        'totalAmount' => 90000,
        'paymentMethod' => 'qris',
        'paymentStatus' => 'paid',
        'orderStatus' => 'completed',
    ]);

    $this->actingAs($user)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('Dashboard Saya')
        ->assertDontSee('Kelola Produk')
        ->assertDontSee('Analisa Produk');

    $this->get(route('dashboard.orders.index'))
        ->assertOk()
        ->assertSee($usersOrder->orderCode)
        ->assertDontSee('NB-OTHER-001');

    $this->patch(route('dashboard.profile.update'), [
        'username' => 'pelanggan-baru',
        'address' => 'Yogyakarta',
        'password' => '',
        'password_confirmation' => '',
    ])->assertRedirect(route('dashboard.profile.edit'));

    $this->assertSame('Yogyakarta', $user->fresh()->address);

    $this->get(route('dashboard.products.index'))->assertForbidden();
    $this->patch(route('dashboard.orders.update', $usersOrder), [
        'orderStatus' => 'completed',
        'paymentStatus' => 'paid',
    ])->assertForbidden();
    $this->delete(route('dashboard.orders.destroy', $usersOrder))->assertForbidden();
});

test('admin product deletion removes its stored image', function () {
    $admin = makeDashboardUser('admin-delete-product', 'admin');
    Storage::fake('public');
    Storage::disk('public')->put('products/kawung.png', 'image');
    $product = Product::create([
        'imgURL' => Storage::disk('public')->url('products/kawung.png'),
        'productName' => 'Batik Kawung',
        'stock' => 4,
        'price' => 250000,
    ]);

    $this->actingAs($admin)
        ->delete(route('dashboard.products.destroy', $product))
        ->assertRedirect(route('dashboard.products.index'));

    $this->assertDatabaseMissing('product', ['productID' => $product->productID]);
    Storage::disk('public')->assertMissing('products/kawung.png');
});

test('admin transaction deletion removes its payment proof and order items', function () {
    $admin = makeDashboardUser('admin-delete-order', 'admin');
    $product = Product::create([
        'imgURL' => 'img/btk.png',
        'productName' => 'Batik Kawung',
        'stock' => 4,
        'price' => 250000,
    ]);
    Storage::fake('public');
    Storage::disk('public')->put('payment-proofs/payment.png', 'image');
    $order = Order::create([
        'orderCode' => 'NB-DELETE-001',
        'userID' => $admin->userID,
        'shippingAddress' => 'Jakarta',
        'totalAmount' => 250000,
        'paymentMethod' => 'qris',
        'paymentStatus' => 'unpaid',
        'orderStatus' => 'pending',
        'buktibayarURL' => Storage::disk('public')->url('payment-proofs/payment.png'),
    ]);
    $item = OrderItem::create([
        'orderID' => $order->orderID,
        'productID' => $product->productID,
        'quantity' => 1,
        'price' => 250000,
        'subtotal' => 250000,
    ]);

    $this->actingAs($admin)
        ->delete(route('dashboard.orders.destroy', $order))
        ->assertRedirect(route('dashboard.orders.index'));

    $this->assertDatabaseMissing('orders', ['orderID' => $order->orderID]);
    $this->assertDatabaseMissing('order_items', ['itemID' => $item->itemID]);
    Storage::disk('public')->assertMissing('payment-proofs/payment.png');
});
