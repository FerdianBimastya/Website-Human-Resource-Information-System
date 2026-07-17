@extends('layouts.app')
@section('title','Lembur Saya')
@section('page_title','Pengajuan Lembur Saya')

@section('page_actions')
    <a href="{{ route('overtimes.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Ajukan Lembur</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead><tr><th>No</th><th>Tanggal</th><th>Jam Lembur</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($overtimes as $i => $ot)
                        <tr>
                            <td>{{ $overtimes->firstItem() + $i }}</td>
                            <td>{{ date('d-m-Y', strtotime($ot->date)) }}</td>
                            <td>{{ $ot->hours }} jam</td>
                            <td>{{ Str::limit($ot->reason, 60) }}</td>
                            <td>
                                @if($ot->status==='pending') <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($ot->status==='approved') <span class="badge bg-success">Disetujui</span>
                                @else <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($ot->status === 'pending')
                                    <form action="{{ route('overtimes.destroy', $ot->id) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan lembur ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Batalkan</button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada pengajuan lembur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($overtimes->hasPages())<div class="card-footer bg-white">{{ $overtimes->links() }}</div>@endif
</div>
@endsection
