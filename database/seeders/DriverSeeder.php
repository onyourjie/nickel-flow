<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drivers = [
            [
                'nama' => 'Budi Santoso',
                'telepon' => '081234567890',
                'no_sim' => 'A1234567890',
                'tgl_lahir' => '1985-05-15',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Ahmad Yani',
                'telepon' => '081234567891',
                'no_sim' => 'A1234567891',
                'tgl_lahir' => '1988-08-20',
                'alamat' => 'Jl. Pahlawan No. 5, Surabaya',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Sutrisno',
                'telepon' => '081234567892',
                'no_sim' => 'A1234567892',
                'tgl_lahir' => '1990-03-12',
                'alamat' => 'Jl. Diponegoro No. 15, Morowali',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Wahyudi',
                'telepon' => '081234567893',
                'no_sim' => 'A1234567893',
                'tgl_lahir' => '1987-11-08',
                'alamat' => 'Jl. Gatot Subroto No. 8, Kolaka',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Hendra Gunawan',
                'telepon' => '081234567894',
                'no_sim' => 'A1234567894',
                'tgl_lahir' => '1992-02-25',
                'alamat' => 'Jl. Ahmad Yani No. 20, Halmahera',
                'status' => 'aktif',
            ],
        ];

        foreach ($drivers as $driver) {
            Driver::create($driver);
        }
    }
}
