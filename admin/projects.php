<?php
require_once 'includes/auth.php';

$message = '';
$edit_mode = false;
$edit_id = 0;
$edit_data = ['title' => '', 'description' => '', 'technologies' => '', 'project_url' => '', 'status' => 'active', 'image' => ''];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Project deleted successfully.</div>";
    }
}

// Handle Add / Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $project_url = trim($_POST['project_url'] ?? '');
    $status = (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'inactive' : 'active';
    
    // Check if new image is uploaded
    $uploaded_image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/projects/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            $uploaded_image = 'uploads/projects/' . $fileName;
        }
    }

    if (isset($_POST['add_project'])) {
        $image = $uploaded_image ?? '';
        if (!empty($title) && !empty($description) && !empty($technologies)) {
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, image, technologies, project_url, status) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $description, $image, $technologies, $project_url, $status])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Project added successfully.</div>";
            } else {
                 $message = "<div class='alert alert-danger'>Error adding project.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Title, Description, and Technologies are required.</div>";
        }
    } 
    elseif (isset($_POST['update_project'])) {
        $edit_id = (int)$_POST['id'];
        
        // Fetch current image if we didn't upload a new one
        if (!$uploaded_image) {
            $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = ?");
            $stmt->execute([$edit_id]);
            $current_project = $stmt->fetch();
            $image = $current_project['image'] ?? '';
        } else {
            $image = $uploaded_image;
        }

        if (!empty($title) && !empty($description) && !empty($technologies)) {
            $stmt = $pdo->prepare("UPDATE projects SET title=?, description=?, image=?, technologies=?, project_url=?, status=? WHERE id=?");
            if ($stmt->execute([$title, $description, $image, $technologies, $project_url, $status, $edit_id])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Project updated successfully.</div>";
            } else {
                 $message = "<div class='alert alert-danger'>Error updating project.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Title, Description, and Technologies are required.</div>";
        }
    }
}

// Check Edit Mode Setup Request
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$edit_id]);
    $data = $stmt->fetch();
    if ($data) {
        $edit_data = $data;
    } else {
        $edit_mode = false;
    }
}

// Fetch all projects
$stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Manage Projects</h1>
</div>

<?php if ($message) echo $message; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Add/Update Form -->
    <div class="data-card" style="flex: 1; min-width: 300px; height: fit-content;">
        <h2><?php echo $edit_mode ? 'Update Project' : 'Add New Project'; ?></h2>
        <form action="projects.php" method="POST" enctype="multipart/form-data">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="title">Project Title *</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. E-Commerce App" value="<?php echo htmlspecialchars($edit_data['title']); ?>">
            </div>
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" class="form-control" rows="4" required placeholder="Describe the project..."><?php echo htmlspecialchars($edit_data['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="technologies">Technologies *</label>
                <input type="text" id="technologies" name="technologies" class="form-control" required placeholder="e.g. PHP, React, MySQL" value="<?php echo htmlspecialchars($edit_data['technologies']); ?>">
            </div>
            <div class="form-group">
                <label for="image">Project Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <?php if ($edit_mode && $edit_data['image']): ?>
                    <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 1rem;">
                        <img src="../<?php echo htmlspecialchars($edit_data['image']); ?>" alt="Current image" style="width: 50px; height: 50px; border-radius: 4px; object-fit: cover;">
                        <small style="color:var(--text-muted);">Current image. Upload to overwrite.</small>
                    </div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="project_url">Live Project URL</label>
                <input type="url" id="project_url" name="project_url" class="form-control" placeholder="https://myproject.com" value="<?php echo htmlspecialchars($edit_data['project_url']); ?>">
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="active" <?php echo $edit_data['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $edit_data['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <?php if ($edit_mode): ?>
                <button type="submit" name="update_project" class="btn btn-success">Update Project <i class="ph ph-check"></i></button>
                <a href="projects.php" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_project" class="btn btn-primary">Add Project <i class="ph ph-plus"></i></button>
            <?php endif; ?>
        </form>
    </div>

    <!-- Projects List -->
    <div class="data-card" style="flex: 2; min-width: 300px;">
        <h2>Existing Projects</h2>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Details</th>
                        <th>Tech Stack</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($projects)): ?>
                        <?php foreach ($projects as $project): ?>
                            <tr>
                                <td style="width: 100px;">
                                    <?php if ($project['image']): ?>
                                        <div style="width:80px; height:60px; border-radius:8px; background:url('../<?php echo str_replace(' ', '%20', htmlspecialchars($project['image'])); ?>') center/cover;"></div>
                                    <?php else: ?>
                                        <div style="width:80px; height:60px; border-radius:8px; background:var(--bg-dark); display:flex; align-items:center; justify-content:center; color:var(--text-muted);">No Img</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-weight: 600; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($project['title']); ?>
                                        <?php if($project['status'] === 'inactive'): ?>
                                            <span style="font-size:0.7rem; background:var(--danger); color:white; padding:2px 6px; border-radius:4px; margin-left:4px;">Inactive</span>
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted); max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                        <?php echo htmlspecialchars($project['description']); ?>
                                    </div>
                                    <div style="margin-top:0.5rem;">
                                        <?php if($project['project_url']): ?>
                                            <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" style="color:var(--primary); font-size:1.25rem;"><i class="ph ph-link"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size:0.8rem; color:var(--text-muted);"><?php echo htmlspecialchars($project['technologies']); ?></span>
                                </td>
                                <td>
                                    <a href="projects.php?edit=<?php echo $project['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                    <a href="projects.php?delete=<?php echo $project['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Are you sure you want to delete this project?');">
                                        <i class="ph ph-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted);">No projects added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
