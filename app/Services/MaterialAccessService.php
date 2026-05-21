<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\LearningProgress;
use App\Models\Materi;
use App\Models\MaterialAccessLog;
use App\Models\Quiz;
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

        if ($flowState['attendance_completed']) {
            return [
                'can_access' => true,
                'reason' => 'Anda telah melakukan presensi',
                'status' => 'submitted',
                'submitted_at' => $flowState['progress']->attendance_completed_at,
            ];
        }

        $todayAttendance = Absensi::where('kelas_id', $kelas->id)
            ->whereDate('mulai', today())
            ->first();

        if (! $todayAttendance) {
            return [
                'can_access' => true,
                'reason' => 'Tidak ada sesi presensi hari ini',
                'status' => 'open',
            ];
        }

        $submitted = AbsensiDetail::where('absensi_id', $todayAttendance->id)
            ->where('peserta_id', $peserta->id)
            ->whereNotNull('submitted_at')
            ->first();

        if ($submitted) {
            return [
                'can_access' => true,
                'reason' => 'Anda telah melakukan presensi',
                'status' => 'submitted',
                'submitted_at' => $submitted->submitted_at,
            ];
        }

        if ($todayAttendance->isOpen()) {
            return [
                'can_access' => false,
                'reason' => 'Jendela presensi masih terbuka. Lakukan presensi untuk mengakses materi.',
                'status' => 'pending',
                'deadline' => $todayAttendance->deadline,
                'time_remaining' => $todayAttendance->getTimeRemaining(),
            ];
        }

        return [
            'can_access' => false,
            'reason' => 'Jendela presensi telah ditutup. Anda terlambat melakukan presensi. Silakan hubungi admin atau mentor agar presensi dibuka khusus untuk Anda.',
            'status' => 'deadline_passed',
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

        if (! $progress->material_completed_at) {
            $progress->material_completed_at = $this->getMaterialCompletedAt($peserta, $kelas);
        }

        $progress->save();

        return $progress;
    }

    public function getFlowState(User $peserta, Kelas $kelas): array
    {
        $progress = $this->refreshProgress($peserta, $kelas);

        $pretestCount = $this->countPretests($kelas);
        $materialCount = $this->countLearningMaterials($kelas);
        $posttestCount = $this->countPosttests($kelas);
        $assignmentCount = $this->countAssignments($kelas);

        $attendanceCompleted = (bool) $progress->attendance_completed_at;
        $pretestCompleted = (bool) $progress->pretest_completed_at;
        $materialCompleted = (bool) $progress->material_completed_at || $materialCount === 0;
        $posttestCompleted = (bool) $progress->posttest_completed_at;
        $evaluationSubmitted = (bool) $progress->evaluation_submitted_at;

        return [
            'attendance_completed' => $attendanceCompleted,
            'pretest_open' => $attendanceCompleted,
            'pretest_completed' => $pretestCompleted || $pretestCount === 0,
            'material_open' => $attendanceCompleted && ($pretestCompleted || $pretestCount === 0),
            'material_completed' => $materialCompleted,
            'discussion_open' => $materialCompleted,
            'posttest_open' => $materialCompleted,
            'posttest_completed' => $posttestCompleted || $posttestCount === 0,
            'evaluation_open' => $posttestCompleted || $posttestCount === 0,
            'evaluation_submitted' => $evaluationSubmitted,
            'assignment_open' => $evaluationSubmitted || $assignmentCount === 0,
            'counts' => [
                'pretest' => $pretestCount,
                'materials' => $materialCount,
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
            ->orderBy('submitted_at')
            ->value('submitted_at');
    }

    private function getMaterialCompletedAt(User $peserta, Kelas $kelas): ?Carbon
    {
        $materialIds = $this->getLearningMaterials($kelas)->pluck('id');

        if ($materialIds->isEmpty()) {
            return now();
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

    private function getLearningMaterials(Kelas $kelas): Collection
    {
        return $kelas->materis()
            ->whereRaw('LOWER(judul) NOT LIKE ?', ['diskusi:%'])
            ->orderBy('urutan')
            ->get();
    }

    private function countLearningMaterials(Kelas $kelas): int
    {
        return $this->getLearningMaterials($kelas)->count();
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
