<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiDetail extends Model
{
    use HasFactory;

    protected $table = 'absensi_details';

    protected $fillable = [
        'absensi_id',
        'peserta_id',
        'submitted_at',
        'image_proof',
        'status',
        'submitted_by',
        'notes',
        'is_unlocked',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'image_proof' => 'boolean',
        'is_unlocked' => 'boolean',
    ];

    public function absensi(): BelongsTo
    {
        return $this->belongsTo(Absensi::class);
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * Scope: Get only approved attendance records
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: Get only rejected attendance records
     */
    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope: Get only pending attendance records
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if attendance was submitted on time
     */
    public function isSubmittedOnTime(): bool
    {
        if (! $this->submitted_at) {
            return false;
        }

        $deadline = $this->absensi->deadline;
        $submittedTime = $this->submitted_at->format('H:i:s');

        return $submittedTime <= $deadline;
    }

    /**
     * Check if student can still submit attendance
     */
    public function canSubmitAttendance(): bool
    {
        // Already submitted
        if ($this->submitted_at) {
            return false;
        }

        // Check if explicitly unlocked
        if ($this->is_unlocked) {
            return true;
        }

        // Check if within deadline time
        $deadline = $this->absensi->deadline;
        $currentTime = now()->format('H:i:s');

        return $currentTime <= $deadline;
    }
}
