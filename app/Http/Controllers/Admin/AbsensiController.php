<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\StoreAbsensiRequest;
use App\Http\Requests\Mentor\UpdateAbsensiRequest;
use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Services\MaterialAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    /**
     * Display a listing of all attendance sessions
     */
    public function index(): View
    {
        $attendanceSessions = Absensi::with(['kelas', 'details', 'creator'])
            ->latest('mulai')
            ->paginate(15);

        $totalClasses = Kelas::count();

        return view('admin.absensi.index', [
            'attendanceSessions' => $attendanceSessions,
            'totalClasses' => $totalClasses,
        ]);
    }

    /**
     * Show the form for creating a new attendance session
     */
    public function create(): View
    {
        $classes = Kelas::with('program')->get();

        return view('admin.absensi.create', [
            'classes' => $classes,
        ]);
    }

    /**
     * Store a newly created attendance session in storage
     */
    public function store(StoreAbsensiRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $data = $request->validated();
            $data['created_by'] = auth()->id();
            $absensi = Absensi::create($data);

            // Create attendance detail records for all enrolled students
            $enrolled = KelasEnrollment::where('kelas_id', $request->kelas_id)
                ->pluck('peserta_id');

            foreach ($enrolled as $pesertaId) {
                AbsensiDetail::firstOrCreate([
                    'absensi_id' => $absensi->id,
                    'peserta_id' => $pesertaId,
                ], [
                    'status' => 'pending',
                ]);
            }
        });

        return redirect()->route('admin.absensi.index')
            ->with('success', 'Sesi presensi berhasil dibuat!');
    }

    /**
     * Display the specified attendance session and its records
     */
    public function show(Absensi $absensi): View
    {
        $details = $absensi->details()
            ->with('peserta', 'submittedBy')
            ->paginate(20);

        return view('admin.absensi.show', [
            'absensi' => $absensi,
            'details' => $details,
            'totalEnrolled' => $absensi->kelas->enrollments->count(),
            'totalSubmitted' => $absensi->details()->whereNotNull('submitted_at')->count(),
            'totalApproved' => $absensi->details()->where('status', 'approved')->count(),
        ]);
    }

    /**
     * Show the form for editing the specified attendance session
     */
    public function edit(Absensi $absensi): View
    {
        $details = $absensi->details()
            ->with('peserta')
            ->paginate(25);

        return view('admin.absensi.edit', [
            'absensi'  => $absensi,
            'details'  => $details,
        ]);
    }

    /**
     * Update the specified attendance session in storage
     */
    public function update(UpdateAbsensiRequest $request, Absensi $absensi): RedirectResponse
    {
        $absensi->update($request->validated());

        return redirect()->route('admin.absensi.show', $absensi)
            ->with('success', 'Sesi presensi berhasil diperbarui!');
    }

    /**
     * Approve attendance submission
     */
    public function approveAttendance(Absensi $absensi, AbsensiDetail $detail, MaterialAccessService $materialAccessService): RedirectResponse
    {
        if ($detail->absensi_id !== $absensi->id) {
            return redirect()->back()->with('error', 'Data tidak valid');
        }

        $detail->update([
            'status' => 'approved',
            'submitted_at' => $detail->submitted_at ?? now(),
            'submitted_by' => auth()->id(),
        ]);

        if ($detail->peserta) {
            $materialAccessService->markAttendanceCompleted($detail->peserta, $absensi->kelas);
        }

        return redirect()->back()->with('success', 'Presensi disetujui!');
    }

    /**
     * Reject attendance submission
     */
    public function rejectAttendance(Absensi $absensi, AbsensiDetail $detail, MaterialAccessService $materialAccessService): RedirectResponse
    {
        if ($detail->absensi_id !== $absensi->id) {
            return redirect()->back()->with('error', 'Data tidak valid');
        }

        $detail->update([
            'status' => 'rejected',
            'submitted_by' => auth()->id(),
        ]);

        if ($detail->peserta) {
            $materialAccessService->syncAttendanceProgress($detail->peserta, $absensi->kelas);
        }

        return redirect()->back()->with('success', 'Presensi ditolak!');
    }

    /**
     * Manually mark a student as present (only after deadline)
     */
    public function markPresent(Absensi $absensi, AbsensiDetail $detail, MaterialAccessService $materialAccessService): RedirectResponse
    {
        if ($detail->absensi_id !== $absensi->id) {
            return redirect()->back()->with('error', 'Data tidak valid');
        }

        // Allow manual marking only after deadline
        if ($absensi->isOpen()) {
            return redirect()->back()->with('error', 'Jendela presensi masih terbuka. Tunggu hingga waktu deadline!');
        }

        $detail->update([
            'status' => 'approved',
            'submitted_at' => now(),
            'submitted_by' => auth()->id(),
            'image_proof' => false,
            'notes' => 'Diinput manual oleh admin setelah deadline',
        ]);

        if ($detail->peserta) {
            $materialAccessService->markAttendanceCompleted($detail->peserta, $absensi->kelas);
        }

        return redirect()->back()->with('success', 'Peserta berhasil diinput sebagai hadir!');
    }

    /**
     * Unlock attendance for a specific student who was late
     */
    public function unlockAttendance(Absensi $absensi, AbsensiDetail $detail): RedirectResponse
    {
        if ($detail->absensi_id !== $absensi->id) {
            return redirect()->back()->with('error', 'Data tidak valid');
        }

        $detail->update([
            'is_unlocked' => true,
        ]);

        return redirect()->back()->with('success', 'Akses presensi untuk peserta berhasil dibuka!');
    }

    /**
     * Reset a single student's attendance record (back to unsubmitted state)
     */
    public function destroyDetail(Absensi $absensi, AbsensiDetail $detail, MaterialAccessService $materialAccessService): RedirectResponse
    {
        if ($detail->absensi_id !== $absensi->id) {
            return redirect()->back()->with('error', 'Data tidak valid');
        }

        $detail->update([
            'submitted_at' => null,
            'status'       => 'pending',
            'submitted_by' => null,
            'image_proof'  => false,
            'notes'        => null,
            'is_unlocked'  => false,
        ]);

        if ($detail->peserta) {
            $materialAccessService->syncAttendanceProgress($detail->peserta, $absensi->kelas);
        }

        return redirect()->back()->with('success', 'Record presensi peserta berhasil direset!');
    }

    /**
     * Delete the specified attendance session
     */
    public function destroy(Absensi $absensi, MaterialAccessService $materialAccessService): RedirectResponse
    {
        $kelas = $absensi->kelas;
        $absensi->delete();

        if ($kelas) {
            $materialAccessService->syncAttendanceProgressForClass($kelas);
        }

        return redirect()->route('admin.absensi.index')
            ->with('success', 'Sesi presensi berhasil dihapus!');
    }
}
