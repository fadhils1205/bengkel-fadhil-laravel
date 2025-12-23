<x-app-layout>
    <div class="flex h-screen bg-gray-100 dark:bg-gray-900">
        
        <!-- SIDEBAR NAVIGATION -->
        <div class="w-64 bg-white dark:bg-gray-800 shadow-lg overflow-y-auto">
            <!-- Logo & Title -->
            <div class="p-6 border-b dark:border-gray-700">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Bengkel Nota</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Dashboard</p>
            </div>

            <!-- Navigation Menu -->
            <nav class="p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-500 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <span class="mr-3 text-xl">📊</span>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('pelanggan.index') ?? '#' }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="mr-3 text-xl">👥</span>
                    <span class="font-medium">Pelanggan</span>
                </a>

                <a href="{{ route('kendaraan.index') ?? '#' }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="mr-3 text-xl">🚗</span>
                    <span class="font-medium">Kendaraan</span>
                </a>

                <a href="{{ route('layanan.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="mr-3 text-xl">🛠️</span>
                    <span class="font-medium">Layanan</span>
                </a>

                <a href="{{ route('nota.index') ?? '#' }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="mr-3 text-xl">📄</span>
                    <span class="font-medium">Nota/Invoice</span>
                </a>

                <a href="{{ route('pegawai.index') ?? '#' }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="mr-3 text-xl">👨‍💼</span>
                    <span class="font-medium">Pegawai</span>
                </a>
            </nav>

            <!-- Divider -->
            <div class="border-t dark:border-gray-700 my-4"></div>

            <!-- User Profile Section -->
            <div class="p-4">
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 w-full">
                    <span class="mr-3 text-xl">⚙️</span>
                    <div class="flex-1">
                        <p class="font-medium text-sm">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="flex items-center px-4 py-3 rounded-lg text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 w-full">
                        <span class="mr-3 text-xl">🚪</span>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 overflow-auto">
            <div class="p-8">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Dashboard</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Selamat datang, {{ Auth::user()->name }}!</p>
                </div>

                <!-- METRICS CARDS - Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    
                    <x-stat-card 
                        title="Total Pendapatan"
                        value="Rp {{ number_format($totalPendapatan, 0, ',', '.') }}"
                        icon="💰"
                        bgColor="bg-blue-50 dark:bg-blue-900"
                        borderColor="border-blue-200 dark:border-blue-700"
                    />
                    
                    <x-stat-card 
                        title="Pendapatan Hari Ini"
                        value="Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}"
                        icon="📅"
                        bgColor="bg-green-50 dark:bg-green-900"
                        borderColor="border-green-200 dark:border-green-700"
                    />
                    
                    <x-stat-card 
                        title="Pendapatan Minggu Ini"
                        value="Rp {{ number_format($pendapatanMingguIni, 0, ',', '.') }}"
                        icon="📊"
                        bgColor="bg-purple-50 dark:bg-purple-900"
                        borderColor="border-purple-200 dark:border-purple-700"
                    />
                    
                    <x-stat-card 
                        title="Pendapatan Bulan Ini"
                        value="Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}"
                        icon="📈"
                        bgColor="bg-orange-50 dark:bg-orange-900"
                        borderColor="border-orange-200 dark:border-orange-700"
                    />
                    
                </div>

                <!-- Tambahan Info Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    
                    <x-stat-card 
                        title="Jumlah Transaksi"
                        value="{{ $jumlahTransaksi }}"
                        icon="🧮"
                        bgColor="bg-red-50 dark:bg-red-900"
                        borderColor="border-red-200 dark:border-red-700"
                    />
                    
                    <x-stat-card 
                        title="Rata-rata Transaksi"
                        value="Rp {{ number_format($rataTransaksi, 0, ',', '.') }}"
                        icon="⚖️"
                        bgColor="bg-indigo-50 dark:bg-indigo-900"
                        borderColor="border-indigo-200 dark:border-indigo-700"
                    />
                    
                </div>

                <!-- GRAFIK TREN PENDAPATAN -->
                <x-chart-container title="📈 Tren Pendapatan 30 Hari Terakhir">
                    <canvas id="grafikPendapatan"></canvas>
                </x-chart-container>
                
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    
    <script>
        // Data untuk grafik tren pendapatan
        const grafikData = @json($grafikData);
        
        const ctx = document.getElementById('grafikPendapatan').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: grafikData.map(d => d.tanggal),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: grafikData.map(d => d.total),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: window.matchMedia('(prefers-color-scheme: dark)').matches ? '#e5e7eb' : '#374151'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: window.matchMedia('(prefers-color-scheme: dark)').matches ? '#e5e7eb' : '#374151',
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: window.matchMedia('(prefers-color-scheme: dark)').matches ? '#374151' : '#e5e7eb'
                        }
                    },
                    x: {
                        ticks: {
                            color: window.matchMedia('(prefers-color-scheme: dark)').matches ? '#e5e7eb' : '#374151'
                        },
                        grid: {
                            color: window.matchMedia('(prefers-color-scheme: dark)').matches ? '#374151' : '#e5e7eb'
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>