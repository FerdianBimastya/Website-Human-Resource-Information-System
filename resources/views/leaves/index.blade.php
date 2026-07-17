@extends('layouts.app')
@section('title','Kelola Cuti')
@section('page_title','Kelola Pengajuan Cuti')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form method="GET" action="{{ route('leaves.admin-hrd.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Cari nama karyawan..." value="{{ $search }}"></div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    @foreach(['pending','approved','rejected'] as $s)
                        <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                <a href="{{ route('leaves.admin-hrd.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle" style="font-size:.9rem;">
                <thead><tr><th>No</th><th>Karyawan</th><th>Jenis Cuti</th><th>Mulai</th><th>Selesai</th><th>Alasan</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
                <tbody>
                    @forelse($leaves as $i => $leave)
                        <tr>
                            <td>{{ $leaves->firstItem() + $i }}</td>
                            <td><strong>{{ $leave->employee->name }}</strong></td>
                            <td>{{ str_replace('_',' ', ucfirst($leave->leave_type)) }}</td>
                            <td>{{ date('d-m-Y', strtotime($leave->start_date)) }}</td>
                            <td>{{ date('d-m-Y', strtotime($leave->end_date)) }}</td>
                            <td>{{ Str::limit($leave->reason, 50) }}</td>
                            <td>
                                @if($leave->status==='pending') <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($leave->status==='approved') <span class="badge bg-success">Disetujui</span>
                                @else <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($leave->status === 'pending')
                                    <form action="{{ route('leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-xs btn-success btn-sm" title="Setujui"><i class="fa-solid fa-check"></i> Setujui</button>
                                    </form>
                                    <button class="btn btn-xs btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}"><i class="fa-solid fa-xmark"></i> Tolak</button>
                                    <!-- Reject Modal -->
                                    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1">
                                        <div class="modal-dialog"><div class="modal-content">
                                            <div class="modal-header"><h5 class="modal-title">Tolak Cuti: {{ $leave->employee->name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <form action="{{ route('leaves.reject', $leave->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <label class="form-label fw-semibold">Alasan Penolakan</label>
                                                    <textarea name="rejection_reason" class="form-control" rows="3" required placeholder="Berikan alasan penolakan..."></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Tolak Cuti</button>
                                                </div>
                                            </form>
                                        </div></div>
                                    </div>
                                @else
                                    <span class="text-muted small">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada pengajuan cuti.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($leaves->hasPages())<div class="card-footer bg-white">{{ $leaves->links() }}</div>@endif
</div>
@endsection
