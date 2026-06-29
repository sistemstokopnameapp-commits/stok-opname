<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stock Opname</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            margin:25px;
        }

        .header{
            text-align:center;
            border-bottom:2px solid #000;
            margin-bottom:20px;
            padding-bottom:10px;
        }

        h2{
            margin:0;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table,
        th,
        td{
            border:1px solid #000;
        }

        th{
            background:#eeeeee;
            text-align:center;
        }

        th,
        td{
            padding:8px;
        }

        .info{
            margin-top:10px;
            line-height:1.8;
        }

        .footer{
            margin-top:60px;
            text-align:right;
        }
    </style>

</head>
<body>

<div class="header">

    <h2>LAPORAN STOCK OPNAME</h2>

    <p>Sistem Stock Opname</p>

</div>

<div class="info">

    <strong>No. Opname :</strong> {{ $opname->id }} <br>

    <strong>Tanggal :</strong>
    {{ \Carbon\Carbon::parse($opname->tanggal)->format('d-m-Y H:i') }}
    <br>

    <strong>Crew :</strong>
    {{ $opname->user->name ?? '-' }}
    <br>

    <strong>Status :</strong>
    {{ strtoupper($opname->status) }}

</div>

<table>

    <thead>

    <tr>
        <th>No</th>
        <th>Produk</th>
        <th>Stok Sistem</th>
        <th>Stok Fisik</th>
        <th>Selisih</th>
    </tr>

    </thead>

    <tbody>

    @foreach($opname->details as $i => $detail)

    <tr>

        <td align="center">{{ $i+1 }}</td>

        <td>{{ $detail->product->name }}</td>

        <td align="center">{{ $detail->stok_sistem }}</td>

        <td align="center">{{ $detail->stok_fisik }}</td>

        <td align="center">{{ $detail->selisih }}</td>

    </tr>

    @endforeach

    </tbody>

</table>

<div class="footer">

    <br><br><br>

    _______________________<br>

    Crew Stock Opname

</div>
<script>
window.onload = function () {
    window.print();
}
</script>
</body>
</html>