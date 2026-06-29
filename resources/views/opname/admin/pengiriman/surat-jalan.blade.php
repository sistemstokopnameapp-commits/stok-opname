<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Surat Jalan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            color: #334155;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        /* Card Wrapper Modern */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        /* Header Dokumen */
        .doc-header {
            border-bottom: 2px dashed #e2e8f0;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Desain Tabel Bersih */
        .table thead th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 0.75rem 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .table tbody td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Badge Custom */
        .meta-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .meta-value {
            font-size: 0.95rem;
            color: #0f172a;
            font-weight: 600;
        }

        /* Tombol Aksi */
        .btn-back {
            border-radius: 10px;
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            transition: all 0.2s;
        }
    </style>
</head>
<body>

<div class="container py-5">
    
    <div class="mb-4">
        <a href="#" class="btn btn-light btn-back border text-secondary small">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="card glass-card p-4 p-md-5">
        
        <div class="doc-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 mb-2 rounded">
                    <i class="bi bi-truck me-1"></i> LOGISTIK
                </span>
                <h3 class="fw-bold text-dark m-0">SURAT JALAN</h3>
            </div>
            <div class="text-md-end">
                <div class="meta-label">Nomor Dokumen</div>
                <div class="text-primary fw-bold fs-5">{{ $pengiriman->nomor_surat }}</div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-6 col-md-4">
                <div class="meta-label"><i class="bi bi-geo-alt me-1"></i> Lokasi Tujuan</div>
                <div class="meta-value">{{ $pengiriman->tujuan }}</div>
            </div>
            <div class="col-6 col-md-4">
                <div class="meta-label"><i class="bi bi-calendar3 me-1"></i> Tanggal Kirim</div>
                <div class="meta-value">{{ \Carbon\Carbon::parse($pengiriman->tanggal_kirim)->translatedFormat('d F Y') }}</div>
            </div>
            <div class="col-12 col-md-4">
                <div class="meta-label"><i class="bi bi-person-check me-1"></i> Dibuat Oleh</div>
                <div class="meta-value text-muted">{{ $pengiriman->user->name ?? 'System' }}</div>
            </div>
        </div>

        <div class="border rounded-4 overflow-hidden mt-4">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Nama Item / Produk</th>
                        <th width="150" class="text-center">Kuantitas (Qty)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengiriman->details as $index => $d)
                    <tr>
                        <td class="text-center fw-medium text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">
                                {{ $d->product->name ?? 'Produk tidak ditemukan' }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3 py-2 fw-bold fs-6">
                                {{ $d->qty }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>