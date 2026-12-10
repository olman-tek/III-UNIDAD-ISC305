<?php

namespace App\Services;

use App\Models\Departamento;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DepartamentoService
{
    /** @param array{nombre: string} $data */
    public function create(array $data): Departamento
    {
        return DB::transaction(fn (): Departamento => Departamento::query()->create($data));
    }

    /** @param array{nombre: string} $data */
    public function update(int $id, array $data): Departamento
    {
        return DB::transaction(function () use ($id, $data): Departamento {
            $departamento = Departamento::query()->lockForUpdate()->findOrFail($id);
            $departamento->update($data);

            return $departamento->refresh();
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $departamento = Departamento::query()->lockForUpdate()->findOrFail($id);

            if ($departamento->personas()->lockForUpdate()->exists()) {
                throw ValidationException::withMessages([
                    'departamento' => 'No se puede eliminar un departamento que tiene personas activas.',
                ]);
            }

            if ($departamento->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar el departamento.');
            }
        });
    }

    public function restore(int $id): Departamento
    {
        return DB::transaction(function () use ($id): Departamento {
            $departamento = Departamento::onlyTrashed()->lockForUpdate()->findOrFail($id);

            if (Departamento::query()->where('nombre', $departamento->nombre)->exists()) {
                throw ValidationException::withMessages([
                    'departamento' => 'Ya existe un departamento activo con ese nombre.',
                ]);
            }

            if ($departamento->restore() === false) {
                throw new \RuntimeException('No se pudo restaurar el departamento.');
            }

            return $departamento->refresh();
        });
    }
}
