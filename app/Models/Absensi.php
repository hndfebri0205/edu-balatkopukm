<?php

namespace App\Models;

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
     * Check if attendance window is still open
     */
    public function isOpen(): bool
    {
        $now = now();

        // Check if current time is within mulai and selesai window
        if ($this->mulai && $this->selesai) {
            if (! $now->isBetween($this->mulai, $this->selesai)) {
                return false;
            }
        }

        // Check if current time has passed the deadline time
        if ($this->deadline) {
            $currentTime = $now->format('H:i:s');
            if ($currentTime > $this->deadline) {
                return false;
            }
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
