<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_stored(): void
    {
        $response = $this->postJson(route('contact.store'), [
            'name' => 'Sokha Chan',
            'email' => 'Sokha@Example.com',
            'interest' => 'homes',
            'message' => 'I would like to know more about Lotus Bay.',
        ]);

        $response->assertCreated()->assertJson(['message' => __('site.contact.form.sent')]);

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'sokha@example.com',
            'interest' => 'homes',
        ]);
    }

    public function test_project_inquiry_is_linked_to_the_project(): void
    {
        $project = Project::create([
            'name_en' => 'Lotus Bay',
            'name_km' => 'ឡូតូស បេ',
            'slug' => 'lotus-bay',
            'type' => 'borey',
            'status' => 'completed',
            'location_en' => 'Phnom Penh',
            'location_km' => 'ភ្នំពេញ',
            'description_en' => 'A gated community.',
            'description_km' => 'សហគមន៍បិទបាំង។',
            'gallery' => [],
        ]);

        $this->post(route('contact.store'), [
            'name' => 'Sokha Chan',
            'email' => 'sokha@example.com',
            'interest' => 'project',
            'project_id' => $project->id,
            'message' => 'Is the project still selling?',
        ])->assertRedirect();

        $message = ContactMessage::first();

        $this->assertSame($project->id, $message->project_id);
    }

    public function test_contact_message_requires_name_email_and_message(): void
    {
        $response = $this->postJson(route('contact.store'), []);

        $response->assertStatus(422)->assertJsonValidationErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_honeypot_is_rejected(): void
    {
        $response = $this->postJson(route('contact.store'), [
            'name' => 'Sokha Chan',
            'email' => 'sokha@example.com',
            'message' => 'Hello.',
            'website' => 'spam.example',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('website');
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
