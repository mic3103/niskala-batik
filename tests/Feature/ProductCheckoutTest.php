<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function makeStoreCustomer(): User
{
    return User::create([
        'username' => 'store-customer',
        'phoneNumber' => '081234567890',
        'password' => 'password',
        'address' => 'Depok',
        'role' => 'user',
    ]);
}

function makeStoreProduct(string $name = 'Batik Kawung', int $price = 250000, int $stock = 10): Product
{
    return Product::create([
        'imgURL' => 'img/btk.png',
        'productName' => $name,
        'stock' => $stock,
        'price' => $price,
    ]);
}

test('catalog search and cart use the product catalog and current stock', function () {
    $product = makeStoreProduct();
    makeStoreProduct('Batik Parang');

    $this->get(route('products.index', ['q' => 'Kawung']))
        ->assertOk()
        ->assertSee('Batik Kawung')
        ->assertDontSee('Batik Parang');

    $this->post(route('cart.items.store', $product), ['quantity' => 2])
        ->assertRedirect(route('products.index'))
        ->assertSessionHas('cart', [$product->productID => 2]);

    $this->put(route('cart.items.update', $product), ['quantity' => 3])
        ->assertSessionHas('cart', [$product->productID => 3]);

    $this->delete(route('cart.items.destroy', $product))
        ->assertSessionHas('cart', []);
});

test('checkout builds an amount-specific QRIS and records payment confirmation for admin review', function () {
    $user = makeStoreCustomer();
    $product = makeStoreProduct(price: 250000);
    Storage::fake('public');

    $this->actingAs($user)->withSession(['cart' => [$product->productID => 2]]);
    $this->get(route('checkout.create'))
        ->assertOk()
        ->assertViewHas('qrisPayload', function (string $payload): bool {
            return str_contains($payload, '010212')
                && str_contains($payload, '5409500000.00')
                && substr($payload, -8, 4) === '6304'
                && substr($payload, -4) === calculateQrisCrc(substr($payload, 0, -4));
        })
        ->assertViewHas('qrImage', fn (string $image): bool => str_starts_with($image, 'data:image/svg+xml;base64,'));

    $response = $this->post(route('checkout.store'), [
        'shippingAddress' => 'Jalan Batik No. 8, Depok',
        'paid_confirmation' => '1',
        'payment_proof' => UploadedFile::fake()->createWithContent(
            'payment.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lxsAAAAASUVORK5CYII='),
        ),
    ])->assertRedirect(route('dashboard.orders.index'));

    $order = Order::firstOrFail();
    expect($order->paymentMethod)->toBe('qris')
        ->and($order->paymentStatus)->toBe('unpaid')
        ->and($order->orderStatus)->toBe('pending')
        ->and($order->paidConfirmed)->toBeNull()
        ->and($order->phoneNumber)->toBe('081234567890')
        ->and($order->totalAmount)->toBe(500000)
        ->and($order->buktibayarURL)->toContain('/storage/payment-proofs/');

    $proofPath = substr(parse_url($order->buktibayarURL, PHP_URL_PATH), strlen('/storage/'));
    Storage::disk('public')->assertExists($proofPath);
    $this->assertDatabaseHas('orders', ['orderID' => $order->orderID, 'buktibayarURL' => $order->buktibayarURL]);

    expect(OrderItem::where('orderID', $order->orderID)->value('quantity'))->toBe(2)
        ->and($product->fresh()->stock)->toBe(8);
    $this->get(route('products.index'))->assertViewHas('cartCount', 0);
    $this->get(route('dashboard.orders.index'))
        ->assertOk()
        ->assertSee('Batik Kawung')
        ->assertSee('2 × Rp 250.000')
        ->assertSee('081234567890')
        ->assertSee('Menunggu verifikasi')
        ->assertSee('Lihat bukti pembayaran');
});

test('checkout requires a payment confirmation checkbox', function () {
    $user = makeStoreCustomer();
    $product = makeStoreProduct();

    $this->actingAs($user)->withSession(['cart' => [$product->productID => 1]]);
    $this->get(route('checkout.create'))->assertOk();
    $this->post(route('checkout.store'), [
        'shippingAddress' => 'Depok',
        'payment_proof' => UploadedFile::fake()->createWithContent(
            'payment.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lxsAAAAASUVORK5CYII='),
        ),
    ])->assertSessionHasErrors('paid_confirmation');

    $this->assertDatabaseCount('orders', 0);
});

test('checkout requires a payment proof image', function () {
    $user = makeStoreCustomer();
    $product = makeStoreProduct();
    Storage::fake('public');

    $this->actingAs($user)->withSession(['cart' => [$product->productID => 1]]);
    $this->get(route('checkout.create'))->assertOk();

    $this->post(route('checkout.store'), [
        'shippingAddress' => 'Depok',
        'paid_confirmation' => '1',
    ])->assertSessionHasErrors('payment_proof');

    $this->assertDatabaseCount('orders', 0);
});

test('checkout rejects a non-image payment proof', function () {
    $user = makeStoreCustomer();
    $product = makeStoreProduct();
    Storage::fake('public');

    $this->actingAs($user)->withSession(['cart' => [$product->productID => 1]]);
    $this->get(route('checkout.create'))->assertOk();

    $this->post(route('checkout.store'), [
        'shippingAddress' => 'Depok',
        'paid_confirmation' => '1',
        'payment_proof' => UploadedFile::fake()->create('payment.txt', 1, 'text/plain'),
    ])->assertSessionHasErrors('payment_proof');

    $this->assertDatabaseCount('orders', 0);
});

test('checkout removes the uploaded proof when stock changed before order creation', function () {
    $user = makeStoreCustomer();
    $product = makeStoreProduct(stock: 1);
    Storage::fake('public');

    $this->actingAs($user)->withSession(['cart' => [$product->productID => 1]]);
    $this->get(route('checkout.create'))->assertOk();
    $product->update(['stock' => 0]);

    $this->post(route('checkout.store'), [
        'shippingAddress' => 'Depok',
        'paid_confirmation' => '1',
        'payment_proof' => UploadedFile::fake()->createWithContent(
            'payment.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lxsAAAAASUVORK5CYII='),
        ),
    ])->assertSessionHasErrors('cart');

    $this->assertDatabaseCount('orders', 0);
    expect(Storage::disk('public')->allFiles('payment-proofs'))->toBe([]);
});

test('checkout requires an authenticated customer', function () {
    $this->get(route('checkout.create'))
        ->assertRedirect(route('login'));
});

function calculateQrisCrc(string $value): string
{
    $crc = 0xFFFF;
    for ($index = 0; $index < strlen($value); $index++) {
        $crc ^= ord($value[$index]) << 8;
        for ($bit = 0; $bit < 8; $bit++) {
            $crc = ($crc & 0x8000) !== 0 ? (($crc << 1) ^ 0x1021) : ($crc << 1);
            $crc &= 0xFFFF;
        }
    }

    return sprintf('%04X', $crc);
}
