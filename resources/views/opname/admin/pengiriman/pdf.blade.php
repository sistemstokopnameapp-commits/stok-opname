<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan</title>
    <style>
        /* Pengaturan Cetak Halaman */
        @page {
            margin: 1.2cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.4;
        }

        /* Desain Header Kop Surat Jalan */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .header-table td {
            border: none;
            padding: 0;
        }
        .brand-title {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #475569;
            text-align: right;
            text-transform: uppercase;
        }

        /* Tabel Informasi Nota (Metadata) */
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .meta-table td {
            border: none;
            padding: 4px 0;
            vertical-align: top;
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

        /* Judul Section */
        h4.section-title {
            margin: 15px 0 8px 0;
            color: #334155;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Tabel Rincian Item Barang */
        table.item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table.item-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
        }
        table.item-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            color: #334155;
        }
        table.item-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Area Tanda Tangan Menggunakan Tabel (Guna menghindari bug flexbox di PDF) */
        table.ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        table.ttd-table td {
            border: none;
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            font-size: 11px;
        }
        .signature-space {
            height: 55px;
        }

        /* Menyembunyikan tombol cetak saat kertas diprint */
        @media print {
            .no-print {
                display: none;
            }
        }
        .btn-print {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 8px 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="no-print" style="text-align: right;">
    <button class="btn-print" onclick="window.print()">
        Cetak Surat Jalan
    </button>
</div>

<table class="header-table">
    <tr>
        <td>
            <div class="brand-title">Sistem Stok Opname</div>
            <div style="color: #64748b; font-size: 10px; margin-top: 2px;">Logistics & Distribution Note</div>
        </td>
        <td class="doc-title">
            Surat Jalan
        </td>
    </tr>
</table>

<table class="meta-table">
    <tr>
        <td class="label">No. Surat</td>
        <td class="value">: <strong>{{ $pengiriman->nomor_surat }}</strong></td>
        <td class="label">Tanggal</td>
        <td class="value">: {{ \Carbon\Carbon::parse($pengiriman->tanggal_kirim)->format('d-m-Y') }}</td>
    </tr>
    <tr>
        <td class="label">Tujuan</td>
        <td class="value">: <strong>{{ $pengiriman->tujuan }}</strong></td>
        <td class="label">Dispatcher</td>
        <td class="value">: {{ $pengiriman->user->name ?? '-' }}</td>
    </tr>
</table>

<h4 class="section-title">Detail Muatan Barang</h4>

<table class="item-table">
    <thead>
        <tr>
            <th width="8%" style="text-align: center;">No</th>
            <th width="72%" style="text-align: left;">Nama Produk / Item</th>
            <th width="20%" style="text-align: center;">Kuantitas (Qty)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pengiriman->details as $index => $d)
        <tr>
            <td style="text-align: center; color: #64748b;">{{ $index + 1 }}</td>
            <td style="font-weight: bold;">{{ $d->product->name }}</td>
            <td style="text-align: center; font-weight: bold;">{{ $d->qty }} Box/Pcs</td>
        </tr>
        @endforeach
    </tbody>
</table>

<table class="ttd-table">
    <tr>
        <td>
            <span style="color: #64748b;">Dibuat Oleh,</span>
            <div class="signature-space"></div>
            <strong>( Admin )</strong>
        </td>
        <td>
            <span style="color: #64748b;">Membawa / Kurir,</span>
            <div class="signature-space"></div>
            <strong>( ____________________ )</strong>
        </td>
        <td>
            <span style="color: #64748b;">Diterima Oleh,</span>
            <div class="signature-space"></div>
            <strong>( Crew Toko )</strong>
        </td>
    </tr>
</table>

<script>
    window.onload = function() {
        window.print();
    }
</script>
</body>
</html>