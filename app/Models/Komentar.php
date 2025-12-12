<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'berita_id',
        'isi',
    ];

    // Relasi: Komentar dimiliki oleh satu User (Penulis Komentar)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Komentar dimiliki oleh satu Berita
    public function berita()
    {
        return $this->belongsTo(Berita::class);
    }
}