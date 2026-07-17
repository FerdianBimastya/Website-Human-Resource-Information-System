@extends('layouts.app')
@section('title','Cuti Saya')
@section('page_title','Pengajuan Cuti Saya')

@section('page_actions')
    <a href="{{ route('leaves.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Ajukan Cuti Baru</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead><tr><th>No</th><th>Jenis Cuti</th><th>Mulai</th><th>Selesai</th><th>Alasan</th><th>Status</th><th>Keterangan Penolakan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($leaves as $i => $leave)
                        <tr>
                            <td>{{ $leaves->firstItem() + $i }}</td>
                            <td>{{ str_replace('_',' ', ucfirst($leave->leave_type)) }}</td>
                            <td>{{ date('d-m-Y', strtotime($leave->start_date)) }}</td>
                            <td>{{ date('d-m-Y', strtotime($leave->end_date)) }}</td>
                            <td>{{ Str::limit($leave->reason, 50) }}</td>
                            <td>
                                @if($leave->status==='pending') <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($leave->status==='approved') <span class="badge bg-success">Disetujui</span>
                                @else <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td><small class="text-danger">{{ $leave->rejection_reason ?? '-' }}</small></td>
                            <td>
                                @if($leave->status === 'pending')
                                    <form action="{{ route('leaves.destroy', $leave->id) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan cuti ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Batalkan</button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada pengajuan cuti.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($leaves->hasPages())<div class="card-footer bg-white">{{ $leaves->links() }}</div>@endif
</div>
@endsection
