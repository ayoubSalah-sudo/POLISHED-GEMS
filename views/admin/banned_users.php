<?php
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>

<!-- Page Header -->
<section class="page-title" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); padding: 100px 0 60px;">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <h1 class="text-white font-weight-bold mb-3">
            <i class="lni lni-ban"></i> Banned Users
          </h1>
          <p class="text-white" style="font-size: 1.1rem; opacity: 0.9;">Manage user bans and violations</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Banned Users List -->
<section class="section" style="padding: 60px 0; background: #f8f9fa;">
  <div class="container">
    
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>✓</strong> <?= htmlspecialchars($_SESSION['success']) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
      <div class="card-body p-0">
        
        <?php if (empty($bannedUsers)): ?>
          <div class="text-center p-5">
            <i class="lni lni-checkmark-circle" style="font-size: 64px; color: #28a745;"></i>
            <h4 class="mt-3 text-muted">No Banned Users</h4>
            <p class="text-muted">All users are in good standing!</p>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead style="background: #f8f9fa;">
                <tr>
                  <th style="padding: 20px;">User</th>
                  <th>Email</th>
                  <th>Reason</th>
                  <th>Banned At</th>
                  <th class="text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($bannedUsers as $user): ?>
                  <tr>
                    <td style="padding: 20px;">
                      <div class="d-flex align-items-center">
                        <div style="width: 40px; height: 40px; background: #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 12px;">
                          <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <strong><?= htmlspecialchars($user['name']) ?></strong>
                      </div>
                    </td>
                    <td style="vertical-align: middle;">
                      <span class="text-muted"><?= htmlspecialchars($user['email']) ?></span>
                    </td>
                    <td style="vertical-align: middle; max-width: 300px;">
                      <span class="badge badge-danger" style="font-size: 12px; padding: 6px 12px;">
                        <?= htmlspecialchars($user['ban_reason']) ?>
                      </span>
                    </td>
                    <td style="vertical-align: middle;">
                      <span class="text-muted">
                        <i class="lni lni-calendar"></i>
                        <?= date('M d, Y H:i', strtotime($user['banned_at'])) ?>
                      </span>
                    </td>
                    <td class="text-center" style="vertical-align: middle;">
                      <form method="POST" action="<?= url('admin/users/' . $user['id'] . '/unban') ?>" style="display: inline;">
                        <button type="submit" class="btn btn-success btn-sm" style="border-radius: 20px; padding: 8px 20px;" onclick="return confirm('Are you sure you want to unban this user?')">
                          <i class="lni lni-checkmark"></i> Unban
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
        
      </div>
    </div>

    <div class="mt-4">
      <a href="<?= url('reclamations') ?>" class="btn btn-secondary">
        <i class="lni lni-arrow-left"></i> Back to Dashboard
      </a>
    </div>

  </div>
</section>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/backk.php';
?>
