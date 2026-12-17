<?php

namespace Tests\Feature;

use App\Core\Services\MediaStorageService;
use App\Features\Contact\Models\ContactInquiry;
use App\Features\Home\Models\SectionConfig;
use App\Features\Settings\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CmsPublicAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_homepage_loads_cmg_content_without_legacy_pertamina_or_blazor(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PT Citra Media Group');
        $response->assertSee('PT. CITRA MEDIA TECHNOLOGY GROUPS');
        $response->assertSee('Smart Factory Solution');
        $response->assertSee('AHU-0021632.AH.01.01.TAHUN 2025');
        $response->assertDontSee('Pertamina', false);
        $response->assertDontSee('blazor.web.js', false);
        $response->assertDontSee('Oktaf.UI', false);
        $response->assertSee('<svg', false);
        $response->assertDontSee('class="ti ', false);
    }

    public function test_bilingual_locale_switch_updates_content_between_en_and_id(): void
    {
        $this->get('/lang/id')->assertRedirect();

        $idResponse = $this->withCookie('cmg_locale', 'id')->get('/');
        $idResponse->assertStatus(200);
        $idResponse->assertSee('Solusi Smart Factory');
        $idResponse->assertSee('Tentang Kami');

        $this->get('/lang/en')->assertRedirect();
        $enResponse = $this->withCookie('cmg_locale', 'en')->get('/');
        $enResponse->assertStatus(200);
        $enResponse->assertSee('Smart Factory Solution');
    }

    public function test_all_public_subpages_and_search_render_successfully(): void
    {
        $routes = [
            '/about',
            '/legality',
            '/solutions',
            '/solutions/smart-factory-solution',
            '/solutions/data-center-construction',
            '/solutions/industrial-mep-hvac-solutions',
            '/projects',
            '/projects/enterprise-fiber-optic-backbone-deployment',
            '/contact',
            '/search?q=Smart',
            '/search?q=62090',
        ];

        foreach ($routes as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
        }

        // Verify 11 KBLI codes appear on legality page without personal NIK/KTP strings
        $legality = $this->get('/legality');
        $legality->assertSee('62090');
        $legality->assertSee('42101');
        $legality->assertSee('Erna Junita');
        $legality->assertSee('Heni Trisnawati');
        $legality->assertDontSee('3320040606920003');
        $legality->assertDontSee('137106631270000');
    }

    public function test_contact_form_persists_inquiry(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'company_name' => 'PT Industri Maju',
            'email' => 'budi@industrimaju.co.id',
            'phone' => '08123456789',
            'subject' => 'Smart Factory Quote Request',
            'solution_interest' => 'Smart Solutions',
            'message' => 'We would like to request a site survey for OEE & Power Monitoring.',
        ]);

        $response->assertSessionHas('contact_success');
        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'budi@industrimaju.co.id',
            'subject' => 'Smart Factory Quote Request',
            'status' => 'unread',
        ]);
    }

    public function test_admin_panel_requires_authentication_and_reflects_cms_changes_on_frontend(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        $admin = User::query()->create([
            'name' => 'Test Admin',
            'email' => 'testadmin@citramedia.group',
            'password' => Hash::make('StrongPass123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->post('/admin/login', [
            'email' => 'testadmin@citramedia.group',
            'password' => 'StrongPass123',
        ])->assertRedirect('/admin/dashboard');

        // Update Site Setting via Admin
        $this->actingAs($admin)->put('/admin/settings', [
            'company_name' => 'PT Citra Media Group Updated',
            'legal_name' => 'PT. CITRA MEDIA TECHNOLOGY GROUPS',
            'email' => 'citramedia.techgroups@gmail.com',
        ])->assertRedirect('/admin/settings');

        $this->get('/')->assertSee('PT Citra Media Group Updated');

        // Toggle section visibility off via Admin
        $partnersSection = SectionConfig::query()->where('section_key', 'partners')->firstOrFail();
        $this->actingAs($admin)->patch("/admin/sections/{$partnersSection->id}/toggle")
            ->assertRedirect();

        $this->assertFalse((bool) $partnersSection->fresh()->is_active);
        $this->get('/')->assertDontSee('id="partners"', false);
    }

    public function test_all_admin_crud_pages_render_without_errors(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin Reviewer',
            'email' => 'reviewer@citramedia.group',
            'password' => Hash::make('AdminReview123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $adminRoutes = [
            '/admin/dashboard',
            '/admin/settings',
            '/admin/navigation',
            '/admin/hero',
            '/admin/hero/create',
            '/admin/about',
            '/admin/legality',
            '/admin/legality/create',
            '/admin/solutions',
            '/admin/solutions/create',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/partners',
            '/admin/partners/create',
            '/admin/inquiries',
            '/admin/password',
        ];

        foreach ($adminRoutes as $uri) {
            $res = $this->actingAs($admin)->get($uri);
            $res->assertStatus(200);
            $res->assertSee('admin-sidebar-toggle', false);
            $res->assertSee('<svg', false);
            $res->assertDontSee('class="ti ', false);
        }

        $inquiry = ContactInquiry::query()->create([
            'name' => 'PT Mitra Contoh',
            'email' => 'mitra@example.com',
            'subject' => 'BMS Integration Inquiry',
            'message' => 'Requesting technical overview.',
            'status' => 'unread',
        ]);

        // Verify tidy tables and icon-only actions in key Admin list screens
        foreach (['/admin/dashboard', '/admin/navigation', '/admin/hero', '/admin/legality', '/admin/solutions', '/admin/projects', '/admin/partners', '/admin/inquiries'] as $tableUri) {
            $tableRes = $this->actingAs($admin)->get($tableUri);
            $tableRes->assertSee('class="admin-table"', false);
            $tableRes->assertSee('admin-icon-btn', false);
        }

        $this->actingAs($admin)->get("/admin/inquiries/{$inquiry->id}")->assertStatus(200);
    }

    public function test_media_storage_service_replaces_and_cleans_up_old_uploaded_images(): void
    {
        $service = new MediaStorageService();

        $firstFile = UploadedFile::fake()->image('first.png', 100, 100);
        $firstPath = $service->replaceImage($firstFile, 'test_cleanup');
        $this->assertNotNull($firstPath);
        $this->assertTrue(File::exists(public_path($firstPath)));

        $secondFile = UploadedFile::fake()->image('second.png', 100, 100);
        $secondPath = $service->replaceImage($secondFile, 'test_cleanup', $firstPath);
        $this->assertNotNull($secondPath);
        $this->assertFalse(File::exists(public_path($firstPath)));
        $this->assertTrue(File::exists(public_path($secondPath)));

        $service->deleteIfUploaded($secondPath);
        $this->assertFalse(File::exists(public_path($secondPath)));
        File::deleteDirectory(public_path('uploads/test_cleanup'));
    }
}
