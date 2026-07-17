@extends('layouts.app')
@section('title','Riwayat Absensi Saya')
@section('page_title','Riwayat Absensi Saya')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead><tr><th>No</th><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @forelse($attendances as $i => $att)
                        <tr>
                            <td>{{ $attendances->firstItem() + $i }}</td>
                            <td>{{ date('d-m-Y', strtotime($att->date)) }}</td>
                            <td>{{ $att->check_in ? date('H:i', strtotime($att->check_in)) : '-' }}</td>
                            <td>{{ $att->check_out ? date('H:i', strtotime($att->check_out)) : '-' }}</td>
                            <td>
                                @php $colors = ['hadir'=>'success','sakit'=>'primary','izin'=>'warning','alpa'=>'danger']; @endphp
                                <span class="badge bg-{{ $colors[$att->status] ?? 'secondary' }}">{{ ucfirst($att->status) }}</span>
                            </td>
                            <td><small>{{ $att->notes ?? '-' }}</small></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($attendances->hasPages())
        <div class="card-footer bg-white">{{ $attendances->links() }}</div>
    @endif
</div>
@endsection
