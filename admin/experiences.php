<?php
require_once 'includes/auth.php';

$message = '';
$edit_mode = false;
$edit_id = 0;
$edit_data = ['title' => '', 'company' => '', 'start_date' => '', 'end_date' => '', 'description' => ''];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM experiences WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Record deleted successfully.</div>";
    }
}

// Handle Form Submission (Add / Update)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $start_date = trim($_POST['start_date'] ?? '');
    $end_date = !empty($_POST['end_date']) ? trim($_POST['end_date']) : null;
    $description = trim($_POST['description'] ?? '');

    if (isset($_POST['add_experience'])) {
        if (!empty($title) && !empty($company) && !empty($start_date)) {
            $stmt = $pdo->prepare("INSERT INTO experiences (title, company, start_date, end_date, description) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $company, $start_date, $end_date, $description])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Record added successfully.</div>";
            } else {
                 $message = "<div class='alert alert-danger'>Error adding record.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Degree, Institution, and Start Date are required.</div>";
        }
    } elseif (isset($_POST['update_experience'])) {
        $edit_id = (int)$_POST['id'];
        if (!empty($title) && !empty($company) && !empty($start_date)) {
            $stmt = $pdo->prepare("UPDATE experiences SET title = ?, company = ?, start_date = ?, end_date = ?, description = ? WHERE id = ?");
            if ($stmt->execute([$title, $company, $start_date, $end_date, $description, $edit_id])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Record updated successfully.</div>";
            } else {
                 $message = "<div class='alert alert-danger'>Error updating record.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Degree, Institution, and Start Date are required.</div>";
        }
    }
}

// Check Edit Mode Setup Request
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM experiences WHERE id = ?");
    $stmt->execute([$edit_id]);
    $data = $stmt->fetch();
    if ($data) {
        $edit_data = $data;
    } else {
        $edit_mode = false;
    }
}

// Fetch all academic records
$stmt = $pdo->query("SELECT * FROM experiences ORDER BY start_date DESC");
$experiences = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Manage Experiences</h1>
</div>

<?php if ($message) echo $message; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Form -->
    <div class="data-card" style="flex: 1; min-width: 300px; height: fit-content;">
        <h2><?php echo $edit_mode ? 'Update Experience' : 'Add New Experience'; ?></h2>
        <form action="experiences.php" method="POST">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="title">Job Title *</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. Master in Software Eng." value="<?php echo htmlspecialchars($edit_data['title']); ?>">
            </div>
            <div class="form-group">
                <label for="company">Company *</label>
                <input type="text" id="company" name="company" class="form-control" required placeholder="University or School Name" value="<?php echo htmlspecialchars($edit_data['company']); ?>">
            </div>
            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label for="start_date">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" required value="<?php echo htmlspecialchars($edit_data['start_date']); ?>">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" value="<?php echo $edit_data['end_date'] ? htmlspecialchars($edit_data['end_date']) : ''; ?>">
                    <small style="color:var(--text-muted); display:block; margin-top:0.25rem;">Leave empty if currently enrolled.</small>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Description (Optional)</label>
                <textarea id="description" name="description" class="form-control" rows="4" placeholder="Briefly describe what you studied..."><?php echo htmlspecialchars($edit_data['description']); ?></textarea>
            </div>
            <?php if ($edit_mode): ?>
                <button type="submit" name="update_experience" class="btn btn-primary" style="background:var(--success);">Update Record <i class="ph ph-check"></i></button>
                <a href="experiences.php" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_experience" class="btn btn-primary">Add Record <i class="ph ph-plus"></i></button>
            <?php endif; ?>
        </form>
    </div>

    <!-- Academic List -->
    <div class="data-card" style="flex: 2; min-width: 300px;">
        <h2>Existing Records</h2>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Details</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($experiences)): ?>
                        <?php foreach ($experiences as $exp): ?>
                            <tr>
                                <td style="white-space: nowrap; font-size: 0.9rem; color: var(--text-muted);">
                                    <?php 
                                        echo substr($exp['start_date'], 0, 4);
                                        echo ' - ';
                                        echo $exp['end_date'] ? substr($exp['end_date'], 0, 4) : 'Present';
                                    ?>
                                </td>
                                <td>
                                    <div style="font-weight: 600; font-size: 1.1rem; color: var(--primary); margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($exp['title']); ?>
                                    </div>
                                    <div style="margin-bottom: 0.5rem; color: var(--text-primary);">
                                        <i class="ph ph-buildings" style="margin-right: 0.25rem; color: var(--text-muted);"></i>
                                        <?php echo htmlspecialchars($exp['company']); ?>
                                    </div>
                                    <?php if ($exp['description']): ?>
                                        <div style="font-size: 0.85rem; color: var(--text-muted); max-width: 400px;">
                                            <?php echo htmlspecialchars($exp['description']); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="experiences.php?edit=<?php echo $exp['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                    <a href="experiences.php?delete=<?php echo $exp['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Are you sure you want to delete this record?');">
                                        <i class="ph ph-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted);">No academic records added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
