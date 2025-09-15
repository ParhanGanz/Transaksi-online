<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <i class="fas fa-file-invoice text-blue-600"></i>
                Detail Transaksi - {{ $transaction->code }}
            </h2>
            <a href="{{ route('transactions.index') }}"
               class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 shadow-sm flex items-center gap-2 transition">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                <!-- Informasi Transaksi -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold mb-3 flex items-center gap-2 text-gray-700">
                        <i class="fas fa-info-circle text-indigo-600"></i> Informasi Transaksi
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-2 text-sm text-gray-700">
                        <p><i class="fas fa-qrcode text-blue-500 mr-2"></i><strong>Kode:</strong> {{ $transaction->code }}</p>
                        <p><i class="fas fa-calendar-alt text-green-500 mr-2"></i><strong>Tanggal:</strong> {{ $transaction->transacted_at->format('d M Y H:i') }}</p>
                        <p>
                            <i class="fas fa-check-circle text-emerald-500 mr-2"></i><strong>Status:</strong> 
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $transaction->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Daftar Produk -->
                <h3 class="text-lg font-bold mb-3 flex items-center gap-2 text-gray-700">
                    <i class="fas fa-boxes text-orange-500"></i> Daftar Produk
                </h3>
                <div class="overflow-hidden border border-gray-200 rounded-lg shadow-sm">
                    <table class="w-full text-sm">
                        <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                            <tr>
                                <th class="px-4 py-2 text-left">Produk</th>
                                <th class="px-4 py-2 text-center">Harga</th>
                                <th class="px-4 py-2 text-center">Qty</th>
                                <th class="px-4 py-2 text-right">Subtotal</th>
                                <th class="px-4 py-2 text-right text-red-200">Diskon</th>
                                <th class="px-4 py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transaction->items as $it)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-2">{{ $it->product?->name }}</td>
                                    <td class="px-4 py-2 text-center">Rp {{ number_format($it->price,0,',','.') }}</td>
                                    <td class="px-4 py-2 text-center">{{ $it->qty }}</td>
                                    <td class="px-4 py-2 text-right">Rp {{ number_format($it->subtotal,0,',','.') }}</td>
                                    <td class="px-4 py-2 text-right text-red-600">- Rp {{ number_format($it->discount_amount,0,',','.') }}</td>
                                    <td class="px-4 py-2 text-right font-semibold text-blue-700">Rp {{ number_format($it->final_subtotal,0,',','.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100">
                                <td colspan="5" class="px-4 py-2 text-right font-medium">Subtotal</td>
                                <td class="px-4 py-2 text-right">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="bg-gray-100 text-red-600">
                                <td colspan="5" class="px-4 py-2 text-right font-medium">Diskon Total</td>
                                <td class="px-4 py-2 text-right">- Rp {{ number_format($transaction->discount_total, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="bg-gray-200 font-bold">
                                <td colspan="5" class="px-4 py-2 text-right">Total Bayar</td>
                                <td class="px-4 py-2 text-right text-green-600">
                                    Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('transactions.pdf', $transaction->id) }}" 
                       class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md hover:opacity-90 transition flex items-center gap-2">
                        <i class="fas fa-file-pdf"></i> Cetak PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>