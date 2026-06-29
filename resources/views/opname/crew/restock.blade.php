<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Restock Bahan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .restock-container {
            background: white;
            border-radius: 24px;
            padding: 40px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.04);
        }

        .btn-action {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
        }

        input.form-control {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    {{-- HEADER --}}
    <div class="row align-items-center mb-4">

        <div class="col-md-6">
            <a href="{{ route('crew.dashboard') }}" class="text-decoration-none text-muted fw-bold small">
                <i class="bi bi-arrow-left-circle-fill fs-5 text-success me-2"></i>
                KEMBALI KE DASHBOARD
            </a>

            <h2 class="fw-bold mt-3">Form Restock Barang</h2>
            <p class="text-muted">
                Input jumlah order untuk bahan yang stoknya menipis
            </p>
        </div>

        <div class="col-md-6 text-md-end">
            <button onclick="window.print()" class="btn btn-outline-dark btn-action">
                <i class="bi bi-printer-fill me-2"></i> Print
            </button>
        </div>

    </div>

    {{-- FORM START --}}
    <form method="POST" action="{{ route('restock.store') }}">
        @csrf

        <div class="restock-container">

            <div class="table-responsive">

                <table class="table table-borderless align-middle">

                    <thead>
                        <tr class="text-muted small border-bottom">
                            <th>NAMA BAHAN</th>
                            <th>KATEGORI</th>
                            <th class="text-center">STOK</th>
                            <th class="text-center">SARAN ORDER</th>
                            <th class="text-center">INPUT ORDER</th>
                            <th>SATUAN</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($products as $p)

                    <tr class="border-bottom">

                        <td class="fw-bold">
                            {{ $p->product->name ?? '-' }}
                        </td>

                        <td>
                            <span class="badge bg-light text-success px-3 py-2 rounded-pill">
                                {{ strtoupper($p->product->category->name ?? '-') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-danger-subtle text-danger px-3 py-2 fw-bold">
                                {{ $p->stock }}
                            </span>
                        </td>

                        <td class="text-center fw-bold text-success">
                            {{ max(0, 50 - $p->stock) }}
                        </td>

                        {{-- INPUT --}}
                        <td class="text-center" style="width: 150px;">
                            <input type="number"
                                   name="items[{{ $p->product_id }}]"
                                   class="form-control text-center"
                                   min="0"
                                   placeholder="0">
                        </td>

                        <td class="text-muted">
                            {{ $p->product->unit ?? '-' }}
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-3"></i>
                            Semua stok aman! Tidak ada restock diperlukan.
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{-- SUBMIT --}}
            <div class="text-end mt-4">

                <button type="submit" class="btn btn-success btn-action">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Restock
                </button>

            </div>

        </div>

    </form>
    {{-- FORM END --}}

</div>

</body>
</html>