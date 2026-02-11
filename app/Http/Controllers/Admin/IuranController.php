<?php

namespace App\Http\Controllers\Admin;

use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\TUnitMitra;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\TMitra;
use App\Models\TPeserta;
use App\Models\TAPensiun;
use Illuminate\Http\Request;
use App\Models\TIuranPeserta;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TFaktorNilai;
use App\Models\TKeluarga;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class IuranController extends Controller
{
    public function index()
    {
        $unitmitra = TUnitMitra::orderBy('nama_um')->paginate(20);

        return view('ADMIN.riwayatiuran', compact('unitmitra'));
    }
    public function getMitraByUnit($idunit)
    {
        $mitra = TMitra::where('idunit', $idunit)->get(['idmitra', 'nama_um']);
        return response()->json($mitra);
    }
    public function detail($idmitra)
    {
        // Ambil data mitra berdasarkan ID
        $mitra = TMitra::findOrFail($idmitra);

        // Ambil peserta berdasarkan ID mitra
        $peserta = TPeserta::where('idmitra', $idmitra)
            ->orderBy('nama', 'asc') // opsional, urutkan alfabet
            ->paginate(10);

        // Kirim ke view
        return view('ADMIN.daftarpesertariwayatiuran', compact('mitra', 'peserta'));
    }
    public function getIuranPeserta($idanggota, $tahun = null)
    {
        $query = TIuranPeserta::where('idanggota', $idanggota);

        if ($tahun) {
            $query->where('thn_iuran', $tahun);
        }

        $data = $query->orderBy('bln_iuran')->get([
            'id_iuran',
            'tglcatat',
            'tglsetor',
            'phdp',
            'ipk_num',
            'ip_num',
            'ipk_num0',
            'thn_iuran',
            'bln_iuran'
        ]);;

        return response()->json($data);
    }
    public function editCatat($idanggota, $id_iuran)
    {
        // Ambil iuran sekaligus relasi peserta dan mitra
        $iuran = TIuranPeserta::with('peserta.mitra')
            ->where('idanggota', $idanggota)
            ->where('id_iuran', $id_iuran)
            ->firstOrFail();

        $mitra = $iuran->peserta->mitra; // ini cara akses mitra
        return view('ADMIN.editcatat', compact('iuran', 'mitra'));
    }

    public function updateCatat(Request $request, $idanggota, $id_iuran)
    {
        // Validasi
        $request->validate([
            'tglsetor'   => 'nullable|date',
            'phdp'       => 'nullable|numeric',
            'ipk_num'    => 'nullable|numeric',
            'ip_num'     => 'nullable|numeric',
            'bln_iuran'  => 'required|integer|min:1|max:12',
            'thn_iuran'  => 'required|integer|min:2000|max:2100',
        ]);

        // Ambil record iuran berdasarkan idanggota + id_iuran
        $iuran = TIuranPeserta::where('idanggota', $idanggota)
            ->where('id_iuran', $id_iuran)
            ->firstOrFail();

        // Update semua field termasuk bulan & tahun
        $iuran->update([
            'tglsetor'   => $request->tglsetor,
            'phdp'       => $request->phdp,
            'ipk_num'    => $request->ipk_num,
            'ip_num'     => $request->ip_num,
            'bln_iuran'  => $request->bln_iuran,
            'thn_iuran'  => $request->thn_iuran,
        ]);

        // Redirect kembali
        return redirect("/editiuranpesertaadmin/{$idanggota}")
            ->with('success', 'Data iuran berhasil diperbarui.');
    }
    public function getPesertaByUnit($idunit)
    {
        // Ambil semua peserta berdasarkan idunit
        $peserta = TPeserta::where('idunit', $idunit)
            ->get(['idanggota', 'nopeserta', 'nama', 'idmitra']);

        // Kembalikan data JSON untuk digunakan di AJAX
        return response()->json($peserta);
    }
    public function simulasiIndex(Request $request)
{
    $query = TPeserta::query();

    // ❗ filter: hanya yang BUKAN pensiun
    $query->where('statuspeserta', '!=', 'PENSIUN');

    // Jika ada pencarian
    if ($request->has('search') && $request->search != '') {
        $query->where(function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->search . '%')
              ->orWhere('nopeserta', 'like', '%' . $request->search . '%');
        });
    }

    // Ambil hasil
    $peserta = $query
        ->orderBy('nama', 'asc')
        ->get(['idanggota', 'nopeserta', 'nama']);

    return view('ADMIN.simulasi', compact('peserta'));
}
    public function simulasiPesertaAktif($idanggota)
    {
        $peserta = TPeserta::findOrFail($idanggota);

        // Ambil data pensiun jika ada
        $pensiun = TAPensiun::where('idanggota', $idanggota)->first();

        return view('ADMIN.simulasipesertaaktif', compact('peserta', 'pensiun'));
    }
    private function toTahunBulan($value)
    {
        $tahun = floor($value);
        $bulan = round(($value - $tahun) * 12);

        return $tahun . " tahun " . $bulan . " bulan";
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
    private function round500($value)
    {
        return ceil($value / 500) * 500;
    }
    private function ambilFNSInterpolasi($peserta, $usiaPensiun)
    {
        $pk = strtoupper($peserta->pkerjaanakhir);

        $bawah = TFaktorNilai::where('umur', '<=', floor($usiaPensiun))
            ->where('statuskerja', $pk)
            ->orderBy('umur', 'desc')
            ->first();

        $atas = TFaktorNilai::where('umur', '>', floor($usiaPensiun))
            ->where('statuskerja', $pk)
            ->orderBy('umur', 'asc')
            ->first();

        if (!$bawah || !$atas) {
            return $bawah->fnsb ?? 1;
        }

        $u1 = $bawah->umur;
        $u2 = $atas->umur;

        $f1 = $bawah->fnsb;
        $f2 = $atas->fnsb;

        // interpolasi
        return $f1 + (($usiaPensiun - $u1) / ($u2 - $u1)) * ($f2 - $f1);
    }


    public function hitungSimulasi(Request $request)
    {
        $idanggota = $request->idanggota;

        // ------------------------
        // AMBIL DATA PESERTA
        // ------------------------
        $peserta = TPeserta::findOrFail($idanggota);
        $phdp = DB::table('t_iuranpeserta')->where('idanggota', $idanggota)->value('phdp') ?? 0;

        $tgllahir   = new \DateTime($peserta->tgllahir);
        $tgl_meninggal = new \DateTime($request->dodt);
        $tmtKerja   = new \DateTime($peserta->tmtkeja);
        $tmtPensiun = new \DateTime($request->tmtpensiun);

        // ------------------------
        // HITUNG USIA & MASA KERJA
        // ------------------------
        $diffMK = $tmtKerja->diff($tmtPensiun);
        $masaKerja = $diffMK->y + ($diffMK->m / 12);

        $diffUsiaSekarang = now()->diff($tgllahir);
        $usiaPeserta = $diffUsiaSekarang->y + ($diffUsiaSekarang->m / 12);

        $diffUsiaPensiun = $tmtPensiun->diff($tgllahir);
        $usiaPensiun = $diffUsiaPensiun->y + ($diffUsiaPensiun->m / 12);
        $keluarga = TKeluarga::where('idanggota', $idanggota)->get();
        $adaJandaDuda = false;
        foreach ($keluarga as $anggota) {
            if (($anggota->hubungan == 'Suami' || $anggota->hubungan == 'Istri') && $anggota->statushidup == 'Hidup') {
                $adaJandaDuda = true;
                break;
            }
        }
        $usiaMeninggal = $tgl_meninggal->diff($tgllahir);

        // ------------------------
        // USIA NORMAL BERDASARKAN PEKERJAAN
        // ------------------------
        $pk = strtolower($peserta->pkerjaanakhir);

        $usiaNormal = ($pk == 'guru') ? 60 : 56;
        $usiaCepat  = $usiaNormal - 10;

        // ------------------------
        // CEK JENIS PENSIUN
        // ------------------------

        // A. MENINGGAL
        if (!empty($request->dodt)) {
            // janda duda
            if ($adaJandaDuda) {
                // aktif
                if ($peserta->statuspeserta == 'AKTIF') {
                    $mp_jd = 0.60 * ($masaKerja * 0.021 * $phdp);

                    $fnss = $this->ambilFNSS($peserta);

                    return response()->json([
                        'tipe' => 'meninggal-aktif',
                        'masakerja' => $this->toTahunBulan($masaKerja),
                        'usiapensiun' => $this->toTahunBulan($usiaPensiun),
                        'statuspensiun' => 'Janda/Duda Aktif',
                        'mp' => $this->round500($mp_jd),
                        'batasmanfaatbulanan' => $request->batasmanfaatbulanan,
                        'jenis_kelamin' => $peserta->jeniskelamin,
                        'status_kawin' => $peserta->statusnikah,
                        'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
                        'fnss' => $fnss,
                        'manfaat' => [
                            'MP'   => $this->round500($mp_jd),
                            '100%' => $this->round500($fnss * $mp_jd * 12),
                            '80%'  => $this->round500(0.8 * $mp_jd),
                            '20%'  => $this->round500(0.2 * $fnss * $mp_jd * 12),
                        ]
                    ]);
                } else {
                    // jika tidak ada janda/duda pasif
                    $mp_jd = 0.60 * ($masaKerja * 0.021 * $phdp);

                    return response()->json([
                        'tipe' => 'meninggal',
                        'masakerja' => $this->toTahunBulan($masaKerja),
                        'usiapensiun' => $this->toTahunBulan($usiaPensiun),
                        'statuspensiun' => 'Janda/Duda Pasif',
                        'mp' => $this->round500($mp_jd),
                        'batasmanfaatbulanan' => $request->batasmanfaatbulanan,
                        'jenis_kelamin' => $peserta->jeniskelamin,
                        'status_kawin' => $peserta->statusnikah,
                        'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
                    ]);
                }
            } else {
                // anak aktif
                if ($peserta->statuspeserta == 'AKTIF') {
                    $mp_jd = 0.60 * ($masaKerja * 0.021 * $phdp);

                    $fnss = $this->ambilFNSS($peserta);

                    return response()->json([
                        'tipe' => 'anak-aktif',
                        'masakerja' => $this->toTahunBulan($masaKerja),
                        'usiapensiun' => $this->toTahunBulan($usiaPensiun),
                        'statuspensiun' => 'Anak Aktif',
                        'mp' => $this->round500($mp_jd),
                        'batasmanfaatbulanan' => $request->batasmanfaatbulanan,
                        'jenis_kelamin' => $peserta->jeniskelamin,
                        'status_kawin' => $peserta->statusnikah,
                        'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
                        'fnss' => $fnss,
                        'manfaat' => [
                            'MP'   => $this->round500($mp_jd),
                            '100%' => $this->round500($fnss * $mp_jd * 12),
                            '80%'  => $this->round500(0.8 * $mp_jd),
                            '20%'  => $this->round500(0.2 * $fnss * $mp_jd * 12),
                        ]
                    ]);
                } else {
                    $mp_jd = 0.60 * ($masaKerja * 0.021 * $phdp);

                    return response()->json([
                        'tipe' => 'anak-pasif',
                        'masakerja' => $this->toTahunBulan($masaKerja),
                        'usiapensiun' => $this->toTahunBulan($usiaPensiun),
                        'statuspensiun' => 'Anak Pasif',
                        'mp' => $this->round500($mp_jd),
                        'batasmanfaatbulanan' => $request->batasmanfaatbulanan,
                        'jenis_kelamin' => $peserta->jeniskelamin,
                        'status_kawin' => $peserta->statusnikah,
                        'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
                    ]);
                }
            }

            // aktif
        }

        // B. PENGEMBALIAN IURAN (MK < 3)
        if ($masaKerja < 3) {
            return response()->json([
                'tipe' => 'refund',
                'pesan' => 'Masa kerja kurang dari 3 tahun → Pengembalian Iuran',
                'total_iuran' => $this->round500($phdp * $masaKerja) // sesuaikan jika ada rumus lain
            ]);
        }

        // C. DISABILITAS / CACAT (SK Sakit)
        if ($request->suratketerangan == 'sakit') {

            $tambahanMK = max(0, $usiaNormal - $usiaPeserta);

            $mp = ($masaKerja + $tambahanMK) * 0.021 * $phdp;

            return response()->json([
                'tipe' => 'disabilitas',
                'masa_kerja' => $this->toTahunBulan($masaKerja),
                'tambahan_mk' => $tambahanMK . ' tahun',
                'jenis_kelamin' => $peserta->jeniskelamin,
                'status_kawin' => $peserta->statusnikah,
                'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
                'mp_bulanan' => $this->round500($mp),
                '100%' => $this->round500($mp * 12),
                '80%' => $this->round500(0.8 * $mp),
                '20%' => $this->round500(0.2 * $mp * 12),
            ]);
        }

        // D. PENSIUN NORMAL
        if ($usiaPensiun >= $usiaNormal) {

            $mp = $masaKerja * 0.021 * $phdp;

            $fnss = $this->ambilFNSS($peserta);

            return response()->json([
                'tipe' => 'normal',
                'usia' => $this->toTahunBulan($usiaPeserta),
                'usia_pensiun' => $this->toTahunBulan($usiaPensiun),
                'masa_kerja' => $this->toTahunBulan($masaKerja),
                'jenis_kelamin' => $peserta->jeniskelamin,
                'status_kawin' => $peserta->statusnikah,
                'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
                'fnss' => $fnss,
                'manfaat' => [
                    'MP'   => $this->round500($mp),
                    '100%' => $this->round500($fnss * $mp * 12),
                    '80%'  => $this->round500(0.8 * $mp),
                    '20%'  => $this->round500(0.2 * $fnss * $mp * 12),
                ]
            ]);
        }

        // E. PENSIUN CEPAT (EARLY RETIREMENT)
        if ($usiaPensiun >= $usiaCepat && $usiaPensiun < $usiaNormal) {

            // Ambil FNS interpolasi
            $fns = $this->ambilFNSInterpolasi($peserta, $usiaPensiun);

            $mp = $masaKerja * 0.021 * $phdp * $fns;

            return response()->json([
                'tipe' => 'cepat',
                'usia' => $this->toTahunBulan($usiaPensiun),
                'fns_interpolasi' => $fns,
                'jenis_kelamin' => $peserta->jeniskelamin,
                'status_kawin' => $peserta->statusnikah,
                'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
                'masa_kerja' => $this->toTahunBulan($masaKerja),
                'mp' => $this->round500($mp),
                '100%' => $this->round500($mp * 12),
                '80%' => $this->round500(0.8 * $mp),
                '20%' => $this->round500(0.2 * $mp * 12),
            ]);
        }

        // F. PENSIUN TUNDA
        return response()->json([
            'tipe' => 'tunda',
            'usia' => $this->toTahunBulan($usiaPeserta),
            'usia_pensiun' => $this->toTahunBulan($usiaPensiun),
            'masa_kerja' => $this->toTahunBulan($masaKerja),
            'jenis_kelamin' => $peserta->jeniskelamin,
            'status_kawin' => $peserta->statusnikah,
            'pekerjaan_terakhir' => $peserta->pkerjaanakhir,
            'pesan' => 'Peserta berhenti sebelum usia pensiun cepat.',
        ]);
    }


    public function importExcel(Request $request, $idmitra)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:2048'
    ]);

    $rows = Excel::toArray([], $request->file('file'))[0];

    /* =============================
       CARI BARIS HEADER
    ============================= */
    $headerRowIndex = null;

    foreach ($rows as $i => $row) {
        foreach ($row as $cell) {
            if (strtolower(trim($cell)) === 'no peserta') {
                $headerRowIndex = $i;
                break 2;
            }
        }
    }

    if ($headerRowIndex === null) {
        return back()->with('error', 'Header tidak ditemukan');
    }

    /* =============================
       NORMALISASI HEADER
    ============================= */
    $header = [];
    foreach ($rows[$headerRowIndex] as $i => $h) {
        $key = strtolower(trim($h));
        $key = str_replace([' ', '/', '-'], '_', $key);
        $header[$key] = $i;
    }

    /* =============================
       HEADER WAJIB SESUAI EXCEL
    ============================= */
    $required = [
        'no_pemberi_kerja',
        'no_unit',
        'no_peserta',
        'bulan',
        'tahun',
        'tanggal_catat',
        'phdp'
    ];

    foreach ($required as $col) {
        if (!isset($header[$col])) {
            return back()->with('error', "Kolom '$col' tidak ada di Excel");
        }
    }

    $dataRows = array_slice($rows, $headerRowIndex + 1);

    $imported = 0;
    $skipped  = 0;

    foreach ($dataRows as $row) {

        if (!array_filter($row)) {
            continue;
        }

        $mitra = TMitra::where('idmitra', $row[$header['no_unit']])->first();
        if (!$mitra) {
            $skipped++;
            continue;
        }

        $unit = TUnitMitra::where('idunit', $row[$header['no_pemberi_kerja']])->first();
        if (!$unit) {
            $skipped++;
            continue;
        }

        $idanggota = $row[$header['no_peserta']] ?? null;
        if (!$idanggota) {
            $skipped++;
            continue;
        }

        // tanggal catat dari excel (serial date)
        $tglcatat = Carbon::createFromDate(1900, 1, 1)
            ->addDays($row[$header['tanggal_catat']] - 2);

        TIuranPeserta::create([
            'idmitra'    => $mitra->idmitra,
            'idunit'     => $unit->idunit,
            'idanggota'  => $idanggota,

            'tglcatat'   => $tglcatat,
            'tglsetor'   => $tglcatat,

            'phdp'       => floatval($row[$header['phdp']]),

            // TIDAK ADA DI EXCEL → SET 0
            'ip_pct'     => 0,
            'ipk_pct'    => 0,
            'ip_num'     => 0,
            'ipk_num'    => 0,

            'bln_iuran'  => $row[$header['bulan']],
            'thn_iuran'  => $row[$header['tahun']],
            'gajipokok'  => 0,
            'flag_iuran' => 'NORMAL',
        ]);

        $imported++;
    }

    return back()->with(
        'success',
        "Import selesai: $imported data berhasil, $skipped dilewati"
    );
}


    public function cetak($idanggota)
    {
        $peserta = TPeserta::findOrFail($idanggota);
        $iurans = TIuranPeserta::where('idanggota', $idanggota)
            ->orderBy('thn_iuran')
            ->orderBy('bln_iuran')
            ->get();

        $pdf = Pdf::loadView('ADMIN.cetakriwayatiuran', compact('peserta', 'iurans'));
        return $pdf->stream("Riwayat_Iuran_{$peserta->nopeserta}.pdf");
    }
}
