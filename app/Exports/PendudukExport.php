<?php

namespace App\Exports;

use App\Models\Penduduk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PendudukExport implements FromCollection, WithHeadings, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Select kolom yang ingin diexport 
        return Penduduk::select('tahun', 'x1_laki_laki', 'x2_perempuan', 'y_jumlah_penduduk')->get();
    }

    /**
     * Define the headings for your Excel sheet
     */
    public function headings(): array
    {
        // Header pada output Excel nanti, tidak perlu sama dengan nama kolom pada database
        return ['Tahun', 'X1_Laki_Laki', 'X2_Perempuan', 'Y_Jumlah_Penduduk']; 
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style Header
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => '4CAF50'], // Warna hijau
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }
}