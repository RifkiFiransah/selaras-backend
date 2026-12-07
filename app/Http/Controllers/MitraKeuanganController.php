<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\MitraKeuangan;
use Illuminate\Http\Request;

class MitraKeuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all financial records for the mitra
        $mitra = Mitra::find(auth('mitra')->user()->id);
        $mitraKeuangans = MitraKeuangan::where('mitra_id', auth('mitra')->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Return the view with the financial records
        return view('pages.page_mitra.penarikan.index', [
            'title' => 'Riwayat Penarikan',
            'mitra' => $mitra,
            'mitraKeuangans' => $mitraKeuangans,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'mitra_id' => 'required',
            'jumlah_ambil' => 'required|numeric|min:1',
            'tanggal_ambil' => 'nullable|date',
            'catatan' => 'nullable|string|max:255',
        ]);

        $validatedData['mitra_id'] = auth('mitra')->user()->id;
        $validatedData['status'] = 'proccess';

        $mitraUpdate = Mitra::find($validatedData['mitra_id']);
        if (!$mitraUpdate) {
            return redirect()->back()->with('error', 'Mitra tidak ditemukan.');
        }

        if ($validatedData['jumlah_ambil'] > $mitraUpdate->total_pendapatan) {
            return redirect()->back()->with('error', 'Jumlah penarikan melebihi total pendapatan.');
        }

        $penarikan = MitraKeuangan::create($validatedData);
        
        if(!$penarikan) {
            return redirect()->back()->with('error', 'Gagal mengajukan penarikan. Silakan coba lagi.');
        }

        $mitraUpdate->update(['total_pendapatan' => $mitraUpdate->total_pendapatan - $validatedData['jumlah_ambil']]);
        
        return redirect()->route('mitra_penarikan.index')->with('success', 'Penarikan berhasil diajukan.');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
