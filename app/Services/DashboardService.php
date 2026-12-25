<?php

namespace App\Services;

use App\Models\StockTransaction;
use App\Models\User;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(
        private ProductRepository $products,
        private StockTransactionRepository $transactions,
    ) {}

    public function forUser(User $user, array $filters = []): array
    {
        $allProducts = $this->products->allWithStock();
        $lowStockProducts = $allProducts->filter(fn ($p) => $p->current_stock <= $p->minimum_stock)->values();

        $period = $filters['period'] ?? 'today';
        [$fromDate, $toDate, $periodLabel] = $this->resolvePeriod($period, $filters['from'] ?? null, $filters['to'] ?? null);

        $todayIn = (int) StockTransaction::query()
            ->whereDate('date', '>=', $fromDate)
            ->whereDate('date', '<=', $toDate)
            ->where('type', 'in')
            ->where('status', 'completed')
            ->sum('quantity');
        $todayOut = (int) StockTransaction::query()
            ->whereDate('date', '>=', $fromDate)
            ->whereDate('date', '<=', $toDate)
            ->where('type', 'out')
            ->where('status', 'completed')
            ->sum('quantity');

        $pendingIn = $this->transactions->pendingByType('in');
        $pendingOut = $this->transactions->pendingByType('out');

        return [
            'total_products' => $allProducts->count(),
            'total_stock_units' => $allProducts->sum(fn ($p) => $p->current_stock),
            'low_stock_products' => $lowStockProducts,
            'low_stock_count' => $lowStockProducts->count(),
            'today_in' => $todayIn,
            'today_out' => $todayOut,
            'period' => $period,
            'period_label' => $periodLabel,
            'from' => $fromDate->toDateString(),
            'to' => $toDate->toDateString(),
            'pending_in' => $pendingIn,
            'pending_out' => $pendingOut,
            'recent_transactions' => $this->transactions->recent(8),
            'chart_categories' => $this->stockByCategory($allProducts),
            'role' => $user->role,
        ];
    }

    private function resolvePeriod(string $period, ?string $from, ?string $to): array
    {
        $today = Carbon::today();
        if ($from && $to) {
            return [Carbon::parse($from), Carbon::parse($to), Carbon::parse($from)->format('d/m/Y').' - '.Carbon::parse($to)->format('d/m/Y')];
        }

        return match ($period) {
            '7d' => [$today->copy()->subDays(6), $today, '7 Hari Terakhir'],
            '30d' => [$today->copy()->subDays(29), $today, '30 Hari Terakhir'],
            default => [$today, $today, 'Hari Ini'],
        };
    }

    private function stockByCategory(Collection $products): array
    {
        return $products
            ->groupBy(fn ($p) => $p->category?->name ?? 'Tanpa Kategori')
            ->map(fn ($group, $name) => [
                'name' => $name,
                'stock' => $group->sum(fn ($p) => $p->current_stock),
                'count' => $group->count(),
            ])
            ->sortByDesc('stock')
            ->take(6)
            ->values()
            ->toArray();
    }
}
