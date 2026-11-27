<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'avatar', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function pelatih(): HasOne
    {
        return $this->hasOne(Pelatih::class);
    }

    public function anakSiswa()
    {
        return $this->belongsToMany(Siswa::class, 'orang_tua_siswa')
            ->withPivot('hubungan')
            ->withTimestamps();
    }

    public function presensiCreated(): HasMany
    {
        return $this->hasMany(Presensi::class, 'created_by');
    }

    public function informasiCreated(): HasMany
    {
        return $this->hasMany(Informasi::class, 'created_by');
    }

    public function prestasiCreated(): HasMany
    {
        return $this->hasMany(Prestasi::class, 'created_by');
    }

    public function pertandinganCreated(): HasMany
    {
        return $this->hasMany(Pertandingan::class, 'created_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPelatih(): bool
    {
        return $this->role === 'pelatih';
    }

    public function isOrangTua(): bool
    {
        return $this->role === 'orang_tua';
    }
}
