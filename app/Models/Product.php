<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const LOW_STOCK_THRESHOLD = 5;

    public const SORT_OPTIONS = [
        'latest' => 'Terbaru',
        'price_asc' => 'Harga Termurah',
        'price_desc' => 'Harga Termahal',
        'name_asc' => 'Nama A-Z',
    ];

    public const STOCK_OPTIONS = [
        '' => 'Semua Stok',
        'in_stock' => 'Stok Tersedia',
        'low_stock' => 'Stok Menipis (< 5)',
        'out_of_stock' => 'Stok Habis',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'original_price',
        'stock',
        'image',
        'specs',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'name' => 'string',
            'slug' => 'string',
            'description' => 'string',
            'price' => 'integer',
            'original_price' => 'integer',
            'stock' => 'integer',
            'image' => 'string',
            'specs' => 'array',
            'is_active' => 'boolean',
        ];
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
        return $this->hasMany(CartItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $categorySlug = trim((string) ($filters['category'] ?? ''));
        $minPrice = isset($filters['min_price']) && $filters['min_price'] !== '' ? (int) $filters['min_price'] : null;
        $maxPrice = isset($filters['max_price']) && $filters['max_price'] !== '' ? (int) $filters['max_price'] : null;
        $stockFilter = (string) ($filters['stock'] ?? '');
        $sort = (string) ($filters['sort'] ?? 'latest');

        $query->when($search !== '', function (Builder $q) use ($search): void {
            $q->where(function (Builder $sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        });

        $query->when($categorySlug !== '', function (Builder $q) use ($categorySlug): void {
            $q->whereHas('category', fn (Builder $cat) => $cat->where('slug', $categorySlug));
        });

        $query->when($minPrice !== null && $minPrice >= 0, function (Builder $q) use ($minPrice): void {
            $q->where('price', '>=', $minPrice);
        });

        $query->when($maxPrice !== null && $maxPrice > 0, function (Builder $q) use ($maxPrice): void {
            $q->where('price', '<=', $maxPrice);
        });

        match ($stockFilter) {
            'in_stock' => $query->where('stock', '>', 0),
            'low_stock' => $query->where('stock', '>', 0)->where('stock', '<', self::LOW_STOCK_THRESHOLD),
            'out_of_stock' => $query->where('stock', '=', 0),
            default => null,
        };

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        return $query;
    }

    public function formattedPrice(): string
    {
        return self::formatRupiah((int) $this->price);
    }

    public function formattedOriginalPrice(): ?string
    {
        if ($this->original_price === null || $this->original_price <= $this->price) {
            return null;
        }

        return self::formatRupiah((int) $this->original_price);
    }

    public function discountPercentage(): ?int
    {
        if ($this->original_price === null || $this->original_price <= $this->price || $this->original_price <= 0) {
            return null;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public function imageUrl(): string
    {
        if ($this->image !== null && $this->image !== '') {
            if (str_starts_with($this->image, 'images/') || str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return str_starts_with($this->image, 'http')
                    ? $this->image
                    : asset($this->image);
            }

            return asset('storage/'.ltrim($this->image, '/'));
        }

        return asset('images/product-placeholder.svg');
    }

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock < self::LOW_STOCK_THRESHOLD;
    }
}
