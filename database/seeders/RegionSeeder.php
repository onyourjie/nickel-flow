<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            [
                'nama' => 'Kantor Pusat Jakarta',
                'jenis' => 'kantor_pusat',
                'alamat' => 'Jl. Sudirman No. 1, Jakarta Pusat',
            ],
            [
                'nama' => 'Kantor Cabang Surabaya',
                'jenis' => 'kantor_cabang',
                'alamat' => 'Jl. Basuki Rahmat No. 45, Surabaya',
            ],
            [
                'nama' => 'Tambang Morowali',
                'jenis' => 'tambang',
                'alamat' => 'Kawasan Industri Morowali, Sulawesi Tengah',
            ],
            [
                'nama' => 'Tambang Konawe',
                'jenis' => 'tambang',
                'alamat' => 'Kabupaten Konawe, Sulawesi Tenggara',
            ],
            [
                'nama' => 'Tambang Halmahera',
                'jenis' => 'tambang',
                'alamat' => 'Pulau Halmahera, Maluku Utara',
            ],
            [
                'nama' => 'Tambang Kolaka',
                'jenis' => 'tambang',
                'alamat' => 'Kabupaten Kolaka, Sulawesi Tenggara',
            ],
            [
                'nama' => 'Tambang Sorowako',
                'jenis' => 'tambang',
                'alamat' => 'Sorowako, Luwu Timur, Sulawesi Selatan',
            ],
            [
                'nama' => 'Tambang Pomalaa',
                'jenis' => 'tambang',
                'alamat' => 'Pomalaa, Kolaka, Sulawesi Tenggara',
            ],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}
