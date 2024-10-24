<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class AdminController extends Controller
{

    public function index()
    {
        $data = $this->getEstimasiData(); // Ambil data estimasi
        $chart = $this->createChart($data); // Buat chart
        $data = [
            'title' => 'Dashboard',
            'titlePage' => 'Dashboard',
            'chart' => $chart,
        ];
        return view('adminpage.dashboard', $data);
    }

    // Method untuk mengambil data dari database
    private function getEstimasiData()
    {
        $estimasi = Penduduk::all();

        // Ekstraksi data untuk chart
        $data = [
            'tahun' => $estimasi->pluck('tahun')->toArray(),
            'laki_laki' => $estimasi->pluck('x1_laki_laki')->toArray(),
            'perempuan' => $estimasi->pluck('x2_perempuan')->toArray(),
            'jumlah_penduduk' => $estimasi->pluck('y_jumlah_penduduk')->toArray(),
        ];

        return $data;
    }

    // Method untuk membuat chart menggunakan LarapexChart
    private function createChart($data)
    {
        $chart = (new LarapexChart)
            ->barChart() // Jenis chart (bar)
            ->setTitle('Perkembangan Penduduk')
            ->setSubtitle('Estimasi Laki-laki, Perempuan, dan Total Penduduk')
            ->setXAxis($data['tahun']) // Set X-Axis dengan data tahun
            ->setDataset([
                [
                    'name' => 'Laki-laki',
                    'data' => $data['laki_laki'],
                    'color' => '#2563eb', // Data jumlah laki-laki
                ],
                [
                    'name' => 'Perempuan',
                    'data' => $data['perempuan'],
                    'color' => '#dc2626', // Data jumlah perempuan
                ],
                [
                    'name' => 'Total Penduduk',
                    'data' => $data['jumlah_penduduk'],
                    'color' => '#10b981', // Data jumlah total penduduk
                ],
            ]);

        return $chart;
    }
}