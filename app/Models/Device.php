<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'cloud_id',
        'name',
        'status',
        'expired_at',
        'fingerspot_api_token',
    ];
    
    protected $casts = [
        'status' => 'boolean',
        'expired_at' => 'datetime',
    ];
    
    public function users()
    {
        return $this->belongsToMany(User::class, 'device_users');
    }
    
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    
    public function webhooks()
    {
        return $this->hasMany(Webhook::class);
    }
    
    public function webhookLogs()
    {
        return $this->hasMany(WebhookLog::class);
    }
    
    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class);
    }
    
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
    
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')
            ->where('expired_at', '>', now())
            ->latestOfMany('expired_at');
    }
    
    public function isExpired()
    {
        return !$this->expired_at || $this->expired_at->isPast();
    }
}
