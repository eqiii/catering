<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan CateringKu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #6b46c1;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #6b46c1;
            margin: 0;
            font-size: 24px;
        }
        
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        
        .info-periode {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-periode strong {
            color: #6b46c1;
        }
        
        .summary-box {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .summary-item {
            display: table-cell;
            width: 33.33%;
            padding: 15px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            text-align: center;
        }
        
        .summary-item:first-child {
            border-radius: 5px 0 0 5px;
        }
        
        .summary-item:last-child {
            border-radius: 0 5px 5px 0;
        }
        
        .summary-item .label {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        
        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #6b46c1;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background: #6b46c1;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }
        
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }
        
        tr:nth-child(even) {
            background: #f9fafb;
        }
        
        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-selesai {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-proses {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-batal {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        
        .no-data {
            text-align: center;
            padding: 30px;
            color: #9ca3af;
            font-style: italic;
        }
    </style>
</head>
<body>
    
    <!-- Header -->
    <div class="header">
        <h1>CateringKu</h1>
        <p>Laporan Keuangan Detail</p>
    </div>

    <!-- Info Periode -->
    <div class="info-periode">
        <strong>Periode Laporan:</strong> {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}<br>
        <strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d M Y H:i') }} WIB
    </div>

    <!-- Summary -->
    <div class="summary-box">
        <div class="summary-item">
            <div class="label">Total Pesanan</div>
            <div class="value">{{ $totalPesanan }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Total Pax</div>
            <div class="value">{{ $totalPax }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Detail Pesanan -->
    <h3 style="color: #6b46c1; margin-bottom: 10px;">Detail Pesanan</h3>
    
    @if($pesanan->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Paket</th>
                    <th>Pax</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanan as $order)
                    <tr>
                        <td>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>{{ $order->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td>
                            @foreach($order->detailPemesanans as $detail)
                                {{ $detail->paket->nama_paket }}<br>
                            @endforeach
                        </td>
                        <td>
                            @php
                                $totalPaxOrder = 0;
                                foreach($order->detailPemesanans as $detail) {
                                    $totalPaxOrder += $detail->paket->jumlah_pax;
                                }
                            @endphp
                            {{ $totalPaxOrder }}
                        </td>
                        <td>Rp {{ number_format($order->jml_bayar, 0, ',', '.') }}</td>
                        <td>
                            <span class="status 
                                {{ $order->status_pesan === 'Selesai' ? 'status-selesai' : 
                                   ($order->status_pesan === 'Dibatalkan' ? 'status-batal' : 'status-proses') }}">
                                {{ $order->status_pesan }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">Tidak ada data pesanan pada periode ini.</div>
    @endif

    <!-- Footer -->
    <div class="footer">
        Laporan ini digenerate otomatis oleh sistem CateringKu<br>
        {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }}
    </div>

</body>
</html>