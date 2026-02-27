<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
        // Daftar user baru
        $users = [
            [
                'name'=>'Tata Usaha',
                'email'=>'admin@gmail.com',
                'role'=>'admin',
                'password'=>bcrypt('admin123')
            ],
            [
                'name'=>'Tim Penilai',
                'email'=>'sidiq@gmail.com',
                'role'=>'tim_penilai_2',
                'password'=>bcrypt('sidiq123')
            ],
            [
                'name'=>'Tim Penilai',
                'email'=>'tegar@gmail.com',
                'role'=>'tim_penilai_1',
                'password'=>bcrypt('tegar123')
            ],
            [
                'name'=>'Tim Penilai',
                'email'=>'osniyanti@gmail.com',
                'role'=>'tim_penilai_3',
                'password'=>bcrypt('osniyanti123')
            ],
            [
                'name'=>'Kepala Sekolah',
                'email'=>'kepalasekolah@gmail.com',
                'role'=>'kepala_sekolah',
                'password'=>bcrypt('kepalasekolah123')
            ],
        ];

        foreach ($users as $user) {
            // firstOrCreate → cek email dulu, jika sudah ada skip
            User::firstOrCreate(
                ['email' => $user['email']], // cek email unik
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'password' => $user['password'],
                ]
            );
        }
    }
}