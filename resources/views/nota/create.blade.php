<x-app-layout>
    <div class="flex h-screen bg-gray-50">
        
        <!-- SIDEBAR (sama seperti index) -->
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
                <h1 class="text-3xl font-bold text-gray-800">➕ Tambah Nota Baru</h1>
                <p class="text-gray-600 mt-1">Isi form di bawah untuk membuat nota transaksi baru</p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
                <form action="{{ route('nota.store') }}" method="POST">
                    @csrf

                    <!-- Nomor Faktur -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Nomor Faktur</label>
                        <input type="text" name="nomorfaktur" placeholder="Contoh: INV-2025-001" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('nomorfaktur') }}" required>
                        @error('nomorfaktur') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kendaraan -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Kendaraan</label>
                        <select name="nomorplat" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach ($kendaraans as $kendaraan)
                                <option value="{{ $kendaraan->nomorplat }}">{{ $kendaraan->nomorplat }} - {{ $kendaraan->namakendaraan }}</option>
                            @endforeach
                        </select>
                        @error('nomorplat') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kasir (Filter hanya jabatan kasir) -->
<div class="mb-6">
    <label class="block text-gray-700 font-semibold mb-2">Kasir</label>
    <select name="idpegawaikasir" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
        <option value="">-- Pilih Kasir --</option>
        @foreach ($kasirs as $kasir)
            <option value="{{ $kasir->idpegawai }}">{{ $kasir->namapegawai }}</option>
        @endforeach
    </select>
    @error('idpegawaikasir') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<!-- Mekanik (Filter hanya jabatan mekanik) -->
<div class="mb-6">
    <label class="block text-gray-700 font-semibold mb-2">Mekanik</label>
    <select name="idpegawaimekanik" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
        <option value="">-- Pilih Mekanik --</option>
        @foreach ($mekaniks as $mekanik)
            <option value="{{ $mekanik->idpegawai }}">{{ $mekanik->namapegawai }}</option>
        @endforeach
    </select>
</div>

                    <!-- Tanggal -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Tanggal</label>
                            <input type="date" name="tanggal" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Jam</label>
                            <input type="time" name="jam" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('jam') }}" required>
                            @error('jam') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Diskon -->
<div class="mb-6">
    <label class="block text-gray-700 font-semibold mb-2">Diskon (Rp)</label>
    <input type="number" name="diskon" placeholder="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('diskon', 0) }}" min="0">
    @error('diskon') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<!-- Hapus input Grand Total, diganti catatan -->
<div class="mb-6">
    <p class="text-gray-600 text-sm p-4 bg-blue-50 rounded-lg">
        ℹ️ <strong>Catatan:</strong> Grand Total akan otomatis terisi setelah Anda menambahkan detail layanan di halaman berikutnya.
    </p>
</div>

                    <!-- Memo -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Memo/Catatan</label>
                        <textarea name="memo" rows="3" placeholder="Catatan tambahan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('memo') }}</textarea>
                        @error('memo') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                            💾 Simpan Nota
                        </button>
                        <a href="{{ route('nota.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 font-semibold">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>