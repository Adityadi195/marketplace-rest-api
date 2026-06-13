<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk dengan filter dan sorting.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['seller', 'category']);

        // Filter berdasarkan pencarian judul
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan harga minimum & maksimum
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Pengaturan Sorting
        $allowedSorts = ['rating', 'price', 'download_count', 'created_at'];
        $sortBy = in_array($request->sort_by, $allowedSorts) ? $request->sort_by : 'created_at';
        $order = $request->order === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $order);

        $products = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diambil.',
            'data'    => ProductResource::collection($products),
        ]);
    }

    /**
     * Menampilkan detail produk tunggal berdasarkan ID.
     */
    public function show($id): JsonResponse
    {
        $product = Product::query()->where('id', $id)->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => "Produk dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        $product->load(['seller', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data'    => new ProductResource($product),
        ]);
    }

    /**
     * Membuat produk baru.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());
        $product->load(['seller', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan.',
            'data'    => new ProductResource($product),
        ], 201);
    }

    /**
     * Memperbarui data produk berdasarkan ID (Hanya Owner/Seller).
     */
    public function update(UpdateProductRequest $request, $id): JsonResponse
    {
        $product = Product::query()->where('id', $id)->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => "Gagal memperbarui! Produk dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        // Validasi Hak Akses Owner
        if ((int) $request->seller_id !== (int) $product->seller_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah data ini.',
            ], 403);
        }

        $product->update($request->validated());
        $product->load(['seller', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui.',
            'data'    => new ProductResource($product),
        ]);
    }

    /**
     * Menghapus produk berdasarkan ID (Hanya Owner/Seller).
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $product = Product::query()->where('id', $id)->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => "Gagal menghapus! Produk dengan ID {$id} tidak ditemukan.",
            ], 404);
        }
        
        $product->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus.',
        ]);
    }
}