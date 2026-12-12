<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'abaya_id',
        'size',
        'customer_name',
        'phone',
        'address',
        'city',
        'total_amount',
        'shipping_fee',
        'payment_method',
        'notes',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
    ];

    /**
     * Customer user account (nullable for guest orders).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Primary abaya for single-item quick orders.
     */
    public function abaya()
    {
        return $this->belongsTo(Abaya::class);
    }

    /**
     * Line items for cart-based orders.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Human-friendly order reference.
     */
    public function getReferenceAttribute(): string
    {
        return $this->order_number ?: 'ALM-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
