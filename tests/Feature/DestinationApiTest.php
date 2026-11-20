<?php

namespace Tests\Feature;

use App\Models\Destination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DestinationApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function health_ping_returns_ok_status(): void
    {
        $this->getJson('/api/v1/ping')
            ->assertOk()
            ->assertJsonFragment(['status' => 'ok']);
    }

    #[Test]
    public function can_get_list_of_active_destinations_only(): void
    {
        Destination::factory()->count(3)->create(['is_active' => true]);
        Destination::factory()->create(['is_active' => false]);

        $response = $this->getJson('/api/v1/destinations');

        $response->assertOk()
            ->assertJsonStructure([
                'data'       => [['id', 'name', 'slug']],
                'pagination' => ['total', 'per_page', 'current_page'],
            ]);
        $response->assertJsonPath('pagination.total', 3);
    }

    #[Test]
    public function can_filter_destinations_by_type(): void
    {
        Destination::factory()->create(['is_active' => true, 'destination_type' => 'alam']);
        Destination::factory()->create(['is_active' => true, 'destination_type' => 'kuliner']);

        $response = $this->getJson('/api/v1/destinations?type=alam');

        $response->assertOk();
        $response->assertJsonPath('pagination.total', 1);
    }

    #[Test]
    public function returns_404_for_inactive_destination_detail(): void
    {
        $dest = Destination::factory()->create(['is_active' => false]);

        $this->getJson('/api/v1/destinations/' . $dest->id)
            ->assertNotFound();
    }

    #[Test]
    public function returns_404_for_nonexistent_destination(): void
    {
        $this->getJson('/api/v1/destinations/99999')
            ->assertNotFound();
    }
}
