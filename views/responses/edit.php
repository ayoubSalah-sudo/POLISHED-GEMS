<?php
if (!function_exists('base_path')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>

<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex justify-content-between align-items-center">
                    <h5><i class="zmdi zmdi-edit"></i> <?= __('edit') ?> Response</h5>
                    <a href="<?= url('reclamations/' . $response['reclamation_id']) ?>" class="btn btn-light btn-sm">
                        <i class="zmdi zmdi-arrow-left"></i> Back to Reclamation
                    </a>
                </div>
                <hr>
                
                <form action="<?= url('responses/' . $response['id']) ?>" method="post">
                    <div class="form-group">
                        <label for="content"><i class="zmdi zmdi-comment-text"></i> Response Content</label>
                        <textarea 
                            id="content" 
                            name="content" 
                            class="form-control" 
                            rows="8" 
                            required 
                            placeholder="Enter your response here..."
                        ><?= htmlspecialchars($response['content']) ?></textarea>
                        <small class="form-text text-muted">
                            <i class="zmdi zmdi-info"></i> Provide a clear and helpful response to the reclamation.
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-light px-5">
                                <i class="zmdi zmdi-check"></i> Update Response
                            </button>
                            <a href="<?= url('reclamations/' . $response['reclamation_id']) ?>" class="btn btn-secondary px-5">
                                <i class="zmdi zmdi-close"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Response Info Card -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title"><i class="zmdi zmdi-info-outline"></i> Response Information</h6>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Created:</strong> <?= htmlspecialchars($response['created_at'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Last Updated:</strong> <?= htmlspecialchars($response['updated_at'] ?? $response['created_at'] ?? 'N/A') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/backk.php';
?>
