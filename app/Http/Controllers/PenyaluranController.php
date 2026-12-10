<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use App\Models\LogAktivitas;
use App\Models\Penyaluran;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class PenyaluranController extends Controller
{
    public function index()
    {
        $terkumpul   = (float) Donasi::where('status_verifikasi', 'terverifikasi')->sum('nominal');
        $tersalurkan = (float) Penyaluran::sum('nominal');
        $bulanIni    = Penyaluran::where('tanggal', '>=', now()->startOfMonth()->toDateString());

        return view('admin.penyaluran.index', [
            'data' => Penyaluran::with('kampanye')->latest('tanggal')->latest('id')->paginate(10),
            'stat' => [
                'saldo'       => $terkumpul - $tersalurkan,
                'kampanye'    => Kampanye::count(),
                'tersalurkan' => $tersalurkan,
                'rasio'       => $terkumpul > 0 ? round($tersalurkan / $terkumpul * 100, 1) : 0,
                'bulanIni'    => (float) (clone $bulanIni)->sum('nominal'),
                'dokumen'     => (clone $bulanIni)->count(),
            ],
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.penyaluran.create', [
            'kampanye' => Kampanye::denganTotal()->orderBy('judul')->get(),
            'dipilih'  => $request->integer('kampanye'),
        ]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'kampanye_id'      => 'required|exists:kampanye,id',
            'nominal'          => 'required|numeric|min:1',
            'tanggal'          => 'required|date',
            'penerima_manfaat' => 'required|max:150',
            'keterangan'       => 'nullable|string',
            'bukti_penyaluran' => 'required|image|max:2048',
        ]);

        $kampanye = Kampanye::findOrFail($v['kampanye_id']);

        if ($v['nominal'] > $kampanye->sisaDana()) {
            return back()->withInput()->withErrors([
                'nominal' => 'Nominal melebihi sisa dana kampanye (Rp '.number_format($kampanye->sisaDana(), 0, ',', '.').').',
            ]);
        }

        $v['bukti_penyaluran'] = $this->encodeGambarBase64($request->file('bukti_penyaluran'));
        $v['pengguna_id']      = auth()->id();

        Penyaluran::create($v);

        LogAktivitas::catat('Input penyaluran', 'Penyaluran',
            'Rp '.number_format($v['nominal'], 0, ',', '.')." untuk {$v['penerima_manfaat']} (kampanye #{$kampanye->id})");

        return redirect()->route('admin.penyaluran.index')->with('success', 'Penyaluran dana berhasil dicatat.');
    }

    /** Kompresi gambar ke JPEG maksimal 1000px dan ubah ke Base64 agar tersimpan permanen di TiDB Cloud. */
    private function encodeGambarBase64(UploadedFile $file): string
    {
        $raw = file_get_contents($file->getRealPath());

        if (function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring($raw);
            if ($src !== false) {
                $origW  = imagesx($src);
                $origH  = imagesy($src);
                $maxDim = 1000;

                if ($origW > $maxDim || $origH > $maxDim) {
                    $ratio = min($maxDim / $origW, $maxDim / $origH);
                    $newW  = max(1, (int) round($origW * $ratio));
                    $newH  = max(1, (int) round($origH * $ratio));
                } else {
                    $newW = $origW;
                    $newH = $origH;
                }

                $canvas = imagecreatetruecolor($newW, $newH);
                $white  = imagecolorallocate($canvas, 255, 255, 255);
                imagefilledrectangle($canvas, 0, 0, $newW, $newH, $white);
                imagecopyresampled($canvas, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

                ob_start();
                imagejpeg($canvas, null, 75);
                $jpeg = ob_get_clean();

                imagedestroy($src);
                imagedestroy($canvas);

                if ($jpeg !== false) {
                    return 'data:image/jpeg;base64,' . base64_encode($jpeg);
                }
            }
        }

        $mime = $file->getMimeType() ?: 'image/jpeg';
        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }
}
