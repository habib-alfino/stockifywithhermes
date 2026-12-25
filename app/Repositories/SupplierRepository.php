<?php

namespace App\Repositories;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class SupplierRepository
{
    public function all(): Collection
    {
        return Supplier::query()->with('category')->orderBy('name')->get();
    }

    public function paginate(?string $search = null, int $perPage = 12): LengthAwarePaginator
    {
        return Supplier::query()
            ->with('category')
            ->withCount('products')
            ->when($search, fn ($q, $s) => $q->where('name', 'like', '%'.$s.'%')->orWhere('email', 'like', '%'.$s.'%'))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Supplier
    {
        return Supplier::query()->create($data);
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        $supplier->update($data);

        return $supplier->fresh();
    }

    public function delete(Supplier $supplier): void
    {
        $supplier->delete();
    }
}
