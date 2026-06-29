<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stock Opname</title>
    <style>
        /* Pengaturan Kertas & Cetak */
        @page {
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }
        
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.5;
        }

        /* Desain Header / Kop */
        .header {
            border-bottom: 2px solid #334155;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            color: #0f172a;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #64748b;
        }

        /* Desain Tabel Utama */
        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.main-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        table.main-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            color: #334155;
        }
        
        /* Baris Zebra Alternatif */
        table.main-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Bagian Summary & Tanda Tangan (Disejajarkan menggunakan table tanpa border) */
        .bottom-layout {
            width: 100%;
            margin-top: 30px;
            border: none;
        }
        .bottom-layout td {
            border: none;
            vertical-align: top;
            padding: 0;
        }

        /* Tabel Ringkasan Kecil */
        table.summary-table {
            width: 260px;
            border-collapse: collapse;
        }
        table.summary-table td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
        }
        table.summary-table tr.total-row {
            background-color: #f1f5f9;
            font-weight: bold;
        }

        /* Tanda Tangan */
        .signature-area {
            text-align: right;
            padding-right: 10px;
            font-size: 12px;
        }
        .signature-space {
            height: 60px;
        }
    </style>
</head>
<body>

@php
    $total = 0;
    $approved = 0;
    $pending = 0;
    $rejected = 0;

    $bulanList = [
        1=>"Januari", 2=>"Februari", 3=>"Maret", 4=>"April", 
        5=>"Mei", 6=>"Juni", 7=>"Juli", 8=>"Agustus", 
        9=>"September", 10=>"Oktober", 11=>"November", 12=>"Desember"
    ];

    $namaBulan = "Semua Bulan";
    if(!empty($bulan) && isset($bulanList[(int)$bulan])){
        $namaBulan = $bulanList[(int)$bulan];
    }
@endphp

<div class="header">
    <h2>LAPORAN AKTIVITAS STOCK OPNAME</h2>
    <p>Periode Data: <strong>{{ $namaBulan }} {{ $tahun ?? date('Y') }}</strong></p>
</div>

<table class="main-table">
    <thead>
        <tr>
            <th width="5%" style="text-align: center;">No</th>
            <th width="20%">Tanggal Periksa</th>
            <th width="35%">Petugas (Crew)</th>
            <th width="20%">Status Validasi</th>
            <th width="20%">Jumlah Item</th>
        </tr>
    </thead>
    <tbody>
        @forelse($laporan as $index => $row)
            @php
                $total++;
                if($row->status == "approved") $approved++;
                if($row->status == "pending") $pending++;
                if($row->status == "rejected") $rejected++;
            @endphp
            <tr>
                <td style="text-align: center; color: #64748b;">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                <td style="font-weight: bold;">{{ $row->user->name ?? '-' }}</td>
                <td>
                    {{ ucfirst($row->status) }}
                </td>
                <td>{{ $row->details->count() }} Produk</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 20px;">
                    Tidak ada catatan aktivitas stock opname untuk periode ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<table class="bottom-layout">
    <tr>
        <td width="50%">
            <h4 style="margin: 0 0 8px 0; color: #475569; font-size: 11px; text-transform: uppercase;">Ringkasan Status</h4>
            <table class="summary-table">
                <tr class="total-row">
                    <td>Total Pengajuan</td>
                    <td style="text-align: right;">{{ $total }}</td>
                </tr>
                <tr>
                    <td style="color: #15803d;">Disetujui (Approved)</td>
                    <td style="text-align: right; font-weight: bold; color: #15803d;">{{ $approved }}</td>
                </tr>
                <tr>
                    <td style="color: #b45309;">Tertunda (Pending)</td>
                    <td style="text-align: right; font-weight: bold; color: #b45309;">{{ $pending }}</td>
                </tr>
                <tr>
                    <td style="color: #b91c1c;">Ditolak (Rejected)</td>
                    <td style="text-align: right; font-weight: bold; color: #b91c1c;">{{ $rejected }}</td>
                </tr>
            </table>
        </td>
        
        <td width="50%" class="signature-area">
            Makassar, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            <br>
            <span style="color: #64748b;">Mengetahui,</span>
            <div class="signature-space"></div>
            <strong><u>Administrator</u></strong>
            <br>
            <span style="font-size: 10px; color: #64748b;">Sistem Stock Opname</span>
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