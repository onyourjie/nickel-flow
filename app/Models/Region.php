<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Region extends Model
{
    use LogsActivity;

    protected $fillable = [
        'nama',
        'jenis',
        'alamat',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama', 'jenis', 'alamat'])
            ->logOnlyDirty();
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}
