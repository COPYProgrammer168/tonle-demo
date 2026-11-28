<?php

namespace Tests\Feature;

use App\Models\PageSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSectionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }

    public function test_public_pages_render_without_sections(): void
    {
        foreach (['/', '/about', '/businesses', '/projects', '/csr', '/news', '/careers', '/contact', '/privacy', '/terms'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_hero_uses_section_title_and_image_when_present(): void
    {
        PageSection::create([
            'page' => 'about',
            'section' => 'hero',
            'title_en' => 'Custom hero title',
            'title_km' => 'ចំណងជើងផ្ទាល់ខ្លួន',
            'subtitle_en' => 'Custom hero subtitle',
            'subtitle_km' => 'ចំណងជើងរងផ្ទាល់ខ្លួន',
            'image' => 'images/page-about.jpg',
            'is_active' => true,
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Custom hero title')
            ->assertSee('Custom hero subtitle')
            ->assertSee('images/page-about.jpg', false);
    }

    public function test_inactive_section_falls_back_to_default_heading(): void
    {
        PageSection::create([
            'page' => 'about',
            'section' => 'hero',
            'title_en' => 'Hidden title',
            'title_km' => 'ចំណងជើងលាក់',
            'image' => 'images/page-about.jpg',
            'is_active' => false,
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertDontSee('Hidden title')
            ->assertDontSee('images/page-about.jpg', false);
    }

    public function test_admin_can_create_a_page_section(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.pages.store'), [
            'page' => 'projects',
            'section' => 'hero',
            'title_en' => 'New projects hero',
            'title_km' => 'ចំណងជើងថ្មី',
            'subtitle_en' => 'A fresh subtitle.',
            'subtitle_km' => 'ចំណងជើងរងថ្មី។',
            'image' => 'images/page-projects.jpg',
            'sort_order' => 0,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseHas('page_sections', [
            'page' => 'projects',
            'section' => 'hero',
            'title_en' => 'New projects hero',
            'image' => 'images/page-projects.jpg',
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_manage_page_sections(): void
    {
        $this->get(route('admin.pages.index'))->assertRedirect(route('login'));
    }

    public function test_admin_pages_screen_renders(): void
    {
        $section = PageSection::create([
            'page' => 'about',
            'section' => 'hero',
            'title_en' => 'About hero',
            'title_km' => 'ចំណងជើងអំពីយើង',
            'image' => 'images/page-about.jpg',
            'is_active' => true,
        ]);

        $admin = $this->admin();

        $this->assertDatabaseCount('page_sections', 1);
        $this->assertSame(1, PageSection::count());

        $this->actingAs($admin)->get(route('admin.pages.index'))->assertOk()->assertSee('About hero');
        $this->actingAs($admin)->get(route('admin.pages.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pages.edit', $section))->assertOk()->assertSee('About hero');
    }

    public function test_admin_can_update_and_delete_a_page_section(): void
    {
        $section = PageSection::create([
            'page' => 'about',
            'section' => 'hero',
            'title_en' => 'Old title',
            'title_km' => 'ចំណងជើងចាស់',
            'image' => 'images/page-about.jpg',
            'is_active' => true,
        ]);

        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.pages.update', $section), [
            'page' => 'about',
            'section' => 'hero',
            'title_en' => 'Updated title',
            'title_km' => 'ចំណងជើងថ្មី',
            'image' => 'images/page-about.jpg',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.pages.index'));

        $this->assertDatabaseHas('page_sections', [
            'id' => $section->id,
            'title_en' => 'Updated title',
            'sort_order' => 2,
        ]);

        $this->actingAs($admin)->delete(route('admin.pages.destroy', $section))->assertRedirect();

        $this->assertDatabaseMissing('page_sections', ['id' => $section->id]);
    }
}
