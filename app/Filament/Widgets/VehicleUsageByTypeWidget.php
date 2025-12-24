<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class VehicleUsageByTypeWidget extends ChartWidget
{
    protected static ?string $heading = 'Pemakaian Berdasarkan Jenis Kendaraan';
    
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $bookingsByType = Booking::select('vehicles.jenis', DB::raw('COUNT(*) as total'))
            ->join('vehicles', 'bookings.vehicle_id', '=', 'vehicles.id')
            ->groupBy('vehicles.jenis')
            ->get();

        $labels = $bookingsByType->pluck('jenis')->toArray();
        $data = $bookingsByType->pluck('total')->toArray();
        
        // Colors for chart
        $colors = ['#f59e0b', '#3b82f6', '#10b981', '#ef4444', '#8b5cf6', '#ec4899'];

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Booking',
                    'data' => $data,
                    'backgroundColor' => array_slice($colors, 0, count($data)),
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
