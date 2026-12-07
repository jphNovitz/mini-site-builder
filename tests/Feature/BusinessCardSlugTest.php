<?php

namespace Tests\Feature;

use App\Models\BusinessCard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessCardSlugTest extends TestCase
{
    use RefreshDatabase;

    // Company name wins over first/last name: "Boulangerie Dupont" → boulangerie-dupont
    public function test_slug_is_built_from_company_name(): void
    {
        $card = BusinessCard::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'company_name' => 'Boulangerie Dupont'
        ]);

        $this->assertSame('boulangerie-dupont', $card->slug);
    }

    // No company name: "John" + "Doe" → john-doe
    public function test_slug_falls_back_to_first_and_last_name(): void
    {
        $card = BusinessCard::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $this->assertSame('john-doe', $card->slug);
    }

    // "Login" → login-1
    public function test_reserved_slug_gets_a_suffix(): void
    {
        $card = BusinessCard::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'company_name' => 'Login'
        ]);

        $this->assertSame('login-1', $card->slug);
    }

    // "Login SRL" → login-srl
    public function test_name_containing_a_reserved_word_is_kept(): void
    {
        $card = BusinessCard::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'company_name' => 'Login SRL'
        ]);

        $this->assertSame('login-srl', $card->slug);
    }

    // "😀🎉" → carte-1
    public function test_unusable_name_falls_back_to_carte(): void
    {
        $card = BusinessCard::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'company_name' => '😀🎉'
        ]);

        $this->assertSame('carte-1', $card->slug);
    }

    // Two cards named "John Dupont" → john-dupont, then john-dupont-1
    public function test_duplicate_slug_gets_a_suffix(): void
    {
        $card1 = BusinessCard::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Dupont',
        ]);
        $card2 = BusinessCard::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Dupont',
        ]);

        $this->assertSame('john-dupont', $card1->slug);
        $this->assertSame('john-dupont-1', $card2->slug);
    }
}
