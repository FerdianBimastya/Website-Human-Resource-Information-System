<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Overtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isKaryawan()) {
            $payrolls = Payroll::where('employee_id', $user->employee->id)
                ->orderByDesc('year')->orderByDesc('month')->paginate(12);
            return view('payrolls.index_karyawan', compact('payrolls'));
        }

        $search = $request->input('search');
        $month  = $request->input('month');
        $year   = $request->input('year', date('Y'));

        $payrolls = Payroll::with('employee')
            ->when($search, fn($q) => $q->whereHas('employee', fn($eq) => $eq->where('name', 'like', "%$search%")))
            ->when($month, fn($q) => $q->where('month', $month))
            ->when($year, fn($q) => $q->where('year', $year))
            ->orderByDesc('year')->orderByDesc('month')->paginate(15)->withQueryString();

        return view('payrolls.index', compact('payrolls', 'search', 'month', 'year'));
    }

    public function create()
    {
        $employees = Employee::with('position')->where('status', 'aktif')->get();
        $month     = date('m');
        $year      = date('Y');
        return view('payrolls.create', compact('employees', 'month', 'year'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month'       => 'required|integer|between:1,12',
            'year'        => 'required|integer|min:2020',
            'deductions'  => 'required|numeric|min:0',
        ]);

        $employee = Employee::with('position')->find($request->employee_id);

        // Calculate overtime pay (approved overtimes for the selected month/year)
        $overtimeHours = Overtime::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereYear('date', $request->year)
            ->whereMonth('date', $request->month)
            ->sum('hours');

        // Overtime rate = basic salary / 173 * 1.5
        $hourlyRate  = $employee->position->basic_salary / 173;
        $overtimePay = $hourlyRate * 1.5 * $overtimeHours;

        $basic    = $employee->position->basic_salary;
        $transp   = $employee->position->transportation_allowance;
        $meal     = $employee->position->meal_allowance;
        $deduct   = $request->deductions;
        $netSalary = ($basic + $transp + $meal + $overtimePay) - $deduct;

        Payroll::create([
            'employee_id'       => $employee->id,
            'month'             => $request->month,
            'year'              => $request->year,
            'basic_salary'      => $basic,
            'allowance_transport' => $transp,
            'allowance_meal'    => $meal,
            'overtime_pay'      => $overtimePay,
            'deductions'        => $deduct,
            'net_salary'        => $netSalary,
            'status'            => 'pending',
            'created_by'        => Auth::id(),
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Slip gaji berhasil dibuat.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee.division', 'employee.position');
        return view('payrolls.show', compact('payroll'));
    }

    public function markPaid(Payroll $payroll)
    {
        $payroll->update(['status' => 'paid']);
        return back()->with('success', 'Slip gaji telah ditandai sebagai sudah dibayar.');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return back()->with('success', 'Slip gaji berhasil dihapus.');
    }

    public function print(Payroll $payroll)
    {
        $payroll->load('employee.division', 'employee.position', 'creator');
        return view('payrolls.print', compact('payroll'));
    }

    public function getEmployeeData(Employee $employee)
    {
        $employee->load('position');
        return response()->json([
            'basic_salary'             => $employee->position->basic_salary,
            'transportation_allowance' => $employee->position->transportation_allowance,
            'meal_allowance'           => $employee->position->meal_allowance,
        ]);
    }
}
