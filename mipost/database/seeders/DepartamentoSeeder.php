<?php

namespace Database\Seeders;

use App\Models\Departamento;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actor = User::query()->where('email', 'admin@mipost.test')->firstOrFail();
        $nombres = ['Atlántida', 'Choluteca', 'Cortés', 'El Paraíso', 'Francisco Morazán'];

        Auth::setUser($actor);

        try {
            foreach ($nombres as $nombre) {
                $departamento = Departamento::withTrashed()->firstOrNew(['nombre' => $nombre]);

                if (! $departamento->exists) {
                    Departamento::factory()->create(['nombre' => $nombre]);
                } elseif ($departamento->trashed()) {
                    $departamento->restore();
                }
            }
        } finally {
            Auth::forgetGuards();
        }
    }
}
