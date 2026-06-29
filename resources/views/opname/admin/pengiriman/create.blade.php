@extends('layouts.app')

@section('content')
<style>
    /* Base Modern Dashboard Theme */
    body {
        background: #f8fafc;
        color: #334155;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Card Box Clean Style */
    .modern-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.02);
    }

    /* Custom Form Element */
    .modern-select, .modern-input {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #1e293b !important;
        border-radius: 8px;
        padding: 0.6rem 1rem;
        transition: all 0.2s ease;
    }
    .modern-select:focus, .modern-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
    }

    /* Table Design Clean & Sleek */
    .modern-table {
        margin-bottom: 0;
    }
    .modern-table thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }
    .modern-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    .modern-table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Input Qty Standar Dashboard */
    .qty-input {
        max-width: 100px;
        text-align: center;
        font-weight: 600;
        border-color: #cbd5e1;
    }

    /* Button Primary Sleek */
    .btn-modern {
        background-color: #3b82f6;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        font-size: 0.9rem;
        transition: background-color 0.2s;
    }
    .btn-modern:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    /* Custom Badge Minimalis */
    .modern-badge {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.35rem 0.7rem;
        border-radius: 6px;
    }
</style>

<div class="container py-4">
    
    <div class="mb-4">
        <h3 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-plus text-primary"></i>
            Buat Surat Jalan
        </h3>
        <p class="text-muted small mb-0">Silakan pilih cabang tujuan untuk memproses distribusi stok barang.</p>
    </div>

    <div class="card modern-card border-0">
        <div class="card-body p-4">

            <form method="GET" action="{{ route('admin.pengiriman.create') }}">
                <div class="mb-3" style="max-width: 400px;">
                    <label class="form-label small fw-semibold text-secondary mb-2">
                        Cabang Tujuan
                    </label>
                    <select name="cabang_id" class="form-select modern-select" onchange="this.form.submit()">
                        <option value="">-- Pilih Cabang Tujuan --</option>
                        @foreach($cabangs as $cabang)
                            <option value="{{ $cabang->id }}" {{ request('cabang_id') == $cabang->id ? 'selected' : '' }}>
                                {{ $cabang->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            @if(request('cabang_id'))
                <hr class="my-4" style="color: #e2e8f0;">

                @if($products->count())
                <form method="POST" action="{{ route('admin.pengiriman.store') }}">
                    @csrf

                    <input type="hidden" name="cabang_id" value="{{ request('cabang_id') }}">
                    <input type="hidden" name="tujuan" value="{{ optional($cabangs->find(request('cabang_id')))->nama }}">
                    <input type="hidden" name="tanggal_kirim" value="{{ date('Y-m-d') }}">

                    <div class="table-responsive rounded-3 border overflow-hidden mb-4">
                        <table class="table modern-table align-middle">
                            <thead>
                                <tr>
                                    <th width="60" class="text-center">No</th>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Stok Cabang</th>
                                    <th class="text-center">Min Stok</th>
                                    <th width="140" class="text-center">Qty Kirim</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $item)
                                <tr>
                                    <td class="text-center text-muted fw-medium">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-semibold text-dark">{{ $item->product->name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="modern-badge bg-light text-secondary border">
                                            {{ $item->stock }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="modern-badge bg-danger-subtle text-danger">
                                            {{ $item->min_stock }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <input type="number" 
                                               class="form-control modern-input qty-input mx-auto" 
                                               name="products[{{ $item->product_id }}]" 
                                               value="{{ max(0, ($item->min_stock + 10) - $item->stock) }}" 
                                               min="0">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-modern d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle"></i> Simpan & Buat Surat Jalan
                        </button>
                    </div>
                </form>

                @else
                    <div class="alert alert-success d-flex align-items-center gap-2 border-0 rounded-3 p-3 mb-0" style="background-color: #f0fdf4; color: #166534;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>
                            <strong>Semua stok cabang aman!</strong> Tidak ada produk yang berada di bawah limit minimum saat ini.
                        </div>
                    </div>
                @endif
            @endif

        </div>
    </div>

</div>
@endsection