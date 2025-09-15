<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✏️ Edit Produk: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow p-6">
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category_id" class="mt-1 w-full rounded border-gray-300" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id)==$cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                   class="mt-1 w-full rounded border-gray-300" required>
                            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                            <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}"
                                   class="mt-1 w-full rounded border-gray-300" required>
                            @error('price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                                   class="mt-1 w-full rounded border-gray-300" required>
                            @error('stock') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded"
                                   @checked(old('is_active', $product->is_active))>
                            <label for="is_active" class="text-sm text-gray-700">Aktif</label>
                        </div>
                    </div>

                    <div class="mb-4">
    <label for="supplier_id" class="block text-gray-700">Supplier</label>
    <select name="supplier_id" id="supplier_id" class="w-full border rounded px-3 py-2">
        @foreach($suppliers as $supplier)
            <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>
                {{ $supplier->name }}
            </option>
        @endforeach
    </select>
</div>


                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea name="description" rows="4" class="mt-1 w-full rounded border-gray-300"
                        >{{ old('description', $product->description) }}</textarea>
                        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Gambar</label>
                        <input type="file" name="image" class="mt-1 w-full rounded border-gray-300">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="mt-3 h-28 rounded object-cover" alt="">
                        @endif
                        @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded border text-gray-700">Batal</a>
                        <button class="px-4 py-2 rounded border text-gray-700">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>