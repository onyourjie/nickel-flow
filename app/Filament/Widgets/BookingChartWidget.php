<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class BookingChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Grafik Pemakaian Kendaraan per Bulan';
    
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // Get bookings for last 12 months
        $bookings = Booking::select(
            DB::raw('MONTH(tgl_mulai) as month'),
            DB::raw('YEAR(tgl_mulai) as year'),
            DB::raw('COUNT(*) as total')
        )
        ->where('tgl_mulai', '>=', now()->subMonths(12))
        ->groupBy('year', 'month')
        ->orderBy('year')
        ->orderBy('month')
        ->get();

        // Prepare data for chart
        $months = [];
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');
            $months[] = $monthName;
            
            // Find booking count for this month
            $booking = $bookings->first(function ($b) use ($date) {
                return $b->month == $date->month && $b->year == $date->year;
            });
            
            $data[] = $booking ? $booking->total : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Booking',
                    'data' => $data,
                    'backgroundColor' => '#f59e0b',
                    'borderColor' => '#f59e0b',
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
