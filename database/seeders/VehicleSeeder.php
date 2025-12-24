<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * run database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            // Milik Sendiri
            [
                'nama' => 'Toyota Avanza 2022',
                'plat_nomor' => 'B 1234 ABC',
                'jenis' => 'angkutan_orang',
                'asal' => 'milik_sendiri',
                'region_id' => 1, // Kantor Pusat
                'konsumsi_bbm' => 12.5,
                'jadwal_service_terakhir' => now()->subMonths(2)->format('Y-m-d'),
                'jadwal_service_berikutnya' => now()->addMonths(4)->format('Y-m-d'),
                'status' => 'tersedia',
                'keterangan' => 'Kendaraan operasional kantor pusat',
            ],
            [
                'nama' => 'Mitsubishi L300',
                'plat_nomor' => 'DT 5678 XYZ',
                'jenis' => 'angkutan_barang',
                'asal' => 'milik_sendiri',
                'region_id' => 3, // Tambang Morowali
                'konsumsi_bbm' => 15.2,
                'jadwal_service_terakhir' => now()->subMonths(1)->format('Y-m-d'),
                'jadwal_service_berikutnya' => now()->addMonths(5)->format('Y-m-d'),
                'status' => 'tersedia',
                'keterangan' => 'Angkutan barang tambang',
            ],
            [
                'nama' => 'Toyota Innova Reborn',
                'plat_nomor' => 'L 9012 DEF',
                'jenis' => 'angkutan_orang',
                'asal' => 'milik_sendiri',
                'region_id' => 2, // Kantor Cabang
                'konsumsi_bbm' => 11.8,
                'jadwal_service_terakhir' => now()->subMonths(1)->format('Y-m-d'),
                'jadwal_service_berikutnya' => now()->addMonths(5)->format('Y-m-d'),
                'status' => 'tersedia',
                'keterangan' => 'Kendaraan dinas cabang',
            ],
            // Sewa
            [
                'nama' => 'Isuzu Elf Long',
                'plat_nomor' => 'B 3456 GHI',
                'jenis' => 'angkutan_orang',
                'asal' => 'sewa',
                'region_id' => 1,
                'konsumsi_bbm' => 14.5,
                'jadwal_service_terakhir' => now()->subDays(15)->format('Y-m-d'),
                'jadwal_service_berikutnya' => now()->addMonths(3)->format('Y-m-d'),
                'status' => 'tersedia',
                'keterangan' => 'Kendaraan sewa untuk operasional',
            ],
            [
                'nama' => 'Hino Dutro',
                'plat_nomor' => 'DT 7890 JKL',
                'jenis' => 'angkutan_barang',
                'asal' => 'sewa',
                'region_id' => 4, // Tambang Konawe
                'konsumsi_bbm' => 16.0,
                'jadwal_service_terakhir' => now()->subDays(20)->format('Y-m-d'),
                'jadwal_service_berikutnya' => now()->addMonths(3)->format('Y-m-d'),
                'status' => 'tersedia',
                'keterangan' => 'Truk sewa untuk angkutan material',
            ],
            [
                'nama' => 'Daihatsu Gran Max',
                'plat_nomor' => 'B 2468 MNO',
                'jenis' => 'angkutan_barang',
                'asal' => 'milik_sendiri',
                'region_id' => 1,
                'konsumsi_bbm' => 13.2,
                'jadwal_service_terakhir' => now()->subMonths(3)->format('Y-m-d'),
                'jadwal_service_berikutnya' => now()->addMonths(3)->format('Y-m-d'),
                'status' => 'tersedia',
                'keterangan' => 'Pickup untuk keperluan ringan',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
