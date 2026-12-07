<?php

namespace App\Models;

use App\Models\Concerns\HasMediaPreview;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Tugas extends Model
{
    use HasFactory;
    use HasMediaPreview;

    protected $table = 'tugas';

    protected $fillable = [
        'kelas_id',
        'created_by',
        'judul',
        'deskripsi',
        'file_soal',
        'url',
        'deadline',
        'nilai_maksimal',
        'status',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function nilais(): HasMany
    {
        return $this->hasMany(Nilai::class, 'jenis', 'id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(TugasSubmission::class);
    }

    public static function storeQuestionFile(?UploadedFile $file, ?string $existingPath = null): ?string
    {
        if (! $file) {
            return $existingPath;
        }

        static::deleteQuestionFile($existingPath);

        return $file->store('tugas_files', 'public');
    }

    public static function deleteQuestionFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    protected function mediaFileColumn(): string
    {
        return 'file_soal';
    }

    protected function mediaTextColumn(): string
    {
        return 'deskripsi';
    }

    public function formattedDeskripsiHtml(): string
    {
        return $this->formattedMediaTextHtml();
    }

    /**
     * Build inline preview metadata and text excerpt for file_soal.
     *
     * @return array{url: string, name: string, ext: string, size: ?string, kind: string, text: ?string}|null
     */
    public function questionFilePreview(): ?array
    {
        return $this->mediaFilePreview();
    }
}
