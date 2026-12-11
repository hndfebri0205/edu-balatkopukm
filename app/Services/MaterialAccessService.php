<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\LearningProgress;
use App\Models\Materi;
use App\Models\MaterialAccessLog;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\TugasSubmission;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class MaterialAccessService
{
    public function canAccessMaterial(User $peserta, Kelas $kelas): bool
    {
        $enrollment = $peserta->enrollments()
            ->where('kelas_id', $kelas->id)
            ->exists();

        if (! $enrollment) {
            return false;
        }

        $todayAttendance = Absensi::where('kelas_id', $kelas->id)
            ->whereDate('mulai', today())
            ->first();

        if (! $todayAttendance) {
            return true;
        }

        $submitted = AbsensiDetail::where('absensi_id', $todayAttendance->id)
            ->where('peserta_id', $peserta->id)
            ->whereNotNull('submitted_at')
            ->exists();

        return $submitted;
    }

    /**
     * Get material access status with details
     */
    public function getMaterialAccessStatus(User $peserta, Kelas $kelas): array
    {
        $flowState = $this->getFlowState($peserta, $kelas);

        if ($flowState['material_open']) {
            return [
                'can_access' => true,
                'reason' => 'Materi sudah terbuka',
                'status' => 'open',
            ];
        }

        if (($flowState['requirements']['attendance'] ?? true) && ! $flowState['attendance_completed']) {
            return [
                'can_access' => false,
                'reason' => 'Presensi belum selesai. Lakukan presensi untuk membuka pretest dan materi.',
                'status' => 'pending',
            ];
        }

        if (($flowState['requirements']['pretest'] ?? true) && ! $flowState['pretest_completed']) {
            return [
                'can_access' => false,
                'reason' => 'Pretest belum selesai. Selesaikan pretest untuk membuka materi.',
                'status' => 'pending',
            ];
        }

        return [
            'can_access' => false,
            'reason' => 'Materi belum terbuka.',
            'status' => 'pending',
        ];
    }

    public function getProgress(User $peserta, Kelas $kelas): LearningProgress
    {
        return LearningProgress::firstOrCreate([
            'peserta_id' => $peserta->id,
            'kelas_id' => $kelas->id,
        ]);
    }

    public function refreshProgress(User $peserta, Kelas $kelas): LearningProgress
    {
        $progress = $this->getProgress($peserta, $kelas);

        if (! $progress->attendance_completed_at) {
            $progress->attendance_completed_at = $this->getAttendanceCompletedAt($peserta, $kelas);
        }

        if (! $progress->pretest_completed_at && $this->hasCompletedAllQuizzesOfType($peserta, $kelas, 'pretest')) {
            $progress->pretest_completed_at = now();
        }

        if (! $progress->material_completed_at) {
            $progress->material_completed_at = $this->getMaterialCompletedAt($peserta, $kelas);
        }

        if (! $progress->posttest_completed_at && $this->hasCompletedAllQuizzesOfType($peserta, $kelas, 'posttest')) {
            $progress->posttest_completed_at = now();
        }

        $progress->save();

        return $progress;
    }

    public function syncAttendanceProgress(User $peserta, Kelas $kelas): LearningProgress
    {
        $progress = $this->getProgress($peserta, $kelas);
        $progress->attendance_completed_at = $this->getAttendanceCompletedAt($peserta, $kelas);
        $progress->save();

        return $progress;
    }

    public function syncAttendanceProgressForClass(Kelas $kelas): void
    {
        $progresses = LearningProgress::where('kelas_id', $kelas->id)
            ->with('peserta')
            ->get();

        foreach ($progresses as $progress) {
            if ($progress->peserta) {
                $progress->attendance_completed_at = $this->getAttendanceCompletedAt($progress->peserta, $kelas);
                $progress->save();
            }
        }
    }

    public function resetStageCompletionForClass(Kelas $kelas, string $column): void
    {
        if (! in_array($column, ['pretest_completed_at', 'material_completed_at', 'posttest_completed_at'], true)) {
            return;
        }

        LearningProgress::where('kelas_id', $kelas->id)->update([$column => null]);
    }

    /**
     * Single source of truth for student progress across peserta, mentor, and admin views.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getClassProgressSummaries(Kelas $kelas, ?Collection $enrollments = null): Collection
    {
        $enrollments = $enrollments ?? $kelas->enrollments()->with('peserta')->get();

        if ($enrollments->isEmpty()) {
            return collect();
        }

        $pesertaIds = $enrollments->pluck('peserta_id')->filter()->unique()->values();
        $requirements = $kelas->flowConfig();

        $absensiCount = $kelas->absensis()->count();
        $pretestIds = $kelas->quizzes()->where('tipe', 'pretest')->pluck('id');
        $materialIds = $kelas->materis()
            ->whereRaw('LOWER(judul) NOT LIKE ? AND LOWER(judul) NOT LIKE ?', ['diskusi:%', 'evaluasi:%'])
            ->pluck('id');
        $discussionIds = $kelas->materis()
            ->whereRaw('LOWER(judul) LIKE ?', ['diskusi:%'])
            ->pluck('id');
        $posttestIds = $kelas->quizzes()->where('tipe', 'posttest')->pluck('id');
        $tugasIds = $kelas->tugas()->pluck('id');

        $progressRecords = LearningProgress::where('kelas_id', $kelas->id)
            ->whereIn('peserta_id', $pesertaIds)
            ->get()
            ->keyBy('peserta_id');

        $attendedCounts = $pesertaIds->isEmpty()
            ? collect()
            : AbsensiDetail::whereHas('absensi', fn ($q) => $q->where('kelas_id', $kelas->id))
                ->whereIn('peserta_id', $pesertaIds)
                ->whereNotNull('submitted_at')
                ->where(function ($query) {
                    $query->whereNull('status')
                        ->orWhere('status', '!=', 'rejected');
                })
                ->select('peserta_id')
                ->selectRaw('COUNT(DISTINCT absensi_id) as count')
                ->groupBy('peserta_id')
                ->pluck('count', 'peserta_id');

        $pretestCounts = ($pesertaIds->isEmpty() || $pretestIds->isEmpty())
            ? collect()
            : QuizSubmission::whereIn('quiz_id', $pretestIds)
                ->whereIn('peserta_id', $pesertaIds)
                ->select('peserta_id')
                ->selectRaw('COUNT(DISTINCT quiz_id) as count')
                ->groupBy('peserta_id')
                ->pluck('count', 'peserta_id');

        $materialCounts = ($pesertaIds->isEmpty() || $materialIds->isEmpty())
            ? collect()
            : MaterialAccessLog::whereIn('materi_id', $materialIds)
                ->whereIn('peserta_id', $pesertaIds)
                ->where(function ($query) {
                    $query->whereNotNull('viewed_at')
                        ->orWhereNotNull('downloaded_at');
                })
                ->select('peserta_id')
                ->selectRaw('COUNT(DISTINCT materi_id) as count')
                ->groupBy('peserta_id')
                ->pluck('count', 'peserta_id');

        $discussionCounts = ($pesertaIds->isEmpty() || $discussionIds->isEmpty())
            ? collect()
            : MaterialAccessLog::whereIn('materi_id', $discussionIds)
                ->whereIn('peserta_id', $pesertaIds)
                ->where(function ($query) {
                    $query->whereNotNull('viewed_at')
                        ->orWhereNotNull('downloaded_at');
                })
                ->select('peserta_id')
                ->selectRaw('COUNT(DISTINCT materi_id) as count')
                ->groupBy('peserta_id')
                ->pluck('count', 'peserta_id');

        $posttestCounts = ($pesertaIds->isEmpty() || $posttestIds->isEmpty())
            ? collect()
            : QuizSubmission::whereIn('quiz_id', $posttestIds)
                ->whereIn('peserta_id', $pesertaIds)
                ->select('peserta_id')
                ->selectRaw('COUNT(DISTINCT quiz_id) as count')
                ->groupBy('peserta_id')
                ->pluck('count', 'peserta_id');

        $assignmentCounts = ($pesertaIds->isEmpty() || $tugasIds->isEmpty())
            ? collect()
            : TugasSubmission::whereIn('tugas_id', $tugasIds)
                ->whereIn('peserta_id', $pesertaIds)
                ->where(function ($query) {
                    $query->whereNotNull('submitted_at')
                        ->orWhereNotNull('file')
                        ->orWhereNotNull('komentar');
                })
                ->select('peserta_id')
                ->selectRaw('COUNT(DISTINCT tugas_id) as count')
                ->groupBy('peserta_id')
                ->pluck('count', 'peserta_id');

        return $enrollments->mapWithKeys(function (KelasEnrollment $enrollment) use (
            $requirements,
            $absensiCount,
            $pretestIds,
            $materialIds,
            $discussionIds,
            $posttestIds,
            $tugasIds,
            $progressRecords,
            $attendedCounts,
            $pretestCounts,
            $materialCounts,
            $discussionCounts,
            $posttestCounts,
            $assignmentCounts
        ): array {
            $pesertaId = (int) $enrollment->peserta_id;
            $prog = $progressRecords->get($pesertaId);

            $attendedCount = (int) $attendedCounts->get($pesertaId, 0);
            $pretestSubmittedCount = (int) $pretestCounts->get($pesertaId, 0);
            $materialViewedCount = (int) $materialCounts->get($pesertaId, 0);
            $discussionViewedCount = (int) $discussionCounts->get($pesertaId, 0);
            $posttestSubmittedCount = (int) $posttestCounts->get($pesertaId, 0);
            $assignmentSubmittedCount = (int) $assignmentCounts->get($pesertaId, 0);

            $attendanceDone = $absensiCount > 0 && ($attendedCount > 0 || (bool) ($prog?->attendance_completed_at));
            $pretestDone = $pretestIds->isNotEmpty() && ($pretestSubmittedCount >= $pretestIds->count() || (bool) ($prog?->pretest_completed_at));
            $materialDone = $materialIds->isNotEmpty() && ($materialViewedCount >= $materialIds->count() || (bool) ($prog?->material_completed_at));
            $discussionDone = $discussionIds->isNotEmpty() && $discussionViewedCount >= $discussionIds->count();
            $posttestDone = $posttestIds->isNotEmpty() && ($posttestSubmittedCount >= $posttestIds->count() || (bool) ($prog?->posttest_completed_at));
            $evaluationDone = (bool) ($prog?->evaluation_submitted_at);
            $assignmentDone = $tugasIds->isNotEmpty() && $assignmentSubmittedCount >= $tugasIds->count();

            $attendanceApplicable = ($requirements['attendance'] ?? true) && ($absensiCount > 0 || $attendanceDone);
            $pretestApplicable = ($requirements['pretest'] ?? true) && ($pretestIds->isNotEmpty() || $pretestDone);
            $materialApplicable = ($requirements['materials'] ?? true) && ($materialIds->isNotEmpty() || $materialDone);
            $discussionApplicable = ($requirements['discussion'] ?? true) && ($discussionIds->isNotEmpty() || $discussionDone);
            $posttestApplicable = ($requirements['posttest'] ?? true) && ($posttestIds->isNotEmpty() || $posttestDone);
            $evaluationApplicable = (bool) ($requirements['evaluation'] ?? true);
            $assignmentApplicable = $tugasIds->isNotEmpty() || $assignmentDone;

            $stages = [
                ['applicable' => $attendanceApplicable, 'done' => $attendanceDone],
                ['applicable' => $pretestApplicable, 'done' => $pretestDone],
                ['applicable' => $materialApplicable, 'done' => $materialDone],
                ['applicable' => $discussionApplicable, 'done' => $discussionDone],
                ['applicable' => $posttestApplicable, 'done' => $posttestDone],
                ['applicable' => $evaluationApplicable, 'done' => $evaluationDone],
                ['applicable' => $assignmentApplicable, 'done' => $assignmentDone],
            ];

            $totalStages = collect($stages)->where('applicable', true)->count();
            $completedStages = collect($stages)->where('applicable', true)->where('done', true)->count();

            if (in_array(strtolower((string) $enrollment->status), ['selesai', 'lulus'], true)) {
                $percentage = 100;
            } elseif ($totalStages === 0 || $completedStages === 0) {
                $percentage = 0;
            } elseif ($completedStages >= $totalStages) {
                $percentage = 100;
            } else {
                $percentage = (int) round(($completedStages / $totalStages) * 100);
            }

            return [
                $pesertaId => [
                    'enrollment' => $enrollment,
                    'peserta' => $enrollment->peserta,
                    'progress' => $prog,
                    'percentage' => $percentage,
                    'completed_stages' => $completedStages,
                    'total_stages' => $totalStages,
                    'attendance_done' => $attendanceDone,
                    'pretest_done' => $pretestDone,
                    'material_done' => $materialDone,
                    'discussion_done' => $discussionDone,
                    'posttest_done' => $posttestDone,
                    'evaluation_done' => $evaluationDone,
                    'assignment_done' => $assignmentDone,
                    'tugas_done' => $assignmentDone,
                    'attendance_applicable' => $attendanceApplicable,
                    'pretest_applicable' => $pretestApplicable,
                    'material_applicable' => $materialApplicable,
                    'discussion_applicable' => $discussionApplicable,
                    'posttest_applicable' => $posttestApplicable,
                    'evaluation_applicable' => $evaluationApplicable,
                    'assignment_applicable' => $assignmentApplicable,
                    'counts' => [
                        'attendance' => ['done' => $attendedCount, 'total' => $absensiCount],
                        'pretest' => ['done' => $pretestSubmittedCount, 'total' => $pretestIds->count()],
                        'materials' => ['done' => $materialViewedCount, 'total' => $materialIds->count()],
                        'discussion' => ['done' => $discussionViewedCount, 'total' => $discussionIds->count()],
                        'posttest' => ['done' => $posttestSubmittedCount, 'total' => $posttestIds->count()],
                        'assignment' => ['done' => $assignmentSubmittedCount, 'total' => $tugasIds->count()],
                    ],
                ],
            ];
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function getStudentProgressSummary(User $peserta, Kelas $kelas, ?KelasEnrollment $enrollment = null): array
    {
        $resolvedEnrollment = $enrollment ?? KelasEnrollment::where('kelas_id', $kelas->id)
            ->where('peserta_id', $peserta->id)
            ->first();

        if (! $resolvedEnrollment) {
            $resolvedEnrollment = new KelasEnrollment([
                'peserta_id' => $peserta->id,
                'kelas_id' => $kelas->id,
                'status' => 'aktif',
            ]);
            $resolvedEnrollment->setRelation('peserta', $peserta);
        } elseif (! $resolvedEnrollment->relationLoaded('peserta')) {
            $resolvedEnrollment->setRelation('peserta', $peserta);
        }

        return $this->getClassProgressSummaries($kelas, collect([$resolvedEnrollment]))
            ->get((int) $peserta->id, [
                'enrollment' => $resolvedEnrollment,
                'peserta' => $peserta,
                'progress' => null,
                'percentage' => 0,
                'completed_stages' => 0,
                'total_stages' => 0,
                'attendance_done' => false,
                'pretest_done' => false,
                'material_done' => false,
                'discussion_done' => false,
                'posttest_done' => false,
                'evaluation_done' => false,
                'assignment_done' => false,
                'tugas_done' => false,
                'attendance_applicable' => false,
                'pretest_applicable' => false,
                'material_applicable' => false,
                'discussion_applicable' => false,
                'posttest_applicable' => false,
                'evaluation_applicable' => false,
                'assignment_applicable' => false,
                'counts' => [],
            ]);
    }

    public function getFlowState(User $peserta, Kelas $kelas): array
    {
        $progress = $this->refreshProgress($peserta, $kelas);

        $requirements = $kelas->flowConfig();
        $pretestCount = $this->countPretests($kelas);
        $materialCount = $this->countLearningMaterials($kelas);
        $discussionCount = $this->countDiscussionMaterials($kelas);
        $posttestCount = $this->countPosttests($kelas);
        $assignmentCount = $this->countAssignments($kelas);

        $attendanceCompleted = ! ($requirements['attendance'] ?? true) || (bool) $progress->attendance_completed_at;
        $pretestCompleted = ! ($requirements['pretest'] ?? true) || (bool) $progress->pretest_completed_at || $pretestCount === 0;
        $materialCompleted = ! ($requirements['materials'] ?? true) || (bool) $progress->material_completed_at || $materialCount === 0;
        $discussionCompleted = ! ($requirements['discussion'] ?? true) || (bool) $this->getDiscussionCompletedAt($peserta, $kelas) || $discussionCount === 0;
        $posttestCompleted = ! ($requirements['posttest'] ?? true) || (bool) $progress->posttest_completed_at || $posttestCount === 0;
        $evaluationSubmitted = ! ($requirements['evaluation'] ?? true) || (bool) $progress->evaluation_submitted_at;

        $pretestOpen = ($requirements['pretest'] ?? true) && $attendanceCompleted;
        $materialOpen = ($requirements['materials'] ?? true) && $pretestCompleted;
        $discussionOpen = ($requirements['discussion'] ?? true) && $materialCompleted;
        $posttestOpen = ($requirements['posttest'] ?? true) && $discussionCompleted;
        $evaluationOpen = ($requirements['evaluation'] ?? true) && $posttestCompleted;
        $assignmentOpen = $evaluationSubmitted;

        return [
            'requirements' => $requirements,
            'attendance_completed' => $attendanceCompleted,
            'pretest_open' => $pretestOpen,
            'pretest_completed' => $pretestCompleted,
            'material_open' => $materialOpen,
            'material_completed' => $materialCompleted,
            'discussion_open' => $discussionOpen,
            'discussion_completed' => $discussionCompleted,
            'posttest_open' => $posttestOpen,
            'posttest_completed' => $posttestCompleted,
            'evaluation_open' => $evaluationOpen,
            'evaluation_submitted' => $evaluationSubmitted,
            'assignment_open' => $assignmentOpen,
            'counts' => [
                'pretest' => $pretestCount,
                'materials' => $materialCount,
                'discussion' => $discussionCount,
                'posttest' => $posttestCount,
                'assignments' => $assignmentCount,
            ],
            'progress' => $progress,
        ];
    }

    public function canAccessPretest(User $peserta, Kelas $kelas): bool
    {
        return $this->getFlowState($peserta, $kelas)['pretest_open'];
    }

    public function canAccessMaterials(User $peserta, Kelas $kelas): bool
    {
        return $this->getFlowState($peserta, $kelas)['material_open'];
    }

    public function canAccessDiscussion(User $peserta, Kelas $kelas): bool
    {
        return $this->getFlowState($peserta, $kelas)['discussion_open'];
    }

    public function canAccessPosttest(User $peserta, Kelas $kelas): bool
    {
        return $this->getFlowState($peserta, $kelas)['posttest_open'];
    }

    public function canAccessEvaluation(User $peserta, Kelas $kelas): bool
    {
        return $this->getFlowState($peserta, $kelas)['evaluation_open'];
    }

    public function canAccessAssignments(User $peserta, Kelas $kelas): bool
    {
        return $this->getFlowState($peserta, $kelas)['assignment_open'];
    }

    public function markAttendanceCompleted(User $peserta, Kelas $kelas): LearningProgress
    {
        $progress = $this->getProgress($peserta, $kelas);
        $progress->attendance_completed_at = $progress->attendance_completed_at ?? now();
        $progress->save();

        return $progress;
    }

    public function markPretestCompleted(User $peserta, Kelas $kelas, Quiz $quiz): LearningProgress
    {
        abort_unless($quiz->kelas_id === $kelas->id, 403);

        $progress = $this->getProgress($peserta, $kelas);
        $progress->pretest_completed_at = now();
        $progress->save();

        return $progress;
    }

    public function markPosttestCompleted(User $peserta, Kelas $kelas, Quiz $quiz): LearningProgress
    {
        abort_unless($quiz->kelas_id === $kelas->id, 403);

        $progress = $this->getProgress($peserta, $kelas);
        $progress->posttest_completed_at = now();
        $progress->save();

        return $progress;
    }

    public function markEvaluationSubmitted(User $peserta, Kelas $kelas): LearningProgress
    {
        $progress = $this->getProgress($peserta, $kelas);
        $progress->evaluation_submitted_at = now();
        $progress->save();

        return $progress;
    }

    public function recordMaterialViewed(User $peserta, Kelas $kelas, Materi $materi): MaterialAccessLog
    {
        abort_unless($materi->kelas_id === $kelas->id, 403);

        $log = MaterialAccessLog::updateOrCreate(
            [
                'peserta_id' => $peserta->id,
                'materi_id' => $materi->id,
            ],
            [
                'kelas_id' => $kelas->id,
                'viewed_at' => now(),
                'last_accessed_at' => now(),
            ]
        );

        $this->refreshProgress($peserta, $kelas);

        return $log;
    }

    public function recordMaterialDownloaded(User $peserta, Kelas $kelas, Materi $materi): MaterialAccessLog
    {
        abort_unless($materi->kelas_id === $kelas->id, 403);

        $log = MaterialAccessLog::updateOrCreate(
            [
                'peserta_id' => $peserta->id,
                'materi_id' => $materi->id,
            ],
            [
                'kelas_id' => $kelas->id,
                'downloaded_at' => now(),
                'last_accessed_at' => now(),
            ]
        );

        $this->refreshProgress($peserta, $kelas);

        return $log;
    }

    private function flowConfig(Kelas $kelas): array
    {
        return $kelas->flowConfig();
    }

    public function getMaterialAccessLog(User $peserta, Materi $materi): ?MaterialAccessLog
    {
        return MaterialAccessLog::where('peserta_id', $peserta->id)
            ->where('materi_id', $materi->id)
            ->first();
    }

    /**
     * Check if a student can access a specific material based on per-pertemuan attendance
     *
     * Logic:
     * - Student can access material for pertemuan N only if they have submitted attendance
     *   for pertemuan N or ANY HIGHER pertemuan (e.g., if submitted pertemuan 3, can access pertemuan 1, 2, 3)
     * - If student hasn't submitted attendance for pertemuan N or higher, material is locked
     */
    public function canAccessMaterialByPertemuan(User $peserta, $materi, Kelas $kelas): bool
    {
        return $this->canAccessMaterials($peserta, $kelas);
    }

    /**
     * Get list of accessible pertemuan for a student
     *
     * Returns an array of pertemuan numbers that the student has completed attendance for
     */
    public function getAccessiblePertemuan(User $peserta, Kelas $kelas): array
    {
        return AbsensiDetail::whereHas('absensi', function ($query) use ($kelas) {
            $query->where('kelas_id', $kelas->id);
        })
            ->where('peserta_id', $peserta->id)
            ->whereNotNull('submitted_at')
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'rejected');
            })
            ->with('absensi:id,pertemuan')
            ->get()
            ->pluck('absensi.pertemuan')
            ->unique()
            ->sort()
            ->values()
            ->toArray();
    }

    private function getAttendanceCompletedAt(User $peserta, Kelas $kelas): ?Carbon
    {
        return AbsensiDetail::whereHas('absensi', function ($query) use ($kelas) {
            $query->where('kelas_id', $kelas->id);
        })
            ->where('peserta_id', $peserta->id)
            ->whereNotNull('submitted_at')
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'rejected');
            })
            ->orderBy('submitted_at')
            ->value('submitted_at');
    }

    private function hasCompletedAllQuizzesOfType(User $peserta, Kelas $kelas, string $tipe): bool
    {
        $quizIds = $kelas->quizzes()->where('tipe', $tipe)->pluck('id');

        if ($quizIds->isEmpty()) {
            return false;
        }

        $submittedCount = QuizSubmission::where('peserta_id', $peserta->id)
            ->whereIn('quiz_id', $quizIds)
            ->distinct('quiz_id')
            ->count('quiz_id');

        return $submittedCount >= $quizIds->count();
    }

    private function getMaterialCompletedAt(User $peserta, Kelas $kelas): ?Carbon
    {
        $materialIds = $this->getLearningMaterials($kelas)->pluck('id');

        if ($materialIds->isEmpty()) {
            return null;
        }

        $accessedMaterialCount = MaterialAccessLog::where('peserta_id', $peserta->id)
            ->whereIn('materi_id', $materialIds)
            ->where(function ($query) {
                $query->whereNotNull('viewed_at')
                    ->orWhereNotNull('downloaded_at');
            })
            ->distinct('materi_id')
            ->count('materi_id');

        if ($accessedMaterialCount < $materialIds->count()) {
            return null;
        }

        return MaterialAccessLog::where('peserta_id', $peserta->id)
            ->whereIn('materi_id', $materialIds)
            ->where(function ($query) {
                $query->whereNotNull('viewed_at')
                    ->orWhereNotNull('downloaded_at');
            })
            ->orderBy('last_accessed_at')
            ->value('last_accessed_at');
    }

    private function getDiscussionCompletedAt(User $peserta, Kelas $kelas): ?Carbon
    {
        $discussionIds = $this->getDiscussionMaterials($kelas)->pluck('id');

        if ($discussionIds->isEmpty()) {
            return now();
        }

        $accessedDiscussionCount = MaterialAccessLog::where('peserta_id', $peserta->id)
            ->whereIn('materi_id', $discussionIds)
            ->where(function ($query) {
                $query->whereNotNull('viewed_at')
                    ->orWhereNotNull('downloaded_at');
            })
            ->distinct('materi_id')
            ->count('materi_id');

        if ($accessedDiscussionCount < $discussionIds->count()) {
            return null;
        }

        return MaterialAccessLog::where('peserta_id', $peserta->id)
            ->whereIn('materi_id', $discussionIds)
            ->where(function ($query) {
                $query->whereNotNull('viewed_at')
                    ->orWhereNotNull('downloaded_at');
            })
            ->orderBy('last_accessed_at')
            ->value('last_accessed_at');
    }

    private function getLearningMaterials(Kelas $kelas): Collection
    {
        return $kelas->materis()
            ->whereRaw('LOWER(judul) NOT LIKE ? AND LOWER(judul) NOT LIKE ?', ['diskusi:%', 'evaluasi:%'])
            ->orderBy('urutan')
            ->get();
    }

    private function getDiscussionMaterials(Kelas $kelas): Collection
    {
        return $kelas->materis()
            ->whereRaw('LOWER(judul) LIKE ?', ['diskusi:%'])
            ->orderBy('urutan')
            ->get();
    }

    private function countLearningMaterials(Kelas $kelas): int
    {
        return $this->getLearningMaterials($kelas)->count();
    }

    private function countDiscussionMaterials(Kelas $kelas): int
    {
        return $this->getDiscussionMaterials($kelas)->count();
    }

    private function countPretests(Kelas $kelas): int
    {
        return $kelas->quizzes()->where('tipe', 'pretest')->count();
    }

    private function countPosttests(Kelas $kelas): int
    {
        return $kelas->quizzes()->where('tipe', 'posttest')->count();
    }

    private function countAssignments(Kelas $kelas): int
    {
        return $kelas->tugas()->count();
    }
}
