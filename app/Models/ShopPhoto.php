<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'path',
        'is_cover',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    /** The shop this photo belongs to */
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    /** Full public URL for use in Blade views */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
