<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Division;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $divisionId = $request->input('division_id');
        $status = $request->input('status');

        $employees = Employee::with(['division', 'position'])
            ->when($search, fn($q) => $q->where('name', 'like', "%$search%")->orWhere('employee_code', 'like', "%$search%"))
            ->when($divisionId, fn($q) => $q->where('division_id', $divisionId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->paginate(10)->withQueryString();

        $divisions = Division::all();

        return view('employees.index', compact('employees', 'divisions', 'search', 'divisionId', 'status'));
    }

    public function create()
    {
        $divisions = Division::all();
        $positions = Position::all();
        return view('employees.create', compact('divisions', 'positions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_code'             => 'required|string|max:50|unique:employees,employee_code',
            'name'                      => 'required|string|max:255',
            'email'                     => 'required|email|unique:employees,email|unique:users,email',
            'phone'                     => 'nullable|string|max:20',
            'address'                   => 'nullable|string',
            'gender'                    => 'required|in:L,P',
            'joining_date'              => 'required|date',
            'status'                    => 'required|in:aktif,nonaktif',
            'division_id'               => 'required|exists:divisions,id',
            'position_id'               => 'required|exists:positions,id',
        ]);

        // Auto-create user account for the employee
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make('password'), // Default password
            'role'     => 'karyawan',
        ]);

        Employee::create([
            'user_id'       => $user->id,
            'employee_code' => $request->employee_code,
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'gender'        => $request->gender,
            'joining_date'  => $request->joining_date,
            'status'        => $request->status,
            'division_id'   => $request->division_id,
            'position_id'   => $request->position_id,
        ]);

        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan. Akun login otomatis dibuat dengan password default: password');
    }

    public function show(Employee $employee)
    {
        $employee->load(['division', 'position', 'attendances', 'leaves', 'overtimes', 'payrolls']);
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $divisions = Division::all();
        $positions = Position::all();
        return view('employees.edit', compact('employee', 'divisions', 'positions'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'employee_code' => 'required|string|max:50|unique:employees,employee_code,' . $employee->id,
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:employees,email,' . $employee->id . '|unique:users,email,' . $employee->user_id,
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string',
            'gender'        => 'required|in:L,P',
            'joining_date'  => 'required|date',
            'status'        => 'required|in:aktif,nonaktif',
            'division_id'   => 'required|exists:divisions,id',
            'position_id'   => 'required|exists:positions,id',
        ]);

        $employee->update($request->except('_token', '_method'));

        // Sync user account name/email
        if ($employee->user) {
            $employee->user->update(['name' => $request->name, 'email' => $request->email]);
        }

        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        try {
            $employee->delete();
            return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('employees.index')->with('error', 'Gagal menghapus karyawan.');
        }
    }
}
