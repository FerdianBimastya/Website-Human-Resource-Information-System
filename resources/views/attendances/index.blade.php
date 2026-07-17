@extends('layouts.app')
@section('title','Kelola Absensi')
@section('page_title','Kelola Absensi')

@section('page_actions')
    <a href="{{ route('attendances.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Tambah Absensi</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form method="GET" action="{{ route('attendances.admin-hrd.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Cari nama karyawan..." value="{{ $search }}"></div>
            <div class="col-md-3"><input type="date" name="date" class="form-control" value="{{ $date }}"></div>
            <div class="col-auto">
                <button class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                <a href="{{ route('attendances.admin-hrd.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead><tr><th>No</th><th>Karyawan</th><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Keterangan</th><th class="text-center">Aksi</th></tr></thead>
                <tbody>
                    @forelse($attendances as $i => $att)
                        <tr>
                            <td>{{ $attendances->firstItem() + $i }}</td>
                            <td><strong>{{ $att->employee->name }}</strong></td>
                            <td>{{ date('d-m-Y', strtotime($att->date)) }}</td>
                            <td>{{ $att->check_in ? date('H:i', strtotime($att->check_in)) : '-' }}</td>
                            <td>{{ $att->check_out ? date('H:i', strtotime($att->check_out)) : '-' }}</td>
                            <td>
                                @php $colors = ['hadir'=>'success','sakit'=>'primary','izin'=>'warning','alpa'=>'danger']; @endphp
                                <span class="badge bg-{{ $colors[$att->status] ?? 'secondary' }}">{{ ucfirst($att->status) }}</span>
                            </td>
                            <td><small>{{ $att->notes ?? '-' }}</small></td>
                            <td class="text-center">
                                <a href="{{ route('attendances.edit', $att->id) }}" class="btn btn-sm btn-info text-white"><i class="fa-solid fa-pen-to-square"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data absensi.</td></tr>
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
