<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stock Opname</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f7fb;
        }

        .history-header{
            background:white;
            border-radius:15px;
            padding:25px;
            margin-bottom:20px;
            box-shadow:0 3px 10px rgba(0,0,0,.05);
        }

        .history-card{
            border:none;
            border-radius:15px;
            overflow:hidden;
            margin-bottom:15px;
            box-shadow:0 3px 10px rgba(0,0,0,.05);
        }

        .table{
            margin-bottom:0;
        }

        .badge-status{
            font-size:12px;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="history-header">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <a href="{{ route('crew.dashboard') }}"
                   class="btn btn-outline-secondary btn-sm mb-3">
                    ← Dashboard
                </a>

                <h2 class="fw-bold">
                    Riwayat Stock Opname
                </h2>

                <p class="text-muted mb-0">
                    Daftar seluruh stock opname yang pernah dibuat.
                </p>

            </div>

            <div>

                <span class="badge bg-primary fs-6">
                    Total : {{ $history->count() }}
                </span>

            </div>

        </div>

    </div>

    @forelse($history as $opname)

    <div class="card history-card">

        <div class="card-header bg-white">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-1">
                        Opname #{{ $opname->id }}
                    </h5>

                    <small class="text-muted">
                        {{ \Carbon\Carbon::parse($opname->tanggal)->format('d F Y H:i') }}
                    </small>

                </div>

                <div class="d-flex align-items-center gap-2">

@if($opname->status == 'approved')

    <span class="badge bg-success badge-status">
        Disetujui
    </span>

@elseif($opname->status == 'rejected')

    <span class="badge bg-danger badge-status">
        Ditolak
    </span>

@else

    <span class="badge bg-warning text-dark badge-status">
        Pending
    </span>

@endif

{{-- Tombol Cetak PDF --}}
<a href="{{ route('stockopname.pdf', $opname->id) }}"
   class="btn btn-danger btn-sm"
   target="_blank">

    📄 Cetak PDF

</a>

<button
    class="btn btn-primary btn-sm"
    data-bs-toggle="collapse"
    data-bs-target="#detail{{ $opname->id }}">

    Lihat Detail

</button>

</div>
            </div>

        </div>

        <div class="collapse" id="detail{{ $opname->id }}">

            <div class="card-body p-0">

                <table class="table table-bordered">

                    <thead class="table-light">

                    <tr>
                        <th>Produk</th>
                        <th>Stok Sistem</th>
                        <th>Stok Fisik</th>
                        <th>Selisih</th>
                    </tr>

                    </thead>

                    <tbody>

                    @foreach($opname->details as $detail)

                    <tr>

                        <td>
                            {{ $detail->product->name ?? '-' }}
                        </td>

                        <td>
                            {{ $detail->stok_sistem }}
                        </td>

                        <td>
                            {{ $detail->stok_fisik }}
                        </td>

                        <td>

                            @if($detail->selisih > 0)

                                <span class="text-success fw-bold">
                                    +{{ $detail->selisih }}
                                </span>

                            @elseif($detail->selisih < 0)

                                <span class="text-danger fw-bold">
                                    {{ $detail->selisih }}
                                </span>

                            @else

                                <span class="text-muted">
                                    0
                                </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    @empty

    <div class="alert alert-info">
        Belum ada riwayat stock opname.
    </div>

    @endforelse

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>