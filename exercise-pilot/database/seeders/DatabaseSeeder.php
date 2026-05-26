<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::create([
            'name'     => 'Tech Lead CMS',
            'email'    => 'admin@cms.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
            'status'   => 'activo',
        ]);

        User::create([
            'name'     => 'Redactor Bloqueado',
            'email'    => 'editor@cms.com',
            'password' => Hash::make('password123'),
            'role'     => 'editor',
            'status'   => 'inactivo',
        ]);
    }
}
