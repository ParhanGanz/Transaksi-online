<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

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
            ->get(['id', 'name', 'price', 'stock']);

        return view('transactions.create', compact('products'));
    }

  public function store(Request $request)
{
    // Validasi (tambahkan items.*.discount)
    $validated = $request->validate([
        'transacted_at'         => ['required', 'date'],
        'notes'                 => ['nullable', 'string', 'max:1000'],
        'items'                 => ['required', 'array', 'min:1'],
        'items.*.product_id'    => ['required', 'exists:products,id'],
        'items.*.qty'           => ['required', 'integer', 'min:1'],
        'items.*.discount'      => ['nullable','integer','min:0'], // terima diskon dari form
    ], [
        'items.required' => 'Minimal 1 produk harus ditambahkan.',
    ]);

    $transaction = DB::transaction(function () use ($validated) {
        $code = 'TRX-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4));

        $totalSubtotal = 0;
        $totalDiscount = 0;
        $totalFinal    = 0;
        $itemsData     = [];

        foreach ($validated['items'] as $row) {
            /** @var \App\Models\Product $product */
            $product = Product::lockForUpdate()->find($row['product_id']);

            if (!$product) {
                abort(422, "Produk tidak ditemukan.");
            }

            if ($product->stock < (int)$row['qty']) {
                abort(422, "Stok produk {$product->name} tidak mencukupi (stok {$product->stock}).");
            }

            $qty      = (int) $row['qty'];
            $price    = (int) $product->price;
            $subtotal = $qty * $price;

            // Ambil diskon dari request jika ada; kalau tidak ada, pakai fallback otomatis (Rp1000/pcs)
            $discountFromRequest = array_key_exists('discount', $row) ? (int)$row['discount'] : null;

            // fallback: kalau kamu ingin pakai per-product discount, ganti 1000 dengan $product->discount_per_item
            if ($discountFromRequest !== null) {
                $discount = $discountFromRequest;
            } else {
                // default automatic rule: Rp1.000 per pcs
                $discount = $qty * 1000;
            }

            // Safety: jangan sampai diskon melebihi subtotal
            if ($discount > $subtotal) {
                $discount = $subtotal;
            }

            $finalSubtotal = $subtotal - $discount;

            $totalSubtotal += $subtotal;
            $totalDiscount += $discount;
            $totalFinal    += $finalSubtotal;

            $itemsData[] = [
                'product_id'      => $product->id,
                'qty'             => $qty,
                'price'           => $price,
                'subtotal'        => $subtotal,
                'discount_amount' => $discount,
                'final_subtotal'  => $finalSubtotal,
                'created_at'      => now(),
                'updated_at'      => now(),
            ];

            // kurangi stok
            $product->decrement('stock', $qty);
        }

        $transaction = Transaction::create([
            'code'           => $code,
            'user_id'        => Auth::id(),
            'transacted_at'  => $validated['transacted_at'],
            'subtotal'       => $totalSubtotal,
            'discount_total' => $totalDiscount,
            'total_price'    => $totalFinal,
            'paid_amount'    => 0,
            'change_amount'  => 0,
            'status'         => 'completed',
            'notes'          => $validated['notes'] ?? null,
        ]);

        foreach ($itemsData as &$i) {
            $i['transaction_id'] = $transaction->id;
        }
        TransactionItem::insert($itemsData);

        return $transaction;
    });

    return redirect()
        ->route('transactions.show', $transaction->id)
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
        DB::transaction(function () use ($transaction) {
            $transaction->load('items.product');

            // kembalikan stok
            foreach ($transaction->items as $item) {
                $item->product->increment('stock', $item->qty);
            }

            // hapus transaksi + items
            $transaction->items()->delete();
            $transaction->delete();
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus & stok dikembalikan.');
    }

    public function pdf(Transaction $transaction)
    {
        $transaction->load('items.product');

        $pdf = Pdf::loadView('transactions.pdf', compact('transaction'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $transaction->code . '.pdf');
    }
}