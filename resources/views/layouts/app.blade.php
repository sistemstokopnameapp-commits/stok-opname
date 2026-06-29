<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Stok Opname</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background:#f1f5f9;
            font-family:'Segoe UI',sans-serif;
        }

        .sidebar{
            min-height:100vh;
            background:linear-gradient(
                180deg,
                #0f172a,
                #1e293b
            );
            color:white;
        }

        .sidebar .nav-link{
            color:#cbd5e1;
            border-radius:12px;
            margin:4px 10px;
            transition:.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active{
            background:#334155;
            color:white;
        }

        .topbar{
            background:white;
            border-radius:20px;
            padding:15px 25px;
            box-shadow:0 5px 20px rgba(0,0,0,.06);
        }

        .brand{
            font-size:22px;
            font-weight:800;
        }

        .content-area{
            padding:25px;
        }

        .avatar{
            width:45px;
            height:45px;
            border-radius:50%;
            background:#0d6efd;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->

    <div class="col-md-2 sidebar p-3">

        <h3 class="fw-bold mb-4">
            <i class="fas fa-boxes me-2"></i>
            SISTEM STOK OPNAME
        </h3>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-chart-line me-2"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.users') }}">
                    <i class="fas fa-users me-2"></i>
                    Users
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.kategori') }}">
                    <i class="fas fa-tags me-2"></i>
                    Kategori
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.audit') }}">
                    <i class="fas fa-clipboard-list me-2"></i>
                    Audit Log
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.backup') }}">
                    <i class="fas fa-database me-2"></i>
                    Backup
                </a>
            </li>

            <li class="nav-item mt-3">
                <a class="nav-link" href="{{ route('profile.index') }}">
                    <i class="fas fa-user me-2"></i>
                    Profile
                </a>
            </li>

        </ul>

    </div>

    <!-- CONTENT -->

    <div class="col-md-10 content-area">

        <div class="topbar d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-0">
                    
                </h4>
            </div>

            <div class="d-flex align-items-center">

                <div class="avatar me-2">
                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                </div>

                <div class="me-3">
                    <strong>{{ Auth::user()->name }}</strong>
                    <br>
                    <small class="text-muted">
                        {{ strtoupper(Auth::user()->role) }}
                    </small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger">
                        Logout
                    </button>
                </form>

            </div>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>