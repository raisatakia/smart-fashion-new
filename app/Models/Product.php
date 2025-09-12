<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'sale_price',
        'sku',
        'stock_quantity',
        'manage_stock',
        'in_stock',
        'weight',
        'images',
        'attributes',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'manage_stock' => 'boolean',
        'in_stock' => 'boolean',
        'images' => 'array',
        'attributes' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sku)) {
                $product->sku = 'SKU-' . strtoupper(Str::random(8));
            }
        });
        
        static::updating(function ($product) {
            if ($product->isDirty('name') && empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function getCurrentPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->sale_price && $this->sale_price < $this->price) {
            return round((($this->price - $this->sale_price) / $this->price) * 100);
        }
        return 0;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('in_stock', true);
    }

    /*
     * Normalized image URLs for frontend/backend rendering
     */
    public function getImagesUrlsAttribute(): array
    {
        $images = is_array($this->images) ? $this->images : [];
        $normalized = [];
        foreach ($images as $path) {
            if (!is_string($path) || $path === '') { continue; }
            $path = str_replace('\\\\', '/', $path);
            $path = str_replace('\\', '/', $path);
            // If the path is a bare filename (no slash), load from public/product per requirement
            if (!Str::contains($path, '/')) {
                $normalized[] = asset('product/' . $path);
                continue;
            }
            // If prefixed with public/, strip it
            if (Str::startsWith($path, 'public/')) { $path = substr($path, 7); }
            // If already absolute or root-relative, use as is
            if (Str::startsWith($path, ['http://','https://','/'])) { $normalized[] = $path; continue; }
            // Otherwise resolve via storage
            $normalized[] = Storage::url($path);
        }
        return $normalized;
    }

    public function getFirstImageUrlAttribute(): ?string
    {
        $list = $this->images_urls;
        return count($list) ? $list[0] : null;
    }
}
