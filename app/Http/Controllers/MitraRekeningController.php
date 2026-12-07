<?php

namespace App\Http\Controllers;

use App\Models\MitraRekening;
use Illuminate\Http\Request;

class MitraRekeningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all MitraRekening records
        $mitraId = auth('mitra')->user()->id;
        $mitraRekenings = MitraRekening::with(['mitra'])->where('mitra_id', $mitraId)->get();

        // return view('mitra_rekening.index', compact('mitraRekenings'));
        return view('pages.page_mitra.rekenings.index', [
            'title' => 'Rekening Mitra',
            'mitraRekenings' => $mitraRekenings,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.page_mitra.rekenings.create', [
            'title' => 'Tambah Rekening Mitra',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_rekening' => 'required|string|max:255',
            'jenis_rekening' => 'required|string|max:255',
            'rekening_bank' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255',
            'mitra_id' => 'required',
        ]);

        if(!$validatedData) {
            return redirect()->back()->with('error', 'Gagal menambahkan rekening mitra');
        }

        MitraRekening::create($validatedData);
        return redirect()->route('mitra_rekening.index')->with('success', 'Rekening mitra berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mitraRekening = MitraRekening::findOrFail($id);
        return view('pages.page_mitra.rekenings.edit', [
            'title' => 'Edit Rekening Mitra',
            'mitraRekening' => $mitraRekening,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'mitra_id' => 'required',
            'nomor_rekening' => 'required|string|max:255',
            'jenis_rekening' => 'required|string|max:255',
            'rekening_bank' => 'required|string|max:255',
            'atas_nama' => 'required|string|max:255'
        ]);

        if(!$validatedData){
            return redirect()->back()->with('error', 'Gagal menambahkan rekening mitra');
        }

        $mitraRekening = MitraRekening::find($id);
        $mitraRekening->update($validatedData);

        return redirect()->route('mitra_rekening.index')->with('success', 'Rekening mitra berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mitraRekening = MitraRekening::where('mitra_id', auth('mitra')->user()->id)->find($id);

        if (!$mitraRekening) {
            return redirect()->back()->with('error', 'Rekening mitra tidak ditemukan');
        }

        $mitraRekening->delete();

        return redirect()->route('mitra_rekening.index')->with('success', 'Rekening mitra berhasil dihapus');
    }
}
