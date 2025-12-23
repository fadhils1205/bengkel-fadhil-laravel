<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\DetailNota;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Base query untuk Nota
        $notaQuery = Nota::query();
        
        // Filter berdasarkan role - kasir hanya lihat transaksi mereka
        if ($user->role === 'kasir') {
            $notaQuery->where('idpegawaikasir', $user->id);
        }
        
        // Hitung metrik utama
        $totalPendapatan = (clone $notaQuery)->sum('grandtotal');
        $jumlahTransaksi = (clone $notaQuery)->count();
        $rataTransaksi = $jumlahTransaksi > 0 ? $totalPendapatan / $jumlahTransaksi : 0;
        
        // Hari ini
        $pendapatanHariIni = (clone $notaQuery)
            ->whereDate('tanggal', Carbon::today())
            ->sum('grandtotal');
        
        // Minggu ini
        $pendapatanMingguIni = (clone $notaQuery)
            ->whereBetween('tanggal', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->sum('grandtotal');
        
        // Bulan ini
        $pendapatanBulanIni = (clone $notaQuery)
            ->whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->sum('grandtotal');
        
        // Top 5 Layanan berdasarkan pendapatan
        $detailNotaQuery = DetailNota::query();
        if ($user->role === 'kasir') {
            $detailNotaQuery->whereHas('nota', function ($q) use ($user) {
                $q->where('idpegawaikasir', $user->id);
            });
        }
        
        $topLayanan = $detailNotaQuery
            ->selectRaw('kode, SUM(netto) as total')
            ->groupBy('kode')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(function ($item) {
                $layanan = Layanan::where('kode', $item->kode)->first();
                return [
                    'namabarangdanlayanan' => $layanan ? $layanan->namabarangdanlayanan : 'Unknown',
                    'total' => $item->total,
                    'harga' => $layanan ? $layanan->harga : 0
                ];
            })
            ->toArray();
        
        // Top 5 Pelanggan berdasarkan pendapatan
        $notasQuery = Nota::query();
        if ($user->role === 'kasir') {
            $notasQuery->where('idpegawaikasir', $user->id);
        }
        
        $topPelanggan = $notasQuery
            ->selectRaw('nomorplat, SUM(grandtotal) as total')
            ->groupBy('nomorplat')
            ->with('kendaraan.pelanggan')
            ->get()
            ->map(function ($nota) {
                $pelanggan = $nota->kendaraan ? $nota->kendaraan->pelanggan : null;
                return [
                    'nama' => $pelanggan ? $pelanggan->nama : 'Unknown',
                    'total' => $nota->total,
                    'telepon' => $pelanggan ? $pelanggan->telepon : '-'
                ];
            })
            ->sortByDesc('total')
            ->take(5)
            ->values()
            ->toArray();
        
        // Data untuk grafik (30 hari terakhir)
        $grafikData = [];
        for ($i = 29; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i);
            $query = (clone $notaQuery)->whereDate('tanggal', $tanggal)->sum('grandtotal');
            
            $grafikData[] = [
                'tanggal' => $tanggal->format('d/m'),
                'total' => $query
            ];
        }
        
        return view('dashboard', [
            'totalPendapatan' => $totalPendapatan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'rataTransaksi' => $rataTransaksi,
            'pendapatanHariIni' => $pendapatanHariIni,
            'pendapatanMingguIni' => $pendapatanMingguIni,
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'topLayanan' => $topLayanan,
            'topPelanggan' => $topPelanggan,
            'grafikData' => $grafikData
        ]);
    }
}