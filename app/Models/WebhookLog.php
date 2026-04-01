<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'type',
        'payload',
        'response_status',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
