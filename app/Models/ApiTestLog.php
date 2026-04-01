<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiTestLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'user_id',
        'endpoint',
        'request_body',
        'response_body',
        'status_code',
    ];

    protected $casts = [
        'request_body' => 'array',
        'response_body' => 'array',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
