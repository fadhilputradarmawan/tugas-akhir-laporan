<table border="1">
    <thead>
        <tr>
            <th colspan="8" style="font-size:16px;">Laporan Permintaan ATK</th>
        </tr>
        <tr>
            <th colspan="8">Periode: {{ $periodLabel }} | Dibuat: {{ $generatedAt->format('d-m-Y H:i') }}</th>
        </tr>
        <tr>
            <th colspan="8">
                Pending: {{ $statusCounts['pending'] ?? 0 }} |
                Terverifikasi: {{ $statusCounts['verified'] ?? 0 }} |
                Disetujui: {{ $statusCounts['approved'] ?? 0 }} |
                Siap Diambil: {{ $statusCounts['ready_pickup'] ?? 0 }} |
                Ditolak: {{ $statusCounts['rejected'] ?? 0 }}
            </th>
        </tr>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Unit Kerja</th>
            <th>Barang</th>
            <th>Jumlah</th>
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
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->keperluan ?? '-' }}</td>
                <td>{{ $item->status_label }}</td>
                <td>{{ $item->created_at?->format('d-m-Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Tidak ada data untuk periode ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>
