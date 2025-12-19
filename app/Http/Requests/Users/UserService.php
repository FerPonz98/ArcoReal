<?php

namespace App\Http\Services\Users;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class UserService
{
    public function paginateWithFilters(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        $q = User::query();

        if ($search = trim(Arr::get($filters, 'q', ''))) {
            $q->where(function ($sub) use ($search) {
                $sub->where('nombre', 'LIKE', "%{$search}%")
                    ->orWhere('apellido', 'LIKE', "%{$search}%")
                    ->orWhere('ci', 'LIKE', "%{$search}%")
                    ->orWhere('empresa', 'LIKE', "%{$search}%");
            });
        }

        if ($rol = Arr::get($filters, 'rol')) {
            $q->where('rol', $rol);
        }

        return $q->orderBy('id', 'desc')->paginate($perPage)->appends($filters);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user;
    }

    public function delete(User $user): void
    {
        $user->delete();
    }
}