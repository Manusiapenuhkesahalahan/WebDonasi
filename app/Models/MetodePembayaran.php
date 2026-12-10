<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';

    protected $fillable = [
        'jenis', 'nama', 'nomor', 'atas_nama', 'gambar_qris', 'petunjuk', 'aktif', 'urutan',
    ];

    protected $casts = ['aktif' => 'boolean'];

    public const JENIS = [
        'bank'    => 'Transfer Bank',
        'ewallet' => 'E-Wallet',
        'qris'    => 'QRIS',
    ];

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function getIkonAttribute(): string
    {
        return ['bank' => 'bi-bank', 'ewallet' => 'bi-phone', 'qris' => 'bi-qr-code-scan'][$this->jenis] ?? 'bi-credit-card';
    }

    public function getGambarQrisUrlAttribute(): ?string
    {
        return $this->gambar_qris ? asset('storage/'.$this->gambar_qris) : null;
    }

    /** Hanya metode aktif yang datanya lengkap (QRIS wajib ada gambar, lainnya wajib ada nomor). */
    public function scopeTersedia($query)
    {
        return $query->where('aktif', true)
            ->where(function ($w) {
                $w->where(fn ($x) => $x->where('jenis', 'qris')->whereNotNull('gambar_qris'))
                  ->orWhere(fn ($x) => $x->where('jenis', '!=', 'qris')->whereNotNull('nomor'));
            })
            ->orderBy('urutan')
            ->orderBy('id');
    }

    /** Bentuk data untuk tampilan donatur & API. */
    public function toPublik(): array
    {
        return [
            'id'        => $this->id,
            'jenis'     => $this->jenis,
            'nama'      => $this->nama,
            'nomor'     => $this->nomor,
            'atas_nama' => $this->atas_nama,
            'gambar'    => $this->gambar_qris_url,
            'petunjuk'  => $this->petunjuk,
        ];
    }
}
