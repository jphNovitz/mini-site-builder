<?php

namespace Tests\Feature;

use App\Models\BusinessCard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessCardPublicUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_url_is_built_from_app_url_and_slug_with_trailing_slash(): void
    {
        config(['app.url' => 'https://macartedigitale.be']);
        $this->app['url']->useOrigin(config('app.url'));
        $this->app['url']->forceScheme('https');

        $card = BusinessCard::factory()->create(['company_name' => 'Boulangerie Dupont']);

        $this->assertSame('https://macartedigitale.be/c/boulangerie-dupont/', $card->publicUrl());
    }


}
