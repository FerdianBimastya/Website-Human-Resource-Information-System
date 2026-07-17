@extends('layouts.auth')

@section('content')
<div class="login-card">
    <div class="text-center mb-3">
        <i class="fa-solid fa-users-gear fa-3x" style="color: #1f4068;"></i>
    </div>
    <h3 class="login-title">HRIS System</h3>
    <p class="login-subtitle">Silakan login untuk mengakses sistem</p>

    @if($errors->any())
        <div class="alert alert-danger py-2 mb-3">
            <ul class="mb-0 ps-3" style="font-size: 0.85rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label" style="color: #1f4068; font-weight: 600; font-size: 0.9rem;">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label" style="color: #1f4068; font-weight: 600; font-size: 0.9rem;">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="••••••••" required>
            </div>
        </div>

        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size: 0.85rem;">Ingat Saya</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk
        </button>
    </form>
    
    <div class="text-center mt-4 border-top pt-3">
        <small class="text-muted d-block mb-1">Akun demo (Password: <strong>password</strong>):</small>
        <div class="d-flex flex-column gap-1 align-items-center">
            <span class="badge bg-dark text-white px-2 py-1" style="font-size: 0.75rem; font-weight: 500;">Admin: admin@hris.com</span>
            <span class="badge bg-primary text-white px-2 py-1" style="font-size: 0.75rem; font-weight: 500;">HRD: hrd@hris.com</span>
            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.75rem; font-weight: 500;">Karyawan: karyawan@hris.com</span>
        </div>
    </div>
</div>
@endsection
