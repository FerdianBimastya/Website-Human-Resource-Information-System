<?php

namespace App\Http\Controllers;

use App\Models\Overtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OvertimeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Karyawan: Hanya bisa lihat pengajuan lembur mereka sendiri
        if ($user->isKaryawan() && $user->employee) {
            $overtimes = Overtime::where('employee_id', $user->employee->id)
                ->orderBy('date', 'desc')->paginate(10);
            return view('overtimes.index_karyawan', compact('overtimes'));
        }

        // Admin & HRD: Lihat semua pengajuan lembur untuk persetujuan
        $search = $request->input('search');
        $status = $request->input('status');
        $overtimes = Overtime::with('employee')
            ->when($search, fn($q) => $q->whereHas('employee', fn($eq) => $eq->where('name', 'like', "%$search%")))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('date', 'desc')->paginate(10)->withQueryString();

        return view('overtimes.index', compact('overtimes', 'search', 'status'));
    }

    public function create()
    {
        return view('overtimes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'   => 'required|date',
            'hours'  => 'required|numeric|min:0.5|max:12',
            'reason' => 'required|string|min:10',
        ]);

        Overtime::create([
            'employee_id' => Auth::user()->employee->id,
            'date'        => $request->date,
            'hours'       => $request->hours,
            'reason'      => $request->reason,
            'status'      => 'pending',
        ]);

        return redirect()->route('overtimes.index')->with('success', 'Pengajuan lembur berhasil dikirim.');
    }

    public function approve(Overtime $overtime)
    {
        $overtime->update(['status' => 'approved', 'approved_by' => Auth::id()]);
        return back()->with('success', 'Lembur telah disetujui.');
    }

    public function reject(Overtime $overtime)
    {
        $overtime->update(['status' => 'rejected', 'approved_by' => Auth::id()]);
        return back()->with('success', 'Lembur telah ditolak.');
    }

    public function destroy(Overtime $overtime)
    {
        if ($overtime->status !== 'pending') {
            return back()->with('error', 'Lembur yang sudah diproses tidak dapat dihapus.');
        }
        $overtime->delete();
        return back()->with('success', 'Pengajuan lembur berhasil dibatalkan.');
    }
}
