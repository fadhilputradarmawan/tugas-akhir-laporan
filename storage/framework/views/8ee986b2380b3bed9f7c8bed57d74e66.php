<?php $__env->startSection('content'); ?>
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <div>
                        <h1>Verifikasi Permintaan</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Permintaan Menurut Tahap Proses</h5>
                    </div>
                    <div class="card-body">
                        <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="alert alert-warning mb-0">
                                    <div class="fw-semibold">Menunggu</div>
                                    <div class="fs-4"><?php echo e($statusCounts['pending'] ?? 0); ?></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert alert-info mb-0">
                                    <div class="fw-semibold">Terverifikasi</div>
                                    <div class="fs-4"><?php echo e($statusCounts['verified'] ?? 0); ?></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert alert-success mb-0">
                                    <div class="fw-semibold">Disetujui</div>
                                    <div class="fs-4"><?php echo e($statusCounts['approved'] ?? 0); ?></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert alert-primary mb-0">
                                    <div class="fw-semibold">Siap Diambil</div>
                                    <div class="fs-4"><?php echo e($statusCounts['ready_pickup'] ?? 0); ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="card border mb-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                    <h6 class="mb-0">Unduh Laporan</h6>
                                    <small class="text-muted">Format tersedia: PDF dan Excel</small>
                                </div>
                                <?php
                                    $selectedPeriode = request('periode', 'bulanan');
                                    $selectedBulan = (int) request('bulan', now()->month);
                                    $selectedTahun = (int) request('tahun', now()->year);
                                ?>
                                <form action="<?php echo e(route('admin.report.download')); ?>" method="GET" class="row g-2 align-items-end">
                                    <div class="col-md-3">
                                        <label for="periode" class="form-label mb-1">Periode</label>
                                        <select id="periode" name="periode" class="form-select form-select-sm">
                                            <option value="bulanan" <?php if($selectedPeriode === 'bulanan'): echo 'selected'; endif; ?>>Bulanan</option>
                                            <option value="tahunan" <?php if($selectedPeriode === 'tahunan'): echo 'selected'; endif; ?>>Tahunan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="bulan" class="form-label mb-1">Bulan</label>
                                        <select id="bulan" name="bulan" class="form-select form-select-sm">
                                            <?php for($i = 1; $i <= 12; $i++): ?>
                                                <option value="<?php echo e($i); ?>" <?php if($selectedBulan === $i): echo 'selected'; endif; ?>>
                                                    <?php echo e(\Carbon\Carbon::createFromDate(2024, $i, 1)->translatedFormat('F')); ?>

                                                </option>
                                            <?php endfor; ?>
                                        </select>
                                        <?php $__errorArgs = ['bulan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <small class="text-danger"><?php echo e($message); ?></small>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="tahun" class="form-label mb-1">Tahun</label>
                                        <select id="tahun" name="tahun" class="form-select form-select-sm">
                                            <?php $__currentLoopData = ($reportYears ?? collect([now()->year])); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($year); ?>" <?php if($selectedTahun === (int) $year): echo 'selected'; endif; ?>><?php echo e($year); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="format" class="form-label mb-1">Format</label>
                                        <select id="format" name="format" class="form-select form-select-sm">
                                            <option value="pdf">PDF</option>
                                            <option value="excel">Excel</option>
                                        </select>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="ti ti-download me-1"></i> Unduh Laporan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Unit Kerja</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Keperluan</th>
                                        <th>Detail FIFO</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $permintaanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>#<?php echo e($p->id); ?></td>
                                        <td><?php echo e($p->user->name ?? '-'); ?></td>
                                        <td><?php echo e($p->user->unit_kerja ?? '-'); ?></td>
                                        <td><?php echo e($p->barang->nama_barang ?? '-'); ?></td>
                                        <td><?php echo e($p->jumlah); ?></td>
                                        <td><?php echo e($p->keperluan ?? '-'); ?></td>
                                        <td>
                                            <?php if($p->fifoLogs->isNotEmpty()): ?>
                                                <ul class="mb-0 ps-3">
                                                    <?php $__currentLoopData = $p->fifoLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li>
                                                            ID Masuk <?php echo e($log->barang_masuk_id); ?>: <?php echo e($log->jumlah_terpakai); ?>

                                                            (<?php echo e($log->barangMasuk?->created_at?->format('Y-m-d H:i') ?? '-'); ?>)
                                                        </li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo e($p->status_badge_class); ?>"><?php echo e($p->status_label); ?></span>
                                        </td>
                                        <td><?php echo e($p->created_at?->format('Y-m-d')); ?></td>
                                        <td>
                                            <form action="<?php echo e(route('verifikasi.update', $p->id)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <?php if(in_array($p->status, ['pending', 'verified'])): ?>
                                                    <?php if($p->status === 'pending' || !$p->needsAtasanApproval()): ?>
                                                        <button type="submit" name="status" value="disetujui" class="btn btn-success btn-sm me-1">
                                                            <i class="ti ti-check"></i> Setujui
                                                        </button>
                                                    <?php endif; ?>
                                                    <button type="submit" name="status" value="ditolak" class="btn btn-danger btn-sm">
                                                        <i class="ti ti-x"></i> Tolak
                                                    </button>
                                                    <?php if($p->status === 'pending'): ?>
                                                        <small class="d-block text-muted mt-1">Tahap 1: verifikasi admin (pending -> verified).</small>
                                                    <?php elseif($p->needsAtasanApproval()): ?>
                                                        <small class="d-block text-muted mt-1">Menunggu persetujuan Pimpinan: <?php echo e($p->atasan_approval_reason_label); ?>.</small>
                                                    <?php else: ?>
                                                        <small class="d-block text-muted mt-1">Tahap 2: persetujuan akhir (verified -> approved).</small>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php if($p->status === 'approved'): ?>
                                                    <button type="submit" name="status" value="siap_diambil" class="btn btn-info btn-sm">
                                                        <i class="ti ti-package"></i> Siap Diambil
                                                    </button>
                                                    <small class="d-block text-muted mt-1">Tahap 2: barang sudah disiapkan untuk diambil.</small>
                                                <?php endif; ?>

                                                <?php if($p->status === 'ready_pickup'): ?>
                                                    <span class="text-muted">Tidak ada aksi lanjutan</span>
                                                <?php endif; ?>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Tidak ada data permintaan pada proses verifikasi saat ini.</td>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LABKOM\Downloads\fadhil.5\pkl\resources\views/admin/verifikasi.blade.php ENDPATH**/ ?>