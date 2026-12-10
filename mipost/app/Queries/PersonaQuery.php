<?php

namespace App\Queries;

use App\Models\Persona;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class PersonaQuery
{
    /** @param array<string, mixed> $filters */
    public function paginate(array $filters, bool $trashed = false): LengthAwarePaginator
    {
        $query = $trashed ? Persona::onlyTrashed() : Persona::query();

        $query->with('departamento');

        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';

            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('dni', 'like', $search)
                    ->orWhere('nombre', 'like', $search);
            });
        }

        if (filled($filters['departamento_id'] ?? null)) {
            $query->where('departamento_id', $filters['departamento_id']);
        }

        return $query
            ->orderBy('id')
            ->paginate((int) ($filters['per_page'] ?? 15))
            ->withQueryString();
    }
}
