<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbsensiDetail;
use App\Models\Announcement;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\LearningProgress;
use App\Models\Materi;
use App\Models\MaterialAccessLog;
use App\Models\Program;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $selectedClassId = $request->query('kelas_id');

        $classes = Kelas::with(['program', 'mentor', 'enrollments'])->latest()->get();

        // Calculate progress for each class for monitoring
        $classesWithProgress = $classes->map(function ($kelas) {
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

        // Filter participants if specific class is selected
        $selectedKelas = null;
        $participantsProgress = collect();

        if ($selectedClassId) {
            $selectedKelas = Kelas::with(['program', 'mentor', 'enrollments.peserta'])->find($selectedClassId);
            if ($selectedKelas) {
                $enrollments = $selectedKelas->enrollments;
                $pesertaIds = $enrollments->pluck('peserta_id');

                $progressRecords = LearningProgress::where('kelas_id', $selectedKelas->id)
                    ->whereIn('peserta_id', $pesertaIds)
                    ->get()
                    ->keyBy('peserta_id');

                $discussionData = $this->getDiscussionCompletionData($selectedKelas, $pesertaIds);
                $assignmentData = $this->getAssignmentCompletionData($selectedKelas, $pesertaIds);
                $attendedPeserta = $this->getAttendedPesertaData($selectedKelas, $pesertaIds);

                $participantsProgress = $enrollments->map(function (KelasEnrollment $enrollment) use (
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
            }
        }

        return view('admin.laporan.reports', [
            'totalUsers' => User::count(),
            'totalMentors' => User::where('role', 'mentor')->count(),
            'totalPeserta' => User::where('role', 'peserta')->count(),
            'totalPrograms' => Program::count(),
            'totalClasses' => Kelas::count(),
            'activeClasses' => Kelas::where('status', 'aktif')->count(),
            'totalEnrollments' => KelasEnrollment::count(),
            'announcements' => Announcement::latest()->limit(5)->get(),
            'classes' => $classes,
            'classesWithProgress' => $classesWithProgress,
            'selectedKelas' => $selectedKelas,
            'participantsProgress' => $participantsProgress,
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

    public function exportUsers(): StreamedResponse
    {
        $filename = 'laporan-users-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Nama', 'Email', 'Username', 'Role', 'Instansi', 'No HP']);

            User::orderBy('name')->chunk(100, function ($users) use ($handle): void {
                foreach ($users as $user) {
                    fputcsv($handle, [$user->name, $user->email, $user->username, $user->role, $user->instansi, $user->no_hp]);
                    fputcsv($handle, array_map($this->sanitizeCsvCell(...), [
                        $user->name,
                        $user->email,
                        $user->username,
                        $user->role,
                        $user->instansi,
                        $user->no_hp,
                    ]));
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportClasses(): StreamedResponse
    {
        $filename = 'laporan-kelas-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kelas', 'Program', 'Mentor', 'Status', 'Peserta', 'Kapasitas']);

            Kelas::with(['program', 'mentor', 'enrollments'])->chunk(100, function ($kelasList) use ($handle): void {
                foreach ($kelasList as $kelas) {
                    fputcsv($handle, [
                    fputcsv($handle, array_map($this->sanitizeCsvCell(...), [
                        $kelas->nama,
                        $kelas->program?->nama,
                        $kelas->mentor?->name,
                        $kelas->status,
                        $kelas->enrollments->count(),
                        $kelas->kapasitas,
                    ]);
                    ]));
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function sanitizeCsvCell(mixed $value): string
    {
        $text = (string) ($value ?? '');

        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$text;
        }

        return $text;
    }
}
