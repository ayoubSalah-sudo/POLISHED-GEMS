<?php
if (!function_exists('base_path')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>

<!-- Page Header -->
<section class="page-title bg-1" style="background-image: url('<?= asset('front/images/slider/call-to-action-bg.jpg') ?>'); padding: 140px 0 80px;">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <h1 class="text-white text-capitalize">Welcome Back</h1>
          <p class="text-white">Login to access your student portal</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Login Section -->
<section class="section" style="padding: 80px 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        <div class="card border-0 shadow-lg">
          <div class="card-body" style="padding: 3rem;">
            <div class="text-center mb-4">
              <i class="tf-ion-person" style="font-size: 48px; color: #655af3;"></i>
              <h3 class="mt-3">Login to Your Account</h3>
              <p class="text-muted">Access your reclamations and profile</p>
            </div>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger" role="alert">
                <ul class="mb-0" style="padding-left: 1.5rem;">
                  <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <!-- JS Error Container -->
            <div id="js-errors" class="alert alert-danger d-none"></div>

            <form method="post" action="<?= url('login'); ?>" id="login-form">
              <div class="form-group mb-4">
                <label class="form-label font-weight-bold" for="email">
                  <i class="tf-ion-email"></i> Email Address
                </label>
                <input 
                  type="email" 
                  class="form-control form-control-lg" 
                  id="email"
                  name="email" 
                  value="<?= htmlspecialchars($email ?? ''); ?>" 
                  placeholder="Enter your email"
                >
              </div>

              <div class="form-group mb-4">
                <label class="form-label font-weight-bold" for="password">
                  <i class="tf-ion-locked"></i> Password
                </label>
                <input 
                  type="password" 
                  class="form-control form-control-lg" 
                  id="password"
                  name="password" 
                  placeholder="Enter your password"
                >
              </div>

              <div class="d-grid mb-4">
                <button type="submit" class="btn btn-main btn-lg btn-block">
                  <i class="tf-ion-log-in"></i> Login
                </button>
              </div>

              <div class="text-center">
                <p class="mb-0">Don't have an account? 
                  <a href="<?= url('register'); ?>" class="text-primary font-weight-bold">Register here</a>
                </p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="<?= asset('js/validation.js'); ?>"></script>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/frontt.php';
?>
