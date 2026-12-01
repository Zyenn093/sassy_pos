<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;
    
    protected $table = 'tbl_product';
    protected $fillable = ['name','price','qty','description','img','cat_id','status','rating','rating_count','discount_percent','discount_expires_at','created_at','updated_at'];

    protected $casts = [
        'discount_expires_at' => 'datetime',
    ];

    /**
     * Get the active discounted price (or original price if no active discount).
     */
    public function getDiscountedPriceAttribute(): float
    {
        if ($this->discount_percent > 0) {
            if (!$this->discount_expires_at || $this->discount_expires_at->isFuture()) {
                return round($this->price * (1 - $this->discount_percent / 100), 2);
            }
        }
        return (float) $this->price;
    }

    /**
     * Whether the discount is currently active.
     */
    public function getHasActiveDiscountAttribute(): bool
    {
        return $this->discount_percent > 0
            && (!$this->discount_expires_at || $this->discount_expires_at->isFuture());
    }

    public function getImageUrlAttribute(): string
    {
        if (!empty($this->img)) {
            if (preg_match('/^https?:\/\//i', $this->img)) {
                return $this->img;
            }

            $path = str_starts_with($this->img, 'products/')
                ? $this->img
                : 'products/' . ltrim($this->img, '/');

            if (Storage::disk('public')->exists($path)) {
                return '/storage/' . $path;
            }
        }

        return asset('products/placeholder.svg');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'cat_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(ProductRating::class);
    }
}
