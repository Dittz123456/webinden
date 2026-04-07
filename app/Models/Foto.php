<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Foto extends Model
{
    protected $fillable = [
        'judul',
        'gambar',
        'deskripsi',
        'galeri_id',
    ];

    /**
     * Relasi ke tabel galeries
     */
    public function galeri(): BelongsTo
    {
        return $this->belongsTo(Galery::class, 'galeri_id');
    }
}
