<?php

namespace App\Repositories;

use App\Models\StockTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class StockTransactionRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return StockTransaction::query()
            ->with(['product.category', 'user'])
            ->when(! empty($filters['type']), fn ($q) => $q->where('type', $filters['type']))
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['from']), fn ($q) => $q->whereDate('date', '>=', $filters['from']))
            ->when(! empty($filters['to']), fn ($q) => $q->whereDate('date', '<=', $filters['to']))
            ->when(! empty($filters['search']), fn ($q) => $q->whereHas('product', fn ($pq) => $pq->where('name', 'like', '%'.$filters['search'].'%')))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function recent(int $limit = 8): Collection
    {
        return StockTransaction::query()
            ->with(['product', 'user'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function pendingByType(string $type): Collection
    {
        return StockTransaction::query()
            ->with(['product.category', 'user'])
            ->where('type', $type)
            ->where('status', 'pending')
            ->orderBy('date')
            ->orderBy('id')
            ->get();
    }

    public function create(array $data): StockTransaction
    {
        return StockTransaction::query()->create($data);
    }

    public function updateStatus(StockTransaction $transaction, string $status): StockTransaction
    {
        $transaction->update(['status' => $status]);

        return $transaction->fresh();
    }
}
