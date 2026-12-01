<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortfolioSeeder::class);
    }

    public function test_portfolio_homepage_renders_with_solar_products_and_triedge_data(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('TriEdge Ventures Ltd.');
        $response->assertSee('Provas Chandra Das');
        $response->assertSee('Shaikh Md. Ruhul Amin');
        $response->assertSee('Vojon Kumar Saha');
        $response->assertSee('LONGi Hi-MO 7 Bifacial Module');
        $response->assertSee('Haier Energy HS3P Three-Phase Inverter');
        $response->assertSee('solarPortfolio');
    }

    public function test_solar_system_api_returns_seeded_subsystems_products_leaders_and_roadmap(): void
    {
        $response = $this->getJson('/api/solar-system');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'solarNodes')
            ->assertJsonCount(7, 'products')
            ->assertJsonCount(3, 'leaders')
            ->assertJsonCount(3, 'roadmap');
    }

    public function test_enquiry_endpoint_validates_and_stores_submission(): void
    {
        $invalid = $this->postJson('/api/enquiries', [
            'name' => '',
            'email' => 'not-an-email',
        ]);
        $invalid->assertStatus(422);

        $valid = $this->postJson('/api/enquiries', [
            'name' => 'Tanvir Ahmed',
            'email' => 'tanvir@example.com',
            'company' => 'Dhaka Solar Textile Ltd.',
            'phone' => '+8801700000000',
            'interest' => 'LONGi Solar PV Modules (615W / 620W)',
            'message' => 'Interested in a 2.5 MW C&I rooftop solar EPC installation in Gazipur.',
        ]);

        $valid->assertStatus(201)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('enquiries', [
            'email' => 'tanvir@example.com',
            'interest' => 'LONGi Solar PV Modules (615W / 620W)',
        ]);
    }
}
