<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;

// ─── Guest Routes ──────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [LoginController::class, 'showLoginForm']);
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// ─── Authenticated Routes ───────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (all roles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ─── Admin-only Routes ────────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['create', 'store', 'show']);
    });

    // ─── Admin + HRD Routes ───────────────────────────────────────────────────
    Route::middleware('role:admin,hrd')->group(function () {
        Route::resource('divisions', DivisionController::class)->except(['show']);
        Route::resource('positions', PositionController::class)->except(['show']);
        Route::resource('employees', EmployeeController::class);

        // Attendance management (Admin/HRD can CRUD, karyawan can checkin/out)
        Route::get('/attendances/manage', [AttendanceController::class, 'index'])->name('attendances.admin-hrd.index');
        Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
        Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::get('/attendances/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
        Route::put('/attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');

        // Leave approvals
        Route::get('/leaves-approval', [LeaveController::class, 'index'])->name('leaves.admin-hrd.index');
        Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

        // Overtime approvals
        Route::get('/overtimes-approval', [OvertimeController::class, 'index'])->name('overtimes.admin-hrd.index');
        Route::post('/overtimes/{overtime}/approve', [OvertimeController::class, 'approve'])->name('overtimes.approve');
        Route::post('/overtimes/{overtime}/reject', [OvertimeController::class, 'reject'])->name('overtimes.reject');

        // Payroll management
        Route::get('/payrolls/manage', [PayrollController::class, 'index'])->name('payrolls.index');
        Route::get('/payrolls/create', [PayrollController::class, 'create'])->name('payrolls.create');
        Route::post('/payrolls', [PayrollController::class, 'store'])->name('payrolls.store');
        Route::post('/payrolls/{payroll}/paid', [PayrollController::class, 'markPaid'])->name('payrolls.paid');
        Route::delete('/payrolls/{payroll}', [PayrollController::class, 'destroy'])->name('payrolls.destroy');
        Route::get('/api/employees/{employee}/payroll-data', [PayrollController::class, 'getEmployeeData'])->name('payrolls.employee-data');

        // Announcements
        Route::get('/announcements/manage', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::resource('announcements', AnnouncementController::class)->except(['show','index']);

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/reports/leaves', [ReportController::class, 'leaves'])->name('reports.leaves');
        Route::get('/reports/payroll', [ReportController::class, 'payroll'])->name('reports.payroll');
    });

    // Shared payroll detail and print routes for all authenticated users
    Route::get('/payrolls/{payroll}', [PayrollController::class, 'show'])->name('payrolls.show');
    Route::get('/payrolls/{payroll}/print', [PayrollController::class, 'print'])->name('payrolls.print');

    // ─── Karyawan Routes ──────────────────────────────────────────────────────
    Route::middleware('role:karyawan')->group(function () {
        // Attendance self-service
        Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.karyawan.index');
        Route::post('/attendances/checkin', [AttendanceController::class, 'checkIn'])->name('attendances.checkin');
        Route::post('/attendances/checkout', [AttendanceController::class, 'checkOut'])->name('attendances.checkout');

        // Leaves - Karyawan can submit and view their own leaves
        Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.karyawan.index');
        Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
        Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
        Route::delete('/leaves/{leave}', [LeaveController::class, 'destroy'])->name('leaves.destroy');

        // Overtimes - Karyawan can submit and view their own overtimes
        Route::get('/overtimes', [OvertimeController::class, 'index'])->name('overtimes.karyawan.index');
        Route::get('/overtimes/create', [OvertimeController::class, 'create'])->name('overtimes.create');
        Route::post('/overtimes', [OvertimeController::class, 'store'])->name('overtimes.store');
        Route::delete('/overtimes/{overtime}', [OvertimeController::class, 'destroy'])->name('overtimes.destroy');

        // Payrolls (view only)
        Route::get('/payrolls', [PayrollController::class, 'index'])->name('payrolls.karyawan.index');

        // Announcements (view only)
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.karyawan.index');
    });
});
