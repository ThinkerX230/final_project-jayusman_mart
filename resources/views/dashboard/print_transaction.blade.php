<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 30px; }
        .header { text-align: center; margin-bottom: 30px; }
        table { w-full; width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { bg-color: #f2f2f2; background: #eee; }
        .text-right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN TRANSAKSI PENJUALAN</h2>
        <h3>{{ $toko->nama_toko }}</h3>
        <p>Periode: {{ $request->start_date }} s/d {{ $request->end_date }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th class="text-right">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @php $grand_total = 0; @endphp
            @forelse($transactions as $index => $t)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $t->nomor_nota }}</td>
                <td>{{ $t->created_at }}</td>
                <td>{{ $t->nama_kasir }}</td>
                <td class="text-right">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
            </tr>
            @php $grand_total += $t->total_harga; @endphp
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endforelse
            <tr style="font-weight: bold;">
                <td colspan="4" class="text-right">GRAND TOTAL:</td>
                <td class="text-right">Rp {{ number_format($grand_total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>