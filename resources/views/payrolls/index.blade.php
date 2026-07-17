@extends('layouts.app')
@section('title','Payroll')
@section('page_title','Kelola Slip Gaji')

@section('page_actions')
    <a href="{{ route('payrolls.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Buat Slip Gaji</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3"><input type="text" name="search" class="form-control" placeholder="Cari karyawan..." value="{{ $search }}"></div>
            <div class="col-md-2"><select name="month" class="form-select">
                <option value="">-- Bulan --</option>
                @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ DateTime::createFromFormat('!m',$m)->format('F') }}</option>
                @endfor
            </select></div>
            <div class="col-md-2"><input type="number" name="year" class="form-control" placeholder="Tahun" value="{{ $year }}" min="2020"></div>
            <div class="col-auto"><button class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> Cari</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle" style="font-size:.9rem;">
                <thead><tr><th>No</th><th>Karyawan</th><th>Bulan/Tahun</th><th>Gaji Pokok</th><th>Lembur</th><th>Potongan</th><th>Gaji Bersih</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
                <tbody>
                    @forelse($payrolls as $i => $pay)
                        <tr>
                            <td>{{ $payrolls->firstItem() + $i }}</td>
                            <td><strong>{{ $pay->employee->name }}</strong></td>
                            <td>{{ DateTime::createFromFormat('!m',$pay->month)->format('M') }} {{ $pay->year }}</td>
                            <td>Rp {{ number_format($pay->basic_salary,0,',','.') }}</td>
                            <td class="text-success">+ Rp {{ number_format($pay->overtime_pay,0,',','.') }}</td>
                            <td class="text-danger">- Rp {{ number_format($pay->deductions,0,',','.') }}</td>
                            <td><strong>Rp {{ number_format($pay->net_salary,0,',','.') }}</strong></td>
                            <td>
                                @if($pay->status==='paid') <span class="badge bg-success">Dibayar</span>
                                @else <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('payrolls.show', $pay->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('payrolls.print', $pay->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-print"></i></a>
                                @if($pay->status === 'pending')
                                    <form action="{{ route('payrolls.paid', $pay->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success" title="Tandai Dibayar"><i class="fa-solid fa-check"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('payrolls.destroy', $pay->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus slip gaji ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada data slip gaji.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payrolls->hasPages())<div class="card-footer bg-white">{{ $payrolls->links() }}</div>@endif
</div>
@endsection
