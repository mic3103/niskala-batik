<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $primaryKey = 'itemID';

    public $timestamps = false;

    protected $fillable = ['orderID', 'productID', 'quantity', 'price', 'subtotal'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'productID', 'productID');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'orderID', 'orderID');
    }
}
