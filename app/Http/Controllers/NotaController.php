<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Models\Kendaraan;
use App\Models\Pegawai;
use App\Models\DetailNota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $notasQuery = Nota::with('kendaraan.pelanggan', 'kasir', 'mekanik');
        
        if ($user->role === 'kasir') {
            $notasQuery->where('idpegawaikasir', $user->id);
        }
        
        $notas = $notasQuery->orderBy('tanggal', 'desc')->paginate(10);
        
        return view('nota.index', compact('notas'));
    }

    public function create()
    {
        $kasirs = Pegawai::where('jabatan', 'kasir')->get();
        $mekaniks = Pegawai::where('jabatan', 'mekanik')->get();
        $kendaraans = Kendaraan::all();
        
        return view('nota.create', compact('kasirs', 'mekaniks', 'kendaraans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomorfaktur' => 'required|string|unique:nota',
            'nomorplat' => 'required|exists:kendaraan,nomorplat',
            'idpegawaikasir' => 'required|exists:pegawai,idpegawai',
            'idpegawaimekanik' => 'nullable|exists:pegawai,idpegawai',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'diskon' => 'nullable|numeric|min:0',
            'memo' => 'nullable|string'
        ]);

        // Grand total dimulai dari 0, akan diisi saat add detail nota
        $validated['grandtotal'] = 0;

        $nota = Nota::create($validated);
        
        return redirect()->route('detail-nota.index', $nota->nomorfaktur)
                        ->with('success', 'Nota berhasil dibuat! Silakan tambahkan detail layanan.');
    }

    public function edit($nomorfaktur)
{
    $nota = Nota::findOrFail($nomorfaktur);
    $kasirs = Pegawai::where('jabatan', 'kasir')->get();
    $mekaniks = Pegawai::where('jabatan', 'mekanik')->get();
    $kendaraans = Kendaraan::all();
    
    return view('nota.edit', compact('nota', 'kasirs', 'mekaniks', 'kendaraans'));
}

public function update(Request $request, $nomorfaktur)
{
    $nota = Nota::findOrFail($nomorfaktur);
    
    $validated = $request->validate([
        'nomorplat' => 'required|exists:kendaraan,nomorplat',
        'idpegawaikasir' => 'required|exists:pegawai,idpegawai',
        'idpegawaimekanik' => 'nullable|exists:pegawai,idpegawai',
        'tanggal' => 'required|date',
        'jam' => 'required',
        'diskon' => 'nullable|numeric|min:0',
        'memo' => 'nullable|string'
    ]);

    $nota->update($validated);
    return redirect()->route('nota.index')->with('success', 'Nota berhasil diperbarui!');
}

public function destroy($nomorfaktur)
{
    $nota = Nota::findOrFail($nomorfaktur);
    DetailNota::where('nomorfaktur', $nota->nomorfaktur)->delete();
    $nota->delete();
    
    return redirect()->route('nota.index')->with('success', 'Nota berhasil dihapus!');
}

    // Helper function untuk hitung grand total
    public static function updateGrandTotal($nomorfaktur)
    {
        $totalNetto = DetailNota::where('nomorfaktur', $nomorfaktur)->sum('netto');
        $nota = Nota::findOrFail($nomorfaktur);
        
        $grandTotal = $totalNetto - ($nota->diskon ?? 0);
        $nota->update(['grandtotal' => max(0, $grandTotal)]);
    }

    public function print($nomorfaktur)
    {
    $nota = Nota::with('kendaraan.pelanggan', 'kasir', 'mekanik')->findOrFail($nomorfaktur);
    $details = DetailNota::where('nomorfaktur', $nomorfaktur)->with('layanan')->get();
    
    $totalDetail = $details->sum('netto');
    $grandTotal = $totalDetail - ($nota->diskon ?? 0);
    
    return view('nota.print', compact('nota', 'details', 'totalDetail', 'grandTotal'));
    }
}