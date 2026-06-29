<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Penerimaan Barang</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .card-box {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .table thead {
            background: #f1f5f9;
        }

        .badge-soft {
            background: #e2f7ea;
            color: #16a34a;
            padding: 6px 10px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('crew.dashboard') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h3 class="fw-bold mt-2">Penerimaan Barang</h3>
        <p class="text-muted">Cek barang dari surat jalan dan input barang yang diterima</p>
    </div>

    {{-- FORM --}}
    <div class="card-box">

        <form method="POST" action="{{ route('crew.suratjalan.store') }}">
            @csrf

            {{-- ID PENGIRIMAN --}}
            <input type="hidden" name="pengiriman_id" value="{{ $suratJalan->id }}">

            {{-- INFO SURAT JALAN --}}
            <div class="mb-3">
                <h5 class="fw-bold">
                    Surat Jalan #{{ $suratJalan->id }}
                </h5>

                <span class="badge-soft">
                    Status: {{ strtoupper($suratJalan->status) }}
                </span>
            </div>

            {{-- TABLE BARANG --}}
            <div class="table-responsive mt-4">

                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th class="text-center">Qty Dikirim</th>
                            <th class="text-center">Qty Diterima</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($suratJalan->details as $detail)

                        <tr>
                            <td class="fw-bold">
                                {{ $detail->product->name }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-primary">
                                    {{ $detail->qty }}
                                </span>
                            </td>

                            <td class="text-center" style="width: 200px;">

                                <input type="number"
                                       name="items[{{ $detail->product_id }}]"
                                       value="{{ $detail->qty }}"
                                       min="0"
                                       class="form-control text-center">

                            </td>
                        </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>

            {{-- BUTTON --}}
            <div class="text-end mt-4">

                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-check-circle"></i> Terima Barang
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>