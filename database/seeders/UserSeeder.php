<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Identifiants faibles : jamais en production (voir php artisan app:create-admin).
        if (! app()->environment('local', 'testing')) {
            $this->command->error('Seeder réservé au développement. En production : php artisan app:create-admin');

            return;
        }

        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@exempl.es',
            'password' => Hash::make('password'),
        ]);
    }
}
