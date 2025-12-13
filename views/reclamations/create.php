<?php
// Ensure helpers are loaded
if (!function_exists('url')) {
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
          <h1 class="text-white text-capitalize">Submit a Reclamation</h1>
          <p class="text-white">Let us know your concerns and we'll help you</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Form Section -->
<section class="section" style="padding: 80px 0;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        
        <div class="card border-0 shadow-lg">
          <div class="card-body p-5">
            
            <div class="mb-4">
              <h3 class="mb-3">
                <i class="lni lni-write"></i> New Reclamation
              </h3>
              <p class="text-muted">Fill in the details of your complaint or concern</p>
            </div>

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

            <form method="post" action="<?= url('reclamations'); ?>" id="reclamation-form" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label font-weight-bold" for="section_id">
                                <i class="lni lni-graduation"></i> Section
                            </label>
                            <select name="section_id" id="section_id" class="form-control form-control-lg">
                                <option value="">Select your section</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?= $section['id']; ?>" <?= (isset($_SESSION['old']['section_id']) && $_SESSION['old']['section_id'] == $section['id']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($section['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label font-weight-bold" for="priority">
                                <i class="lni lni-bolt"></i> Priority
                            </label>
                            <select name="priority" id="priority" class="form-control form-control-lg">
                                <option value="low">🟢 Low - Can wait</option>
                                <option value="medium" selected>🟡 Medium - Normal</option>
                                <option value="high">🟠 High - Important</option>
                                <option value="urgent">🔴 Urgent - Critical</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label font-weight-bold" for="title">
                        <i class="lni lni-text-format"></i> Title
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title"
                        class="form-control form-control-lg" 
                        placeholder="Brief description of your issue (5-150 characters)"
                        value="<?= htmlspecialchars($_SESSION['old']['title'] ?? ''); ?>"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label font-weight-bold" for="content">
                        <i class="lni lni-comments"></i> Description
                    </label>
                    <textarea 
                        name="content" 
                        id="content"
                        rows="6" 
                        class="form-control form-control-lg"
                        placeholder="Provide detailed information about your reclamation..."
                    ><?= htmlspecialchars($_SESSION['old']['content'] ?? ''); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label font-weight-bold" for="attachment">
                        <i class="lni lni-paperclip"></i> Attachment (Optional)
                    </label>
                    <div class="custom-file">
                        <input 
                            type="file" 
                            name="attachment" 
                            id="attachment"
                            class="custom-file-input"
                            accept=".jpg,.jpeg,.png,.pdf,.docx"
                            onchange="updateFileLabel(this)"
                        >
                        <label class="custom-file-label" for="attachment" id="file-label">Choose file</label>
                    </div>
                    <small class="form-text text-muted">
                        Supported formats: JPG, PNG, PDF, DOCX (Max 5MB)
                    </small>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-main btn-lg">
                        <i class="lni lni-checkmark-circle"></i> Submit Reclamation
                    </button>
                    <a href="<?= url('reclamations'); ?>" class="btn btn-outline-secondary btn-lg ml-2">
                        <i class="lni lni-arrow-left"></i> Cancel
                    </a>
                </div>
                
            </form>
            
          </div>
        </div>
        
      </div>
    </div>
  </div>
</section>

<script>
function updateFileLabel(input) {
    const fileName = input.files[0]?.name || 'Choose file';
    document.getElementById('file-label').textContent = fileName;
}
</script>

<script src="<?= asset('js/validation.js'); ?>"></script>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/frontt.php';
unset($_SESSION['old']);
?>
