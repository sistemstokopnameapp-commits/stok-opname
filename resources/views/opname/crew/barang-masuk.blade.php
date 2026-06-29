<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8fafc;
        }

        .card-custom{
            border:none;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,.05);
        }

        .header-page{
            background:#0f172a;
            color:white;
            padding:20px;
            border-radius:15px;
            margin-bottom:20px;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="header-page">
        <h3 class="mb-1">
            Barang Masuk
        </h3>

        <small>
            Input barang yang diterima dari kurir berdasarkan Surat Jalan.
        </small>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($suratJalan as $sj)

        <div class="card card-custom mb-4">

            <div class="card-header bg-white">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            {{ $sj->nomor_surat }}
                        </h5>

                        <small class="text-muted">
                            Tujuan :
                            {{ $sj->tujuan }}
                        </small>

                    </div>

                    <span class="badge bg-primary">
                        {{ strtoupper($sj->status) }}
                    </span>

                </div>

            </div>

            <div class="card-body">

                <form action="{{ route('barang.store') }}"
                      method="POST">

                    @csrf

                    <input type="hidden"
                           name="pengiriman_id"
                           value="{{ $sj->id }}">

                    <table class="table table-bordered">

                        <thead>

                            <tr>
                                <th>Produk</th>
                                <th>Qty Kirim</th>
                                <th>Qty Diterima</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($sj->details as $detail)

                            <tr>

                                <td>
                                    {{ $detail->product->name }}
                                </td>

                                <td>
                                    {{ $detail->qty }}
                                </td>

                                <td>

                                    <input
                                        type="number"
                                        name="items[{{ $detail->product_id }}]"
                                        class="form-control"
                                        value="{{ $detail->qty }}"
                                        min="0"
                                        required>

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                    <div class="mb-3">

                        <label class="form-label">
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            class="form-control"
                            rows="3"
                            placeholder="Contoh: Barang diterima lengkap dan sesuai surat jalan"></textarea>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-success">

                        Simpan Barang Masuk

                    </button>

                </form>

            </div>

        </div>

    @empty

        <div class="alert alert-info">

            Tidak ada surat jalan yang perlu diterima.

        </div>

    @endforelse

    <a href="{{ route('crew.dashboard') }}"
       class="btn btn-secondary">

       Kembali Dashboard

    </a>

</div>

</body>
</html>