<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKelasRequest;
use App\Http\Requests\Admin\UpdateKelasRequest;
use App\Http\Requests\Mentor\StoreDiskusiRequest;
use App\Http\Requests\Mentor\StoreMateriRequest;
use App\Http\Requests\Mentor\StoreQuizRequest;
use App\Http\Requests\Mentor\StoreTugasRequest;
use App\Http\Requests\Mentor\UpdateMateriRequest;
use App\Http\Requests\Mentor\UpdateTugasSubmissionGradeRequest;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Program;
use App\Models\Quiz;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use App\Services\MaterialAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $editingKelas = $request->integer('edit') ? Kelas::with('enrollments')->findOrFail($request->integer('edit')) : null;

        if ($editingKelas) {
            return view('admin.kelas.create-kelas', [
                'programs' => Program::orderBy('nama')->get(),
                'mentors' => User::where('role', 'mentor')->orderBy('name')->get(),
                'pesertas' => User::where('role', 'peserta')->orderBy('name')->get(),
                'editingKelas' => $editingKelas,
            ]);
        }

        return view('admin.kelas.index', [
            'kelasList' => Kelas::with(['program', 'mentor', 'enrollments.peserta'])->latest()->get(),
            'programs' => Program::orderBy('nama')->get(),
            'mentors' => User::where('role', 'mentor')->orderBy('name')->get(),
            'pesertas' => User::where('role', 'peserta')->orderBy('name')->get(),
            'editingKelas' => null,
        ]);
    }

    public function create(): View
    {
        return view('admin.kelas.create-kelas', [
            'programs' => Program::orderBy('nama')->get(),
            'mentors' => User::where('role', 'mentor')->orderBy('name')->get(),
            'pesertas' => User::where('role', 'peserta')->orderBy('name')->get(),
            'editingKelas' => null,
        ]);
    }

    public function store(StoreKelasRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $kelas = Kelas::create(collect($data)->except(['peserta_ids', 'peserta_terdaftar'])->all());

        $this->syncPeserta($kelas, $data['peserta_ids'] ?? []);

        return back()->with('status', 'Kelas berhasil dibuat.');
    }

    public function update(UpdateKelasRequest $request, Kelas $kelas): RedirectResponse
    {
        $data = $request->validated();
        $kelas->update(collect($data)->except(['peserta_ids', 'peserta_terdaftar'])->all());

        $this->syncPeserta($kelas, $data['peserta_ids'] ?? []);

        return back()->with('status', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        $nama = $kelas->nama;

        $kelas->quizzes()->with('submissions')->get()->each(function (Quiz $quiz): void {
            foreach ($quiz->submissions as $submission) {
                if ($submission->file) {
                    Storage::disk('public')->delete($submission->file);
                }
            }
        });

        $kelas->delete();

        return redirect()->route('admin.kelas.index')->with('status', 'Kelas ' . $nama . ' berhasil dihapus.');
    }

    public function show(Kelas $kelas): View
    {
        return view('admin.kelas.show', [
            'kelas' => $kelas->load([
                'program',
                'enrollments.peserta',
                'materis' => fn ($query) => $query->latest()->with(['creator', 'diskusiKomentars.user'])->withCount('diskusiKomentars'),
                'tugas' => fn ($query) => $query->latest()->with(['creator', 'submissions']),
                'quizzes' => fn ($query) => $query->latest()->with(['creator', 'submissions.peserta']),
                'absensis' => fn ($query) => $query->latest()->with('creator'),
            ]),
        ]);
    }

    public function showTugas(Kelas $kelas, Tugas $tugas): View
    {
        abort_unless($tugas->kelas_id === $kelas->id, 403);

        $tugas->load([
            'kelas.program',
            'submissions' => fn ($query) => $query->latest('submitted_at')->with(['peserta', 'penilai']),
        ]);

        return view('admin.kelas.tugas-show', [
            'kelas' => $kelas,
            'tugas' => $tugas,
        ]);
    }

    public function gradeTugasSubmission(UpdateTugasSubmissionGradeRequest $request, Kelas $kelas, Tugas $tugas, TugasSubmission $submission): RedirectResponse
    {
        abort_unless($tugas->kelas_id === $kelas->id, 403);
        abort_unless($submission->tugas_id === $tugas->id, 403);

        $submission->update([
            'nilai_mentor' => $request->validated('nilai_mentor'),
            'catatan_mentor' => $request->validated('catatan_mentor'),
            'dinilai_oleh' => Auth::id(),
            'dinilai_pada' => now(),
        ]);

        return back()->with('status', 'Nilai tugas peserta berhasil disimpan.');
    }

    public function storeMateri(StoreMateriRequest $request, Kelas $kelas, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $filePath = $request->file('file')?->store('materi-files', 'public');

        $materi = Materi::create([
            'kelas_id' => $kelas->id,
            'created_by' => Auth::id(),
            'judul' => $request->validated('judul'),
            'isi' => $request->validated('isi'),
            'pertemuan' => $request->validated('pertemuan'),
            'tipe' => $request->validated('tipe'),
            'file' => $filePath,
            'url' => $request->validated('url'),
            'urutan' => (int) Materi::where('kelas_id', $kelas->id)->max('urutan') + 1,
        ]);

        $judulLower = strtolower((string) $materi->judul);
        if (! str_starts_with($judulLower, 'diskusi:') && ! str_starts_with($judulLower, 'evaluasi:')) {
            $materialAccessService->resetStageCompletionForClass($kelas, 'material_completed_at');
        }

        return back()->with('status', 'Materi baru berhasil ditambahkan.');
    }

    public function storeTugas(StoreTugasRequest $request, Kelas $kelas): RedirectResponse
    {
        $filePath = Tugas::storeQuestionFile($request->file('file_soal') ?? $request->file('file'));

        Tugas::create([
            'kelas_id' => $kelas->id,
            'created_by' => Auth::id(),
            'judul' => $request->validated('judul'),
            'deskripsi' => $request->validated('deskripsi'),
            'file_soal' => $filePath,
            'url' => $request->validated('url'),
            'deadline' => $request->validated('deadline'),
            'nilai_maksimal' => $request->validated('nilai_maksimal'),
            'status' => $request->validated('status'),
        ]);

        return back()->with('status', 'Tugas baru berhasil ditambahkan.');
    }

    public function storeQuiz(StoreQuizRequest $request, Kelas $kelas, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $quiz = Quiz::create([
            'kelas_id' => $kelas->id,
            'created_by' => Auth::id(),
            'judul' => $request->validated('judul'),
            'deskripsi' => $request->validated('deskripsi'),
            'tipe' => $request->validated('tipe'),
            'url' => $request->validated('url'),
            'waktu_pengerjaan' => $request->validated('waktu_pengerjaan'),
            'nilai_maksimal' => $request->validated('nilai_maksimal'),
            'mulai' => $request->validated('mulai'),
            'selesai' => $request->validated('selesai'),
            'status' => $request->validated('status'),
            'random_soal' => false,
            'auto_grade' => true,
        ]);

        if (in_array($quiz->tipe, ['pretest', 'posttest'], true)) {
            $materialAccessService->resetStageCompletionForClass(
                $kelas,
                $quiz->tipe === 'pretest' ? 'pretest_completed_at' : 'posttest_completed_at'
            );
        }

        return back()->with('status', 'Quiz baru berhasil ditambahkan.');
    }

    public function updateQuiz(StoreQuizRequest $request, Kelas $kelas, Quiz $quiz, MaterialAccessService $materialAccessService): RedirectResponse
    {
        abort_unless($quiz->kelas_id === $kelas->id, 403);

        $oldTipe = $quiz->tipe;
        $quiz->update($request->validated());

        if ($oldTipe !== $quiz->tipe) {
            foreach ([$oldTipe, $quiz->tipe] as $affectedTipe) {
                if (in_array($affectedTipe, ['pretest', 'posttest'], true)) {
                    $materialAccessService->resetStageCompletionForClass(
                        $kelas,
                        $affectedTipe === 'pretest' ? 'pretest_completed_at' : 'posttest_completed_at'
                    );
                }
            }
        }

        return back()->with('status', 'Quiz berhasil diperbarui.');
    }

    public function destroyQuiz(Kelas $kelas, Quiz $quiz, MaterialAccessService $materialAccessService): RedirectResponse
    {
        abort_unless($quiz->kelas_id === $kelas->id, 403);

        foreach ($quiz->submissions as $submission) {
            if ($submission->file) {
                Storage::disk('public')->delete($submission->file);
            }
        }

        $deletedTipe = $quiz->tipe;
        $quiz->delete();

        if (in_array($deletedTipe, ['pretest', 'posttest'], true)) {
            $materialAccessService->resetStageCompletionForClass(
                $kelas,
                $deletedTipe === 'pretest' ? 'pretest_completed_at' : 'posttest_completed_at'
            );
        }

        return back()->with('status', 'Quiz berhasil dihapus.');
    }

    public function storeDiskusi(StoreDiskusiRequest $request, Kelas $kelas): RedirectResponse
    {
        $filePath = $request->file('file')?->store('materi-files', 'public');

        Materi::create([
            'kelas_id' => $kelas->id,
            'created_by' => Auth::id(),
            'judul' => 'Diskusi: '.Str::title($request->validated('topik')),
            'isi' => $request->validated('isi'),
            'pertemuan' => $request->validated('pertemuan'),
            'tipe' => 'artikel',
            'file' => $filePath,
            'url' => null,
            'urutan' => (int) Materi::where('kelas_id', $kelas->id)->max('urutan') + 1,
        ]);

        return back()->with('status', 'Topik diskusi berhasil dipublikasikan.');
    }

    public function storeEvaluation(Request $request, Kelas $kelas): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string', 'required_without:url'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'url' => ['nullable', 'url', 'max:255', 'required_without:isi'],
            'url' => ['nullable', 'url:http,https', 'max:255', 'required_without:isi'],
        ]);

        Materi::create([
            'kelas_id' => $kelas->id,
            'created_by' => Auth::id(),
            'judul' => 'Evaluasi: '.trim($validated['judul']),
            'isi' => $validated['isi'] ?? null,
            'pertemuan' => $validated['pertemuan'],
            'tipe' => ! empty($validated['url']) ? 'link' : 'artikel',
            'url' => $validated['url'] ?? null,
            'urutan' => (int) Materi::where('kelas_id', $kelas->id)->max('urutan') + 1,
        ]);

        return back()->with('status', 'Evaluasi baru berhasil ditambahkan.');
    }

    public function updateMateri(UpdateMateriRequest $request, Kelas $kelas, Materi $materi, MaterialAccessService $materialAccessService): RedirectResponse
    {
        abort_unless($materi->kelas_id === $kelas->id, 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'tipe' => ['required', 'in:pdf,ppt,video,link,artikel'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,png,jpg,jpeg,gif,webp,txt,csv,md,json,mp4,webm,ogg,mov,avi,wmv,mkv', 'max:51200'],
            'url' => ['nullable', 'url', 'max:500'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
        ]);

        if ($request->hasFile('file')) {
            if ($materi->file) {
                Storage::disk('public')->delete($materi->file);
            }
            $validated['file'] = $request->file('file')->store('materi-files', 'public');
        }

        $wasRegular = $this->isRegularLearningMaterial($materi->judul);
        $materi->update($validated);
        $isRegular = $this->isRegularLearningMaterial($materi->judul);

        if ($wasRegular !== $isRegular) {
            $materialAccessService->resetStageCompletionForClass($kelas, 'material_completed_at');
        }

        return back()->with('status', 'Materi/Topik diskusi berhasil diperbarui.');
    }

    public function destroyMateri(Kelas $kelas, Materi $materi, MaterialAccessService $materialAccessService): RedirectResponse
    {
        abort_unless($materi->kelas_id === $kelas->id, 403);

        if ($materi->file) {
            Storage::disk('public')->delete($materi->file);
        }
        $wasRegular = $this->isRegularLearningMaterial($materi->judul);
        $materi->delete();

        if ($wasRegular) {
            $materialAccessService->resetStageCompletionForClass($kelas, 'material_completed_at');
        }

        return back()->with('status', 'Materi/Topik diskusi berhasil dihapus.');
    }

    private function isRegularLearningMaterial(?string $judul): bool
    {
        $judulLower = strtolower((string) $judul);

        return ! str_starts_with($judulLower, 'diskusi:') && ! str_starts_with($judulLower, 'evaluasi:');
    }

    public function updateTugas(StoreTugasRequest $request, Kelas $kelas, Tugas $tugas): RedirectResponse
    {
        abort_unless($tugas->kelas_id === $kelas->id, 403);

        $filePath = Tugas::storeQuestionFile(
            $request->file('file_soal') ?? $request->file('file'),
            $tugas->file_soal,
        );

        $tugas->update([
            'judul' => $request->validated('judul'),
            'deskripsi' => $request->validated('deskripsi'),
            'file_soal' => $filePath,
            'url' => $request->validated('url'),
            'deadline' => $request->validated('deadline'),
            'nilai_maksimal' => $request->validated('nilai_maksimal'),
            'status' => $request->validated('status'),
        ]);

        return back()->with('status', 'Tugas berhasil diperbarui.');
    }

    public function destroyTugas(Kelas $kelas, Tugas $tugas): RedirectResponse
    {
        abort_unless($tugas->kelas_id === $kelas->id, 403);

        Tugas::deleteQuestionFile($tugas->file_soal);
        $tugas->delete();

        return back()->with('status', 'Tugas berhasil dihapus.');
    }

    protected function syncPeserta(Kelas $kelas, array $pesertaIds): void
    {
        $pesertaIds = collect($pesertaIds)
            ->map(fn (mixed $pesertaId): int => (int) $pesertaId)
            ->unique()
            ->values()
            ->all();

        $kelas->enrollments()->delete();

        foreach ($pesertaIds as $pesertaId) {
            $kelas->enrollments()->create([
                'peserta_id' => $pesertaId,
                'terdaftar_pada' => now(),
                'status' => 'aktif',
            ]);
        }

        $kelas->update([
            'peserta_terdaftar' => count($pesertaIds),
        ]);
    }
}
