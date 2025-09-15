<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">✏ Edit Supplier</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block">Nama</label>
                        <input type="text" name="name" value="{{ $supplier->name }}" class="w-full border rounded p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block">Email</label>
                        <input type="email" name="email" value="{{ $supplier->email }}" class="w-full border rounded p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block">Telepon</label>
                        <input type="text" name="phone" value="{{ $supplier->phone }}" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block">Alamat</label>
                        <textarea name="address" class="w-full border rounded p-2">{{ $supplier->address }}</textarea>
                    </div>
                       <div class="mb-3">
                    <label class="block">Deskripsi</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('suppliers.index') }}" class="px-4 py-2 bg-gray-300 rounded">⬅ Kembali</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">💾 Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>