<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementFileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_announcement_with_pdf_and_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $pdfFile = UploadedFile::fake()->create('jadwal_pelatihan.pdf', 500, 'application/pdf');

        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), [
                'judul' => 'Jadwal Resmi Pelatihan PDF',
                'isi' => 'Silakan lihat file PDF terlampir.',
                'target' => 'all',
                'image' => $pdfFile,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $announcement = Announcement::where('judul', 'Jadwal Resmi Pelatihan PDF')->firstOrFail();
        $this->assertNotNull($announcement->image_path);
        $this->assertTrue($announcement->isPdf());
        $this->assertFalse($announcement->isImage());
        $this->assertNotNull($announcement->fileSizeFormatted());
        $this->assertSame('Dokumen PDF', $announcement->fileTypeLabel());
        Storage::disk('public')->assertExists($announcement->image_path);

        // Check announcement page displays attachment, trigger and modal
        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Jadwal Resmi Pelatihan PDF')
            ->assertSee('PDF Dokumen')
            ->assertSee('Lihat Isi File')
            ->assertSee('data-announcement-modal-trigger', false)
            ->assertSee('announcement-file-modal');
    }

    public function test_mentor_can_create_announcement_with_image_file(): void
    {
        Storage::fake('public');

        $mentor = User::factory()->create([
            'role' => 'mentor',
            'email_verified_at' => now(),
        ]);

        $imageFile = UploadedFile::fake()->create('flyer_tugas.png', 200, 'image/png');

        $this->actingAs($mentor)
            ->post(route('mentor.pengumuman.store'), [
                'judul' => 'Flyer Tugas Akhir Mentor',
                'isi' => 'Detail poster dan panduan ada pada gambar.',
                'target' => 'peserta',
                'image' => $imageFile,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $announcement = Announcement::where('judul', 'Flyer Tugas Akhir Mentor')->firstOrFail();
        $this->assertNotNull($announcement->image_path);
        $this->assertTrue($announcement->isImage());
        $this->assertFalse($announcement->isPdf());
        Storage::disk('public')->assertExists($announcement->image_path);

        $this->actingAs($mentor)
            ->get(route('mentor.pengumuman.index'))
            ->assertOk()
            ->assertSee('Flyer Tugas Akhir Mentor')
            ->assertSee('Lihat Isi File')
            ->assertSee('data-announcement-modal-trigger', false)
            ->assertSee('announcement-file-modal');
    }

    public function test_peserta_can_view_announcement_with_file_attachment(): void
    {
        Storage::fake('public');

        $peserta = User::factory()->create([
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $filePath = UploadedFile::fake()->create('pengumuman_magang.jpg', 200, 'image/jpeg')->store('announcements', 'public');

        $announcement = Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Pengumuman Peserta Magang',
            'isi' => 'Isi teks pengumuman penting.',
            'image_path' => $filePath,
            'target' => 'peserta',
            'published_at' => now(),
        ]);

        $this->actingAs($peserta)
            ->get(route('peserta.pengumuman.index'))
            ->assertOk()
            ->assertSee('Pengumuman Peserta Magang')
            ->assertSee('Lihat Isi File')
            ->assertSee('Unduh')
            ->assertSee('data-announcement-modal-trigger', false)
            ->assertSee('announcement-file-modal');
    }

    public function test_authorized_users_can_preview_and_download_file(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $peserta = User::factory()->create(['role' => 'peserta', 'email_verified_at' => now()]);

        $filePath = UploadedFile::fake()->create('panduan.pdf', 300, 'application/pdf')->store('announcements', 'public');

        $announcement = Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Panduan Magang 2026',
            'isi' => 'Unduh panduan terlampir.',
            'image_path' => $filePath,
            'target' => 'all',
            'published_at' => now(),
        ]);

        // Preview file route
        $showResponse = $this->actingAs($peserta)
            ->get(route('pengumuman.file.show', $announcement))
            ->assertOk();

        $this->assertStringContainsString('inline', $showResponse->headers->get('content-disposition') ?? '');
        $this->assertStringContainsString(basename($filePath), $showResponse->headers->get('content-disposition') ?? '');

        // Download file route
        $downloadResponse = $this->actingAs($peserta)
            ->get(route('pengumuman.file.download', $announcement))
            ->assertOk();

        $this->assertTrue(str_contains(
            $downloadResponse->headers->get('content-disposition') ?? '',
            'Pengumuman-panduan-magang-2026.pdf'
        ));
    }

    public function test_unauthorized_user_cannot_access_targeted_announcement_file(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $allowedPeserta = User::factory()->create(['role' => 'peserta', 'email_verified_at' => now()]);
        $unauthorizedPeserta = User::factory()->create(['role' => 'peserta', 'email_verified_at' => now()]);
        $unauthorizedMentor = User::factory()->create(['role' => 'mentor', 'email_verified_at' => now()]);

        $filePath = UploadedFile::fake()->create('rahasia.pdf', 300, 'application/pdf')->store('announcements', 'public');

        $announcement = Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Khusus Peserta Tertentu',
            'isi' => 'Hanya peserta khusus yang boleh lihat file ini.',
            'image_path' => $filePath,
            'target' => 'all',
            'published_at' => now(),
        ]);
        $announcement->targetedUsers()->attach($allowedPeserta->id);

        // Allowed peserta can access
        $this->actingAs($allowedPeserta)
            ->get(route('pengumuman.file.show', $announcement))
            ->assertOk();

        // Unauthorized peserta receives 403 Forbidden
        $this->actingAs($unauthorizedPeserta)
            ->get(route('pengumuman.file.show', $announcement))
            ->assertForbidden();

        $this->actingAs($unauthorizedPeserta)
            ->get(route('pengumuman.file.download', $announcement))
            ->assertForbidden();

        // Unauthorized mentor also receives 403 Forbidden
        $this->actingAs($unauthorizedMentor)
            ->get(route('pengumuman.file.show', $announcement))
            ->assertForbidden();

        $this->actingAs($unauthorizedMentor)
            ->get(route('pengumuman.file.download', $announcement))
            ->assertForbidden();
    }

    public function test_announcement_with_quotes_and_special_chars_renders_safely(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);

        $filePath = UploadedFile::fake()->create('brosur_pelatihan.png', 100, 'image/png')->store('announcements', 'public');

        Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Pengumuman "PENTING" & Hari Jum\'at Pelatihan',
            'isi' => "Baris 1 pengumuman.\nBaris 2 dengan kutip \"ganda\" & 'tunggal'.",
            'image_path' => $filePath,
            'target' => 'all',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertOk();

        // Check HTML entity safety in data attribute
        $response->assertSee('data-announcement-modal-trigger', false);
        $response->assertSee('data-title="Pengumuman &quot;PENTING&quot; &amp; Hari Jum&#039;at Pelatihan"', false);
    }

    public function test_dashboard_displays_announcement_file_preview_action(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);

        $filePath = UploadedFile::fake()->create('jadwal_kegiatan.pdf', 150, 'application/pdf')->store('announcements', 'public');

        Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Jadwal Agenda Balatkop',
            'isi' => 'Rincian jadwal kegiatan pelatihan.',
            'image_path' => $filePath,
            'target' => 'all',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Jadwal Agenda Balatkop')
            ->assertSee('Lampiran PDF')
            ->assertSee('data-announcement-modal-trigger', false)
            ->assertSee('announcement-file-modal');
    }

    public function test_file_route_returns_404_if_file_missing(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);

        $announcement = Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'File Hilang',
            'isi' => 'File sudah terhapus di storage.',
            'image_path' => 'announcements/nonexistent.pdf',
            'target' => 'all',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('pengumuman.file.show', $announcement))
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('pengumuman.file.download', $announcement))
            ->assertNotFound();
    }
}
