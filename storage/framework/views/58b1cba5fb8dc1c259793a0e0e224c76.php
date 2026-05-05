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
        <div>Periode: <?php echo e($periodLabel); ?></div>
        <div>Dibuat: <?php echo e($generatedAt->format('d-m-Y H:i')); ?></div>
    </div>

    <div class="summary">
        <span>Pending: <?php echo e($statusCounts['pending'] ?? 0); ?></span>
        <span>Terverifikasi: <?php echo e($statusCounts['verified'] ?? 0); ?></span>
        <span>Disetujui: <?php echo e($statusCounts['approved'] ?? 0); ?></span>
        <span>Siap Diambil: <?php echo e($statusCounts['ready_pickup'] ?? 0); ?></span>
        <span>Ditolak: <?php echo e($statusCounts['rejected'] ?? 0); ?></span>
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
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>#<?php echo e($item->id); ?></td>
                    <td><?php echo e($item->user->name ?? '-'); ?></td>
                    <td><?php echo e($item->user->unit_kerja ?? '-'); ?></td>
                    <td><?php echo e($item->barang->nama_barang ?? '-'); ?></td>
                    <td class="text-right"><?php echo e($item->jumlah); ?></td>
                    <td><?php echo e($item->keperluan ?? '-'); ?></td>
                    <td><?php echo e($item->status_label); ?></td>
                    <td><?php echo e($item->created_at?->format('d-m-Y H:i')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data untuk periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\Users\LABKOM\Downloads\fadhil.5\pkl\resources\views/admin/reports/permintaan-pdf.blade.php ENDPATH**/ ?>