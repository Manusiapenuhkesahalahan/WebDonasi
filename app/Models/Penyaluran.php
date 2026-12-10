<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyaluran extends Model
{
    protected $table = 'penyaluran';

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    /** Kode referensi tampilan, contoh: PEN-2612-019 */
    public function getKodeAttribute(): string
    {
        return 'PEN-'.($this->created_at?->format('ym') ?? '0000').'-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    public function kampanye()
    {
        return $this->belongsTo(Kampanye::class, 'kampanye_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
