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
          <h1 class="text-white text-capitalize">My Profile</h1>
          <p class="text-white">Manage your account settings and information</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Profile Section -->
<section class="section" style="padding: 80px 0;">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 mb-4 mb-lg-0">
        <div class="card border-0 shadow">
          <div class="card-body text-center p-5">
            <div class="mb-4">
              <i class="tf-ion-person" style="font-size: 100px; color: #655af3;"></i>
            </div>
            <h4 class="mb-0"><?= htmlspecialchars($user['name']) ?></h4>
            <p class="text-muted mb-3"><?= htmlspecialchars($user['email']) ?></p>
            <span class="badge badge-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?> badge-lg px-3 py-2">
              <?= ucfirst($user['role']) ?>
            </span>
          </div>
        </div>
      </div>
      
      <div class="col-lg-8">
        <div class="card border-0 shadow">
          <div class="card-body p-5">
            <div class="mb-4">
              <h4><i class="tf-ion-person"></i> Profile Information</h4>
              <hr>
            </div>
            
            <!-- JS Error Container -->
            <div id="js-errors" class="alert alert-danger d-none"></div>

            <form action="<?= url('profile/update') ?>" method="post" id="profile-form">
              <div class="form-group mb-4">
                <label class="font-weight-bold">Full Name</label>
                <input type="text" name="name" class="form-control form-control-lg" value="<?= htmlspecialchars($user['name']) ?>">
              </div>
              
              <div class="form-group mb-4">
                <label class="font-weight-bold">Email Address</label>
                <input type="email" name="email" class="form-control form-control-lg" value="<?= htmlspecialchars($user['email']) ?>">
              </div>
              
              <div class="form-group mb-4">
                <label class="font-weight-bold">Role</label>
                <input type="text" class="form-control form-control-lg" value="<?= ucfirst($user['role']) ?>" disabled>
              </div>
              
              <hr class="my-4">
              
              <div class="mb-4">
                <h5><i class="tf-ion-locked"></i> Change Password</h5>
              </div>
              
              <div class="form-group mb-3">
                <label class="font-weight-bold">Current Password</label>
                <input type="password" name="current_password" class="form-control form-control-lg">
              </div>
              
              <div class="form-group mb-3">
                <label class="font-weight-bold">New Password</label>
                <input type="password" name="new_password" class="form-control form-control-lg">
              </div>
              
              <div class="form-group mb-4">
                <label class="font-weight-bold">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control form-control-lg">
              </div>
              
              <div class="form-group">
                <button type="submit" class="btn btn-main btn-lg px-5">
                  <i class="tf-ion-checkmark-circled"></i> Update Profile
                </button>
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
$layout =($_SESSION['role'] ?? null) === 'admin'
    ? __DIR__ . '/../layouts/backk.php'
    : __DIR__ . '/../layouts/frontt.php';
include $layout;
?>
