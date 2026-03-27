<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@gestion.com'],
            [
                'name' => 'Administrador',
                'password' => 'Admin12345',
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'usuario@gestion.com'],
            [
                'name' => 'Operador',
                'password' => 'User12345',
                'role' => 'user',
            ],
        );
    }
}
