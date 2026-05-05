<?php $__env->startSection('content'); ?>
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <div>
                        <h1>Approval Permintaan</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Permintaan Menunggu Approval Pimpinan (Batas jumlah atau kuota bulanan unit)</h5>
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
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Alasan Approval Pimpinan</th>
                                        <th>Keperluan</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $permintaanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>#<?php echo e($p->id); ?></td>
                                        <td><?php echo e($p->user->name ?? '-'); ?></td>
                                        <td><?php echo e($p->barang->nama_barang ?? '-'); ?></td>
                                        <td><?php echo e($p->jumlah); ?></td>
                                        <td><?php echo e($p->atasan_approval_reason_label); ?></td>
                                        <td><?php echo e($p->keperluan ?? '-'); ?></td>
                                        <td><?php echo e($p->created_at?->format('Y-m-d')); ?></td>
                                        <td>
                                            <form action="<?php echo e(route('approval.update', $p->id)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" name="status" value="disetujui" class="btn btn-success btn-sm me-1">
                                                    <i class="ti ti-check"></i> Setujui
                                                </button>
                                                <button type="submit" name="status" value="ditolak" class="btn btn-danger btn-sm">
                                                    <i class="ti ti-x"></i> Tolak
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Tidak ada data permintaan yang menunggu approval.</td>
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

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LABKOM\Downloads\fadhil.5\pkl\resources\views/atasan/approval.blade.php ENDPATH**/ ?>