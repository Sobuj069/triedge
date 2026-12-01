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

    public function test_portfolio_homepage_renders_with_solar_system_and_triedge_data(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('TriEdge Ventures Ltd.');
        $response->assertSee('Provas Chandra Das');
        $response->assertSee('Shaikh Md. Ruhul Amin');
        $response->assertSee('Vojon Kumar Saha');
        $response->assertSee('Solar EPC Solutions');
        $response->assertSee('solarPortfolio');
    }

    public function test_solar_system_api_returns_seeded_nodes_leaders_and_roadmap(): void
    {
        $response = $this->getJson('/api/solar-system');

        $response->assertStatus(200)
            ->assertJsonCount(8, 'solarNodes')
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
            'interest' => 'Renewable Energy & Solar EPC',
            'message' => 'Interested in a 2.5 MW C&I rooftop solar EPC installation in Gazipur.',
        ]);

        $valid->assertStatus(201)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('enquiries', [
            'email' => 'tanvir@example.com',
            'interest' => 'Renewable Energy & Solar EPC',
        ]);
    }
}
