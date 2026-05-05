<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Permintaan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 6px; }
        .meta { margin-bottom: 14px; }
        .summary { margin-bottom: 14px; }
        .summary span { margin-right: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px; vertical-align: top; }
        th { background: #f2f2f2; text-align: left; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Permintaan ATK</h1>
    <div class="meta">
        <div>Periode: {{ $periodLabel }}</div>
        <div>Dibuat: {{ $generatedAt->format('d-m-Y H:i') }}</div>
    </div>

    <div class="summary">
        <span>Pending: {{ $statusCounts['pending'] ?? 0 }}</span>
        <span>Terverifikasi: {{ $statusCounts['verified'] ?? 0 }}</span>
        <span>Disetujui: {{ $statusCounts['approved'] ?? 0 }}</span>
        <span>Siap Diambil: {{ $statusCounts['ready_pickup'] ?? 0 }}</span>
        <span>Ditolak: {{ $statusCounts['rejected'] ?? 0 }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Unit Kerja</th>
                <th>Barang</th>
                <th class="text-right">Jumlah</th>
                <th>Keperluan</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>#{{ $item->id }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->user->unit_kerja ?? '-' }}</td>
                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td class="text-right">{{ $item->jumlah }}</td>
                    <td>{{ $item->keperluan ?? '-' }}</td>
                    <td>{{ $item->status_label }}</td>
                    <td>{{ $item->created_at?->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
