<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioApiSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@clase.test'],
            [
                'name' => 'Administrador de practica',
                'username' => 'admin',
                'password' => Hash::make('12345678'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'usuario2@clase.test'],
            [
                'name' => 'Usuario dos de practica',
                'username' => 'usuario2',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}