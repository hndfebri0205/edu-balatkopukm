<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Services\MaterialAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    /**
     * Display a listing of mentor's classes with student progress summaries.
     */
    public function index(Request $request, MaterialAccessService $materialAccessService): View
    {
        $mentorId = Auth::id();

        $classes = Kelas::where('mentor_id', $mentorId)
            ->with(['program', 'enrollments.peserta'])
            ->withCount('enrollments')
            ->latest()
            ->get();

        $totalStudents = $classes->sum('enrollments_count');

        // Calculate progress completion for each class using shared MaterialAccessService
        $classProgressData = $classes->map(function (Kelas $kelas) use ($materialAccessService): array {
            $summaries = $materialAccessService->getClassProgressSummaries($kelas, $kelas->enrollments);
            $totalPeserta = $summaries->count();
            $completedCount = $summaries->filter(function (array $summary): bool {
                $status = strtolower((string) ($summary['enrollment']->status ?? ''));

                return $summary['percentage'] >= 100 || in_array($status, ['selesai', 'lulus'], true);
            })->count();
            $avgPct = $totalPeserta > 0 ? (int) round($summaries->avg('percentage')) : 0;

            return [
                'kelas' => $kelas,
                'total_peserta' => $totalPeserta,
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
    public function show(Kelas $kelas, MaterialAccessService $materialAccessService): View
    {
        if ($kelas->mentor_id !== Auth::id()) {
            abort(403, 'Anda bukan mentor pembimbing untuk kelas ini.');
        }

        $kelas->load(['program', 'enrollments.peserta']);

        $studentsProgress = $materialAccessService
            ->getClassProgressSummaries($kelas, $kelas->enrollments)
            ->values();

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
}

