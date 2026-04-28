<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\MaterialAccessLog;
use App\Models\User;

class MaterialAccessService
{
    /**
     * Check if a student can access materials for a class
     *
     * Logic:
     * - If today's attendance session exists for this class:
     *   - If deadline has passed: return true (materials available for all)
     *   - If deadline not passed: check if student submitted attendance
     *     - If submitted: return true
     *     - If not submitted: return false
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

        // Check if deadline has passed
        if (! $todayAttendance->isOpen()) {
            // Deadline passed - allow access for all enrolled students
            return true;
        }

        // Deadline not passed - check if student submitted attendance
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
            'can_access' => true,
            'reason' => 'Jendela presensi telah ditutup. Materi tersedia untuk semua peserta.',
            'status' => 'deadline_passed',
        ];
    }

    /**
     * Log material access for audit trail
     */
    public function logAccess(User $peserta, ?int $materiId, int $kelasId): void
    {
        if (! $materiId) {
            return;
        }

        MaterialAccessLog::create([
            'peserta_id' => $peserta->id,
            'materi_id' => $materiId,
            'kelas_id' => $kelasId,
            'accessed_at' => now(),
        ]);
    }
}
