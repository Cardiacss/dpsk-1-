<?php

namespace App\Imports;

use App\Models\TNilaiAktuaria;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NilaiAktuariaImport implements ToModel, WithHeadingRow
{
    protected $idunit;

    public function __construct($idunit)
    {
        $this->idunit = $idunit;
    }

    public function model(array $row)
    {
        // Skip baris jika thnaktuaria kosong
        if (empty($row['thnaktuaria'])) {
            return null;
        }

        return new TNilaiAktuaria([
            'thnaktuaria'   => $row['thnaktuaria'],
            'idunit'        => $this->idunit,
            'ip'            => $row['ip'] ?? 0,
            'ipk'           => $row['ipk'] ?? 0,
            'blnberlaku'    => $row['blnberlaku'] ?? null,
            'thnberlaku'    => $row['thnberlaku'] ?? null,
            'nilaitambahan' => $row['nilaitambahan'] ?? null,
        ]);
    }
}
