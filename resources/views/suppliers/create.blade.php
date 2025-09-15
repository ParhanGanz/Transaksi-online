<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">➕ Tambah Supplier</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-lg mx-auto bg-white shadow rounded-lg p-6">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block">Nama</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <label class="block">Alamat</label>
                    <input type="text" name="address" class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block">Telepon</label>
                    <input type="text" name="phone" class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block">Deskripsi</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded">Kembali</a>
            </form>
        </div>
    </div>
</x-app-layout>
