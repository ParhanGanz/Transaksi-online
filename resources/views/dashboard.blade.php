<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
            <i class="fas fa-tachometer-alt text-blue-600"></i> 📊 Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ✅ Ringkasan Cepat --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                {{-- Total Produk --}}
                <div class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Total Produk</p>
                            <p class="text-3xl font-extrabold">{{ $productsCount }}</p>
                        </div>
                        <i class="fas fa-boxes fa-2x opacity-80"></i>
                    </div>
                </div>

                {{-- Total Supplier --}}
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Total Supplier</p>
                            <p class="text-3xl font-extrabold">{{ $suppliersCount }}</p>
                        </div>
                        <i class="fas fa-truck fa-2x opacity-80"></i>
                    </div>
                </div>

                {{-- Transaksi Bulan Ini --}}
                <div class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Transaksi Bulan Ini</p>
                            <p class="text-3xl font-extrabold">{{ $transactionsThisMonth }}</p>
                        </div>
                        <i class="fas fa-receipt fa-2x opacity-80"></i>
                    </div>
                </div>

                {{-- Omzet Bulan Ini --}}
                <div class="bg-gradient-to-r from-pink-500 to-red-500 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Omzet Bulan Ini</p>
                            <p class="text-3xl font-extrabold">
                                Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}
                            </p>
                        </div>
                        <i class="fas fa-coins fa-2x opacity-80"></i>
                    </div>
                </div>

            </div>

            {{-- 📈 Card Grafik Omzet --}}
            <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-100 mb-8">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-line text-blue-600"></i> Omzet 7 Hari Terakhir
                </h3>
                <canvas id="omzetChart" height="120"></canvas>
            </div>

            {{-- 📦 Produk Terlaris --}}
            <div class="bg-white p-6 rounded-lg shadow mb-8">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-fire text-red-500"></i> Produk Terlaris Bulan Ini
                </h3>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-right">Jumlah Terjual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($bestProducts as $bp)
                            <tr>
                                <td class="px-3 py-2">{{ $bp->product->name }}</td>
                                <td class="px-3 py-2 text-right font-semibold text-blue-600">{{ $bp->total_sold }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-3 py-4 text-center text-gray-500">Belum ada data penjualan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ⚠️ Stok Menipis --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-yellow-500"></i> Stok Menipis (< 5)
                </h3>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-right">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($lowStockProducts as $lp)
                            <tr class="{{ $lp->stock == 0 ? 'bg-red-50' : '' }}">
                                <td class="px-3 py-2 font-medium">{{ $lp->name }}</td>
                                <td class="px-3 py-2 text-right font-bold {{ $lp->stock == 0 ? 'text-red-600' : 'text-yellow-600' }}">
                                    {{ $lp->stock }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-3 py-4 text-center text-gray-500">Tidak ada produk yang stoknya menipis</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://kit.fontawesome.com/a2e0ad6c5f.js" crossorigin="anonymous"></script>
    <script>
        const ctx = document.getElementById('omzetChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($days),
                datasets: [{
                    label: 'Omzet Harian (Rp)',
                    data: @json($omzet),
                    borderColor: 'rgba(59, 130, 246, 1)',
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: { color: '#374151' }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#374151' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#374151',
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>