<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\WebhookLog;
use App\Models\AttendanceLog;
use App\Models\Employee;

class WebhookReceiverController extends Controller
{
    public function handleFingerspot(Request $request)
    {
        $payload = $request->all();
        
        // Basic validation
        if (!isset($payload['cloud_id']) || !isset($payload['type'])) {
            return response()->json(['success' => false, 'message' => 'Invalid payload format'], 400);
        }

        $device = Device::where('cloud_id', $payload['cloud_id'])->first();

        if (!$device) {
            return response()->json(['success' => false, 'message' => 'Device not found'], 404);
        }

        // Log the webhook
        $log = WebhookLog::create([
            'device_id' => $device->id,
            'type' => $payload['type'],
            'payload' => $payload,
            'response_status' => 200
        ]);

        try {
            // Process based on type
            switch ($payload['type']) {
                case 'attlog':
                    if (isset($payload['data']) && is_array($payload['data'])) {
                        // Sometimes it's a single record, sometimes batch. Assume single for this structure according to docs.
                        // Format: {"pin":"1", "scan":"2020-07-21 10:11", "verify":"1", "status_scan":"1"}
                        $data = $payload['data'];
                        if (isset($data['pin']) && isset($data['scan'])) {
                            AttendanceLog::create([
                                'device_id' => $device->id,
                                'employee_pin' => $data['pin'],
                                'scan_time' => $data['scan'], // Note: Ensure timezone aligns
                                'verify_mode' => $data['verify'] ?? 1,
                                'status_scan' => $data['status_scan'] ?? 0,
                            ]);
                        }
                    }
                    break;
                case 'get_userinfo':
                    if (isset($payload['data'])) {
                        $data = $payload['data'];
                        Employee::updateOrCreate(
                            [
                                'device_id' => $device->id,
                                'pin' => $data['pin']
                            ],
                            [
                                'name' => $data['name'] ?? null,
                                'privilege' => $data['privilege'] ?? 0,
                                'password' => $data['pwd'] ?? null,
                                'rfid' => $data['rfid'] ?? null,
                                // template intentionally left out from DB for security/storage concerns unless needed
                            ]
                        );
                    }
                    break;
                default:
                    // Handled generic logs
                    break;
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            $log->update(['response_status' => 500]);
            \Log::error('Webhook Processing Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Internal processing error'], 500);
        }
    }
}
