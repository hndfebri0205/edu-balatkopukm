<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarAnnouncementBadgeTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_sees_sidebar_badge_for_new_announcements_and_it_disappears_after_viewing(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        $peserta = User::factory()->create([
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);

        // Initially no badge
        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false)
            ->assertDontSee('data-mobile-announcement-indicator', false);

        // Two announcements visible to peserta, one for mentor only
        Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Info Peserta',
            'isi' => 'Untuk peserta.',
            'target' => 'peserta',
            'published_at' => now(),
        ]);
        Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Info Umum',
            'isi' => 'Untuk semua.',
            'target' => 'all',
            'published_at' => now(),
        ]);
        Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Info Mentor',
            'isi' => 'Khusus mentor.',
            'target' => 'mentor',
            'published_at' => now(),
        ]);

        // Dashboard shows unread count 2
        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('data-announcement-unread-badge', false)
            ->assertSee('data-mobile-announcement-indicator', false)
            ->assertSee('2 pengumuman belum dibaca');

        // Visiting pengumuman page marks all visible announcements read, so badge immediately disappears
        $this->actingAs($peserta)
            ->get(route('peserta.pengumuman.index'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false)
            ->assertDontSee('data-mobile-announcement-indicator', false);

        // Returning to dashboard keeps badge hidden
        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false)
            ->assertDontSee('data-mobile-announcement-indicator', false);

        // Another announcement arrives -> badge reappears with count 1
        Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Info Baru Lagi',
            'isi' => 'Pengumuman baru.',
            'target' => 'all',
            'published_at' => now(),
        ]);

        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('data-announcement-unread-badge', false)
            ->assertSee('1 pengumuman belum dibaca');
    }

    public function test_targeted_announcement_only_triggers_badge_for_selected_user(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        $selectedPeserta = User::factory()->create([
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);
        $otherPeserta = User::factory()->create([
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);

        $announcement = Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Khusus Terpilih',
            'isi' => 'Pesan khusus.',
            'target' => 'all',
            'published_at' => now(),
        ]);
        $announcement->targetedUsers()->attach($selectedPeserta->id);

        $this->actingAs($selectedPeserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('data-announcement-unread-badge', false);

        $this->actingAs($otherPeserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false);
    }

    public function test_mentor_badge_behavior_and_own_announcement_marked_read(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        $mentor = User::factory()->create([
            'role' => 'mentor',
            'email_verified_at' => now(),
        ]);

        // Mentor creates an announcement for peserta -> should NOT mark unread for creator or peserta-only for mentor
        $this->actingAs($mentor)
            ->post(route('mentor.pengumuman.store'), [
                'judul' => 'Info Dari Mentor',
                'isi' => 'Untuk semua.',
                'target' => 'all',
            ])
            ->assertRedirect();

        $this->actingAs($mentor)
            ->get(route('mentor.dashboard'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false);

        // Admin creates an announcement for mentor
        Announcement::create([
            'created_by' => $admin->id,
            'judul' => 'Briefing Mentor',
            'isi' => 'Harap hadir rapat.',
            'target' => 'mentor',
            'published_at' => now(),
        ]);

        $this->actingAs($mentor)
            ->get(route('mentor.dashboard'))
            ->assertOk()
            ->assertSee('data-announcement-unread-badge', false)
            ->assertSee('1 pengumuman belum dibaca');

        // Visiting mentor pengumuman page clears badge
        $this->actingAs($mentor)
            ->get(route('mentor.pengumuman.index'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false);
    }

    public function test_admin_badge_behavior_and_own_announcement_marked_read(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        $mentor = User::factory()->create([
            'role' => 'mentor',
            'email_verified_at' => now(),
        ]);

        // Admin creates announcement -> already read for admin
        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), [
                'judul' => 'Info Admin',
                'isi' => 'Pengumuman admin.',
                'target' => 'all',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false);

        // Mentor creates announcement -> admin gets badge until visiting admin pengumuman
        $this->actingAs($mentor)
            ->post(route('mentor.pengumuman.store'), [
                'judul' => 'Info Mentor Baru',
                'isi' => 'Untuk peserta.',
                'target' => 'peserta',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-announcement-unread-badge', false)
            ->assertSee('1 pengumuman belum dibaca');

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertDontSee('data-announcement-unread-badge', false);
    }
}
