<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Cuti')</title>

    {{-- Bootswatch Flatly --}}
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background-color: #f0f4f8; }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #3d5166 100%);
            box-shadow: 4px 0 15px rgba(0,0,0,.2);
            position: sticky;
            top: 0;
        }
        .sidebar .brand-title {
            font-weight: 700;
            color: #fff;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }
        .sidebar .nav-link {
            color: #b2bec3;
            border-radius: 8px;
            padding: 10px 14px;
            transition: all .25s ease;
            font-size: .92rem;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255,255,255,.12);
            transform: translateX(4px);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #18bc9c;
            box-shadow: 0 4px 12px rgba(24,188,156,.35);
        }
        .sidebar .nav-link i { width: 22px; }
        .sidebar hr { border-color: rgba(255,255,255,.1); }

        /* Topbar */
        .topbar {
            background: #fff;
            border-radius: 12px;
            padding: 14px 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,.07);
            margin-bottom: 24px;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.07);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.1); }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #edf2f7;
            border-radius: 12px 12px 0 0 !important;
            padding: 16px 20px;
        }
        .card-footer {
            background: #fff;
            border-top: 1px solid #edf2f7;
            border-radius: 0 0 12px 12px !important;
        }

        /* Stat cards */
        .stat-card { border-radius: 12px; overflow: hidden; }
        .stat-card .icon-box {
            width: 56px; height: 56px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        /* Table */
        .table thead th {
            background: #f8fafc;
            font-size: .82rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #636e72;
            border-bottom: none;
            padding: 12px 16px;
        }
        .table tbody td { padding: 13px 16px; vertical-align: middle; }
        .table tbody tr { transition: background .15s; }

        /* Badges */
        .badge { font-size: .78rem; padding: 5px 10px; border-radius: 6px; }

        /* Buttons */
        .btn { border-radius: 8px; font-size: .88rem; transition: all .2s; }
        .btn:hover { transform: translateY(-1px); }
        .btn-sm { padding: 5px 12px; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #b2bec3; border-radius: 3px; }

        /* Alert */
        .alert { border: none; border-radius: 10px; }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeInUp .4s ease both; }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row">

        {{-- Sidebar --}}
        <nav class="col-md-2 d-none d-md-block sidebar py-4 px-3">
            <div class="text-center mb-4">
                <div class="bg-white bg-opacity-10 rounded-circle d-inline-flex p-3 mb-2">
                    <i class="bi bi-calendar-check text-white fs-4"></i>
                </div>
                <div class="brand-title">Masih bingung nama web apa bagusnya??</div>
                <div class="text-white-50" style="font-size:.75rem">Sistem Manajemen Perusahaan</div>
            </div>

            <ul class="nav flex-column gap-1">
                @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pengajuan.index') }}"
                            class="nav-link {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Pengajuan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pegawai.index') }}"
                            class="nav-link {{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i> Data Pegawai
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('pegawai.dashboard') }}"
                            class="nav-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pegawai.pengajuan.index') }}"
                            class="nav-link {{ request()->routeIs('pegawai.pengajuan.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Pengajuan Saya
                        </a>
                    </li>
                @endif
            </ul>

            <hr>

            {{-- User Info --}}
            <div class="d-flex align-items-center gap-2 px-2 mb-3">
                <div class="bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center"
                    style="width:36px;height:36px;flex-shrink:0">
                    <i class="bi bi-person text-white"></i>
                </div>
                <div style="overflow:hidden">
                    <div class="text-white fw-semibold" style="font-size:.82rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ auth()->user()->name }}
                    </div>
                    <div>
                        <span class="badge bg-{{ auth()->user()->isAdmin() ? 'danger' : 'success' }}" style="font-size:.68rem">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-left me-2"></i>Logout
                </button>
            </form>
        </nav>

        {{-- Main Content --}}
        <main class="col-md-10 ms-sm-auto px-4 py-4">

            {{-- Topbar --}}
            <div class="topbar d-flex justify-content-between align-items-center fade-in">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">@yield('page-title')</h6>
                    <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-bell text-muted fs-5"></i>
                    <div class="vr mx-1"></div>
                    <i class="bi bi-person-circle text-muted fs-5"></i>
                    <span class="fw-semibold small">{{ auth()->user()->name }}</span>
                </div>
            </div>

            {{-- Alerts --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show fade-in d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show fade-in d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-x-circle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="fade-in">
                @yield('content')
            </div>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>