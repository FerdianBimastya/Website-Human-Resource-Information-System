@extends('layouts.app')
@section('title', 'Edit Karyawan')
@section('page_title', 'Edit Data Karyawan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0">Edit: {{ $employee->name }}</h5></div>
    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Karyawan (NIP)</label>
                    <input name="employee_code" type="text" class="form-control @error('employee_code') is-invalid @enderror" value="{{ old('employee_code', $employee->employee_code) }}" required>
                    @error('employee_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $employee->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Email</label>
                    <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $employee->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">No. Telepon</label>
                    <input name="phone" type="text" class="form-control" value="{{ old('phone', $employee->phone) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <select name="gender" class="form-select" required>
                        <option value="L" {{ $employee->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $employee->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Bergabung</label>
                    <input name="joining_date" type="date" class="form-control" value="{{ old('joining_date', $employee->joining_date) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Divisi</label>
                    <select name="division_id" class="form-select" required>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}" {{ $employee->division_id == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jabatan</label>
                    <select name="position_id" class="form-select" required>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ $employee->position_id == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ $employee->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $employee->status == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address', $employee->address) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light d-flex justify-content-between">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
