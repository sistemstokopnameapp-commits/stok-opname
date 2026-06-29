<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Detail Stock Opname</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
    font-family:Segoe UI, sans-serif;
}

.card-custom{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.header{
    background:linear-gradient(90deg,#0d6efd,#3b82f6);
    color:white;
    padding:25px;
    border-radius:15px 15px 0 0;
}

.info-table td{
    padding:8px;
}

.table thead{
    background:#0d6efd;
    color:white;
}

.table td,
.table th{
    vertical-align:middle;
}

@media print{

body{
background:white;
}

.no-print{
display:none;
}

.card-custom{
box-shadow:none;
border:1px solid #ddd;
}

}

</style>

</head>

<body>

<div class="container py-4">

<div class="card card-custom">

<div class="header">

<h2 class="mb-1">

DETAIL STOCK OPNAME

</h2>

<small>

Sistem Informasi Stock Opname

</small>

</div>

<div class="card-body">

<div class="row mb-4">

<div class="col-md-6">

<table class="info-table">

<tr>

<td width="130"><b>Tanggal</b></td>

<td>

:

{{ \Carbon\Carbon::parse($opname->tanggal)->translatedFormat('d F Y') }}

</td>

</tr>

<tr>

<td><b>Crew</b></td>

<td>

:

{{ $opname->user->name }}

</td>

</tr>

<tr>

<td><b>Status</b></td>

<td>

:

@if($opname->status=="approved")

<span class="badge bg-success">

Approved

</span>

@elseif($opname->status=="pending")

<span class="badge bg-warning text-dark">

Pending

</span>

@else

<span class="badge bg-danger">

Rejected

</span>

@endif

</td>

</tr>

<tr>

<td><b>Total Produk</b></td>

<td>

:

{{ $opname->details->count() }} Item

</td>

</tr>

</table>

</div>

<div class="col-md-6 text-end">

<h5 class="text-primary">

No. Opname

</h5>

<h4>

#{{ str_pad($opname->id,5,'0',STR_PAD_LEFT) }}

</h4>

</div>

</div>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th width="5%">No</th>

<th>Produk</th>

<th width="15%">Stok Sistem</th>

<th width="15%">Stok Fisik</th>

<th width="15%">Selisih</th>

</tr>

</thead>

<tbody>

@foreach($opname->details as $i=>$d)

<tr>

<td>

{{ $i+1 }}

</td>

<td>

{{ $d->product->name }}

</td>

<td>

{{ $d->stok_sistem }}

</td>

<td>

{{ $d->stok_fisik }}

</td>

<td>

@if($d->selisih>0)

<span class="text-success fw-bold">

+{{ $d->selisih }}

</span>

@elseif($d->selisih<0)

<span class="text-danger fw-bold">

{{ $d->selisih }}

</span>

@else

0

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

<div class="row mt-5">

<div class="col-6">

<b>Keterangan</b>

<p class="text-muted">

Laporan ini dibuat secara otomatis oleh Sistem Informasi Stock Opname.

</p>

</div>

<div class="col-6 text-center">

Makassar,

{{ now()->translatedFormat('d F Y') }}

<br><br><br><br>

________________________

<br>

<b>Administrator</b>

</div>

</div>

<div class="mt-4 no-print">

<a href="{{ route('admin.laporan') }}"
class="btn btn-secondary">

Kembali

</a>

<button
onclick="window.print()"
class="btn btn-danger">

🖨 Cetak

</button>

</div>

</div>

</div>

</div>

</body>

</html>