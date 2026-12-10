<?php

namespace Database\Seeders;

use App\Models\Departamento;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class PersonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(DepartamentoSeeder::class);

        $actor = User::query()->where('email', 'admin@mipost.test')->firstOrFail();
        $departamentos = Departamento::query()->orderBy('id')->get();

        if ($departamentos->count() < 5) {
            throw new \LogicException('Se requieren los cinco departamentos de prueba antes de crear personas.');
        }

        Auth::setUser($actor);

        try {
            foreach (range(1, 20) as $numero) {
                $dni = sprintf('0801%09d', $numero);
                $persona = Persona::withTrashed()->firstOrNew(['dni' => $dni]);

                if ($persona->exists && ! $persona->trashed()) {
                    continue;
                }

                $datos = [
                    'nombre' => sprintf('Persona de prueba %02d', $numero),
                    'fecha_nacimiento' => now()->subYears(18 + ($numero % 40))->subDays($numero)->toDateString(),
                ];

                if ($persona->exists) {
                    $persona->fill($datos + [
                        'departamento_id' => $departamentos[($numero - 1) % 5]->id,
                    ]);
                    $persona->restore();
                } else {
                    Persona::factory()
                        ->for($departamentos[($numero - 1) % 5], 'departamento')
                        ->state(['dni' => $dni] + $datos)
                        ->create();
                }
            }
        } finally {
            Auth::forgetGuards();
        }
    }
}
