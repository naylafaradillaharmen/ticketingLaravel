<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Products::with('category')->orderBy('id', 'ASC')->get();
        return response()->json([
            'status' => 'Sukses',
            'data' => $produk
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'category_id' => 'required|integer',
            'criteria' => 'required',
        ]);

        Products::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'criteria' => $request->criteria,
        ]);

        $produk = Products::with('category')->latest()->first();
        return response()->json([
            'status' => 'Sukses',
            'data' => $produk
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($name)
    {
        $produk = Products::where('name', $name)->first();
        if (!$produk) {
            return response()->json([
                'status' => 'gagal mencari produk',
                'pesan' => 'produk tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 'Sukses mencari produk',
            'data' => $produk
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Products::find($id);
        if (!$produk) {
            return response()->json([
                'status' => 'gagal meng-update produk',
                'pesan' => 'produk tidak ditemukan'
            ]);
        }

        $produk->update([
            'name' => $request->name,
            'price' => $request->price,
        ]);

        $produk = Products::with('category')->find($produk->id);

        return response()->json([
            'status' => 'sukses meng-update produk',
            'data' => $produk
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Products::find($id);
        if (!$produk) {
            return response()->json([
                'status' => 'gagal menghapus produk',
                'pesan' => 'produk tidak ditemukan'
            ]);
        }

        $produk->delete();

        return response()->json([
            'status' => 'sukses',
            'pesan' => 'sukses menghapus produk'
        ], 200);
    }
}
