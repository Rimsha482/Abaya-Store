<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abaya extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'sale_price',
        'fabric',
        'color',
        'sizes',
        'image',
        'stock',
        'is_featured',
        'badge',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'stock' => 'integer',
    ];

    /**
     * Each abaya belongs to one category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Determine whether the abaya is actively on sale.
     */
    public function getIsOnSaleAttribute(): bool
    {
        return $this->sale_price !== null
            && (float) $this->sale_price > 0
            && (float) $this->sale_price < (float) $this->price;
    }

    /**
     * Effective unit price (sale price when discounted, otherwise regular price).
     */
    public function getEffectivePriceAttribute(): float
    {
        return $this->is_on_sale ? (float) $this->sale_price : (float) $this->price;
    }

    /**
     * Discount percentage rounded to nearest integer.
     */
    public function getDiscountPercentageAttribute(): int
    {
        if (!$this->is_on_sale || (float) $this->price <= 0) {
            return 0;
        }

        return (int) round((((float) $this->price - (float) $this->sale_price) / (float) $this->price) * 100);
    }

    /**
     * Return available sizes as a trimmed array.
     */
    public function getSizeListAttribute(): array
    {
        $sizes = array_filter(array_map('trim', explode(',', $this->sizes ?? '52, 54, 56')));
        return !empty($sizes) ? array_values($sizes) : ['Standard'];
    }
}
