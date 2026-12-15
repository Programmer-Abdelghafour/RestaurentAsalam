<?php

namespace Tests\Feature;

use App\Models\Dish;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MenuSeeder::class);
    }

    public function test_homepage_renders_hero_and_signature_dishes(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Une expérience culinaire')
            ->assertSee('Découvrir le menu')
            ->assertSee('Réserver une table')
            ->assertSee(Dish::featured()->ordered()->first()->name);
    }

    public function test_menu_lists_all_categories_and_dishes(): void
    {
        $response = $this->get(route('menu'))->assertOk();

        foreach (['Entrées', 'Plats principaux', 'Grillades', 'Spécialités marocaines', 'Desserts', 'Boissons'] as $category) {
            $response->assertSee($category);
        }

        $this->assertSame(36, substr_count($response->getContent(), 'data-dish-open'));
    }

    public function test_menu_search_query_prefills_client_filter_without_dropping_dishes(): void
    {
        $response = $this->get(route('menu', ['q' => 'couscous']))->assertOk();

        $response->assertSee('value="couscous"', false);
        $this->assertSame(36, substr_count($response->getContent(), 'data-dish-open'));
    }

    public function test_reservation_and_contact_pages_render(): void
    {
        $this->get(route('reservation.create'))->assertOk()->assertSee('Confirmer la réservation');
        $this->get(route('contact'))->assertOk()->assertSee('Envoyer le message')->assertSee('maps.google.com', false);
    }
}
