<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    /**
     * Menyimpan Komentar baru pada sebuah Berita (Protected Access).
     */
    public function store(Request $request, Berita $berita)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Anda harus login untuk berkomentar.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'isi' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal.', 'errors' => $validator->errors()], 422);
        }

        $komentar = $berita->komentars()->create([
            'user_id' => Auth::id(),
            'isi' => $request->isi,
        ]);

        // Muat relasi user untuk respons
        $komentar->load('user:id,name');

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan.',
            'komentar' => $komentar,
        ], 201);
    }
    
    // ... (Anda dapat menambahkan metode update dan destroy di sini, seperti yang ada di conversation sebelumnya)
}