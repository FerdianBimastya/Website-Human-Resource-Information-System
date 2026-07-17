@extends('layouts.app')

@section('title', 'Daftar Jabatan')
@section('page_title', 'Kelola Jabatan')

@section('page_actions')
    <a href="{{ route('positions.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Tambah Jabatan</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <form action="{{ route('positions.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <input type="text" name="search" class="form-control" placeholder="Cari nama jabatan..." value="{{ $search }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                @if($search)
                    <a href="{{ route('positions.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                @endif
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunj. Transport</th>
                        <th>Tunj. Makan</th>
                        <th style="width: 200px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($positions as $index => $pos)
                        <tr>
                            <td>{{ $positions->firstItem() + $index }}</td>
                            <td><strong>{{ $pos->name }}</strong></td>
                            <td>Rp {{ number_format($pos->basic_salary, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pos->transportation_allowance, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pos->meal_allowance, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a href="{{ route('positions.edit', $pos->id) }}" class="btn btn-sm btn-info text-white"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <form action="{{ route('positions.destroy', $pos->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jabatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Data jabatan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($positions->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $positions->links() }}
        </div>
    @endif
</div>
@endsection
