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
          <h1 class="text-white text-capitalize">Create Account</h1>
          <p class="text-white">Join us to submit and track your reclamations</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Register Section -->
<section class="section" style="padding: 80px 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        <div class="card border-0 shadow-lg">
          <div class="card-body" style="padding: 3rem;">
            <div class="text-center mb-4">
              <i class="tf-ion-person-add" style="font-size: 48px; color: #655af3;"></i>
              <h3 class="mt-3">Register New Account</h3>
              <p class="text-muted">Get started with your student portal</p>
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

            <form method="post" action="<?= url('register'); ?>" id="register-form">
              <div class="form-group mb-3">
                <label class="form-label font-weight-bold" for="name">
                  <i class="tf-ion-person"></i> Full Name
                </label>
                <input 
                  type="text" 
                  class="form-control form-control-lg" 
                  id="name"
                  name="name" 
                  value="<?= htmlspecialchars($name ?? ''); ?>" 
                  placeholder="Enter your full name"
                >
              </div>

              <div class="form-group mb-3">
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

              <div class="form-group mb-3">
                <label class="form-label font-weight-bold" for="password">
                  <i class="tf-ion-locked"></i> Password
                </label>
                <input 
                  type="password" 
                  class="form-control form-control-lg" 
                  id="password"
                  name="password" 
                  placeholder="Create a password (min. 6 characters)"
                >
              </div>

              <div class="form-group mb-4">
                <label class="form-label font-weight-bold" for="password_confirmation">
                  <i class="tf-ion-locked"></i> Confirm Password
                </label>
                <input 
                  type="password" 
                  class="form-control form-control-lg" 
                  id="password_confirmation"
                  name="password_confirmation" 
                  placeholder="Confirm your password"
                >
              </div>

              <div class="d-grid mb-4">
                <button type="submit" class="btn btn-main btn-lg btn-block">
                  <i class="tf-ion-person-add"></i> Create Account
                </button>
              </div>

              <div class="text-center">
                <p class="mb-0">Already have an account? 
                  <a href="<?= url('login'); ?>" class="text-primary font-weight-bold">Login</a>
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
