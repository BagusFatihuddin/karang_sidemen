<?php

namespace Tests\Feature;

use App\Models\ReviewToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ReviewSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private ReviewToken $validToken;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validToken = ReviewToken::factory()->create([
            'is_used'    => false,
            'expires_at' => now()->addDay(),
        ]);
    }

    #[Test]
    public function visitor_can_submit_review_with_valid_token(): void
    {
        $response = $this->postJson('/api/v1/review/' . $this->validToken->token, [
            'rating'      => 5,
            'review_text' => 'Destinasi yang sangat indah dan terawat!',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('reviews', [
            'review_token_id' => $this->validToken->id,
            'rating'          => 5,
            'status'          => 'pending',
        ]);
        $this->assertDatabaseHas('review_tokens', [
            'id'      => $this->validToken->id,
            'is_used' => true,
        ]);
    }

    #[Test]
    public function cannot_submit_review_with_invalid_token(): void
    {
        $this->postJson('/api/v1/review/token_tidak_valid_xyz', [
            'rating'      => 5,
            'review_text' => 'Test review',
        ])->assertUnprocessable()
          ->assertJsonFragment(['reason' => 'not_found']);
    }

    #[Test]
    public function cannot_submit_review_with_expired_token(): void
    {
        $expired = ReviewToken::factory()->create([
            'is_used'    => false,
            'expires_at' => now()->subDay(),
        ]);

        $this->postJson('/api/v1/review/' . $expired->token, [
            'rating'      => 4,
            'review_text' => 'Test review',
        ])->assertUnprocessable()
          ->assertJsonFragment(['reason' => 'expired']);
    }

    #[Test]
    public function cannot_submit_review_with_already_used_token(): void
    {
        $used = ReviewToken::factory()->create([
            'is_used'    => true,
            'expires_at' => now()->addDay(),
        ]);

        $this->postJson('/api/v1/review/' . $used->token, [
            'rating'      => 4,
            'review_text' => 'Test review',
        ])->assertUnprocessable()
          ->assertJsonFragment(['reason' => 'used']);
    }

    #[Test]
    public function rating_below_minimum_is_rejected(): void
    {
        $this->postJson('/api/v1/review/' . $this->validToken->token, [
            'rating'      => 0,
            'review_text' => 'Test',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['rating']);
    }

    #[Test]
    public function rating_above_maximum_is_rejected(): void
    {
        $this->postJson('/api/v1/review/' . $this->validToken->token, [
            'rating'      => 6,
            'review_text' => 'Test',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['rating']);
    }

    #[Test]
    public function review_text_exceeding_2000_chars_is_rejected(): void
    {
        $this->postJson('/api/v1/review/' . $this->validToken->token, [
            'rating'      => 5,
            'review_text' => str_repeat('A', 2001),
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['review_text']);
    }

    #[Test]
    public function review_text_is_required(): void
    {
        $this->postJson('/api/v1/review/' . $this->validToken->token, [
            'rating' => 5,
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['review_text']);
    }

    #[Test]
    public function rating_is_required(): void
    {
        $this->postJson('/api/v1/review/' . $this->validToken->token, [
            'review_text' => 'Test review',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['rating']);
    }
}
