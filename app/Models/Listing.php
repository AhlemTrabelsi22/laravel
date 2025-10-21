<?php

namespace App\Models;

use App\Enums\ListingType;
use App\Enums\ListingCondition;
use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Listing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id','category_id','title','slug','description',
        'type','condition','price','status','city','cover_image'
    ];

    protected $casts = [
        'price' => 'integer',
        'type' => ListingType::class,
        'condition' => ListingCondition::class,
        'status' => ListingStatus::class,
    ];

    // Use slug in URLs like /listings/{slug}
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Listing $l) {
            if (!$l->slug || $l->isDirty('title')) {
                do {
                    $slug = Str::slug($l->title) . '-' . Str::lower(Str::random(6));
                } while (Listing::where('slug', $slug)->where('id', '!=', $l->id ?? 0)->exists());
                $l->slug = $slug;
            }
        });
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ListingComment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(ListingReaction::class);
    }

    // Query Scopes
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $search ? $query->where('title', 'like', "%$search%") : $query;
    }

    public function scopeType(Builder $query, $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function scopeCondition(Builder $query, $condition): Builder
    {
        return $condition ? $query->where('condition', $condition) : $query;
    }

    public function scopeStatus(Builder $query, $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeCategory(Builder $query, $categoryId): Builder
    {
        return $categoryId ? $query->where('category_id', $categoryId) : $query;
    }

    public function scopeCity(Builder $query, ?string $city): Builder
    {
        return $city ? $query->where('city', $city) : $query;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ListingStatus::ACTIVE);
    }

    // Accessors
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        
        // Generate a unique placeholder based on listing title
        return 'https://placehold.co/600x400/e2e8f0/64748b?text=' . urlencode($this->title);
    }

    public function getShortDescriptionAttribute(): string
    {
        return Str::limit(strip_tags($this->description), 160);
    }

    // Helper methods
    public function commentsCount(): int
    {
        return $this->comments()->count();
    }

    public function reactionsCount(): int
    {
        return $this->reactions()->count();
    }

    public function hasReactionFrom(?int $userId): bool
    {
        if (!$userId) return false;
        return $this->reactions()->where('user_id', $userId)->exists();
    }

    /**
     * Check if this listing is free (type is FREE)
     */
    public function isFree(): bool
    {
        $typeValue = is_object($this->type) ? $this->type->value : $this->type;
        return $typeValue === 'free';
    }
}
