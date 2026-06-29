@extends('layouts.app')

@section('content')
<style>
    body {
        background: #f8fafc;
        color: #334155;
    }

    /* Card Layout Modern */
    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    }

    /* Perbaikan Visual Table */
    .table {
        margin-bottom: 0;
    }
    .table thead th {
        background-color: #f1f5f9;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }
    .table tbody td {
        padding: 1rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Batasan Radius & Tombol */
    .btn {
        border-radius: 10px;
        font-weight: 600;
        padding: 0.55rem 1.2rem;
        transition: all 0.2s;
    }
    .btn-sm {
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        border-radius: 8px;
    }
    
    /* Custom Badge Status */
    .badge-status {
        padding: 0.5em 0.85em;
        font-weight: 600;
        border-radius: 8px;
        font-size: 0.8rem;
    }
</style>

<div class="container py-4">

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                <i class="bi bi-truck text-primary"></i>
                Data Pengiriman Logistik
            </h3>
            <p class="text-muted small mb-0">Kelola rincian logistik, surat jalan, dan cetak dokumen manifes pengiriman.</p>
        </div>
        <div>
            <a href="{{ route('admin.pengiriman.create') }}" class="btn btn-primary shadow-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Buat Surat Jalan
            </a>
        </div>
    </div>

    <div class="card glass-card">
        <div class="card-body p-4">
            <div class="table-responsive rounded-3 overflow-hidden border">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No Surat</th>
                            <th>Lokasi Tujuan</th>
                            <th>Tanggal Kirim</th>
                            <th width="150">Status Manifes</th>
                            <th width="180" class="text-center">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td class="fw-bold text-primary">
                                {{ $item->nomor_surat }}
                            </td>
                            
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-geo-alt text-secondary"></i>
                                    <span class="fw-medium">{{ $item->tujuan }}</span>
                                </div>
                            </td>
                            
                            <td class="text-muted">
                                {{ \Carbon\Carbon::parse($item->tanggal_kirim)->translatedFormat('d F Y') }}
                            </td>

                            <td>
                                @if(strtolower($item->status) == 'selesai' || strtolower($item->status) == 'delivered')
                                    <span class="badge-status badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                    </span>
                                @elseif(strtolower($item->status) == 'proses' || strtolower($item->status) == 'shipping')
                                    <span class="badge-status badge bg-warning-subtle text-warning border border-warning-subtle">
                                        <i class="bi bi-truck me-1"></i> Di Jalan
                                    </span>
                                @else
                                    <span class="badge-status badge bg-info-subtle text-info border border-info-subtle">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-inline-flex gap-1.5">
                                    <a href="{{ route('admin.pengiriman.surat-jalan', $item->id) }}" class="btn btn-light btn-sm border text-primary" title="Lihat Tampilan Web">
                                        <i class="bi bi-eye"></i> View
                                    </a>

                                    <a href="{{ route('admin.pengiriman.pdf', $item->id) }}" class="btn btn-outline-danger btn-sm" title="Unduh File PDF">
                                        <i class="bi bi-file-earmark-pdf"></i> PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="text-center py-5 my-2">
                                    <i class="bi bi-inbox display-4 text-muted"></i>
                                    <h5 class="mt-3 fw-bold text-dark">Data Pengiriman Kosong</h5>
                                    <p class="text-muted small mb-0">Belum ada daftar manifes atau surat jalan yang dibuat.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection