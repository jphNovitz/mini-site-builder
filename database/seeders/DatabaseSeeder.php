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
        // Données de dev uniquement (factories = Faker, absent en prod, et identifiants faibles).
        // En production, créer l'admin avec : php artisan app:create-admin
        if (! app()->environment('local', 'testing')) {
            $this->command->error('Seeders réservés au développement. En production : php artisan app:create-admin');

            return;
        }

        // User::factory(10)->create();
        $this->call(UserSeeder::class);
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
