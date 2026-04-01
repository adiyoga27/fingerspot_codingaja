<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FingerspotService
{
    protected $apiUrl;
    protected $apiToken;

    public function __construct()
    {
        $this->apiUrl = config('fingerspot.api_url');
        $this->apiToken = config('fingerspot.api_token');
    }

    protected function request($endpoint, $data = [])
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])->post($this->apiUrl . '/' . $endpoint, $data);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Fingerspot API Error: ' . $e->getMessage(), [
                'endpoint' => $endpoint,
                'data' => $data
            ]);

            return [
                'success' => false,
                'message' => 'Connection to Fingerspot failed: ' . $e->getMessage()
            ];
        }
    }

    public function getAttlog($cloudId, $startDate, $endDate)
    {
        return $this->request('get_attlog', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    public function getUserinfo($cloudId, $pin)
    {
        return $this->request('get_userinfo', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId,
            'pin' => $pin
        ]);
    }

    public function setUserinfo($cloudId, $pin, $name, $privilege = 0, $password = '', $rfid = '', $template = '')
    {
        $userData = [
            'pin' => $pin,
            'name' => $name,
            'privilege' => $privilege,
            'pwd' => $password,
            'rfid' => $rfid,
            'template' => $template
        ];

        return $this->request('set_userinfo', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId,
            'data' => [$userData]
        ]);
    }

    public function deleteUserinfo($cloudId, $pin)
    {
        return $this->request('delete_userinfo', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId,
            'pin' => $pin
        ]);
    }

    public function getAllPin($cloudId)
    {
        return $this->request('get_all_pin', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId
        ]);
    }

    public function setTime($cloudId, $timezone = null)
    {
        $data = [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId
        ];
        
        if ($timezone) {
            $data['timezone'] = $timezone;
        }

        return $this->request('set_time', $data);
    }

    public function regOnline($cloudId, $pin, $verificationMode)
    {
        return $this->request('reg_online', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId,
            'pin' => $pin,
            'verification' => $verificationMode
        ]);
    }

    public function restartDevice($cloudId)
    {
        return $this->request('restart_device', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId
        ]);
    }

    public function getDevice($cloudId)
    {
        return $this->request('get_device', [
            'trans_id' => uniqid('trans_'),
            'cloud_id' => $cloudId
        ]);
    }
}
