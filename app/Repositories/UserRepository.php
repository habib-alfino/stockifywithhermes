<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function paginate(?string $search = null, ?string $role = null, int $perPage = 12): LengthAwarePaginator
    {
        return User::query()
            ->withCount('stockTransactions')
            ->when($search, fn ($q, $s) => $q->where('name', 'like', '%'.$s.'%')->orWhere('email', 'like', '%'.$s.'%'))
            ->when($role, fn ($q, $r) => $q->where('role', $r))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user->fresh();
    }

    public function delete(User $user): void
    {
        $user->delete();
    }
}
