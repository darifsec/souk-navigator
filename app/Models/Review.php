<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    /** The user who wrote this review */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** The shop being reviewed */
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
