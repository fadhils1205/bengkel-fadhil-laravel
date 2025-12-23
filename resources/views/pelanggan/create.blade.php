<x-app-layout>
    <div class="flex h-screen bg-gray-50">
        
        <!-- SIDEBAR -->
        <div class="w-64 bg-gray-800 text-white min-h-screen overflow-y-auto">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold">Bengkel Nota</h1>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">📊 Dashboard</a>
                <a href="{{ route('pelanggan.index') }}" class="block px-4 py-3 bg-blue-600 rounded">👥 Pelanggan</a>
                <a href="{{ route('kendaraan.index') ?? '#' }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">🚗 Kendaraan</a>
                <a href="{{ route('layanan.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">🛠️ Layanan</a>
                <a href="{{ route('nota.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 rounded">📄 Nota</a>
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
                <h1 class="text-3xl font-bold text-gray-800">➕ Tambah Pelanggan Baru</h1>
                <p class="text-gray-600 mt-1">Isi form di bawah untuk menambahkan pelanggan baru</p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
                <form action="{{ route('pelanggan.store') }}" method="POST">
                    @csrf

                    <!-- ID Pelanggan -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">ID Pelanggan</label>
                        <input type="text" name="idpelanggan" placeholder="Contoh: PLG001" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('idpelanggan') }}" required>
                        @error('idpelanggan') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Nama Pelanggan</label>
                        <input type="text" name="nama" placeholder="Masukkan nama pelanggan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('nama') }}" required>
                        @error('nama') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Telepon -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
                        <input type="text" name="telepon" placeholder="Contoh: 081234567890" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('telepon') }}" required>
                        @error('telepon') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                        <textarea name="alamat" rows="4" placeholder="Masukkan alamat pelanggan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>{{ old('alamat') }}</textarea>
                        @error('alamat') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                            💾 Simpan Pelanggan
                        </button>
                        <a href="{{ route('pelanggan.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 font-semibold">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>