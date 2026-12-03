<?php

namespace App\Models;

use App\Enums\AnalyticKey;
use Database\Factories\AnalyticFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'key',
    'user_id',
    'product_id',
    'order_id',
    'session_id',
    'ip_address',
    'user_agent',
    'url',
    'metadata',
])]
class Analytic extends Model
{
    /** @use HasFactory<AnalyticFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function keyEnum(): ?AnalyticKey
    {
        return AnalyticKey::tryFrom($this->key);
    }

    public function keyLabel(): string
    {
        return $this->keyEnum()?->getLabel() ?? $this->key;
    }
}
