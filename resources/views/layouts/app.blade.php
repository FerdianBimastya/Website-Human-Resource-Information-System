<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HRIS Perusahaan - @yield('title', 'Dashboard')</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- AdminLTE 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/css/adminlte.min.css">
    
    <style>
        .nav-link.active {
            background-color: #1f4068 !important;
            color: #fff !important;
        }
        .brand-link {
            background-color: #1f4068;
            color: #fff !important;
            font-weight: 700;
        }
        .sidebar-brand {
            height: 3.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .app-footer {
            background-color: #fff;
            border-top: 1px solid #dee2e6;
            padding: 1rem;
            color: #6c757d;
        }
        .card-header-primary {
            background-color: #1f4068;
            color: white;
        }
        @media print {
            .app-sidebar, .app-header, .app-footer, .no-print {
                display: none !important;
            }
            .app-main {
                margin-left: 0 !important;
                padding-top: 0 !important;
            }
        }
    </style>
    @yield('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        
        <!-- Header / Navbar -->
        <nav class="app-header navbar navbar-expand bg-body border-bottom">
            <div class="container-fluid">
                <!-- Start navbar links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="fa-solid fa-bars"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-inline-block">
                        <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
                    </li>
                </ul>

                <!-- End navbar links -->
                <ul class="navbar-nav ms-auto">
                    <!-- User Account Menu -->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle me-1"></i>
                            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <!-- User image -->
                            <li class="user-header text-bg-primary p-3" style="background-color: #1f4068 !important;">
                                <i class="fa-solid fa-user-tie fa-3x mb-2"></i>
                                <p>
                                    {{ auth()->user()->name }}
                                    <small>Role: {{ ucfirst(auth()->user()->role) }}</small>
                                </p>
                            </li>
                            <!-- Menu Footer-->
                            <li class="user-footer d-flex justify-content-between p-2">
                                <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat border">Profil</a>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-default btn-flat border text-danger">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Sidebar Navigation -->
        <aside class="app-sidebar bg-body-shadow shadow" data-bs-theme="dark" style="background-color: #111e30 !important;">
            <!-- Brand Logo -->
            <div class="sidebar-brand brand-link">
                <a href="{{ route('dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2">
                    <i class="fa-solid fa-users-gear text-warning"></i>
                    <span class="brand-text">HRIS KITA</span>
                </a>
            </div>
            
            <!-- Sidebar Content -->
            <div class="sidebar-wrapper">
                <nav class="mt-3">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fa-solid fa-gauge-high"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        @if(auth()->user()->isAdmin())
                            <!-- User Management -->
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-user-cog"></i>
                                    <p>Kelola Pengguna</p>
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isAdmin() || auth()->user()->isHrd())
                            <!-- Division Management -->
                            <li class="nav-item">
                                <a href="{{ route('divisions.index') }}" class="nav-link {{ request()->routeIs('divisions.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-sitemap"></i>
                                    <p>Kelola Divisi</p>
                                </a>
                            </li>

                            <!-- Position Management -->
                            <li class="nav-item">
                                <a href="{{ route('positions.index') }}" class="nav-link {{ request()->routeIs('positions.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-briefcase"></i>
                                    <p>Kelola Jabatan</p>
                                </a>
                            </li>

                            <!-- Employee Management -->
                            <li class="nav-item">
                                <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-users"></i>
                                    <p>Kelola Karyawan</p>
                                </a>
                            </li>
                        @endif

                        <li class="nav-header mt-2 text-muted uppercase">Operasional</li>

                        <!-- Attendance -->
                        <li class="nav-item">
                            @if(auth()->user()->isKaryawan())
                                <a href="{{ route('attendances.karyawan.index') }}" class="nav-link {{ request()->routeIs('attendances.karyawan.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-clock"></i>
                                    <p>Absensi</p>
                                </a>
                            @else
                                <a href="{{ route('attendances.admin-hrd.index') }}" class="nav-link {{ request()->routeIs('attendances.admin-hrd.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-clock"></i>
                                    <p>Absensi</p>
                                </a>
                            @endif
                        </li>

                        <!-- Leaves / Cuti -->
                        <li class="nav-item">
                            @if(auth()->user()->isKaryawan())
                                <a href="{{ route('leaves.karyawan.index') }}" class="nav-link {{ request()->routeIs('leaves.karyawan.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-calendar-minus"></i>
                                    <p>Cuti</p>
                                </a>
                            @else
                                <a href="{{ route('leaves.admin-hrd.index') }}" class="nav-link {{ request()->routeIs('leaves.admin-hrd.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-calendar-minus"></i>
                                    <p>
                                        Cuti
                                        @php
                                            $pendingLeaves = \App\Models\Leave::where('status', 'pending')->count();
                                        @endphp
                                        @if($pendingLeaves > 0)
                                            <span class="badge bg-danger float-end">{{ $pendingLeaves }}</span>
                                        @endif
                                    </p>
                                </a>
                            @endif
                        </li>

                        <!-- Overtime / Lembur -->
                        <li class="nav-item">
                            @if(auth()->user()->isKaryawan())
                                <a href="{{ route('overtimes.karyawan.index') }}" class="nav-link {{ request()->routeIs('overtimes.karyawan.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-business-time"></i>
                                    <p>Lembur</p>
                                </a>
                            @else
                                <a href="{{ route('overtimes.admin-hrd.index') }}" class="nav-link {{ request()->routeIs('overtimes.admin-hrd.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-business-time"></i>
                                    <p>
                                        Lembur
                                        @php
                                            $pendingOvertimes = \App\Models\Overtime::where('status', 'pending')->count();
                                        @endphp
                                        @if($pendingOvertimes > 0)
                                            <span class="badge bg-danger float-end">{{ $pendingOvertimes }}</span>
                                        @endif
                                    </p>
                                </a>
                            @endif
                        </li>

                        <!-- Payroll -->
                        <li class="nav-item">
                            @if(auth()->user()->isKaryawan())
                                <a href="{{ route('payrolls.karyawan.index') }}" class="nav-link {{ request()->routeIs('payrolls.karyawan.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-money-bill-wave"></i>
                                    <p>Slip Gaji / Payroll</p>
                                </a>
                            @else
                                <a href="{{ route('payrolls.index') }}" class="nav-link {{ request()->routeIs('payrolls.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-money-bill-wave"></i>
                                    <p>Slip Gaji / Payroll</p>
                                </a>
                            @endif
                        </li>

                        <!-- Announcements -->
                        <li class="nav-item">
                            @if(auth()->user()->isKaryawan())
                                <a href="{{ route('announcements.karyawan.index') }}" class="nav-link {{ request()->routeIs('announcements.karyawan.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-bullhorn"></i>
                                    <p>Pengumuman</p>
                                </a>
                            @else
                                <a href="{{ route('announcements.index') }}" class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-bullhorn"></i>
                                    <p>Pengumuman</p>
                                </a>
                            @endif
                        </li>

                        @if(auth()->user()->isAdmin() || auth()->user()->isHrd())
                            <li class="nav-header mt-2 text-muted uppercase">Laporan</li>
                            <li class="nav-item">
                                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                    <i class="nav-icon fa-solid fa-chart-line"></i>
                                    <p>Cetak Laporan</p>
                                </a>
                            </li>
                        @endif

                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="app-main">
            <!-- Content Header (Page header) -->
            <div class="app-content-header no-print">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('page_title', 'Dashboard')</h3>
                        </div>
                        <div class="col-sm-6 text-end">
                            @yield('page_actions')
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content content -->
            <div class="app-content py-3">
                <div class="container-fluid">
                    <!-- Session Notifications -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="submit" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                            <button type="submit" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer no-print">
            <div class="float-end d-none d-sm-inline">
                Sistem Informasi Kepegawaian (HRIS) v1.0
            </div>
            <strong>Copyright &copy; {{ date('Y') }} HRIS KITA.</strong> All rights reserved.
        </footer>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE 4 JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>
    
    @yield('scripts')
</body>
</html>
