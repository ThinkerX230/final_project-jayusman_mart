<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang Cabang</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 30px; }
        .header { text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #eee; }
        .text-center { text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN STOK BARANG CABANG REAL-TIME</h2>
        <h3>{{ $toko->nama_toko }}</h3>
        <p>Dicetak Tanggal: {{ date('Y-m-d H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>SKU / Barcode</th>
                <th>Nama Barang</th>
                <th>Harga Jual</th>
                <th class="text-center">Sisa Stok Fisik</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stocks as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $s->sku }}</td>
                <td>{{ $s->nama_barang }}</td>
                <td>Rp {{ number_format($s->harga_jual, 0, ',', '.') }}</td>
                <td class="text-center" style="{{ $s->stok < 10 ? 'color: red; font-weight: bold;' : '' }}">
                    {{ $s->stok }} pcs
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data stok barang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>