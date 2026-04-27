<?php
require_once 'includes/auth.php';

$message = '';
$edit_mode = false;
$edit_id = 0;
$edit_data = ['platform' => '', 'url' => '', 'icon_class' => '', 'sort_order' => 0, 'is_active' => 1];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM social_links WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "<div class='alert' style='background:rgba(239,68,68,0.1); color:var(--danger); border:1px solid var(--danger);'>Social link deleted.</div>";
    }
}

// Handle Toggle Active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare("UPDATE social_links SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    header("Location: socials.php");
    exit;
}

// Handle Add / Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $platform   = trim($_POST['platform'] ?? '');
    $url        = trim($_POST['url'] ?? '');
    $icon_class = trim($_POST['icon_class'] ?? '');
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $is_active  = isset($_POST['is_active']) ? 1 : 0;

    if (isset($_POST['add_social'])) {
        if (!empty($platform) && !empty($url) && !empty($icon_class)) {
            $stmt = $pdo->prepare("INSERT INTO social_links (platform, url, icon_class, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$platform, $url, $icon_class, $sort_order, $is_active])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Social link added successfully.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Platform, URL, and Icon Class are required.</div>";
        }
    } elseif (isset($_POST['update_social'])) {
        $edit_id = (int)$_POST['id'];
        if (!empty($platform) && !empty($url) && !empty($icon_class)) {
            $stmt = $pdo->prepare("UPDATE social_links SET platform=?, url=?, icon_class=?, sort_order=?, is_active=? WHERE id=?");
            if ($stmt->execute([$platform, $url, $icon_class, $sort_order, $is_active, $edit_id])) {
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Social link updated successfully.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Platform, URL, and Icon Class are required.</div>";
        }
    }
}

// Edit Mode
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id   = (int)$_GET['edit'];
    $stmt      = $pdo->prepare("SELECT * FROM social_links WHERE id = ?");
    $stmt->execute([$edit_id]);
    $data = $stmt->fetch();
    if ($data) {
        $edit_data = $data;
    } else {
        $edit_mode = false;
    }
}

// Fetch all
$socials = $pdo->query("SELECT * FROM social_links ORDER BY sort_order ASC, id ASC")->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Manage Social Links</h1>
</div>

<?php if ($message) echo $message; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">

    <!-- Form Panel -->
    <div class="data-card" style="flex: 1; min-width: 300px; height: fit-content;">
        <h2><?php echo $edit_mode ? 'Edit Social Link' : 'Add New Social Link'; ?></h2>
        <form action="socials.php" method="POST">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="platform">Platform Name *</label>
                <input type="text" id="platform" name="platform" class="form-control" required
                    placeholder="e.g. LinkedIn" value="<?php echo htmlspecialchars($edit_data['platform']); ?>">
            </div>

            <div class="form-group">
                <label for="url">Profile URL *</label>
                <input type="url" id="url" name="url" class="form-control" required
                    placeholder="https://linkedin.com/in/username" value="<?php echo htmlspecialchars($edit_data['url']); ?>">
            </div>

            <div class="form-group">
                <label for="icon_class">Icon Class (Phosphor Icon) *</label>
                <input type="text" id="icon_class" name="icon_class" class="form-control" required
                    placeholder="e.g. ph-fill ph-linkedin-logo" value="<?php echo htmlspecialchars($edit_data['icon_class']); ?>">
                <small style="color:var(--text-muted); display:block; margin-top:0.4rem;">
                    Find icons at <a href="https://phosphoricons.com/" target="_blank" style="color:var(--primary);">phosphoricons.com</a>
                    — use <code style="background:rgba(255,255,255,0.05); padding:2px 5px; border-radius:3px;">ph-fill ph-[name]-logo</code> format.
                </small>
                <?php if (!empty($edit_data['icon_class'])): ?>
                    <div style="margin-top:0.75rem; display:flex; align-items:center; gap:0.5rem; color:var(--text-muted); font-size:0.85rem;">
                        <span>Preview:</span>
                        <i class="<?php echo htmlspecialchars($edit_data['icon_class']); ?>" id="icon-preview" style="font-size:1.75rem; color:var(--primary);"></i>
                    </div>
                <?php else: ?>
                    <div style="margin-top:0.75rem; display:flex; align-items:center; gap:0.5rem; color:var(--text-muted); font-size:0.85rem;">
                        <span>Preview:</span>
                        <i id="icon-preview" style="font-size:1.75rem; color:var(--primary);"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="sort_order">Display Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                    placeholder="0" value="<?php echo (int)$edit_data['sort_order']; ?>">
                <small style="color:var(--text-muted); display:block; margin-top:0.25rem;">Lower numbers appear first.</small>
            </div>

            <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
                <input type="checkbox" id="is_active" name="is_active" style="width:18px; height:18px; cursor:pointer; accent-color:var(--primary);"
                    <?php echo $edit_data['is_active'] ? 'checked' : ''; ?>>
                <label for="is_active" style="margin-bottom:0; cursor:pointer;">Show this link publicly</label>
            </div>

            <div style="display:flex; gap:0.75rem; margin-top:1rem;">
                <?php if ($edit_mode): ?>
                    <button type="submit" name="update_social" class="btn btn-success">Update Link <i class="ph ph-check"></i></button>
                    <a href="socials.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_social" class="btn btn-primary">Add Link <i class="ph ph-plus"></i></button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Social Links List -->
    <div class="data-card" style="flex: 2; min-width: 300px;">
        <h2>Existing Social Links</h2>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Platform</th>
                        <th>URL</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($socials)): ?>
                        <?php foreach ($socials as $social): ?>
                            <tr>
                                <td>
                                    <i class="<?php echo htmlspecialchars($social['icon_class']); ?>"
                                       style="font-size:1.75rem; color:var(--primary);"></i>
                                </td>
                                <td style="font-weight:600;"><?php echo htmlspecialchars($social['platform']); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($social['url']); ?>" target="_blank"
                                       style="color:var(--primary); font-size:0.85rem; word-break:break-all; text-decoration:none; display:flex; align-items:center; gap:0.25rem; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                        <i class="ph ph-link"></i>
                                        <?php echo htmlspecialchars($social['url']); ?>
                                    </a>
                                </td>
                                <td style="text-align:center;">
                                    <span style="background:rgba(99,102,241,0.1); color:var(--primary); padding:2px 10px; border-radius:999px; font-size:0.875rem;">
                                        <?php echo (int)$social['sort_order']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="socials.php?toggle=<?php echo $social['id']; ?>"
                                       style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.8rem; padding:3px 10px; border-radius:999px; text-decoration:none;
                                              <?php echo $social['is_active']
                                                  ? 'background:rgba(16,185,129,0.12); color:var(--success);'
                                                  : 'background:rgba(239,68,68,0.12); color:var(--danger);'; ?>">
                                        <i class="ph ph-<?php echo $social['is_active'] ? 'check-circle' : 'x-circle'; ?>"></i>
                                        <?php echo $social['is_active'] ? 'Active' : 'Hidden'; ?>
                                    </a>
                                </td>
                                <td style="white-space:nowrap;">
                                    <a href="socials.php?edit=<?php echo $social['id']; ?>" class="btn btn-secondary" style="padding:0.5rem 1rem;">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                    <a href="socials.php?delete=<?php echo $social['id']; ?>" class="btn btn-danger" style="padding:0.5rem 1rem;"
                                       onclick="return confirm('Delete this social link?');">
                                        <i class="ph ph-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--text-muted);">No social links added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
// Live icon preview as you type
document.getElementById('icon_class').addEventListener('input', function () {
    const preview = document.getElementById('icon-preview');
    preview.className = this.value.trim();
    preview.style.fontSize = '1.75rem';
    preview.style.color = 'var(--primary)';
});
</script>

<?php include 'includes/footer.php'; ?>
