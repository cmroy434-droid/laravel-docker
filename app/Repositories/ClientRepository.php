<?php

namespace App\Repositories;

use App\Models\Client;

class ClientRepository
{
    public function search(array $filters)
    {
        return Client::query()
            ->when($filters['q'] ?? null, function ($q, $s) {
                $q->where(function ($qq) use ($s) {
                    $qq->where('name','like',"%$s%")
                       ->orWhere('email','like',"%$s%");
                });
            })
            ->when($filters['sort'] ?? null, function ($q, $sort) use ($filters) {
                $q->orderBy($sort, $filters['dir'] ?? 'asc');
            }, function ($q) { $q->orderBy('name', 'asc'); })
            ->paginate(15)
            ->withQueryString();
    }
}
