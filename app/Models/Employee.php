<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'pin',
        'name',
        'privilege',
        'password',
        'rfid',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class, 'employee_pin', 'pin')->where('device_id', $this->device_id);
    }
    
    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'employee_shifts')
            ->withPivot('date', 'status')
            ->withTimestamps();
    }
}
