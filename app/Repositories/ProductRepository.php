<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository
{
    public function queryWithStock(): Builder
    {
        return Product::query()
            ->with(['category', 'supplier', 'attributes'])
            ->withSum(['stockTransactions as stock_in_sum' => fn (Builder $q) => $q->where('status', 'completed')->where('type', 'in')], 'quantity')
            ->withSum(['stockTransactions as stock_out_sum' => fn (Builder $q) => $q->where('status', 'completed')->where('type', 'out')], 'quantity');
    }

    public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = $this->queryWithStock();

        if (! empty($filters['search'])) {
            $term = '%'.$filters['search'].'%';
            $query->where(fn (Builder $q) => $q->where('name', 'like', $term)->orWhere('sku', 'like', $term));
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->orderBy('name')->paginate($perPage)->withQueryString();
    }

    public function allWithStock(): Collection
    {
        return $this->queryWithStock()->orderBy('name')->get();
    }

    public function findWithRelations(int $id): Product
    {
        return $this->queryWithStock()
            ->with(['stockTransactions' => fn ($q) => $q->with('user')->orderByDesc('date')->orderByDesc('id')])
            ->findOrFail($id);
    }

    public function create(array $data): Product
    {
        return Product::query()->create($data);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);

        return $product->fresh();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    public function syncAttributes(Product $product, array $attributes): void
    {
        $product->attributes()->delete();

        foreach ($attributes as $attr) {
            if (! empty($attr['name']) && isset($attr['value']) && $attr['value'] !== '') {
                $product->attributes()->create([
                    'name' => trim($attr['name']),
                    'value' => trim((string) $attr['value']),
                ]);
            }
        }
    }
}
