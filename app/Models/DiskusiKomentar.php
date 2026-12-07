<?php

namespace App\Models;

use App\Models\Concerns\HasMediaPreview;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiskusiKomentar extends Model
{
    use HasFactory;

    protected $table = 'diskusi_komentars';

    protected $fillable = [
        'kelas_id',
        'materi_id',
        'user_id',
        'parent_id',
        'komentar',
    ];

    public function formattedKomentarHtml(): string
    {
        return HasMediaPreview::linkifyText((string) ($this->komentar ?? ''));
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->oldest();
    }
}
