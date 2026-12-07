<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'quizzes';

    protected $fillable = [
        'kelas_id',
        'created_by',
        'judul',
        'deskripsi',
        'tipe',
        'url',
        'waktu_pengerjaan',
        'nilai_maksimal',
        'random_soal',
        'auto_grade',
        'mulai',
        'selesai',
        'status',
    ];

    protected $casts = [
        'mulai' => 'datetime',
        'selesai' => 'datetime',
        'random_soal' => 'boolean',
        'auto_grade' => 'boolean',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(QuizSubmission::class);
    }

    public function getQuizUrlAttribute(): ?string
    {
        if (! empty($this->attributes['url'])) {
            return $this->attributes['url'];
        }

        if (! empty($this->deskripsi) && preg_match('/https?:\/\/[^\s<"\']+/i', $this->deskripsi, $matches)) {
            $cleaned = rtrim($matches[0], '.,;:!?)');

            return $cleaned !== '' ? $cleaned : null;
        }

        return null;
    }
}
