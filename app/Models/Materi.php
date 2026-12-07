<?php

namespace App\Models;

use App\Models\Concerns\HasMediaPreview;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materi extends Model
{
    use HasFactory;
    use HasMediaPreview;

    protected $table = 'materis';

    protected $fillable = [
        'kelas_id',
        'created_by',
        'judul',
        'isi',
        'pertemuan',
        'tipe',
        'file',
        'url',
        'urutan',
    ];

    public function formattedIsiHtml(): string
    {
        return $this->formattedMediaTextHtml();
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(MaterialAccessLog::class);
    }

    public function diskusiKomentars(): HasMany
    {
        return $this->hasMany(DiskusiKomentar::class, 'materi_id')->oldest();
    }
}
