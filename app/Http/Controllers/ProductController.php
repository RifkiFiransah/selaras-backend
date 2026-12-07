<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['mitra', 'catalog'])->get();
        return view('pages.page_mitra.products.index', [
            'title' => 'Data Product Mitra',
            'products' => $products
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $catalogs = Catalog::all();
        return view('pages.page_mitra.products.create', [
            'title' => 'Tambah Data Products',
            'catalogs' => $catalogs
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:100|min:3',
            'available' => 'required',
            'stock' => 'required|integer|min:0',
            'catalog_id' => 'required|',
            'deskripsi' => 'required|string|min:3|max:255',
            'harga' => 'required|integer|min:0',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:5024',
        ]);
        
        $validatedData['mitra_id'] = Auth::guard('mitra')->user()->id;

        // Upload file gambar ke public/product_images
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $validatedData['gambar'] = $file->store('product_images'); // simpan path-nya ke DB
        }

        $product = Product::create($validatedData);

        if (!$product) {
            return redirect()->route('product.index')->with('error', 'Product not found!');
        }

        foreach($request->colors as $color) {
            $product->colors()->create(['color' => $color]);
        }

        foreach($request->sizes as $size) {
            $product->sizes()->create(['size' => $size]);
        }

        return redirect(route('products_mitra.index'))->with('success', 'Data products success added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(String $slug)
    {
        $product = Product::with(['catalog'])->where('slug',$slug)->get()[0];
        return view('pages.page_mitra.products.show',[
            'title' => 'Detail Data Product',
             'product' => $product
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $catalogs = Catalog::all();

        return view('pages.page_mitra.products.edit', [
            'title' => 'Edit Data Product',
            'product' => $product,
            'catalogs' => $catalogs
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:100|min:3',
            'available' => 'required',
            'stock' => 'required|integer|min:0',
            'catalog_id' => 'required',
            'deskripsi' => 'required|string|min:3|max:255',
            'harga' => 'required|integer|min:0',
        ]);

        $validatedData['mitra_id'] = Auth::guard('mitra')->user()->id;

        $product = Product::find($id);
    
        // Cek apakah ada gambar baru diupload
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($product->gambar && file_exists(public_path('storage/' . $product->gambar))) {
                unlink(public_path('storage/' . $product->gambar));
            }
    
            // Upload gambar baru
            $file = $request->file('gambar');
            $path = $file->store('product_images'); // disimpan di storage/app/product_images
            $validatedData['gambar'] = $path;
        }
    
        // Update produk
        $product->update($validatedData);
    
        // Update relasi colors (hapus lama, simpan baru)
        $product->colors()->delete();
        if ($request->has('colors')) {
            foreach ($request->colors as $color) {
                $product->colors()->create(['color' => $color]);
            }
        }
    
        // Update relasi sizes (hapus lama, simpan baru)
        $product->sizes()->delete();
        if ($request->has('sizes')) {
            foreach ($request->sizes as $size) {
                $product->sizes()->create(['size' => $size]);
            }
        }
    
        return redirect()->route('products_mitra.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);

        if($product->gambar && file_exists(public_path('storage/'. $product->gambar))){
            unlink(public_path('storage/'. $product->gambar));
        }

        $product->delete();
        $product->sizes()->delete();
        $product->colors()->delete();

        return redirect(route('products_mitra.index'))->with('success', 'Product deleted successfully!');
    }
}
