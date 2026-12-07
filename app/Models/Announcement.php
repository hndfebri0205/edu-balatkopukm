<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by',
        'judul',
        'isi',
        'image_path',
        'target',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function isPdf(): bool
    {
        if (! $this->image_path) {
            return false;
        }

        return strtolower(pathinfo($this->image_path, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function isImage(): bool
    {
        if (! $this->image_path) {
            return false;
        }

        $ext = strtolower(pathinfo($this->image_path, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true);
    }

    public function fileName(): string
    {
        return basename($this->image_path ?? '');
    }

    public function fileExtension(): string
    {
        return strtoupper(pathinfo($this->image_path ?? '', PATHINFO_EXTENSION));
    }

    public function fileSizeFormatted(): ?string
    {
        try {
            if (! $this->image_path || ! Storage::disk('public')->exists($this->image_path)) {
                return null;
            }

            $bytes = Storage::disk('public')->size($this->image_path);
            if ($bytes < 1024) {
                return $bytes . ' B';
            }

            if ($bytes < 1048576) {
                return round($bytes / 1024, 1) . ' KB';
            }

            return round($bytes / 1048576, 1) . ' MB';
        } catch (\Throwable) {
            return null;
        }
    }

    public function fileTypeLabel(): string
    {
        if ($this->isPdf()) {
            return 'Dokumen PDF';
        }

        if ($this->isImage()) {
            return 'Gambar ' . ($this->fileExtension() ?: 'Visual');
        }

        return 'Berkas ' . ($this->fileExtension() ?: 'Dokumen');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function targetedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'announcement_user')->withTimestamps();
    }

    public function reads(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'announcement_reads')
            ->withPivot('read_at');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $visibleQuery) use ($user): void {
            $visibleQuery->whereHas('targetedUsers', function (Builder $targetedQuery) use ($user): void {
                $targetedQuery->where('users.id', $user->id);
            })->orWhere(function (Builder $publicQuery) use ($user): void {
                $publicQuery->whereDoesntHave('targetedUsers')
                    ->whereIn('target', ['all', $user->role]);
            });
        });
    }

    public function scopeForInbox(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->visibleTo($user);
    }

    public function scopeUnreadBy(Builder $query, User $user): Builder
    {
        return $query->forInbox($user)
            ->whereDoesntHave('reads', function (Builder $readQuery) use ($user): void {
                $readQuery->where('users.id', $user->id);
            });
    }

    public function markAsReadBy(User $user): void
    {
        $this->reads()->syncWithoutDetaching([
            $user->id => ['read_at' => now()],
        ]);
    }

    public static function markAllAsReadFor(User $user): void
    {
        $unreadIds = static::unreadBy($user)->pluck('id');

        if ($unreadIds->isEmpty()) {
            return;
        }

        $now = now();
        $records = $unreadIds
            ->map(fn (int $announcementId): array => [
                'announcement_id' => $announcementId,
                'user_id' => $user->id,
                'read_at' => $now,
            ])
            ->all();

        DB::table('announcement_reads')->insertOrIgnore($records);
    }
}
