<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'kategori_id',
        'deskripsi',
        'lokasi',
        'foto',
        'status',
        'tanggal',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Siswa::class, 'user_id');
    }

    public function kategoriRef(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function aspirasis(): HasMany
    {
        return $this->hasMany(Aspirasi::class);
    }

    public function getKategoriLabelAttribute(): string
    {
        return (string) ($this->getRelationValue('kategoriRef')?->nama ?? '');
    }
}
