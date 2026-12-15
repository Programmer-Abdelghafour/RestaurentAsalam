<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Dish extends Model
{
    use HasFactory;

    public const BUNDLED_IMAGE_PREFIX = 'images/';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_featured',
        'is_available',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
            'position' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Dish $dish) {
            if (blank($dish->slug) || $dish->isDirty('name')) {
                $dish->slug = static::uniqueSlug($dish->name, $dish->id);
            }
        });

        static::deleted(fn (Dish $dish) => $dish->deleteStoredImage());
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'plat';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('name');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (blank($this->image)) {
                return asset('images/site/gallery-1.jpg');
            }

            return Str::startsWith($this->image, self::BUNDLED_IMAGE_PREFIX)
                ? asset($this->image)
                : Storage::disk('public')->url($this->image);
        });
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn () => number_format((float) $this->price, 0, ',', ' ').' MAD');
    }

    public function hasUploadedImage(): bool
    {
        return filled($this->image) && ! Str::startsWith($this->image, self::BUNDLED_IMAGE_PREFIX);
    }

    public function deleteStoredImage(): void
    {
        if ($this->hasUploadedImage()) {
            Storage::disk('public')->delete($this->image);
        }
    }
}
