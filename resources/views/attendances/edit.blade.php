@extends('layouts.app')
@section('title','Edit Absensi')
@section('page_title','Edit Absensi')

@section('content')
<div class="row"><div class="col-md-6">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white"><h5 class="mb-0">Edit Absensi: {{ $attendance->employee->name }} - {{ date('d/m/Y', strtotime($attendance->date)) }}</h5></div>
        <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-semibold">Jam Masuk</label>
                        <input type="time" name="check_in" class="form-control" value="{{ old('check_in', $attendance->check_in) }}">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-semibold">Jam Pulang</label>
                        <input type="time" name="check_out" class="form-control" value="{{ old('check_out', $attendance->check_out) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach(['hadir','sakit','izin','alpa'] as $s)
                            <option value="{{ $s }}" {{ $attendance->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes', $attendance->notes) }}</textarea>
                </div>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between">
                <a href="{{ route('attendances.admin-hrd.index') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div></div>
@endsection
