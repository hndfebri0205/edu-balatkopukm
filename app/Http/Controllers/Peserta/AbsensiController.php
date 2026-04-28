<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StoreAbsensiDetailRequest;
use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\KelasEnrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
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
            ->with('kelas')
            ->get();

        $kelasIds = $enrolledClasses->pluck('kelas_id');

        // Get today's attendance sessions
        $todayAttendance = Absensi::whereIn('kelas_id', $kelasIds)
            ->whereDate('mulai', today())
            ->with(['kelas', 'details'])
            ->latest()
            ->get();

        // Get student's attendance records for today
        $myAttendance = AbsensiDetail::whereIn('absensi_id', $todayAttendance->pluck('id'))
            ->where('peserta_id', $pesertaId)
            ->get()
            ->keyBy('absensi_id');

        return view('peserta.absensi.index', [
            'todayAttendance' => $todayAttendance,
            'myAttendance' => $myAttendance,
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

        // Check if within deadline
        if (! $absensi->isOpen()) {
            return redirect()->route('peserta.absensi.index')
                ->with('error', 'Jendela presensi telah ditutup');
        }

        return view('peserta.absensi.create', [
            'absensi' => $absensi,
            'timeRemaining' => $absensi->getTimeRemaining(),
        ]);
    }

    /**
     * Store attendance submission with image
     */
    public function store(StoreAbsensiDetailRequest $request): RedirectResponse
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

        if (! $detail) {
            $detail = new AbsensiDetail([
                'absensi_id' => $absensi->id,
                'peserta_id' => $pesertaId,
            ]);
        }

        if ($detail->submitted_at) {
            return redirect()->route('peserta.absensi.index')
                ->with('error', 'Anda sudah melakukan presensi untuk sesi ini');
        }

        // Check if within deadline
        if (! $absensi->isOpen()) {
            return redirect()->route('peserta.absensi.index')
                ->with('error', 'Jendela presensi telah ditutup');
        }

        // Store image
        if ($request->hasFile('image')) {
            $filename = 'absensi/'.$absensi->id.'/'.$pesertaId.'_'.time().'.'.$request->file('image')->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('', $request->file('image'), $filename);
        }

        // Update attendance detail
        $detail->fill([
            'submitted_at' => now(),
            'image_proof' => true,
            'status' => 'approved', // Auto-approve
        ])->save();

        return redirect()->route('peserta.absensi.index')
            ->with('success', 'Presensi berhasil dicatat! Materi kelas sekarang dapat diakses.');
    }
}
