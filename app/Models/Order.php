<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $table = 'orders';

    protected $primaryKey = 'orderID';

    protected $fillable = [
        'orderCode',
        'userID',
        'shippingAddress',
        'phoneNumber',
        'totalAmount',
        'paymentMethod',
        'paymentStatus',
        'orderStatus',
        'paidConfirmed',
        'createdAt',
        'buktibayarURL',
        'jasaKirim',
        'kodeLacak',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'paidConfirmed' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'orderID';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'orderID', 'orderID');
    }

    public function storedPaymentProofPath(): ?string
    {
        if (! $this->buktibayarURL) {
            return null;
        }

        $proofUrlPath = parse_url($this->buktibayarURL, PHP_URL_PATH);
        $diskUrlPath = parse_url(Storage::disk('public')->url(''), PHP_URL_PATH);
        $prefix = rtrim(is_string($diskUrlPath) ? $diskUrlPath : '', '/').'/payment-proofs/';

        if (! is_string($proofUrlPath) || ! Str::startsWith($proofUrlPath, $prefix)) {
            return null;
        }

        $filename = substr($proofUrlPath, strlen($prefix));
        if ($filename === '' || str_contains($filename, '..') || str_contains($filename, '\\')) {
            return null;
        }

        return 'payment-proofs/'.$filename;
    }
}
