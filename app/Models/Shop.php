<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'name',
        'description',
        'phone',
        'stall_number',
        'status',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    /** The vendor who owns this shop */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /** The category this shop belongs to */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** All photos for this shop */
    public function photos()
    {
        return $this->hasMany(ShopPhoto::class);
    }

    /** The single cover photo */
    public function coverPhoto()
    {
        return $this->hasOne(ShopPhoto::class)->where('is_cover', true);
    }

    /** All reviews for this shop */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    /** Average rating rounded to 1 decimal */
    public function getAverageRatingAttribute(): float|null
    {
        return $this->reviews()->avg('rating')
            ? round($this->reviews()->avg('rating'), 1)
            : null;
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    /** Only return active shops */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
