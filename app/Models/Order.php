<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'number',
    'customer_name',
    'customer_email',
    'shipping_address',
    'total_cents',
    'status',
])]
class Order extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'total_cents' => 'integer',
            'status' => OrderStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function formattedTotal(): string
    {
        return Money::format($this->total_cents);
    }

    public function canBeViewedBy(?User $user): bool
    {
        return $user !== null
            && ($user->is_admin || $this->user_id === $user->id);
    }
}
