<?php

namespace App\Services;

use App\Models\StockTransaction;
use App\Models\User;
use App\Repositories\ProductRepository;

class ReportService
{
    public function __construct(
        private ProductRepository $products,
    ) {}

    public function generate(array $filters = []): array
    {
        $allProducts = $this->products->allWithStock();
        if (! empty($filters['category_id'])) {
            $allProducts = $allProducts->where('category_id', (int) $filters['category_id'])->values();
        }

        $transactions = StockTransaction::query()
            ->with(['product.category', 'user'])
            ->when(! empty($filters['from']), fn ($q) => $q->whereDate('date', '>=', $filters['from']))
            ->when(! empty($filters['to']), fn ($q) => $q->whereDate('date', '<=', $filters['to']))
            ->when(! empty($filters['type']), fn ($q) => $q->where('type', $filters['type']))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        $userActivities = User::query()
            ->withCount('stockTransactions')
            ->orderByDesc('stock_transactions_count')
            ->get();

        return [
            'products' => $allProducts,
            'transactions' => $transactions,
            'user_activities' => $userActivities,
            'total_in' => $transactions->where('type', 'in')->where('status', 'completed')->sum('quantity'),
            'total_out' => $transactions->where('type', 'out')->where('status', 'completed')->sum('quantity'),
        ];
    }
}
