<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialAccessLog extends Model
{
    protected $fillable = [
        'peserta_id',
        'kelas_id',
        'materi_id',
        'viewed_at',
        'downloaded_at',
        'last_accessed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
        'downloaded_at' => 'datetime',
        'last_accessed_at' => 'datetime',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class);
    }
}
