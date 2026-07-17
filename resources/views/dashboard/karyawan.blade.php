@extends('layouts.app')

@section('title', 'Karyawan Dashboard')
@section('page_title', 'Dashboard Karyawan')

@section('content')
<div class="row">
    <!-- Left Column: Clock In/Out & Attendance History -->
    <div class="col-md-7">
        <!-- Live Clock & Clock In/Out Widget -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header card-header-primary d-flex align-items-center">
                <i class="fa-solid fa-business-time me-2"></i>
                <h5 class="card-title mb-0">Kehadiran Hari Ini</h5>
            </div>
            <div class="card-body text-center py-4">
                <h6 class="text-muted mb-1">{{ date('d F Y') }}</h6>
                <h2 id="live-clock" class="mb-4 font-weight-bold" style="color: #1f4068;">00:00:00</h2>

                @if(!$attendanceToday)
                    <!-- Not Checked In Yet -->
                    <div class="alert alert-warning mb-4" role="alert">
                        <i class="fa-solid fa-circle-info me-1"></i> Anda belum melakukan absensi masuk hari ini.
                    </div>
                    <form action="{{ route('attendances.checkin') }}" method="POST" class="d-inline">
                        @csrf
                        <div class="mb-3 text-start max-width-350 mx-auto">
                            <label for="notes" class="form-label" style="font-size: 0.85rem; font-weight: 600;">Catatan / Keterangan (Opsional):</label>
                            <input type="text" name="notes" id="notes" class="form-control form-control-sm" placeholder="Contoh: Bekerja di kantor, WFH, dll.">
                        </div>
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Absen Masuk (Clock In)
                        </button>
                    </form>
                @elseif(!$attendanceToday->check_out && $attendanceToday->status === 'hadir')
                    <!-- Checked In but not Checked Out -->
                    <div class="alert alert-success mb-4" role="alert">
                        <i class="fa-solid fa-circle-check me-1"></i> Anda telah masuk pada pukul <strong>{{ date('H:i:s', strtotime($attendanceToday->check_in)) }}</strong>.
                    </div>
                    <form action="{{ route('attendances.checkout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-lg px-5">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Absen Pulang (Clock Out)
                        </button>
                    </form>
                @else
                    <!-- Completed Today's Attendance -->
                    <div class="alert alert-secondary mb-0 p-4" role="alert">
                        <i class="fa-solid fa-circle-check text-success fa-2x mb-2 d-block"></i>
                        <h5>Absensi Hari Ini Selesai</h5>
                        <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                            Masuk: <strong>{{ $attendanceToday->check_in ? date('H:i:s', strtotime($attendanceToday->check_in)) : '-' }}</strong> | 
                            Pulang: <strong>{{ $attendanceToday->check_out ? date('H:i:s', strtotime($attendanceToday->check_out)) : '-' }}</strong>
                        </p>
                        <p class="mt-1 mb-0"><small class="badge bg-secondary">Status: {{ ucfirst($attendanceToday->status) }}</small></p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Personal Attendance History -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex align-items-center">
                <i class="fa-solid fa-clock-rotate-left me-2"></i>
                <h5 class="card-title mb-0">Riwayat Absensi Terakhir</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0" style="font-size: 0.9rem;">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendances as $att)
                                <tr>
                                    <td>{{ date('d-m-Y', strtotime($att->date)) }}</td>
                                    <td>{{ $att->check_in ? date('H:i', strtotime($att->check_in)) : '-' }}</td>
                                    <td>{{ $att->check_out ? date('H:i', strtotime($att->check_out)) : '-' }}</td>
                                    <td>
                                        @if($att->status === 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($att->status === 'sakit')
                                            <span class="badge bg-primary">Sakit</span>
                                        @elseif($att->status === 'izin')
                                            <span class="badge bg-warning text-dark">Izin</span>
                                        @else
                                            <span class="badge bg-danger">Alpa</span>
                                        @endif
                                    </td>
                                    <td><small class="text-muted">{{ $att->notes ?? '-' }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada riwayat absensi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center bg-white border-top">
                <a href="{{ route('attendances.karyawan.index') }}" class="text-decoration-none text-secondary" style="font-size: 0.9rem;">Lihat Semua Riwayat Absensi</a>
            </div>
        </div>
    </div>

    <!-- Right Column: Personal Stats & Announcements -->
    <div class="col-md-5">
        <!-- Personal Statistics -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-secondary text-white d-flex align-items-center">
                <i class="fa-solid fa-chart-pie me-2"></i>
                <h5 class="card-title mb-0">Statistik Saya</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4 border-end">
                        <h4 class="text-success mb-1">{{ $approvedLeaves }}</h4>
                        <span class="text-muted" style="font-size: 0.8rem;">Cuti Disetujui</span>
                    </div>
                    <div class="col-4 border-end">
                        <h4 class="text-warning mb-1">{{ $pendingLeavesCount }}</h4>
                        <span class="text-muted" style="font-size: 0.8rem;">Cuti Pending</span>
                    </div>
                    <div class="col-4">
                        <h4 class="text-primary mb-1">{{ $totalOvertimeHours }}</h4>
                        <span class="text-muted" style="font-size: 0.8rem;">Jam Lembur (Jam)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-info text-white d-flex align-items-center">
                <i class="fa-solid fa-bullhorn me-2"></i>
                <h5 class="card-title mb-0">Pengumuman Perusahaan</h5>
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
                                    <h6 class="mb-1 text-primary font-weight-bold" style="font-size: 0.95rem;">{{ $announcement->title }}</h6>
                                    <small class="text-muted">{{ date('d M Y', strtotime($announcement->date)) }}</small>
                                </div>
                                <p class="mb-1 text-muted" style="font-size: 0.85rem;">
                                    {{ Str::limit(strip_tags($announcement->content), 120) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Live clock function
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const clockElement = document.getElementById('live-clock');
        if (clockElement) {
            clockElement.textContent = `${hours}:${minutes}:${seconds}`;
        }
    }

    // Update every second
    setInterval(updateClock, 1000);
    // Initial call
    updateClock();
</script>
@endsection
