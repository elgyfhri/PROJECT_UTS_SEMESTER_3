<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class BiodataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswa = [
            [
                'name' => 'Aulia Rahma Putri',
                'email' => 'aulia@example.com',
                'nim' => '2210101001',
                'program_studi' => 'TI',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2004-02-14',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 12, Kecamatan Coblong, Kota Bandung, Jawa Barat',
            ],
            [
                'name' => 'Bagas Dwi Saputra',
                'email' => 'bagas@example.com',
                'nim' => '2210101002',
                'program_studi' => 'SI',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2003-08-09',
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Cendana No. 8, Kecamatan Sukajadi, Kota Bandung, Jawa Barat',
            ],
            [
                'name' => 'Citra Lestari',
                'email' => 'citra@example.com',
                'nim' => '2210101003',
                'program_studi' => 'MI',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2004-11-21',
                'no_hp' => '082112345678',
                'alamat' => 'Jl. Melati Raya No. 27, Kecamatan Cimahi Tengah, Kota Cimahi, Jawa Barat',
            ],
        ];

        foreach ($mahasiswa as $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => 'password123',
                ],
            );

            $user->biodata()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nim' => $data['nim'],
                    'nama_lengkap' => $data['name'],
                    'program_studi' => $data['program_studi'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'tanggal_lahir' => $data['tanggal_lahir'],
                    'no_hp' => $data['no_hp'],
                    'alamat' => $data['alamat'],
                ],
            );
        }

        User::query()->updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Mahasiswa Demo',
                'password' => 'password123',
            ],
        );
    }
}
