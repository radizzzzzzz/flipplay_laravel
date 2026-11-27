<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * [Custom Action + Eager Loading] Menampilkan koleksi media milik user (HTTP 200 OK).
     */
    public function getCollection(User $user): UserResource
    {
        $user->load('media');

        return new UserResource($user);
    }

    /**
     * [Custom Action: attach relasi] Menambahkan media ke koleksi user.
     * Mengembalikan HTTP 409 Conflict jika duplikat, atau HTTP 201 Created jika berhasil.
     */
    public function addToCollection(Request $request, User $user): JsonResponse
    {
        // Validasi input media_id (otomatis 422 jika gagal)
        $validated = $request->validate([
            'media_id' => ['required', 'exists:media,id'],
        ], [
            'media_id.required' => 'ID media wajib diisi.',
            'media_id.exists' => 'Media tidak ditemukan.',
        ]);

        // Cek duplikasi relasi di tabel pivot media_user
        if ($user->media()->where('media_id', $validated['media_id'])->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna.',
            ], 409);
        }

        // Attach relasi ke tabel pivot media_user
        $user->media()->attach($validated['media_id']);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna.',
        ], 201);
    }

    /**
     * [Custom Action: detach relasi] Menghapus media dari koleksi user.
     * Mengembalikan HTTP 404 Not Found jika media tidak ada di koleksi, atau HTTP 200 OK jika berhasil.
     */
    public function removeFromCollection(User $user, Media $media): JsonResponse
    {
        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan dalam koleksi pengguna.',
            ], 404);
        }

        // Detach relasi dari tabel pivot media_user
        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ], 200);
    }
}
