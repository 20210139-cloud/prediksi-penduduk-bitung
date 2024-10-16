<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller
{

    public function search(Request $request)
    {
        $query = $request->input('search');
        
        $users = User::where('name', 'LIKE', '%' . $query . '%')
                    ->orWhere('email', 'LIKE', '%' . $query . '%')
                    ->get();
        
        return response()->json($users); // Kembalikan data pengguna dalam format JSON
    }
    
    

    public function index(Request $request)
    {
        // Mendapatkan parameter pencarian jika ada
        $query = $request->input('search');

        // Menggunakan pagination dengan pencarian
        $users = User::when($query, function ($queryBuilder) use ($query) {
            return $queryBuilder->where('name', 'LIKE', '%' . $query . '%')
                                ->orWhere('email', 'LIKE', '%' . $query . '%');
        })->paginate(3); // Ganti 10 dengan jumlah item per halaman yang diinginkan

        // Ambil semua kolom dari tabel users
        $columns = Schema::getColumnListing('users');
        // Kolom yang ingin ditampilkan
        $allowedColumns = ['name', 'email', 'email_verified_at', 'role', 'created_at'];
        // Filter hanya kolom yang diizinkan
        $filteredColumns = array_filter($columns, function ($column) use ($allowedColumns) {
            return in_array($column, $allowedColumns);
        });

        $data = [
            'title' => 'USERS',
            'titleTable' => 'Table User',
            'addTitle' => 'Add User',
            'users' => $users, // Ganti $user dengan $users
            'columns' => $filteredColumns,
        ];

        return view('adminpage.user.viewUser', $data);
    }


    public function store()
    {
        $data = [
            'title' => 'ADD USER',
            'addTitle' => 'Add User',
            'formTitle' => 'Form Add Data',
        ];
        return view('adminpage.user.addUser', $data);
    }

    public function create(Request $request)
    {
        // Validasi add user
        $request->validate([
            'first_name' => 'required|string|max:30',
            'last_name' => 'required|string|max:30',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,user',
        ],[
            'first_name.required' => 'Name is required',
            'first_name.string' => 'Name must be a valid string',
            'first_name.max' => 'Name cannot be longer than 30 characters',
            'last_name.required' => 'Name is required',
            'last_name.string' => 'Name must be a valid string',
            'last_name.max' => 'Name cannot be longer than 30 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email is already registered',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
        ]);

        // Buat user baru setelah validasi sukses
        User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // hash password
            'role' => $request->role,
        ]);

        // Arahkan ke halaman Users
        return redirect()->route('user.view')->with('success', 'User has been added successfully!');
    }

    public function edit(string $id)
    {
        $user = User::where('id', $id)->first();
        // Pisahkan nama berdasarkan spasi
        $nameParts = explode(' ', $user->name);
        // Ambil first_name dan last_name
        $first_name = $nameParts[0] ?? ''; // Nama depan
        $last_name = $nameParts[1] ?? '';  // Nama belakang (jika ada)
        
        $data = [
            'title' => 'EDIT USER',
            'addTitle' => 'Edit User',
            'formTitle' => 'Form Edit Data',
            'user' => $user,
            'first_name' => $first_name,
            'last_name' => $last_name,
        ];
        return view('adminpage.user.editUser', $data);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id); // Ambil data user berdasarkan id

        // Validasi input, tapi password tidak di-validate sebagai required
        $request->validate([
            'first_name' => 'required|string|max:30',
            'last_name' => 'required|string|max:30',
            'email' => 'required|email|unique:users,email,' . $id, // Ignor email jika milik user yang sama
            'password' => 'nullable|string|min:8', // Nullable karena tidak required
            'role' => 'required|in:admin,user',
        ],[
            'first_name.required' => 'First name is required',
            'first_name.string' => 'First name must be a valid string',
            'first_name.max' => 'First name cannot be longer than 30 characters',
            'last_name.required' => 'Last name is required',
            'last_name.string' => 'Last name must be a valid string',
            'last_name.max' => 'Last name cannot be longer than 30 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email is already registered',
            'password.min' => 'Password must be at least 8 characters',
            'role.required' => 'Role is required',
            'role.in' => 'Please choose a valid role',
        ]);

        // Cek apakah user memasukkan password baru
        $password = $request->password ? Hash::make($request->password) : $user->password; // Gunakan password lama jika password baru tidak diisi

        // Update user setelah validasi sukses
        $user->update([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => $password,
            'role' => $request->role,
        ]);

        // Redirect atau response jika diperlukan
        return redirect()->route('user.view')->with('success', 'User updated successfully');
    }


    public function destroy(string $id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('user.view')->with('success', 'Successfully Deleted Data');
    }
}