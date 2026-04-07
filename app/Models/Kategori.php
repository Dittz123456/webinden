<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $fillable = [
        'nama',
        'slug',
    ];

    public function galeries(): HasMany
    {
        return $this->hasMany(Galery::class, 'kategori_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'kategori_id');
    }
}
