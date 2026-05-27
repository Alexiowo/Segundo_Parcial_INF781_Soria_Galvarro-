<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN

        $admin = User::create([

            'name' => 'Admin',

            'email' => 'admin@test.com',

            'password' => Hash::make('12345678')

        ]);

        $admin->assignRole('admin');

        // SUPERVISOR

        $supervisor = User::create([

            'name' => 'Supervisor',

            'email' => 'supervisor@test.com',

            'password' => Hash::make('12345678')

        ]);

        $supervisor->assignRole('supervisor');

        // ALMACENISTA

        $almacenista = User::create([

            'name' => 'Almacenista',

            'email' => 'almacenista@test.com',

            'password' => Hash::make('12345678')

        ]);

        $almacenista->assignRole('almacenista');

        // REPARTIDOR API

        $repartidor = User::create([

            'name' => 'Repartidor',

            'email' => 'repartidor@test.com',

            'password' => Hash::make('12345678')

        ]);

        $repartidor->assignRole('repartidor');
    }

}