<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🧾 Detail Transaksi - {{ $transaction->code }}
            </h2>
            <a href="{{ route('transactions.index') }}"
               class="px-4 py-2 rounded border text-gray-700 hover:bg-gray-100 transition">
                ⬅ Kembali
            </a>
        </div>
    </x-slot>
<br>
<br>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Informasi Transaksi</h3>
                    <p><strong>Kode:</strong> {{ $transaction->code }}</p>
                    <p><strong>Tanggal:</strong> {{ $transaction->transacted_at->format('d M Y H:i') }}</p>
                    <p><strong>Status:</strong> 
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $transaction->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </p>
                </div>

                <h3 class="text-lg font-semibold mb-2">Daftar Produk</h3>
                <table class="w-full text-sm border rounded-lg overflow-hidden">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="border px-4 py-2 text-left">Produk</th>
                            <th class="border px-4 py-2 text-center">Harga</th>
                            <th class="border px-4 py-2 text-right">Qty</th>
                            <th class="border px-4 py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                <tbody class="divide-y">
                            @foreach($transaction->items as $it)
                                <tr>
                                    <td class="px-3 py-2">{{ $it->product?->name }}</td>
                                    <td class="px-3 py-2">Rp {{ number_format($it->price,0,',','.') }}</td>
                                    <td class="px-3 py-2">{{ $it->qty }}</td>
                                    <td class="px-3 py-2 font-medium text-blue-700">Rp {{ number_format($it->subtotal,0,',','.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    <tfoot>
                        <tr class="bg-gray-100 font-semibold">
                            <td colspan="3" class="border px-4 py-2 text-right">Total</td>
                            <td class="border px-4 py-2 text-right">
                                Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="mt-6 flex justify-end gap-3">
                    <button onclick="window.print()" 
                            class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50 transition">
                        🖨 Cetak Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
