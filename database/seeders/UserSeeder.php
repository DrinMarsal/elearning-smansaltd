<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // User::create([
        //     'name' => 'Admin Sekolah',
        //     'email' => 'admin@gmail.com',
        //     'password' => bcrypt('password'),
        //     'role' => 'admin',
        //     'nomor_induk' => 'ADM001',
        // ]);

        // User::create([
        //     'name' => 'Budi Guru',
        //     'email' => 'guru@gmail.com',
        //     'password' => bcrypt('password'),
        //     'role' => 'guru',
        //     'nomor_induk' => 'NIP12345',
        // ]);

        // User::create([
        //     'name' => 'Siti Siswa',
        //     'email' => 'siswa@gmail.com',
        //     'password' => bcrypt('password'),
        //     'role' => 'siswa',
        //     'nomor_induk' => 'NIS67890',
        //     'kelas' => 'X IPA 1',
        // ]);
        User::create([
            'name' => 'Ani Guru',
            'email' => 'ani.guru@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'nomor_induk' => 'NIP12346',
        ]);

        User::create([
            'name' => 'Joko Guru',
            'email' => 'joko.guru@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'nomor_induk' => 'NIP12347',
        ]);

        User::create([
            'name' => 'Rina Guru',
            'email' => 'rina.guru@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'nomor_induk' => 'NIP12348',
        ]);

        // Siswa
        // User::create([
        //     'name' => 'Siti Siswa',
        //     'email' => 'siswa@gmail.com',
        //     'password' => bcrypt('password'),
        //     'role' => 'siswa',
        //     'nomor_induk' => 'NIS67890',
        //     'kelas' => 'X IPA 1',
        // ]);

        User::create([
            'name' => 'Andi Siswa',
            'email' => 'andi.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67891',
            'kelas' => 'X IPA 1',
        ]);

        User::create([
            'name' => 'Bunga Siswa',
            'email' => 'bunga.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67892',
            'kelas' => 'X IPA 2',
        ]);

        User::create([
            'name' => 'Citra Siswa',
            'email' => 'citra.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67893',
            'kelas' => 'X IPA 2',
        ]);

        User::create([
            'name' => 'Doni Siswa',
            'email' => 'doni.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67894',
            'kelas' => 'X IPA 3',
        ]);

        User::create([
            'name' => 'Eka Siswa',
            'email' => 'eka.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67895',
            'kelas' => 'X IPA 3',
        ]);

        User::create([
            'name' => 'Fajar Siswa',
            'email' => 'fajar.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67896',
            'kelas' => 'X IPA 1',
        ]);

        User::create([
            'name' => 'Gita Siswa',
            'email' => 'gita.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67897',
            'kelas' => 'X IPA 2',
        ]);

        User::create([
            'name' => 'Hadi Siswa',
            'email' => 'hadi.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67898',
            'kelas' => 'X IPA 3',
        ]);

        User::create([
            'name' => 'Intan Siswa',
            'email' => 'intan.siswa@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nomor_induk' => 'NIS67899',
            'kelas' => 'X IPA 1',
        ]);
    }
}
