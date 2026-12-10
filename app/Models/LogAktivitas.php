<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = ['waktu' => 'datetime'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    /** Catat aktivitas pengguna yang sedang login. */
    public static function catat(string $aktivitas, string $modul, ?string $keterangan = null): void
    {
        if (!auth()->check()) {
            return;
        }

        static::create([
            'pengguna_id' => auth()->id(),
            'aktivitas'   => $aktivitas,
            'modul'       => $modul,
            'keterangan'  => $keterangan,
        ]);
    }
}
