<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use App\Models\Division;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Overtime;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $announcements = Announcement::orderBy('date', 'desc')->take(5)->get();

        if ($user->role === 'admin' || $user->role === 'hrd') {
            // General HR stats
            $totalEmployees = Employee::where('status', 'aktif')->count();
            $totalDivisions = Division::count();
            $pendingLeaves = Leave::where('status', 'pending')->count();
            $pendingOvertimes = Overtime::where('status', 'pending')->count();

            // Attendance today summary
            $today = date('Y-m-d');
            $todayHadir = Attendance::where('date', $today)->where('status', 'hadir')->count();
            $todaySakit = Attendance::where('date', $today)->where('status', 'sakit')->count();
            $todayIzin = Attendance::where('date', $today)->where('status', 'izin')->count();
            $todayAlpa = Attendance::where('date', $today)->where('status', 'alpa')->count();
            $notClockedIn = max(0, $totalEmployees - ($todayHadir + $todaySakit + $todayIzin + $todayAlpa));

            return view('dashboard.admin', compact(
                'totalEmployees',
                'totalDivisions',
                'pendingLeaves',
                'pendingOvertimes',
                'todayHadir',
                'todaySakit',
                'todayIzin',
                'todayAlpa',
                'notClockedIn',
                'announcements'
            ));
        } else {
            // Karyawan dashboard
            $employee = $user->employee;

            if (!$employee) {
                Auth::logout();
                return redirect()->route('login')->withErrors(['email' => 'Profil karyawan tidak ditemukan. Hubungi admin.']);
            }

            $today = date('Y-m-d');
            $attendanceToday = Attendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            $approvedLeaves = Leave::where('employee_id', $employee->id)->where('status', 'approved')->count();
            $pendingLeavesCount = Leave::where('employee_id', $employee->id)->where('status', 'pending')->count();

            $totalOvertimeHours = Overtime::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->sum('hours');

            $recentAttendances = Attendance::where('employee_id', $employee->id)
                ->orderBy('date', 'desc')
                ->take(5)
                ->get();

            return view('dashboard.karyawan', compact(
                'employee',
                'attendanceToday',
                'approvedLeaves',
                'pendingLeavesCount',
                'totalOvertimeHours',
                'recentAttendances',
                'announcements'
            ));
        }
    }
}
