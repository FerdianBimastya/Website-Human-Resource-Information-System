@extends('layouts.app')
@section('title', 'Detail Karyawan')
@section('page_title', 'Detail Karyawan')

@section('page_actions')
    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-info text-white me-2"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body text-center py-4" style="background: linear-gradient(135deg,#1f4068,#162447); border-radius: 8px;">
                <i class="fa-solid fa-user-tie fa-4x text-warning mb-3"></i>
                <h4 class="text-white mb-1">{{ $employee->name }}</h4>
                <span class="badge bg-warning text-dark">{{ $employee->employee_code }}</span>
                <div class="mt-3">
                    @if($employee->status === 'aktif')
                        <span class="badge bg-success fs-6">Aktif</span>
                    @else
                        <span class="badge bg-danger fs-6">Non-Aktif</span>
                    @endif
                </div>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Divisi</span><strong>{{ $employee->division->name }}</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Jabatan</span><strong>{{ $employee->position->name }}</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Gender</span><strong>{{ $employee->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Bergabung</span><strong>{{ date('d M Y', strtotime($employee->joining_date)) }}</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Email</span><strong>{{ $employee->email }}</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Telepon</span><strong>{{ $employee->phone ?? '-' }}</strong></li>
            </ul>
        </div>
    </div>
    <div class="col-md-8">
        <!-- Summary Stats -->
        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="card border-0 shadow-sm text-center p-3">
                    <h3 class="text-primary mb-1">{{ $employee->attendances->count() }}</h3>
                    <small class="text-muted">Total Absensi</small>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 shadow-sm text-center p-3">
                    <h3 class="text-success mb-1">{{ $employee->leaves->where('status','approved')->count() }}</h3>
                    <small class="text-muted">Cuti Disetujui</small>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 shadow-sm text-center p-3">
                    <h3 class="text-warning mb-1">{{ $employee->payrolls->count() }}</h3>
                    <small class="text-muted">Slip Gaji</small>
                </div>
            </div>
        </div>
        <!-- Salary Info -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header" style="background:#1f4068; color:white;"><i class="fa-solid fa-money-bill-wave me-2"></i>Informasi Gaji Jabatan</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-4 text-center border-end">
                        <div class="text-muted" style="font-size:.8rem;">Gaji Pokok</div>
                        <h6 class="text-primary mt-1">Rp {{ number_format($employee->position->basic_salary,0,',','.') }}</h6>
                    </div>
                    <div class="col-4 text-center border-end">
                        <div class="text-muted" style="font-size:.8rem;">Tunj. Transport</div>
                        <h6 class="text-success mt-1">Rp {{ number_format($employee->position->transportation_allowance,0,',','.') }}</h6>
                    </div>
                    <div class="col-4 text-center">
                        <div class="text-muted" style="font-size:.8rem;">Tunj. Makan</div>
                        <h6 class="text-success mt-1">Rp {{ number_format($employee->position->meal_allowance,0,',','.') }}</h6>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Payrolls -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white"><i class="fa-solid fa-file-invoice-dollar me-2"></i>Riwayat Slip Gaji Terakhir</div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Bulan</th><th>Gaji Bersih</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($employee->payrolls->sortByDesc('year')->take(5) as $pay)
                            <tr>
                                <td>{{ DateTime::createFromFormat('!m', $pay->month)->format('F') }} {{ $pay->year }}</td>
                                <td>Rp {{ number_format($pay->net_salary,0,',','.') }}</td>
                                <td><span class="badge bg-{{ $pay->status === 'paid' ? 'success' : 'warning' }}">{{ ucfirst($pay->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada slip gaji.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
