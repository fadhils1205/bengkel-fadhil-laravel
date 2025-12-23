<x-app-layout>
    <div class="flex h-screen bg-gray-50">
        
        <!-- SIDEBAR -->
        <div class="w-64 bg-gray-800 text-white min-h-screen overflow-y-auto">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold">Bengkel Nota</h1>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">📊 Dashboard</a>
                <a href="{{ route('pelanggan.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">👥 Pelanggan</a>
                <a href="{{ route('kendaraan.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">🚗 Kendaraan</a>
                <a href="{{ route('layanan.index') }}" class="block px-4 py-3 bg-blue-600 rounded">🛠️ Layanan</a>
                <a href="{{ route('nota.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">📄 Nota</a>
                <a href="{{ route('pegawai.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">👨‍💼 Pegawai</a>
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
                <h1 class="text-3xl font-bold text-gray-800">➕ Tambah Layanan Baru</h1>
                <p class="text-gray-600 mt-1">Isi form di bawah untuk menambahkan layanan/barang baru</p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
                <form action="{{ route('layanan.store') }}" method="POST">
                    @csrf

                    <!-- Kode Layanan -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Kode Layanan</label>
                        <input type="text" name="kode" placeholder="Contoh: SRV001" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('kode') }}" required>
                        @error('kode') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama Layanan/Barang -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Nama Layanan/Barang</label>
                        <input type="text" name="namabarangdanlayanan" placeholder="Contoh: Servis Oli" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('namabarangdanlayanan') }}" required>
                        @error('namabarangdanlayanan') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Harga -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" placeholder="Contoh: 50000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('harga') }}" min="0" required>
                        @error('harga') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Satuan -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Satuan</label>
                        <input type="text" name="satuan" placeholder="Contoh: Jam, Pcs, Liter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('satuan') }}" required>
                        @error('satuan') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                            💾 Simpan Layanan
                        </button>
                        <a href="{{ route('layanan.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 font-semibold">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>