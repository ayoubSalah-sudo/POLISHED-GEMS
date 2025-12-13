<?php
// Ensure helpers are loaded
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>
<section>
    <h2>Create Response</h2>
    <form method="post" action="<?= url('reclamations/' . $reclamation['id'] . '/responses'); ?>">
        <label>
            Content
            <textarea name="content" rows="5" required></textarea>
        </label>
        <label>
            Update status
            <select name="status">
                <option value="in_progress">In progress</option>
                <option value="resolved">Resolved</option>
            </select>
        </label>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="<?= url('reclamations/' . $reclamation['id']); ?>" class="btn btn-secondary">Cancel</a>
    </form>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/backk.php';
?>


