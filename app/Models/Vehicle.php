<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Vehicle extends Model
{
    use LogsActivity;

    protected $fillable = [
        'nama',
        'plat_nomor',
        'jenis',
        'asal',
        'region_id',
        'konsumsi_bbm',
        'jadwal_service_terakhir',
        'jadwal_service_berikutnya',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'jadwal_service_terakhir' => 'date',
        'jadwal_service_berikutnya' => 'date',
        'konsumsi_bbm' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama', 'plat_nomor', 'jenis', 'asal', 'status'])
            ->logOnlyDirty();
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function isAvailable($startDate, $endDate, $excludeBookingId = null)
    {
        $query = $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'rejected')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tgl_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tgl_selesai', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('tgl_mulai', '<=', $startDate)
                            ->where('tgl_selesai', '>=', $endDate);
                    });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->count() === 0;
    }
}
