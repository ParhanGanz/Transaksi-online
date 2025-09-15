<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-6 shadow-xl">
            <h2 class="font-bold text-3xl text-white flex items-center gap-3">
                <i class="fas fa-box"></i>
                {{ __('Daftar Produk') }}
            </h2>
        </div>

        {{-- Flash Messages --}}
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Peringatan!</strong> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl p-6 md:p-8 animate__animated animate__fadeInUp">

                {{-- Notifikasi Sukses --}}
                @if(session('success'))
                    <div class="mb-6 p-4 md:p-5 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg flex items-center gap-3 transform transition-all duration-300 hover:shadow-lg animate__animated animate__fadeInDown">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                        <span class="font-medium text-lg">{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Tombol Tambah Produk --}}
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 mb-6 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-full shadow-lg transition duration-300 transform hover:scale-105">
                   <i class="fas fa-plus"></i> Tambah Produk
                </a>

                {{-- Tabel Produk --}}
                <div class="overflow-x-auto rounded-xl shadow-2xl border border-gray-200">
                    <table class="min-w-full border-collapse text-left">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-sm border-b border-gray-200">
                            <tr>
                                <th class="px-4 md:px-6 py-3 border-r text-center">No</th>
                                <th class="px-4 md:px-6 py-3 border-r text-center">Gambar</th>
                                <th class="px-4 md:px-6 py-3 border-r">Nama</th>
                                <th class="px-4 md:px-6 py-3 border-r">Kategori</th>
                                <th class="px-4 md:px-6 py-3 border-r">Supplier</th>
                                <th class="px-4 md:px-6 py-3 border-r">Harga</th>
                                <th class="px-4 md:px-6 py-3 border-r">Stok</th>
                                <th class="px-4 md:px-6 py-3 border-r">Deskripsi</th>
                                <th class="px-4 md:px-6 py-3 border-r text-center">Status</th>
                                <th class="px-4 md:px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @forelse($products as $product)
                                <tr class="hover:bg-blue-50 even:bg-gray-50 transition duration-200 ease-in-out">
                                    <td class="px-4 md:px-6 py-3 border-r text-center font-medium text-gray-600">{{ $loop->iteration }}</td>
                                    
                                    {{-- Kolom Gambar --}}
                                    <td class="px-4 md:px-6 py-3 border-r text-center">
                                        @if($product->image && file_exists(storage_path('app/public/' . $product->image)))
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-20 h-20 object-cover rounded-md mx-auto shadow-md transition-transform duration-200 hover:scale-110">
                                        @else
                                            <img src="https://via.placeholder.com/80?text=No+Image"
                                                 alt="No Image"
                                                 class="w-20 h-20 object-cover rounded-md mx-auto shadow-md">
                                        @endif
                                    </td>

                                    <td class="px-4 md:px-6 py-3 border-r font-semibold text-gray-800">{{ $product->name }}</td>
                                    <td class="px-4 md:px-6 py-3 border-r">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 text-xs rounded-full bg-purple-100 text-purple-700 font-medium">
                                            <i class="fas fa-tag"></i> {{ $product->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-4 md:px-6 py-3 border-r">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 font-medium">
                                            <i class="fas fa-industry"></i> {{ $product->supplier->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-4 md:px-6 py-3 border-r text-green-600 font-bold">
                                        <i class="fas fa-money-bill-wave"></i> Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 md:px-6 py-3 border-r text-center font-semibold text-gray-700">
                                        <i class="fas fa-cubes text-gray-500"></i> {{ $product->stock }}
                                    </td>
                                    <td class="px-4 md:px-6 py-3 border-r text-gray-500">{{ $product->description }}</td>
                                    <td class="px-4 md:px-6 py-3 border-r text-center">
                                        @if($product->is_active)
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium animate-pulse">
                                                <i class="fas fa-check-circle"></i> Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">
                                                <i class="fas fa-times-circle"></i> Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 md:px-6 py-3 text-center space-x-2">
                                        {{-- Tombol Detail --}}
                                        <a href="{{ route('products.show', $product) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1 text-sm text-gray-700 border border-gray-400 rounded-md hover:bg-gray-100 hover:scale-105 transition duration-150"
                                           title="Detail">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1 text-sm text-blue-600 border border-blue-600 rounded-md hover:bg-blue-50 hover:scale-105 transition duration-150"
                                           title="Edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1 text-sm text-red-600 border border-red-600 rounded-md hover:bg-red-50 hover:scale-105 transition duration-150"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-10 text-gray-500 italic text-lg">
                                        <i class="fas fa-box-open mr-2"></i> Belum ada produk yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>