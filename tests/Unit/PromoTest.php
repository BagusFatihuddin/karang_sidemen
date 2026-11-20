<?php

namespace Tests\Unit;

use App\Models\Promo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PromoTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function active_promo_without_dates_is_shown(): void
    {
        Promo::factory()->create(['is_active' => true, 'start_date' => null, 'end_date' => null]);
        $this->assertEquals(1, Promo::active()->count());
    }

    #[Test]
    public function inactive_promo_is_not_shown(): void
    {
        Promo::factory()->create(['is_active' => false, 'start_date' => null, 'end_date' => null]);
        $this->assertEquals(0, Promo::active()->count());
    }

    #[Test]
    public function future_promo_is_not_shown(): void
    {
        Promo::factory()->create([
            'is_active'  => true,
            'start_date' => now()->addDay(),
            'end_date'   => now()->addWeek(),
        ]);
        $this->assertEquals(0, Promo::active()->count());
    }

    #[Test]
    public function expired_promo_is_not_shown(): void
    {
        Promo::factory()->create([
            'is_active'  => true,
            'start_date' => now()->subWeek(),
            'end_date'   => now()->subDay(),
        ]);
        $this->assertEquals(0, Promo::active()->count());
    }

    #[Test]
    public function current_active_promo_within_date_range_is_shown(): void
    {
        Promo::factory()->create([
            'is_active'  => true,
            'start_date' => now()->subDay(),
            'end_date'   => now()->addDay(),
        ]);
        $this->assertEquals(1, Promo::active()->count());
    }
}
