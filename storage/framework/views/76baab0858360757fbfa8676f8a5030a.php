<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login | Sistem ATK</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Sistem Manajemen ATK - Paperless Dashboard">

  <!-- Favicon -->
  <link rel="icon" href="<?php echo e(asset('assets/images/favicon.svg')); ?>" type="image/x-icon">

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">

  <!-- Icons -->
  <link rel="stylesheet" href="<?php echo e(asset('assets/fonts/tabler-icons.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/fonts/feather.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/fonts/fontawesome.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/fonts/material.css')); ?>">

  <!-- CSS -->
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/style-preset.css')); ?>">
  <style>
    body.auth-page {
      min-height: 100vh;
      background:
        radial-gradient(circle at top left, rgba(25, 118, 210, 0.18), transparent 30%),
        radial-gradient(circle at bottom right, rgba(13, 110, 253, 0.14), transparent 28%),
        linear-gradient(135deg, #f4f7fb 0%, #eef3f9 45%, #f8fbff 100%);
    }

    .auth-shell {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 32px 16px;
      position: relative;
      overflow: hidden;
    }

    .auth-shell::before,
    .auth-shell::after {
      content: '';
      position: absolute;
      border-radius: 999px;
      filter: blur(12px);
      pointer-events: none;
      opacity: 0.7;
    }

    .auth-shell::before {
      width: 220px;
      height: 220px;
      background: rgba(13, 110, 253, 0.12);
      top: -70px;
      left: -60px;
    }

    .auth-shell::after {
      width: 280px;
      height: 280px;
      background: rgba(32, 201, 151, 0.1);
      bottom: -110px;
      right: -80px;
    }

    .auth-card {
      width: 100%;
      max-width: 1080px;
      border: 0;
      border-radius: 28px;
      overflow: hidden;
      box-shadow: 0 24px 80px rgba(15, 23, 42, 0.12);
      backdrop-filter: blur(16px);
      background: rgba(255, 255, 255, 0.78);
    }

    .auth-hero {
      background:
        linear-gradient(160deg, rgba(13, 110, 253, 0.94), rgba(10, 78, 182, 0.9)),
        linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0));
      color: #fff;
      padding: 44px;
      position: relative;
      min-height: 100%;
    }

    .auth-hero::before {
      content: '';
      position: absolute;
      inset: 18px;
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 22px;
      pointer-events: none;
    }

    .auth-hero-visual {
      margin-top: 2rem;
      padding: 18px;
      border-radius: 24px;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(10px);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
    }

    .auth-hero-visual-card {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 20px;
      padding: 18px;
    }

    .auth-hero-visual-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
    }

    .auth-hero-visual-title {
      font-size: 0.92rem;
      font-weight: 700;
      letter-spacing: 0.2px;
      margin-bottom: 2px;
    }

    .auth-hero-visual-subtitle {
      color: rgba(255, 255, 255, 0.72);
      font-size: 0.84rem;
    }

    .auth-hero-chart {
      display: flex;
      align-items: end;
      gap: 10px;
      height: 92px;
      margin-bottom: 14px;
    }

    .auth-hero-chart span {
      flex: 1 1 0;
      border-radius: 14px 14px 8px 8px;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.4));
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
    }

    .auth-hero-chart span:nth-child(1) { height: 48%; }
    .auth-hero-chart span:nth-child(2) { height: 72%; }
    .auth-hero-chart span:nth-child(3) { height: 58%; }
    .auth-hero-chart span:nth-child(4) { height: 86%; }

    .auth-hero-stats {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin-top: 14px;
    }

    .auth-hero-stat {
      border-radius: 16px;
      padding: 12px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .auth-hero-stat .label {
      display: block;
      font-size: 0.75rem;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 4px;
    }

    .auth-hero-stat .value {
      font-weight: 700;
      font-size: 0.98rem;
      line-height: 1.2;
    }

    .auth-hero-frame {
      position: absolute;
      inset: 16px;
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 24px;
      pointer-events: none;
    }

    .auth-hero-glow {
      position: absolute;
      width: 180px;
      height: 180px;
      border-radius: 50%;
      top: 14px;
      right: 16px;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.24), rgba(255, 255, 255, 0));
      pointer-events: none;
      animation: pulse 6s ease-in-out infinite;
    }

    .auth-brand-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 0.6rem 0.9rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.14);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.16);
      font-weight: 700;
      letter-spacing: 0.2px;
      backdrop-filter: blur(6px);
      box-shadow: 0 12px 24px rgba(7, 21, 46, 0.1);
    }

    .auth-brand-pill i {
      font-size: 1rem;
    }

    .auth-hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 0.9rem;
      padding: 0.45rem 0.7rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      color: rgba(255, 255, 255, 0.92);
      font-size: 0.78rem;
      font-weight: 600;
      width: fit-content;
    }

    .auth-hero-badge::before {
      content: '';
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: #7cffc9;
      box-shadow: 0 0 0 0 rgba(124, 255, 201, 0.5);
      animation: pulseDot 2s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 0.9; }
      50% { transform: scale(1.08); opacity: 1; }
    }

    @keyframes pulseDot {
      0%, 100% { box-shadow: 0 0 0 0 rgba(124, 255, 201, 0.45); }
      70% { box-shadow: 0 0 0 10px rgba(124, 255, 201, 0); }
    }

    .auth-hero h1 {
      font-size: clamp(2rem, 4vw, 3rem);

            <div class="auth-hero-visual">
              <div class="auth-hero-visual-card">
                <div class="auth-hero-visual-header">
                  <div>
                    <div class="auth-hero-visual-title">Ringkasan Aktivitas</div>
                    <div class="auth-hero-visual-subtitle">Gambaran cepat alur kerja harian</div>
                  </div>
                  <span class="badge">Live</span>
                </div>
                <div class="auth-hero-chart" aria-hidden="true">
                  <span></span>
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
                <div class="auth-hero-stats">
                  <div class="auth-hero-stat">
                    <span class="label">Permintaan</span>
                    <span class="value">Terpantau</span>
                  </div>
                  <div class="auth-hero-stat">
                    <span class="label">Stok</span>
                    <span class="value">Stabil</span>
                  </div>
                  <div class="auth-hero-stat">
                    <span class="label">Respons</span>
                    <span class="value">Cepat</span>
                  </div>
                </div>
              </div>
            </div>
      line-height: 1.08;
      margin-top: 1rem;
      margin-bottom: 1rem;
    }

    .auth-hero p {
      color: rgba(255, 255, 255, 0.82);
      max-width: 30rem;
      margin-bottom: 0;
    }

    .auth-points {
      margin-top: 2rem;
      display: grid;
      gap: 14px;
    }

    .auth-point {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 14px 16px;
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .auth-point i {
      width: 38px;
      height: 38px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.12);
      flex: 0 0 auto;
    }

    .auth-form-panel {
      padding: 44px;
      background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.94), rgba(245, 249, 255, 0.92));
      position: relative;
      z-index: 0;
    }

    .auth-form-panel::before {
      content: '';
      position: absolute;
      inset: auto 24px 24px auto;
      width: 140px;
      height: 140px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(13, 110, 253, 0.12), rgba(13, 110, 253, 0));
      z-index: -1;
    }

    .auth-heading {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 28px;
    }

    .auth-kicker {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      width: fit-content;
      padding: 0.45rem 0.75rem;
      border-radius: 999px;
      background: rgba(13, 110, 253, 0.08);
      color: #0d6efd;
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 0.3px;
      text-transform: uppercase;
    }

    .auth-kicker i {
      font-size: 0.95rem;
    }

    .auth-heading h3 {
      margin-bottom: 0;
      font-size: 1.75rem;
    }

    .auth-heading p {
      margin-bottom: 0;
      color: #6b7280;
    }

    .auth-meta {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-bottom: 26px;
    }

    .auth-meta-card {
      border: 1px solid rgba(13, 110, 253, 0.12);
      background: rgba(255, 255, 255, 0.92);
      border-radius: 18px;
      padding: 14px 16px;
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
    }

    .auth-meta-card .label {
      display: block;
      color: #6b7280;
      font-size: 0.82rem;
      margin-bottom: 4px;
    }

    .auth-meta-card .value {
      font-size: 1rem;
      font-weight: 700;
      color: #111827;
    }

    .auth-benefits {
      display: grid;
      gap: 10px;
      margin-bottom: 24px;
    }

    .auth-benefit {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 14px;
      border-radius: 16px;
      background:
        linear-gradient(135deg, rgba(13, 110, 253, 0.06), rgba(255, 255, 255, 0.86));
      border: 1px solid rgba(13, 110, 253, 0.08);
      box-shadow: 0 10px 22px rgba(15, 23, 42, 0.04);
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .auth-benefit:hover {
      transform: translateY(-2px);
      border-color: rgba(13, 110, 253, 0.14);
      box-shadow: 0 14px 28px rgba(15, 23, 42, 0.06);
    }

    .auth-benefit .mark {
      width: 42px;
      height: 42px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 14px;
      background: linear-gradient(135deg, rgba(13, 110, 253, 0.16), rgba(255, 255, 255, 0.92));
      color: #0d6efd;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
      flex: 0 0 auto;
    }

    .auth-benefit i {
      width: 34px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 11px;
      background: rgba(13, 110, 253, 0.12);
      color: #0d6efd;
      flex: 0 0 auto;
    }

    .auth-benefit .text {
      line-height: 1.2;
    }

    .auth-benefit .text strong {
      display: block;
      color: #111827;
      font-size: 0.98rem;
      margin-bottom: 2px;
    }

    .auth-benefit .text small {
      color: #6b7280;
      display: block;
      line-height: 1.45;
    }

    .form-control,
    .form-check-input {
      border-radius: 14px;
    }

    .form-control {
      min-height: 48px;
      padding-left: 14px;
      padding-right: 14px;
      border-color: #d9e2ec;
      box-shadow: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .form-control:focus {
      border-color: rgba(13, 110, 253, 0.55);
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
      transform: translateY(-1px);
    }

    .btn-auth {
      min-height: 50px;
      border-radius: 14px;
      font-weight: 700;
      box-shadow: 0 12px 24px rgba(13, 110, 253, 0.22);
    }

    .auth-footer-note {
      color: #6b7280;
      font-size: 0.92rem;
    }

    @media (max-width: 991.98px) {
      .auth-hero,
      .auth-form-panel {
        padding: 28px;
      }

      .auth-hero::before {
        inset: 14px;
      }

      .auth-hero-visual {
        padding: 14px;
      }
    }

    @media (max-width: 575.98px) {
      .auth-shell {
        padding: 18px 12px;
      }

      .auth-hero,
      .auth-form-panel {
        padding: 22px;
      }

      .auth-meta {
        grid-template-columns: 1fr;
      }

      .auth-hero-stats {
        grid-template-columns: 1fr;
      }

      .auth-point {
        padding: 12px 14px;
      }
    }
  </style>
</head>
<body class="auth-page">
  <!-- Pre-loader -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>

  <div class="auth-shell">
    <div class="card auth-card">
      <div class="row g-0">
        <div class="col-lg-5 d-flex align-items-stretch">
          <div class="auth-hero w-100 d-flex flex-column justify-content-between">
            <span class="auth-hero-frame"></span>
            <span class="auth-hero-glow"></span>
            <div>
              <a href="/" class="text-decoration-none d-inline-block text-white">
                <div class="auth-brand-pill mb-3"><i class="fas fa-university"></i> Bank BJB</div>
              </a>
              <h1 class="fw-bold">Masuk ke sistem yang lebih cepat, rapi, dan nyaman dipakai.</h1>
              <p>
                Kelola permintaan, stok, dan barang masuk dalam satu alur kerja yang lebih ringan untuk dipantau setiap hari.
              </p>
              <div class="auth-hero-badge">Live workspace</div>
            </div>

            <div class="auth-points">
              <div class="auth-point">
                <i class="fas fa-tachometer-alt"></i>
                <div>
                  <div class="text">
                    <strong>Tampilan lebih tenang</strong>
                    <small>Fokus ke tugas utama tanpa elemen visual yang berlebihan.</small>
                  </div>
                </div>
              </div>
              <div class="auth-point">
                <i class="fas fa-shield-alt"></i>
                <div>
                  <div class="text">
                    <strong>Akses tetap aman</strong>
                    <small>Login, lupa password, dan validasi tetap berjalan seperti biasa.</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-7 d-flex align-items-stretch">
          <div class="auth-form-panel w-100">
            <div class="auth-heading">
              <span class="auth-kicker"><i class="fas fa-bolt"></i> Sistem ATK</span>
              <h3 class="fw-bold">Masuk ke akun Anda</h3>
              <p>Gunakan email dan password yang terdaftar untuk melanjutkan.</p>
            </div>

            <div class="auth-meta">
              <div class="auth-meta-card">
                <span class="label">Akses</span>
                <div class="value">Cepat & aman</div>
              </div>
              <div class="auth-meta-card">
                <span class="label">Status</span>
                <div class="value">Siap dipakai</div>
              </div>
            </div>

            <div class="auth-benefits">
              <div class="auth-benefit">
                <div class="mark"><i class="fas fa-laptop"></i></div>
                <div class="text">
                  <strong>Ringkas untuk kerja harian</strong>
                  <small>Elemen disusun dengan sederhana agar proses masuk terasa cepat, bersih, dan tidak melelahkan mata.</small>
                </div>
              </div>
              <div class="auth-benefit">
                <div class="mark"><i class="fas fa-star"></i></div>
                <div class="text">
                  <strong>Nuansa visual yang lebih hidup</strong>
                  <small>Aksen lembut, gradasi halus, dan bayangan tipis memberi kesan modern tanpa terasa ramai.</small>
                </div>
              </div>
            </div>

            <?php if($errors->any()): ?>
            <div class="alert alert-danger rounded-4 border-0">
                <ul class="mb-0 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                      name="email" value="<?php echo e(old('email')); ?>" placeholder="Email akun" required autofocus>
                    <small class="text-muted">Gunakan email akun yang terdaftar.</small>
                  <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                      name="password" placeholder="Password akun" required>
                    <small class="text-muted">Masukkan kata sandi akun Anda.</small>
                  <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-1 justify-content-between align-items-sm-center">
                  <div class="form-check">
                    <input class="form-check-input input-primary" type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                    <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                  </div>
                  <?php if(Route::has('password.request')): ?>
                  <a href="<?php echo e(route('password.request')); ?>" class="text-secondary f-w-400 text-decoration-none">Lupa Password?</a>
                  <?php endif; ?>
                </div>

                <div class="d-grid mt-4">
                  <button type="submit" class="btn btn-primary btn-auth btn-block">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                  </button>
                </div>
            </form>

            <div class="mt-4 pt-2 auth-footer-note text-center">
              &copy; 2024 Sistem Manajemen ATK. Dibuat untuk efisiensi operasional.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="<?php echo e(asset('assets/js/plugins/popper.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/plugins/simplebar.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/plugins/bootstrap.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/pcoded.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/plugins/feather.min.js')); ?>"></script>

  <script>
    // Theme settings
    layout_change('light');
    change_box_container('false');
    layout_rtl_change('false');
    preset_change("preset-1");
    font_change("Public-Sans");
  </script>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\Downloads\revisi-20260505T031941Z-3-001\revisi\revisi\pkl\resources\views/auth/login.blade.php ENDPATH**/ ?>