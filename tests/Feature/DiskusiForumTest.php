<?php

namespace Tests\Feature;

use App\Models\DiskusiKomentar;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\LearningProgress;
use App\Models\Materi;
use App\Models\MaterialAccessLog;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DiskusiForumTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $mentor;
    private User $otherMentor;
    private User $pesertaUnlocked;
    private User $pesertaLocked;
    private User $pesertaNotEnrolled;
    private Kelas $kelas;
    private Materi $diskusi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $this->mentor = User::factory()->create(['role' => 'mentor', 'email_verified_at' => now()]);
        $this->otherMentor = User::factory()->create(['role' => 'mentor', 'email_verified_at' => now()]);
        $this->pesertaUnlocked = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta Aktif', 'email_verified_at' => now()]);
        $this->pesertaLocked = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta Terkunci', 'email_verified_at' => now()]);
        $this->pesertaNotEnrolled = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta Luar', 'email_verified_at' => now()]);

        $program = Program::create([
            'nama' => 'Program Inkubasi Bisnis Balatkop',
            'deskripsi' => 'Program pelatihan kewirausahaan terpadu',
        ]);

        $this->kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Manajemen Keuangan UMKM',
            'deskripsi' => 'Pengelolaan kas dan laporan keuangan bagi UMKM',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDays(2),
            'selesai' => now()->addDays(5),
            'kapasitas' => 25,
            'peserta_terdaftar' => 2,
            'status' => 'aktif',
            'learning_flow' => [
                'attendance' => false,
                'pretest' => false,
                'materials' => true,
                'discussion' => true,
                'posttest' => false,
                'evaluation' => false,
            ],
        ]);

        // Materi pembelajaran reguler
        Materi::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Materi 1: Pembukuan Sederhana',
            'isi' => 'Konten dasar pembukuan...',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);

        // Topik Diskusi
        $this->diskusi = Materi::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Diskusi: Strategi Penetapan Harga Pokok Penjualan',
            'isi' => 'Bagaimana cara menentukan HPP yang tepat saat biaya bahan baku berfluktuasi?',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 2,
        ]);

        // Enroll peserta
        KelasEnrollment::create([
            'peserta_id' => $this->pesertaUnlocked->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->pesertaLocked->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        // Peserta Unlocked telah menyelesaikan materi
        LearningProgress::create([
            'peserta_id' => $this->pesertaUnlocked->id,
            'kelas_id' => $this->kelas->id,
            'material_completed_at' => now(),
        ]);

        // Peserta Locked belum menyelesaikan materi (material_completed_at null)
        LearningProgress::create([
            'peserta_id' => $this->pesertaLocked->id,
            'kelas_id' => $this->kelas->id,
            'material_completed_at' => null,
        ]);
    }

    public function test_mentor_sees_inline_discussion_forum_in_kelas_show(): void
    {
        $response = $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas));

        $response->assertStatus(200);
        $response->assertSee('Strategi Penetapan Harga Pokok Penjualan');
        $response->assertSee('Balas');
        $response->assertSee('Edit Topik');
    }

    public function test_mentor_cannot_open_kelas_or_comment_in_another_mentor_class(): void
    {
        $this->actingAs($this->otherMentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertStatus(403);

        $this->actingAs($this->otherMentor)
            ->post(route('diskusi.komentar.store', [$this->kelas, $this->diskusi]), [
                'komentar' => 'Komentar tidak sah',
            ])
            ->assertStatus(403);
    }

    public function test_admin_sees_inline_discussion_forum_in_kelas_show(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.kelas.show', $this->kelas));

        $response->assertStatus(200);
        $response->assertSee('Strategi Penetapan Harga Pokok Penjualan');
        $response->assertSee('Balas');
        $response->assertSee('Edit Topik');
    }

    public function test_inline_discussion_thread_and_threaded_replies_render_for_all_roles(): void
    {
        $parent = DiskusiKomentar::create([
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->pesertaUnlocked->id,
            'komentar' => 'Bagaimana menghitung biaya kemasan?',
        ]);

        DiskusiKomentar::create([
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->mentor->id,
            'parent_id' => $parent->id,
            'komentar' => 'Cek panduan di https://guruberbagi.kemdikbud.go.id/ untuk rincian.',
        ]);

        foreach ([
            [$this->mentor, 'mentor.kelas.show'],
            [$this->admin, 'admin.kelas.show'],
            [$this->pesertaUnlocked, 'peserta.kelas.show'],
        ] as [$user, $routeName]) {
            $this->actingAs($user)
                ->get(route($routeName, $this->kelas))
                ->assertOk()
                ->assertSee('Re: Strategi Penetapan Harga Pokok Penjualan')
                ->assertSee('Bagaimana menghitung biaya kemasan?')
                ->assertSee('border-l-blue-600')
                ->assertDontSee('Lihat induk')
                ->assertSee('Membalas komentar')
                ->assertSee('Peserta Aktif')
                ->assertSee('https://guruberbagi.kemdikbud.go.id/', false);
        }
    }

    public function test_peserta_sees_inline_discussion_only_when_unlocked(): void
    {
        $this->actingAs($this->pesertaUnlocked)
            ->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Strategi Penetapan Harga Pokok Penjualan')
            ->assertSee('Balas');

        $this->actingAs($this->pesertaLocked)
            ->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertDontSee('Strategi Penetapan Harga Pokok Penjualan')
            ->assertSee('Forum diskusi akan terbuka setelah materi selesai dipelajari.');

        $this->actingAs($this->pesertaNotEnrolled)
            ->get(route('peserta.kelas.show', $this->kelas))
            ->assertStatus(403);
    }

    public function test_peserta_can_post_comment_and_participation_is_recorded(): void
    {
        $komentarText = 'Menurut pengalaman saya, penetapan harga berbasis margin target lebih fleksibel.';

        $response = $this->actingAs($this->pesertaUnlocked)
            ->post(route('diskusi.komentar.store', [$this->kelas, $this->diskusi]), [
                'komentar' => $komentarText,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'Tanggapan Anda berhasil dikirim ke forum diskusi.');

        $this->assertDatabaseHas('diskusi_komentars', [
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->pesertaUnlocked->id,
            'komentar' => $komentarText,
        ]);

        $this->assertDatabaseHas('material_access_logs', [
            'peserta_id' => $this->pesertaUnlocked->id,
            'materi_id' => $this->diskusi->id,
            'kelas_id' => $this->kelas->id,
        ]);
    }

    public function test_peserta_cannot_post_comment_when_discussion_is_locked(): void
    {
        $response = $this->actingAs($this->pesertaLocked)
            ->post(route('diskusi.komentar.store', [$this->kelas, $this->diskusi]), [
                'komentar' => 'Komentar ketika terkunci',
            ]);

        $response->assertRedirect(route('peserta.kelas.show', $this->kelas));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('diskusi_komentars', [
            'komentar' => 'Komentar ketika terkunci',
        ]);
    }

    public function test_mentor_and_admin_can_post_comments(): void
    {
        $mentorComment = 'Bagus sekali masukannya, pastikan biaya overhead tetap dihitung per unit.';
        $adminComment = 'Diskusi terpantau berjalan aktif dan produktif.';

        $this->actingAs($this->mentor)
            ->post(route('diskusi.komentar.store', [$this->kelas, $this->diskusi]), [
                'komentar' => $mentorComment,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('diskusi_komentars', [
            'user_id' => $this->mentor->id,
            'komentar' => $mentorComment,
        ]);

        $this->actingAs($this->admin)
            ->post(route('diskusi.komentar.store', [$this->kelas, $this->diskusi]), [
                'komentar' => $adminComment,
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('diskusi_komentars', [
            'user_id' => $this->admin->id,
            'komentar' => $adminComment,
        ]);
    }

    public function test_comment_validation_fails_on_empty_or_short_input(): void
    {
        $response = $this->actingAs($this->pesertaUnlocked)
            ->post(route('diskusi.komentar.store', [$this->kelas, $this->diskusi]), [
                'komentar' => '',
            ]);

        $response->assertSessionHasErrors('komentar');
    }

    public function test_author_can_delete_own_comment(): void
    {
        $komentar = DiskusiKomentar::create([
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->pesertaUnlocked->id,
            'komentar' => 'Komentar untuk dihapus sendiri',
        ]);

        $response = $this->actingAs($this->pesertaUnlocked)
            ->delete(route('diskusi.komentar.destroy', [$this->kelas, $this->diskusi, $komentar]));

        $response->assertRedirect();
        $response->assertSessionHas('status', 'Tanggapan berhasil dihapus dari forum diskusi.');

        $this->assertDatabaseMissing('diskusi_komentars', [
            'id' => $komentar->id,
        ]);
    }

    public function test_mentor_can_delete_peserta_comment_in_own_class(): void
    {
        $komentar = DiskusiKomentar::create([
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->pesertaUnlocked->id,
            'komentar' => 'Komentar yang melanggar ketentuan',
        ]);

        $response = $this->actingAs($this->mentor)
            ->delete(route('diskusi.komentar.destroy', [$this->kelas, $this->diskusi, $komentar]));

        $response->assertRedirect();
        $this->assertDatabaseMissing('diskusi_komentars', ['id' => $komentar->id]);
    }

    public function test_admin_can_delete_any_comment(): void
    {
        $komentar = DiskusiKomentar::create([
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->mentor->id,
            'komentar' => 'Komentar mentor yang dimoderasi oleh admin',
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('diskusi.komentar.destroy', [$this->kelas, $this->diskusi, $komentar]));

        $response->assertRedirect();
        $this->assertDatabaseMissing('diskusi_komentars', ['id' => $komentar->id]);
    }

    public function test_peserta_cannot_delete_other_user_comment(): void
    {
        $komentar = DiskusiKomentar::create([
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->mentor->id,
            'komentar' => 'Komentar milik mentor',
        ]);

        $response = $this->actingAs($this->pesertaUnlocked)
            ->delete(route('diskusi.komentar.destroy', [$this->kelas, $this->diskusi, $komentar]));

        $response->assertStatus(403);
        $this->assertDatabaseHas('diskusi_komentars', ['id' => $komentar->id]);
    }

    public function test_mentor_can_create_discussion_topic_via_store_and_appears_in_show(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->mentor)
            ->post(route('mentor.kelas.diskusi.store', $this->kelas), [
                'topik' => 'Peluang Ekspor UMKM 2026',
                'isi' => 'Apa saja sertifikasi yang harus disiapkan untuk menembus pasar internasional?',
                'pertemuan' => 2,
                'file' => UploadedFile::fake()->create('panduan-ekspor.pdf', 100, 'application/pdf'),
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('materis', [
            'kelas_id' => $this->kelas->id,
            'judul' => 'Diskusi: Peluang Ekspor Umkm 2026',
            'pertemuan' => 2,
        ]);

        $newDiskusi = Materi::where('kelas_id', $this->kelas->id)
            ->where('judul', 'like', '%Peluang Ekspor%')
            ->first();

        $this->assertNotNull($newDiskusi);
        $this->assertNotNull($newDiskusi->file);
        Storage::disk('public')->assertExists($newDiskusi->file);

        // Mentor sees the new topic & attachment inline on kelas show
        $mentorShow = $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas));
        $mentorShow->assertOk();
        $mentorShow->assertSee('Peluang Ekspor Umkm 2026');
        $mentorShow->assertSee('panduan-ekspor.pdf');
    }

    public function test_mentor_and_peserta_can_post_nested_reply_and_edit_comment(): void
    {
        $parent = DiskusiKomentar::create([
            'kelas_id' => $this->kelas->id,
            'materi_id' => $this->diskusi->id,
            'user_id' => $this->pesertaUnlocked->id,
            'komentar' => 'Pertanyaan awal peserta',
        ]);

        $this->actingAs($this->mentor)
            ->post(route('diskusi.komentar.store', [$this->kelas, $this->diskusi]), [
                'parent_id' => $parent->id,
                'komentar' => 'Balasan mentor terindeks',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('diskusi_komentars', [
            'materi_id' => $this->diskusi->id,
            'parent_id' => $parent->id,
            'komentar' => 'Balasan mentor terindeks',
        ]);

        $this->actingAs($this->pesertaUnlocked)
            ->put(route('diskusi.komentar.update', [$this->kelas, $this->diskusi, $parent]), [
                'komentar' => 'Pertanyaan awal peserta (revisi)',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('diskusi_komentars', [
            'id' => $parent->id,
            'komentar' => 'Pertanyaan awal peserta (revisi)',
        ]);
    }

    public function test_admin_can_create_discussion_topic_via_store(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.kelas.diskusi.store', $this->kelas), [
                'topik' => 'Kepatuhan Pajak UMKM',
                'isi' => 'Bagaimana memanfaatkan insentif PPh Final 0.5%?',
                'pertemuan' => 3,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('materis', [
            'kelas_id' => $this->kelas->id,
            'judul' => 'Diskusi: Kepatuhan Pajak Umkm',
            'pertemuan' => 3,
        ]);
    }

    public function test_peserta_can_download_attached_discussion_file_via_get(): void
    {
        Storage::fake('public');
        $filePath = UploadedFile::fake()->create('materi-diskusi.pdf', 50, 'application/pdf')->store('materi-files', 'public');
        $this->diskusi->update(['file' => $filePath]);

        // Class page renders inline discussion preview + GET download link
        $viewResponse = $this->actingAs($this->pesertaUnlocked)
            ->get(route('peserta.kelas.show', $this->kelas));
        $viewResponse->assertOk();
        $viewResponse->assertSee(route('peserta.kelas.materi.download', [$this->kelas, $this->diskusi]));

        // GET download works
        $downloadResponse = $this->actingAs($this->pesertaUnlocked)
            ->get(route('peserta.kelas.materi.download', [$this->kelas, $this->diskusi]));
        $downloadResponse->assertOk();
    }

    public function test_non_discussion_material_cannot_receive_discussion_comments(): void
    {
        $regularMateri = Materi::where('kelas_id', $this->kelas->id)
            ->where('judul', 'like', 'Materi 1%')
            ->first();

        $this->actingAs($this->admin)
            ->post(route('diskusi.komentar.store', [$this->kelas, $regularMateri]), [
                'komentar' => 'Tidak boleh masuk ke materi biasa',
            ])
            ->assertStatus(404);
    }

    public function test_mentor_and_admin_kelas_show_render_discussion_creation_form(): void
    {
        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee(route('mentor.kelas.diskusi.store', $this->kelas))
            ->assertSee('Buka Topik Forum Diskusi');

        $this->actingAs($this->admin)
            ->get(route('admin.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee(route('admin.kelas.diskusi.store', $this->kelas))
            ->assertSee('Buka Topik Forum Diskusi');
    }
}
