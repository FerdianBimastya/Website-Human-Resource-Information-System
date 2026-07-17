@extends('layouts.app')
@section('title', 'Daftar Karyawan')
@section('page_title', 'Kelola Karyawan')

@section('page_actions')
    <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="fa-solid fa-user-plus me-1"></i> Tambah Karyawan</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form action="{{ route('employees.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama / kode karyawan..." value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <select name="division_id" class="form-select">
                    <option value="">-- Semua Divisi --</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" {{ $divisionId == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" {{ $status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $status == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                <a href="{{ route('employees.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Karyawan</th>
                        <th>Divisi</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $i => $emp)
                        <tr>
                            <td>{{ $employees->firstItem() + $i }}</td>
                            <td><span class="badge bg-secondary">{{ $emp->employee_code }}</span></td>
                            <td>
                                <strong>{{ $emp->name }}</strong><br>
                                <small class="text-muted">{{ $emp->email }}</small>
                            </td>
                            <td>{{ $emp->division->name ?? '-' }}</td>
                            <td>{{ $emp->position->name ?? '-' }}</td>
                            <td>
                                @if($emp->status === 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-sm btn-outline-primary" title="Detail"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-sm btn-info text-white" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus karyawan ini beserta akun loginnya?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($employees->hasPages())
        <div class="card-footer bg-white">{{ $employees->links() }}</div>
    @endif
</div>
@endsection
