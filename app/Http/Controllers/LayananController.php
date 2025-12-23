<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $layanans = Layanan::paginate(10);
        return view('layanan.index', compact('layanans'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('layanan.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:layanan',
            'namabarangdanlayanan' => 'required',
            'harga' => 'required|numeric',
            'satuan' => 'required'
        ]);

        Layanan::create($request->all());

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    // FORM EDIT
    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    // UPDATE DATA
    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'namabarangdanlayanan' => 'required',
            'harga' => 'required|numeric',
            'satuan' => 'required'
        ]);

        $layanan->update($request->all());

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    // HAPUS DATA
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus!');
    }
}