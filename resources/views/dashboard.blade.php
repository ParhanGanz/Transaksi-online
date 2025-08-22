<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Statistik</h1>
                    <p class="text-sm text-gray-600 mb-6">Selamat datang! Berikut adalah ringkasan singkat dari data Anda.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                        {{-- Card 1 --}}
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-md flex items-center justify-between transition-all hover:scale-105">
                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase">{{ __('Total Penjualan') }}</h3>
                                <p class="text-2xl font-bold text-gray-900 mt-1">Rp12.5 Juta</p>
                            </div>
                            <div class="p-1 bg-blue-100 rounded-full text-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10v11m6-9v9m6-10v10m6-8v8m-18 4h20M4 16h16" />
                                </svg>
                            </div>
                        </div>

                        {{-- Card 2 --}}
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-md flex items-center justify-between transition-all hover:scale-105">
                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase">{{ __('Total Produk') }}</h3>
                                <p class="text-2xl font-bold text-gray-900 mt-1">325</p>
                            </div>
                            <div class="p-1 bg-green-100 rounded-full text-green-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M3 12h18M3 18h18" />
                                </svg>
                            </div>
                        </div>

                        {{-- Card 3 --}}
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-md flex items-center justify-between transition-all hover:scale-105">
                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase">{{ __('Total Pengguna') }}</h3>
                                <p class="text-2xl font-bold text-gray-900 mt-1">1,250</p>
                            </div>
                            <div class="p-1 bg-yellow-100 rounded-full text-yellow-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a2 2 0 100 3.292 2 2 0 000-3.292zM7 19.385l-1.5 1.5M17 19.385l1.5 1.5M12 12l.001 5.001M18.5 7.5a2 2 0 100-4 2 2 0 000 4zM5.5 7.5a2 2 0 100-4 2 2 0 000 4z" />
                                </svg>
                            </div>
                        </div>

                        {{-- Card 4 --}}
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-md flex items-center justify-between transition-all hover:scale-105">
                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase">{{ __('Pendapatan Hari Ini') }}</h3>
                                <p class="text-2xl font-bold text-gray-900 mt-1">Rp500 Ribu</p>
                            </div>
                            <div class="p-1 bg-purple-100 rounded-full text-purple-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3 .895 3 2s-1.343 2-3 2S9 11.105 9 10s1.343-2 3-2z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v8m-4-8h8" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        {{-- Grafik Bar --}}
                        <div class="bg-white rounded-lg p-6 shadow-md border border-gray-200">
                            <h3 class="font-semibold text-lg text-gray-800 mb-4">{{ __('Penjualan Bulanan') }}</h3>
                            <canvas id="monthlySalesChart"></canvas>
                        </div>

                        {{-- Grafik Pie --}}
                        <div class="bg-white rounded-lg p-6 shadow-md border border-gray-200">
                            <h3 class="font-semibold text-lg text-gray-800 mb-4">{{ __('Kategori Terpopuler') }}</h3>
                            <canvas id="popularCategoriesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Data for monthly sales chart
        const monthlySalesData = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                label: 'Penjualan',
                backgroundColor: 'rgba(59, 130, 246, 0.6)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1,
                data: [120, 150, 200, 180, 250, 220],
            }]
        };

        const monthlySalesConfig = {
            type: 'bar',
            data: monthlySalesData,
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        };

        new Chart(
            document.getElementById('monthlySalesChart'),
            monthlySalesConfig
        );

        // Data for popular categories chart
        const popularCategoriesData = {
            labels: ['Elektronik', 'Pakaian', 'Makanan', 'Perkakas'],
            datasets: [{
                label: 'Jumlah Produk',
                data: [45, 30, 15, 10],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.6)',
                    'rgba(16, 185, 129, 0.6)',
                    'rgba(245, 158, 11, 0.6)',
                    'rgba(239, 68, 68, 0.6)',
                ],
                borderColor: [
                    'rgba(59, 130, 246, 1)',
                    'rgba(16, 185, 129, 1)',
                    'rgba(245, 158, 11, 1)',
                    'rgba(239, 68, 68, 1)',
                ],
                borderWidth: 1,
            }]
        };

      const popularCategoriesConfig = {
    type: 'line', // Mengubah 'doughnut' menjadi 'line'
    data: popularCategoriesData,
    options: {
        responsive: true,
    }
};

        new Chart(
            document.getElementById('popularCategoriesChart'),
            popularCategoriesConfig
        );
    });
</script>