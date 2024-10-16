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
                'name' => 'User123',
                'email' => 'user123@gmail.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'User12345',
                'email' => 'user12345@gmail.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'User123456',
                'email' => 'user123456@gmail.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'User1234567',
                'email' => 'user1234567@gmail.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'User9',
                'email' => 'user9@gmail.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'User8',
                'email' => 'user8@gmail.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'User10',
                'email' => 'user10@gmail.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
        ];
        foreach($userData as $user){
            User::create($user);
        }
    }
}