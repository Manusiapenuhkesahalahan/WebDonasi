<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = ['peran_id', 'nama', 'email', 'password', 'no_telepon'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function peran()
    {
        return $this->belongsTo(PeranRole::class, 'peran_id');
    }

    public function isAdmin(): bool
    {
        return $this->peran?->nama_peran === 'admin';
    }
}
