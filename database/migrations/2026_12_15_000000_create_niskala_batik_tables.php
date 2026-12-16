<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acc', function (Blueprint $table) {
            $table->increments('userID');
            $table->string('username', 15)->unique();
            $table->string('phoneNumber', 40)->nullable()->unique('uq_acc_phoneNumber');
            $table->string('password');
            $table->longText('address');
            $table->string('role', 20)->nullable();
        });

        Schema::create('product', function (Blueprint $table) {
            $table->increments('productID');
            $table->longText('imgURL');
            $table->string('productName', 100);
            $table->integer('stock');
            $table->unsignedBigInteger('price');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('orderID');
            $table->string('orderCode', 30)->unique();
            $table->unsignedInteger('userID');
            $table->longText('shippingAddress');
            $table->unsignedBigInteger('totalAmount');
            $table->string('paymentMethod', 20)->default('qris');
            $table->string('paymentStatus', 20)->default('unpaid');
            $table->string('orderStatus', 20)->default('pending');
            $table->dateTime('paidConfirmed')->nullable();
            $table->timestamp('createdAt')->useCurrent();
            $table->string('buktibayarURL')->nullable();
            $table->string('phoneNumber', 40)->nullable();
            $table->string('jasaKirim', 30)->nullable();
            $table->string('kodeLacak', 70)->nullable();

            $table->foreign('userID')->references('userID')->on('acc')->cascadeOnDelete();
            $table->foreign('phoneNumber', 'fk_orders_acc_phoneNumber')
                ->references('phoneNumber')
                ->on('acc')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('itemID');
            $table->unsignedInteger('orderID');
            $table->unsignedInteger('productID');
            $table->integer('quantity');
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('subtotal');

            $table->foreign('orderID')->references('orderID')->on('orders')->cascadeOnDelete();
            $table->foreign('productID')->references('productID')->on('product')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('product');
        Schema::dropIfExists('acc');
    }
};
