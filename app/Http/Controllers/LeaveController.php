<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Karyawan: Hanya bisa lihat pengajuan cuti mereka sendiri
        if ($user->isKaryawan() && $user->employee) {
            $leaves = Leave::where('employee_id', $user->employee->id)
                ->orderBy('created_at', 'desc')->paginate(10);
            return view('leaves.index_karyawan', compact('leaves'));
        }

        // Admin & HRD: Lihat semua pengajuan cuti untuk persetujuan
        $search = $request->input('search');
        $status = $request->input('status');
        $leaves = Leave::with('employee')
            ->when($search, fn($q) => $q->whereHas('employee', fn($eq) => $eq->where('name', 'like', "%$search%")))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('leaves.index', compact('leaves', 'search', 'status'));
    }

    public function create()
    {
        return view('leaves.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|in:tahunan,sakit,melahirkan,alasan_penting',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string|min:10',
        ]);

        Leave::create([
            'employee_id' => Auth::user()->employee->id,
            'leave_type'  => $request->leave_type,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'reason'      => $request->reason,
            'status'      => 'pending',
        ]);

        return redirect()->route('leaves.index')->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan.');
    }

    public function approve(Leave $leave)
    {
        $leave->update(['status' => 'approved', 'approved_by' => Auth::id()]);
        return back()->with('success', 'Pengajuan cuti telah disetujui.');
    }

    public function reject(Request $request, Leave $leave)
    {
        $request->validate(['rejection_reason' => 'required|string|min:5']);
        $leave->update([
            'status'           => 'rejected',
            'approved_by'      => Auth::id(),
            'rejection_reason' => $request->rejection_reason,
        ]);
        return back()->with('success', 'Pengajuan cuti telah ditolak.');
    }

    public function destroy(Leave $leave)
    {
        if (Auth::user()->isKaryawan() && $leave->employee_id !== Auth::user()->employee->id) {
            abort(403);
        }
        if ($leave->status !== 'pending') {
            return back()->with('error', 'Cuti yang sudah diproses tidak dapat dihapus.');
        }
        $leave->delete();
        return back()->with('success', 'Pengajuan cuti berhasil dibatalkan.');
    }
}
