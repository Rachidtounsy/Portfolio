<?php
require_once 'includes/auth.php';

$message = '';
$edit_mode = false;
$edit_id = 0;
$edit_data = ['title' => '', 'issuer' => '', 'date_obtained' => '', 'credential_id' => '', 'credential_url' => ''];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM certifications WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Certification deleted successfully.</div>";
    }
}

// Handle Form Submission (Add / Update)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $issuer = trim($_POST['issuer'] ?? '');
    $date_obtained = $_POST['date_obtained'] ?? '';
    $credential_id = trim($_POST['credential_id'] ?? '');
    $credential_url = trim($_POST['credential_url'] ?? '');

    $file_uploaded = false;
    if (isset($_FILES['cert_file']) && $_FILES['cert_file']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/certifications/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES['cert_file']['name']);
        if (move_uploaded_file($_FILES['cert_file']['tmp_name'], $uploadDir . $fileName)) {
            $credential_url = 'uploads/certifications/' . $fileName;
            $file_uploaded = true;
        }
    }

    if (isset($_POST['add_cert'])) {
        if (!empty($title) && !empty($issuer) && !empty($date_obtained)) {
            $stmt = $pdo->prepare("INSERT INTO certifications (title, issuer, date_obtained, credential_id, credential_url) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $issuer, $date_obtained, $credential_id, $credential_url])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Certification added successfully.</div>";
            } else {
                 $message = "<div class='alert alert-danger'>Error adding certification.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Title, Issuer, and Date are required.</div>";
        }
    } elseif (isset($_POST['update_cert'])) {
        $edit_id = (int)$_POST['id'];
        
        // If we didn't upload a file and the url wasn't changed, we should keep the old url, but the form already populates the text field so it's safe to just use $credential_url.
        
        if (!empty($title) && !empty($issuer) && !empty($date_obtained)) {
            $stmt = $pdo->prepare("UPDATE certifications SET title = ?, issuer = ?, date_obtained = ?, credential_id = ?, credential_url = ? WHERE id = ?");
            if ($stmt->execute([$title, $issuer, $date_obtained, $credential_id, $credential_url, $edit_id])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Certification updated successfully.</div>";
            } else {
                 $message = "<div class='alert alert-danger'>Error updating certification.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Title, Issuer, and Date are required.</div>";
        }
    }
}

// Check Edit Mode Setup Request
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM certifications WHERE id = ?");
    $stmt->execute([$edit_id]);
    $data = $stmt->fetch();
    if ($data) {
        $edit_data = $data;
    } else {
        $edit_mode = false;
    }
}

// Fetch all certifications
$stmt = $pdo->query("SELECT * FROM certifications ORDER BY date_obtained DESC");
$certifications = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Manage Certifications</h1>
</div>

<?php if ($message) echo $message; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Form -->
    <div class="data-card" style="flex: 1; min-width: 300px; height: fit-content;">
        <h2><?php echo $edit_mode ? 'Update Certification' : 'Add Certification'; ?></h2>
        <form action="certifications.php" method="POST" enctype="multipart/form-data">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="title">Certification Title *</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. AWS Certified Cloud Practitioner" value="<?php echo htmlspecialchars($edit_data['title']); ?>">
            </div>
            <div class="form-group">
                <label for="issuer">Issuing Organization *</label>
                <input type="text" id="issuer" name="issuer" class="form-control" required placeholder="e.g. Amazon Web Services" value="<?php echo htmlspecialchars($edit_data['issuer']); ?>">
            </div>
            <div class="form-group">
                <label for="date_obtained">Date Obtained *</label>
                <input type="date" id="date_obtained" name="date_obtained" class="form-control" required value="<?php echo htmlspecialchars($edit_data['date_obtained']); ?>">
            </div>
            <div class="form-group">
                <label for="credential_id">Credential ID</label>
                <input type="text" id="credential_id" name="credential_id" class="form-control" placeholder="Certificate Number" value="<?php echo htmlspecialchars($edit_data['credential_id'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="credential_url">Credential URL (Link)</label>
                <input type="text" id="credential_url" name="credential_url" class="form-control" placeholder="https://verify.com/1234" value="<?php echo htmlspecialchars($edit_data['credential_url'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="cert_file">OR Upload Certificate File</label>
                <input type="file" id="cert_file" name="cert_file" class="form-control" accept="image/*,application/pdf">
                <?php if ($edit_mode && $edit_data['credential_url'] && strpos($edit_data['credential_url'], 'uploads/') !== false): ?>
                    <small style="color:var(--text-muted); display:block; margin-top:0.25rem;">Current file: <?php echo basename($edit_data['credential_url']); ?>. Upload a new file to replace it.</small>
                <?php endif; ?>
            </div>
            <?php if ($edit_mode): ?>
                <button type="submit" name="update_cert" class="btn btn-primary" style="background:var(--success);">Update Certification <i class="ph ph-check"></i></button>
                <a href="certifications.php" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_cert" class="btn btn-primary">Add Certification <i class="ph ph-plus"></i></button>
            <?php endif; ?>
        </form>
    </div>

    <!-- Certifications List -->
    <div class="data-card" style="flex: 2; min-width: 300px;">
        <h2>Existing Certifications</h2>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Issuer</th>
                        <th>Date</th>
                        <th>Credential</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($certifications)): ?>
                        <?php foreach ($certifications as $cert): ?>
                            <tr>
                                <td><div style="font-weight: 600;"><?php echo htmlspecialchars($cert['title']); ?></div></td>
                                <td><?php echo htmlspecialchars($cert['issuer']); ?></td>
                                <td style="font-size:0.875rem;">
                                    <?php echo class_exists('DateTime') ? (new DateTime($cert['date_obtained']))->format('M Y') : $cert['date_obtained']; ?>
                                </td>
                                <td>
                                    <?php if($cert['credential_url']): ?>
                                        <a href="../<?php echo ltrim(htmlspecialchars($cert['credential_url']), '/'); ?>" target="_blank" style="color:var(--primary); font-size:1.2rem;"><i class="ph ph-link"></i></a>
                                    <?php elseif($cert['credential_id']): ?>
                                        <span style="font-size:0.875rem; color:var(--text-muted);">ID: <?php echo htmlspecialchars($cert['credential_id']); ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="certifications.php?edit=<?php echo $cert['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                    <a href="certifications.php?delete=<?php echo $cert['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Delete this certification?');">
                                        <i class="ph ph-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">No certifications added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
