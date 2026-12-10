<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kampanye extends Model
{
    protected $table = 'kampanye';

    protected $fillable = [
        'pengguna_id', 'judul', 'deskripsi', 'gambar', 'target_dana',
        'tanggal_mulai', 'tanggal_selesai', 'status',
    ];

    protected $appends = ['gambar_url'];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'target_dana'     => 'decimal:2',
    ];

    /** URL gambar kampanye (null jika belum ada). */
    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset('storage/'.$this->gambar) : null;
    }

    /** Tambahkan atribut `terkumpul` & `tersalurkan` (hemat query untuk daftar). */
    public function scopeDenganTotal($query)
    {
        return $query->withSum(
            ['donasi as terkumpul' => fn ($q) => $q->where('status_verifikasi', 'terverifikasi')],
            'nominal'
        )->withSum('penyaluran as tersalurkan', 'nominal');
    }

    /** Kampanye aktif yang dananya sudah >= 80% target. */
    public function scopeHampirTercapai($query)
    {
        return $query->where('status', 'aktif')->whereRaw(
            "(select coalesce(sum(nominal),0) from donasi where donasi.kampanye_id = kampanye.id and donasi.status_verifikasi = 'terverifikasi') >= kampanye.target_dana * 0.8"
        );
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function donasi()
    {
        return $this->hasMany(Donasi::class, 'kampanye_id');
    }

    public function penyaluran()
    {
        return $this->hasMany(Penyaluran::class, 'kampanye_id');
    }

    /** Total donasi yang sudah diverifikasi admin. */
    public function danaTerkumpul(): float
    {
        return (float) $this->donasi()->where('status_verifikasi', 'terverifikasi')->sum('nominal');
    }

    /** Total dana yang sudah disalurkan. */
    public function danaTersalurkan(): float
    {
        return (float) $this->penyaluran()->sum('nominal');
    }

    public function sisaDana(): float
    {
        return $this->danaTerkumpul() - $this->danaTersalurkan();
    }

    /** Persentase pencapaian target (0-100). */
    public function persentase(?float $terkumpul = null): int
    {
        $terkumpul ??= $this->danaTerkumpul();
        $target = (float) $this->target_dana;

        return $target > 0 ? (int) min(100, round($terkumpul / $target * 100)) : 0;
    }

    /** Sisa hari kampanye (0 jika sudah lewat). */
    public function sisaHari(): int
    {
        $selisih = now()->startOfDay()->diffInDays($this->tanggal_selesai->copy()->startOfDay(), false);

        return (int) max(0, ceil($selisih));
    }
}
