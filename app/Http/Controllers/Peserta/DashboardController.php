<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StoreQuizSubmissionRequest;
use App\Http\Requests\Peserta\StoreTugasSubmissionRequest;
use App\Models\Absensi;
use App\Models\Announcement;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Materi;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Services\MaterialAccessService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $pesertaId = Auth::id();

        $enrolledClasses = KelasEnrollment::where('peserta_id', $pesertaId)
            ->with('kelas.mentor', 'kelas.program')
            ->get();

        $recentAnnouncements = Announcement::with('creator')
            ->visibleTo(Auth::user())
            ->latest()
            ->limit(4)
            ->get();

        $calendarDate = now();

        return view('peserta.dashboard', [
            'enrolledClasses' => $enrolledClasses,
            'totalClasses' => $enrolledClasses->count(),
            'activeClasses' => $enrolledClasses->where('status', 'aktif')->count(),
            'completedClasses' => $enrolledClasses->where('status', 'selesai')->count(),
            'recentAnnouncements' => $recentAnnouncements,
            'timelineItems' => $this->buildTimelineItems($recentAnnouncements, $enrolledClasses),
            'calendarMonthLabel' => $calendarDate->translatedFormat('F Y'),
            'calendarWeeks' => $this->buildCalendarWeeks($calendarDate, $enrolledClasses),
            'calendarPreviousMonthLabel' => $calendarDate->copy()->subMonth()->translatedFormat('F'),
            'calendarNextMonthLabel' => $calendarDate->copy()->addMonth()->translatedFormat('F'),
        ]);
    }

    private function buildTimelineItems(Collection $recentAnnouncements, Collection $enrolledClasses): Collection
    {
        $items = $recentAnnouncements->map(function (Announcement $announcement): array {
            return [
                'type' => 'Pengumuman',
                'title' => $announcement->judul,
                'description' => Str::limit(strip_tags((string) $announcement->isi), 95),
                'date' => $announcement->created_at?->format('d M Y H:i') ?? '-',
                'sort_date' => $announcement->created_at,
                'target' => ucfirst($announcement->target),
                'color' => 'blue',
            ];
        });

        $enrolledClassIds = $enrolledClasses->pluck('kelas_id');

        $openAbsensis = Absensi::with('kelas')
            ->whereIn('kelas_id', $enrolledClassIds)
            ->where(function ($query) {
                $now = now();
                $query->where('mulai', '<=', $now)
                    ->where(function ($q) use ($now) {
                        $q->where('selesai', '>=', $now)
                            ->orWhere('deadline', '>=', $now->format('H:i:s'));
                    });
            })
            ->get()
            ->filter(fn ($absensi) => $absensi->isOpen());

        $absensiItems = $openAbsensis->map(function ($absensi): array {
            return [
                'type' => 'Presensi Terbuka',
                'title' => 'Presensi Pertemuan '.$absensi->pertemuan.' - '.$absensi->kelas->nama,
                'description' => 'Silakan melakukan presensi sebelum '.($absensi->deadline ?? $absensi->selesai?->format('H:i')),
                'date' => $absensi->mulai?->format('d M Y H:i') ?? '-',
                'sort_date' => $absensi->mulai ?? now(),
                'target' => 'Peserta',
                'color' => 'emerald',
            ];
        });

        return collect($items)->merge($absensiItems)->sortByDesc('sort_date')->values();
    }

    private function buildCalendarWeeks(Carbon $month, Collection $enrolledClasses): array
    {
        $startOfMonth = $month->copy()->startOfMonth();
        $firstDayOffset = $startOfMonth->dayOfWeekIso - 1;
        $daysInMonth = $startOfMonth->daysInMonth;

        $scheduleDayMap = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];

        $scheduledDayNumbers = $enrolledClasses
            ->where('status', 'aktif')
            ->pluck('kelas.jadwal_hari')
            ->filter()
            ->map(fn (?string $day): ?int => $day ? ($scheduleDayMap[strtolower($day)] ?? null) : null)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $enrolledClassIds = $enrolledClasses->pluck('kelas_id');

        $tugasDeadlines = Tugas::whereIn('kelas_id', $enrolledClassIds)
            ->whereNotNull('deadline')
            ->pluck('deadline')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->unique()
            ->toArray();

        $presensiDates = Absensi::whereIn('kelas_id', $enrolledClassIds)
            ->whereNotNull('mulai')
            ->pluck('mulai')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->unique()
            ->toArray();

        $totalSlots = (int) ceil(($firstDayOffset + $daysInMonth) / 7) * 7;
        $weeks = [];
        $week = [];
        $currentDay = 1;

        for ($slot = 0; $slot < $totalSlots; $slot++) {
            if ($slot < $firstDayOffset || $currentDay > $daysInMonth) {
                $week[] = null;
            } else {
                $date = $startOfMonth->copy()->day($currentDay);

                $week[] = [
                    'day' => $currentDay,
                    'isToday' => $date->isToday(),
                    'hasClass' => in_array($date->dayOfWeekIso, $scheduledDayNumbers, true),
                    'hasPresensi' => in_array($date->format('Y-m-d'), $presensiDates, true),
                    'hasTugas' => in_array($date->format('Y-m-d'), $tugasDeadlines, true),
                ];

                $currentDay++;
            }

            if (count($week) === 7) {
                $weeks[] = $week;
                $week = [];
            }
        }

        return $weeks;
    }

    public function indexKelas(MaterialAccessService $materialAccessService): View
    {
        $user = Auth::user();
        $enrolledClasses = KelasEnrollment::where('peserta_id', $user->id)
            ->with('kelas.mentor', 'kelas.program')
            ->get();

        $progressByKelasId = $enrolledClasses
            ->filter(fn (KelasEnrollment $enrollment): bool => $enrollment->kelas !== null)
            ->mapWithKeys(fn (KelasEnrollment $enrollment): array => [
                (int) $enrollment->kelas_id => $materialAccessService->getStudentProgressSummary($user, $enrollment->kelas, $enrollment),
            ]);

        return view('peserta.kelas.index', compact('enrolledClasses', 'progressByKelasId'));
    }

    public function showKelas(Kelas $kelas, MaterialAccessService $materialAccessService): View
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        $kelas->load([
            'mentor',
            'program',
            'materis' => fn ($query) => $query->latest()->with([
                'creator',
                'diskusiKomentars.user',
                'accessLogs' => fn ($accessLogQuery) => $accessLogQuery->where('peserta_id', Auth::id()),
            ]),
            'tugas' => fn ($query) => $query->latest()->with(['submissions' => fn ($submissionQuery) => $submissionQuery->where('peserta_id', Auth::id())->latest()]),
            'quizzes' => fn ($query) => $query->latest()->with(['submissions' => fn ($submissionQuery) => $submissionQuery->where('peserta_id', Auth::id())->latest()]),
            'absensis' => fn ($query) => $query->latest('mulai')->with(['details' => fn ($detailQuery) => $detailQuery->where('peserta_id', Auth::id())]),
        ]);

        $materiPembelajaran = $kelas->materis->reject(function ($materi): bool {
            return str_starts_with(strtolower($materi->judul), 'diskusi:')
                || str_starts_with(strtolower($materi->judul), 'evaluasi:');
        })->values();

        $diskusiKelas = $kelas->materis->filter(function ($materi): bool {
            return str_starts_with(strtolower($materi->judul), 'diskusi:');
        })->values();

        $evaluasiKelas = $kelas->materis->filter(function ($materi): bool {
            return str_starts_with(strtolower($materi->judul), 'evaluasi:');
        })->values();

        $flowState = $materialAccessService->getFlowState(Auth::user(), $kelas);
        $accessiblePertemuan = $materialAccessService->getAccessiblePertemuan(Auth::user(), $kelas);
        $progressSummary = $materialAccessService->getStudentProgressSummary(Auth::user(), $kelas, $enrollment);

        return view('peserta.kelas.show', [
            'kelas' => $kelas,
            'materiPembelajaran' => $materiPembelajaran,
            'diskusiKelas' => $diskusiKelas,
            'evaluasiKelas' => $evaluasiKelas,
            'enrollment' => $enrollment,
            'flowState' => $flowState,
            'progressSummary' => $progressSummary,
            'attendanceSessions' => $kelas->absensis,
            'materialAccessService' => $materialAccessService,
            'accessiblePertemuan' => $accessiblePertemuan,
        ]);
    }

    public function showTugas(Kelas $kelas, Tugas $tugas, MaterialAccessService $materialAccessService): View
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        if ((int) $tugas->kelas_id !== (int) $kelas->id) {
            abort(404);
        }

        abort_unless($materialAccessService->canAccessAssignments(Auth::user(), $kelas), 403, 'Penugasan belum terbuka.');

        $submission = TugasSubmission::where('tugas_id', $tugas->id)
            ->where('peserta_id', Auth::id())
            ->latest('submitted_at')
            ->first();

        return view('peserta.tugas.index', [
            'kelas' => $kelas,
            'tugas' => $tugas,
            'enrollment' => $enrollment,
            'submission' => $submission,
        ]);
    }

    public function submitTugas(StoreTugasSubmissionRequest $request, Kelas $kelas, Tugas $tugas, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        if ((int) $tugas->kelas_id !== (int) $kelas->id) {
            abort(404);
        }

        abort_unless($materialAccessService->canAccessAssignments(Auth::user(), $kelas), 403, 'Penugasan belum terbuka.');

        $existingSubmission = TugasSubmission::where('tugas_id', $tugas->id)
            ->where('peserta_id', Auth::id())
            ->first();

        if ($existingSubmission?->file) {
            Storage::disk('public')->delete($existingSubmission->file);
        }

        $storedFile = null;

        if ($request->hasFile('file')) {
            $storedFile = $request->file('file')->store('tugas-submissions', 'public');
        }

        TugasSubmission::updateOrCreate(
            [
                'tugas_id' => $tugas->id,
                'peserta_id' => Auth::id(),
            ],
            [
                'file' => $storedFile,
                'komentar' => $request->validated('komentar'),
                'nilai_mentor' => null,
                'catatan_mentor' => null,
                'dinilai_oleh' => null,
                'dinilai_pada' => null,
                'submitted_at' => now(),
            ]
        );

        return redirect()
            ->route('peserta.kelas.tugas.show', [$kelas, $tugas])
            ->with('status', 'Tugas berhasil dikumpulkan.');
    }

    public function viewMaterial(Kelas $kelas, Materi $materi, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        abort_unless($materi->kelas_id === $kelas->id, 404);
        $this->authorizeMateriStageAccess($kelas, $materi, $materialAccessService);

        $materialAccessService->recordMaterialViewed(Auth::user(), $kelas, $materi);

        if ($materi->url) {
            abort_unless(preg_match('#^https?://#i', $materi->url) === 1, 400, 'URL materi tidak valid.');

            return redirect()->away($materi->url);
        }

        return back()->with('status', 'Materi ditandai sudah dilihat.');
    }

    public function downloadMaterial(Kelas $kelas, Materi $materi, MaterialAccessService $materialAccessService): RedirectResponse|BinaryFileResponse|StreamedResponse
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        abort_unless($materi->kelas_id === $kelas->id, 404);
        $this->authorizeMateriStageAccess($kelas, $materi, $materialAccessService);

        $materialAccessService->recordMaterialDownloaded(Auth::user(), $kelas, $materi);

        if ($materi->file) {
            if (! Storage::disk('public')->exists($materi->file)) {
                abort(404, 'File lampiran tidak ditemukan.');
            }

            return Storage::disk('public')->download(
                $materi->file,
                basename($materi->file),
            );
        }

        if ($materi->url) {
            abort_unless(preg_match('#^https?://#i', $materi->url) === 1, 400, 'URL materi tidak valid.');

            return redirect()->away($materi->url);
        }

        return back()->with('error', 'Materi ini tidak memiliki file untuk diunduh.');
    }

    public function completeQuiz(StoreQuizSubmissionRequest $request, Kelas $kelas, Quiz $quiz, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        abort_unless((int) $quiz->kelas_id === (int) $kelas->id, 404);

        if ($quiz->tipe === 'pretest') {
            abort_unless($materialAccessService->canAccessPretest(Auth::user(), $kelas), 403, 'Pretest belum terbuka.');
        } elseif ($quiz->tipe === 'posttest') {
            abort_unless($materialAccessService->canAccessPosttest(Auth::user(), $kelas), 403, 'Post Test belum terbuka.');
        } else {
            abort(404);
        }

        $existingSubmission = QuizSubmission::where('quiz_id', $quiz->id)
            ->where('peserta_id', Auth::id())
            ->first();
        $oldFile = $existingSubmission?->file;

        $storedFile = $request->file('file')->store('quiz-submissions', 'public');

        try {
            QuizSubmission::updateOrCreate(
                [
                    'quiz_id' => $quiz->id,
                    'peserta_id' => Auth::id(),
                ],
                [
                    'file' => $storedFile,
                    'submitted_at' => now(),
                ]
            );
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($storedFile);

            throw $e;
        }

        if ($oldFile && $oldFile !== $storedFile) {
            Storage::disk('public')->delete($oldFile);
        }

        $quizzesOfTypeIds = Quiz::where('kelas_id', $kelas->id)
            ->where('tipe', $quiz->tipe)
            ->pluck('id');
        $totalOfType = $quizzesOfTypeIds->count();
        $submittedOfType = QuizSubmission::where('peserta_id', Auth::id())
            ->whereIn('quiz_id', $quizzesOfTypeIds)
            ->count();

        if ($quiz->tipe === 'pretest') {
            if ($submittedOfType >= $totalOfType) {
                $materialAccessService->markPretestCompleted(Auth::user(), $kelas, $quiz);

                return redirect()
                    ->route('peserta.kelas.show', $kelas)
                    ->with('status', 'Bukti pengerjaan Pretest berhasil diunggah. Materi sekarang terbuka.');
            }

            return redirect()
                ->route('peserta.kelas.show', $kelas)
                ->with('status', "Bukti pengerjaan Pretest berhasil diunggah ({$submittedOfType}/{$totalOfType}). Unggah bukti untuk semua pretest guna membuka materi.");
        }

        if ($submittedOfType >= $totalOfType) {
            $materialAccessService->markPosttestCompleted(Auth::user(), $kelas, $quiz);

            return redirect()
                ->route('peserta.kelas.show', $kelas)
                ->with('status', 'Bukti pengerjaan Post Test berhasil diunggah. Evaluasi sekarang terbuka.');
        }

        return redirect()
            ->route('peserta.kelas.show', $kelas)
            ->with('status', "Bukti pengerjaan Post Test berhasil diunggah ({$submittedOfType}/{$totalOfType}). Unggah bukti untuk semua post test guna membuka evaluasi.");
    }

    public function submitEvaluation(Kelas $kelas, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        abort_unless($materialAccessService->canAccessEvaluation(Auth::user(), $kelas), 403, 'Evaluasi belum terbuka.');

        $materialAccessService->markEvaluationSubmitted(Auth::user(), $kelas);

        return back()->with('status', 'Evaluasi berhasil dikirim. Penugasan sekarang terbuka.');
    }

    public function sertifikat(): View
    {
        $completedEnrollments = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('status', 'selesai')
            ->with('kelas')
            ->get();

        return view('peserta.sertifikat', compact('completedEnrollments'));
    }

    public function progress(MaterialAccessService $materialAccessService): View
    {
        $user = Auth::user();
        $enrollments = KelasEnrollment::where('peserta_id', $user->id)
            ->with('kelas.program', 'kelas.mentor')
            ->get();

        $progressByKelasId = $enrollments
            ->filter(fn (KelasEnrollment $enrollment): bool => $enrollment->kelas !== null)
            ->mapWithKeys(fn (KelasEnrollment $enrollment): array => [
                (int) $enrollment->kelas_id => $materialAccessService->getStudentProgressSummary($user, $enrollment->kelas, $enrollment),
            ]);

        return view('peserta.progress', compact('enrollments', 'progressByKelasId'));
    }

    public function jadwal(): View
    {
        $enrolledClasses = KelasEnrollment::where('peserta_id', Auth::id())
            ->with('kelas.mentor', 'kelas.program')
            ->get();

        return view('peserta.jadwal', compact('enrolledClasses'));
    }

    public function joinByCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:20'],
        ]);

        $kodeKelas = Str::upper(trim($validated['kode_kelas']));
        $kelas = Kelas::where('kode_kelas', $kodeKelas)->first();

        if (! $kelas) {
            return back()->withErrors([
                'kode_kelas' => 'Kode kelas tidak ditemukan.',
            ])->withInput();
        }

        if ($kelas->status !== 'aktif') {
            return back()->withErrors([
                'kode_kelas' => 'Kelas belum dibuka untuk pendaftaran.',
            ])->withInput();
        }

        $enrollment = KelasEnrollment::firstOrCreate(
            [
                'peserta_id' => Auth::id(),
                'kelas_id' => $kelas->id,
            ],
            [
                'terdaftar_pada' => now(),
                'status' => 'aktif',
            ],
        );

        if (! $enrollment->wasRecentlyCreated) {
            return back()->with('status', 'Anda sudah terdaftar di kelas ini.');
        }

        return back()->with('status', 'Berhasil bergabung ke kelas '.$kelas->nama.'.');
    }

    public function indexEvaluation(Kelas $kelas, MaterialAccessService $materialAccessService, ?Materi $materi = null): View|RedirectResponse
    {
        $enrollment = KelasEnrollment::where('peserta_id', Auth::id())
            ->where('kelas_id', $kelas->id)
            ->first();

        if (! $enrollment) {
            abort(403, 'Anda tidak terdaftar di kelas ini.');
        }

        $flowState = $materialAccessService->getFlowState(Auth::user(), $kelas);
        if (! ($flowState['evaluation_open'] ?? false)) {
            return redirect()->route('peserta.kelas.show', $kelas)
                ->with('error', 'Akses evaluasi saat ini masih terkunci.');
        }

        if ($materi !== null) {
            if ((int) $materi->kelas_id !== (int) $kelas->id) {
                abort(404);
            }

            $materi->load(['accessLogs' => fn ($query) => $query->where('peserta_id', Auth::id())]);
            $evaluations = collect([$materi]);
            $isSingleView = true;
        } else {
            $evaluations = Materi::where('kelas_id', $kelas->id)
                ->where('judul', 'like', 'Evaluasi:%')
                ->with(['accessLogs' => fn ($query) => $query->where('peserta_id', Auth::id())])
                ->latest()
                ->get();
            $isSingleView = false;
        }

        return view('peserta.evaluasi.index', [
            'kelas' => $kelas,
            'evaluations' => $evaluations,
            'flowState' => $flowState,
            'isSingleView' => $isSingleView,
        ]);
    }

    private function authorizeMateriStageAccess(Kelas $kelas, Materi $materi, MaterialAccessService $materialAccessService): void
    {
        $judulLower = strtolower((string) $materi->judul);

        if (str_starts_with($judulLower, 'diskusi:')) {
            abort_unless($materialAccessService->canAccessDiscussion(Auth::user(), $kelas), 403, 'Forum diskusi belum terbuka.');
            return;
        }

        if (str_starts_with($judulLower, 'evaluasi:')) {
            abort_unless($materialAccessService->canAccessEvaluation(Auth::user(), $kelas), 403, 'Evaluasi belum terbuka.');
            return;
        }

        abort_unless($materialAccessService->canAccessMaterials(Auth::user(), $kelas), 403, 'Materi belum terbuka.');
    }
}
