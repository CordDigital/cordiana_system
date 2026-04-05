<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeavePermission;
use Illuminate\Http\Request;

class LeavePermissionController extends Controller
{

    public function index()
    {
        $leave_permissions = LeavePermission::with('employee')->get(); // جلب كل الأذونات مع بيانات الموظفين
        return view('leave_permissions.index', compact('leave_permissions'));
    }

    /**
     * Create a new permission for an employee.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function create(Request $request)
    {
        $employees = Employee::all()->pluck('name','id');

        return view('leave_permissions.create', compact('employees'));
    }

    /**
     * Store a newly created permission.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'used_hours' => 'required|numeric|min:0.5|max:4',
        ]);

        $employeeId = $request->input('employee_id');
        $usedHours = $request->input('used_hours');
        $currentMonth = now()->format('Y-m');

        // احصل على الإذن الحالي للموظف للشهر الحالي
        $permission = LeavePermission::firstOrCreate(
            ['employee_id' => $employeeId, 'month' => $currentMonth],
            ['used_hours' => 0, 'remaining_hours' => 4]
        );
        if($permission) {
            if ($permission->remaining_hours >= $usedHours) {
                $permission->used_hours += $usedHours;
                $permission->remaining_hours -= $usedHours;
                $permission->save();
                return redirect()->route('leave_permission.index')->with('success', 'Permission updated successfully.');
            }
            else{

                return redirect()->route('leave_permission.index')->with('error', 'Not enough remaining hours.');
            }

        }

        // Create a new permission
        LeavePermission::create([
            'employee_id' => $employeeId,
            'used_hours' => $usedHours,
            'remaining_hours' => max(4 - $usedHours, 0),
            'month' => $currentMonth,
        ]);

        return redirect()->route('leave_permission.index')->with('success', 'Permission created successfully.');
    }

    public function update(Request $request)
    {
        $employeeId = $request->input('employee_id');
        $usedHours = $request->input('used_hours');
        $currentMonth = now()->format('Y-m');

        // احصل على الإذن الحالي للموظف للشهر الحالي
        $permission = LeavePermission::firstOrCreate(
            ['employee_id' => $employeeId, 'month' => $currentMonth],
            ['used_hours' => 0, 'remaining_hours' => 4]
        );

        if ($permission->remaining_hours >= $usedHours) {
            $permission->used_hours += $usedHours;
            $permission->remaining_hours -= $usedHours;
            $permission->save();


            return redirect()->route('leave_permission.index')->with('success', 'Permission updated successfully.');
        }

        return response()->json(['message' => 'Not enough remaining hours.'], 400);
    }

}
