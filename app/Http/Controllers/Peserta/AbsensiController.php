<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StoreAbsensiDetailRequest;
use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\KelasEnrollment;
use App\Services\MaterialAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    /**
     * Display attendance sessions for enrolled classes
     */
    public function index(): View
    {
        $pesertaId = auth()->id();

        // Get all enrolled classes
        $enrolledClasses = KelasEnrollment::where('peserta_id', $pesertaId)
            ->with(['kelas.absensis' => fn ($query) => $query->latest('mulai')->with(['details' => fn ($detailQuery) => $detailQuery->where('peserta_id', $pesertaId)])])
            ->get();

        $attendanceSessions = $enrolledClasses
            ->pluck('kelas')
            ->flatMap(fn ($kelas) => $kelas->absensis)
            ->unique('id')
            ->sortByDesc('mulai')
            ->values();

        return view('peserta.absensi.index', [
            'attendanceSessions' => $attendanceSessions,
        ]);
    }

    /**
     * Show the form to submit attendance with image
     */
    public function create(Absensi $absensi): View|RedirectResponse
    {
        $pesertaId = auth()->id();

        // Check if user is enrolled
        KelasEnrollment::where('peserta_id', $pesertaId)
            ->where('kelas_id', $absensi->kelas_id)
            ->firstOrFail();

        // Check if already submitted
        $submitted = AbsensiDetail::where('absensi_id', $absensi->id)
            ->where('peserta_id', $pesertaId)
            ->whereNotNull('submitted_at')
            ->exists();

        if ($submitted) {
            return redirect()->route('peserta.absensi.index')
                ->with('error', 'Anda sudah melakukan presensi untuk sesi ini');
        }

        // Get or check detail for unlocking
        $detail = AbsensiDetail::where('absensi_id', $absensi->id)
            ->where('peserta_id', $pesertaId)
            ->first();

        $isUnlocked = $detail && $detail->is_unlocked;

        // Check if within deadline
        if (! $absensi->isOpen() && ! $isUnlocked) {
            return redirect()->route('peserta.absensi.index')
                ->with('error', 'Jendela presensi telah ditutup. Anda terlambat melakukan presensi. Silakan hubungi admin atau mentor agar presensi dibuka khusus untuk Anda.');
        }

        return view('peserta.absensi.create', [
            'absensi' => $absensi,
            'timeRemaining' => $absensi->getTimeRemaining(),
        ]);
    }

    /**
     * Store attendance submission
     */
    public function store(StoreAbsensiDetailRequest $request, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $pesertaId = auth()->id();
        $absensi = Absensi::findOrFail($request->input('absensi_id'));

        // Double-check authorization
        KelasEnrollment::where('peserta_id', $pesertaId)
            ->where('kelas_id', $absensi->kelas_id)
            ->firstOrFail();

        // Check if not already submitted
        $detail = AbsensiDetail::where('absensi_id', $absensi->id)
            ->where('peserta_id', $pesertaId)
            ->first();

        if ($detail && $detail->submitted_at) {
            return redirect()->route('peserta.absensi.index')
                ->with('error', 'Anda sudah melakukan presensi untuk sesi ini');
        }

        $isUnlocked = $detail && $detail->is_unlocked;

        // Check if attendance window is still open
        if (! $absensi->isOpen() && ! $isUnlocked) {
            $now = now();
            $hasPassedDeadline = $absensi->deadline && $now->format('H:i:s') > $absensi->deadline;

            $errorMessage = $hasPassedDeadline
                ? 'Jendela presensi telah ditutup. Anda terlambat melakukan presensi. Silakan hubungi admin atau mentor agar presensi dibuka khusus untuk Anda.'
                : 'Jendela presensi belum dibuka atau sudah ditutup';

            return redirect()->route('peserta.absensi.index')
                ->with('error', $errorMessage);
        }

        // Create or update attendance record
        AbsensiDetail::updateOrCreate(
            [
                'absensi_id' => $absensi->id,
                'peserta_id' => $pesertaId,
            ],
            [
                'submitted_at' => now(),
                'status' => 'approved',
            ]
        );

        $materialAccessService->markAttendanceCompleted(auth()->user(), $absensi->kelas);

        return redirect()->route('peserta.absensi.index')
            ->with('success', 'Presensi berhasil dicatat! Materi kelas sekarang dapat diakses.');
    }
}
