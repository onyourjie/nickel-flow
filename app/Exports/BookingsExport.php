<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $query;

    public function __construct($query = null)
    {
        $this->query = $query;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = $this->query ?? Booking::query();
        
        return $query->with(['user', 'vehicle', 'driver', 'approvals.approver'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * @var Booking $booking
     */
    public function map($booking): array
    {
        $level1Approval = $booking->level1Approval();
        $level2Approval = $booking->level2Approval();

        return [
            $booking->id,
            $booking->user->name ?? '-',
            $booking->vehicle->nama ?? '-',
            $booking->vehicle->plat_nomor ?? '-',
            $booking->driver->nama ?? '-',
            $booking->tgl_mulai?->format('d/m/Y H:i') ?? '-',
            $booking->tgl_selesai?->format('d/m/Y H:i') ?? '-',
            $booking->tujuan,
            $booking->keperluan ?? '-',
            $booking->status,
            $level1Approval?->first()?->approver?->name ?? '-',
            $level1Approval?->first()?->status ?? 'pending',
            $level2Approval?->first()?->approver?->name ?? '-',
            $level2Approval?->first()?->status ?? 'pending',
            $booking->bbm_awal ?? '-',
            $booking->bbm_akhir ?? '-',
            $booking->konsumsi ?? '-',
            $booking->km_awal ?? '-',
            $booking->km_akhir ?? '-',
            $booking->jarak_tempuh ?? '-',
            $booking->catatan ?? '-',
            $booking->created_at->format('d/m/Y H:i'),
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Pemohon',
            'Kendaraan',
            'No. Plat',
            'Driver',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Tujuan',
            'Keperluan',
            'Status Booking',
            'Approver Level 1',
            'Status Level 1',
            'Approver Level 2',
            'Status Level 2',
            'BBM Awal (L)',
            'BBM Akhir (L)',
            'Konsumsi BBM (L)',
            'KM Awal',
            'KM Akhir',
            'Jarak Tempuh (km)',
            'Catatan',
            'Tanggal Dibuat',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function title(): string
    {
        return 'Laporan Booking Kendaraan';
    }
}
