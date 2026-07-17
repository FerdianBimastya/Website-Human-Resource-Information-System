@extends('layouts.app')
@section('title','Kelola Lembur')
@section('page_title','Kelola Pengajuan Lembur')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form method="GET" class="row g-2 align-items-center">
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
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle" style="font-size:.9rem;">
                <thead><tr><th>No</th><th>Karyawan</th><th>Tanggal</th><th>Jam</th><th>Alasan</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
                <tbody>
                    @forelse($overtimes as $i => $ot)
                        <tr>
                            <td>{{ $overtimes->firstItem() + $i }}</td>
                            <td><strong>{{ $ot->employee->name }}</strong></td>
                            <td>{{ date('d-m-Y', strtotime($ot->date)) }}</td>
                            <td>{{ $ot->hours }} jam</td>
                            <td>{{ Str::limit($ot->reason, 60) }}</td>
                            <td>
                                @if($ot->status==='pending') <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($ot->status==='approved') <span class="badge bg-success">Disetujui</span>
                                @else <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($ot->status === 'pending')
                                    <form action="{{ route('overtimes.approve', $ot->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i> Setujui</button>
                                    </form>
                                    <form action="{{ route('overtimes.reject', $ot->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak lembur ini?')">
                                        @csrf
                                        <button class="btn btn-sm btn-danger"><i class="fa-solid fa-xmark"></i> Tolak</button>
                                    </form>
                                @else
                                    <span class="text-muted small">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pengajuan lembur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($overtimes->hasPages())<div class="card-footer bg-white">{{ $overtimes->links() }}</div>@endif
</div>
@endsection
