<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'bio',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    /** The user account this vendor profile belongs to */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** A vendor can own many shops */
    public function shops()
    {
        return $this->hasMany(Shop::class);
    }
}
