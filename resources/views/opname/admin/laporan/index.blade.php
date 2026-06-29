<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Stock Opname</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            color: #334155;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        /* Glassmorphic & Modern Card Style */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
            transition: all 0.3s ease;
        }

        /* Stat Card Customization */
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Form Controls */
        .form-select, .form-control {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 0.6rem 1rem;
            font-size: 0.95rem;
        }
        .form-select:focus, .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        /* Table Styling */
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
            border-bottom: 2px solid #e2e3e5;
        }
        .table tbody td {
            padding: 1rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }
        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Badges & Buttons */
        .badge {
            padding: 0.5em 0.85em;
            font-weight: 600;
            border-radius: 8px;
        }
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
        .btn-primary { background-color: #3b82f6; border: none; }
        .btn-primary:hover { background-color: #2563eb; }
        .btn-danger { background-color: #ef4444; border: none; }
        .btn-danger:hover { background-color: #dc2626; }

        .page-title {
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.5px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 pb-2">
        <div>
            <h2 class="page-title d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-bar-graph text-primary"></i>
                Laporan Stock Opname
            </h2>
            <p class="text-muted mb-0">
                Pantau dan unduh rekapitulasi aktivitas pemeriksaan stok berkala.
            </p>
        </div>
    </div>

    <div class="card glass-card mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.laporan') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-muted text-uppercase mb-2">Bulan</label>
                        <select name="bulan" class="form-select">
                            <option value="">Semua Bulan</option>
                            @php
                                $bulanList = [
                                    1=>"Januari", 2=>"Februari", 3=>"Maret", 4=>"April", 
                                    5=>"Mei", 6=>"Juni", 7=>"Juli", 8=>"Agustus", 
                                    9=>"September", 10=>"Oktober", 11=>"November", 12=>"Desember"
                                ];
                            @endphp
                            @foreach($bulanList as $key => $value)
                                <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold small text-muted text-uppercase mb-2">Tahun</label>
                        <select name="tahun" class="form-select">
                            @for($i = date('Y'); $i >= 2024; $i--)
                                <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-5 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-2"></i> Filter Data
                        </button>
                        <a href="{{ route('admin.laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-outline-danger">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Export PDF
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card glass-card">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1">Total Laporan</p>
                        <h2 class="fw-bold m-0 text-dark">{{ $laporan->count() }}</h2>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-folder-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1">Disetujui (Approved)</p>
                        <h2 class="fw-bold m-0 text-success">{{ $laporan->where('status','approved')->count() }}</h2>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small fw-semibold text-uppercase mb-1">Tertunda / Ditolak</p>
                        <h2 class="fw-bold m-0 text-warning">{{ $laporan->whereIn('status',['pending','rejected'])->count() }}</h2>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card glass-card">
        <div class="card-header bg-transparent border-0 p-4 pb-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-list-task text-secondary"></i>
                    Rincian Log Lapangan
                </h5>
                <span class="badge bg-slate-100 text-primary border border-primary-subtle px-3 py-2">
                    {{ $laporan->count() }} Terdata
                </span>
            </div>
        </div>
        
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th width="70" class="text-center">No</th>
                            <th>Tanggal Periksa</th>
                            <th>Petugas (Crew)</th>
                            <th>Status Modul</th>
                            <th>Item Diperiksa</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $index => $row)
                        <tr>
                            <td class="text-center fw-semibold text-muted">{{ $index + 1 }}</td>
                            <td class="fw-semibold">
                                {{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person text-secondary"></i>
                                    </div>
                                    <span class="fw-medium">{{ $row->user->name }}</span>
                                </div>
                            </td>
                            <td>
                                @if($row->status == "approved")
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-patch-check-fill me-1"></i> Approved
                                    </span>
                                @elseif($row->status == "pending")
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                        <i class="bi bi-clock-history me-1"></i> Pending
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        <i class="bi bi-x-octagon-fill me-1"></i> Rejected
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-box-seam me-1 text-secondary"></i> {{ $row->details->count() }} SKU
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.laporan.detail', $row->id) }}" class="btn btn-light btn-sm border text-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('admin.laporan.detail.pdf', $row->id) }}" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="text-center py-5 my-3">
                                    <i class="bi bi-cloud-slash display-3 text-muted"></i>
                                    <h5 class="mt-3 fw-bold">Belum Ada Catatan Laporan</h5>
                                    <p class="text-muted small">Data stock opname pada rentang waktu ini kosong.</p>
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

</body>
</html>