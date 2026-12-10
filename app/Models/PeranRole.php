<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeranRole extends Model
{
    protected $table = 'peran_roles';

    protected $fillable = ['nama_peran', 'deskripsi'];

    public function pengguna()
    {
        return $this->hasMany(User::class, 'peran_id');
    }
}
