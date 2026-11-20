<?php

namespace Tests\Unit;

use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function booking_code_is_auto_generated_on_creation(): void
    {
        $booking = Booking::factory()->create();
        $this->assertNotNull($booking->booking_code);
        $this->assertMatchesRegularExpression('/^KS-\d{5}$/', $booking->booking_code);
    }

    #[Test]
    public function generate_booking_code_returns_correct_format(): void
    {
        $code = Booking::generateBookingCode();
        $this->assertMatchesRegularExpression('/^KS-\d{5}$/', $code);
        $this->assertEquals(8, strlen($code));
    }

    #[Test]
    public function booking_codes_are_unique_across_multiple_bookings(): void
    {
        $codes = collect(range(1, 15))->map(fn () => Booking::factory()->create()->booking_code);
        $this->assertCount(15, $codes->unique());
    }

    #[Test]
    public function booking_belongs_to_destination(): void
    {
        $booking = Booking::factory()->create();
        $this->assertInstanceOf(\App\Models\Destination::class, $booking->destination);
    }
}
