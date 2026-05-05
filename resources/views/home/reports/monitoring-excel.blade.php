<table xmlns="http://www.w3.org/TR/REC-html40">
    <thead>
        <tr>
            <th style="background-color: #f0f0f0; font-weight: bold;">Rank</th>
            <th style="background-color: #f0f0f0; font-weight: bold;">Unit Kerja</th>
            <th style="background-color: #f0f0f0; font-weight: bold;">Total Biaya (Rp)</th>
            <th style="background-color: #f0f0f0; font-weight: bold;">Total ATK</th>
            <th style="background-color: #f0f0f0; font-weight: bold;">Jumlah Permintaan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($monitoringData as $index => $item)
        <tr>
            <td>#{{ $index + 1 }}</td>
            <td>{{ $item->unit_kerja }}</td>
            <td>{{ number_format((float) $item->total_biaya, 0, ',', '.') }}</td>
            <td>{{ number_format((int) $item->total_konsumsi) }}</td>
            <td>{{ number_format((int) $item->total_transaksi) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>