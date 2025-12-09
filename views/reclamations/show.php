<?php
// Ensure helpers are loaded
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>

<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="card-title">
                    <?= htmlspecialchars($reclamation['title']); ?>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <p><strong><?= __('section') ?>:</strong> <?= htmlspecialchars($reclamation['section_name']); ?></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong><?= __('status') ?>:</strong> 
                            <?php 
                            $badgeClass = 'badge-light';
                            $statusLabel = $reclamation['status'];
                            if ($reclamation['status'] === 'open') {
                                $badgeClass = 'badge-danger';
                                $statusLabel = 'pending';
                            }
                            if ($reclamation['status'] === 'in_progress') {
                                $badgeClass = 'badge-warning';
                                $statusLabel = 'in_progress';
                            }
                            if ($reclamation['status'] === 'resolved') {
                                $badgeClass = 'badge-success';
                                $statusLabel = 'resolved';
                            }
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= __($statusLabel) ?></span>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p><strong><?= __('date') ?>:</strong> <?= htmlspecialchars($reclamation['created_at'] ?? ''); ?></p>
                    </div>
                </div>
                <hr>
                <div class="mt-3">
                    <h6><?= __('description') ?>:</h6>
                    <p class="text-white"><?= nl2br(htmlspecialchars($reclamation['content'])); ?></p>
                </div>
                
                <?php if (!empty($reclamation['attachment'])): ?>
                <hr>
                <div class="mt-3">
                    <h6><i class="zmdi zmdi-attachment"></i> Attachment:</h6>
                    <a href="<?= asset('uploads/reclamations/' . htmlspecialchars($reclamation['attachment'])); ?>" 
                       class="btn btn-light btn-sm" 
                       target="_blank" 
                       download>
                        <i class="zmdi zmdi-download"></i> Download Attachment
                    </a>
                    <small class="text-muted ml-2"><?= htmlspecialchars($reclamation['attachment']); ?></small>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="zmdi zmdi-comments"></i> Responses (<?= count($responses ?? []); ?>)</h5>
                <hr>
                <?php if (!empty($responses)): ?>
                    <ul class="list-unstyled">
                        <?php foreach ($responses as $response): ?>
                            <li class="media mb-3 border-bottom border-light pb-3">
                                <img class="mr-3 rounded-circle" src="https://via.placeholder.com/110x110" alt="user avatar" style="width: 50px; height: 50px;">
                                <div class="media-body">
                                    <h6 class="mt-0 mb-1"><?= htmlspecialchars($response['admin_name'] ?? 'Admin'); ?> <small class="text-muted ml-2"><?= htmlspecialchars($response['created_at'] ?? ''); ?></small></h6>
                                    <p class="text-white"><?= nl2br(htmlspecialchars($response['content'])); ?></p>
                                    
                                    <?php if (($_SESSION['role'] ?? null) === 'admin'): ?>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= url('responses/' . $response['id'] . '/edit'); ?>" class="btn btn-light"><i class="zmdi zmdi-edit"></i> <?= __('edit') ?></a>
                                            <form action="<?= url('responses/' . $response['id'] . '/delete'); ?>" method="post" style="display:inline;" onsubmit="return confirm('<?= __('are_you_sure') ?>')">
                                                <button type="submit" class="btn btn-light"><i class="zmdi zmdi-delete"></i> <?= __('delete') ?></button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-center text-muted"><i class="zmdi zmdi-info"></i> No responses yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (($_SESSION['role'] ?? null) === 'admin'): ?>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Add Response</h5>
                    <hr>
                    <form action="<?= url('reclamations/' . $reclamation['id'] . '/responses'); ?>" method="post">
                        <div class="form-group">
                            <label>Your Response</label>
                            <textarea name="content" rows="4" class="form-control" required placeholder="Enter your response..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Update Status</label>
                            <select name="status" class="form-control">
                                <option value="open" <?= $reclamation['status'] === 'open' ? 'selected' : ''; ?>><?= __('pending') ?></option>
                                <option value="in_progress" <?= $reclamation['status'] === 'in_progress' ? 'selected' : ''; ?>><?= __('in_progress') ?></option>
                                <option value="resolved" <?= $reclamation['status'] === 'resolved' ? 'selected' : ''; ?>><?= __('resolved') ?></option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-light px-5"><i class="zmdi zmdi-comment-text"></i> <?= __('submit') ?></button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="mb-4">
             <a href="<?= url('reclamations'); ?>" class="btn btn-light"><i class="zmdi zmdi-arrow-left"></i> Back to List</a>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
$layout = ($_SESSION['role'] ?? null) === 'admin'
    ? __DIR__ . '/../layouts/backk.php'
    : __DIR__ . '/../layouts/frontt.php';
include $layout;
?>
