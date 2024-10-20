<?php

namespace App\Imports;

use App\Models\Penduduk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class PendudukImport implements ToModel, WithCalculatedFormulas
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Pastikan setiap elemen di $row sesuai dengan urutan kolom di Excel
        return new Penduduk([
            'tahun' => (int) $row[0],  // Ubah ke integer
            'x1_laki_laki' => (int) $row[1],  // Pastikan ini integer
            'x2_perempuan' => (int) $row[2],  // Pastikan ini integer
            'y_jumlah_penduduk' => (int) $row[3],  // Pastikan ini integer
        ]);
    }
}