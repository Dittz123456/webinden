<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galery extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'status',
        'kategori_id',
        'post_id',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'galeri_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
