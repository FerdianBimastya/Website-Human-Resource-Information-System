@extends('layouts.app')
@section('title','Pengumuman')
@section('page_title','Daftar Pengumuman')

@section('page_actions')
    @if(auth()->user()->isAdmin() || auth()->user()->isHrd())
        <a href="{{ route('announcements.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Buat Pengumuman</a>
    @endif
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle" style="font-size:.95rem;">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Judul</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isHrd())
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $i => $announcement)
                        <tr>
                            <td>{{ $announcements->firstItem() + $i }}</td>
                            <td>
                                <strong>{{ $announcement->title }}</strong>
                                <div class="text-muted small">{{ Str::limit($announcement->content, 80) }}</div>
                            </td>
                            <td>{{ $announcement->creator?->name ?? '-' }}</td>
                            <td>{{ date('d-m-Y', strtotime($announcement->date)) }}</td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isHrd())
                                <td class="text-center">
                                    <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-sm btn-info text-white"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                    <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Tidak ada pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($announcements->hasPages())
        <div class="card-footer bg-white border-top">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
