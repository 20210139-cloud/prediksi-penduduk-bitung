<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData= [
            [
                'name' => 'Tuama Digital',
                'email' => 'tuamadigital24@gmail.com',
                'role' => 'admin',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Admin Utama',
                'email' => 'adminprimary24@gmail.com',
                'role' => 'admin',
                'password' => bcrypt('123'),
            ],
            [
                'name' => 'Jhones Doe',
                'email' => 'jhonesdoe24@example.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
        ];
        foreach($userData as $user){
            User::create($user);
        }
    }
}