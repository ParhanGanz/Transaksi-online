<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('products.create') }}" 
                   class="px-4 py-2 rounded border text-gray-1000">
                   + Tambah Produk
                </a>
                <br>
                <br>
                <table class="min-w-full border border-gray-200 rounded-lg">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">NO</th>
                            <th class="px-4 py-2 border">Gambar</th>
                            <th class="px-4 py-2 border">Nama</th>
                            <th class="px-4 py-2 border">Kategori</th>
                            <th class="px-4 py-2 border">Harga</th>
                            <th class="px-4 py-2 border">Stok</th>
                            <th class="px-4 py-2 border">Deskripsi</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="border px-4 py-2 text-center">{{ $loop->iteration }}</td>
                                <td class="border px-4 py-2 text-center">
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-24 h-24 object-cover rounded-md mx-auto">
                                </td>
                                <td class="border px-4 py-2">{{ $product->name }}</td>
                                <td class="border px-4 py-2">{{ $product->category->name }}</td>
                                <td class="border px-4 py-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="border px-4 py-2">{{ $product->stock }}</td>
                                <td class="border px-4 py-2">{{ $product->description }}</td>  
                                <td class="border px-4 py-2">{{ $product->is_active }}</td>  
                                <td class="border px-4 py-2">
                                    <span class="px-2 py-1 rounded text-white {{ $product->status == 'Aktif' ? 'bg-green-500' : 'bg-red-500' }}">
                                        {{ $product->status }}
                                    </span>
                                </td>
                                <td class="border px-4 py-2 text-center">
                                    <a href="{{ route('products.edit', $product) }}" 
                                       class="px-4 py-2 rounded border text-blue-700">✏Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" 
                                          method="POST" class="inline">
                                          <br>
                                          
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-4 py-2 rounded border text-gray-1000"
                                                onclick="return confirm('Hapus produk ini?')">
                                            🗑 Hapus 
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">Belum ada produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>