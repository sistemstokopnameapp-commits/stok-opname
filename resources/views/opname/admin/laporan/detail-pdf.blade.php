<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Stock Opname</title>
    <style>
        /* Pengaturan Cetak Halaman */
        @page {
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.5;
        }

        /* Header / Kop */
        .header {
            border-bottom: 2px solid #334155;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            color: #0f172a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Table Metadata (Info Opname) */
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .meta-table td {
            border: none;
            padding: 4px 0;
            text-align: left;
            vertical-align: top;
            font-size: 12px;
        }
        .meta-table td.label {
            width: 12%;
            color: #64748b;
            font-weight: bold;
        }
        .meta-table td.value {
            width: 38%;
            color: #0f172a;
        }

        /* Tabel Rincian Produk */
        table.detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.detail-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 10px;
            border: 1px solid #cbd5e1;
        }
        table.detail-table td {
            padding: 10px;
            border: 1px solid #e2e8f0;
            color: #334155;
        }
        
        /* Tata Letak Kolom Tabel */
        table.detail-table td.text-left { text-align: left; }
        table.detail-table td.text-center { text-align: center; }
        table.detail-table td.text-right { text-align: right; }

        /* Zebra striping */
        table.detail-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Penutup & Tanda Tangan */
        .footer-area {
            margin-top: 40px;
            width: 100%;
            border: none;
        }
        .footer-area td {
            border: none;
            text-align: right;
            font-size: 12px;
        }
        .signature-space {
            height: 60px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Detail Selisih Stock Opname</h2>
</div>

<table class="meta-table">
    <tr>
        <td class="label">Tanggal</td>
        <td class="value">: <strong>{{ date('d-m-Y', strtotime($opname->tanggal)) }}</strong></td>
        <td class="label">Status</td>
        <td class="value">: <strong>{{ ucfirst($opname->status) }}</strong></td>
    </tr>
    <tr>
        <td class="label">Pemeriksa</td>
        <td class="value">: {{ $opname->user->name }}</td>
        <td class="label">Sistem</td>
        <td class="value">: V2 (Automated Log)</td>
    </tr>
</table>

<table class="detail-table">
    <thead>
        <tr>
            <th width="5%" style="text-align: center;">No</th>
            <th width="45%" style="text-align: left;">Nama Produk / Bahan Baku</th>
            <th width="15%">Stok Sistem</th>
            <th width="15%">Stok Fisik</th>
            <th width="20%">Selisih (Variance)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($opname->details as $index => $d)
        <tr>
            <td class="text-center" style="color: #64748b;">{{ $index + 1 }}</td>
            <td class="text-left" style="font-weight: bold;">{{ $d->product->name }}</td>
            <td class="text-center">{{ $d->stok_sistem }}</td>
            <td class="text-center">{{ $d->stok_fisik }}</td>
            <td class="text-center" style="{{ $d->selisih != 0 ? 'font-weight: bold; color: #b91c1c;' : 'color: #15803d;' }}">
                {{ $d->selisih > 0 ? '+'.$d->selisih : $d->selisih }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<table class="footer-area">
    <tr>
        <td>
            Makassar, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            <br>
            <span style="color: #64748b;">Penanggung Jawab,</span>
            <div class="signature-space"></div>
            <strong><u>Administrator</u></strong>
            <br>
            <span style="font-size: 10px; color: #64748b;">Log Validasi Fisik</span>
        </td>
    </tr>
</table>

<script>
    window.print();
</script>

</body>
</html>