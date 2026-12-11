<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Program;
use App\Models\User;
use App\Services\MaterialAccessService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, MaterialAccessService $materialAccessService): View
    {
        $selectedClassId = $request->query('kelas_id');

        $classes = Kelas::with(['program', 'mentor', 'enrollments'])->latest()->get();

        // Calculate progress for each class using the shared MaterialAccessService
        $classesWithProgress = $classes->map(function (Kelas $kelas) use ($materialAccessService): array {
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

        // Filter participants if specific class is selected
        $selectedKelas = null;
        $participantsProgress = collect();

        if ($selectedClassId) {
            $selectedKelas = Kelas::with(['program', 'mentor', 'enrollments.peserta'])->find($selectedClassId);
            if ($selectedKelas) {
                $participantsProgress = $materialAccessService
                    ->getClassProgressSummaries($selectedKelas, $selectedKelas->enrollments)
                    ->values();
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

    public function exportUsers(): StreamedResponse
    {
        $filename = 'laporan-users-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Nama', 'Email', 'Username', 'Role', 'Instansi', 'No HP']);

            User::orderBy('name')->chunk(100, function ($users) use ($handle): void {
                foreach ($users as $user) {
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
                    fputcsv($handle, array_map($this->sanitizeCsvCell(...), [
                        $kelas->nama,
                        $kelas->program?->nama,
                        $kelas->mentor?->name,
                        $kelas->status,
                        $kelas->enrollments->count(),
                        $kelas->kapasitas,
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
