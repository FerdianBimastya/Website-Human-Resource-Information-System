<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isKaryawan()) {
            $employee = $user->employee;
            $attendances = Attendance::where('employee_id', $employee->id)
                ->orderBy('date', 'desc')
                ->paginate(15);
            return view('attendances.index_karyawan', compact('attendances'));
        }

        // Admin / HRD view
        $search    = $request->input('search');
        $date      = $request->input('date', date('Y-m-d'));
        $attendances = Attendance::with('employee')
            ->when($search, fn($q) => $q->whereHas('employee', fn($eq) => $eq->where('name', 'like', "%$search%")))
            ->when($date, fn($q) => $q->where('date', $date))
            ->orderBy('date', 'desc')
            ->paginate(15)->withQueryString();

        return view('attendances.index', compact('attendances', 'search', 'date'));
    }

    public function checkIn(Request $request)
    {
        $user     = Auth::user();
        $employee = $user->employee;
        $today    = date('Y-m-d');

        $existing = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();
        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        Attendance::create([
            'employee_id' => $employee->id,
            'date'        => $today,
            'check_in'    => date('H:i:s'),
            'status'      => 'hadir',
            'notes'       => $request->input('notes'),
        ]);

        return back()->with('success', 'Absen masuk berhasil dicatat pukul ' . date('H:i:s'));
    }

    public function checkOut(Request $request)
    {
        $user       = Auth::user();
        $employee   = $user->employee;
        $today      = date('Y-m-d');
        $attendance = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();

        if (!$attendance) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }
        if ($attendance->check_out) {
            return back()->with('error', 'Anda sudah melakukan absen pulang hari ini.');
        }

        $attendance->update(['check_out' => date('H:i:s')]);

        return back()->with('success', 'Absen pulang berhasil dicatat pukul ' . date('H:i:s'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'aktif')->get();
        return view('attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date'        => 'required|date',
            'check_in'    => 'nullable|date_format:H:i',
            'check_out'   => 'nullable|date_format:H:i',
            'status'      => 'required|in:hadir,sakit,izin,alpa',
            'notes'       => 'nullable|string',
        ]);

        Attendance::updateOrCreate(
            ['employee_id' => $request->employee_id, 'date' => $request->date],
            $request->except('_token')
        );

        return redirect()->route('attendances.index')->with('success', 'Data absensi berhasil disimpan.');
    }

    public function edit(Attendance $attendance)
    {
        $employees = Employee::where('status', 'aktif')->get();
        return view('attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'check_in'  => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status'    => 'required|in:hadir,sakit,izin,alpa',
            'notes'     => 'nullable|string',
        ]);

        $attendance->update($request->except('_token', '_method'));

        return redirect()->route('attendances.index')->with('success', 'Data absensi berhasil diperbarui.');
    }
}
