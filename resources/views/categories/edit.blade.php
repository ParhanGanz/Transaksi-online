<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kategori Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-medium">Nama Kategori</label>
                        <input type="text" name="name" id="name" value="{{ $category->name }}" 
                               class="w-full border rounded px-3 py-2" required>
                        @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-4">
                        <label for="description" class="block font-medium">Deskripsi</label>
                        <textarea name="description" id="description" class="w-full border rounded px-3 py-2">{{ $category->description }}</textarea>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-gray rounded">Update</button>
                        <a href="{{ route('categories.index') }}" class="ml-2 text-gray-600">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>