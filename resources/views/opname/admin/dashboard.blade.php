@extends('layouts.app')
@section('content')
<style>

:root{
    --primary:#2563eb;
    --secondary:#7c3aed;
    --success:#10b981;
    --danger:#ef4444;
    --warning:#f59e0b;
    --dark:#0f172a;
    --card:#ffffff;
    --bg:#f1f5f9;
}

body{
    background:var(--bg);
}

.dashboard-header{
    background:linear-gradient(
        135deg,
        #1e293b,
        #0f172a,
        #2563eb
    );
    border-radius:30px;
    overflow:hidden;
    position:relative;
    color:white;
}

.dashboard-header::before{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    right:-80px;
    top:-80px;
}

.dashboard-header::after{
    content:'';
    position:absolute;
    width:250px;
    height:250px;
    border-radius:50%;
    background:rgba(255,255,255,.05);
    left:-80px;
    bottom:-100px;
}

.glass-card{
    background:rgba(255,255,255,.8);
    backdrop-filter:blur(12px);
    border-radius:25px;
    border:1px solid rgba(255,255,255,.4);
    box-shadow:0 10px 40px rgba(0,0,0,.05);
}

.stat-card{
    border:none;
    border-radius:25px;
    overflow:hidden;
    transition:.3s;
    background:white;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.stat-card:hover{
    transform:translateY(-8px);
}

.stat-icon{
    width:70px;
    height:70px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
}

.section-title{
    font-weight:800;
    color:#0f172a;
}

.custom-table thead{
    background:#f8fafc;
}

.custom-table th{
    border:none;
}

.custom-table td{
    vertical-align:middle;
}

.search-box{
    border-radius:15px;
    border:none;
    padding:12px 18px;
    background:#f8fafc;
}

.quick-btn{
    border:none;
    border-radius:15px;
    padding:12px;
    font-weight:600;
    display: block;
    width: 100%;
    text-align: left;
    margin-bottom: 10px;
}

.category-box{
    background:#f8fafc;
    border-radius:18px;
    padding:20px;
    transition:.3s;
}

.category-box:hover{
    background:#e2e8f0;
}

.audit-item{
    border-left:4px solid #2563eb;
    padding-left:15px;
}

.backup-box{
    background:linear-gradient(
        135deg,
        #2563eb,
        #7c3aed
    );
    color:white;
    border-radius:25px;
}

</style>


<div class="container-fluid">

<div class="dashboard-header p-5 mb-4">

    <div class="position-relative">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h1 class="fw-bold display-5 mb-3">
                    <i class="fas fa-shield-halved me-2"></i>
                    Admin Control Center
                </h1>

                <p class="fs-5 opacity-75">

                    Kelola seluruh inventory,
                    user management,
                    kategori barang,
                    audit log,
                    dan backup database
                    dalam satu dashboard ini.

                </p>

                <div class="mt-4">

                    <span class="badge bg-light text-dark me-2 p-2">
                        {{ $products->count() }} Produk
                    </span>

                    <span class="badge bg-light text-dark me-2 p-2">
                        {{ $totalStock }} Total Stock
                    </span>

                    <span class="badge bg-danger p-2">
                        {{ $lowStockCount }} Low Stock
                    </span>

                </div>

            </div>

            <div class="col-lg-4 text-center">

                <i class="fas fa-boxes-stacked"
                   style="font-size:120px;opacity:.15;">
                </i>

            </div>

        </div>

    </div>

</div>


<div class="row g-4 mb-4">

    <div class="col-lg-3">

        <div class="stat-card p-4">

            <div class="d-flex justify-content-between">

                <div>

                    <small class="text-muted">
                        Total Produk
                    </small>

                    <h1 class="fw-bold mt-2">
                        {{ $products->count() }}
                    </h1>

                </div>

                <div class="stat-icon bg-primary bg-opacity-10 text-primary">

                    <i class="fas fa-box"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="stat-card p-4">

            <div class="d-flex justify-content-between">

                <div>

                    <small class="text-muted">
                        Total User
                    </small>

                    <h1 class="fw-bold mt-2">
                        {{ $totalUsers }}
                    </h1>

                </div>

                <div class="stat-icon bg-success bg-opacity-10 text-success">

                    <i class="fas fa-users"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="stat-card p-4">

            <div class="d-flex justify-content-between">

                <div>

                    <small class="text-muted">
                        Total Stock
                    </small>

                    <h1 class="fw-bold mt-2">
                        {{ $totalStock }}
                    </h1>

                </div>

                <div class="stat-icon bg-warning bg-opacity-10 text-warning">

                    <i class="fas fa-warehouse"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="stat-card p-4">

            <div class="d-flex justify-content-between">

                <div>

                    <small class="text-muted">
                        Low Stock
                    </small>

                    <h1 class="fw-bold text-danger mt-2">
                        {{ $lowStockCount }}
                    </h1>

                </div>

                <div class="stat-icon bg-danger bg-opacity-10 text-danger">

                    <i class="fas fa-triangle-exclamation"></i>

                </div>

            </div>

        </div>

    </div>

</div>
<div class="row g-4 mb-4">

    <div class="col-lg-8">

        <div class="glass-card p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h3 class="section-title mb-1">
                        Data Barang Inventory
                    </h3>

                    <small class="text-muted">
                        Seluruh barang yang terdaftar pada sistem
                    </small>

                </div>

                <button
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#addProductModal">

                    <i class="fas fa-plus me-2"></i>
                    Tambah Barang

                </button>

            </div>

            <div class="mb-4">

                <input
                    type="text"
                    id="searchProduct"
                    class="form-control search-box"
                    placeholder="Cari nama barang...">

            </div>

            <div class="table-responsive">

                <table
                    class="table custom-table align-middle"
                    id="productTable">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Nama Barang</th>

                            <th>Kategori</th>

                            <th>Stok</th>

                            <th>Min Stock</th>

                            <th>Status</th>

                            <th width="220">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>

                                <strong>
                                    {{ $product->name }}
                                </strong>

                                <br>

                                <small class="text-muted">

                                    {{ $product->unit }}

                                </small>

                            </td>

                            <td>

                                {{ $product->category->name ?? '-' }}

                            </td>

                            <td>

                                <span class="fw-bold">

                                    {{ $product->current_stock }}

                                </span>

                            </td>

                            <td>

                                {{ $product->min_stock }}

                            </td>

                            <td>

                                @if($product->current_stock <= $product->min_stock)

                                    <span class="badge bg-danger">

                                        Low Stock

                                    </span>

                                @elseif($product->current_stock <= ($product->min_stock + 10))

                                    <span class="badge bg-warning text-dark">

                                        Warning

                                    </span>

                                @else

                                    <span class="badge bg-success">

                                        Safe

                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a
                                        href="{{ route('admin.print',$product->id) }}"
                                        class="btn btn-sm btn-dark">

                                        <i class="fas fa-print"></i>

                                    </a>

                                    <button
                                        class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $product->id }}">

                                        <i class="fas fa-edit"></i>

                                    </button>

                                    <form
                                        action="{{ route('admin.product.destroy',$product->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            onclick="return confirm('Hapus barang ini?')"
                                            class="btn btn-sm btn-danger">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                Tidak ada data barang

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="glass-card p-4 mb-4">

            <h4 class="fw-bold mb-4">
                Quick Menu
            </h4>

            <a href="{{ route('admin.laporan') }}" class="btn btn-secondary quick-btn" style="background-color: var(--secondary)">
                <i class="fas fa-file-invoice me-2"></i>
                Laporan Stock Opname
            </a>

            <a href="{{ route('admin.pengiriman.index') }}" class="btn btn-primary quick-btn">
                <i class="fas fa-truck me-2"></i>
                Pengiriman Barang
            </a>
            
            <a href="{{ route('admin.users') }}" class="btn btn-primary quick-btn">
                <i class="fas fa-users me-2"></i>
                User Management
            </a>

            <a href="{{ route('admin.kategori') }}" class="btn btn-success quick-btn">
                <i class="fas fa-tags me-2"></i>
                Kategori Barang
            </a>

            <a href="{{ route('admin.audit') }}" class="btn btn-dark quick-btn">
                <i class="fas fa-clipboard-list me-2"></i>
                Audit Log
            </a>

            <a href="{{ route('admin.backup') }}" class="btn btn-warning quick-btn">
                <i class="fas fa-database me-2"></i>
                Backup Database
            </a>

        </div>

        <div class="glass-card p-4">

            <h4 class="fw-bold mb-3">
                Low Stock Alert
            </h4>

            @php
            $lowProducts = $products->where(
                'current_stock',
                '<=',
                'min_stock'
            );
            @endphp

            @forelse($lowProducts as $item)

                <div class="alert alert-danger mb-2">

                    <strong>
                        {{ $item->name }}
                    </strong> 

                    <br>

                    Stok: {{ $item->current_stock }} {{ $item->unit }}

                </div>

            @empty

                <div class="alert alert-success">
                    Semua stok aman
                </div>

            @endforelse

        </div>

    </div>

</div>

<div class="modal fade" id="addProductModal">

    <div class="modal-dialog modal-lg">

        <form action="{{ route('admin.product.store') }}" method="POST" class="modal-content">

            @csrf

            <div class="modal-header">

                <h5 class="modal-title">
                    Tambah Barang Baru
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Barang
                        </label>

                        <input type="text" name="name" class="form-control" required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select name="category_id" class="form-select" required>

                            <option value="">
                                Pilih Kategori
                            </option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Satuan
                        </label>

                        <input type="text" name="unit" class="form-control" placeholder="Kg / Pcs">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Konversi
                        </label>

                        <input type="number" step="0.01" name="conversion_value" value="1" class="form-control">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Minimum Stock
                        </label>

                        <input type="number" name="min_stock" value="10" class="form-control">

                    </div>

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Stock Awal
                        </label>

                        <input type="number" name="current_stock" value="0" class="form-control">

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-save me-2"></i>
                    Simpan Barang
                </button>

            </div>

        </form>

    </div>

</div>

@foreach($products as $product)

<div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <form action="{{ route('admin.product.update',$product->id) }}" method="POST" class="modal-content">

            @csrf
            @method('PUT')

            <div class="modal-header">

                <h5 class="modal-title">
                    Edit Barang
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Barang
                        </label>

                        <input type="text" name="name" value="{{ $product->name }}" class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select name="category_id" class="form-select">

                            @foreach($categories as $category)

                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Satuan</label>

                        <input type="text" name="unit" value="{{ $product->unit }}" class="form-control">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Konversi</label>

                        <input type="number" step="0.01" name="conversion_value" value="{{ $product->conversion_value }}" class="form-control">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Minimum Stock</label>

                        <input type="number" name="min_stock" value="{{ $product->min_stock }}" class="form-control">

                    </div>

                    <div class="col-md-12 mb-3">

                        <label>Current Stock</label>

                        <input type="number" name="current_stock" value="{{ $product->current_stock }}" class="form-control">

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button class="btn btn-warning w-100">
                    <i class="fas fa-save me-2"></i>
                    Update Barang
                </button>

            </div>

        </form>

    </div>

</div>

@endforeach



</div>

<script>

document.getElementById('searchProduct').addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll('#productTable tbody tr');

    rows.forEach(row => {

        let text = row.innerText.toLowerCase();

        row.style.display = text.includes(value) ? '' : 'none';

    });

});

</script>

@endsection