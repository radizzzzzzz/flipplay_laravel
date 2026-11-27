<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaController extends Controller
{
    /**
     * [CRUD: index] Mengambil daftar media dengan pagination & filter ?title= (HTTP 200 OK).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query();

        if ($request->filled('title')) {
            $query->where('title', 'LIKE', '%' . $request->query('title') . '%');
        }

        return MediaResource::collection($query->paginate(10));
    }

    /**
     * [CRUD: store] Menyimpan media baru menggunakan Form Request Validation, mengembalikan HTTP 201 Created.
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * [CRUD: show + Eager Loading] Menampilkan detail media beserta relasi users yang sudah di-load (HTTP 200 OK).
     */
    public function show(Media $medium): MediaResource
    {
        $medium->load('users');

        return new MediaResource($medium);
    }

    /**
     * [CRUD: update] Memperbarui data media tervalidasi via Route Model Binding (HTTP 200 OK).
     */
    public function update(StoreMediaRequest $request, Media $medium): MediaResource
    {
        $medium->update($request->validated());

        return new MediaResource($medium);
    }

    /**
     * [CRUD: destroy] Menghapus media dan mengembalikan pesan konfirmasi JSON (HTTP 200 OK).
     */
    public function destroy(Media $medium): JsonResponse
    {
        $medium->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus.',
        ], 200);
    }
}
