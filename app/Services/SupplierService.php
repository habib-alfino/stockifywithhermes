<?php

namespace App\Services;

use App\Models\Supplier;
use App\Repositories\SupplierRepository;

class SupplierService
{
    public function __construct(private SupplierRepository $suppliers) {}

    public function all()
    {
        return $this->suppliers->all();
    }

    public function list(?string $search = null)
    {
        return $this->suppliers->paginate($search);
    }

    public function create(array $data): Supplier
    {
        return $this->suppliers->create($data);
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        return $this->suppliers->update($supplier, $data);
    }

    public function delete(Supplier $supplier): void
    {
        $this->suppliers->delete($supplier);
    }
}
