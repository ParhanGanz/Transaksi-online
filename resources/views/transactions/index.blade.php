<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🧾 Transaksi Online
            </h2>
        </div>
    </x-slot>

    <br><br>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 text-green-700 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('transactions.create') }}" 
                class="inline-flex items-center gap-2 px-5 py-2 mb-4 bg-gradient-to-r from-blue-500 to-indigo-600 
                       hover:from-blue-600 hover:to-indigo-700 text-white rounded-md shadow-md 
                       transition duration-200 transform hover:scale-105">
                <i class="fas fa-plus"></i> Transaksi Baru
            </a>

            <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-gray-700">
                        <thead class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-4 text-left">Kode</th>
                                <th class="px-6 py-4 text-left">Tanggal</th>
                                <th class="px-6 py-4 text-left">Items</th>
                                <th class="px-6 py-4 text-left">Total</th>
                                <th class="px-6 py-4 text-left">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($transactions as $trx)
                                <tr onclick="window.location='{{ route('transactions.show', $trx) }}'"
                                    class="cursor-pointer hover:bg-gray-50 transition transform hover:scale-[1.01] active:scale-95 duration-200">
                                    
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $trx->code }}</td>
                                    <td class="px-6 py-4">{{ $trx->transacted_at->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4">{{ $trx->items_count }}</td>
                                    <td class="px-6 py-4 font-bold text-blue-700">
                                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-medium rounded-full
                                            {{ $trx->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center flex gap-4 justify-center" onclick="event.stopPropagation()">
                                        <a href="{{ route('transactions.show', $trx) }}"
                                           class="flex items-center gap-1 text-sky-600 hover:text-sky-800 transition">
                                            🔍 Lihat
                                        </a>
                                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST"
                                              onsubmit="return confirm('Hapus transaksi & kembalikan stok?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="flex items-center gap-1 text-red-600 hover:text-red-800 transition">
                                                🗑 Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>