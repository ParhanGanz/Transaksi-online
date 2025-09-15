<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $days = collect();
        $omzet = collect();

        // Loop 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $days->push($day->format('d M'));

            $total = Transaction::whereDate('transacted_at', $day->toDateString())
                ->sum('total_price');

            $omzet->push($total);
        }

        // ➕ Tambahan Ringkasan Cepat
        $start = now()->startOfMonth();
        $end   = now()->endOfMonth();

        $productsCount          = Product::count();
        $suppliersCount         = Supplier::count();
        $transactionsThisMonth  = Transaction::where('status','completed')
                                    ->whereBetween('transacted_at', [$start, $end])
                                    ->count();
        $revenueThisMonth       = Transaction::where('status','completed')
                                    ->whereBetween('transacted_at', [$start, $end])
                                    ->sum('total_price');

        // 🔥 Produk terlaris (Top 5 bulan ini)
        $bestProducts = TransactionItem::select('product_id', DB::raw('SUM(qty) as total_sold'))
            ->with('product')
            ->whereHas('transaction', function($q) use ($start, $end) {
                $q->whereBetween('transacted_at', [$start, $end]);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // ⚠️ Stok Menipis (< 5)
        $lowStockProducts = Product::where('stock', '<', 5)
            ->orderBy('stock', 'asc')
            ->get();

        return view('dashboard', [
            'days'                  => $days,
            'omzet'                 => $omzet,
            'productsCount'         => $productsCount,
            'suppliersCount'        => $suppliersCount,
            'transactionsThisMonth' => $transactionsThisMonth,
            'revenueThisMonth'      => $revenueThisMonth,
            'bestProducts'          => $bestProducts,
            'lowStockProducts'      => $lowStockProducts, // ➕ kirim ke view
        ]);
    }
}
