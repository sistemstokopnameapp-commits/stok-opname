<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Opname - Sistem Inventaris</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        :root{
            --primary:#10b981;
            --primary-dark:#059669;
            --bg:#f8fafc;
            --card:#ffffff;
            --text:#1e293b;
            --border:#e2e8f0;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:var(--bg);
            font-family:'Plus Jakarta Sans',sans-serif;
            color:var(--text);
        }

        /* =========================
        HEADER
        ========================= */

        .top-header{
            background:white;
            border-bottom:1px solid var(--border);
            padding:20px 30px;
            position:sticky;
            top:0;
            z-index:999;
        }

        .top-header h2{
            font-size:1.5rem;
            font-weight:800;
            margin:0;
        }

        .top-header p{
            margin:0;
            color:#64748b;
            font-size:14px;
        }

        /* =========================
        MAIN CONTENT
        ========================= */

        .main-content{
            padding:30px;
            max-width:1400px;
            margin:auto;
        }

        /* =========================
        BUTTON BACK
        ========================= */

        .btn-back{
            display:inline-flex;
            align-items:center;
            gap:10px;
            text-decoration:none;
            color:#64748b;
            font-weight:700;
            margin-bottom:25px;
            transition:.3s;
        }

        .btn-back:hover{
            color:var(--primary);
            transform:translateX(-5px);
        }

        /* =========================
        CONTAINER
        ========================= */

        .opname-container{
            background:var(--card);
            border-radius:28px;
            padding:35px;
            border:1px solid var(--border);
            box-shadow:
            0 10px 30px rgba(15,23,42,.05);
        }

        /* =========================
        INFO CARD
        ========================= */

        .info-card{
            background:white;
            border:1px solid var(--border);
            border-radius:18px;
            padding:15px 20px;
            display:flex;
            align-items:center;
            gap:10px;
            font-weight:600;
            box-shadow:0 4px 10px rgba(0,0,0,.03);
        }

        /* =========================
        CATEGORY HEADER
        ========================= */

        .category-header{
            background:linear-gradient(
                135deg,
                #10b981,
                #059669
            );

            color:white;
            padding:12px 18px;
            border-radius:14px;
            display:inline-flex;
            align-items:center;
            gap:10px;
            font-weight:700;
            font-size:14px;
            letter-spacing:.5px;
        }

        /* =========================
        TABLE
        ========================= */

        .table{
            min-width:850px;
        }

        .table thead th{
            border:none;
            font-size:13px;
            letter-spacing:.5px;
            color:#64748b;
            padding-bottom:20px;
        }

        .table tbody tr{
            transition:.25s;
        }

        .table tbody tr:hover{
            background:#f8fafc;
        }

        /* =========================
        PRODUCT
        ========================= */

        .product-name{
            font-weight:700;
            font-size:15px;
            color:#334155;
        }

        .unit-badge{
            background:#f1f5f9;
            color:#475569;
            padding:4px 10px;
            border-radius:999px;
            font-size:11px;
            display:inline-block;
            margin-top:6px;
            font-weight:700;
            text-transform:uppercase;
        }

        /* =========================
        INPUT
        ========================= */

        .input-opname{
            height:52px;
            border-radius:16px;
            border:2px solid #e2e8f0;
            text-align:center;
            font-weight:700;
            transition:.25s;
        }

        .input-opname:focus{
            border-color:var(--primary);
            box-shadow:
            0 0 0 5px rgba(16,185,129,.12);
        }

        .input-readonly{
            background:#f8fafc !important;
            color:var(--primary-dark) !important;
        }
        /* Hilangkan spinner input number */

/* Chrome, Edge, Safari */
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button{
    -webkit-appearance:none;
    margin:0;
}

/* Firefox */
input[type=number]{
    -moz-appearance:textfield;
}
        /* =========================
        SUBMIT BOX
        ========================= */

        .submit-box{
            margin-top:35px;
            background:#f8fafc;
            border-radius:24px;
            padding:25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            flex-wrap:wrap;
        }

        .btn-submit{
            border:none;
            background:linear-gradient(
                135deg,
                #10b981,
                #059669
            );

            color:white;
            font-weight:700;
            padding:15px 35px;
            border-radius:999px;
            transition:.3s;
            box-shadow:
            0 10px 25px rgba(16,185,129,.3);
        }

        .btn-submit:hover{
            transform:translateY(-3px);
        }

        /* =========================
        MOBILE
        ========================= */

        @media(max-width:768px){

            .top-header{
                padding:18px;
            }

            .top-header h2{
                font-size:1.2rem;
            }

            .main-content{
                padding:15px;
            }

            .opname-container{
                padding:20px;
                border-radius:22px;
            }

            .submit-box{
                flex-direction:column;
                align-items:stretch;
            }

            .btn-submit{
                width:100%;
            }

            .table{
                min-width:700px;
            }

        }

    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="top-header">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2>Form Input Stock Opname</h2>
                <p>Audit stok cafe secara realtime & modern</p>
            </div>

            <div class="info-card">
                <i class="bi bi-calendar-event text-success"></i>
                {{ date('d M Y') }}
            </div>

        </div>

    </div>

    <!-- MAIN -->
    <div class="main-content">

        <!-- BACK -->
        <a href="{{ route('crew.dashboard') }}" class="btn-back">
            <i class="bi bi-arrow-left-circle-fill"></i>
            Kembali ke Dashboard
        </a>

        <!-- FORM -->
        <form action="{{ route('opname.store') }}" method="POST">
            @csrf
            <div class="row mb-4">

<div class="col-md-4">

    <label class="form-label fw-bold">
        Tanggal Stock Opname
    </label>

    <input
        type="date"
        name="tanggal"
        class="form-control"
        value="{{ date('Y-m-d') }}"
        max="{{ date('Y-m-d') }}"
        required
    >

</div>

</div>
            <div class="opname-container">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th width="40%">DETAIL BAHAN BAKU</th>
                                <th class="text-center" width="18%">GUDANG</th>
                                <th class="text-center" width="18%">BAR</th>
                                <th class="text-center" width="24%">TOTAL FISIK</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach($products->groupBy('category.name') as $category => $items)

                            <tr>
                                <td colspan="4" class="py-4">

                                    <div class="category-header">
                                        <i class="bi bi-stack"></i>

                                        {{ strtoupper(str_replace('_', ' ', $category)) }}

                                    </div>

                                </td>
                            </tr>

                            @foreach($items as $product)

                            <tr>

                                <td>

                                    <div class="product-name">
                                        {{ $product->name }}
                                    </div>

                                    <span class="unit-badge">
                                        {{ $product->unit }}
                                    </span>

                                </td>

                                <td>

                                    <input
                                        type="number"
                                        name="items[{{ $product->id }}][gudang]"
                                        class="form-control input-opname gudang"
                                        data-id="{{ $product->id }}"
                                        placeholder="0"
                                        step="any"
                                    >

                                </td>

                                <td>

                                    <input
                                        type="number"
                                        name="items[{{ $product->id }}][bar]"
                                        class="form-control input-opname bar"
                                        data-id="{{ $product->id }}"
                                        placeholder="0"
                                        step="any"
                                    >

                                </td>

                                <td>

                                    <div class="input-group">

                                        <input
                                            type="number"
                                            id="total_{{ $product->id }}"
                                            class="form-control input-opname input-readonly fw-bold"
                                            value="0"
                                            readonly
                                        >

                                        <span class="input-group-text border-0 bg-transparent text-muted small">
                                            {{ $product->unit }}
                                        </span>

                                    </div>

                                </td>

                            </tr>

                            @endforeach

                            <tr>
                                <td colspan="4" class="py-2"></td>
                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- SUBMIT -->
                <div class="submit-box">

                    <div class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Pastikan stok fisik sudah sesuai sebelum menyimpan laporan.
                    </div>

                    <button type="submit" class="btn-submit">
                        Simpan Laporan
                        <i class="bi bi-send-fill ms-2"></i>
                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- SCRIPT -->
    <script>

        // AUTO HITUNG TOTAL
        document.querySelectorAll('.gudang, .bar').forEach(input => {

            input.addEventListener('input', function(){

                const id = this.dataset.id;

                const gudang =
                    parseFloat(
                        document.querySelector(
                            `input[name="items[${id}][gudang]"]`
                        ).value
                    ) || 0;

                const bar =
                    parseFloat(
                        document.querySelector(
                            `input[name="items[${id}][bar]"]`
                        ).value
                    ) || 0;

                const total = gudang + bar;

                const totalDisplay =
                    document.getElementById('total_' + id);

                totalDisplay.value =
                    total.toFixed(2).replace(/\.00$/, '');

                // efek animasi
                totalDisplay.style.background = '#dcfce7';

                setTimeout(() => {
                    totalDisplay.style.background = '#f8fafc';
                }, 400);

            });

        });

    </script>
    <script>

document.addEventListener('DOMContentLoaded', function(){

    const inputs = Array.from(
        document.querySelectorAll(
            '.gudang, .bar'
        )
    );

    inputs.forEach((input, index) => {

        input.addEventListener('keydown', function(e){

            if(e.key === 'Enter'){

                e.preventDefault();

                const next = inputs[index + 1];

                if(next){

                    next.focus();
                    next.select();

                }

            }

        });

    });

});

</script> 
<script>
document.querySelectorAll('.gudang,.bar').forEach(input => {

input.addEventListener('focus', function(){

    document.querySelectorAll('.active-row')
        .forEach(row => row.classList.remove('active-row'));

    this.closest('tr')
        .classList.add('active-row');

});

});

</script>
</body>
</html>