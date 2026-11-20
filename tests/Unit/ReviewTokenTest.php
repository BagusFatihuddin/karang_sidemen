<?php

namespace Tests\Unit;

use App\Models\ReviewToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReviewTokenTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function token_is_usable_when_not_used_and_not_expired(): void
    {
        $token = ReviewToken::factory()->create([
            'is_used'    => false,
            'expires_at' => now()->addDay(),
        ]);
        $this->assertTrue($token->isUsable());
    }

    #[Test]
    public function token_is_not_usable_when_already_used(): void
    {
        $token = ReviewToken::factory()->create([
            'is_used'    => true,
            'expires_at' => now()->addDay(),
        ]);
        $this->assertFalse($token->isUsable());
    }

    #[Test]
    public function token_is_not_usable_when_expired(): void
    {
        $token = ReviewToken::factory()->create([
            'is_used'    => false,
            'expires_at' => now()->subDay(),
        ]);
        $this->assertFalse($token->isUsable());
        $this->assertTrue($token->isExpired());
    }

    #[Test]
    public function generate_token_returns_64_char_hex_string(): void
    {
        $token = ReviewToken::generateToken();
        $this->assertEquals(64, strlen($token));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
    }

    #[Test]
    public function generate_expiry_returns_7_days_from_now(): void
    {
        $this->freezeTime();
        $expiry = ReviewToken::generateExpiry();
        $this->assertEquals(7, (int) now()->diffInDays($expiry));
    }
}
