<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil CREW</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --sidebar-width: 260px; 
            --bg-light: #f8fafc; 
            --primary-green: #10b981; 
            --dark: #111827; 
        }

        body { 
            background: var(--bg-light); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #334155;
        }

        /* SIDEBAR */
        .sidebar { 
            width: var(--sidebar-width); 
            background: var(--dark); 
            height: 100vh; 
            position: fixed; 
            padding: 30px 20px; 
            z-index: 1000;
        }

        .logo-text { color: white; font-size: 24px; font-weight: 800; margin-bottom: 40px; }
        .logo-text span { color: var(--primary-green); }

        .nav-link { 
            color: #cbd5e1; padding: 14px 18px; border-radius: 16px; 
            display: flex; align-items: center; text-decoration: none; 
            margin-bottom: 8px; font-weight: 600; transition: 0.3s;
        }

        .nav-link:hover, .nav-link.active { background: var(--primary-green); color: white; }

        /* MAIN CONTENT */
        .main-content { margin-left: var(--sidebar-width); padding: 40px; }

        /* CARD STYLE */
        .profile-container {
            background: white;
            border-radius: 30px;
            padding: 40px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 40px;
        }

        .avatar-wrapper {
            width: 100px; height: 100px;
            background: #f1f5f9;
            border-radius: 25px;
            display: flex; align-items: center; justify-content: center;
            font-size: 40px; font-weight: 800; color: var(--primary-green);
            border: 4px solid white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }

        .badge-admin {
            background: #ecfdf5; color: #10b981;
            padding: 5px 15px; border-radius: 10px;
            font-size: 12px; font-weight: 800;
            text-transform: uppercase; display: inline-block;
        }

        .section-label {
            font-size: 12px; font-weight: 800; color: #94a3b8;
            text-transform: uppercase; letter-spacing: 1px;
            margin-bottom: 20px; display: flex; align-items: center;
        }

        .section-label::after {
            content: ""; flex: 1; height: 1px;
            background: #e2e8f0; margin-left: 15px;
        }

        .info-item {
            background: #f8fafc;
            padding: 15px 20px;
            border-radius: 15px;
            border: 1px solid #f1f5f9;
            height: 100%;
        }

        .info-label { font-size: 11px; color: #64748b; font-weight: 700; margin-bottom: 4px; }
        
        /* Input & Select Style */
        .info-item input, .info-item select {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            color: #1e293b !important;
            box-shadow: none !important;
        }

        .stat-pill {
            background: #10b981; color: white;
            padding: 20px; border-radius: 20px;
            display: flex; align-items: center; gap: 15px;
        }

        .action-list { display: flex; flex-direction: column; gap: 12px; }

        .btn-action {
            width: 100%;
            padding: 14px 20px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: space-between;
            text-decoration: none; font-weight: 700; font-size: 14px;
            transition: all 0.3s; border: none;
        }

        .btn-green { background: #10b981; color: white; }
        .btn-pink { background: #fbcfe8; color: #be185d; }
        .btn-logout { background: #059669; color: white; }

        .btn-action:hover { transform: translateX(8px); opacity: 0.9; color: inherit; }

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-text">Sistem<span>Stok</span></div>
        <nav>
        <a href="{{ route('crew.dashboard') }}" class="nav-link"><i class="bi bi-grid-fill me-3"></i> Dashboard</a>
            <a href="{{ route('profile.index') }}" class="nav-link active"><i class="bi bi-person-fill me-3"></i> Profil</a>
            <hr class="text-white opacity-10 my-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-danger text-start">
                    <i class="bi bi-box-arrow-left me-3"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="mb-4">
        <a href="{{ route('crew.dashboard') }}" class="text-decoration-none text-muted small fw-bold">
                <i class="bi bi-arrow-left me-1"></i> KEMBALI KE DASHBOARD
            </a>
        </div>

        <div class="profile-container">
            <div class="profile-header">
            <div class="avatar-wrapper overflow-hidden">

@if($user->photo)

    <img src="{{ asset('storage/' . $user->photo) }}"
         alt="Profile"
         style="width:100%;height:100%;object-fit:cover;">

@else

    {{ strtoupper(substr($user->name, 0, 1)) }}

@endif

</div>
                <div>
                    <div class="badge-admin mb-1">{{ ucfirst($user->role) }}</div>
                    <h2 class="fw-800 mb-0 text-dark">{{ $user->name }}</h2>
                    <p class="text-muted mb-0 small fw-bold">ID Karyawan : ADM-00{{ $user->id }}</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    
                <form action="{{ route('profile.update') }}"
      method="POST"
      enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="section-label">Informasi Personal</div>
                        <div class="row g-3 mb-5">
                            <div class="col-md-12">
                                <div class="info-item">
                                    <label class="info-label">NAMA LENGKAP</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-0 ps-0"><i class="bi bi-person-circle text-primary"></i></span>
                                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" placeholder="Masukkan nama lengkap">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">OUTLET TERDAFTAR</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-0 ps-0"><i class="bi bi-geo-alt-fill text-danger"></i></span>
                                        <select name="outlet" class="form-select shadow-none">
                                            <option value="Panakkukang, Makassar" selected>Panakkukang, Makassar</option>
                                            <option value="Tamalanrea, Makassar">Tamalanrea, Makassar</option>
                                            <option value="Alauddin, Makassar">Alauddin, Makassar</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">SHIFT KERJA</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-0 ps-0"><i class="bi bi-clock-history text-primary"></i></span>
                                        <select name="shift" class="form-select shadow-none">
                                            <option value="1" selected>Full Time (Shift 1)</option>
                                            <option value="2">Morning Shift (Shift 2)</option>
                                            <option value="3">Night Shift (Shift 3)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">ALAMAT EMAIL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-0 ps-0"><i class="bi bi-envelope-fill text-warning"></i></span>
                                        <input type="email" class="form-control text-muted" value="{{ $user->email }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">

    <div class="info-item">

        <label class="info-label">
            FOTO PROFILE
        </label>

        <input type="file"
               name="photo"
               class="form-control">

    </div>

</div>
                                <button type="submit" class="btn btn-primary w-100 rounded-4 fw-bold py-3 shadow-sm">
                                    <i class="bi bi-save me-2"></i> SIMPAN PERUBAHAN
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="section-label">Statistik Aktivitas</div>
                    <div class="stat-pill shadow-sm">
                        <div class="fs-1"><i class="bi bi-lightning-charge-fill text-warning"></i></div>
                        <div>
                            <div class="fw-bold">Total Laporan Selesai: {{ $totalOpname }}</div>
                            <div class="small opacity-75">Anda telah melakukan {{ $totalOpname }} kali pencatatan stok bulan ini.</div>
                        </div>
                    </div>
                    
                </div>

                <div class="col-lg-4">
                    <div class="section-label">Action Menu</div>
                    <div class="action-list">
                    <a href="{{ route('crew.dashboard') }}" class="btn-action btn-pink">
                            <span><i class="bi bi-journal-text me-2"></i> Riwayat Stok Opname</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>

                        <a href="#" class="btn-action btn-green">
                            <span><i class="bi bi-shield-lock me-2"></i> Ganti Password</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="w-100">
                            @csrf
                            <button type="submit" class="btn-action btn-logout">
                                <span><i class="bi bi-box-arrow-left me-2"></i> Logout Aplikasi</span>
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </form>
                    </div>

                    <div class="alert alert-warning border-0 rounded-4 mt-4 p-3 small">
                        <i class="bi bi-shield-fill-check me-1"></i> Keamanan akun aktif. Selalu logout setelah selesai bertugas.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 