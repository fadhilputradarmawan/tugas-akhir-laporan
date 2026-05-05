<?php $__env->startSection('content'); ?>
<div class="pc-container">
    <div class="pc-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="mb-1">Dashboard ATK</h5>
                <?php if($isAtasan ?? false): ?>
                <p class="text-muted mb-0">Ringkasan berdasarkan periode: <strong><?php echo e($labelPeriode ?? 'Bulan Ini'); ?></strong></p>
                <small class="text-muted">Filter terakhir akan tersimpan selama sesi login.</small>
                <?php else: ?>
                <p class="text-muted mb-0">Ringkasan penggunaan saat ini.</p>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2 align-items-center flex-wrap justify-content-end">
                <button id="theme-switcher" class="btn btn-sm btn-outline-secondary" title="Toggle Dark Mode">
                    <i class="fas fa-sun"></i>
                </button>
                <?php if($isAtasan ?? false): ?>
                <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="d-flex gap-2 align-items-center flex-wrap">
                    <label for="periode" class="mb-0 text-muted">Periode</label>
                    <select id="periode" name="periode" class="form-select form-select-sm">
                        <option value="minggu" <?php if(($periodeAktif ?? 'bulan') === 'minggu'): echo 'selected'; endif; ?>>Minggu Ini</option>
                        <option value="bulan" <?php if(($periodeAktif ?? 'bulan') === 'bulan'): echo 'selected'; endif; ?>>Bulan Ini</option>
                        <option value="tahun" <?php if(($periodeAktif ?? 'bulan') === 'tahun'): echo 'selected'; endif; ?>>Tahun Ini</option>
                        <option value="semua" <?php if(($periodeAktif ?? 'bulan') === 'semua'): echo 'selected'; endif; ?>>Semua Periode</option>
                        <option value="custom" <?php if(($periodeAktif ?? 'bulan') === 'custom'): echo 'selected'; endif; ?>>Custom</option>
                    </select>
                    <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="<?php echo e($tanggalDari ?? ''); ?>" aria-label="Tanggal dari">
                    <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="<?php echo e($tanggalSampai ?? ''); ?>" aria-label="Tanggal sampai">
                    <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
                    <a href="<?php echo e(route('dashboard', ['reset' => 1])); ?>" class="btn btn-sm btn-light">Reset</a>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <?php if(!empty($customDateError)): ?>
        <div class="alert alert-warning py-2">
            <?php echo e($customDateError); ?>

        </div>
        <?php endif; ?>

        <?php
        $monitoringRows = $monitoringPenggunaan ?? collect();
        $recentRows = $recentPermintaan ?? collect();
        ?>

        <div class="row">
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Barang</h6>
                        <h4 class="mb-3"><?php echo e($totalBarang ?? 0); ?> <span class="badge bg-light-primary border border-primary"><i class="fas fa-box"></i></span></h4>
                        <p class="mb-0 text-muted text-sm">Jenis barang tersedia</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Menunggu</h6>
                        <h4 class="mb-3"><?php echo e($pending ?? 0); ?> <span class="badge bg-light-warning border border-warning"><i class="fas fa-clock"></i></span></h4>
                        <p class="mb-0 text-muted text-sm">Belum selesai diproses</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Disetujui</h6>
                        <h4 class="mb-3"><?php echo e($disetujui ?? 0); ?> <span class="badge bg-light-success border border-success"><i class="fas fa-check"></i></span></h4>
                        <p class="mb-0 text-muted text-sm">Permintaan disetujui</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Siap Diambil</h6>
                        <h4 class="mb-3"><?php echo e($siapDiambil ?? 0); ?> <span class="badge bg-light-info border border-info"><i class="fas fa-box"></i></span></h4>
                        <p class="mb-0 text-muted text-sm">Sudah disiapkan admin</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Ditolak</h6>
                        <h4 class="mb-3"><?php echo e($ditolak ?? 0); ?> <span class="badge bg-light-danger border border-danger"><i class="fas fa-times"></i></span></h4>
                        <p class="mb-0 text-muted text-sm">Permintaan ditolak</p>
                    </div>
                </div>
            </div>

            <?php if($isAtasan ?? false): ?>
            <div class="col-12">
                <h5 class="mb-3">Monitoring Penggunaan per Unit Kerja</h5>
                <div class="card tbl-card">
                    <div class="card-body">
                        <p class="text-muted mb-3">Ranking berdasarkan nilai konsumsi ATK (Rp) dari permintaan berstatus Siap Diambil.</p>
                        <div class="d-flex gap-2 mb-3 justify-content-end">
                            <a href="<?php echo e(route('monitoring.download', ['format' => 'excel', 'periode' => $periodeAktif])); ?>" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-file-excel"></i> Ekspor Excel
                            </a>
                            <a href="<?php echo e(route('monitoring.download', ['format' => 'pdf', 'periode' => $periodeAktif])); ?>" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-file-pdf"></i> Ekspor PDF
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">Rank</th>
                                        <th>Unit Kerja</th>
                                        <th style="width: 220px;">Indeks Biaya</th>
                                        <th style="width: 190px;" class="text-end">Total Biaya (Rp)</th>
                                        <th style="width: 150px;" class="text-end">Total ATK</th>
                                        <th style="width: 150px;" class="text-end">Jumlah Permintaan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $monitoringRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                    $persen = ($maksBiayaUnit ?? 0) > 0
                                    ? (int) round(((float) $item->total_biaya / (float) $maksBiayaUnit) * 100)
                                    : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="badge <?php echo e($index < 3 ? 'bg-success' : 'bg-secondary'); ?>">#<?php echo e($index + 1); ?></span>
                                        </td>
                                        <td><?php echo e($item->unit_kerja); ?></td>
                                        <td>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo e($persen); ?>%" aria-valuenow="<?php echo e($persen); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </td>
                                        <td class="text-end fw-semibold">Rp <?php echo e(number_format((float) $item->total_biaya, 0, ',', '.')); ?></td>
                                        <td class="text-end fw-semibold"><?php echo e(number_format((int) $item->total_konsumsi)); ?></td>
                                        <td class="text-end"><?php echo e(number_format((int) $item->total_transaksi)); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada data penggunaan untuk periode ini.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(!empty($anomaliUnits) && count($anomaliUnits) > 0): ?>
            <div class="col-12">
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div>
                        <strong>Peringatan Anomali Biaya!</strong>
                        <p class="mb-0">Unit kerja berikut melampaui 150% dari rata-rata biaya:</p>
                        <ul class="mb-0 mt-2">
                            <?php $__currentLoopData = $anomaliUnits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anomali): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($anomali->unit_kerja); ?> — Rp <?php echo e(number_format((float) $anomali->total_biaya, 0, ',', '.')); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="col-md-6">
                <h5 class="mb-3">Breakdown per Kategori</h5>
                <div class="card">
                    <div class="card-body">
                        <div id="chart-kategori"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <h5 class="mb-3">Tren Biaya Bulanan per Unit Kerja (12 Bulan Terakhir)</h5>
                <div class="card">
                    <div class="card-body">
                        <div id="chart-tren-biaya"></div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="col-12">
                <h5 class="mb-3">Riwayat Permintaan Terbaru</h5>
                <div class="card tbl-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Keperluan</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $recentRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>#<?php echo e($item->id); ?></td>
                                        <td><?php echo e($item->user->name ?? '-'); ?></td>
                                        <td><?php echo e($item->barang->nama_barang ?? '-'); ?></td>
                                        <td><?php echo e($item->jumlah); ?></td>
                                        <td><?php echo e($item->keperluan ?? '-'); ?></td>
                                        <td><span class="badge <?php echo e($item->status_badge_class); ?>"><?php echo e($item->status_label); ?></span></td>
                                        <td><?php echo e($item->created_at?->format('Y-m-d')); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada permintaan pada periode ini.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
.dark-mode {
    background-color: #121212;
    color: #ffffff;
}
.dark-mode .card {
    background-color: #1e1e1e;
    color: #ffffff;
    border-color: #333;
}
.dark-mode .table {
    color: #ffffff;
}
.dark-mode .table thead th {
    background-color: #2a2a2a;
    color: #ffffff;
    border-color: #444;
}
.dark-mode .table tbody tr {
    background-color: #1e1e1e;
    border-color: #333;
}
.dark-mode .table tbody tr:hover {
    background-color: #2a2a2a;
}
.dark-mode .text-muted {
    color: #cccccc !important;
}
.dark-mode .btn-outline-secondary {
    border-color: #555;
    color: #ffffff;
}
.dark-mode .btn-outline-secondary:hover {
    background-color: #555;
    color: #ffffff;
}
.dark-mode .alert {
    background-color: #2a2a2a;
    color: #ffffff;
    border-color: #444;
}
.dark-mode .progress-bar {
    background-color: #007bff;
}
.dark-mode .badge {
    background-color: #555;
}
.dark-mode .form-select,
.dark-mode .form-control {
    background-color: #2a2a2a;
    color: #ffffff;
    border-color: #555;
}
.dark-mode .form-select option {
    background-color: #1e1e1e;
    color: #ffffff;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function() {
    // Pie chart: Kategori breakdown
    var kategoriData = <?php echo json_encode($kategoriBreakdown ?? [], 15, 512) ?>;
    if (kategoriData.length > 0) {
        var kategoriOptions = {
            series: kategoriData.map(function(k) { return parseFloat(k.total_biaya); }),
            labels: kategoriData.map(function(k) { return k.kategori; }),
            chart: { type: 'donut', height: 350, fontFamily: 'Public Sans, sans-serif' },
            colors: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4'],
            dataLabels: { enabled: true, formatter: function(val) { return val.toFixed(1) + '%'; } },
            tooltip: { y: { formatter: function(val) { return 'Rp ' + val.toLocaleString('id-ID'); } } },
            legend: { position: 'bottom' },
            plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Total', formatter: function(w) { var sum = w.globals.seriesTotals.reduce(function(a, b) { return a + b; }, 0); return 'Rp ' + (sum / 1000000).toFixed(1) + 'Jt'; } } } } }
        };
        new ApexCharts(document.querySelector('#chart-kategori'), kategoriOptions).render();
    } else {
        document.getElementById('chart-kategori').innerHTML = '<p class="text-muted text-center py-4">Belum ada data kategori.</p>';
    }

    // Area chart: Tren biaya bulanan
    var labels = <?php echo json_encode($trenBiayaBulananLabels ?? [], 15, 512) ?>;
    var series = <?php echo json_encode($trenBiayaBulananSeries ?? [], 15, 512) ?>;
    if (labels.length > 0 && series.length > 0) {
        var trenOptions = {
            series: series,
            chart: { type: 'area', height: 350, toolbar: { show: false }, fontFamily: 'Public Sans, sans-serif' },
            colors: ['#f59e0b', '#10b981', '#3b82f6', '#8b5cf6', '#ef4444'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            xaxis: { categories: labels, labels: { rotate: -45 } },
            yaxis: { labels: { formatter: function(val) { return 'Rp ' + (val / 1000000).toFixed(1) + 'Jt'; } } },
            tooltip: { y: { formatter: function(val) { return 'Rp ' + val.toLocaleString('id-ID'); } } },
            legend: { position: 'top', horizontalAlign: 'right' },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1, stops: [0, 100] } }
        };
        new ApexCharts(document.querySelector('#chart-tren-biaya'), trenOptions).render();
    } else {
        document.getElementById('chart-tren-biaya').innerHTML = '<p class="text-muted text-center py-4">Belum ada data tren untuk periode ini.</p>';
    }
})();

// Theme switcher
(function() {
    const themeSwitcher = document.getElementById('theme-switcher');
    const body = document.body;
    const icon = themeSwitcher.querySelector('i');

    // Check for saved theme preference or default to light mode
    const currentTheme = localStorage.getItem('theme') || 'light';
    if (currentTheme === 'dark') {
        body.classList.add('dark-mode');
        icon.classList.remove('fas', 'fa-sun');
        icon.classList.add('fas', 'fa-moon');
    }

    themeSwitcher.addEventListener('click', function() {
        body.classList.toggle('dark-mode');
        const isDark = body.classList.contains('dark-mode');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        icon.classList.toggle('fa-sun', !isDark);
        icon.classList.toggle('fa-moon', isDark);
    });
})();

</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LABKOM\Downloads\fadhil.5\pkl\resources\views/home/dashboard.blade.php ENDPATH**/ ?>