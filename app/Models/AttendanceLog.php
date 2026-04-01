<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'employee_pin',
        'scan_time',
        'verify_mode',
        'status_scan',
    ];

    protected $casts = [
        'scan_time' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_pin', 'pin')->where('device_id', $this->device_id);
    }
}
