<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keputusan Pensiun Ditunda</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 14px;
            line-height: 1.6;
        }
        .center { text-align: center; }
        .mt-20 { margin-top: 20px; }
        .mt-30 { margin-top: 30px; }
    </style>
</head>
<body>

<p class="center">
    <strong>DANA PENSIUN SEKOLAH KRISTEN</strong><br>
    Jalan Cemara Raya No. 42 Telp. (0298) 324590/325492<br>
    Fax. (0298) 324590, E-mail : DPSK_SLTG@yahoo.co.id<br>
    <strong>SALATIGA</strong>
</p>

<p class="mt-20">
    Menimbang :<br>
    Mengingat :
</p>

<p class="center">
    <strong>SURAT KEPUTUSAN</strong><br>
    <strong>PENGURUS DANA PENSIUN SEKOLAH KRISTEN</strong><br>
    Nomor: {{ $nomor_sk ?? '' }}
</p>

<p class="center">
    <strong>Tentang</strong><br>
    <strong>PENETAPAN PENSIUN DITUNDA</strong>
</p>

<p class="center">
    <strong>{{ $peserta->nama ?? '' }}</strong><br>
    {{ $jabatan_peserta ?? '' }} {{ $unit_kerja ?? '' }}
</p>

<p>
    (1) Bahwa bagi Peserta yang berhenti bekerja sebelum mencapai usia 60 tahun dan
    mempunyai masa kepesertaan sekurang-kurangnya 3 (tiga) tahun berhak atas
    Manfaat Pensiun Ditunda.<br><br>

    (2) Bahwa bagi Peserta yang memenuhi syarat untuk memperoleh Manfaat Pensiun
    Ditunda perlu dibuat Surat Keputusan.
</p>

<p>
    {{ $dasar_hukum ?? '' }}
</p>

<p>
    Memperhatikan: {{ $memperhatikan ?? '' }}
</p>

<p>
    <strong>Menetapkan</strong><br>
    <strong>Memutuskan:</strong><br><br>

    : (1) Bahwa {{ $peserta->nama ?? '' }} berhak untuk memperoleh Manfaat Pensiun ditunda, yang
    besarnya adalah nilai sekarang dari Manfaat Pensiun yang dihitung dengan
    menggunakan rumus, sebagai berikut:<br>

    Manfaat Pensiun = Masa Kerja x Faktor x Penghasilan Dasar Pensiun x Nilai
    sekarang/ Present Value.<br><br>

    (2) Masa Kerja yang bersangkutan dihitung sampai saat berhenti bekerja yaitu
    {{ $masa_kerja ?? '' }}, sedangkan PhDP ditetapkan dari penghasilan rata-rata gaji
    24 bulan terakhir saat berhenti, yaitu sebesar
    Rp {{ isset($phdp) ? number_format($phdp,0,',','.') : '' }},-<br><br>

    (3) Pembayaran Manfaat Pensiun Ditunda dilakukan terhitung mulai bulan berikutnya
    setelah Sdr. {{ $peserta->nama ?? '' }} mencapai usia pensiun normal
    ({{ $usia_pensiun_normal ?? '' }}) atau atas permintaan yang bersangkutan setelah
    mencapai usia sekurang-kurangnya 10 tahun sebelum mencapai usia pensiun
    normal ({{ $usia_pensiun_dipercepat ?? '' }}).<br><br>

    (4) Apabila terdapat kekeliruan dalam Penetapan ini akan dilakukan perbaikan
    sebagaimana mestinya.<br><br>

    (5) Surat keputusan ini diberikan kepada yang berkepentingan untuk diketahui dan
    dipergunakan sebagaimana mestinya.
</p>

<p class="mt-20">
    Ditetapkan: di {{ $kota ?? '' }}<br>
    Tanggal : {{ $tanggal_sk ?? '' }}
</p>

<p class="mt-30">
    <strong>Pengurus Dana Pensiun Sekolah Kristen</strong><br><br>
    <strong>{{ $nama_direktur_utama ?? '' }}</strong><br>
    Direktur Utama
</p>

<p class="mt-30">
    Tembusan disampaikan kepada Yth. :<br>
    1. Pengurus YKR Salatiga.<br>
    2. Kepala SMK Kristen Salatiga.<br>
    3. Arsip.
</p>

<p class="mt-20">
    <strong>{{ $nama_direktur ?? '' }}</strong><br>
    Direktur
</p>

</body>
</html>
