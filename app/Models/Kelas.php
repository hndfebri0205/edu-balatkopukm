<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Kelas extends Model
{
    use HasFactory;

    public const DEFAULT_LEARNING_FLOW = [
        'attendance' => true,
        'pretest' => true,
        'materials' => true,
        'discussion' => true,
        'posttest' => true,
        'evaluation' => true,
    ];

    protected static function booted(): void
    {
        static::creating(function (Kelas $kelas): void {
            if (! $kelas->kode_kelas) {
                $kelas->kode_kelas = self::generateKodeKelas();
            }
        });
    }

    protected $table = 'kelas';

    protected $fillable = [
        'program_id',
        'nama',
        'kode_kelas',
        'deskripsi',
        'learning_flow',
        'jadwal_hari',
        'jadwal_jam',
        'mentor_id',
        'mulai',
        'selesai',
        'kapasitas',
        'peserta_terdaftar',
        'status',
    ];

    protected $casts = [
        'learning_flow' => 'array',
        'mulai' => 'datetime',
        'selesai' => 'datetime',
    ];

    public function flowConfig(): array
    {
        $flowConfig = array_replace(self::DEFAULT_LEARNING_FLOW, $this->learning_flow ?? []);

        return array_map(static fn ($value): bool => (bool) $value, $flowConfig);
    }

    public function requiresAttendance(): bool
    {
        return (bool) $this->flowConfig()['attendance'];
    }

    public function requiresPretest(): bool
    {
        return (bool) $this->flowConfig()['pretest'];
    }

    public function requiresMaterials(): bool
    {
        return (bool) $this->flowConfig()['materials'];
    }

    public function requiresDiscussion(): bool
    {
        return (bool) $this->flowConfig()['discussion'];
    }

    public function requiresPosttest(): bool
    {
        return (bool) $this->flowConfig()['posttest'];
    }

    public function requiresEvaluation(): bool
    {
        return (bool) $this->flowConfig()['evaluation'];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function getJadwalHariLabelAttribute(): ?string
    {
        if (! $this->jadwal_hari) {
            return null;
        }

        return match ($this->jadwal_hari) {
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            'minggu' => 'Minggu',
            default => Str::headline($this->jadwal_hari),
        };
    }

    public function getJadwalJamLabelAttribute(): ?string
    {
        if (! $this->jadwal_jam) {
            return null;
        }

        return Carbon::parse($this->jadwal_jam)->format('H:i');
    }

    public function materis(): HasMany
    {
        return $this->hasMany(Materi::class);
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function learningProgresses(): HasMany
    {
        return $this->hasMany(LearningProgress::class);
    }

    public function materialAccessLogs(): HasMany
    {
        return $this->hasMany(MaterialAccessLog::class);
    }

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(KelasEnrollment::class);
    }

    public function peserta(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'kelas_enrollments', 'kelas_id', 'peserta_id')
            ->withTimestamps();
    }

    public static function generateKodeKelas(): string
    {
        do {
            $kodeKelas = Str::upper(Str::random(8));
        } while (self::where('kode_kelas', $kodeKelas)->exists());

        return $kodeKelas;
    }
}
