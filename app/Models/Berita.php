<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'judul',
        'konten',
        'gambar',
    ];

    // --- RELASI MODEL ---

    /**
     * Berita dimiliki oleh satu User (penulis).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Berita memiliki banyak Komentar.
     */
    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }
}