@extends('layouts.app')
@section('title','Slip Gaji Saya')
@section('page_title','Slip Gaji Saya')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead><tr><th>No</th><th>Periode</th><th>Gaji Pokok</th><th>Tunjangan</th><th>Lembur</th><th>Potongan</th><th>Gaji Bersih</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($payrolls as $i => $pay)
                        <tr>
                            <td>{{ $payrolls->firstItem() + $i }}</td>
                            <td>{{ DateTime::createFromFormat('!m',$pay->month)->format('F') }} {{ $pay->year }}</td>
                            <td>Rp {{ number_format($pay->basic_salary,0,',','.') }}</td>
                            <td>Rp {{ number_format($pay->allowance_transport + $pay->allowance_meal,0,',','.') }}</td>
                            <td class="text-success">Rp {{ number_format($pay->overtime_pay,0,',','.') }}</td>
                            <td class="text-danger">Rp {{ number_format($pay->deductions,0,',','.') }}</td>
                            <td><strong class="text-primary">Rp {{ number_format($pay->net_salary,0,',','.') }}</strong></td>
                            <td>
                                @if($pay->status==='paid') <span class="badge bg-success">Dibayar</span>
                                @else <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('payrolls.show', $pay->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('payrolls.print', $pay->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-print"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada slip gaji.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payrolls->hasPages())<div class="card-footer bg-white">{{ $payrolls->links() }}</div>@endif
</div>
@endsection
