<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable // implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'username',
        'foto_profil',
        'instansi',
        'no_hp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function mentoredClasses(): HasMany
    {
        return $this->hasMany(Kelas::class, 'mentor_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(KelasEnrollment::class, 'peserta_id');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function readAnnouncements(): BelongsToMany
    {
        return $this->belongsToMany(Announcement::class, 'announcement_reads')
            ->withPivot('read_at');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class, 'peserta_id');
    }

    public function absensiDetails(): HasMany
    {
        return $this->hasMany(AbsensiDetail::class, 'peserta_id');
    }

    public function learningProgresses(): HasMany
    {
        return $this->hasMany(LearningProgress::class, 'peserta_id');
    }

    public function materialAccessLogs(): HasMany
    {
        return $this->hasMany(MaterialAccessLog::class, 'peserta_id');
    }

    public function diskusiKomentars(): HasMany
    {
        return $this->hasMany(DiskusiKomentar::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    public function canActAsMentor(): bool
    {
        return $this->isMentor() || $this->isAdmin();
    }
}
