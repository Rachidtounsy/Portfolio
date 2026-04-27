<?php
require_once 'includes/auth.php';

$message = '';
$cvPath = '../assets/docs/cv.pdf';

// Handle Upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload_cv'])) {
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == UPLOAD_ERR_OK) {
        // Ensure it's a PDF
        $fileType = mime_content_type($_FILES['cv_file']['tmp_name']);
        if ($fileType === 'application/pdf') {
            $uploadDir = '../assets/docs/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            // Overwrite existing cv.pdf
            if (move_uploaded_file($_FILES['cv_file']['tmp_name'], $cvPath)) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>CV uploaded and updated successfully.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error saving the uploaded CV.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Only PDF files are allowed.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Please select a valid file to upload.</div>";
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Manage CV</h1>
</div>

<?php if ($message) echo $message; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Upload Form -->
    <div class="data-card" style="flex: 1; min-width: 300px; height: fit-content;">
        <h2>Upload New CV</h2>
        <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;">Upload your latest resume in PDF format. This will automatically update the View and Download CV buttons on the homepage.</p>
        <form action="cv_upload.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="cv_file">Select PDF File *</label>
                <input type="file" id="cv_file" name="cv_file" class="form-control" accept="application/pdf" required>
            </div>
            <button type="submit" name="upload_cv" class="btn btn-primary">Upload & Override CV <i class="ph ph-upload-simple"></i></button>
        </form>
    </div>

    <!-- Current CV Status -->
    <div class="data-card" style="flex: 1; min-width: 300px;">
        <h2>Current CV</h2>
        <?php if (file_exists($cvPath)): ?>
            <div style="display:flex; align-items:center; gap:1rem; padding:1.5rem; background:rgba(99,102,241,0.1); border-radius:12px; border:1px solid var(--primary);">
                <i class="ph-fill ph-file-pdf" style="font-size:3rem; color:var(--primary);"></i>
                <div>
                    <h3 style="margin-bottom:0.25rem;">cv.pdf</h3>
                    <p style="color:var(--text-muted); font-size:0.875rem;">Last Uploaded: <?php echo date("F d, Y H:i", filemtime($cvPath)); ?></p>
                    <a href="<?php echo htmlspecialchars($cvPath); ?>" target="_blank" class="btn-primary-sm" style="margin-top:0.75rem; display:inline-block;"><i class="ph ph-eye"></i> View Current CV</a>
                </div>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:3rem 1rem; color:var(--text-muted);">
                <i class="ph ph-file-pdf" style="font-size:3rem; margin-bottom:1rem; opacity:0.5;"></i>
                <p>No CV has been uploaded yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
