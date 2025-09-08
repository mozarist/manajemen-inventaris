<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::all();
        return view('product.index', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'nama_produk' => 'required|string',
            'gambar_produk' => 'nullable|image|mimes:jpg,jpeg,png,jfif,webp|max:5120',
            'stok_barang' => 'required|integer',
            'kategori' => 'required|string',
        ]);

        if ($request->hasFile('gambar_produk')) {
            $path = $request->file('gambar_produk')->store('images', 'public');
            $validatedData['gambar_produk'] = $path;
        }
        ;

        Product::create($validatedData);

        return redirect()->route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'nama_produk' => 'required|string',
            'gambar_produk' => 'nullable|image|mimes:jpg,jpeg,png,jfif,webp|max:5120',
            'stok_barang' => 'required|integer',
            'kategori' => 'required|string',
        ]);

        if ($request->hasFile('gambar_produk')) {
            // hapus file lama kalau ada
            if ($product->gambar_produk) {
                Storage::disk('public')->delete($product->gambar_produk);
            }

            // simpan file baru
            $path = $request->file('gambar_produk')->store('images', 'public');
            $validatedData['gambar_produk'] = $path;
        }

        // update via instance, bukan static
        $product->update($validatedData);

        return redirect()->route('product.index')->with('success', 'Produk berhasil diupdate');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar_produk) {
            Storage::disk('public')->delete($product->gambar_produk);
        }

        $product->delete();
        return redirect()->route('product.index');
    }
}
