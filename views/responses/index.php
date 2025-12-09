<?php
// Ensure helpers are loaded
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>
<section>
    <h2>Responses</h2>
    <?php if (!empty($responses)): ?>
        <table>
            <thead>
                <tr>
                    <th>Content</th>
                    <th>Admin</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($responses as $response): ?>
                    <tr>
                        <td><?= htmlspecialchars(mb_strimwidth($response['content'], 0, 100, '...')); ?></td>
                        <td><?= htmlspecialchars($response['admin_name'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($response['created_at'] ?? ''); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?= url('responses/' . $response['id']); ?>" class="btn btn-link">Show</a>
                                <a href="<?= url('responses/' . $response['id'] . '/edit'); ?>" class="btn btn-link">Edit</a>
                                <form action="<?= url('responses/' . $response['id'] . '/delete'); ?>" method="post" style="display:inline;">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No responses found.</p>
    <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/backk.php';
?>


