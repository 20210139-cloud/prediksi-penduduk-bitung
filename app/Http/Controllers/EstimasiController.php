<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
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

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'tahun_awal' => 'required',
            'tahun_akhir' => 'required',
        ], [
            'tahun_awal.required' => 'Tahun Awal harus dipilih!',
            'tahun_akhir.required' => 'Tahun Akhir harus dipilih!'
        ]);

        // Persiapkan payload untuk request ke API
        $payload = [
            'year_prediction' => range($request->input('tahun_awal'), $request->input('tahun_akhir')),
            "data_set" => [
                "year" => [2010, 2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023],
                "maleData" => [94084, 96196, 97406, 99134, 100872, 103136, 104218, 106401, 114360, 115813, 115903, 115877, 116293, 116561],
                "femaleData" => [93568, 95610, 97885, 99660, 101332, 102539, 104777, 106008, 108992, 110260, 110612, 110905, 111096, 111445]
            ]
        ];

        $url = env("URL_API") . "/prediksi";

        // dd($url);
        // Lakukan request ke API
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post($url, $payload);

        // dd($response);
        if ($response->successful()) {
            $hasilEstimasi = $response->json(); // Dapatkan hasil dari response API
            // dd($hasilEstimasi);

            // Simpan hasil estimasi ke session
            session()->put('hasil_estimasi', $hasilEstimasi);

            // Redirect ke halaman sebelumnya dengan pesan sukses
            return redirect()->back()->with('success', 'Estimasi Berhasil dilakukan');
        }

        return redirect()->back()->with('error', 'Prediksi Estimasi gagal dilakukan');
    }


    public function resetEstimasi()
    {
        // Hapus session hasil estimasi
        session()->forget('hasil_estimasi');

        // Redirect kembali ke halaman form
        return redirect()->back();
    }


    private function getEstimasiData()
    {
        // Cek apakah ada hasil estimasi di session
        if (session()->has('hasil_estimasi.data')) {
            $estimasi = collect(session('hasil_estimasi.data')); // Ambil data dari session dengan benar
        } else {
            // Jika tidak ada estimasi di session, ambil dari database
            $estimasi = Penduduk::all();
        }
        $estimasi = Penduduk::all();

        // Ekstraksi data untuk chart sesuai dengan struktur dari API response
        $data = [
            'tahun' => $estimasi->pluck('tahun')->toArray(),
            'laki_laki' => $estimasi->pluck('prediksi_laki_laki')->toArray(),
            'perempuan' => $estimasi->pluck('prediksi_perempuan')->toArray(),
            // Jika Anda ingin menghitung jumlah total laki-laki dan perempuan
            'jumlah_penduduk' => $estimasi->map(function ($item) {
                return $item['prediksi_laki_laki'] + $item['prediksi_perempuan'];
            })->toArray(),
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
                    'color' => '#7dd3fc',
                ],
                [
                    'name' => 'Perempuan',
                    'data' => $data['perempuan'],
                    'color' => '#c4b5fd', // Data jumlah perempuan
                ],
                [
                    'name' => 'Total Penduduk',
                    'data' => $data['jumlah_penduduk'],
                    'color' => '#5eead4', // Data jumlah total penduduk
                ],
            ]);

        return $chart;
    }
}
