<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan semua data produk
     * Endpoint ini digunakan untuk mengambil seluruh data produk.
     */
    public function index()
    {
        return response()->json(Product::all());
    }

    /**
     * Menampilkan detail satu produk
     * Endpoint ini digunakan untuk mengambil data produk berdasarkan ID.
     */
    public function show($id)
    {
        return response()->json(Product::findOrFail($id));
    }

    /**
     * Menambahkan produk baru
     * Endpoint ini digunakan untuk menyimpan data produk ke database.
     */
    public function store(Request $request)
    {
        $product = Product::create($request->all());

        return response()->json([
            'message' => 'Produk berhasil ditambah',
            'data' => $product
        ], 201);
    }

    /**
     * Mengupdate data produk
     * Endpoint ini digunakan untuk memperbarui data produk berdasarkan ID.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());

        return response()->json([
            'message' => 'Produk berhasil diupdate',
            'data' => $product
        ]);
    }

    /**
     * Menghapus data produk
     * Endpoint ini digunakan untuk menghapus produk berdasarkan ID.
     */
    public function destroy($id)
    {
        Product::destroy($id);

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}