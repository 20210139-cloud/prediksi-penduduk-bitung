<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EstimasiController extends Controller
{
    public function index()
    {
        $column = ['tahun', 'laki-laki', 'perempuan', 'total jumlah', 'created_at'];
        $data = [
            'title' => 'ESTIMASI',
            'titlePage' => 'Estimasi',
            'titleTable' => 'Hasil Estimasi',
            // 'addTitle' => 'Add Penduduk',
            'columns' => $column,
        ];
        
        return view('adminpage.estimasi.viewEstimasi', $data);
    }
}