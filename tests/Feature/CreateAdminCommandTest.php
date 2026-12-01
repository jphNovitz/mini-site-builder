<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_admin_with_a_hashed_password(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Nom', 'Jean-Philippe')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Mot de passe', 'un-mot-de-passe-solide')
            ->expectsOutputToContain('Admin créé : admin@example.com')
            ->assertSuccessful();

        $user = User::where('email', 'admin@example.com')->sole();
        $this->assertSame('Jean-Philippe', $user->name);
        $this->assertTrue(Hash::check('un-mot-de-passe-solide', $user->password));
    }

    public function test_seeders_do_nothing_outside_local(): void
    {
        $this->app['env'] = 'production';

        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

        $this->assertDatabaseCount('users', 0);
    }
}
