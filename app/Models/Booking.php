<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Booking extends Model
{
    use LogsActivity;

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'driver_id',
        'tgl_mulai',
        'tgl_selesai',
        'tujuan',
        'keperluan',
        'bbm_awal',
        'bbm_akhir',
        'km_awal',
        'km_akhir',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tgl_mulai' => 'datetime',
        'tgl_selesai' => 'datetime',
        'bbm_awal' => 'decimal:2',
        'bbm_akhir' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['vehicle_id', 'driver_id', 'tgl_mulai', 'tgl_selesai', 'status'])
            ->logOnlyDirty();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class);
    }

    public function level1Approval()
    {
        return $this->hasOne(Approval::class)->where('level', 1);
    }

    public function level2Approval()
    {
        return $this->hasOne(Approval::class)->where('level', 2);
    }

    public function isFullyApproved()
    {
        return $this->approvals()->where('status', 'approved')->count() === 2;
    }

    public function hasAnyRejection()
    {
        return $this->approvals()->where('status', 'rejected')->exists();
    }

    public function getKonsumsiAttribute()
    {
        if ($this->bbm_awal && $this->bbm_akhir) {
            return $this->bbm_awal - $this->bbm_akhir;
        }
        return null;
    }

    public function getJarakTempuhAttribute()
    {
        if ($this->km_awal && $this->km_akhir) {
            return $this->km_akhir - $this->km_awal;
        }
        return null;
    }
}
