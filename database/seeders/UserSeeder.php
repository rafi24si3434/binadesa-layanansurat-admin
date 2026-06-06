<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        /**
         * ADMIN DEFAULT
         */
        User::create([
            'name'     => 'Admin Desa',
            'email'    => 'admin@desa.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        /**
         * PETUGAS DEFAULT
         */
        User::create([
            'name'     => 'Petugas Desa',
            'email'    => 'petugas@desa.id',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);

        /**
         * USER RANDOM (PETUGAS)
         */
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name'     => $faker->name,
                'email'    => $faker->unique()->safeEmail,
                'password' => Hash::make('password'),
                'role'     => $faker->randomElement(['admin', 'petugas']),
            ]);
        }
    }
}
