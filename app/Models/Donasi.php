<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $table = 'donasi';

    protected $guarded = [];

    protected $casts = [
        'tanggal_donasi'     => 'date',
        'tanggal_verifikasi' => 'date',
        'nominal'            => 'decimal:2',
    ];

    public function kampanye()
    {
        return $this->belongsTo(Kampanye::class, 'kampanye_id');
    }

    public function donatur()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /** Kode referensi tampilan, contoh: DON-2612-084 */
    public function getKodeAttribute(): string
    {
        return 'DON-'.($this->created_at?->format('ym') ?? '0000').'-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    /** Donasi manual yang menunggu pemeriksaan admin (bukan pembayaran otomatis). */
    public function scopePerluDiperiksa($query)
    {
        return $query->where('status_verifikasi', 'menunggu')->whereNull('order_id');
    }

    /** True jika dibayar lewat Midtrans (diverifikasi sistem, bukan admin). */
    public function getOtomatisAttribute(): bool
    {
        return !empty($this->order_id);
    }

    /** Nama donatur yang disamarkan untuk tampilan publik: "Budi D." */
    public function getNamaSamaranAttribute(): string
    {
        $bagian = preg_split('/\s+/', trim($this->donatur->nama ?? 'Donatur'));
        $hasil  = $bagian[0];

        if (isset($bagian[1])) {
            $hasil .= ' '.mb_strtoupper(mb_substr($bagian[1], 0, 1)).'.';
        }

        return $hasil;
    }
}
