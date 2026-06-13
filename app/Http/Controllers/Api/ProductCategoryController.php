<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\ProductCategoryResource;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;

class ProductCategoryController extends Controller
{
    /**
     * Menampilkan daftar semua kategori beserta jumlah produk di dalamnya.
     */
    public function index(): JsonResponse
    {
        $categories = ProductCategory::withCount('products')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data kategori berhasil diambil.',
            'data'    => ProductCategoryResource::collection($categories),
        ]);
    }

    /**
     * Menampilkan detail kategori berdasarkan ID beserta daftar produknya.
     */
    public function show($id): JsonResponse
    {
        // Cari data kategori menggunakan query builder yang aman untuk editor
        $category = ProductCategory::query()->where('id', $id)->first();

        // Validasi jika ID tidak ditemukan
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => "Kategori dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        $category->load(['products.seller']);

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori berhasil diambil.',
            'data'    => new ProductCategoryResource($category),
        ]);
    }

    /**
     * Membuat kategori baru.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = ProductCategory::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan.',
            'data'    => new ProductCategoryResource($category),
        ], 201);
    }

    /**
     * Memperbarui nama/data kategori berdasarkan ID.
     */
    public function update(UpdateCategoryRequest $request, $id): JsonResponse
    {
        $category = ProductCategory::query()->where('id', $id)->first();

        // Validasi jika ID tidak ditemukan
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => "Gagal memperbarui! Kategori dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        $category->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui.',
            'data'    => new ProductCategoryResource($category),
        ]);
    }

    /**
     * Menghapus kategori berdasarkan ID (dengan proteksi relasi produk).
     */
    public function destroy($id): JsonResponse
    {
        $category = ProductCategory::query()->where('id', $id)->first();

        // Validasi jika ID tidak ditemukan
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => "Gagal menghapus! Kategori dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        $category->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus.',
        ]);
    }
}