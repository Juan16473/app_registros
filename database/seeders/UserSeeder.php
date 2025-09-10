<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@cerdos.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // Usuario empleado
        User::create([
            'name' => 'Empleado',
            'email' => 'empleado@cerdos.com',
            'password' => Hash::make('12345678'),
            'role' => 'empleado',
        ]);
    }
}
