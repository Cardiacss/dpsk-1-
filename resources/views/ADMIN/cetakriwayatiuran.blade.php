<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Iuran {{ $peserta->nopeserta }}</title>

    <style>
        body {
            font-family: "Arial", sans-serif;
            font-size: 12px;
            color: #000;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 4px;
        }

        .info-table td:first-child {
            width: 150px;
            font-weight: bold;
        }

        hr {
            border: 0;
            border-top: 1px solid #000;
            margin: 15px 0;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #000;
            padding: 6px;
        }

        table.data-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        table.data-table td {
            vertical-align: middle;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <h2>RIWAYAT IURAN PESERTA</h2>

    <table class="info-table">
        <tr>
            <td>Nama Peserta</td>
            <td>:</td>
            <td>{{ $peserta->nama }}</td>
        </tr>
        <tr>
            <td>No. Peserta</td>
            <td>:</td>
            <td>{{ $peserta->nopeserta }}</td>
        </tr>
        <tr>
            <td>Status Peserta</td>
            <td>:</td>
            <td>{{ $peserta->statuspeserta }}</td>
        </tr>
    </table>

    <hr>

    <table class="data-table">
        <thead>
            <tr>
                <th>Tahun / Bulan</th>
                <th>PhDP</th>
                <th>Iuran Pemberi Kerja</th>
                <th>Iuran Peserta</th>
                <th>Tunggakan</th>
                <th>Koreksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($iurans as $iuran)
                <tr>
                    <td class="text-center">
                        {{ $iuran->thn_iuran }}/{{ str_pad($iuran->bln_iuran, 2, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="text-right">
                        {{ number_format($iuran->phdp, 2, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($iuran->iuran_pk, 2, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($iuran->iuran_peserta, 2, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($iuran->tunggakan, 2, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($iuran->koreksi, 2, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Tidak ada data iuran
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y') }}
    </div>

</body>
</html>
