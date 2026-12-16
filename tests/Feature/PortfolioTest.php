<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function admin(): User
    {
        return User::where('email', 'admin@alex.local')->firstOrFail();
    }

    public function test_homepage_shows_all_seeded_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee("HI, I'M ALEX")
            ->assertSee('A 3D DESIGNER PASSIONATE ABOUT CRAFTING BOLD AND MEMORABLE PROJECTS')
            ->assertSee('ProtoSphere')
            ->assertSee('PIXEL FORGE')
            ->assertSee('ABOUT ME')
            ->assertSee('With over five years of experience in design')
            ->assertSee('SERVICES')
            ->assertSee('3D MODELING')
            ->assertSee('3D PRINTING MODELS')
            ->assertSee('PROJECTS')
            ->assertSee('Skyline Studios')
            ->assertSee('MetaForm Creations')
            ->assertSee('What Clients Are Saying')
            ->assertSee('Michael T.')
            ->assertSee("LET'S GET IN TOUCH")
            ->assertSee('alex@3dturner.com')
            ->assertSee('ALEX TURNER');
    }

    public function test_seeder_creates_expected_content_counts(): void
    {
        $this->assertSame(6, \App\Models\ClientLogo::count());
        $this->assertSame(8, \App\Models\GalleryItem::count());
        $this->assertSame(5, Service::count());
        $this->assertSame(3, Project::count());
        $this->assertSame(9, Testimonial::count());
        $this->assertGreaterThanOrEqual(19, Setting::count());
    }

    public function test_project_detail_page_and_404(): void
    {
        $this->get('/projects/skyline-studios')
            ->assertOk()
            ->assertSee('Skyline Studios')
            ->assertSee('Environment Design')
            ->assertSee('More Projects');
        $this->get('/projects/does-not-exist')->assertNotFound();
    }

    public function test_hidden_project_is_not_public(): void
    {
        Project::where('slug', 'pixel-forge')->update(['is_active' => false]);
        $this->get('/projects/pixel-forge')->assertNotFound();
        $this->get('/')->assertDontSee('Game Art &amp; Characters', false);
    }

    public function test_contact_form_saves_message(): void
    {
        $this->post('/contact', [
            'name' => 'Test Client', 'email' => 'client@example.com',
            'phone' => '+1 555 000 1111', 'message' => 'I need a 3D product render please.',
        ])->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Test Client', 'email' => 'client@example.com', 'is_read' => 0,
        ]);
    }

    public function test_contact_form_validation_and_honeypot(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'not-an-email', 'message' => 'hi'])
            ->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertSame(0, ContactMessage::count());

        // Honeypot filled = bot: silently accepted, nothing stored.
        $this->post('/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com',
            'message' => 'spam spam spam', 'website' => 'http://spam.example',
        ])->assertRedirect();
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/projects')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
        $this->get('/admin/messages')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_see_dashboard(): void
    {
        $this->post('/login', ['email' => 'admin@alex.local', 'password' => 'Admin@12345'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk()->assertSee('Dashboard')->assertSee('Recent Messages');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/login', ['email' => 'admin@alex.local', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_project_crud_with_slug_generation(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/projects', [
            'title' => 'Nebula Watch Launch', 'client' => 'Nebula Co', 'category' => 'Product Film',
            'year' => 2026, 'description' => 'A launch film.', 'sort_order' => 9, 'is_active' => 1,
        ])->assertRedirect(route('admin.resource.index', 'projects'));
        $project = Project::where('title', 'Nebula Watch Launch')->firstOrFail();
        $this->assertSame('nebula-watch-launch', $project->slug);
        $this->get('/projects/nebula-watch-launch')->assertOk()->assertSee('Nebula Co');

        $this->put('/admin/projects/' . $project->id, [
            'title' => 'Nebula Watch Launch 2', 'client' => 'Nebula Co', 'sort_order' => 9, 'is_active' => 1,
        ])->assertRedirect(route('admin.resource.index', 'projects'));
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Nebula Watch Launch 2']);

        $this->delete('/admin/projects/' . $project->id)
            ->assertRedirect(route('admin.resource.index', 'projects'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_admin_service_and_testimonial_crud(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/services', [
            'title' => 'MOTION DESIGN', 'description' => 'Kinetic type and loops.',
            'icon' => 'fa-solid fa-film', 'sort_order' => 6, 'is_active' => 1,
        ])->assertRedirect(route('admin.resource.index', 'services'));
        $service = Service::where('title', 'MOTION DESIGN')->firstOrFail();
        $this->get('/')->assertSee('MOTION DESIGN');

        $this->put('/admin/services/' . $service->id, [
            'title' => 'MOTION DESIGN', 'description' => 'Updated.', 'sort_order' => 6, 'is_active' => 0,
        ]);
        $this->get('/')->assertDontSee('MOTION DESIGN');
        $this->delete('/admin/services/' . $service->id);
        $this->assertDatabaseMissing('services', ['id' => $service->id]);

        $this->post('/admin/testimonials', [
            'name' => 'New Client', 'company' => 'New Co', 'quote' => 'Brilliant work!',
            'rating' => 5, 'sort_order' => 10, 'is_active' => 1,
        ])->assertRedirect(route('admin.resource.index', 'testimonials'));
        $t = Testimonial::where('name', 'New Client')->firstOrFail();
        $this->put('/admin/testimonials/' . $t->id, [
            'name' => 'New Client', 'company' => 'New Co', 'quote' => 'Even better!',
            'rating' => 4, 'sort_order' => 10, 'is_active' => 1,
        ]);
        $this->assertDatabaseHas('testimonials', ['id' => $t->id, 'quote' => 'Even better!', 'rating' => 4]);
        $this->delete('/admin/testimonials/' . $t->id);
        $this->assertDatabaseMissing('testimonials', ['id' => $t->id]);
    }

    public function test_admin_client_and_gallery_pages_load(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/clients')->assertOk()->assertSee('ProtoSphere');
        $this->get('/admin/gallery')->assertOk()->assertSee('Solar Bloom');
        $this->get('/admin/projects/create')->assertOk()->assertSee('Add Project');
        $this->get('/admin/unknown-thing')->assertNotFound();
    }

    public function test_admin_image_upload_is_stored(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/admin/gallery', [
            'title' => 'Uploaded Art', 'category' => 'Test', 'sort_order' => 20, 'is_active' => 1,
            'image' => UploadedFile::fake()->image('art.jpg', 800, 600),
        ])->assertRedirect(route('admin.resource.index', 'gallery'));
        $item = \App\Models\GalleryItem::where('title', 'Uploaded Art')->firstOrFail();
        $this->assertNotEmpty($item->image);
        Storage::disk('public')->assertExists($item->image);
    }

    public function test_settings_update_changes_homepage(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/settings')->assertOk()->assertSee('Site Settings');
        $this->put('/admin/settings', ['settings' => [
            'hero_title' => "HI, I'M ALEXANDER",
            'email' => 'hello@alex.example',
        ]])->assertRedirect(route('admin.settings'));
        $this->get('/')->assertSee("HI, I'M ALEXANDER")->assertSee('hello@alex.example');
    }

    public function test_message_inbox_mark_read_and_delete(): void
    {
        $message = ContactMessage::create([
            'name' => 'Inbox Tester', 'email' => 'inbox@example.com', 'message' => 'Hello Alex!',
        ]);
        $this->actingAs($this->admin());
        $this->get('/admin/messages')->assertOk()->assertSee('Inbox Tester');
        $this->post('/admin/messages/' . $message->id . '/read')->assertRedirect();
        $this->assertTrue($message->fresh()->is_read);

        $second = ContactMessage::create([
            'name' => 'Second', 'email' => 'second@example.com', 'message' => 'Another one',
        ]);
        $this->get('/admin/messages/' . $second->id)->assertOk()->assertSee('Another one');
        $this->assertTrue($second->fresh()->is_read, 'Opening a message marks it read');

        $this->delete('/admin/messages/' . $second->id)
            ->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $second->id]);
    }

    public function test_logout(): void
    {
        $this->actingAs($this->admin());
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
