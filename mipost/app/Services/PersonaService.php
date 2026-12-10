<?php

namespace App\Services;

use App\Models\Departamento;
use App\Models\Persona;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PersonaService
{
    /** @param array{dni: string, nombre: string, fecha_nacimiento: string, departamento_id: int} $data */
    public function create(array $data): Persona
    {
        return DB::transaction(fn (): Persona => Persona::query()->create($data));
    }

    /** @param array{dni: string, nombre: string, fecha_nacimiento: string, departamento_id: int} $data */
    public function update(int $id, array $data): Persona
    {
        return DB::transaction(function () use ($id, $data): Persona {
            $persona = Persona::query()->lockForUpdate()->findOrFail($id);
            $persona->update($data);

            return $persona->refresh()->load('departamento');
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $persona = Persona::query()->lockForUpdate()->findOrFail($id);

            if ($persona->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar la persona.');
            }
        });
    }

    public function restore(int $id): Persona
    {
        return DB::transaction(function () use ($id): Persona {
            $persona = Persona::onlyTrashed()->lockForUpdate()->findOrFail($id);

            if (! Departamento::query()->whereKey($persona->departamento_id)->exists()) {
                throw ValidationException::withMessages([
                    'departamento_id' => 'Restaure el departamento antes de restaurar esta persona.',
                ]);
            }

            if (Persona::query()->where('dni', $persona->dni)->exists()) {
                throw ValidationException::withMessages([
                    'dni' => 'Ya existe una persona activa con ese DNI.',
                ]);
            }

            if ($persona->restore() === false) {
                throw new \RuntimeException('No se pudo restaurar la persona.');
            }

            return $persona->refresh()->load('departamento');
        });
    }
}
