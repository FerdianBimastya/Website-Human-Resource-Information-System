@extends('layouts.app')

@section('title', 'Tambah Jabatan')
@section('page_title', 'Tambah Jabatan Baru')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">Form Tambah Jabatan</h5>
            </div>
            <form action="{{ route('positions.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label" style="font-weight: 600;">Nama Jabatan</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Staff IT" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="basic_salary" class="form-label" style="font-weight: 600;">Gaji Pokok (Rupiah)</label>
                        <input type="number" name="basic_salary" id="basic_salary" class="form-control @error('basic_salary') is-invalid @enderror" value="{{ old('basic_salary') }}" placeholder="Contoh: 6000000" required>
                        @error('basic_salary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="transportation_allowance" class="form-label" style="font-weight: 600;">Tunjangan Transportasi (Rupiah)</label>
                        <input type="number" name="transportation_allowance" id="transportation_allowance" class="form-control @error('transportation_allowance') is-invalid @enderror" value="{{ old('transportation_allowance', 0) }}" placeholder="Contoh: 500000" required>
                        @error('transportation_allowance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="meal_allowance" class="form-label" style="font-weight: 600;">Tunjangan Makan (Rupiah)</label>
                        <input type="number" name="meal_allowance" id="meal_allowance" class="form-control @error('meal_allowance') is-invalid @enderror" value="{{ old('meal_allowance', 0) }}" placeholder="Contoh: 300000" required>
                        @error('meal_allowance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer bg-light border-top d-flex justify-content-between">
                    <a href="{{ route('positions.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
