<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Manfaat Pensiun Janda/Duda Pasif</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 14px;
            line-height: 1.6;
            margin: 40px;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header .instansi {
            font-weight: bold;
            text-transform: uppercase;
        }

        .meta-table {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        .meta-table td {
            vertical-align: top;
            padding: 2px 0;
        }

        .content p {
            text-align: justify;
            margin-bottom: 12px;
        }

        .signature {
            margin-top: 40px;
        }

        .tembusan {
            margin-top: 25px;
            font-size: 13px;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="instansi">DANA PENSIUN SEKOLAH KRISTEN</div>
    Jalan Cemara Raya No. 42 Telp. (0298) 324590/325492<br>
    Fax. (0298) 324590, E-mail : DPSK_SLTG@yahoo.co.id<br>
    <strong>SALATIGA</strong>
</div>

<!-- NOMOR SURAT -->
<table class="meta-table">
    <tr>
        <td width="15%">Nomor</td>
        <td width="2%">:</td>
        <td width="45%">{{ $nomor_surat ?? '' }}</td>
        <td class="right" width="38%">
            {{ $kota_surat ?? 'Salatiga' }}, {{ $bulan_tahun_surat ?? '' }}
        </td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>{{ $lampiran ?? '' }}</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td class="bold">Manfaat Pensiun Sekaligus</td>
        <td></td>
    </tr>
</table>

<!-- TUJUAN -->
<p>
    Kepada Yth.<br>
    {{ $nama_peserta ?? ''}}<br>
</p>

<!-- ISI -->
<div class="content">

<p>Dengan hormat,</p>

<p>
    Berdasarkan penelitian atas data permohonan pensiun Sdr.
    <strong>{{ $nama_peserta ?? '' }}</strong>
    {{ $status_janda_duda ?? '' }} Almarhumah
    <strong>{{ $nama_almarhum ?? '' }}</strong>,
    {{ $jabatan_peserta ?? '' }} {{ $unit_kerja ?? '' }},
    dengan ini diberitahukan bahwa permohonan pensiun
    {{ $status_janda_duda ?? '' }} Almarhumah
    {{ $nama_almarhum ?? '' }} dapat dikabulkan dengan besarnya
    penerimaan Manfaat Pensiun setiap bulan sebesar
    <strong>Rp {{ $mp_bulanan ?? '' }}</strong>
    terhitung mulai {{ $tanggal_mulai ?? '' }}.
</p>

<p>
    Berkenaan dengan telah disahkannya Peraturan Dana Pensiun Sekolah Kristen Nomor
    {{ $nomor_peraturan ?? '' }} oleh Dewan Komisioner Otoritas Jasa Keuangan
    tanggal {{ $tanggal_ojk ?? '' }} Nomor {{ $nomor_ojk ?? '' }}
    yang berlaku efektif mulai {{ $tanggal_berlaku ?? '' }},
    maka sesuai dengan Pasal 39 dan Pasal 40 Peraturan Dana Pensiun Sekolah Kristen
    tersebut, kepada {{ $status_janda_duda ?? '' }} Almarhumah
    {{ $nama_almarhum ?? '' }} dapat memilih pembayaran Manfaat Pensiun
    dengan cara sebagai berikut:
</p>

<p>
    Pembayaran sekaligus sebagian (20%) dari Manfaat Pensiun dan sisanya 80% dibayarkan
    setiap bulan sesuai Pasal 39.
</p>

<p class="bold">
    Perhitungan Pembayaran Sekaligus Sebagian (20%) Manfaat Pensiun:
</p>

<p>
    a. Pembayaran sekaligus sebagian (20%)<br>
    = 20% × FNSS × [60% × {MK + (Usia Pensiun − Usia Peserta)} × 2,1% × PhDP] × 12<br>
    = 20% × {{ $fnss ?? '' }} × [60% × {{ $mk_rumus ?? '' }} × 2,1% × Rp {{ $phdp ?? '' }}] × 12<br>
    = 20% × {{ $fnss ?? '' }} × Rp {{ $mp_bulanan ?? '' }} × 12<br>
    = Rp {{ $hasil_20 ?? '' }}<br>
    <strong>Dibulatkan menjadi Rp {{ $hasil_20_bulat ?? '' }}</strong>
</p>

<p>
    Sisanya 80% dibayarkan setiap bulan sebesar:<br>
    = Rp {{ $hasil_80 ?? '' }}<br>
    <strong>Dibulatkan menjadi Rp {{ $hasil_80_bulat ?? '' }}</strong>
</p>

</div>

<div class="page-break"></div>

<!-- HALAMAN 2 -->
<div class="content">

<p>
    b. Pembayaran sekaligus (100%) dari Manfaat Pensiun<br>
    = 100% × FNSS × [60% × {MK + (Usia Pensiun − Usia Peserta)} × 2,1% × PhDP] × 12<br>
    = 100% × {{ $fnss ?? '' }} × Rp {{ $mp_bulanan ?? '' }} × 12<br>
    = Rp {{ $hasil_100 ?? '' }}<br>
    <strong>Dibulatkan menjadi Rp {{ $hasil_100_bulat ?? '' }}</strong>
</p>

<p class="bold">Penjelasan:</p>

<p>
    Dengan dibayarkannya Manfaat Pensiun Sekaligus (100%), maka kepada peserta tersebut
    di kemudian hari tidak lagi mempunyai hak atas Manfaat Pensiun dari Dana Pensiun
    Sekolah Kristen.
</p>

<p>
    Selanjutnya, peserta dapat memilih salah satu alternatif pembayaran tersebut
    dengan menyatakan pilihannya dalam Surat Pernyataan terlampir. Surat pernyataan
    dimaksud agar disampaikan paling lambat 1 (satu) bulan sejak tanggal surat ini.
    Apabila dalam jangka waktu tersebut tidak disampaikan, maka pembayaran Manfaat
    Pensiun akan dilakukan secara bulanan.
</p>

<p>
    Demikian surat ini disampaikan untuk menjadikan maklum, atas perhatian Saudara
    kami ucapkan terima kasih.
</p>

</div>

<div class="signature" style="margin-top:40px; width:300px;">
    <div>Pengurus Dana Pensiun Sekolah Kristen</div>

    <div style="margin:15px 0;">
        <img src="{{ $ttd_penandatangan }}" style="height:80px;">
    </div>

    <div>
        <strong>{{ $nama_penandatangan }}</strong><br>
        {{ $jabatan_penandatangan }}
    </div>
</div>

<!-- TEMBUSAN -->
<div class="tembusan">
    <strong>Tembusan:</strong><br>
    1. Yth. Sdr. {{ $nama_peserta ?? '' }} {{ $status_janda_duda ?? '' }} Almarhumah
       {{ $nama_almarhum ?? '' }}, {{ $jabatan_peserta ?? '' }} {{ $unit_kerja ?? '' }}.<br>
    2. Arsip.
</div>

</body>
</html>