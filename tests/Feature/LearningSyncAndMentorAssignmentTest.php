<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Materi;
use App\Models\Program;
use App\Models\Quiz;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningSyncAndMentorAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $mentor;

    private User $otherMentor;

    private User $peserta;

    private Kelas $kelas;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create([
            'name' => 'Admin Utama',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->mentor = User::factory()->create([
            'name' => 'Mentor Budi',
            'role' => 'mentor',
            'email_verified_at' => now(),
        ]);

        $this->otherMentor = User::factory()->create([
            'name' => 'Mentor Lain',
            'role' => 'mentor',
            'email_verified_at' => now(),
        ]);

        $this->peserta = User::factory()->create([
            'name' => 'Peserta Sari',
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);

        $program = Program::create([
            'nama' => 'Program Manajemen UKM',
            'deskripsi' => 'Program sinkronisasi pembelajaran.',
        ]);

        $this->kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Kewirausahaan A',
            'deskripsi' => 'Kelas uji sinkronisasi.',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 30,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->peserta->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);
    }

    public function test_mentor_can_create_edit_upload_and_delete_assignment_on_own_class(): void
    {
        $file1 = UploadedFile::fake()->create('soal_awal.pdf', 200, 'application/pdf');

        $this->actingAs($this->mentor)
            ->post(route('mentor.kelas.tugas.store', $this->kelas), [
                'judul' => 'Tugas BMC Mentor',
                'deskripsi' => 'Buat kanvas model bisnis.',
                'file_soal' => $file1,
                'deadline' => now()->addDays(3)->format('Y-m-d\TH:i'),
                'nilai_maksimal' => 100,
                'status' => 'aktif',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $tugas = Tugas::where('judul', 'Tugas BMC Mentor')->firstOrFail();
        $this->assertSame($this->mentor->id, $tugas->created_by);
        $this->assertNotNull($tugas->file_soal);
        Storage::disk('public')->assertExists($tugas->file_soal);

        $oldPath = $tugas->file_soal;

        // Mentor can open class page and submission review page without route error
        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Tugas BMC Mentor')
            ->assertSee(route('mentor.kelas.tugas.show', [$this->kelas, $tugas]), false);

        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.tugas.show', [$this->kelas, $tugas]))
            ->assertOk()
            ->assertSee('Tugas BMC Mentor')
            ->assertSee('Lampiran Soal');

        // Mentor edits assignment and replaces file
        $file2 = UploadedFile::fake()->create('soal_revisi.pdf', 250, 'application/pdf');
        $this->actingAs($this->mentor)
            ->put(route('mentor.kelas.tugas.update', [$this->kelas, $tugas]), [
                'judul' => 'Tugas BMC Revisi',
                'deskripsi' => 'Instruksi diperbarui.',
                'file_soal' => $file2,
                'deadline' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'nilai_maksimal' => 90,
                'status' => 'aktif',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $tugas->refresh();
        $this->assertSame('Tugas BMC Revisi', $tugas->judul);
        $this->assertSame(90, $tugas->nilai_maksimal);
        $this->assertNotSame($oldPath, $tugas->file_soal);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($tugas->file_soal);

        // Unauthorized mentor cannot modify or delete this class's assignment
        $this->actingAs($this->otherMentor)
            ->put(route('mentor.kelas.tugas.update', [$this->kelas, $tugas]), [
                'judul' => 'Hack',
                'deadline' => now()->addDay()->format('Y-m-d\TH:i'),
                'nilai_maksimal' => 10,
                'status' => 'aktif',
            ])
            ->assertForbidden();

        $this->actingAs($this->otherMentor)
            ->delete(route('mentor.kelas.tugas.destroy', [$this->kelas, $tugas]))
            ->assertForbidden();

        // Owner mentor deletes assignment and file is removed
        $currentPath = $tugas->file_soal;
        $this->actingAs($this->mentor)
            ->delete(route('mentor.kelas.tugas.destroy', [$this->kelas, $tugas]))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
        Storage::disk('public')->assertMissing($currentPath);
    }

    public function test_admin_created_items_are_immediately_visible_to_mentor_with_creator_label(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.tugas.store'), [
                'kelas_id' => $this->kelas->id,
                'judul' => 'Tugas Dari Admin',
                'deskripsi' => 'Dikerjakan kelompok.',
                'deadline' => now()->addDays(4)->format('Y-m-d H:i'),
                'nilai_maksimal' => 100,
                'status' => 'aktif',
            ])
            ->assertRedirect(route('admin.tugas.index'));

        $this->actingAs($this->admin)
            ->post(route('admin.materi.store'), [
                'kelas_id' => $this->kelas->id,
                'judul' => 'Materi Dari Admin',
                'isi' => 'Ringkasan modul.',
                'pertemuan' => 1,
                'tipe' => 'pdf',
            ])
            ->assertRedirect(route('admin.materi.index'));

        $this->actingAs($this->admin)
            ->post(route('admin.absensi.store'), [
                'kelas_id' => $this->kelas->id,
                'pertemuan' => 1,
                'deskripsi' => 'Presensi sesi 1 oleh Admin',
                'mulai' => now()->format('Y-m-d H:i'),
                'selesai' => now()->addHours(2)->format('Y-m-d H:i'),
                'status' => 'aktif',
                'deadline' => '23:59',
            ])
            ->assertRedirect(route('admin.absensi.index'));

        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Tugas Dari Admin')
            ->assertSee('Materi Dari Admin')
            ->assertSee('Pertemuan 1')
            ->assertSee('Dibuat oleh Admin: Admin Utama');

        $this->actingAs($this->mentor)
            ->get(route('mentor.absensi.index'))
            ->assertOk()
            ->assertSee('Presensi sesi 1 oleh Admin')
            ->assertSee('Dibuat oleh Admin: Admin Utama');
    }

    public function test_mentor_created_items_are_immediately_visible_to_admin_with_creator_label(): void
    {
        $this->actingAs($this->mentor)
            ->post(route('mentor.kelas.tugas.store', $this->kelas), [
                'judul' => 'Tugas Dari Mentor',
                'deskripsi' => 'Proyek akhir.',
                'deadline' => now()->addDays(4)->format('Y-m-d\TH:i'),
                'nilai_maksimal' => 100,
                'status' => 'aktif',
            ])
            ->assertRedirect();

        $this->actingAs($this->mentor)
            ->post(route('mentor.kelas.materi.store', $this->kelas), [
                'judul' => 'Materi Dari Mentor',
                'isi' => 'Artikel bisnis.',
                'pertemuan' => 2,
                'tipe' => 'artikel',
            ])
            ->assertRedirect();

        $this->actingAs($this->mentor)
            ->post(route('mentor.absensi.store'), [
                'kelas_id' => $this->kelas->id,
                'pertemuan' => 2,
                'deskripsi' => 'Presensi sesi 2 oleh Mentor',
                'mulai' => now()->format('Y-m-d H:i'),
                'selesai' => now()->addHours(2)->format('Y-m-d H:i'),
                'status' => 'aktif',
                'deadline' => '23:59',
            ])
            ->assertRedirect(route('mentor.absensi.index'));

        $this->actingAs($this->admin)
            ->get(route('admin.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Tugas Dari Mentor')
            ->assertSee('Materi Dari Mentor')
            ->assertSee('Pertemuan 2')
            ->assertSee('Dibuat oleh Mentor: Mentor Budi');

        $this->actingAs($this->admin)
            ->get(route('admin.tugas.index'))
            ->assertOk()
            ->assertSee('Tugas Dari Mentor')
            ->assertSee('Dibuat oleh Mentor: Mentor Budi');

        $this->actingAs($this->admin)
            ->get(route('admin.materi.index'))
            ->assertOk()
            ->assertSee('Materi Dari Mentor')
            ->assertSee('Dibuat oleh Mentor: Mentor Budi');

        $this->actingAs($this->admin)
            ->get(route('admin.absensi.index'))
            ->assertOk()
            ->assertSee('Kelas Kewirausahaan A')
            ->assertSee('Dibuat oleh Mentor: Mentor Budi');
    }

    public function test_sequential_learning_flow_locks_and_unlocks_across_admin_and_mentor_items(): void
    {
        // Admin creates Presensi & Materi; Mentor creates Pretest, Diskusi, Posttest, Evaluasi, Tugas
        $absensi = Absensi::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->admin->id,
            'pertemuan' => 1,
            'mulai' => now()->subMinutes(15),
            'selesai' => now()->addHours(2),
            'deadline' => '23:59:59',
            'status' => 'aktif',
        ]);

        $pretest = Quiz::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->mentor->id,
            'judul' => 'Pretest Terpadu',
            'tipe' => 'pretest',
            'status' => 'aktif',
        ]);

        $materi = Materi::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->admin->id,
            'judul' => 'Materi Terpadu',
            'isi' => 'Konten materi.',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);

        $diskusi = Materi::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->mentor->id,
            'judul' => 'Diskusi: Studi Kasus',
            'isi' => 'Topik diskusi.',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 2,
        ]);

        $posttest = Quiz::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->admin->id,
            'judul' => 'Post Test Terpadu',
            'tipe' => 'posttest',
            'status' => 'aktif',
        ]);

        Materi::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->mentor->id,
            'judul' => 'Evaluasi: Umpan Balik',
            'isi' => 'Isi evaluasi.',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 3,
        ]);

        $fileSoal = UploadedFile::fake()->create('panduan_tugas.pdf', 120, 'application/pdf')->store('tugas_files', 'public');
        $tugas = Tugas::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->mentor->id,
            'judul' => 'Tugas Terpadu',
            'deskripsi' => 'Kerjakan sesuai panduan.',
            'file_soal' => $fileSoal,
            'deadline' => now()->addDays(2),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ]);

        $this->actingAs($this->peserta);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        // Before attendance: pretest, materials, discussion, posttest, evaluation, and assignment are all locked
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $pretest]), [
            'file' => UploadedFile::fake()->createWithContent('locked-pretest.png', $pngBytes),
        ])->assertForbidden();
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $materi]))->assertForbidden();
        $this->post(route('diskusi.komentar.store', [$this->kelas, $diskusi]), ['komentar' => 'Terkunci'])->assertRedirect(route('peserta.kelas.show', $this->kelas));
        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $tugas]))->assertForbidden();

        // 1. Complete Attendance -> Pretest unlocks, Materials still locked
        $this->post(route('peserta.absensi.store'), ['absensi_id' => $absensi->id])->assertRedirect();
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $materi]))->assertForbidden();

        // 2. Complete Pretest with proof -> Materials unlock, Discussion still locked
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $pretest]), [
            'file' => UploadedFile::fake()->createWithContent('pretest-proof.png', $pngBytes),
        ])->assertRedirect();
        $this->post(route('diskusi.komentar.store', [$this->kelas, $diskusi]), ['komentar' => 'Masih terkunci'])->assertRedirect(route('peserta.kelas.show', $this->kelas));

        // 3. View Material -> Discussion unlocks, Posttest still locked
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $materi]))->assertRedirect();
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $posttest]), [
            'file' => UploadedFile::fake()->createWithContent('locked-posttest.png', $pngBytes),
        ])->assertForbidden();

        // 4. Participate in Discussion inline -> Posttest unlocks, Evaluation & Assignment still locked
        $this->get(route('peserta.kelas.show', $this->kelas))->assertOk()->assertSee('Studi Kasus');
        $this->post(route('diskusi.komentar.store', [$this->kelas, $diskusi]), ['komentar' => 'Tanggapan peserta terpadu'])->assertRedirect();
        $this->post(route('peserta.kelas.evaluasi.submit', $this->kelas))->assertForbidden();

        // 5. Complete Posttest with proof -> Evaluation unlocks, Assignment still locked
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $posttest]), [
            'file' => UploadedFile::fake()->createWithContent('posttest-proof.png', $pngBytes),
        ])->assertRedirect();
        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $tugas]))->assertForbidden();

        // 6. Submit Evaluation -> Assignment unlocks and shows inline file preview + download
        $this->post(route('peserta.kelas.evaluasi.submit', $this->kelas))->assertRedirect();
        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $tugas]))
            ->assertOk()
            ->assertSee('Tugas Terpadu')
            ->assertSee(basename($fileSoal))
            ->assertSee('<iframe', false);
    }

    public function test_assignment_files_and_youtube_links_preview_inline_for_peserta_mentor_and_admin(): void
    {
        $this->kelas->update([
            'skip_attendance' => true,
            'skip_pretest' => true,
            'skip_materials' => true,
            'skip_discussion' => true,
            'skip_posttest' => true,
            'skip_evaluation' => true,
        ]);

        // 1. Mentor uploads a text file + YouTube link in url + external link & HTML in deskripsi
        $this->actingAs($this->mentor);
        $txtFile = UploadedFile::fake()->createWithContent('catatan_soal.txt', 'Isi instruksi berkas latihan tahap 1');

        $this->post(route('mentor.kelas.tugas.store', $this->kelas), [
            'judul' => 'Tugas Video & Teks',
            'deskripsi' => "Tonton panduan di https://example.com/panduan <script>alert('xss')</script>",
            'file_soal' => $txtFile,
            'url' => 'https://youtu.be/dQw4w9WgXcQ',
            'deadline' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ])->assertRedirect();

        $mentorTugas = Tugas::where('judul', 'Tugas Video & Teks')->firstOrFail();

        // 2. Admin uploads a PDF + YouTube link pasted inside deskripsi (without url field)
        $this->actingAs($this->admin);
        $pdfFile = UploadedFile::fake()->create('modul_soal.pdf', 80, 'application/pdf');

        $this->post(route('admin.kelas.tugas.store', $this->kelas), [
            'judul' => 'Tugas PDF & Link Deskripsi',
            'deskripsi' => 'Simak video berikut: https://www.youtube.com/watch?v=abcdefghijk',
            'file_soal' => $pdfFile,
            'deadline' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ])->assertRedirect();

        $adminTugas = Tugas::where('judul', 'Tugas PDF & Link Deskripsi')->firstOrFail();

        // 3. Also test DOCX text extraction via ZipArchive
        $docxRelative = 'tugas_files/contoh_soal.docx';
        $docxFullPath = Storage::disk('public')->path($docxRelative);
        @mkdir(dirname($docxFullPath), 0777, true);
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($docxFullPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);
        $zip->addFromString('word/document.xml', '<w:document><w:body><w:p><w:r><w:t>Paragraf Pertama Soal DOCX</w:t></w:r></w:p></w:body></w:document>');
        $zip->close();

        $docxTugas = Tugas::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->admin->id,
            'judul' => 'Tugas DOCX',
            'deskripsi' => 'Lihat dokumen.',
            'file_soal' => $docxRelative,
            'url' => 'https://drive.google.com/file/d/1AbCDefGhIjK/view?usp=sharing',
            'deadline' => now()->addDays(4),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ]);

        // 4. Submit evaluation to unlock assignment stage, then verify Peserta sees inline previews
        $this->actingAs($this->peserta);
        $this->post(route('peserta.kelas.evaluasi.submit', $this->kelas))->assertRedirect();

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Isi instruksi berkas latihan tahap 1')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('https://www.youtube.com/embed/abcdefghijk', false)
            ->assertSee('https://drive.google.com/file/d/1AbCDefGhIjK/preview', false)
            ->assertSee('Paragraf Pertama Soal DOCX')
            ->assertDontSee("<script>alert('xss')</script>", false);

        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $mentorTugas]))
            ->assertOk()
            ->assertSee('Isi instruksi berkas latihan tahap 1')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('https://example.com/panduan', false);

        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $adminTugas]))
            ->assertOk()
            ->assertSee(basename((string) $adminTugas->file_soal))
            ->assertSee('https://www.youtube.com/embed/abcdefghijk', false);

        // 5. Mentor and Admin see previews on class management & submission grading views
        $this->actingAs($this->mentor);
        $this->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Isi instruksi berkas latihan tahap 1')
            ->assertSee('https://www.youtube.com/embed/abcdefghijk', false);

        $this->get(route('mentor.kelas.tugas.show', [$this->kelas, $docxTugas]))
            ->assertOk()
            ->assertSee('Paragraf Pertama Soal DOCX')
            ->assertSee('https://drive.google.com/file/d/1AbCDefGhIjK/preview', false);

        $this->actingAs($this->admin);
        $this->get(route('admin.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Isi instruksi berkas latihan tahap 1')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false);

        $this->get(route('admin.kelas.tugas.show', [$this->kelas, $mentorTugas]))
            ->assertOk()
            ->assertSee('Isi instruksi berkas latihan tahap 1')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertDontSee('Isi Lampiran &amp; Tautan', false);
    }

    public function test_material_files_and_links_preview_inline_for_peserta_mentor_and_admin(): void
    {
        $this->kelas->update([
            'skip_attendance' => true,
            'skip_pretest' => true,
        ]);

        // 1. Mentor uploads a PPTX presentation with slide XML + external URL in isi
        $this->actingAs($this->mentor);
        $pptxRelative = 'materi-files/modul_bisnis.pptx';
        $pptxFullPath = Storage::disk('public')->path($pptxRelative);
        @mkdir(dirname($pptxFullPath), 0777, true);
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($pptxFullPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);
        $zip->addFromString('ppt/slides/slide1.xml', '<p:sld><p:cSld><p:spTree><p:sp><p:txBody><a:p><a:r><a:t>Ringkasan Materi Slide Satu</a:t></a:r></a:p></p:txBody></p:sp></p:spTree></p:cSld></p:sld>');
        $zip->close();

        $pptxMateri = Materi::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->mentor->id,
            'judul' => 'Materi Slide PPTX',
            'isi' => "Pelajari slide dan baca https://example.com/materi <script>alert('xss')</script>",
            'pertemuan' => 1,
            'tipe' => 'ppt',
            'file' => $pptxRelative,
            'url' => 'https://youtu.be/dQw4w9WgXcQ',
            'urutan' => 1,
        ]);

        // 2. Admin uploads a PDF + Google Drive link via admin.materi.store
        $this->actingAs($this->admin);
        $pdfFile = UploadedFile::fake()->create('panduan_usaha.pdf', 120, 'application/pdf');
        $this->post(route('admin.materi.store'), [
            'kelas_id' => $this->kelas->id,
            'judul' => 'Materi PDF & Drive',
            'isi' => 'Lampiran PDF dan https://drive.google.com/file/d/1XyZ987AbC/view?usp=sharing',
            'pertemuan' => 2,
            'tipe' => 'pdf',
            'file' => $pdfFile,
        ])->assertRedirect(route('admin.materi.index'));

        $pdfMateri = Materi::where('judul', 'Materi PDF & Drive')->firstOrFail();

        // 3. Peserta sees inline PPTX text, PDF iframe, YouTube & Google Drive embeds, tracked download route, and no nested wrapper box
        $this->actingAs($this->peserta);
        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Ringkasan Materi Slide Satu')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('https://drive.google.com/file/d/1XyZ987AbC/preview', false)
            ->assertSee('https://example.com/materi', false)
            ->assertSee(route('peserta.kelas.materi.download', [$this->kelas, $pptxMateri]), false)
            ->assertSee(basename((string) $pdfMateri->file))
            ->assertDontSee("<script>alert('xss')</script>", false)
            ->assertDontSee('Isi Lampiran &amp; Tautan', false);

        // 4. Mentor sees inline previews on mentor.kelas.show
        $this->actingAs($this->mentor);
        $this->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Ringkasan Materi Slide Satu')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('https://drive.google.com/file/d/1XyZ987AbC/preview', false)
            ->assertDontSee('Isi Lampiran &amp; Tautan', false);

        // 5. Admin sees inline previews on admin.kelas.show and admin.materi.edit
        $this->actingAs($this->admin);
        $this->get(route('admin.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Ringkasan Materi Slide Satu')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertDontSee('Isi Lampiran &amp; Tautan', false);

        $this->get(route('admin.materi.edit', $pptxMateri))
            ->assertOk()
            ->assertSee('Ringkasan Materi Slide Satu')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false);

        // 6. Peserta marks material as viewed and sees completion indicator
        $this->actingAs($this->peserta);
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $pdfMateri]))
            ->assertRedirect();
        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Sudah dipelajari');
    }

    public function test_material_edge_cases_special_filenames_missing_files_json_and_diskusi_preview(): void
    {
        $this->kelas->update([
            'learning_flow' => [
                'attendance' => false,
                'pretest' => false,
                'materials' => true,
                'discussion' => true,
                'posttest' => true,
                'evaluation' => true,
            ],
        ]);

        // 1. Mentor uploads JSON material and video URL-only material
        $this->actingAs($this->mentor);
        $jsonFile = UploadedFile::fake()->createWithContent('konfigurasi_contoh.json', '{"nama":"UKM Maju"}');

        $this->post(route('mentor.kelas.materi.store', $this->kelas), [
            'judul' => 'Materi JSON & URL',
            'isi' => 'Contoh struktur data JSON.',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'file' => $jsonFile,
        ])->assertRedirect();

        $this->post(route('mentor.kelas.materi.store', $this->kelas), [
            'judul' => 'Materi Video YouTube Saja',
            'isi' => 'Tonton video pembelajaran.',
            'pertemuan' => 2,
            'tipe' => 'video',
            'url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])->assertRedirect();

        $this->assertDatabaseHas('materis', [
            'kelas_id' => $this->kelas->id,
            'judul' => 'Materi Video YouTube Saja',
            'tipe' => 'video',
        ]);

        // 2. Special filename with spaces and '#' encodes safely in preview URL
        Storage::disk('public')->put('materi-files/Modul #1 Utama.pdf', '%PDF-1.4 dummy');
        $specialMateri = Materi::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->mentor->id,
            'judul' => 'Materi Karakter Khusus',
            'isi' => 'File dengan spasi dan tanda pagar.',
            'pertemuan' => 3,
            'tipe' => 'pdf',
            'file' => 'materi-files/Modul #1 Utama.pdf',
            'urutan' => 3,
        ]);

        $preview = $specialMateri->mediaFilePreview();
        $this->assertNotNull($preview);
        $this->assertTrue($preview['exists']);
        $this->assertStringContainsString('Modul%20%231%20Utama.pdf', $preview['url']);

        // 3. Missing file on disk reports missing state cleanly
        $missingMateri = Materi::create([
            'kelas_id' => $this->kelas->id,
            'created_by' => $this->mentor->id,
            'judul' => 'Materi File Hilang',
            'isi' => 'Berkas tidak ada.',
            'pertemuan' => 4,
            'tipe' => 'pdf',
            'file' => 'materi-files/tidak_ada.pdf',
            'urutan' => 4,
        ]);

        // 4. Discussion (Materi) attachment previews inline
        $diskusiTxt = UploadedFile::fake()->createWithContent('studi_kasus.txt', 'Konten lampiran diskusi');
        $this->post(route('mentor.kelas.diskusi.store', $this->kelas), [
            'topik' => 'Studi Kasus Harga',
            'isi' => 'Bahas lampiran studi kasus.',
            'pertemuan' => 1,
            'file' => $diskusiTxt,
        ])->assertRedirect();

        $diskusi = Materi::where('judul', 'like', 'Diskusi:%')->firstOrFail();

        $this->actingAs($this->peserta);
        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('UKM Maju')
            ->assertSee('Modul%20%231%20Utama.pdf', false)
            ->assertSee('Berkas lampiran tidak ditemukan di penyimpanan server.')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false);

        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Konten lampiran diskusi');

        // Unlock discussion for peserta by skipping materials stage, then verify inline peserta discussion preview
        $this->kelas->update([
            'learning_flow' => [
                'attendance' => false,
                'pretest' => false,
                'materials' => false,
                'discussion' => true,
                'posttest' => true,
                'evaluation' => true,
            ],
        ]);

        $this->actingAs($this->peserta);
        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Konten lampiran diskusi');
    }
}
