<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_newsletter_subscriber_is_stored(): void
    {
        $response = $this->postJson(route('newsletter.store'), [
            'email' => 'reader@example.com',
        ]);

        $response->assertCreated()->assertJson(['message' => __('site.footer.newsletter.success')]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
        ]);
    }

    public function test_newsletter_requires_a_valid_email(): void
    {
        $response = $this->postJson(route('newsletter.store'), [
            'email' => 'not-an-email',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('email');
        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }

    public function test_newsletter_honeypot_is_rejected(): void
    {
        $response = $this->postJson(route('newsletter.store'), [
            'email' => 'reader@example.com',
            'website' => 'spam.example',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('website');
        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }
}