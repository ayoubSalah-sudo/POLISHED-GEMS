<?php
// Ensure helpers are loaded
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
          <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden; transition: all 0.3s;">
            
            <!-- Colored Top Bar -->
            <?php 
            $topBarColor = '#6c757d'; // default gray
            if ($reclamation['status'] === 'open') {
              $topBarColor = '#dc3545'; // red
            } elseif ($reclamation['status'] === 'in_progress') {
              $topBarColor = '#ffc107'; // yellow
            } elseif ($reclamation['status'] === 'resolved') {
              $topBarColor = '#28a745'; // green
            }
            ?>
            <div style="height: 4px; background: <?= $topBarColor ?>;"></div>
            
            <div class="card-body p-4">
              
              <!-- Header with Status and Priority -->
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <?php 
                  $statusBg = '#6c757d';
                  $statusLabel = $reclamation['status'];
                  $statusIcon = 'tf-ion-clock';
                  if ($reclamation['status'] === 'open') {
                    $statusBg = '#dc3545';
                    $statusLabel = 'pending';
                    $statusIcon = 'tf-ion-alert-circled';
                  } elseif ($reclamation['status'] === 'in_progress') {
                    $statusBg = '#ffc107';
                    $statusLabel = 'in_progress';
                    $statusIcon = 'tf-ion-load-c';
                  } elseif ($reclamation['status'] === 'resolved') {
                    $statusBg = '#28a745';
                    $statusLabel = 'resolved';
                    $statusIcon = 'tf-ion-checkmark-circled';
                  }
                  ?>
                  <span class="badge" style="background: <?= $statusBg ?>; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.75rem; text-transform: uppercase;">
                    <i class="<?= $statusIcon ?>"></i> <?= __($statusLabel) ?>
                  </span>
                </div>
                
                <div>
                  <?php
                  $priorityBg = '#6c757d';
                  $priorityIcon = 'tf-ion-minus-circled';
                  $priorityText = 'Medium';
                  
                  if (($reclamation['priority'] ?? 'medium') === 'low') {
                    $priorityBg = '#17a2b8';
                    $priorityIcon = 'tf-ion-arrow-down-c';
                    $priorityText = 'Low';
                  } elseif (($reclamation['priority'] ?? 'medium') === 'high') {
                    $priorityBg = '#fd7e14';
                    $priorityIcon = 'tf-ion-arrow-up-c';
                    $priorityText = 'High';
                  } elseif (($reclamation['priority'] ?? 'medium') === 'urgent') {
                    $priorityBg = '#e83e8c';
                    $priorityIcon = 'tf-ion-alert';
                    $priorityText = 'URGENT';
                  }
                  ?>
                  <span class="badge" style="background: <?= $priorityBg ?>; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.75rem;">
                    <i class="<?= $priorityIcon ?>"></i> <?= $priorityText ?>
                  </span>
                </div>
              </div>
              
              <!-- Title -->
              <h4 class="mb-3" style="color: #2c3e50; font-weight: 600;">
                <i class="tf-ion-document-text" style="color: #655af3;"></i>
                <?= htmlspecialchars($reclamation['title']); ?>
              </h4>
              
              <!-- Meta Information -->
              <div class="mb-3">
                <p class="mb-2" style="color: #6c757d; font-size: 0.9rem;">
                  <i class="tf-ion-filing" style="color: #655af3;"></i>
                  <strong>Section:</strong> <?= htmlspecialchars($reclamation['section_name']); ?>
                </p>
                <p class="mb-2" style="color: #6c757d; font-size: 0.9rem;">
                  <i class="tf-ion-person" style="color: #655af3;"></i>
                  <strong>Submitted by:</strong> <?= htmlspecialchars($reclamation['user_name']); ?>
                </p>
                <p class="mb-0" style="color: #6c757d; font-size: 0.9rem;">
                  <i class="tf-ion-calendar" style="color: #655af3;"></i>
                  <strong>Date:</strong> <?= date('M d, Y', strtotime($reclamation['created_at'])); ?>
                </p>
              </div>
              
              <!-- Actions -->
              <div class="d-flex flex-wrap gap-2 mt-4">
                <!-- View Button -->
                <a href="<?= url('reclamations/' . $reclamation['id']); ?>" 
                   class="btn flex-fill" 
                   style="background: #655af3; color: white; border: none; border-radius: 8px; font-weight: 500; padding: 0.6rem 1rem;">
                  <i class="tf-ion-eye"></i> <?= __('view') ?>
                </a>
                
                <!-- Edit Button (Students only) -->
                <?php if (($_SESSION['role'] ?? null) === 'student' && ($_SESSION['user_id'] ?? null) == $reclamation['user_id']): ?>
                  <a href="<?= url('reclamations/' . $reclamation['id'] . '/edit'); ?>" 
                     class="btn flex-fill" 
                     style="background: white; color: #655af3; border: 2px solid #655af3; border-radius: 8px; font-weight: 500; padding: 0.6rem 1rem;">
                    <i class="tf-ion-edit"></i> <?= __('edit') ?>
                  </a>
                <?php endif; ?>
                
                <!-- Delete Button (Admin or Owner) -->
                <?php if (($_SESSION['role'] ?? null) === 'admin' || ($_SESSION['user_id'] ?? null) == $reclamation['user_id']): ?>
                  <form action="<?= url('reclamations/' . $reclamation['id'] . '/delete'); ?>" 
                        method="post" 
                        style="display:inline; flex: 1;" 
                        onsubmit="return confirm('<?= __('are_you_sure') ?>')">
                    <button type="submit" class="btn w-100" style="background: white; color: #dc3545; border: 2px solid #dc3545; border-radius: 8px; font-weight: 500; padding: 0.6rem 1rem;">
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
                    <button type="submit" class="btn btn-sm w-100" style="background: #28a745; color: white; border: none; border-radius: 6px; padding: 0.4rem;">
                      <i class="tf-ion-eye"></i> Show To Students
                    </button>
                  <?php else: ?>
                    <button type="submit" class="btn btn-sm w-100" style="background: #6c757d; color: white; border: none; border-radius: 6px; padding: 0.4rem;">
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
