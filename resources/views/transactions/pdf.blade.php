<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $transaction->code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body { font-family: DejaVu Sans, sans-serif; }
    </style>
</head>
<body class="p-8 bg-gray-50 text-gray-800 text-sm">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between border-b pb-4">
        <div>
            <h2 class="text-2xl font-bold flex items-center gap-2 text-indigo-700">
                <i class="fas fa-file-invoice"></i> Invoice Transaksi
            </h2>
            <p class="text-gray-600 text-xs mt-1">#{{ $transaction->code }}</p>
        </div>
        <div class="text-right text-xs text-gray-500">
            <p><i class="fas fa-calendar-alt text-blue-500"></i> {{ $transaction->transacted_at->format('d M Y H:i') }}</p>
            <p>
                <i class="fas fa-circle-check text-emerald-500"></i> 
                <span class="px-2 py-1 rounded-md text-white text-xs
                    {{ $transaction->status === 'completed' ? 'bg-emerald-500' : 'bg-gray-400' }}">
                    {{ ucfirst($transaction->status) }}
                </span>
            </p>
        </div>
    </div>

    <!-- Daftar Produk -->
    <h3 class="text-lg font-semibold mb-3 flex items-center gap-2 text-gray-700">
        <i class="fas fa-box-open text-orange-500"></i> Daftar Produk
    </h3>
    <div class="overflow-hidden border border-gray-200 rounded-lg">
        <table class="w-full text-sm">
            <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">Produk</th>
                    <th class="px-4 py-2 text-right">Harga</th>
                    <th class="px-4 py-2 text-center">Qty</th>
                    <th class="px-4 py-2 text-right">Subtotal</th>
                    <th class="px-4 py-2 text-right">Diskon</th>
                    <th class="px-4 py-2 text-right">Total Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($transaction->items as $it)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-2">{{ $it->product?->name }}</td>
                        <td class="px-4 py-2 text-right">Rp {{ number_format($it->price,0,',','.') }}</td>
                        <td class="px-4 py-2 text-center">{{ $it->qty }}</td>
                        <td class="px-4 py-2 text-right">Rp {{ number_format($it->subtotal,0,',','.') }}</td>
                        <td class="px-4 py-2 text-right text-red-600">- Rp {{ number_format($it->discount_amount,0,',','.') }}</td>
                        <td class="px-4 py-2 text-right font-medium text-blue-700">Rp {{ number_format($it->final_subtotal,0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-50">
                    <td colspan="5" class="px-4 py-2 text-right font-semibold">Subtotal</td>
                    <td class="px-4 py-2 text-right">Rp {{ number_format($transaction->subtotal,0,',','.') }}</td>
                </tr>
                <tr class="bg-gray-50">
                    <td colspan="5" class="px-4 py-2 text-right font-semibold">Total Diskon</td>
                    <td class="px-4 py-2 text-right text-red-600">- Rp {{ number_format($transaction->discount_total,0,',','.') }}</td>
                </tr>
                <tr class="bg-gray-100 font-bold">
                    <td colspan="5" class="px-4 py-2 text-right">Total Bayar</td>
                    <td class="px-4 py-2 text-right text-indigo-700">
                        Rp {{ number_format($transaction->total_price,0,',','.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Footer -->
    <div class="mt-6 text-xs text-gray-500 flex items-center justify-between">
        <p><i class="fas fa-clock mr-1"></i> Dicetak pada {{ now()->format('d M Y H:i') }}</p>
        <p class="italic">Terima kasih telah bertransaksi 🙏</p>
    </div>
</body>
</html>