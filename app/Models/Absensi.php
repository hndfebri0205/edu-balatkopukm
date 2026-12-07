<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensis';

    protected $fillable = [
        'kelas_id',
        'created_by',
        'pertemuan',
        'deskripsi',
        'mulai',
        'selesai',
        'status',
        'deadline',
    ];

    protected $casts = [
        'mulai' => 'datetime',
        'selesai' => 'datetime',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(AbsensiDetail::class);
    }

    /**
     * Get students who submitted attendance
     */
    public function submittedStudents(): HasMany
    {
        return $this->details()->whereNotNull('submitted_at');
    }

    /**
     * Check whether the configured deadline time has passed.
     */
    public function hasPassedDeadline(?CarbonInterface $at = null): bool
    {
        if (! $this->deadline) {
            return false;
        }

        $at ??= now();

        if (! $this->selesai) {
            return $at->format('H:i:s') > $this->deadline;
        }

        $deadlineAt = $this->selesai->copy()->setTimeFromTimeString((string) $this->deadline);

        if ($this->mulai && $deadlineAt->gt($this->selesai)) {
            $mulaiDeadline = $this->mulai->copy()->setTimeFromTimeString((string) $this->deadline);

            if ($mulaiDeadline->gte($this->mulai) && $mulaiDeadline->lte($this->selesai)) {
                $deadlineAt = $mulaiDeadline;
            }
        }

        return $at->gt($deadlineAt);
    }

    /**
     * Check if attendance window is still open
     */
    public function isOpen(): bool
    {
        if ($this->status && $this->status !== 'aktif') {
            return false;
        }

        $now = now();

        // Check if current time is within mulai and selesai window
        if ($this->mulai && $this->selesai) {
            if (! $now->isBetween($this->mulai, $this->selesai)) {
                return false;
            }
        }

        if ($this->hasPassedDeadline($now)) {
            return false;
        }

        return true;
    }

    /**
     * Get time remaining until deadline
     */
    public function getTimeRemaining(): ?\DateInterval
    {
        if (! $this->isOpen()) {
            return null;
        }

        $now = now();

        if ($this->selesai) {
            return $now->diff($this->selesai);
        }

        return null;
    }
}
