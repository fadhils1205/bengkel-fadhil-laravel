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
                <a href="{{ route('detail-nota.index', $nota->nomorfaktur) }}" class="text-blue-600 hover:text-blue-800">← Kembali</a>
                <h1 class="text-3xl font-bold text-gray-800 mt-2">✏️ Edit Quantity Layanan</h1>
                <p class="text-gray-600 mt-1">Nomor Faktur: <strong>{{ $nota->nomorfaktur }}</strong></p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
                <form action="{{ route('detail-nota.update', [$nota->nomorfaktur, $detailNota->kode]) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <!-- Info Layanan -->
                    <div class="mb-6 p-4 bg-gray-100 rounded-lg">
                        <p class="text-gray-600 text-sm">Layanan</p>
                        <p class="font-bold text-lg">{{ $detailNota->layanan->namabarangdanlayanan }}</p>
                        <p class="text-gray-600 text-sm mt-2">Harga Satuan</p>
                        <p class="font-bold text-lg">Rp {{ number_format($detailNota->layanan->harga, 0, ',', '.') }}</p>
                    </div>

                    <!-- Quantity -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Jumlah (Qty)</label>
                        <input type="number" name="quantity" id="qty" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ $detailNota->quantity }}" min="1" required>
                        @error('quantity') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Total Netto (Auto-hitung) -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Total (Rp)</label>
                        <input type="number" name="netto" id="netto" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 bg-gray-100" value="{{ $detailNota->netto }}" min="0" readonly>
                        @error('netto') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                            💾 Simpan Perubahan
                        </button>
                        <a href="{{ route('detail-nota.index', $nota->nomorfaktur) }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 font-semibold">
                            ❌ Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        // Auto-hitung netto saat quantity berubah
        const harga = {{ $detailNota->layanan->harga }};
        const qtyInput = document.getElementById('qty');
        const nettoInput = document.getElementById('netto');

        qtyInput.addEventListener('input', function() {
            const qty = parseInt(this.value) || 0;
            nettoInput.value = harga * qty;
        });
    </script>
</x-app-layout>