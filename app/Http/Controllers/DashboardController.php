<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $now = now();
        $startOfMonth = $now->clone()->startOfMonth();
        $endOfMonth = $now->clone()->endOfMonth();

        // 1. Ringkasan bulan ini (1 query)
        $summary = $user->transactions()
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as total_income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as total_expense
            ")
            ->first();

        $totalIncome = (float) $summary->total_income;
        $totalExpense = (float) $summary->total_expense;
        $balance = $totalIncome - $totalExpense;

        // 2. Grafik tren 6 bulan terakhir (1 query)
        $sixMonthsAgo = $now->clone()->subMonths(6)->startOfMonth();
        $raw = $user->transactions()
            ->whereBetween('transaction_date', [$sixMonthsAgo, $endOfMonth])
            ->selectRaw("
                YEAR(transaction_date) as year,
                MONTH(transaction_date) as month,
                type,
                SUM(amount) as total
            ")
            ->groupBy('year', 'month', 'type')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $byKey = $raw->keyBy(fn($i) => "{$i->year}-{$i->month}-{$i->type}");

        $monthlyTrend = collect(range(5, 0))->map(function ($i) use ($byKey, $now) {
            $date = $now->clone()->subMonths($i);
            $key = $date->format('Y-n');
            return [
                'month'   => $date->format('M Y'),
                'income'  => (float) ($byKey["{$key}-income"]?->total ?? 0),
                'expense' => (float) ($byKey["{$key}-expense"]?->total ?? 0),
            ];
        })->values();

        // 3. Breakdown pengeluaran per kategori bulan ini (1 query)
        $expenseByCategory = $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->selectRaw("category_id, SUM(amount) as total")
            ->groupBy('category_id')
            ->with('category:id,name')
            ->get();

        $grandTotal = $expenseByCategory->sum('total');
        $categoryBreakdown = $expenseByCategory->map(fn($item) => [
            'name'       => $item->category->name,
            'total'      => (float) $item->total,
            'percentage' => $grandTotal > 0 ? round(($item->total / $grandTotal) * 100, 1) : 0,
        ]);

        // 4. 5 transaksi terbaru (1 query)
        $recentTransactions = $user->transactions()
            ->with('category:id,name')
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalIncome', 'totalExpense', 'balance',
            'monthlyTrend', 'categoryBreakdown', 'recentTransactions'
        ));
    }
}
