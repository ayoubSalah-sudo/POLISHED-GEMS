<?php
// Ensure helpers are loaded
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>
<div class="row justify-content-center mt-5">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0 text-primary font-weight-bold">
                        <i class="lni lni-pencil-alt mr-2"></i> Edit Reclamation
                    </h3>
                    <a href="<?= url('reclamations/' . $reclamation['id']); ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="lni lni-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($_SESSION['errors'])): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($_SESSION['errors'] as $error): ?>
                                <li><?= htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php unset($_SESSION['errors']); ?>
                <?php endif; ?>

                <!-- JS Error Container -->
                <div id="js-errors" class="alert alert-danger d-none"></div>

                <form method="post" action="<?= url('reclamations/' . $reclamation['id']); ?>" id="reclamation-form">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold text-muted small text-uppercase">Title</label>
                                <input type="text" name="title" id="title" class="form-control form-control-lg" 
                                       value="<?= htmlspecialchars($reclamation['title']); ?>" 
                                       placeholder="Enter a descriptive title (5-150 chars)">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold text-muted small text-uppercase">Section</label>
                                <select name="section_id" id="section_id" class="form-control form-control-lg">
                                    <?php foreach ($sections as $section): ?>
                                        <option value="<?= $section['id']; ?>" <?= (int)$reclamation['section_id'] === (int)$section['id'] ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($section['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-muted small text-uppercase">Priority</label>
                        <select name="priority" class="form-control form-control-lg">
                            <option value="low" <?= ($reclamation['priority'] ?? 'medium') === 'low' ? 'selected' : ''; ?>>🟢 Low</option>
                            <option value="medium" <?= ($reclamation['priority'] ?? 'medium') === 'medium' ? 'selected' : ''; ?>>🟡 Medium</option>
                            <option value="high" <?= ($reclamation['priority'] ?? 'medium') === 'high' ? 'selected' : ''; ?>>🟠 High</option>
                            <option value="urgent" <?= ($reclamation['priority'] ?? 'medium') === 'urgent' ? 'selected' : ''; ?>>🔴 Urgent</option>
                        </select>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold text-muted small text-uppercase">Content</label>
                        <textarea name="content" id="content" class="form-control" rows="8" 
                                  placeholder="Describe your reclamation in detail (min 20 chars)..."><?= htmlspecialchars($reclamation['content']); ?></textarea>
                    </div>

                    <?php if (($_SESSION['role'] ?? null) === 'admin'): ?>
                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold text-muted small text-uppercase">Status</label>
                        <select name="status" class="form-control">
                            <?php foreach (['open','in_progress','resolved'] as $status): ?>
                                <option value="<?= $status; ?>" <?= $reclamation['status'] === $status ? 'selected' : ''; ?>>
                                    <?= ucfirst(str_replace('_',' ', $status)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('reclamations/' . $reclamation['id']); ?>" class="btn btn-light mr-2">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="lni lni-save mr-1"></i> Update Reclamation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?= asset('js/validation.js'); ?>"></script>
<?php
$content = ob_get_clean();
$layout = ($_SESSION['role'] ?? null) === 'admin'
    ? __DIR__ . '/../layouts/backk.php'
    : __DIR__ . '/../layouts/frontt.php';
include $layout;
?>


