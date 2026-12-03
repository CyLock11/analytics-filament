<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Analytic extends Model
{
    protected $fillable = [
        'event_key',
        'user_id',
        'session_id',
        'product_id',
        'order_id',
        'properties',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
            'occurred_at' => 'datetime',
        ];
    }

    public static function track(
        string $eventKey,
        ?Product $product = null,
        ?Order $order = null,
        array $properties = [],
    ): self {
        $request = request();

        return self::create([
            'event_key' => $eventKey,
            'user_id' => $request->user()?->id,
            'session_id' => $request->hasSession()
                ? hash('sha256', $request->session()->getId())
                : null,
            'product_id' => $product?->id,
            'order_id' => $order?->id,
            'properties' => $properties,
            'occurred_at' => now(),
        ]);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
