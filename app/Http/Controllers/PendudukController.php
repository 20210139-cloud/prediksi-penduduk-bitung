<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use App\Exports\PendudukExport;
use App\Imports\PendudukImport;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Schema;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');
        
        $penduduk = Penduduk::when($query, function ($queryBuilder) use ($query) {
            return $queryBuilder->where('tahun', 'LIKE', '%' . $query . '%');
        })->latest()->paginate(10);

        // Ambil kolom yang diizinkan untuk ditampilkan
        $allowedColumns = ['tahun', 'x1_laki_laki', 'x2_perempuan', 'y_jumlah_penduduk', 'created_at'];
        
        $data = [
            'title' => 'PENDUDUK',
            'titleTable' => 'Table Data Penduduk',
            'addTitle' => 'Add Penduduk',
            'penduduk' => $penduduk,
            'columns' => $allowedColumns,
        ];

        return view('adminpage.penduduk.viewPenduduk', $data);
    }

    public function store(Request $request)
    {
        $data = [
            'title' => 'ADD PENDUDUK',
            'addTitle' => 'Add Penduduk',
            'formTitle' => 'Form Add Penduduk',
        ];
        return view('adminpage.penduduk.addPenduduk', $data);
    }

    public function create(Request $request)
    {
        // Validasi add user
        $request->validate([
            'tahun' => 'required|integer|min:1900|max:' . date('Y'),
            'x1_laki_laki' => 'required|integer|min:0',
            'x2_perempuan' => 'required|integer|min:0',
            'y_jumlah_penduduk' => 'required|integer|min:0',
        ], [
            'tahun.required' => 'Tahun harus diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.min' => 'Tahun tidak boleh kurang dari 1900.',
            'tahun.max' => 'Tahun tidak boleh lebih dari tahun ini.',
            'x1_laki_laki.required' => 'Jumlah Laki-Laki harus diisi.',
            'x1_laki_laki.integer' => 'Jumlah Laki-Laki harus berupa angka.',
            'x1_laki_laki.min' => 'Jumlah Laki-Laki tidak boleh kurang dari 0.',
            'x2_perempuan.required' => 'Jumlah Perempuan harus diisi.',
            'x2_perempuan.integer' => 'Jumlah Perempuan harus berupa angka.',
            'x2_perempuan.min' => 'Jumlah Perempuan tidak boleh kurang dari 0.',
            'y_jumlah_penduduk.integer' => 'Jumlah Total Penduduk harus berupa angka.',
            'y_jumlah_penduduk.required' => 'Jumlah Total Penduduk harus diisi.',
        ]);

        // Buat user baru setelah validasi sukses
        Penduduk::create([
            'tahun' => $request->tahun,
            'x1_laki_laki' => $request->x1_laki_laki,
            'x2_perempuan' => $request->x2_perempuan,
            'y_jumlah_penduduk' => $request->y_jumlah_penduduk,
        ]);

        // Arahkan ke halaman Users
        return redirect()->route('penduduk.view')->with('success', 'Penduduk has been added successfully!');
    }

    public function edit(string $id)
    {
        $penduduk = Penduduk::where('id', $id)->first();
        
        $data = [
            'title' => 'EDIT PENDUDUK',
            'addTitle' => 'Edit Penduduk',
            'formTitle' => 'Form Edit Data Penduduk',
            'penduduk' => $penduduk,
        ];
        return view('adminpage.penduduk.editPenduduk', $data);
    }

    public function update(Request $request, string $id)
    {
        $penduduk = Penduduk::findOrFail($id); // Ambil data penduduk berdasarkan id

        // Validasi input, tapi password tidak di-validate sebagai required
        $request->validate([
            'tahun' => 'required|integer|min:1900|max:' . date('Y'),
            'x1_laki_laki' => 'required|integer|min:0',
            'x2_perempuan' => 'required|integer|min:0',
            'y_jumlah_penduduk' => 'required|integer|min:0',
        ], [
            'tahun.required' => 'Tahun harus diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.min' => 'Tahun tidak boleh kurang dari 1900.',
            'tahun.max' => 'Tahun tidak boleh lebih dari tahun ini.',
            'x1_laki_laki.required' => 'Jumlah Laki-Laki harus diisi.',
            'x1_laki_laki.integer' => 'Jumlah Laki-Laki harus berupa angka.',
            'x1_laki_laki.min' => 'Jumlah Laki-Laki tidak boleh kurang dari 0.',
            'x2_perempuan.required' => 'Jumlah Perempuan harus diisi.',
            'x2_perempuan.integer' => 'Jumlah Perempuan harus berupa angka.',
            'x2_perempuan.min' => 'Jumlah Perempuan tidak boleh kurang dari 0.',
            'y_jumlah_penduduk.integer' => 'Jumlah Total Penduduk harus berupa angka.',
            'y_jumlah_penduduk.required' => 'Jumlah Total Penduduk harus diisi.',
        ]);
        
        // Update user setelah validasi sukses
        $penduduk->update([
            'tahun' => $request->tahun,
            'x1_laki_laki' => $request->x1_laki_laki,
            'x2_perempuan' => $request->x2_perempuan,
            'y_jumlah_penduduk' => $request->y_jumlah_penduduk,
        ]);

        // Redirect atau response jika diperlukan
        return redirect()->route('penduduk.view')->with('success', 'Penduduk updated successfully');
    }

    public function createByExcel(Request $request)
    {
        $data = [
            'title' => 'ADD PENDUDUK',
            'addTitle' => 'Add Penduduk By Excel',
            'formTitle' => 'Form Add File Excel',
        ];
        return view('adminpage.penduduk.importPenduduk', $data);

    }
    // Method untuk mengekspor data
    public function export() 
    {
        $penduduk = Penduduk::count();
        if($penduduk === 0){
            // Jika tidak ada data, redirect kembali dengan alert
            return redirect()->back()->with('error', 'Tidak ada data yang bisa diekspor');
        }
        return Excel::download(new PendudukExport, 'data_penduduk.xlsx');
    }

    // Method untuk mengimpor data
    public function import(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx|file|min:10240', // 10240KB = 10MB
        ], [
            'file.required' => 'File wajib diunggah.',
            'file.mimes' => 'File harus berformat xls atau xlsx.',
            'file.min' => 'Ukuran file minimal adalah 10MB.',
        ]);
        
        Excel::import(new PendudukImport, $request->file('file'));

        return redirect()->route('penduduk.view')->with('success', 'Data Imported Successfully');
    }

    public function destroy(string $id)
    {
        Penduduk::where('id', $id)->delete();
        return redirect()->route('penduduk.view')->with('success', 'Successfully Deleted Data');
    }
}