<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::withCount('items')
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        // Ambil produk aktif untuk pilihan
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id','name','price','stock']);

        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        // Validasi struktur array
        $validated = $request->validate([
            'transacted_at'         => ['required','date'],
            'notes'                 => ['nullable','string','max:1000'],
            'items'                 => ['required','array','min:1'],
            'items.*.product_id'    => ['required','exists:products,id'],
            'items.*.qty'           => ['required','integer','min:1'],
        ], [
            'items.required' => 'Minimal 1 produk harus ditambahkan.',
        ]);

        // Proses atomik: simpan transaksi + kurangi stok
        DB::transaction(function () use ($validated, &$transaction) {
            $code = 'TRX-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4));

            $total = 0;
            $itemsData = [];

            // Cek stok & hitung subtotal
            foreach ($validated['items'] as $row) {
                /** @var \App\Models\Product $product */
                $product = Product::lockForUpdate()->find($row['product_id']); // kunci baris saat update stok

                if (!$product) {
                    abort(422, 'Produk tidak ditemukan.');
                }
                if ($product->stock < (int)$row['qty']) {
                    abort(422, "Stok produk {$product->name} tidak mencukupi (stok {$product->stock}).");
                }

                $qty     = (int) $row['qty'];
                $price   = (int) $product->price;      // harga saat ini
                $subtotal= $qty * $price;

                $total  += $subtotal;

                // Persiapkan item untuk insert massal
                $itemsData[] = [
                    'product_id' => $product->id,
                    'qty'        => $qty,
                    'price'      => $price,
                    'subtotal'   => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Kurangi stok
                $product->decrement('stock', $qty);
            }

            // Simpan transaksi header
            $transaction = Transaction::create([
                'code'          => $code,
                'user_id'       => Auth::id(),
                'transacted_at' => $validated['transacted_at'],
                'total_price'   => $total,
                'paid_amount'   => 0,
                'change_amount' => 0,
                'status'        => 'completed',
                'notes'         => $validated['notes'] ?? null,
            ]);

            // Simpan items
            foreach ($itemsData as &$i) {
                $i['transaction_id'] = $transaction->id;
            }
            TransactionItem::insert($itemsData);
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan.');
    }

  public function show(Transaction $transaction)
{
    // pastikan relasi dengan items sudah ada
    $transaction->load('items.product');

    return view('transactions.show', compact('transaction'));
}

    public function destroy(Transaction $transaction)
    {
        // (Opsional) kembalikan stok jika transaksi dibatalkan
        DB::transaction(function () use ($transaction) {
            $transaction->load('items.product');

            foreach ($transaction->items as $item) {
                $item->product->increment('stock', $item->qty);
            }

            $transaction->delete();
        });

        return back()->with('success', 'Transaksi berhasil dihapus & stok dikembalikan.');
    }
}