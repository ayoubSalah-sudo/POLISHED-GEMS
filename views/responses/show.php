<?php
// Ensure helpers are loaded
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>
<article>
    <header>
        <h2>Response</h2>
        <p>Admin: <?= htmlspecialchars($response['admin_name'] ?? ''); ?></p>
        <p>Date: <?= htmlspecialchars($response['created_at'] ?? ''); ?></p>
    </header>
    <div class="card">
        <p><?= nl2br(htmlspecialchars($response['content'] ?? '')); ?></p>
    </div>
    <p><a href="<?= url('reclamations/' . ($response['reclamation_id'] ?? '')); ?>" class="btn btn-secondary">Back to reclamation</a></p>
</article>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/backk.php';
?>


