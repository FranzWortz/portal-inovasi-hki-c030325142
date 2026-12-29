<?php

namespace Tests\Feature;

use App\Models\Innovation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalInovasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_admin_and_eight_varied_innovations(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@universitas.ac.id']);
        $this->assertDatabaseCount('innovations', 8);

        foreach (Innovation::IP_TYPES as $type) {
            $this->assertTrue(
                Innovation::query()->where('ip_type', $type)->exists(),
                "Expected seeded innovation with ip_type {$type}",
            );
        }

        foreach (Innovation::STATUSES as $status) {
            $this->assertTrue(
                Innovation::query()->where('status', $status)->exists(),
                "Expected seeded innovation with status {$status}",
            );
        }
    }

    public function test_public_home_displays_highlights_and_stats(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Pusat Inovasi');
        $response->assertSee('Sambutan Kepala Pusat Inovasi');
        $response->assertSee('Katalog Inovasi Terbaru');
        $response->assertSee('Visi &amp; Misi', false);
        $response->assertSee('Fasilitas Pendukung');
    }

    public function test_public_catalog_supports_search_and_filters(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Menampilkan 8 dari 8 karya inovasi');

        $this->get('/katalog?q=bioplastik')
            ->assertOk()
            ->assertSee('Bioplastik Berbasis Limbah Kulit Singkong')
            ->assertDontSee('Sensor IoT Pemantau Kualitas Air Tambak');

        $this->get('/katalog?q=bagus+pratama')
            ->assertOk()
            ->assertSee('Sensor IoT Pemantau Kualitas Air Tambak')
            ->assertDontSee('BatikCraft AI');

        $this->get('/katalog?ip_type=Paten&status=Granted')
            ->assertOk()
            ->assertSee('Bioplastik Berbasis Limbah Kulit Singkong')
            ->assertDontSee('Katalis Mikroalga Penangkap Karbon Industri');

        $this->get('/katalog?q=tidak-ada-data-ini')
            ->assertOk()
            ->assertSee('Tidak ada inovasi yang sesuai');
    }

    public function test_public_detail_page_renders_by_slug_and_returns_404_when_missing(): void
    {
        $this->seed(DatabaseSeeder::class);

        $innovation = Innovation::query()->where('slug', 'bioplastik-berbasis-limbah-kulit-singkong')->firstOrFail();

        $this->get("/katalog/{$innovation->slug}")
            ->assertOk()
            ->assertSee($innovation->title)
            ->assertSee($innovation->inventor)
            ->assertSee($innovation->registration_number)
            ->assertSee($innovation->status);

        $this->get('/katalog/slug-tidak-ditemukan')
            ->assertNotFound();
    }

    public function test_admin_pages_require_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/innovations')->assertRedirect('/login');
        $this->get('/admin/innovations/create')->assertRedirect('/login');
    }

    public function test_admin_can_login_view_dashboard_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', [
            'email' => 'admin@universitas.ac.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@universitas.ac.id',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticated();

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Inovasi')
            ->assertSee('Draft')
            ->assertSee('Diajukan')
            ->assertSee('Terdaftar')
            ->assertSee('Granted')
            ->assertSee('Ditolak');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_can_perform_full_crud_and_status_update_on_innovations(): void
    {
        $admin = User::factory()->create();

        // Create
        $this->actingAs($admin)
            ->post('/admin/innovations', [
                'title' => 'Alat Filtrasi Air Gambut Portabel',
                'inventor' => 'Dr. Andi Saputra, M.T.',
                'ip_type' => 'Paten',
                'registration_number' => 'P00202600001',
                'status' => 'Draft',
                'submission_date' => '2026-02-10',
                'summary' => "Alat penyaring air gambut berbasis karbon aktif lokal.\n\nCocok untuk kebutuhan darurat di desa.",
                'image_path' => 'https://example.com/filtrasi.jpg',
            ])
            ->assertRedirect('/admin/innovations');

        $innovation = Innovation::query()->where('slug', 'alat-filtrasi-air-gambut-portabel')->firstOrFail();
        $this->assertSame('Draft', $innovation->status);

        // Read
        $this->actingAs($admin)
            ->get("/admin/innovations/{$innovation->id}")
            ->assertOk()
            ->assertSee('Alat Filtrasi Air Gambut Portabel');

        // Quick Status Update
        $this->actingAs($admin)
            ->patch("/admin/innovations/{$innovation->id}/status", [
                'status' => 'Granted',
            ])
            ->assertRedirect();

        $this->assertSame('Granted', $innovation->fresh()->status);

        // Update
        $this->actingAs($admin)
            ->put("/admin/innovations/{$innovation->id}", [
                'title' => 'Alat Filtrasi Air Gambut Portabel v2',
                'slug' => $innovation->slug,
                'inventor' => 'Dr. Andi Saputra, M.T.',
                'ip_type' => 'Paten',
                'registration_number' => 'P00202600002',
                'status' => 'Terdaftar',
                'submission_date' => '2026-02-15',
                'summary' => 'Versi kedua dengan filter membran lebih tahan lama.',
                'image_path' => 'images/inno_water_iot.jpg',
            ])
            ->assertRedirect('/admin/innovations');

        $this->assertDatabaseHas('innovations', [
            'id' => $innovation->id,
            'title' => 'Alat Filtrasi Air Gambut Portabel v2',
            'status' => 'Terdaftar',
        ]);

        // Reject unsafe image_path
        $this->actingAs($admin)
            ->put("/admin/innovations/{$innovation->id}", [
                'title' => 'Alat Filtrasi Air Gambut Portabel v2',
                'slug' => $innovation->slug,
                'inventor' => 'Dr. Andi Saputra, M.T.',
                'ip_type' => 'Paten',
                'status' => 'Terdaftar',
                'summary' => 'Test keamanan URL gambar.',
                'image_path' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('image_path');

        // Delete
        $this->actingAs($admin)
            ->delete("/admin/innovations/{$innovation->id}")
            ->assertRedirect('/admin/innovations');

        $this->assertDatabaseMissing('innovations', ['id' => $innovation->id]);
    }
}
