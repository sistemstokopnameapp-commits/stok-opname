<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - Sistem Stok Opname</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #0f172a;
            --accent-color: #2563eb;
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

        /* Components Styling */
        .dashboard-header {
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            border-radius: 30px;
            padding: 40px;
            color: white;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(37, 99, 235, 0.15);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            filter: blur(50px);
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 12px;
            font-weight: 600;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 10px #22c55e;
        }

        .modern-card {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            border: 1px solid #f1f5f9;
        }

        .modern-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .chart-card {
            background: white;
            border: none;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            border: 1px solid #f1f5f9;
        }

        .card-top {
            padding: 20px 25px;
            border-bottom: 1px solid #f1f5f9;
        }

        .card-top h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .activity-container {
            max-height: 385px; 
            overflow-y: auto;
            padding-right: 4px;
        }

        /* Custom Scrollbar */
        .activity-container::-webkit-scrollbar {
            width: 6px;
        }
        .activity-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        .activity-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .activity-item {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item:hover {
            background: #f8fafc;
        }

        .stock-badge {
            background: rgba(37, 99, 235, 0.1);
            color: var(--accent-color);
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .user-avatar {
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
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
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
            <a href="{{ route('manager.dashboard') }}" class="sidebar-link active">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('manager.profile') }}" class="sidebar-link">
                <i class="bi bi-person-fill"></i>
                <span>Profile</span>
            </a>
        </li>
        <li class="sidebar-item">
    <a href="{{ route('manager.opname.pending') }}"
       class="sidebar-link">

        <i class="bi bi-check2-square"></i>

        <span>
            Approval Opname
        </span>

    </a>
</li>
    </ul>
</div>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <h5 class="m-0 fw-semibold text-secondary">Dashboard</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <span class="d-block fw-bold small text-dark">aldymanager</span>
                <span class="text-muted small" style="font-size: 11px;">MANAGER</span>
            </div>
            <div class="dropdown">
                <div class="user-avatar dropdown-toggle" style="cursor: pointer;" data-bs-toggle="dropdown">
                    A
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2" style="border-radius: 12px;">
                    <li><a class="dropdown-menu-item px-3 py-2 text-secondary text-decoration-none d-block small" href="{{ route('manager.profile') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                    <li><hr class="dropdown-divider opacity-50"></li>
                    <li><a class="dropdown-menu-item px-3 py-2 text-danger text-decoration-none d-block small" href="#"><i class="bi bi-box-arrow-right me-2"></i>Log out</a></li>
                </ul>
            </div>
        </div>
    </div>

    {{-- HEADER BANNER --}}
    <div class="dashboard-header mb-4">
        <div class="status-chip mb-3">
            <span class="status-dot"></span>
            Realtime Monitoring System Active
        </div>
        <h1 class="fw-bold tracking-tight">Manager Dashboard</h1>
        <p class="opacity-75 mb-0">
            Pantau pergerakan stok, transaksi opname, dan approval aktivitas inventory secara realtime.
        </p>
        
    </div>

    {{-- SUMMARY STATS --}}
    <div class="row g-4 mb-4">

{{-- TOTAL PRODUK --}}
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Total Produk
        </small>

        <h2 class="fw-bold">
            {{ $totalProducts }}
        </h2>
    </div>
</div>

{{-- TOTAL STOCK --}}
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Total Stock
        </small>

        <h2 class="fw-bold">
            {{ $totalStocks }}
        </h2>
    </div>
</div>

{{-- RESTOCK --}}
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Restock Alert
        </small>

        <h2 class="fw-bold text-danger">
            {{ $lowStocks }}
        </h2>
    </div>
</div>

{{-- TOTAL AKTIVITAS --}}
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Total Aktivitas
        </small>

        <h2 class="fw-bold">
            {{ $totalTransactions }}
        </h2>
    </div>
</div>

{{-- APPROVAL PENDING --}}
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Approval Pending
        </small>

        <h2 class="fw-bold text-warning">
            {{ $pending }}
        </h2>
    </div>
</div>

{{-- CABANG RESTOCK --}}
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Cabang Restock
        </small>

        <h2 class="fw-bold text-danger">
            {{ $lowStockCabang }}
        </h2>
    </div>
</div>

{{-- SURAT JALAN --}}
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Surat Jalan
        </small>

        <h2 class="fw-bold text-primary">
            {{ $totalPengiriman }}
        </h2>
    </div>
</div>

</div>

    {{-- GRAPHS & ACTIVITIES CONTENT --}}
    <div class="row g-4">
        {{-- VISUALISASI CHART --}}
        <div class="col-lg-8">
            <div class="chart-card p-2 h-100">
                <div class="card-top">
                    <h4>Visualisasi Data Stock</h4>
                </div>
                <div class="row p-4 align-items-center">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <canvas id="stockChart" style="max-height: 320px;"></canvas>
                    </div>
                    <div class="col-lg-4">
                        <canvas id="statusChart" style="max-height: 220px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- AKTIVITAS CREW BOX (FIXED HEIGHT SCROLLABLE) --}}
        <div class="col-lg-4">
            <div class="chart-card h-100">
                <div class="card-top">
                    <h4>Aktivitas Crew Terbaru</h4>
                </div>
                <div class="activity-container">
                    @forelse($transactions as $t)
                        @foreach($t->details as $d)
                            <div class="activity-item">
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.95rem;">
                                        {{ $d->product->name ?? '-' }}
                                    </div>
                                    <small class="text-muted d-block my-1" style="font-size: 11px;">
                                        <i class="bi bi-clock me-1"></i>{{ optional($d->created_at)->diffForHumans() ?? $t->created_at->diffForHumans() }}
                                    </small>
                                    <div class="text-success fw-medium" style="font-size: 11px;">
                                        Input stock opname
                                    </div>
                                </div>
                                <div class="stock-badge">
                                    {{ $d->stok_fisik ?? 0 }} {{ $d->product->unit ?? '' }}
                                </div>
                            </div>
                        @endforeach
                    @empty
                        <div class="p-5 text-center text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada aktivitas opname.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Approval Pending
        </small>

        <h2 class="fw-bold text-warning">
            {{ $pending }}
        </h2>
    </div>
</div>

<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Cabang Restock
        </small>

        <h2 class="fw-bold text-danger">
            {{ $lowStockCabang }}
        </h2>
    </div>
</div>

<div class="col-6 col-lg-3">
    <div class="modern-card p-4">
        <small class="text-muted">
            Surat Jalan
        </small>

        <h2 class="fw-bold text-primary">
            {{ $totalPengiriman }}
        </h2>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Line Chart - Visualisasi Stock
const ctx = document.getElementById('stockChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 300);
gradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)');
gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Stok Saat Ini',
            data: {!! json_encode($stocks) !!},
            borderColor: '#2563eb',
            borderWidth: 3,
            backgroundColor: gradient,
            fill: true,
            tension: 0.35,
            pointBackgroundColor: '#2563eb',
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { grid: { display: true, color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});

// Doughnut Chart - Status Ringkasan
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Aman', 'Restock'],
        datasets: [{
            data: [
                {{ $totalProducts - $lowStocks }},
                {{ $lowStocks }}
            ],
            backgroundColor: ['#22c55e', '#ef4444'],
            borderWidth: 4,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, padding: 15, font: { size: 11 } }
            }
        },
        cutout: '70%'
    }
});
</script>
</body>
</html>