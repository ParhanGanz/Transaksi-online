<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Kategori Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="mb-4 text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ route('categories.create') }}" 
                       class="px-4 py-2 rounded border text-gray-1000">
                       + Tambah Kategori
                    </a>
                   <br>
                   <br>
                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-200 text-left">
                            <thead>
                                <tr class="bg-gray-100 text-gray-700 uppercase text-sm">
                                    <th class="px-6 py-3 border">NO</th>
                                    <th class="px-6 py-3 border">Nama</th>
                                    <th class="px-6 py-3 border">Deskripsi</th>
                                    <th class="px-6 py-3 border">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border px-6 py-4">{{ $loop->iteration }}</td>
                                        <td class="border px-6 py-4">{{ $category->name }}</td>
                                        <td class="border px-6 py-4">{{ $category->description }}</td>
                                        <td class="border px-6 py-4">
                                            <a href="{{ route('categories.edit', $category) }}" 
                                               class="text-blue-600 hover:underline">Edit</a>
                                            <form action="{{ route('categories.destroy', $category) }}" 
                                                  method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="text-red-600 ml-2 hover:underline"
                                                    onclick="return confirm('Hapus kategori ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-gray-500">
                                            Belum ada kategori
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>