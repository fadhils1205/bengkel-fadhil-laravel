<x-app-layout>
    <div class="flex h-screen bg-gray-50">
        
        <!-- SIDEBAR NAVIGATION -->
        <div class="w-64 bg-gray-800 text-white min-h-screen overflow-y-auto">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold">Bengkel Nota</h1>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">📊 Dashboard</a>
                <a href="{{ route('pelanggan.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">👥 Pelanggan</a>
                <a href="{{ route('kendaraan.index') ?? '#' }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">🚗 Kendaraan</a>
                <a href="{{ route('layanan.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">🛠️ Layanan</a>
                <a href="{{ route('nota.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">📄 Nota</a>
                <a href="{{ route('pegawai.index') }}" class="block px-4 py-3 bg-blue-600 rounded">👨‍💼 Pegawai</a>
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
                    <h1 class="text-3xl font-bold text-gray-800">👨‍💼 Daftar Pegawai</h1>
                    <p class="text-gray-600 mt-1">Kelola semua data pegawai bengkel Anda</p>
                </div>
                <a href="{{ route('pegawai.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">+ Tambah Pegawai</a>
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
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">ID Pegawai</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nama Pegawai</th>
                            <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Jabatan</th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($pegawais as $pegawai)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ $pegawai->idpegawai }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $pegawai->namapegawai }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($pegawai->jabatan === 'kasir')
                                        <span class="inline-block bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-xs font-bold border border-blue-300">💰 KASIR</span>
                                    @elseif ($pegawai->jabatan === 'mekanik')
                                    <span class="inline-block bg-orange-100 text-orange-800 px-4 py-2 rounded-full text-xs font-bold border border-orange-300">🔧 MEKANIK</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <a href="{{ route('pegawai.edit', $pegawai->idpegawai) }}" class="inline-block bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('pegawai.destroy', $pegawai->idpegawai) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin hapus?')">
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
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada data pegawai
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $pegawais->links() }}
            </div>

        </div>
    </div>
</x-app-layout>