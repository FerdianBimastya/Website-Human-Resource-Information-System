@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard - Administrator & HRD')

@section('content')
<!-- Small boxes (Stat box) -->
<div class="row">
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box text-bg-primary mb-4 p-3 rounded">
            <div class="inner">
                <h3>{{ $totalEmployees }}</h3>
                <p>Karyawan Aktif</p>
            </div>
            <div class="icon position-absolute top-0 end-0 opacity-25 p-2" style="font-size: 4rem;">
                <i class="fa-solid fa-users"></i>
            </div>
            <a href="{{ route('employees.index') }}" class="small-box-footer text-white text-decoration-none d-block mt-2">
                Kelola Karyawan <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box text-bg-success mb-4 p-3 rounded">
            <div class="inner">
                <h3>{{ $totalDivisions }}</h3>
                <p>Total Divisi</p>
            </div>
            <div class="icon position-absolute top-0 end-0 opacity-25 p-2" style="font-size: 4rem;">
                <i class="fa-solid fa-sitemap"></i>
            </div>
            <a href="{{ route('divisions.index') }}" class="small-box-footer text-white text-decoration-none d-block mt-2">
                Kelola Divisi <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box text-bg-warning text-white mb-4 p-3 rounded">
            <div class="inner text-white">
                <h3>{{ $pendingLeaves }}</h3>
                <p>Pengajuan Cuti Pending</p>
            </div>
            <div class="icon position-absolute top-0 end-0 opacity-25 p-2" style="font-size: 4rem;">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <a href="{{ route('leaves.admin-hrd.index') }}" class="small-box-footer text-white text-decoration-none d-block mt-2">
                Proses Cuti <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box text-bg-danger mb-4 p-3 rounded">
            <div class="inner">
                <h3>{{ $pendingOvertimes }}</h3>
                <p>Pengajuan Lembur Pending</p>
            </div>
            <div class="icon position-absolute top-0 end-0 opacity-25 p-2" style="font-size: 4rem;">
                <i class="fa-solid fa-business-time"></i>
            </div>
            <a href="{{ route('overtimes.admin-hrd.index') }}" class="small-box-footer text-white text-decoration-none d-block mt-2">
                Proses Lembur <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>
    <!-- ./col -->
</div>

<div class="row">
    <!-- Left Column: Attendance & Quick actions -->
    <div class="col-md-7">
        <!-- Today's Attendance -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header card-header-primary d-flex align-items-center">
                <i class="fa-solid fa-calendar-check me-2"></i>
                <h5 class="card-title mb-0">Status Absensi Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="row text-center mb-3">
                    <div class="col-4 border-end">
                        <h4 class="text-success font-weight-bold mb-1">{{ $todayHadir }}</h4>
                        <span class="text-muted" style="font-size: 0.85rem;">Hadir / Masuk</span>
                    </div>
                    <div class="col-4 border-end">
                        <h4 class="text-primary font-weight-bold mb-1">{{ $todaySakit + $todayIzin }}</h4>
                        <span class="text-muted" style="font-size: 0.85rem;">Sakit / Izin</span>
                    </div>
                    <div class="col-4">
                        <h4 class="text-danger font-weight-bold mb-1">{{ $todayAlpa }}</h4>
                        <span class="text-muted" style="font-size: 0.85rem;">Alpa</span>
                    </div>
                </div>

                <div class="p-3 bg-light rounded d-flex justify-content-between align-items-center">
                    <div>
                        <strong class="text-secondary">Belum Absen Hari Ini:</strong>
                        <span class="badge bg-warning text-dark ms-2" style="font-size: 0.9rem;">{{ $notClockedIn }} Karyawan</span>
                    </div>
                    <a href="{{ route('attendances.admin-hrd.index') }}" class="btn btn-outline-primary btn-sm">Lihat Log Absensi</a>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex align-items-center">
                <i class="fa-solid fa-bolt me-2"></i>
                <h5 class="card-title mb-0">Akses Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('employees.create') }}" class="btn btn-outline-secondary w-100 p-3 text-start">
                            <i class="fa-solid fa-user-plus me-2 text-primary"></i> Tambah Karyawan Baru
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('payrolls.index') }}" class="btn btn-outline-secondary w-100 p-3 text-start">
                            <i class="fa-solid fa-file-invoice-dollar me-2 text-success"></i> Buat Slip Gaji Bulanan
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('announcements.create') }}" class="btn btn-outline-secondary w-100 p-3 text-start">
                            <i class="fa-solid fa-bullhorn me-2 text-warning"></i> Pasang Pengumuman
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary w-100 p-3 text-start">
                            <i class="fa-solid fa-file-pdf me-2 text-danger"></i> Cetak Laporan HRD
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Announcements -->
    <div class="col-md-5">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-secondary text-white d-flex align-items-center">
                <i class="fa-solid fa-bullhorn me-2"></i>
                <h5 class="card-title mb-0">Pengumuman Terbaru</h5>
            </div>
            <div class="card-body p-0">
                @if($announcements->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="fa-solid fa-info-circle fa-2x mb-2 text-gray"></i>
                        <p class="mb-0">Tidak ada pengumuman saat ini.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($announcements as $announcement)
                            <div class="list-group-item p-3">
                                <div class="d-flex w-100 justify-content-between mb-1">
                                    <h6 class="mb-1 text-primary font-weight-bold">{{ $announcement->title }}</h6>
                                    <small class="text-muted">{{ date('d M Y', strtotime($announcement->date)) }}</small>
                                </div>
                                <p class="mb-1 text-muted" style="font-size: 0.9rem;">
                                    {{ Str::limit(strip_tags($announcement->content), 120) }}
                                </p>
                                <small class="text-secondary">Diposkan oleh: {{ $announcement->creator->name }}</small>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            @if(!$announcements->isEmpty())
                <div class="card-footer text-center bg-white border-top">
                    <a href="{{ route('announcements.index') }}" class="text-decoration-none text-secondary" style="font-size: 0.9rem;">Lihat Semua Pengumuman</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
