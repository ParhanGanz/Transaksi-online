<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">📦 Kelola Supplier</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                <a href="{{ route('suppliers.create') }}" 
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                   ➕ Tambah Supplier
                </a>

                @if(session('success'))
                    <div class="mt-3 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full mt-4 border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2">Nama</th>
                            <th class="border px-4 py-2">Email</th>
                            <th class="border px-4 py-2">Telepon</th>
                            <th class="border px-4 py-2">Alamat</th>
                            <th class="border px-4 py-2">Deskripsi</th>
                            <th class="border px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $s)
                        <tr>
                            <td class="border px-4 py-2">{{ $s->name }}</td>
                            <td class="border px-4 py-2">{{ $s->email }}</td>
                            <td class="border px-4 py-2">{{ $s->phone }}</td>
                            <td class="border px-4 py-2">{{ $s->address }}</td>
                            <td class="border px-4 py-2">{{ $s->description }}</td>
                            <td class="border px-4 py-2 flex gap-2">
                                <a href="{{ route('suppliers.edit', $s) }}" 
                                   class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500">✏ Edit</a>
                                <form action="{{ route('suppliers.destroy', $s) }}" method="POST" onsubmit="return confirm('Yakin hapus supplier ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-4 text-gray-500">Belum ada supplier</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>