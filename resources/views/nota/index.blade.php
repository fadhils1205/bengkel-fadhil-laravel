<x-app-layout>
    <div class="flex h-screen bg-gray-50">
        
        <!-- SIDEBAR (sama seperti sebelumnya) -->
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
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">📄 Daftar Nota/Invoice</h1>
                    <p class="text-gray-600 mt-1">Kelola semua nota transaksi bengkel Anda</p>
                </div>
                <a href="{{ route('nota.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">+ Tambah Nota</a>
            </div>

            <!-- Alert Success -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nomor Faktur</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Tanggal</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Total</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Kasir</th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($notas as $nota)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ $nota->nomorfaktur }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($nota->tanggal)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $nota->kendaraan?->pelanggan?->nama ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                    Rp {{ number_format($nota->grandtotal, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $nota->kasir?->namapegawai ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-center space-x-1">
    <a href="{{ route('detail-nota.index', $nota->nomorfaktur) }}" class="inline-block bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
        📋 Detail
    </a>
    <a href="{{ route('nota.print', $nota->nomorfaktur) }}" class="inline-block bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600" target="_blank">
        🖨️ Cetak
    </a>
    <a href="{{ route('nota.edit', $nota->nomorfaktur) }}" class="inline-block bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
    ✏️ Edit
</a>
<form action="{{ route('nota.destroy', $nota->nomorfaktur) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin hapus?')">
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
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada data nota
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $notas->links() }}
            </div>

        </div>
    </div>
</x-app-layout>