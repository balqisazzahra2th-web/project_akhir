<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir</title>
    <style>
        body { font-family: monospace; font-size: 14px; width: 300px; margin: 0 auto; color: #000; }
        .center { text-align: center; }
        .line { border-bottom: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 4px 0; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <h2 style="margin-bottom:0;">E-PARKIR</h2>
        <p style="margin-top:5px;">Sistem Parkir Otomatis</p>
    </div>
    
    <div class="line"></div>
    
    <table>
        <tr>
            <td>Trx ID</td>
            <td class="text-right">#{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td>Plat Nomor</td>
            <td class="text-right bold" style="font-size:16px;">{{ $transaksi->plat_nomor }}</td>
        </tr>
        <tr>
            <td>Kendaraan</td>
            <td class="text-right">{{ optional($transaksi->kendaraan)->jenis_kendaraan }}</td>
        </tr>
        <tr>
            <td>Area</td>
            <td class="text-right">{{ optional($transaksi->area)->nama_area }}</td>
        </tr>
        <tr>
            <td>Waktu Masuk</td>
            <td class="text-right">{{ \Carbon\Carbon::parse($transaksi->jam_masuk)->format('d/m/Y H:i:s') }}</td>
        </tr>
        @if($transaksi->jam_keluar)
        <tr>
            <td>Waktu Keluar</td>
            <td class="text-right">{{ \Carbon\Carbon::parse($transaksi->jam_keluar)->format('d/m/Y H:i:s') }}</td>
        </tr>
        @endif
    </table>

    <div class="line"></div>

    @if($transaksi->jam_keluar)
    <table>
        <tr>
            @php
                $masuk = \Carbon\Carbon::parse($transaksi->jam_masuk);
                $keluar = \Carbon\Carbon::parse($transaksi->jam_keluar);
                $diff = $masuk->diffInMinutes($keluar);
                $hours = ceil($diff / 60);
                if($hours < 1) $hours = 1;
            @endphp
            <td>Durasi</td>
            <td class="text-right">{{ $hours }} Jam</td>
        </tr>
        <tr>
            <td class="bold" style="font-size:16px;">Total Bayar</td>
            <td class="text-right bold" style="font-size:16px;">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
        </tr>
    </table>
    @else
    <p class="center bold" style="font-size:16px;">Status: BELUM KELUAR</p>
    @endif

    <div class="line"></div>
    
    <p class="center">Terima Kasih Atas Kunjungan Anda</p>
    
    <div class="center no-print" style="margin-top:20px;">
        <button onclick="window.print()" style="padding:10px 20px; cursor:pointer;">Cetak Ulang</button>
    </div>
</body>
</html>
