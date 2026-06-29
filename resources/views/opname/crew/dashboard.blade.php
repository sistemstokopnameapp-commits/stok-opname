<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventaris</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --bg-light: #f1f5f9;
            --primary: #10b981;
            --dark: #111827;
        }

        body {
            background: var(--bg-light);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* SIDEBAR */ 
        @media(max-width:992px){

.sidebar{
    width:100%;
    height:auto;
    position:relative;
    padding:15px;
    border-radius:0 0 25px 25px;
}

.main-content{
    margin-left:0;
    padding:15px;
}

.nav-link{
    font-size:14px;
}

.table-container{
    padding:15px;
}

.welcome-banner{
    padding:25px;
}

.search-box{
    width:100%;
}
}
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
        }

        .logo {
            color: white;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .logo span {
            color: var(--primary);
        }

        .nav-link {
            color: #cbd5e1;
            padding: 12px 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            text-decoration: none;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--primary);
            color: white;
        }

        /* MAIN */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 35px;
        }

        /* HERO PREMIUM */
        .welcome-banner {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 40px;
            border-radius: 25px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            top: -50px;
            right: -50px;
        }

        /* CARD */
        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        /* TABLE */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
        }

        /* SEARCH */
        .search-box {
            background: white;
            padding: 10px 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 300px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
        }
        .dark-mode{
    --bg-light:#0f172a;
    --dark:#020617;
}

.dark-mode body{
    background:#0f172a;
    color:white;
}

.dark-mode .table-container,
.dark-mode .stat-card,
.dark-mode .search-box{
    background:#1e293b;
    color:white;
    border-color:#334155;
}
.dark-mode{
    background:#0f172a;
    color:white;
}

.dark-mode .table-container,
.dark-mode .stat-card,
.dark-mode .search-box{
    background:#1e293b;
    color:white;
    border-color:#334155;
}

.dark-mode table{
    color:white;
}

.dark-mode .table{
    --bs-table-bg:#1e293b;
    --bs-table-color:white;
}

.dark-mode .table tr{
    border-color:#334155;
}

.dark-mode .text-muted{
    color:#cbd5e1 !important;
}
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">Sistem <span>Opname</span></div>

    <a href="{{ route('crew.dashboard') }}" class="nav-link active">
        <i class="bi bi-grid me-2"></i> Dashboard
    </a>

    <a href="{{ route('opname.create') }}" class="nav-link">
        <i class="bi bi-pencil-square me-2"></i> Input Opname
    </a>

    <a href="{{ route('restock.index') }}" class="nav-link">
        <i class="bi bi-cart-check me-2"></i> Restock
    </a>

    <hr class="text-secondary">

    <a href="{{ route('profile.index') }}" class="nav-link">
        <i class="bi bi-person me-2"></i> Profil
    </a> 
    <a href="{{ route('opname.history') }}" class="nav-link">
    <i class="bi bi-clock-history me-2"></i> Riwayat
</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="nav-link border-0 bg-transparent text-danger w-100 text-start">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </button>
    </form>
</div>

<!-- MAIN -->
<div class="main-content">
<button id="darkToggle" class="btn btn-dark rounded-pill mb-3">
    <i class="bi bi-moon-stars"></i> Dark Mode
</button>
    <!-- HERO -->
    <div class="welcome-banner">
        <h2 class="fw-bold">Halo, {{ explode(' ', Auth::user()->name)[0] }} 👋</h2>
        <p>Monitoring stok & aktivitas gudang secara realtime</p>
    </div>

    <!-- SEARCH + INFO -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div class="search-box">
            <i class="bi bi-search text-muted"></i>
            <input type="text" id="searchInput" placeholder="Cari produk...">
        </div>

        <div class="text-muted small">
            {{ date('d F Y') }}
        </div>

    </div>

    <!-- STAT -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <h6>Total Produk</h6>
                <h3>{{ $products->total() }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card text-danger">
                <h6>Perlu Restock</h6>
                <h3>{{ $products->where('current_stock','<=',5)->count() }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card text-success">
                <h6>Stok Aman</h6>
                <h3>{{ $products->where('current_stock','>',5)->count() }}</h3>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="table-container mb-4">
        <h6 class="fw-bold mb-3">
            <i class="bi bi-graph-up text-success me-2"></i> Tren Stok
        </h6>

        <canvas id="stockChart"></canvas>
    </div> 
    @if($lowStockProducts->count() > 0)
<div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">

    <div class="d-flex align-items-center mb-2">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Stok Menipis</strong>
    </div>

    <div class="small">
        @foreach($lowStockProducts as $item)
            <span class="badge bg-danger me-1 mb-1">
            {{ $item->name }} ({{ $item->current_stock }})
            </span>
        @endforeach
    </div>

</div>
@endif

    <!-- TABLE -->
    @php
$kategoriMap = [
    'bread' => 'ROTI',
    'jams' => 'SAUS & SELAI',
    'liquid' => 'MINUMAN',
    'snack_cake' => 'SNACK & CAKE',
];
@endphp
    <div class="table-container">
        
        <h5 class="fw-bold mb-3">Data Produk</h5>

        <div class="table-responsive">

<table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="productTable">
            @if($products->count() == 0)

<tr>
    <td colspan="4" class="text-center py-4 text-muted">
        Tidak ada data produk
    </td>
</tr>

@endif
                @foreach($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>
    @php
        $category = is_string($p->category) ? $p->category : '-';
    @endphp

    {{ $kategoriMap[$category] ?? strtoupper($category) }}
</td>
                    <td>{{ $p->current_stock }}</td>
                    <td>
                        @if($p->current_stock <= 5)
                            <span class="text-danger">Restock</span>
                        @else
                            <span class="text-success">Aman</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>

<div class="mt-4 d-flex justify-content-center">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
    </div>

</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // SEARCH
    document.getElementById('searchInput')
.addEventListener('keyup', function () {

    let filter = this.value.toLowerCase();

    document.querySelectorAll('#productTable tr')
    .forEach(row => {

        row.style.display =
        row.innerText.toLowerCase()
        .includes(filter)
        ? ''
        : 'none';

    });

});

    // CHART
    new Chart(document.getElementById('stockChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Stok Produk',
            data: {!! json_encode($chartStocks) !!},
            borderColor: '#10b981',
            fill: true,
            tension: 0.4
        }]
    }
});
</script>
<script>
const toggle = document.getElementById('darkToggle');

toggle.addEventListener('click', () => {

    document.body.classList.toggle('dark-mode');

    localStorage.setItem(
        'darkMode',
        document.body.classList.contains('dark-mode')
    );
});

if(localStorage.getItem('darkMode') === 'true'){
    document.body.classList.add('dark-mode');
}
</script>
</body>
</html>