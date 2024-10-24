<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class EstimasiController extends Controller
{   
    
    public function index()
    {
        $data = $this->getEstimasiData(); // Ambil data estimasi
        $chart = $this->createChart($data); // Buat chart
        $column = ['tahun', 'laki-laki', 'perempuan', 'total jumlah'];
        $data = [
            'title' => 'ESTIMASI',
            'titlePage' => 'Estimasi',
            'titleTable' => 'Hasil Estimasi',
            // 'addTitle' => 'Add Penduduk',
            'columns' => $column,
            'chart' => $chart,
        ];
        
        return view('adminpage.estimasi.viewEstimasi', $data);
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

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'tahun_awal' => 'required',
            'tahun_akhir' => 'required',
        ],[
            'tahun_awal.required' => 'Tahun Awal harus dipilih!',
            'tahun_akhir.required' => 'Tahun Akhir harus dipilih!'
        ]);

        // Contoh hasil estimasi yang dimasukkan ke dalam session sebagai array
        $hasilEstimasi = [
            ['tahun' => 2020, 'x1_laki_laki' => 500, 'x2_perempuan' => 450, 'y_jumlah_penduduk' => 950],
            ['tahun' => 2021, 'x1_laki_laki' => 520, 'x2_perempuan' => 480, 'y_jumlah_penduduk' => 1000],
            // Tambahkan data lainnya sesuai hasil estimasi
        ];

        // Simpan hasil estimasi ke session
        session()->put('hasil_estimasi', $hasilEstimasi);

        // Kembalikan ke halaman sebelumnya dengan flash message jika diperlukan
        return redirect()->back()->with('success', 'success estimasi');
    }


    public function resetEstimasi()
    {
        // Hapus session hasil estimasi
        session()->forget('hasil_estimasi');

        // Redirect kembali ke halaman form
        return redirect()->back();
    }
}