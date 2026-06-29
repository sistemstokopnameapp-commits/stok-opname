@extends('layouts.app')

@section('content')

<style>

    body{
        background: #f1f5f9;
    }

    .profile-header{
        background: linear-gradient(135deg,#0f172a,#1e293b,#111827);
        border-radius: 30px;
        overflow: hidden;
        position: relative;
    }

    .profile-header::before{
        content:'';
        position:absolute;
        width:300px;
        height:300px;
        background: rgba(255,255,255,0.05);
        border-radius:50%;
        top:-100px;
        right:-80px;
    }

    .profile-avatar{
        width:120px;
        height:120px;
        border-radius:50%;
        object-fit:cover;
        border:5px solid rgba(255,255,255,0.2);
        box-shadow:0 10px 30px rgba(0,0,0,0.3);
    }

    .default-avatar{
        width:120px;
        height:120px;
        border-radius:50%;
        background:white;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:42px;
        font-weight:800;
        color:#111827;
        border:5px solid rgba(255,255,255,0.2);
    }

    .glass-card{
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(10px);
        border-radius:25px;
        border:1px solid rgba(255,255,255,0.5);
        box-shadow:0 10px 40px rgba(15,23,42,0.08);
    }

    .stat-card{
        border:none;
        border-radius:25px;
        overflow:hidden;
        transition:0.3s;
        background:white;
        box-shadow:0 8px 30px rgba(0,0,0,0.05);
    }

    .stat-card:hover{
        transform:translateY(-8px);
    }

    .icon-box{
        width:70px;
        height:70px;
        border-radius:20px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:28px;
    }

    .quick-btn{
        border:none;
        border-radius:18px;
        padding:16px;
        font-weight:700;
        transition:0.3s;
    }

    .quick-btn:hover{
        transform:scale(1.03);
    }

    .upload-box{
        background:#f8fafc;
        border:2px dashed #cbd5e1;
        border-radius:20px;
        padding:25px;
    }

    .info-box{
        background:#f8fafc;
        border-radius:20px;
        padding:20px;
        transition:0.3s;
    }

    .info-box:hover{
        background:#e2e8f0;
    }

    .badge-admin{
        background:linear-gradient(135deg,#ef4444,#dc2626);
        border:none;
        padding:10px 18px;
        border-radius:50px;
        font-size:12px;
        letter-spacing:1px;
    }

</style>

<div class="container-fluid py-4">

    <!-- HEADER -->

    <div class="profile-header p-5 mb-4 text-white">

        <div class="d-flex align-items-center position-relative">

            <!-- FOTO -->

            <div>

                @if($user->photo)

                    <img src="{{ asset('storage/' . $user->photo) }}"
                         class="profile-avatar">

                @else

                    <div class="default-avatar">
                        {{ strtoupper(substr($user->name,0,1)) }}
                    </div>

                @endif

            </div>

            <!-- TEXT -->

            <div class="ms-4">

                <span class="badge badge-admin mb-3">
                    SUPER ADMIN
                </span>

                <h1 class="fw-bold mb-1">
                    {{ $user->name }}
                </h1>

                <p class="opacity-75 fs-5 mb-2">
                    {{ $user->email }}
                </p>

                <small class="opacity-50">
                    Last login • Today
                </small>

            </div>

        </div>

    </div>

    <!-- STATISTICS -->

    <div class="row g-4 mb-4">

        <div class="col-lg-4">

            <div class="stat-card p-4 h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted fw-semibold">
                            Total Users
                        </small>

                        <h1 class="fw-bold mt-2">
                            {{ $totalUsers }}
                        </h1>

                    </div>

                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="stat-card p-4 h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted fw-semibold">
                            Total Products
                        </small>

                        <h1 class="fw-bold mt-2">
                            {{ $totalProducts }}
                        </h1>

                    </div>

                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="stat-card p-4 h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted fw-semibold">
                            Low Stock Alert
                        </small>

                        <h1 class="fw-bold mt-2 text-danger">
                            {{ $totalLowStock }}
                        </h1>

                    </div>

                    <div class="icon-box bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- CONTENT -->

    <div class="row g-4">

        <!-- LEFT -->

        <div class="col-lg-8">

            <div class="glass-card p-4 h-100">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h3 class="fw-bold mb-1">
                            Administrator Information
                        </h3>

                        <small class="text-muted">
                            Kelola informasi akun administrator
                        </small>

                    </div>

                    <div class="text-danger fs-2">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>

                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="info-box">

                            <small class="text-muted d-block mb-2">
                                Full Name
                            </small>

                            <h5 class="fw-bold mb-0">
                                {{ $user->name }}
                            </h5>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-box">

                            <small class="text-muted d-block mb-2">
                                Email Address
                            </small>

                            <h5 class="fw-bold mb-0">
                                {{ $user->email }}
                            </h5>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-box">

                            <small class="text-muted d-block mb-2">
                                Role Access
                            </small>

                            <h5 class="fw-bold mb-0">
                                Super Administrator
                            </h5>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-box">

                            <small class="text-muted d-block mb-2">
                                Total Stock Opname
                            </small>

                            <h5 class="fw-bold mb-0">
                                {{ $totalOpname }}
                            </h5>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-4">

            <div class="glass-card p-4 mb-4">

                <h4 class="fw-bold mb-4">
                    Upload Profile
                </h4>

                <form action="{{ route('profile.update') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="upload-box mb-3 text-center">

                        <i class="bi bi-cloud-arrow-up-fill fs-1 text-secondary"></i>

                        <p class="fw-semibold mt-3 mb-2">
                            Upload your new profile picture
                        </p>

                        <input type="file"
                               name="photo"
                               class="form-control">

                    </div>

                    <button type="submit"
                            class="btn btn-dark quick-btn w-100">

                        <i class="bi bi-upload me-2"></i>
                        Upload Photo

                    </button>

                </form>

            </div>

            <!-- QUICK MENU -->

            <div class="glass-card p-4">

                <h4 class="fw-bold mb-4">
                    Quick Access
                </h4>

                <div class="d-grid gap-3">

                    <a href="{{ route('admin.dashboard') }}"
                       class="btn btn-dark quick-btn">

                        <i class="bi bi-grid-fill me-2"></i>
                        Dashboard Admin

                    </a>

                    <a href="{{ route('admin.inventory') }}"
                       class="btn btn-success quick-btn">

                        <i class="bi bi-box-seam me-2"></i>
                        Inventory Management

                    </a>

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button class="btn btn-danger quick-btn w-100">

                            <i class="bi bi-box-arrow-left me-2"></i>
                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection