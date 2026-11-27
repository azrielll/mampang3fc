<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelompokUsia extends Model
{
    protected $table = 'kelompok_usia';

    protected $fillable = [
        'nama',
        'keterangan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }

    public function pelatih(): HasMany
    {
        return $this->hasMany(Pelatih::class);
    }

    public function jadwalLatihan(): HasMany
    {
        return $this->hasMany(JadwalLatihan::class);
    }
}
