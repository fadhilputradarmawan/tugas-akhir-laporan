<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="/" class="b-brand text-primary d-flex flex-column align-items-center justify-content-center w-100">
                <span class="logo-text fw-bold">Bank BJB</span>
                <span class="small text-muted">Sistem ATK</span>
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href="/" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->role == 'user'): ?>
                <li class="pc-item">
                    <a href="/permintaan" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-file-plus"></i></span>
                        <span class="pc-mtext">Input Permintaan</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="<?php echo e(route('permintaan.history')); ?>" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-history"></i></span>
                        <span class="pc-mtext">Riwayat Permintaan</span>
                    </a>
                </li>
                <?php endif; ?>

<?php if(auth()->user()->role == 'admin'): ?>
                <li class="pc-item">
                    <a href="/verifikasi" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-checks"></i></span>
                        <span class="pc-mtext">Verifikasi</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="<?php echo e(route('admin.master-data')); ?>" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-database"></i></span>
                        <span class="pc-mtext">Manajemen Master Data</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->user()->role == 'atasan'): ?>
                <li class="pc-item">
                    <a href="/approval" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-user-check"></i></span>
                        <span class="pc-mtext">Approval</span>
                    </a>
                </li>
                <?php endif; ?>
                <?php endif; ?>
            </ul>

        </div>
    </div>
</nav>
<?php /**PATH C:\Users\LABKOM\Downloads\fadhil.5\pkl\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>