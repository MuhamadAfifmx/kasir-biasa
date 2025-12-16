<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;

class AdminTransactionController extends Controller
{
    /**
     * 📊 Halaman index: Grafik harian transaksi (7 hari terakhir)
     */
    public function index()
    {
        $today = Carbon::today();
        $weekAgo = $today->copy()->subDays(6); // 7 hari termasuk hari ini

        // Ambil transaksi 7 hari terakhir
        $transactions = Transaction::whereDate('created_at', '>=', $weekAgo)
            ->with('items.product') // eager load product untuk hitung quantity
            ->orderBy('created_at')
            ->get();

        // Group transaksi per hari
        $chartData = $transactions->groupBy(function ($trx) {
            return $trx->created_at->format('Y-m-d');
        })->map(function ($trxGroup, $date) {
            $revenue = $trxGroup->sum('total'); // total pendapatan per hari
            $totalProducts = $trxGroup->sum(function($trx) {
                return $trx->items->sum('quantity'); // jumlah produk terjual
            });

            return [
                'date' => $date,
                'revenue' => $revenue,
                'totalProducts' => $totalProducts,
            ];
        })->values();

        // Total keseluruhan minggu ini
        $weeklyRevenue = $chartData->sum('revenue');
        $weeklyProductsSold = $chartData->sum('totalProducts');

        return view('admin.transactions.index', compact(
            'chartData', 'weeklyRevenue', 'weeklyProductsSold'
        ));
    }

    /**
     * 🔍 Halaman show: Detail transaksi per tanggal
     */
    public function show($date)
    {
        $transactions = Transaction::whereDate('created_at', $date)
            ->with('items.product')
            ->get();

        return view('admin.transactions.show', compact('transactions', 'date'));
    }
}
