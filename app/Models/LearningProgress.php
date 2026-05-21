<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningProgress extends Model
{
    protected $table = 'learning_progress';

    protected $fillable = [
        'peserta_id',
        'kelas_id',
        'attendance_completed_at',
        'pretest_completed_at',
        'material_completed_at',
        'posttest_completed_at',
        'evaluation_submitted_at',
    ];

    protected $casts = [
        'attendance_completed_at' => 'datetime',
        'pretest_completed_at' => 'datetime',
        'material_completed_at' => 'datetime',
        'posttest_completed_at' => 'datetime',
        'evaluation_submitted_at' => 'datetime',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }
}
