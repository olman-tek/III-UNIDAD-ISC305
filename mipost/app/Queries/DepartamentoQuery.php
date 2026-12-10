<?php

namespace App\Queries;

use App\Models\Departamento;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DepartamentoQuery
{
    /** @param array<string, mixed> $filters */
    public function paginate(array $filters, bool $trashed = false): LengthAwarePaginator
    {
        $query = $trashed ? Departamento::onlyTrashed() : Departamento::query();

        $query->withCount('personas');

        if (filled($filters['q'] ?? null)) {
            $query->where('nombre', 'like', '%'.$filters['q'].'%');
        }

        if (filled($filters['fecha_desde'] ?? null)) {
            $query->whereDate('created_at', '>=', $filters['fecha_desde']);
        }

        if (filled($filters['fecha_hasta'] ?? null)) {
            $query->whereDate('created_at', '<=', $filters['fecha_hasta']);
        }

        return $query
            ->orderBy('id')
            ->paginate((int) ($filters['per_page'] ?? 15))
            ->withQueryString();
    }
}
