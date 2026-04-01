<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\FingerspotService;
use App\Models\Device;
use App\Models\ApiTestLog;
use Illuminate\Http\Request;

class ApiTestController extends Controller
{
    private $fingerspotService;

    public function __construct(FingerspotService $fingerspotService)
    {
        $this->fingerspotService = $fingerspotService;
    }

    public function index()
    {
        $devices = auth()->user()->devices;
        return view('user.api-test.index', compact('devices'));
    }

    public function testEndpoint(Request $request)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'endpoint' => 'required|string',
        ]);

        $device = Device::findOrFail($request->device_id);
        
        if (!auth()->user()->devices->contains($device->id)) {
            abort(403);
        }

        if ($device->isExpired()) {
            return response()->json(['success' => false, 'message' => 'Device subscription has expired. Please renew.'], 403);
        }

        $cloudId = $device->cloud_id;
        $response = [];

        try {
            switch ($request->endpoint) {
                case 'get_attlog':
                    $request->validate(['start_date' => 'required|date', 'end_date' => 'required|date']);
                    $response = $this->fingerspotService->getAttlog($cloudId, date('YmdHi', strtotime($request->start_date)), date('YmdHi', strtotime($request->end_date)));
                    break;
                case 'get_userinfo':
                    $request->validate(['pin' => 'required']);
                    $response = $this->fingerspotService->getUserinfo($cloudId, $request->pin);
                    break;
                case 'set_userinfo':
                    $request->validate(['pin' => 'required', 'name' => 'required']);
                    $response = $this->fingerspotService->setUserinfo($cloudId, $request->pin, $request->name, $request->privilege ?? 0, $request->password ?? '', $request->rfid ?? '', $request->template ?? '');
                    break;
                case 'delete_userinfo':
                    $request->validate(['pin' => 'required']);
                    $response = $this->fingerspotService->deleteUserinfo($cloudId, $request->pin);
                    break;
                case 'get_all_pin':
                    $response = $this->fingerspotService->getAllPin($cloudId);
                    break;
                case 'set_time':
                    $response = $this->fingerspotService->setTime($cloudId, $request->timezone);
                    break;
                case 'reg_online':
                    $request->validate(['pin' => 'required', 'verification' => 'required|integer']);
                    $response = $this->fingerspotService->regOnline($cloudId, $request->pin, $request->verification);
                    break;
                case 'restart_device':
                    $response = $this->fingerspotService->restartDevice($cloudId);
                    break;
                case 'get_device':
                    $response = $this->fingerspotService->getDevice($cloudId);
                    break;
                default:
                    return response()->json(['success' => false, 'message' => 'Unknown endpoint']);
            }

            // Log the request
            ApiTestLog::create([
                'device_id' => $device->id,
                'user_id' => auth()->id(),
                'endpoint' => $request->endpoint,
                'request_body' => $request->except('_token'),
                'response_body' => $response,
                'status_code' => 200
            ]);

            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
