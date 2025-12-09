<?php
// Ensure helpers are loaded
if (!function_exists('base_path')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>

<!-- Page Header -->
<section class="page-title bg-1" style="background-image: url('<?= asset('front/images/portfolio/portfolio-2.jpg') ?>'); padding: 140px 0 80px;">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <h1 class="text-white text-capitalize">
            <i class="tf-ion-clipboard"></i>
            <?= ($_SESSION['role'] ?? null) === 'admin' ? __('all_reclamations') : __('my_reclamations'); ?>
          </h1>
          <p class="text-white">Track and manage your reclamations</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Reclamations Section -->
<section class="section" style="padding: 80px 0;">
  <div class="container">
    
    <!-- Action Bar -->
    <div class="row mb-5">
      <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <div class="mb-3 mb-md-0">
            <h3 class="mb-0">
              <i class="tf-ion-ios-list"></i> Reclamations List
            </h3>
            <p class="text-muted mb-0"><?= count($reclamations ?? []) ?> total reclamations</p>
          </div>
          
          <?php if (($_SESSION['role'] ?? '') === 'student'): ?>
          <a href="<?= url('reclamations/create'); ?>" class="btn btn-main btn-lg">
            <i class="tf-ion-plus-round"></i> New Reclamation
          </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    
    <!-- Filters Card -->
    <div class="row mb-4">
      <div class="col-md-12">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h5 class="mb-3"><i class="tf-ion-funnel"></i> Filters</h5>
            <form method="get" class="row align-items-end">
              <div class="col-md-4 mb-3 mb-md-0">
                <label class="font-weight-bold"><i class="tf-ion-filing"></i> Section</label>
                <select name="section_id" class="form-control form-control-lg" onchange="this.form.submit()">
                  <option value=""><?= __('all_sections') ?></option>
                  <?php foreach (($sections ?? []) as $section): ?>
                    <option value="<?= $section['id']; ?>" <?= (!empty($_GET['section_id']) && (int)$_GET['section_id'] === (int)$section['id']) ? 'selected' : ''; ?>>
                      <?= htmlspecialchars($section['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              
              <?php if (($_SESSION['role'] ?? null) === 'admin'): ?>
              <div class="col-md-4 mb-3 mb-md-0">
                <label class="font-weight-bold"><i class="tf-ion-code-working"></i> Status</label>
                <select name="status" class="form-control form-control-lg" onchange="this.form.submit()">
                  <option value=""><?= __('all_statuses') ?></option>
                  <option value="open" <?= (!empty($_GET['status']) && $_GET['status'] === 'open') ? 'selected' : ''; ?>><?= __('pending') ?></option>
                  <option value="in_progress" <?= (!empty($_GET['status']) && $_GET['status'] === 'in_progress') ? 'selected' : ''; ?>><?= __('in_progress') ?></option>
                  <option value="resolved" <?= (!empty($_GET['status']) && $_GET['status'] === 'resolved') ? 'selected' : ''; ?>><?= __('resolved') ?></option>
                </select>
              </div>
              <?php endif; ?>
              
              <?php if (!empty($_GET['section_id']) || !empty($_GET['status'])): ?>
              <div class="col-md-4">
                <a href="<?= url('reclamations'); ?>" class="btn btn-light btn-block btn-lg">
                  <i class="tf-ion-close-round"></i> <?= __('clear_filters') ?>
                </a>
              </div>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Reclamations Cards -->
    <div class="row">
      <?php if (!empty($reclamations)): ?>
        <?php foreach ($reclamations as $reclamation): ?>
        <div class="col-lg-6 mb-4">
          <div class="card border-0 shadow-sm h-100 hover-shadow" style="transition: all 0.3s;">
            <div class="card-body p-4">
              
              <!-- Header with Status and Priority -->
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <?php 
                  $badgeClass = 'badge-secondary';
                  $statusLabel = $reclamation['status'];
                  $statusIcon = 'tf-ion-clock';
                  if ($reclamation['status'] === 'open') {
                    $badgeClass = 'badge-danger';
                    $statusLabel = 'pending';
                    $statusIcon = 'tf-ion-alert-circled';
                  } elseif ($reclamation['status'] === 'in_progress') {
                    $badgeClass = 'badge-warning';
                    $statusLabel = 'in_progress';
                    $statusIcon = 'tf-ion-load-c';
                  } elseif ($reclamation['status'] === 'resolved') {
                    $badgeClass = 'badge-success';
                    $statusLabel = 'resolved';
                    $statusIcon = 'tf-ion-checkmark-circled';
                  }
                  ?>
                  <span class="badge <?= $badgeClass ?> badge-lg px-3 py-2">
                    <i class="<?= $statusIcon ?>"></i> <?= strtoupper(__($statusLabel)) ?>
                  </span>
                </div>
                
                <div>
                  <?php
                  $priorityBadge = 'badge-secondary';
                  $priorityIcon = 'tf-ion-minus-circled';
                  $priorityText = 'Medium';
                  
                  if (($reclamation['priority'] ?? 'medium') === 'low') {
                    $priorityBadge = 'badge-info';
                    $priorityIcon = 'tf-ion-arrow-down-c';
                    $priorityText = 'Low';
                  } elseif (($reclamation['priority'] ?? 'medium') === 'high') {
                    $priorityBadge = 'badge-warning';
                    $priorityIcon = 'tf-ion-arrow-up-c';
                    $priorityText = 'High';
                  } elseif (($reclamation['priority'] ?? 'medium') === 'urgent') {
                    $priorityBadge = 'badge-danger';
                    $priorityIcon = 'tf-ion-alert';
                    $priorityText = 'URGENT';
                  }
                  ?>
                  <span class="badge <?= $priorityBadge ?> px-3 py-2">
                    <i class="<?= $priorityIcon ?>"></i> <?= $priorityText ?>
                  </span>
                </div>
              </div>
              
              <!-- Title -->
              <h4 class="mb-3">
                <i class="tf-ion-document-text"></i>
                <?= htmlspecialchars($reclamation['title']); ?>
              </h4>
              
              <!-- Meta Information -->
              <div class="mb-3">
                <p class="mb-2 text-muted">
                  <i class="tf-ion-filing"></i>
                  <strong>Section:</strong> <?= htmlspecialchars($reclamation['section_name']); ?>
                </p>
                <p class="mb-2 text-muted">
                  <i class="tf-ion-person"></i>
                  <strong>Submitted by:</strong> <?= htmlspecialchars($reclamation['user_name']); ?>
                </p>
                <p class="mb-0 text-muted">
                  <i class="tf-ion-calendar"></i>
                  <strong>Date:</strong> <?= date('M d, Y', strtotime($reclamation['created_at'])); ?>
                </p>
              </div>
              
              <!-- Actions -->
              <div class="d-flex flex-wrap gap-2 mt-4">
                <!-- View Button -->
                <a href="<?= url('reclamations/' . $reclamation['id']); ?>" 
                   class="btn btn-main flex-fill">
                  <i class="tf-ion-eye"></i> <?= __('view') ?>
                </a>
                
                <!-- Edit Button (Students only) -->
                <?php if (($_SESSION['role'] ?? null) === 'student' && ($_SESSION['user_id'] ?? null) == $reclamation['user_id']): ?>
                  <a href="<?= url('reclamations/' . $reclamation['id'] . '/edit'); ?>" 
                     class="btn btn-outline-primary flex-fill">
                    <i class="tf-ion-edit"></i> <?= __('edit') ?>
                  </a>
                <?php endif; ?>
                
                <!-- Delete Button (Admin or Owner) -->
                <?php if (($_SESSION['role'] ?? null) === 'admin' || ($_SESSION['user_id'] ?? null) == $reclamation['user_id']): ?>
                  <form action="<?= url('reclamations/' . $reclamation['id'] . '/delete'); ?>" 
                        method="post" 
                        style="display:inline; flex: 1;" 
                        onsubmit="return confirm('<?= __('are_you_sure') ?>')">
                    <button type="submit" class="btn btn-outline-danger w-100">
                      <i class="tf-ion-trash-a"></i> <?= __('delete') ?>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
              
              <!-- Admin Toggle Visibility -->
              <?php if (($_SESSION['role'] ?? null) === 'admin'): ?>
              <div class="mt-2">
                <form action="<?= url('reclamations/' . $reclamation['id'] . '/toggle-visibility'); ?>" 
                      method="post" 
                      style="display:inline;">
                  <?php if (!empty($reclamation['is_hidden'])): ?>
                    <button type="submit" class="btn btn-sm btn-outline-success w-100">
                      <i class="tf-ion-eye"></i> Show To Students
                    </button>
                  <?php else: ?>
                    <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                      <i class="tf-ion-eye-disabled"></i> Hide From Students
                    </button>
                  <?php endif; ?>
                </form>
              </div>
              <?php endif; ?>
              
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Empty State -->
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
              <i class="tf-ion-ios-loop-strong" style="font-size: 80px; color: #ddd;"></i>
              <h4 class="mt-4 mb-2"><?= __('no_reclamations') ?></h4>
              <p class="text-muted mb-4">No reclamations found with the selected filters</p>
              <?php if (($_SESSION['role'] ?? '') === 'student'): ?>
              <a href="<?= url('reclamations/create'); ?>" class="btn btn-main btn-lg">
                <i class="tf-ion-plus-round"></i> Create Your First Reclamation
              </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
    
  </div>
</section>

<style>
.hover-shadow:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
}
.badge-lg {
  font-size: 0.85rem;
}
.gap-2 > * {
  margin-right: 0.5rem;
  margin-bottom: 0.5rem;
}
</style>

<?php
$content = ob_get_clean();
$layout = ($_SESSION['role'] ?? null) === 'admin'
    ? __DIR__ . '/../layouts/backk.php'
    : __DIR__ . '/../layouts/frontt.php';
include $layout;
?>
