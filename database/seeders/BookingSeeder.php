<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\Approval;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Booking yang sudah selesai (untuk data grafik di dashboard)
        $completedBookings = [
            [
                'user_id' => 1,
                'vehicle_id' => 1,
                'driver_id' => 1,
                'tgl_mulai' => Carbon::now()->subMonths(2)->setHour(8),
                'tgl_selesai' => Carbon::now()->subMonths(2)->addDays(2)->setHour(17),
                'tujuan' => 'Tambang Morowali',
                'keperluan' => 'Inspeksi rutin bulanan',
                'bbm_awal' => 45.5,
                'bbm_akhir' => 25.3,
                'km_awal' => 15000,
                'km_akhir' => 15450,
                'status' => 'selesai',
                'catatan' => 'Perjalanan lancar',
            ],
            [
                'user_id' => 1,
                'vehicle_id' => 2,
                'driver_id' => 2,
                'tgl_mulai' => Carbon::now()->subMonths(2)->subDays(5)->setHour(6),
                'tgl_selesai' => Carbon::now()->subMonths(2)->subDays(5)->setHour(18),
                'tujuan' => 'Gudang Pusat',
                'keperluan' => 'Pengiriman material',
                'bbm_awal' => 50.0,
                'bbm_akhir' => 35.8,
                'km_awal' => 28000,
                'km_akhir' => 28180,
                'status' => 'selesai',
            ],
            [
                'user_id' => 1,
                'vehicle_id' => 3,
                'driver_id' => 3,
                'tgl_mulai' => Carbon::now()->subMonth()->setHour(7),
                'tgl_selesai' => Carbon::now()->subMonth()->addDay()->setHour(19),
                'tujuan' => 'Tambang Konawe',
                'keperluan' => 'Kunjungan manajemen',
                'bbm_awal' => 48.0,
                'bbm_akhir' => 28.5,
                'km_awal' => 42000,
                'km_akhir' => 42320,
                'status' => 'selesai',
            ],
            [
                'user_id' => 1,
                'vehicle_id' => 4,
                'driver_id' => 4,
                'tgl_mulai' => Carbon::now()->subMonth()->subDays(10)->setHour(8),
                'tgl_selesai' => Carbon::now()->subMonth()->subDays(10)->setHour(16),
                'tujuan' => 'Kantor Cabang Surabaya',
                'keperluan' => 'Rapat koordinasi',
                'bbm_awal' => 40.0,
                'bbm_akhir' => 25.0,
                'km_awal' => 12000,
                'km_akhir' => 12250,
                'status' => 'selesai',
            ],
            [
                'user_id' => 1,
                'vehicle_id' => 1,
                'driver_id' => 1,
                'tgl_mulai' => Carbon::now()->subDays(20)->setHour(9),
                'tgl_selesai' => Carbon::now()->subDays(20)->setHour(17),
                'tujuan' => 'Airport Soekarno-Hatta',
                'keperluan' => 'Penjemputan tamu',
                'bbm_awal' => 42.0,
                'bbm_akhir' => 35.5,
                'km_awal' => 15450,
                'km_akhir' => 15520,
                'status' => 'selesai',
            ],
        ];

        foreach ($completedBookings as $bookingData) {
            $booking = Booking::create($bookingData);
            
            // Create approvals untuk booking yang sudah completed
            Approval::create([
                'booking_id' => $booking->id,
                'approver_id' => 2, // Manager
                'level' => 1,
                'status' => 'disetujui',
                'catatan' => 'Disetujui',
                'tanggal_approval' => $booking->tgl_mulai->subDays(2),
            ]);

            Approval::create([
                'booking_id' => $booking->id,
                'approver_id' => 3, // Director
                'level' => 2,
                'status' => 'disetujui',
                'catatan' => 'Disetujui',
                'tanggal_approval' => $booking->tgl_mulai->subDay(),
            ]);
        }

        // Booking yang sedang pending approval
        $pendingBooking = Booking::create([
            'user_id' => 1,
            'vehicle_id' => 2,
            'driver_id' => 2,
            'tgl_mulai' => Carbon::now()->addDays(3)->setHour(7),
            'tgl_selesai' => Carbon::now()->addDays(4)->setHour(18),
            'tujuan' => 'Tambang Halmahera',
            'keperluan' => 'Pengiriman alat berat',
            'status' => 'pending',
        ]);

        // Create pending approvals
        Approval::create([
            'booking_id' => $pendingBooking->id,
            'approver_id' => 2,
            'level' => 1,
            'status' => 'pending',
        ]);

        Approval::create([
            'booking_id' => $pendingBooking->id,
            'approver_id' => 3,
            'level' => 2,
            'status' => 'pending',
        ]);
    }
}
