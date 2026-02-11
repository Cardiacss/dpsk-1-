<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TUnitMitra;
use App\Models\TPeserta;
use App\Models\Otorisasi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\TKeluarga;
use App\Models\TFaktorNilai;



class CetakController extends Controller
{
    public function cetakPenawaran(Request $request, $idanggota)
    {
        $tipe = $request->tipe_pensiun;
        $jenisManfaat = $request->jenis_manfaat;

        // ================= PILIH VIEW =================
        $view = match ($tipe) {
            'normal'      => 'ADMIN.penawaran.normal',
            'cepat'       => 'ADMIN.penawaran.cepat',
            'tunda'       => 'ADMIN.penawaran.tunda',
            'meninggal'   => 'ADMIN.penawaran.meninggal',
            'disabilitas' => 'ADMIN.penawaran.disabilitas',
            default       => 'ADMIN.penawaran.refund',
        };

        $data = $request->all();
        $data['jenis_manfaat'] = $jenisManfaat;

        return Pdf::loadView($view, $data)
            ->setPaper('A4', 'portrait')
            ->stream('SK-Pensiun.pdf');
    }
    public function cetakPembuatanSK(Request $r)
    {
        // Data masuk dari URLSearchParams + nilai manfaat
        $data = [
            'idanggota' => $r->idanggota,
            'tmtpensiun' => $r->tmtpensiun,
            'dodt' => $r->dodt,
            'batasmanfaatbulanan' => $r->batasmanfaatbulanan,

            // Tambahan modal
            'sk_permohonan' => $r->sk_permohonan,
            'sk_tgl_pengantar' => $r->sk_tgl_pengantar,
            'sk_nomor_pengantar' => $r->sk_nomor_pengantar,
            'sk_tanggal' => $r->sk_tanggal,
            'sk_nomor' => $r->sk_nomor,

            // Tambahan manfaat dari hidden input
            'mp' => $r->mp,
            'manfaat100' => $r->manfaat100,
            'manfaat80' => $r->manfaat80,
            'manfaat20' => $r->manfaat20,
        ];

        // Render view ke PDF
        $pdf = PDF::loadView('ADMIN.pembuatan_sk', $data)
            ->setPaper('A4', 'portrait');

         return $pdf->stream('SK-Pensiun.pdf');
    }
    private function ambilFNSS($peserta)
    {
        $umur = now()->diff(new \DateTime($peserta->tgllahir))->y;
        $pk = strtoupper($peserta->pkerjaanakhir);

        $faktor = TFaktorNilai::where('umur', '<=', $umur)
            ->where('statuskerja', $pk)
            ->orderBy('umur', 'desc')
            ->first();

        if (!$faktor) return 1;

        $jk = $peserta->jeniskelamin;
        $kawin = $peserta->statusnikah;

        if ($jk == 'Pria' && $kawin == 'Kawin') return $faktor->fns_s_pria_kawin;
        if ($jk == 'Wanita' && $kawin == 'Kawin') return $faktor->fns_s_wanita_kawin;
        if ($jk == 'Pria' && $kawin == 'Belum Kawin') return $faktor->fns_s_pria_lajang;
        if ($jk == 'Wanita' && $kawin == 'Belum Kawin') return $faktor->fns_s_wanita_lajang;

        return 1;
    }
    public function cetakSK(Request $request)
    {
        $peserta = TPeserta::findOrFail($request->idanggota);
        $fnss = $this->ambilFNSS($peserta);

        // 🔥 Ambil penandatangan PRIORITAS
        $penandatangan = Otorisasi::whereIn('jabatan', ['Direktur', 'Direktur Utama'])
            ->orderByRaw("FIELD(jabatan, 'Direktur', 'Direktur Utama')")
            ->first();

        $ttdBase64 = null;

        if ($penandatangan && $penandatangan->file_ttd) {
            $file = basename($penandatangan->file_ttd);
            $path = public_path('uploads/ttd/' . $file);

            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $ttdBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        }

        // Template
        $template = match ($request->jenis_manfaat) {
            'Sekaligus' => 'ADMIN.surat.sk_jandud_sekaligus',
            'Sekaligus_Sebagian' => 'ADMIN.surat.sk_jandud_sekaligus_sebagian',
            'Bulanan' => 'ADMIN.surat.sk_jandud_bulanan',
            default => 'ADMIN.surat.sk_default',
        };

        $data = [
            // PESERTA
            'nama_peserta' => $peserta->nama,
            'jabatan_peserta' => $peserta->pkerjaanakhir,
            'unit_kerja' => $peserta->unitkerja,
            'fnss' => number_format($fnss, 3, ',', '.'),

            // SURAT
            'nomor_surat' => $request->nomor_surat,
            'bulan_tahun_surat' => trim(($request->bulan_surat ?? '') . ' ' . ($request->tahun_surat ?? '')),
            'kota_surat' => 'Salatiga',

            // HITUNGAN
            'mp_bulanan' => number_format((int)$request->mp, 0, ',', '.'),
            'hasil_100' => number_format((int)$request->manfaat100, 0, ',', '.'),
            'hasil_80' => number_format((int)$request->manfaat80, 0, ',', '.'),
            'hasil_20' => number_format((int)$request->manfaat20, 0, ',', '.'),

            // 🔥 PENANDATANGAN (SATU SUMBER)
            'nama_penandatangan' => $penandatangan->nama ?? '',
            'jabatan_penandatangan' => $penandatangan->jabatan ?? '',
            'ttd_penandatangan' => $ttdBase64,
        ];

        $pdf = Pdf::loadView($template, $data)
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('SK-Pensiun.pdf');
    }
public function store(Request $request)
{
    $request->validate([
        'jabatan'   => 'required|array',
        'nama'      => 'required|array',
        'jabatan.*' => 'required|string',
        'nama.*'    => 'required|string',
    ]);

    foreach ($request->jabatan as $index => $jabatan) {

        // 🔒 Guard wajib (INI PENTING)
        if (
            empty($jabatan) ||
            $jabatan === '__new__' ||
            !isset($request->nama[$index])
        ) {
            continue;
        }

        Otorisasi::updateOrCreate(
            ['jabatan' => trim($jabatan)],
            ['nama' => trim($request->nama[$index])]
        );
    }

    return redirect()
        ->route('admin.otorisasi')
        ->with('success', 'Otorisasi berhasil disimpan.');
}
   public function index()
{
    $listJabatan = Otorisasi::select('jabatan')->distinct()->pluck('jabatan');
    $otorisasi   = Otorisasi::all()->keyBy('jabatan');

    return view('ADMIN.otorisasi', compact('listJabatan', 'otorisasi'));
}
}
