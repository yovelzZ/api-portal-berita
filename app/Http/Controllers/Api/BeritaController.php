<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BeritaController extends Controller
{
    /**
     * Menampilkan daftar semua berita (Public Access).
     */
    public function index()
    {
        // Ambil berita terbaru, urutkan berdasarkan waktu buat, dan muat relasi user (penulis)
        $beritas = Berita::with(['user:id,name'])->latest()->get();

        return response()->json($beritas, 200);
    }

    /**
     * Menyimpan Berita baru (Protected Access: Membutuhkan Token).
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'gambar' => 'nullable|url', // Opsional
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal.', 'errors' => $validator->errors()], 422);
        }

        $berita = Berita::create([
            'user_id' => auth()->id(), // ID pengguna yang sedang login
            'judul' => $request->judul,
            'konten' => $request->konten,
            'gambar' => $request->gambar ?? null,
        ]);

        return response()->json([
            'message' => 'Berita berhasil diterbitkan.',
            'berita' => $berita->load('user:id,name'),
        ], 201);
    }

    /**
     * Menampilkan detail satu berita (Public Access).
     */
    public function show(Berita $berita)
    {
        // Muat relasi user (penulis) dan komentars (beserta user yang membuat komentar)
        $berita->load('user:id,name', 'komentars.user:id,name');

        return response()->json($berita, 200);
    }

    // Metode update dan destroy dapat ditambahkan di sini (disarankan menggunakan Policy untuk otorisasi)
}