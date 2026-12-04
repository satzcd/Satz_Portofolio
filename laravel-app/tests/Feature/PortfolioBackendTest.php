<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portfolio_renders_database_content(): void
    {
        $this->seed();

        $response = $this->get(route('portfolio.home'));

        $response->assertOk();
        $response->assertSee('Satria Armanda Lubis');
        $response->assertSee('Enterprise E-Commerce Platform');
        $response->assertSee('Movie Explorer & Favorites Web App');
    }

    public function test_contact_form_validates_honeypot_and_persists_message(): void
    {
        $this->seed();

        $spamResponse = $this->post(route('portfolio.contact.store'), [
            'sender_name' => 'Bot',
            'sender_email' => 'bot@example.com',
            'subject' => 'Spam',
            'message' => 'This is automated spam content.',
            'website' => 'https://spam.example.com',
        ]);
        $spamResponse->assertSessionHasErrors('website');

        $validResponse = $this->post(route('portfolio.contact.store'), [
            'sender_name' => 'Recruiter Name',
            'sender_email' => 'recruiter@example.com',
            'subject' => 'Backend Engineer Role',
            'message' => 'We would like to discuss a Laravel backend role.',
            'website' => '',
        ]);

        $validResponse->assertRedirect(route('portfolio.home').'#contact');
        $this->assertDatabaseHas('contact_messages', [
            'sender_email' => 'recruiter@example.com',
            'is_read' => false,
        ]);
    }

    public function test_guest_and_non_admin_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_upload_cv_and_visitor_can_download_it(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $profile = Profile::query()->firstOrFail();

        $pdf = UploadedFile::fake()->create('satria_cv.pdf', 256, 'application/pdf');

        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => $profile->full_name,
            'initials' => $profile->initials,
            'headline' => $profile->headline,
            'role_tags' => $profile->role_tags,
            'bio' => $profile->bio,
            'education_summary' => $profile->education_summary,
            'email' => $profile->email,
            'github_url' => $profile->github_url,
            'whatsapp_number' => $profile->whatsapp_number,
            'is_available_for_roles' => true,
            'cv_file' => $pdf,
        ])->assertRedirect(route('admin.profile.edit'));

        $profile->refresh();
        $this->assertNotNull($profile->cv_path);
        Storage::disk('public')->assertExists($profile->cv_path);

        $this->get(route('portfolio.cv.download'))->assertOk();
    }

    public function test_admin_can_create_project_and_manage_messages(): void
    {
        $admin = User::factory()->admin()->create();
        $message = ContactMessage::factory()->create(['is_read' => false]);

        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Inventory Sync Worker',
            'category' => 'Microservices',
            'summary' => 'Automated warehouse stock reconciliation service.',
            'sort_order' => 3,
            'is_featured' => true,
        ])->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('projects', ['slug' => 'inventory-sync-worker']);
        $this->assertSame(1, Project::query()->count());

        $this->actingAs($admin)->patch(route('admin.messages.read', $message))->assertRedirect();
        $this->assertTrue($message->fresh()->is_read);
    }

    public function test_admin_can_upload_a_video_project_thumbnail(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Video Preview Project',
            'category' => 'Web Application',
            'summary' => 'A project with a video preview thumbnail.',
            'sort_order' => 1,
            'is_featured' => true,
            'thumbnail' => UploadedFile::fake()->create('project-preview.mp4', 512, 'video/mp4'),
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->where('slug', 'video-preview-project')->firstOrFail();

        Storage::disk('public')->assertExists($project->thumbnail_path);
        $this->assertTrue($project->thumbnail_is_video);
        $this->get(route('portfolio.home'))
            ->assertOk()
            ->assertSee('<video', false)
            ->assertSee($project->thumbnail_url, false);
    }

    public function test_admin_cannot_upload_an_image_thumbnail_larger_than_four_megabytes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Oversized Image Project',
            'category' => 'Web Application',
            'summary' => 'A project with an oversized image thumbnail.',
            'sort_order' => 1,
            'thumbnail' => UploadedFile::fake()->create('oversized.jpg', 5120, 'image/jpeg'),
        ])->assertSessionHasErrors('thumbnail');
    }
}
