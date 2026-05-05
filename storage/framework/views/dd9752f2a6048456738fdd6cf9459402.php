<?php $__env->startSection('content'); ?>
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h5 class="page-title mb-0">Riwayat Permintaan Saya</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Riwayat Permintaan Terakhir (10)</h5>
                    </div>
                    <div class="card-body">
                        <?php if($histori->isEmpty()): ?>
                            <p class="text-muted">Belum ada riwayat permintaan.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Barang</th>
                                            <th>Jumlah</th>
                                            <th>Keperluan</th>
                                            <th>Status</th>
                                            <th>Tanggal Dibuat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $histori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>#<?php echo e($item->id); ?></td>
                                            <td><?php echo e($item->barang->nama_barang ?? '-'); ?></td>
                                            <td><?php echo e($item->jumlah); ?></td>
                                            <td><?php echo e($item->keperluan ?? '-'); ?></td>
                                            <td>
                                                <span class="badge <?php echo e($item->status_badge_class); ?>"><?php echo e($item->status_label); ?></span>
                                            </td>
                                            <td><?php echo e($item->created_at->format('d/m/Y H:i')); ?></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                        <div class="mt-4">
                            <a href="/permintaan" class="btn btn-primary">
                                <i class="ti ti-plus"></i> Buat Permintaan Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LABKOM\Downloads\fadhil.5\pkl\resources\views/permintaan/history.blade.php ENDPATH**/ ?>