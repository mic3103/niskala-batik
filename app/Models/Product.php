<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $table = 'product';

    protected $primaryKey = 'productID';

    public $timestamps = false;

    protected $fillable = ['imgURL', 'productName', 'stock', 'price'];

    public function getRouteKeyName(): string
    {
        return 'productID';
    }

    public function imageUrl(): string
    {
        if (Str::startsWith($this->imgURL, ['http://', 'https://', '//'])) {
            return $this->imgURL;
        }

        return asset(ltrim($this->imgURL, '/'));
    }

    public function storedImagePath(): ?string
    {
        $imageUrlPath = parse_url($this->imgURL, PHP_URL_PATH);
        $diskUrlPath = parse_url(Storage::disk('public')->url(''), PHP_URL_PATH);
        $prefix = rtrim(is_string($diskUrlPath) ? $diskUrlPath : '', '/').'/products/';

        if (! is_string($imageUrlPath) || ! Str::startsWith($imageUrlPath, $prefix)) {
            return null;
        }

        $filename = substr($imageUrlPath, strlen($prefix));
        if ($filename === '' || str_contains($filename, '..') || str_contains($filename, '\\')) {
            return null;
        }

        return 'products/'.$filename;
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'productID', 'productID');
    }
}
