<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Employee;
use App\Models\EmployeeShift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = auth()->user()->shifts;
        return view('user.shifts.index', compact('shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'color' => 'nullable|string',
        ]);

        auth()->user()->shifts()->create($request->all());

        return redirect()->route('user.shifts.index')->with('success', 'Shift created successfully!');
    }

    public function assignView()
    {
        $shifts = auth()->user()->shifts;
        $devices = auth()->user()->devices;
        $employees = Employee::whereIn('device_id', $devices->pluck('id'))->get();

        return view('user.shifts.assign', compact('shifts', 'employees'));
    }

    public function assignStore(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'shift_id' => 'required|exists:shifts,id',
            'date' => 'required|date',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $shift = Shift::findOrFail($request->shift_id);

        if ($shift->user_id !== auth()->id() || !auth()->user()->devices->contains($employee->device_id)) {
            abort(403);
        }

        EmployeeShift::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => $request->date,
            ],
            [
                'shift_id' => $shift->id,
                'status' => 'scheduled'
            ]
        );

        return redirect()->route('user.shifts.index')->with('success', 'Shift assigned successfully!');
    }
}
