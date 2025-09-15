<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-6 shadow-xl">
            <h2 class="font-bold text-3xl text-white flex items-center gap-3">
                <i class="fas fa-eye"></i>
                {{ __('Detail Produk') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl p-6 md:p-8">

           {{-- Gambar Produk --}}
@if($product->image)
    <div class="mb-6 flex justify-center">
        <img src="{{ asset('storage/' . $product->image) }}" 
             alt="{{ $product->name }}" 
             class="rounded-2xl shadow-lg w-80 h-80 object-cover">
    </div>
@else
    <div class="mb-6 flex justify-center">
        <div class="w-80 h-80 flex items-center justify-center bg-gray-200 rounded-2xl text-gray-500">
            <i class="fas fa-image text-5xl"></i>
        </div>
    </div>
@endif


                {{-- Detail Produk --}}
                <div class="space-y-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-box"></i> {{ $product->name }}
                        </h3>
                        <p class="text-gray-600 mt-1">{{ $product->description }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-4 bg-gray-50 rounded-lg shadow-inner">
                            <p class="text-sm text-gray-500">Kategori</p>
                            <p class="font-semibold text-gray-800">
                                <i class="fas fa-tag"></i> {{ $product->category->name }}
                            </p>
                        </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-4 bg-gray-50 rounded-lg shadow-inner">
                            <p class="text-sm text-gray-500">Supplier</p>
                            <p class="font-semibold text-gray-800">
                                <i class="fas fa-tag"></i> {{ $product->supplier->name }}
                            </p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg shadow-inner">
                            <p class="text-sm text-gray-500">Harga</p>
                            <p class="font-semibold text-green-600">
                                <i class="fas fa-money-bill-wave"></i> Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg shadow-inner">
                            <p class="text-sm text-gray-500">Stok</p>
                            <p class="font-semibold text-gray-800">
                                <i class="fas fa-cubes"></i> {{ $product->stock }}
                            </p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg shadow-inner">
                            <p class="text-sm text-gray-500">Status</p>
                            @if($product->is_active)
                                <span class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-medium animate-pulse">
                                    <i class="fas fa-check-circle"></i> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-full bg-red-100 text-red-700 font-medium">
                                    <i class="fas fa-times-circle"></i> Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tombol Kembali --}}
                <div class="mt-8 text-center">
                    <a href="{{ route('products.index') }}" 
                       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-700 hover:from-gray-600 hover:to-gray-800 text-white rounded-full shadow-lg transition duration-300 transform hover:scale-105">
                       <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>