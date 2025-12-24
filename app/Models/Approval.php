<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Approval extends Model
{
    use LogsActivity;

    protected $fillable = [
        'booking_id',
        'approver_id',
        'level',
        'status',
        'catatan',
        'tanggal_approval',
    ];

    protected $casts = [
        'tanggal_approval' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['booking_id', 'approver_id', 'level', 'status'])
            ->logOnlyDirty();
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
