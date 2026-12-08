<?php

namespace App\Http\Controllers;

use App\Models\Iklan;
use Illuminate\Http\Request;

class IklanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $iklans = Iklan::where('mitra_id', auth('mitra')->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.page_mitra.iklans.index', [
            'title' => 'Data Iklan',
            'iklans' => $iklans,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.page_mitra.iklans.create', [
            'title' => 'Tambah Iklan',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:5128',
            'status' => 'required|in:aktif,nonaktif',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('iklan_images');
        }

        $validatedData['mitra_id'] = auth('mitra')->user()->id;

        Iklan::create($validatedData);

        return redirect()->route('iklans_mitra.index')->with('success', 'Iklan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('iklans_mitra.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $iklan = Iklan::where('mitra_id', auth('mitra')->user()->id)->findOrFail($id);

        return view('pages.page_mitra.iklans.edit', [
            'title' => 'Edit Iklan',
            'iklan' => $iklan,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $iklan = Iklan::where('mitra_id', auth('mitra')->user()->id)->findOrFail($id);

        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:5128',
            'status' => 'required|in:aktif,nonaktif',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('iklan_images');
        }

        $iklan->update($validatedData);

        return redirect()->route('iklans_mitra.index')->with('success', 'Iklan berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $iklan = Iklan::where('mitra_id', auth('mitra')->user()->id)->findOrFail($id);

        $iklan->delete();

        return redirect()->route('iklans_mitra.index')->with('success', 'Iklan berhasil dihapus');
    }
}
