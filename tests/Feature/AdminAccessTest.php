<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' User',
            'email' => $role.'@example.com',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_non_admin_user_is_forbidden(): void
    {
        $this->actingAs($this->user('user'))
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_view_dashboard(): void
    {
        $this->actingAs($this->user('admin'))
            ->get('/admin')
            ->assertOk()
            ->assertSee(__('admin.dashboard.title'));
    }

    public function test_admin_can_create_a_job(): void
    {
        $response = $this->actingAs($this->user('admin'))->post(route('admin.jobs.store'), [
            'title_en' => 'IT Support Officer',
            'title_km' => 'មន្ត្រីគាំទ្របច្ចេកវិទ្យាព័ត៌មាន',
            'slug' => 'it-support-officer',
            'department' => 'it',
            'location_en' => 'Phnom Penh',
            'location_km' => 'ភ្នំពេញ',
            'type' => 'full_time',
            'description_en' => 'Support staff.',
            'description_km' => 'គាំទ្របុគ្គលិក។',
            'responsibilities_en' => 'Fix laptops.',
            'responsibilities_km' => 'ជួសជុលកុំព្យូទ័រ។',
            'requirements_en' => 'IT diploma.',
            'requirements_km' => 'បញ្ញាបត្រ IT។',
        ]);

        $response->assertRedirect(route('admin.jobs.index'));
        $this->assertDatabaseHas('job_openings', ['slug' => 'it-support-officer']);
    }

    public function test_admin_can_update_application_status(): void
    {
        $job = Job::create([
            'title_en' => 'Sales Executive',
            'title_km' => 'នាយកលក់',
            'slug' => 'sales-executive',
            'department' => 'sales',
            'location_en' => 'Phnom Penh',
            'location_km' => 'ភ្នំពេញ',
            'type' => 'full_time',
            'description_en' => 'Sell homes.',
            'description_km' => 'លក់ផ្ទះ។',
            'responsibilities_en' => 'Meet buyers.',
            'responsibilities_km' => 'ជួបអ្នកទិញ។',
            'requirements_en' => 'Sales experience.',
            'requirements_km' => 'បទពិសោធន៍លក់។',
        ]);

        $application = $job->applications()->create([
            'name' => 'Chan Vibol',
            'email' => 'vibol@example.com',
            'phone' => '012 000 111',
            'cover_note' => null,
            'cv_path' => null,
            'cv_name' => null,
            'status' => 'new',
        ]);

        $this->actingAs($this->user('admin'))
            ->patch(route('admin.applications.status', $application), ['status' => 'interview'])
            ->assertRedirect();

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'interview',
        ]);
    }
}