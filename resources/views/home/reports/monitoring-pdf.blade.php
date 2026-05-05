<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Monitoring Unit Kerja</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        .header { text-align: center; margin-bottom: 20px; }
        .footer { margin-top: 20px; font-size: 10px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Monitoring Penggunaan ATK per Unit Kerja</h2>
        <p>Periode: {{ $periodLabel }}</p>
        <p>Tanggal Cetak: {{ $generatedAt->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Unit Kerja</th>
                <th>Total Biaya (Rp)</th>
                <th>Total ATK</th>
                <th>Jumlah Permintaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monitoringData as $index => $item)
            <tr>
                <td>#{{ $index + 1 }}</td>
                <td>{{ $item->unit_kerja }}</td>
                <td>Rp {{ number_format((float) $item->total_biaya, 0, ',', '.') }}</td>
                <td>{{ number_format((int) $item->total_konsumsi) }}</td>
                <td>{{ number_format((int) $item->total_transaksi) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh Sistem ATK Bank BJB</p>
    </div>
</body>
</html>