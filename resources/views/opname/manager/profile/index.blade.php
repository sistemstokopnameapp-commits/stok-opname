<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Manager - Sistem Stok Opname</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #0f172a;
            --accent-color: #2563eb;
            --profile-green: #10b981;
            --bg-body: #f8fafc;
        }

        body {
            background: var(--bg-body);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--primary-color);
            color: #94a3b8;
            z-index: 100;
            transition: all 0.3s;
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-brand {
            padding: 24px;
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-menu {
            padding: 20px 14px;
            list-style: none;
            margin: 0;
        }

        .sidebar-item {
            margin-bottom: 5px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .sidebar-link.active {
            background: var(--accent-color);
        }

        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 30px;
            transition: all 0.3s;
        }

        /* Topbar Styling */
        .topbar {
            background: #fff;
            border-radius: 20px;
            padding: 15px 30px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            margin-bottom: 30px;
        }

        /* Profile Header Component */
        .manager-header {
            background: linear-gradient(135deg, #10b981, #059669, #064e3b);
            border-radius: 30px;
            padding: 40px;
            color: white;
            box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);
            position: relative;
            overflow: hidden;
        }

        .manager-header::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            top: -100px;
            right: -60px;
        }

        .profile-photo {
            width: 110px;
            height: 110px;
            border-radius: 24px;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .profile-avatar {
            width: 110px;
            height: 110px;
            border-radius: 24px;
            background: white;
            color: var(--profile-green);
            font-size: 38px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .role-badge {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
            letter-spacing: 1px;
        }

        .glass-card {
            border: none;
            border-radius: 24px;
            background: white;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            border: 1px solid #f1f5f9;
        }

        .stats-card {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            transition: transform 0.3s;
            height: 100%;
            border: 1px solid #f1f5f9;
        }

        .stats-card:hover {
            transform: translateY(-4px);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .info-box {
            background: #f8fafc;
            border-radius: 18px;
            padding: 20px;
            height: 100%;
            border: 1px solid #eef2f7;
            transition: all 0.2s;
        }

        .info-box:hover {
            background: white;
            border-color: var(--profile-green);
            transform: translateY(-2px);
        }

        .upload-box {
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border-radius: 20px;
            padding: 20px;
        }

        .custom-input {
            border-radius: 14px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
        }

        .menu-btn {
            border: none;
            border-radius: 14px;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 14px;
            transition: transform 0.2s;
        }

        .menu-btn:hover {
            transform: translateY(-2px);
        }

        .monitor-box {
            background: linear-gradient(135deg, #10b981, #047857);
            border-radius: 20px;
            color: white;
        }

        .tiny-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            display: inline-block;
        }

        .user-top-avatar {
            width: 35px;
            height: 35px;
            background: var(--accent-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 13px;
        }

        @media(max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-box-seam-fill text-primary"></i>
        <span>SISTEM STOK OPNAME</span>
    </div>
    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="{{ route('manager.dashboard') }}" class="sidebar-link">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('manager.profile') }}" class="sidebar-link active">
                <i class="bi bi-person-fill"></i>
                <span>Profile</span>
            </a>
        </li>
    </ul>
</div>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <h5 class="m-0 fw-semibold text-secondary">Manager Profile</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <span class="d-block fw-bold small text-dark">{{ $user->name ?? 'aldymanager' }}</span>
                <span class="text-muted small" style="font-size: 11px;">MANAGER</span>
            </div>
            <div class="dropdown">
                <div class="user-top-avatar dropdown-toggle" style="cursor: pointer;" data-bs-toggle="dropdown">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2" style="border-radius: 12px;">
                    <li><a class="dropdown-menu-item px-3 py-2 text-secondary text-decoration-none d-block small" href="{{ route('manager.profile') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                    <li><hr class="dropdown-divider opacity-50"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-menu-item px-3 py-2 text-danger border-0 bg-transparent text-decoration-none d-block small w-100 text-start"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- HEADER BANNER --}}
    <div class="manager-header p-5 mb-4 text-white">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between position-relative">
            <div class="d-flex align-items-center">
                @if(isset($user->photo) && $user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" class="profile-photo">
                @else
                    <div class="profile-avatar">
                        {{ strtoupper(substr($user->name ?? 'M', 0, 1)) }}
                    </div>
                @endif

                <div class="ms-4">
                    <span class="role-badge">MANAGER AREA</span>
                    <h1 class="fw-bold mt-2 mb-1">{{ $user->name ?? 'Nama Manager' }}</h1>
                    <p class="mb-2 opacity-75">{{ $user->email ?? 'manager@email.com' }}</p>
                    <span class="tiny-badge">
                        <i class="bi bi-shield-check me-1"></i> Realtime Monitoring Active
                    </span>
                </div>
            </div>

            <div class="mt-4 mt-lg-0 text-lg-end">
                <h5 class="fw-bold mb-1">Sistem Stock Opname</h5>
                <small class="opacity-75">Manajemen Profil & Hak Akses</small>
            </div>
        </div>
    </div>

    {{-- SUMMARY STATS --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="stats-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-semibold">Total Crew</small>
                            <h2 class="fw-bold mt-2 mb-0 text-dark">{{ $totalCrew ?? 0 }}</h2>
                            <small class="text-success fw-semibold" style="font-size: 11px;">Crew aktif di sistem</small>
                        </div>
                        <div class="stats-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="stats-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-semibold">Total Outlet</small>
                            <h2 class="fw-bold mt-2 mb-0 text-dark">{{ $totalOutlet ?? 0 }}</h2>
                            <small class="text-primary fw-semibold" style="font-size: 11px;">Outlet terhubung</small>
                        </div>
                        <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-shop"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="stats-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-semibold">Monitoring Opname</small>
                            <h2 class="fw-bold mt-2 mb-0 text-dark">{{ $totalMonitoring ?? 0 }}</h2>
                            <small class="text-warning fw-semibold" style="font-size: 11px;">Rekam data monitoring</small>
                        </div>
                        <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-bar-chart-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT DETAILS --}}
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1 text-dark">Informasi Akun Manager</h4>
                            <small class="text-muted">Detail kredensial berkas penugasan wilayah</small>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill fw-semibold small">
                            Active System
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted fw-semibold d-block mb-1" style="font-size: 11px;">NAMA LENGKAP</small>
                                <h5 class="fw-bold mb-0 text-dark">{{ $user->name ?? '-' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted fw-semibold d-block mb-1" style="font-size: 11px;">ALAMAT EMAIL</small>
                                <h5 class="fw-bold mb-0 text-dark">{{ $user->email ?? '-' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted fw-semibold d-block mb-1" style="font-size: 11px;">JABATAN STRUKTUR</small>
                                <h5 class="fw-bold mb-0 text-dark">Manager Area</h5>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <small class="text-muted fw-semibold d-block mb-1" style="font-size: 11px;">TOTAL MONITORING</small>
                                <h5 class="fw-bold mb-0 text-dark">{{ $totalMonitoring ?? 0 }} Data</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4 mb-4">
                <div class="upload-box mb-4">
                    <h5 class="fw-bold mb-2 text-dark" style="font-size: 1rem;">Upload Foto Profile</h5>
                    <p class="text-muted small mb-3">Gunakan berkas format PNG/JPG resmi.</p>
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="file" name="photo" class="form-control custom-input mb-3 bg-white">
                        <button type="submit" class="btn btn-success menu-btn w-100">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Upload Sekarang
                        </button>
                    </form>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('manager.dashboard') }}" class="btn btn-primary menu-btn text-white">
                        <i class="bi bi-speedometer2 me-2"></i> Kembali ke Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger menu-btn w-100">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar Aplikasi
                        </button>
                    </form>
                </div>
            </div>

            <div class="monitor-box p-4 shadow-sm border-0">
                <h6 class="fw-bold mb-2 text-white"><i class="bi bi-info-circle me-2"></i>Pemberitahuan Sistem</h6>
                <p class="mb-0 opacity-90 small" style="line-height: 1.5;">
                    Perubahan data utama login (Email & Password) hanya bisa diajukan secara internal melalui tim super administrator pusat.
                </p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>