<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EstimasiController extends Controller
{
    public function index()
    {
        $column = ['tahun', 'laki-laki', 'perempuan', 'total jumlah'];
        $data = [
            'title' => 'ESTIMASI',
            'titlePage' => 'Estimasi',
            'titleTable' => 'Hasil Estimasi',
            // 'addTitle' => 'Add Penduduk',
            'columns' => $column,
        ];
        
        return view('adminpage.estimasi.viewEstimasi', $data);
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