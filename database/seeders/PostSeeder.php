<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear o encontrar el usuario administrador
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@florpochote.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'), // Cambia 'password' por una contraseña segura
                'is_admin' => true,
            ]
        );

        // 2. Crear 20 posts usando la factory y asociarlos al admin
        Post::factory()
            ->count(20)
            ->for($adminUser) // Asocia los posts con el usuario admin
            ->create();
    }
}
