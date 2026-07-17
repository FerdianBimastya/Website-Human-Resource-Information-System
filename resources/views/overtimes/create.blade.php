@extends('layouts.app')
@section('title','Ajukan Lembur')
@section('page_title','Ajukan Lembur Baru')

@section('content')
<div class="row"><div class="col-md-6">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white"><h5 class="mb-0">Form Pengajuan Lembur</h5></div>
        <form action="{{ route('overtimes.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Lembur</label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date') }}" required>
                    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Jam Lembur</label>
                    <input type="number" name="hours" step="0.5" min="0.5" max="12" class="form-control @error('hours') is-invalid @enderror" value="{{ old('hours') }}" placeholder="Contoh: 2.5" required>
                    @error('hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alasan / Keterangan Lembur</label>
                    <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror" required placeholder="Jelaskan pekerjaan yang dikerjakan saat lembur...">{{ old('reason') }}</textarea>
                    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between">
                <a href="{{ route('overtimes.karyawan.index') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary"><i class="fa-solid fa-paper-plane me-1"></i> Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div></div>
@endsection
