<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Payroll;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $employees = Employee::where('status', 'aktif')->get();
        return view('reports.index', compact('employees'));
    }

    public function attendance(Request $request)
    {
        $request->validate(['month' => 'required|integer|between:1,12', 'year' => 'required|integer|min:2020']);
        $month = $request->month;
        $year  = $request->year;

        $attendances = Attendance::with('employee')
            ->whereYear('date', $year)->whereMonth('date', $month)
            ->orderBy('date')->get();

        return view('reports.attendance', compact('attendances', 'month', 'year'));
    }

    public function leaves(Request $request)
    {
        $request->validate(['month' => 'required|integer|between:1,12', 'year' => 'required|integer|min:2020']);
        $month = $request->month;
        $year  = $request->year;

        $leaves = Leave::with('employee')
            ->where('status', 'approved')
            ->whereYear('start_date', $year)->whereMonth('start_date', $month)
            ->orderBy('start_date')->get();

        return view('reports.leaves', compact('leaves', 'month', 'year'));
    }

    public function payroll(Request $request)
    {
        $request->validate(['month' => 'required|integer|between:1,12', 'year' => 'required|integer|min:2020']);
        $month = $request->month;
        $year  = $request->year;

        $payrolls = Payroll::with('employee.division', 'employee.position')
            ->where('month', $month)->where('year', $year)
            ->orderBy('employee_id')->get();

        return view('reports.payroll', compact('payrolls', 'month', 'year'));
    }
}
