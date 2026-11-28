<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationFormTest extends TestCase
{
    use RefreshDatabase;

    private function makeJob(): Job
    {
        return Job::create([
            'title_en' => 'Project Engineer',
            'title_km' => 'វិស្វករគម្រោង',
            'slug' => 'project-engineer',
            'department' => 'engineering',
            'location_en' => 'Siem Reap',
            'location_km' => 'សៀមរាប',
            'type' => 'full_time',
            'description_en' => 'Coordinate site works.',
            'description_km' => 'សម្របសម្រួលការងារគេហទំព័រ។',
            'responsibilities_en' => "Coordinate contractors\nTrack quality",
            'responsibilities_km' => "សម្របសម្រួលអ្នកទទួលខុសត្រូវ\nតាមដានគុណភាព",
            'requirements_en' => 'Civil engineering degree.',
            'requirements_km' => 'និទ្ទេសវិស្វកម្មស៊ីវ៉ិល។',
        ]);
    }

    public function test_application_form_page_renders(): void
    {
        $job = $this->makeJob();

        $this->get(route('careers.apply', $job))
            ->assertOk()
            ->assertSee(__('site.careers.apply.name'))
            ->assertSee(__('site.careers.apply.cv'));
    }

    public function test_valid_application_is_stored_with_cv(): void
    {
        Storage::fake('local');
        $job = $this->makeJob();

        $response = $this->post(route('careers.applications.store', $job), [
            'name' => 'Sok Dara',
            'email' => 'dara@example.com',
            'phone' => '012 345 678',
            'cover_note' => 'I would like to join the Siem Reap team.',
            'cv' => UploadedFile::fake()->create('dara-cv.pdf', 120, 'application/pdf'),
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('job_applications', [
            'job_id' => $job->id,
            'name' => 'Sok Dara',
            'email' => 'dara@example.com',
            'status' => 'new',
        ]);

        $application = JobApplication::firstOrFail();
        Storage::disk('local')->assertExists($application->cv_path);
    }

    public function test_application_requires_name_email_phone_and_cv(): void
    {
        $job = $this->makeJob();

        $response = $this->post(route('careers.applications.store', $job), []);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'cv']);
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_application_rejects_unsupported_cv_file_type(): void
    {
        Storage::fake('local');
        $job = $this->makeJob();

        $response = $this->post(route('careers.applications.store', $job), [
            'name' => 'Sok Dara',
            'email' => 'dara@example.com',
            'phone' => '012 345 678',
            'cv' => UploadedFile::fake()->create('dara-cv.txt', 10, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('cv');
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_json_application_success_returns_201(): void
    {
        Storage::fake('local');
        $job = $this->makeJob();

        $response = $this->postJson(route('careers.applications.store', $job), [
            'name' => 'Sok Dara',
            'email' => 'dara@example.com',
            'phone' => '012 345 678',
            'cover_note' => 'I would like to join the team.',
            'cv' => UploadedFile::fake()->create('dara-cv.pdf', 120, 'application/pdf'),
        ]);

        $response->assertCreated()->assertJson(['message' => __('site.careers.apply.success')]);

        $this->assertDatabaseHas('job_applications', [
            'job_id' => $job->id,
            'email' => 'dara@example.com',
            'status' => 'new',
        ]);
    }

    public function test_json_application_validation_returns_422(): void
    {
        $job = $this->makeJob();

        $response = $this->postJson(route('careers.applications.store', $job), []);

        $response->assertStatus(422)->assertJsonValidationErrors(['name', 'email', 'phone', 'cv']);
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_careers_page_uses_one_global_apply_modal(): void
    {
        $job = $this->makeJob();

        $this->get(route('careers'))
            ->assertOk()
            ->assertSee('data-apply-modal', false)
            ->assertSee('careers-jobs', false)
            ->assertDontSee('applyOpen', false);
    }
}