<?php

namespace App\Http\Controllers\Api;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{

/**
 * AMBIL SEMUA DATA PRODUCT
 * 
 * Endpoint ini mengembalikan seluruh data yang tersedia di dalam database
 */
//Get /products
public function index()
{
    // Ambil semua data dari model Product
    $products = Product::all();

    // Return data dalam bentuk array / JSON
    return response()->json([
        'status' => true,
        'data' => $products
    ]);
}


/**
 * AMBIL DATA PRODUCT BERDASARKAN ID
 * 
 * Endpoint ini mengembalikan data berdasarkan id yang diberikan, jika data tidak ditemukan maka akan mengembalikan pesan error
 */
//GET /products/{id}
public function show($id)
{
    // Ambil data berdasarkan id
    $product = Product::find($id);

    if (!$product) {
        // Return error jika data tidak ditemukan
        return response()->json([
            'status' => false,
            'message' => 'Product not found'
        ], 404);
    }
    
    // Return data jika ditemukan
    return response()->json([
        'status' => true,
        'data' => $product
    ]);
}

/**
 * TAMBAH DATA PRODUCT
 * 
 * Endpoint ini digunakan untuk menambahkan data baru ke dalam database, data yang dikirimkan harus sesuai dengan field yang ada di dalam database
 */
//POST /products
public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'deskripsi' => 'required',
        'harga' => 'required|numeric',
    ]);

    $product = Product::create($request->all());

    return response()->json([
        'status' => true,
        'message' => 'Product created successfully',
        'data' => $product
    ], 201);

    }


/**
 * UBAH DATA PRODUCT
 * 
 * Endpoint ini digunakan untuk mengubah data yang sudah ada di dalam database, data yang dikirimkan harus sesuai dengan field yang ada di dalam database
 */
//PUT /products/{id}
public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => false,
            'message' => 'Product not found'
        ], 404);
    }

    $request->validate([
        'nama' => 'required',
        'deskripsi' => 'required',
        'harga' => 'required|numeric',
    ]);

    $product->update($request->all());

    return response()->json([
        'status' => true,
        'message' => 'Product updated successfully',
        'data' => $product
    ]);
}

/**
 * HAPUS DATA PRODUCT
 * 
 * Endpoint ini digunakan untuk menghapus data yang sudah ada di dalam database
 */
//DELETE /products/{id}
public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => 'false',
            'message' => 'Product not found'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'status' => true,
        'message' => 'Product deleted successfully'
    ]);
}

}
