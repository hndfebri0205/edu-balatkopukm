<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\User;

class MaterialAccessService
{
    /**
     * Check if a student can access materials for a class
     *
     * Logic:
     * - If today's attendance session exists for this class:
     *   - If student submitted attendance (submitted_at not null): return true
     *   - If student has NOT submitted: return false (locked, regardless of deadline)
     * - If no session today: return true (materials available)
     */
    public function canAccessMaterial(User $peserta, Kelas $kelas): bool
    {
        // Check if student is enrolled
        $enrollment = $peserta->enrollments()
            ->where('kelas_id', $kelas->id)
            ->exists();

        if (! $enrollment) {
            return false;
        }

        // Get today's attendance session for this class
        $todayAttendance = Absensi::where('kelas_id', $kelas->id)
            ->whereDate('mulai', today())
            ->first();

        // No attendance session today - allow access
        if (! $todayAttendance) {
            return true;
        }

        // Check if student submitted attendance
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

        // Deadline passed without submission
        return [
            'can_access' => false,
            'reason' => 'Jendela presensi telah ditutup. Anda terlambat melakukan presensi. Silakan hubungi admin atau mentor agar presensi dibuka khusus untuk Anda.',
            'status' => 'deadline_passed',
        ];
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
        // Check if student is enrolled
        $enrollment = $peserta->enrollments()
            ->where('kelas_id', $kelas->id)
            ->exists();

        if (! $enrollment) {
            return false;
        }

        // Get material's pertemuan
        $materiPertemuan = $materi->pertemuan ?? 1;

        // Check if student has submitted attendance for this pertemuan or higher
        $hasSubmitted = AbsensiDetail::whereHas('absensi', function ($query) use ($kelas, $materiPertemuan) {
            $query->where('kelas_id', $kelas->id)
                ->where('pertemuan', '>=', $materiPertemuan);
        })
            ->where('peserta_id', $peserta->id)
            ->whereNotNull('submitted_at')
            ->exists();

        return $hasSubmitted;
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
}
