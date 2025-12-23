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
                <h1 class="text-3xl font-bold text-gray-800 mt-2">➕ Tambah Layanan ke Nota</h1>
                <p class="text-gray-600 mt-1">Nomor Faktur: <strong>{{ $nota->nomorfaktur }}</strong></p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
                <form action="{{ route('detail-nota.store', $nota->nomorfaktur) }}" method="POST">
                    @csrf

                    <!-- Layanan -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Pilih Layanan</label>
                        <select name="kode" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required id="layanan">
                            <option value="">-- Pilih Layanan --</option>
                            @foreach ($layanans as $layanan)
                                <option value="{{ $layanan->kode }}" data-harga="{{ $layanan->harga }}">
                                    {{ $layanan->namabarangdanlayanan }} (Rp {{ number_format($layanan->harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('kode') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Quantity -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Jumlah (Qty)</label>
                        <input type="number" name="quantity" placeholder="Contoh: 1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" value="{{ old('quantity', 1) }}" min="1" required id="qty">
                        @error('quantity') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Total Netto -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Total (Rp)</label>
                        <input type="number" name="netto" placeholder="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 bg-gray-100" value="{{ old('netto', 0) }}" min="0" readonly id="total">
                        @error('netto') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                            💾 Simpan Layanan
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
        // Hitung total otomatis
        const layananSelect = document.getElementById('layanan');
        const qtyInput = document.getElementById('qty');
        const totalInput = document.getElementById('total');

        function hitungTotal() {
            const selectedOption = layananSelect.options[layananSelect.selectedIndex];
            const harga = parseInt(selectedOption.dataset.harga) || 0;
            const qty = parseInt(qtyInput.value) || 0;
            totalInput.value = harga * qty;
        }

        layananSelect.addEventListener('change', hitungTotal);
        qtyInput.addEventListener('input', hitungTotal);
    </script>
</x-app-layout>