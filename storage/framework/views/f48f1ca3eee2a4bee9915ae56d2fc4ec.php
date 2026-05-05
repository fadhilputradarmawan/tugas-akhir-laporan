
<?php $__env->startSection('content'); ?>
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h5 class="page-title mb-0">Manajemen Master Data</h5>
                </div>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Pengaturan Kuota Bulanan Unit Kerja</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?php echo e(route('admin.settings.unit-monthly-quota.update')); ?>" class="row g-3 align-items-end">
                            <?php echo csrf_field(); ?>
                            <div class="col-md-4">
                                <label class="form-label">Kuota Bulanan</label>
                                <input type="number" name="unit_monthly_quota" class="form-control" min="1" value="<?php echo e(old('unit_monthly_quota', $unitMonthlyQuota)); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">Simpan Kuota</button>
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Permintaan yang membuat total bulanan unit kerja melebihi kuota ini akan wajib persetujuan Pimpinan.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Barang</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?php echo e(route('admin.master-data.barang.store')); ?>" class="row g-3 mb-4">
                            <?php echo csrf_field(); ?>
                            <div class="col-md-2">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" value="<?php echo e(old('nama_barang')); ?>" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Kategori Barang</label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($kategori->id); ?>" <?php echo e(old('kategori_id') == $kategori->id ? 'selected' : ''); ?>>
                                            <?php echo e($kategori->nama_kategori); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" class="form-control" value="<?php echo e(old('satuan')); ?>" placeholder="pcs, box, rim" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah_barang" class="form-control" min="1" value="<?php echo e(old('jumlah_barang')); ?>" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Harga Satuan</label>
                                <input type="number" name="harga_satuan" class="form-control" min="0" step="0.01" value="<?php echo e(old('harga_satuan')); ?>" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Tambah Barang</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID_Barang</th>
                                        <th>Nama_Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok_Sedia</th>
                                        <th>Satuan</th>
                                        <th>ID_Barang_masuk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($barang->id_list->implode(', ')); ?></td>
                                            <td><?php echo e($barang->nama_barang); ?></td>
                                            <td><?php echo e($barang->kategori->nama_kategori ?? '-'); ?></td>
                                            <td><?php echo e($barang->stok_sedia); ?></td>
                                            <td><?php echo e($barang->satuan); ?></td>
                                            <td>
                                                <?php if($barang->id_barang_masuk_list->isNotEmpty()): ?>
                                                    <?php echo e($barang->id_barang_masuk_list->implode(', ')); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="6" class="text-center">Belum ada data barang</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Kategori</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="<?php echo e(route('admin.kategori.store')); ?>" class="row g-3 mb-4">
                            <?php echo csrf_field(); ?>
                            <div class="col-md-8">
                                <label class="form-label">Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control" required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Tambah Kategori</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID_Kategori</th>
                                        <th>Nama_Kategori</th>
                                        <th>ID_Barang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($kategori->id); ?></td>
                                            <td>
                                                <form method="POST" action="<?php echo e(route('admin.kategori.update', $kategori->id)); ?>" class="d-flex gap-2">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PUT'); ?>
                                                    <input type="text" name="nama_kategori" value="<?php echo e($kategori->nama_kategori); ?>" class="form-control" required>
                                                    <button type="submit" class="btn btn-warning btn-sm">Ubah</button>
                                                </form>
                                            </td>
                                            <td>
                                                <?php if($kategori->barangs->isNotEmpty()): ?>
                                                    <?php echo e($kategori->barangs->pluck('id')->implode(', ')); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" action="<?php echo e(route('admin.kategori.destroy', $kategori->id)); ?>" onsubmit="return confirm('Hapus kategori ini?');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data kategori</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Barang Masuk</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID_Barang_masuk</th>
                                        <th>nama_barang</th>
                                        <th>jumlah_barang</th>
                                        <th>harga_persatuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $barangMasuks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barangMasuk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($barangMasuk->id); ?></td>
                                            <td><?php echo e($barangMasuk->nama_barang); ?></td>
                                            <td><?php echo e($barangMasuk->jumlah_barang); ?></td>
                                            <td>Rp <?php echo e(number_format($barangMasuk->harga_persatuan, 2, ',', '.')); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data barang masuk</td>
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

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LABKOM\Downloads\fadhil.5\pkl\resources\views/admin/master-data.blade.php ENDPATH**/ ?>