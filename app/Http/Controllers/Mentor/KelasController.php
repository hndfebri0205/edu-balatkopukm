<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\StoreDiskusiRequest;
use App\Http\Requests\Mentor\StoreEvaluationRequest;
use App\Http\Requests\Mentor\StoreKelasRequest;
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
use App\Services\MaterialAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(): View
    {
        return view('mentor.kelas.index', [
            'myClasses' => Kelas::where('mentor_id', Auth::id())
                ->with(['program', 'enrollments'])
                ->latest()
                ->get(),
        ]);
    }

    public function show(Kelas $kelas): View
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);

        return view('mentor.kelas.show', [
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

    public function create(): View
    {
        return view('mentor.kelas.create', [
            'programs' => Program::orderBy('nama')->get(),
        ]);
    }

    public function store(StoreKelasRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $kelas = Kelas::create([
            'program_id' => $data['program_id'],
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'mulai' => $data['mulai'] ?? null,
            'selesai' => $data['selesai'] ?? null,
            'kapasitas' => $data['kapasitas'],
            'mentor_id' => Auth::id(),
            'status' => $data['status'],
        ]);

        return redirect()->route('mentor.kelas.show', $kelas)->with('status', 'Kelas berhasil dibuat.');
    }

    public function showTugas(Kelas $kelas, Tugas $tugas): View
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
        abort_unless($tugas->kelas_id === $kelas->id, 403);

        $tugas->load([
            'kelas.program',
            'submissions' => fn ($query) => $query->latest('submitted_at')->with(['peserta', 'penilai']),
        ]);

        return view('mentor.tugas.index', [
            'kelas' => $kelas,
            'tugas' => $tugas,
        ]);
    }

    public function gradeTugasSubmission(UpdateTugasSubmissionGradeRequest $request, Kelas $kelas, Tugas $tugas, TugasSubmission $submission): RedirectResponse
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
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
        abort_unless(Auth::id() === $kelas->mentor_id, 403);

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

        return back()->with('status', 'Materi baru berhasil ditambahkan. Peserta dapat melihatnya secara langsung.');
    }

    public function storeTugas(StoreTugasRequest $request, Kelas $kelas): RedirectResponse
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);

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

        return back()->with('status', 'Tugas baru berhasil ditambahkan. Peserta dapat mengaksesnya sekarang.');
    }

    public function storeQuiz(StoreQuizRequest $request, Kelas $kelas, MaterialAccessService $materialAccessService): RedirectResponse
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);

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

        return back()->with('status', 'Quiz baru berhasil ditambahkan. Peserta dapat melihat jadwal quiz secara real-time.');
    }

    public function updateQuiz(StoreQuizRequest $request, Kelas $kelas, Quiz $quiz, MaterialAccessService $materialAccessService): RedirectResponse
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
        abort_unless($quiz->kelas_id === $kelas->id, 403);

        $oldTipe = $quiz->tipe;
        $quiz->update([
            'judul' => $request->validated('judul'),
            'deskripsi' => $request->validated('deskripsi'),
            'tipe' => $request->validated('tipe'),
            'url' => $request->validated('url'),
            'waktu_pengerjaan' => $request->validated('waktu_pengerjaan'),
            'nilai_maksimal' => $request->validated('nilai_maksimal'),
            'mulai' => $request->validated('mulai'),
            'selesai' => $request->validated('selesai'),
            'status' => $request->validated('status'),
        ]);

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
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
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
        abort_unless(Auth::id() === $kelas->mentor_id, 403);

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

        return back()->with('status', 'Topik diskusi berhasil dipublikasikan dan langsung terlihat oleh peserta kelas.');
    }

    public function storeEvaluation(StoreEvaluationRequest $request, Kelas $kelas): RedirectResponse
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);

        Materi::create([
            'kelas_id' => $kelas->id,
            'created_by' => Auth::id(),
            'judul' => 'Evaluasi: '.trim($request->validated('judul')),
            'isi' => $request->validated('isi'),
            'pertemuan' => $request->validated('pertemuan'),
            'tipe' => $request->validated('url') ? 'link' : 'artikel',
            'url' => $request->validated('url'),
            'urutan' => (int) Materi::where('kelas_id', $kelas->id)->max('urutan') + 1,
        ]);

        return back()->with('status', 'Evaluasi baru berhasil ditambahkan. Peserta dapat melihatnya secara langsung.');
    }

    public function updateMateri(UpdateMateriRequest $request, Kelas $kelas, Materi $materi, MaterialAccessService $materialAccessService): RedirectResponse
    {
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
        abort_unless($materi->kelas_id === $kelas->id, 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'tipe' => ['required', 'in:pdf,ppt,video,link,artikel'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,png,jpg,jpeg,gif,webp,txt,csv,md,json,mp4,webm,ogg,mov,avi,wmv,mkv', 'max:51200'],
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
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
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
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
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
        abort_unless(Auth::id() === $kelas->mentor_id, 403);
        abort_unless($tugas->kelas_id === $kelas->id, 403);

        Tugas::deleteQuestionFile($tugas->file_soal);
        $tugas->delete();

        return back()->with('status', 'Tugas berhasil dihapus.');
    }
}
