<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pertandingan extends Model
{
    protected $table = 'pertandingan';

    protected $fillable = [
        'tanggal',
        'waktu',
        'lawan',
        'lokasi',
        'jenis',
        'status',
        'skor_mampang3',
        'skor_lawan',
        'hasil',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    public function scopeTerjadwal($query)
    {
        return $query->where('status', 'terjadwal');
    }
}
