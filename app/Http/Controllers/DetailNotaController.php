<?php

namespace App\Http\Controllers;

use App\Models\DetailNota;
use App\Models\Nota;
use App\Models\Layanan;
use App\Http\Controllers\NotaController;
use Illuminate\Http\Request;

class DetailNotaController extends Controller
{
    // Lihat semua detail nota
    public function index($nomorfaktur)
    {
        $nota = Nota::with('kendaraan.pelanggan', 'kasir', 'mekanik')->findOrFail($nomorfaktur);
        $details = DetailNota::where('nomorfaktur', $nomorfaktur)->with('layanan')->get();
        
        $totalDetail = $details->sum('netto');
        $grandTotal = $totalDetail - ($nota->diskon ?? 0);
        
        return view('detail-nota.index', compact('nota', 'details', 'totalDetail', 'grandTotal'));
    }

    // Form tambah detail
    public function create($nomorfaktur)
    {
        $nota = Nota::findOrFail($nomorfaktur);
        $layanans = Layanan::all();
        
        return view('detail-nota.create', compact('nota', 'layanans'));
    }

    // Simpan detail baru
    public function store(Request $request, $nomorfaktur)
    {
        $validated = $request->validate([
            'kode' => 'required|exists:layanan,kode',
            'quantity' => 'required|numeric|min:1',
            'netto' => 'required|numeric|min:0'
        ]);

        DetailNota::create([
            'nomorfaktur' => $nomorfaktur,
            'kode' => $validated['kode'],
            'quantity' => $validated['quantity'],
            'netto' => $validated['netto']
        ]);

        // Auto update grand total
        NotaController::updateGrandTotal($nomorfaktur);

        return redirect()->route('detail-nota.index', $nomorfaktur)
                        ->with('success', 'Detail layanan berhasil ditambahkan! Grand total otomatis terupdate.');
    }

    // Form edit detail
    public function edit($nomorfaktur, $kode)
    {
        $detailNota = DetailNota::where('nomorfaktur', $nomorfaktur)
                                ->where('kode', $kode)
                                ->firstOrFail();
        $nota = Nota::findOrFail($nomorfaktur);
        $layanans = Layanan::all();
        
        return view('detail-nota.edit', compact('detailNota', 'nota', 'layanans'));
    }

    // Update detail
    public function update(Request $request, $nomorfaktur, $kode)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:1',
            'netto' => 'required|numeric|min:0'
        ]);

        // Pakai query builder karena primaryKey = null
        DetailNota::where('nomorfaktur', $nomorfaktur)
                  ->where('kode', $kode)
                  ->update($validated);

        NotaController::updateGrandTotal($nomorfaktur);

        return redirect()->route('detail-nota.index', $nomorfaktur)
                        ->with('success', 'Detail layanan berhasil diperbarui! Grand total otomatis terupdate.');
    }

    // Hapus detail
    public function destroy($nomorfaktur, $kode)
    {
        // Pakai query builder karena primaryKey = null
        DetailNota::where('nomorfaktur', $nomorfaktur)
                  ->where('kode', $kode)
                  ->delete();

        NotaController::updateGrandTotal($nomorfaktur);
        
        return redirect()->route('detail-nota.index', $nomorfaktur)
                        ->with('success', 'Detail layanan berhasil dihapus! Grand total otomatis terupdate.');
    }
}