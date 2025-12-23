<x-app-layout>
    <div class="flex h-screen bg-gray-50">
        
        <!-- SIDEBAR -->
        <div class="w-64 bg-gray-800 text-white min-h-screen overflow-y-auto">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold">Bengkel Nota</h1>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">📊 Dashboard</a>
                <a href="{{ route('pelanggan.index') ?? '#' }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">👥 Pelanggan</a>
                <a href="{{ route('kendaraan.index') ?? '#' }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">🚗 Kendaraan</a>
                <a href="{{ route('layanan.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">🛠️ Layanan</a>
                <a href="{{ route('nota.index') }}" class="block px-4 py-3 bg-blue-600 rounded">📄 Nota</a>
                <a href="{{ route('pegawai.index') ?? '#' }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">👨‍💼 Pegawai</a>
            </nav>

            <div class="p-4 border-t border-gray-700 mt-4">
                <p class="text-sm text-gray-400">{{ Auth::user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button class="w-full text-left px-4 py-2 text-red-400 hover:bg-red-900/30 rounded">🚪 Logout</button>
                </form>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 p-8 overflow-auto">
            
            <!-- Header -->
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <a href="{{ route('nota.index') }}" class="text-blue-600 hover:text-blue-800">← Kembali ke Daftar Nota</a>
            <h1 class="text-3xl font-bold text-gray-800 mt-2">📋 Detail Layanan Nota</h1>
        </div>
        <a href="{{ route('nota.print', $nota->nomorfaktur) }}" target="_blank" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            🖨️ Cetak Nota
        </a>
    </div>
    
    <div class="bg-gray-100 p-4 rounded-lg mt-4">
        <div class="grid grid-cols-4 gap-4">
            <div>
                <p class="text-gray-600 text-sm">Nomor Faktur</p>
                <p class="font-bold text-lg">{{ $nota->nomorfaktur }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Pelanggan</p>
                <p class="font-bold text-lg">{{ $nota->kendaraan?->pelanggan?->nama ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Tanggal</p>
                <p class="font-bold text-lg">{{ \Carbon\Carbon::parse($nota->tanggal)->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Total</p>
                <p class="font-bold text-lg text-green-600">Rp {{ number_format($nota->grandtotal, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

            <!-- Alert -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tombol Tambah -->
            <div class="mb-6">
                <a href="{{ route('detail-nota.create', $nota->nomorfaktur) }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    + Tambah Layanan
                </a>
            </div>

            <!-- Table Detail -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Layanan</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Harga</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Qty</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Total (Rp)</th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($details as $detail)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-800 font-semibold">
                                    {{ $detail->layanan->namabarangdanlayanan ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    Rp {{ number_format($detail->layanan->harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $detail->quantity }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                    Rp {{ number_format($detail->netto, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <a href="{{ route('detail-nota.edit', [$nota->nomorfaktur, $detail->kode]) }}" class="inline-block bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
    ✏️ Edit
</a>
<form action="{{ route('detail-nota.destroy', [$nota->nomorfaktur, $detail->kode]) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin hapus?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
        🗑️ Hapus
    </button>
</form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada detail layanan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Summary Total -->
<div class="mt-8 bg-gradient-to-r from-green-50 to-green-100 border border-green-300 rounded-lg p-6">
    <div class="grid grid-cols-3 gap-4">
        <div>
            <p class="text-gray-600 text-sm">Total Layanan</p>
            <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalDetail, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-600 text-sm">Diskon</p>
            <p class="text-3xl font-bold text-red-600">- Rp {{ number_format($nota->diskon ?? 0, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-600 text-sm">Grand Total</p>
            <p class="text-3xl font-bold text-green-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

        </div>
    </div>
</x-app-layout>