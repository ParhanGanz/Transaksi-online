<x-app-layout>
   <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-6 shadow-xl">
            <h2 class="font-bold text-3xl text-white flex items-center gap-3">
                <i class="fas fa-box"></i>
                {{ __('Daftar Kategori') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 flex items-center p-4 rounded-lg bg-green-100 border border-green-400 text-green-700 shadow-md animate__animated animate__fadeIn">
                    <i class="fas fa-check-circle mr-3 text-xl"></i>
                    {{ session('success') }}
                </div>
            @endif

    

            <div class="mb-6">
                <a href="{{ route('categories.create') }}" 
                   class="inline-flex items-center px-6 py-3 rounded-full bg-blue-600 text-white font-semibold shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1 animate__animated animate__fadeInUp">
                    <i class="fas fa-plus mr-2"></i> Tambah Kategori
                </a>
            </div>

            <div class="overflow-hidden shadow-2xl rounded-2xl animate__animated animate__fadeInUp animate__delay-1s">
                <table class="w-full border-collapse">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md">
                        <tr class="uppercase text-sm leading-normal">
                            <th class="px-6 py-4 text-left">No</th>
                            <th class="px-6 py-4 text-left">Nama</th>
                            <th class="px-6 py-4 text-left">Deskripsi</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($categories as $category)
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition duration-200">
                                <td class="px-6 py-4 font-normal text-gray-700">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-800">{{ $category->name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $category->description }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('categories.edit', $category) }}" 
                                           class="text-blue-500 hover:text-blue-700 transition transform hover:scale-110"
                                           title="Edit">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" 
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-500 hover:text-red-700 transition transform hover:scale-110"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"
                                                    title="Hapus">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-10 text-gray-500">
                                    <i class="fas fa-info-circle mr-2 text-2xl"></i>
                                    <span class="text-lg">Belum ada kategori yang ditambahkan.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>