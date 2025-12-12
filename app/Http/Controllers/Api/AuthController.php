<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Tambahkan ini jika menggunakan transaksi

class AuthController extends Controller
{
    /**
     * Mendaftarkan Pengguna Baru.
     */
    public function register(Request $request)
    {
        // 1. Validasi
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // 2. Buat User
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // 3. Buat Token Passport
            $token = $user->createToken('AuthToken')->accessToken;

            // 4. Beri Respons Sukses
            return response()->json([
                'message' => 'Pendaftaran berhasil!',
                'user' => $user->only(['id', 'name', 'email']), // Kirim data user yang aman
                'token' => $token,
            ], 201);

        } catch (\Exception $e) {
             // 5. Tangani Error Server
             return response()->json(['message' => 'Gagal mendaftar. Terjadi kesalahan server.', 'error_detail' => $e->getMessage()], 500);
        }
    }

    /**
     * Login Pengguna dan Mengembalikan Token Akses.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Hapus token lama untuk keamanan (opsional)
            $user->tokens->each(function($token) {
                $token->delete();
            });

            // Buat token baru
            $token = $user->createToken('AuthToken')->accessToken;

            return response()->json([
                'message' => 'Login berhasil.',
                'user' => $user->only(['id', 'name', 'email']),
                'token' => $token,
            ], 200);
        } else {
            return response()->json(['message' => 'Email atau Password salah.'], 401);
        }
    }

    /**
     * Mengambil Detail Pengguna yang Sedang Login. (Membutuhkan Token)
     */
    public function user(Request $request)
    {
        return response()->json($request->user()->only(['id', 'name', 'email']));
    }

    /**
     * Logout Pengguna (Mencabut Token). (Membutuhkan Token)
     */
    public function logout(Request $request)
    {
        // Mencabut token yang sedang digunakan
        $request->user()->token()->revoke();

        return response()->json(['message' => 'Berhasil logout.'], 200);
    }
}