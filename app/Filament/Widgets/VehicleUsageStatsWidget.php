<?php

namespace App\Filament\Widgets;

use App\Models\Vehicle;
use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VehicleUsageStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalVehicles = Vehicle::count();
        $totalBookings = Booking::count();
        $pendingApprovals = Booking::where('status', 'pending')->count();
        $approvedBookings = Booking::where('status', 'disetujui')->count();
        
        // Active bookings (currently being used)
        $activeBookings = Booking::where('status', 'disetujui')
            ->where('tgl_mulai', '<=', now())
            ->where('tgl_selesai', '>=', now())
            ->count();

        return [
            Stat::make('Total Kendaraan', $totalVehicles)
                ->description('Kendaraan tersedia')
                ->descriptionIcon('heroicon-m-truck')
                ->color('success'),
                
            Stat::make('Total Booking', $totalBookings)
                ->description('Semua periode')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('primary'),
                
            Stat::make('Sedang Digunakan', $activeBookings)
                ->description('Kendaraan aktif')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('warning'),
                
            Stat::make('Menunggu Approval', $pendingApprovals)
                ->description('Perlu persetujuan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
                
            Stat::make('Disetujui', $approvedBookings)
                ->description('Total approved')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
