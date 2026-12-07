<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\LearningProgress;
use App\Models\Materi;
use App\Models\MaterialAccessLog;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    /**
     * Display a listing of mentor's classes with student progress summaries.
     */
    public function index(Request $request): View
    {
        $mentorId = Auth::id();

        $classes = Kelas::where('mentor_id', $mentorId)
            ->with(['program', 'enrollments.peserta'])
            ->withCount('enrollments')
            ->latest()
            ->get();

        $totalStudents = $classes->sum('enrollments_count');

        // Calculate progress completion for each class
        $classProgressData = $classes->map(function ($kelas) {
            $enrollments = $kelas->enrollments;
            $pesertaIds = $enrollments->pluck('peserta_id');

            $progressRecords = LearningProgress::where('kelas_id', $kelas->id)
                ->whereIn('peserta_id', $pesertaIds)
                ->get()
                ->keyBy('peserta_id');

            $discussionData = $this->getDiscussionCompletionData($kelas, $pesertaIds);
            $assignmentData = $this->getAssignmentCompletionData($kelas, $pesertaIds);
            $attendedPeserta = $this->getAttendedPesertaData($kelas, $pesertaIds);

            $totalPct = 0;
            $completedCount = 0;

            foreach ($enrollments as $enrollment) {
                $pesertaId = $enrollment->peserta_id;
                $prog = $progressRecords->get($pesertaId);
                $hasDiscussion = isset($discussionData[$pesertaId]);
                $hasAssignment = isset($assignmentData[$pesertaId]);
                $hasAttendance = (bool) ($prog?->attendance_completed_at || isset($attendedPeserta[$pesertaId]));

                $pct = $this->calculateStudentPercentage(
                    $prog,
                    $enrollment->status,
                    $hasDiscussion,
                    $hasAssignment,
                    $hasAttendance
                );
                $totalPct += $pct;
                if ($pct >= 100 || in_array(strtolower((string) $enrollment->status), ['selesai', 'lulus'])) {
                    $completedCount++;
                }
            }

            $avgPct = $enrollments->count() > 0 ? round($totalPct / $enrollments->count()) : 0;

            return [
                'kelas' => $kelas,
                'total_peserta' => $enrollments->count(),
                'avg_progress' => $avgPct,
                'completed_count' => $completedCount,
            ];
        });

        return view('mentor.monitoring.index', [
            'classes' => $classes,
            'classProgressData' => $classProgressData,
            'totalClasses' => $classes->count(),
            'totalStudents' => $totalStudents,
        ]);
    }

    /**
     * Display detailed progress of all students in a specific class.
     */
    public function show(Kelas $kelas): View
    {
        if ($kelas->mentor_id !== Auth::id()) {
            abort(403, 'Anda bukan mentor pembimbing untuk kelas ini.');
        }

        $kelas->load(['program', 'enrollments.peserta']);

        $enrollments = $kelas->enrollments;
        $pesertaIds = $enrollments->pluck('peserta_id');

        $progressRecords = LearningProgress::where('kelas_id', $kelas->id)
            ->whereIn('peserta_id', $pesertaIds)
            ->get()
            ->keyBy('peserta_id');

        $discussionData = $this->getDiscussionCompletionData($kelas, $pesertaIds);
        $assignmentData = $this->getAssignmentCompletionData($kelas, $pesertaIds);
        $attendedPeserta = $this->getAttendedPesertaData($kelas, $pesertaIds);

        $studentsProgress = $enrollments->map(function (KelasEnrollment $enrollment) use (
            $progressRecords,
            $discussionData,
            $assignmentData,
            $attendedPeserta
        ) {
            $pesertaId = $enrollment->peserta_id;
            $prog = $progressRecords->get($pesertaId);
            $hasDiscussion = isset($discussionData[$pesertaId]);
            $hasAssignment = isset($assignmentData[$pesertaId]);
            $hasAttendance = (bool) ($prog?->attendance_completed_at || isset($attendedPeserta[$pesertaId]));

            $pct = $this->calculateStudentPercentage(
                $prog,
                $enrollment->status,
                $hasDiscussion,
                $hasAssignment,
                $hasAttendance
            );

            return [
                'enrollment' => $enrollment,
                'peserta' => $enrollment->peserta,
                'progress' => $prog,
                'percentage' => $pct,
                'attendance_done' => $hasAttendance,
                'pretest_done' => (bool) ($prog?->pretest_completed_at),
                'material_done' => (bool) ($prog?->material_completed_at),
                'discussion_done' => $hasDiscussion,
                'posttest_done' => (bool) ($prog?->posttest_completed_at),
                'evaluation_done' => (bool) ($prog?->evaluation_submitted_at),
                'assignment_done' => $hasAssignment,
                'tugas_done' => $hasAssignment,
            ];
        });

        $avgCompletion = $studentsProgress->count() > 0
            ? round($studentsProgress->avg('percentage'))
            : 0;

        return view('mentor.monitoring.show', [
            'kelas' => $kelas,
            'studentsProgress' => $studentsProgress,
            'avgCompletion' => $avgCompletion,
            'totalStudents' => $studentsProgress->count(),
        ]);
    }

    private function getDiscussionCompletionData(Kelas $kelas, $pesertaIds): Collection
    {
        if ($pesertaIds->isEmpty()) {
            return collect();
        }

        $discussionMateriIds = Materi::where('kelas_id', $kelas->id)
            ->whereRaw('LOWER(judul) LIKE ?', ['diskusi:%'])
            ->pluck('id');

        if ($discussionMateriIds->isEmpty()) {
            return collect();
        }

        return MaterialAccessLog::whereIn('materi_id', $discussionMateriIds)
            ->whereIn('peserta_id', $pesertaIds)
            ->where(function ($query) {
                $query->whereNotNull('viewed_at')
                    ->orWhereNotNull('downloaded_at');
            })
            ->select('peserta_id')
            ->selectRaw('COUNT(DISTINCT materi_id) as count')
            ->groupBy('peserta_id')
            ->having('count', '>=', $discussionMateriIds->count())
            ->pluck('peserta_id')
            ->flip();
    }

    private function getAssignmentCompletionData(Kelas $kelas, $pesertaIds): Collection
    {
        if ($pesertaIds->isEmpty()) {
            return collect();
        }

        $tugasIds = Tugas::where('kelas_id', $kelas->id)->pluck('id');

        if ($tugasIds->isEmpty()) {
            return collect();
        }

        return TugasSubmission::whereIn('tugas_id', $tugasIds)
            ->whereIn('peserta_id', $pesertaIds)
            ->where(function ($query) {
                $query->whereNotNull('submitted_at')
                    ->orWhereNotNull('file')
                    ->orWhereNotNull('komentar');
            })
            ->select('peserta_id')
            ->selectRaw('COUNT(DISTINCT tugas_id) as count')
            ->groupBy('peserta_id')
            ->having('count', '>=', $tugasIds->count())
            ->pluck('peserta_id')
            ->flip();
    }

    private function getAttendedPesertaData(Kelas $kelas, $pesertaIds): Collection
    {
        if ($pesertaIds->isEmpty()) {
            return collect();
        }

        return AbsensiDetail::whereHas('absensi', fn ($q) => $q->where('kelas_id', $kelas->id))
            ->whereIn('peserta_id', $pesertaIds)
            ->whereNotNull('submitted_at')
            ->pluck('peserta_id')
            ->flip();
    }

    /**
     * Helper to compute progress completion percentage (0 - 100%)
     */
    private function calculateStudentPercentage(
        ?LearningProgress $prog,
        ?string $enrollmentStatus,
        bool $discussionDone = false,
        bool $assignmentDone = false,
        bool $attendanceDone = false
    ): int {
        if (in_array(strtolower((string) $enrollmentStatus), ['selesai', 'lulus'])) {
            return 100;
        }

        $completedSteps = 0;

        // 1. Presensi
        if (($prog && $prog->attendance_completed_at) || $attendanceDone) {
            $completedSteps++;
        }

        // 2. Pretest
        if ($prog && $prog->pretest_completed_at) {
            $completedSteps++;
        }

        // 3. Materi
        if ($prog && $prog->material_completed_at) {
            $completedSteps++;
        }

        // 4. Diskusi
        if ($discussionDone) {
            $completedSteps++;
        }

        // 5. Post Test
        if ($prog && $prog->posttest_completed_at) {
            $completedSteps++;
        }

        // 6. Evaluasi
        if ($prog && $prog->evaluation_submitted_at) {
            $completedSteps++;
        }

        // 7. Tugas
        if ($assignmentDone) {
            $completedSteps++;
        }

        if ($completedSteps === 0) {
            return 0;
        }

        if ($completedSteps >= 7) {
            return 100;
        }

        return (int) round(($completedSteps / 7) * 100);
    }
}

