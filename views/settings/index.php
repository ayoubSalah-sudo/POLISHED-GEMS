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
                <h5 class="card-title"><i class="zmdi zmdi-settings"></i> Application Settings</h5>
                <hr>
                
                <!-- JS Error Container -->
                <div id="js-errors" class="alert alert-danger d-none"></div>

                <form action="<?= url('settings/update') ?>" method="post" id="settings-form">
                    <h6>Language Preferences</h6>
                    <div class="form-group">
                        <label>Default Language</label>
                        <select name="language" class="form-control">
                            <option value="en" <?= $settings['language'] === 'en' ? 'selected' : '' ?>>English</option>
                            <option value="fr" <?= $settings['language'] === 'fr' ? 'selected' : '' ?>>Français</option>
                        </select>
                    </div>
                    
                    <hr>
                    <h6>Notification Settings</h6>
                    
                    <div class="form-group">
                        <div class="icheck-material-white">
                            <input type="checkbox" id="email_notifications" name="email_notifications" <?= $settings['notifications'] ? 'checked' : '' ?>>
                            <label for="email_notifications">Email Notifications</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="icheck-material-white">
                            <input type="checkbox" id="response_notifications" name="response_notifications" checked>
                            <label for="response_notifications">Notify me when I receive a response</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="icheck-material-white">
                            <input type="checkbox" id="status_notifications" name="status_notifications" checked>
                            <label for="status_notifications">Notify me when reclamation status changes</label>
                        </div>
                    </div>
                    
                    <hr>
                    <h6>Display Settings</h6>
                    
                    <div class="form-group">
                        <label>Theme</label>
                        <select name="theme" class="form-control">
                            <option value="dark" <?= $settings['theme'] === 'dark' ? 'selected' : '' ?>>Dark Theme</option>
                            <option value="light">Light Theme</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-light px-5"><i class="zmdi zmdi-check"></i> Save Settings</button>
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
