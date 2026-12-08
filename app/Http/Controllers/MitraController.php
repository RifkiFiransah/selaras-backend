<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mitra = auth('mitra')->user();
        return view('pages.page_mitra.accounts.index', [
            'title' => 'Mitra Account',
            'mitra' => $mitra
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('accounts_mitra.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mitra = auth('mitra')->user();
        abort_if($id != $mitra->id, 403);

        return view('pages.page_mitra.accounts.edit', [
            'title' => 'Edit Profile Mitra',
            'mitra' => $mitra,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mitra = auth('mitra')->user();
        abort_if($id != $mitra->id, 403);

        $validatedData = $request->validate([
            'name' => 'required|min:5|max:255',
            'toko' => 'required|min:3|max:255',
            'email' => 'required|email|max:255|unique:mitras,email,' . $mitra->id,
            'no_hp' => 'nullable|min:5|max:16',
            'logo' => 'nullable|image|max:51280',
            'password' => 'nullable|min:5|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $validatedData['logo'] = $request->file('logo')->store('logo_mitra');
        }

        if (empty($validatedData['password'])) {
            unset($validatedData['password']);
        }

        $mitra->update($validatedData);

        return redirect()->route('accounts_mitra.index')->with('success', 'Profile mitra berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
