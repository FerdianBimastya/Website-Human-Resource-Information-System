@extends('layouts.app')
@section('title','Ajukan Cuti')
@section('page_title','Ajukan Cuti Baru')

@section('content')
<div class="row"><div class="col-md-7">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white"><h5 class="mb-0">Form Pengajuan Cuti</h5></div>
        <form action="{{ route('leaves.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Cuti</label>
                    <select name="leave_type" class="form-select @error('leave_type') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Cuti --</option>
                        <option value="tahunan" {{ old('leave_type')=='tahunan'?'selected':'' }}>Cuti Tahunan</option>
                        <option value="sakit" {{ old('leave_type')=='sakit'?'selected':'' }}>Cuti Sakit</option>
                        <option value="melahirkan" {{ old('leave_type')=='melahirkan'?'selected':'' }}>Cuti Melahirkan</option>
                        <option value="alasan_penting" {{ old('leave_type')=='alasan_penting'?'selected':'' }}>Alasan Penting</option>
                    </select>
                    @error('leave_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" required>
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alasan / Keterangan</label>
                    <textarea name="reason" rows="4" class="form-control @error('reason') is-invalid @enderror" required placeholder="Tuliskan alasan cuti Anda secara detail...">{{ old('reason') }}</textarea>
                    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between">
                <a href="{{ route('leaves.karyawan.index') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary"><i class="fa-solid fa-paper-plane me-1"></i> Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div></div>
@endsection
