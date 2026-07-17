@extends('layouts.app')
@section('title','Buat Slip Gaji')
@section('page_title','Buat Slip Gaji Baru')

@section('content')
<div class="row"><div class="col-md-8">
<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><h5 class="mb-0">Form Pembuatan Slip Gaji</h5></div>
    <form action="{{ route('payrolls.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Karyawan</label>
                    <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->position->name }})</option>
                        @endforeach
                    </select>
                    @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Bulan</label>
                    <select name="month" class="form-select" required>
                        @for($m=1;$m<=12;$m++)
                            <option value="{{ $m }}" {{ ($month==$m || old('month')==$m) ?'selected':'' }}>{{ DateTime::createFromFormat('!m',$m)->format('F') }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tahun</label>
                    <input type="number" name="year" class="form-control" value="{{ old('year', $year) }}" min="2020" required>
                </div>
            </div>

            <hr class="my-4">

            <!-- Auto-filled salary info -->
            <div class="row g-3" id="salary-info">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted">Gaji Pokok</label>
                    <input type="text" id="basic_salary_display" class="form-control bg-light" readonly placeholder="Pilih karyawan...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted">Tunj. Transport</label>
                    <input type="text" id="transp_display" class="form-control bg-light" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted">Tunj. Makan</label>
                    <input type="text" id="meal_display" class="form-control bg-light" readonly>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Potongan (Rp)</label>
                    <input type="number" name="deductions" class="form-control @error('deductions') is-invalid @enderror" value="{{ old('deductions', 0) }}" min="0" required>
                    <small class="text-muted">Potongan untuk ketidakhadiran, pinjaman, dll.</small>
                    @error('deductions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="alert alert-secondary mt-3 mb-0">
                <i class="fa-solid fa-calculator me-1"></i>
                <strong>Gaji bersih akan dihitung otomatis:</strong> Gaji Pokok + Tunjangan + Uang Lembur (dari lembur disetujui bulan tersebut) - Potongan
            </div>
        </div>
        <div class="card-footer bg-light d-flex justify-content-between">
            <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Buat Slip Gaji</button>
        </div>
    </form>
</div>
</div></div>
@endsection

@section('scripts')
<script>
document.getElementById('employee_id').addEventListener('change', function() {
    const id = this.value;
    if (!id) return;
    fetch(`/api/employees/${id}/payroll-data`)
        .then(r => r.json())
        .then(data => {
            const fmt = n => 'Rp ' + parseFloat(n).toLocaleString('id-ID');
            document.getElementById('basic_salary_display').value = fmt(data.basic_salary);
            document.getElementById('transp_display').value = fmt(data.transportation_allowance);
            document.getElementById('meal_display').value = fmt(data.meal_allowance);
        });
});
</script>
@endsection
