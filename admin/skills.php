<?php
require_once 'includes/auth.php';

$message = '';
$edit_mode = false;
$edit_id = 0;
$edit_data = ['name' => '', 'proficiency' => '', 'icon_class' => ''];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Skill deleted successfully.</div>";
    }
}

// Handle form submission (Add / Update)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $proficiency = (int)($_POST['proficiency'] ?? 0);
    $icon_class = trim($_POST['icon_class'] ?? '');
    
    if (isset($_POST['add_skill'])) {
        if (!empty($name) && $proficiency >= 0 && $proficiency <= 100) {
            $stmt = $pdo->prepare("INSERT INTO skills (name, proficiency, icon_class) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $proficiency, $icon_class])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Skill added successfully.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Invalid input. Ensure proficiency is 0-100.</div>";
        }
    } elseif (isset($_POST['update_skill'])) {
        $edit_id = (int)$_POST['id'];
        if (!empty($name) && $proficiency >= 0 && $proficiency <= 100) {
            $stmt = $pdo->prepare("UPDATE skills SET name = ?, proficiency = ?, icon_class = ? WHERE id = ?");
            if ($stmt->execute([$name, $proficiency, $icon_class, $edit_id])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Skill updated successfully.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Invalid input. Ensure proficiency is 0-100.</div>";
        }
    }
}

// Check Edit Mode Setup Request
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$edit_id]);
    $data = $stmt->fetch();
    if ($data) {
        $edit_data = $data;
    } else {
        $edit_mode = false;
    }
}

// Fetch all skills
$stmt = $pdo->query("SELECT * FROM skills ORDER BY proficiency DESC");
$skills = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Manage Skills</h1>
</div>

<?php if ($message) echo $message; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Form -->
    <div class="data-card" style="flex: 1; min-width: 300px; height: fit-content;">
        <h2><?php echo $edit_mode ? 'Update Skill' : 'Add New Skill'; ?></h2>
        <form action="skills.php" method="POST">
            <?php if($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="name">Skill Name</label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="e.g. React.js" value="<?php echo htmlspecialchars($edit_data['name']); ?>">
            </div>
            <div class="form-group">
                <label for="proficiency">Proficiency (0-100)</label>
                <input type="number" id="proficiency" name="proficiency" class="form-control" min="0" max="100" required placeholder="e.g. 85" value="<?php echo (int)$edit_data['proficiency']; ?>">
            </div>
            <div class="form-group">
                <label for="icon_class">Phosphor Icon Class (optional)</label>
                <input type="text" id="icon_class" name="icon_class" class="form-control" placeholder="e.g. ph ph-atom" value="<?php echo htmlspecialchars($edit_data['icon_class']); ?>">
                <small style="color:var(--text-muted); display:block; margin-top:0.5rem;">Find icons at <a href="https://phosphoricons.com/" target="_blank" style="color:var(--primary);">phosphoricons.com</a></small>
            </div>
            <?php if($edit_mode): ?>
                <button type="submit" name="update_skill" class="btn btn-success">Update Skill <i class="ph ph-check"></i></button>
                <a href="skills.php" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_skill" class="btn btn-primary">Add Skill <i class="ph ph-plus"></i></button>
            <?php endif; ?>
        </form>
    </div>

    <!-- Skills List -->
    <div class="data-card" style="flex: 2; min-width: 300px;">
        <h2>Existing Skills</h2>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Proficiency</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($skills)): ?>
                        <?php foreach ($skills as $skill): ?>
                            <tr>
                                <td>
                                    <?php if ($skill['icon_class']): ?>
                                        <i class="<?php echo htmlspecialchars($skill['icon_class']); ?>" style="font-size: 1.5rem; color:var(--primary);"></i>
                                    <?php else: ?>
                                        <i class="ph ph-code" style="font-size: 1.5rem; color:var(--text-muted);"></i>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($skill['name']); ?></td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.5rem; width:100px;">
                                        <div style="flex:1; height:6px; background:var(--bg-dark); border-radius:3px; overflow:hidden;">
                                            <div style="height:100%; background:var(--primary); width:<?php echo $skill['proficiency']; ?>%;"></div>
                                        </div>
                                        <span style="font-size:0.75rem; color:var(--text-muted);"><?php echo $skill['proficiency']; ?>%</span>
                                    </div>
                                </td>
                                <td>
                                    <a href="skills.php?edit=<?php echo $skill['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                    <a href="skills.php?delete=<?php echo $skill['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Are you sure you want to delete this skill?');">
                                        <i class="ph ph-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted);">No skills added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
