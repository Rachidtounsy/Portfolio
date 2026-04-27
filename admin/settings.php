<?php
require_once 'includes/auth.php';

$message = '';

// Fetch current admin info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();

// Handle Username Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_username'])) {
    $new_username = trim($_POST['new_username'] ?? '');
    
    if (empty($new_username)) {
        $message = "<div class='alert alert-danger'>Username cannot be empty.</div>";
    } elseif (strlen($new_username) < 3) {
        $message = "<div class='alert alert-danger'>Username must be at least 3 characters.</div>";
    } else {
        // Check if username already taken by another user
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $check->execute([$new_username, $_SESSION['admin_id']]);
        if ($check->fetch()) {
            $message = "<div class='alert alert-danger'>This username is already taken.</div>";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
            if ($stmt->execute([$new_username, $_SESSION['admin_id']])) {
                $_SESSION['admin_username'] = $new_username;
                $admin['username'] = $new_username;
                $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Username updated successfully.</div>";
            }
        }
    }
}

// Handle Password Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_password'])) {
    $current_password  = $_POST['current_password'] ?? '';
    $new_password      = $_POST['new_password'] ?? '';
    $confirm_password  = $_POST['confirm_password'] ?? '';

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = "<div class='alert alert-danger'>All password fields are required.</div>";
    } elseif (!password_verify($current_password, $admin['password_hash'])) {
        $message = "<div class='alert alert-danger'>Current password is incorrect.</div>";
    } elseif (strlen($new_password) < 6) {
        $message = "<div class='alert alert-danger'>New password must be at least 6 characters.</div>";
    } elseif ($new_password !== $confirm_password) {
        $message = "<div class='alert alert-danger'>New passwords do not match.</div>";
    } else {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        if ($stmt->execute([$new_hash, $_SESSION['admin_id']])) {
            // Re-fetch admin data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $admin = $stmt->fetch();
            $message = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Password changed successfully.</div>";
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Account Settings</h1>
    <p style="color:var(--text-muted); margin-top:0.25rem;">Manage your admin credentials</p>
</div>

<?php if ($message) echo $message; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">

    <!-- Username Section -->
    <div class="data-card" style="flex: 1; min-width: 320px; height: fit-content;">
        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.5rem;">
            <div style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:rgba(99,102,241,0.1); display:flex; align-items:center; justify-content:center;">
                <i class="ph ph-user" style="font-size:1.25rem; color:var(--primary);"></i>
            </div>
            <h2 style="margin:0;">Change Username</h2>
        </div>

        <div style="background:rgba(99,102,241,0.05); border:1px solid rgba(99,102,241,0.15); border-radius:0.75rem; padding:1rem 1.25rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:0.75rem;">
            <i class="ph ph-identification-badge" style="font-size:1.25rem; color:var(--primary);"></i>
            <div>
                <span style="color:var(--text-muted); font-size:0.8rem; display:block;">Current username</span>
                <strong style="font-size:1.1rem;"><?php echo htmlspecialchars($admin['username']); ?></strong>
            </div>
        </div>

        <form action="settings.php" method="POST">
            <div class="form-group">
                <label for="new_username">New Username</label>
                <input type="text" id="new_username" name="new_username" class="form-control" required
                    placeholder="Enter new username" minlength="3"
                    value="<?php echo htmlspecialchars($admin['username']); ?>">
            </div>
            <button type="submit" name="update_username" class="btn btn-primary">
                <i class="ph ph-pencil-simple"></i> Update Username
            </button>
        </form>
    </div>

    <!-- Password Section -->
    <div class="data-card" style="flex: 1; min-width: 320px; height: fit-content;">
        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.5rem;">
            <div style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:rgba(239,68,68,0.1); display:flex; align-items:center; justify-content:center;">
                <i class="ph ph-lock-key" style="font-size:1.25rem; color:var(--danger);"></i>
            </div>
            <h2 style="margin:0;">Change Password</h2>
        </div>

        <form action="settings.php" method="POST">
            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <div style="position:relative;">
                    <input type="password" id="current_password" name="current_password" class="form-control" required
                        placeholder="Enter current password" style="padding-right:2.75rem;">
                    <button type="button" class="toggle-pw" data-target="current_password"
                        style="position:absolute; right:0.75rem; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:1.1rem;">
                        <i class="ph ph-eye"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label for="new_password">New Password * <small style="color:var(--text-muted);">(min. 6 characters)</small></label>
                <div style="position:relative;">
                    <input type="password" id="new_password" name="new_password" class="form-control" required
                        placeholder="Enter new password" minlength="6" style="padding-right:2.75rem;">
                    <button type="button" class="toggle-pw" data-target="new_password"
                        style="position:absolute; right:0.75rem; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:1.1rem;">
                        <i class="ph ph-eye"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password *</label>
                <div style="position:relative;">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required
                        placeholder="Re-enter new password" minlength="6" style="padding-right:2.75rem;">
                    <button type="button" class="toggle-pw" data-target="confirm_password"
                        style="position:absolute; right:0.75rem; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:1.1rem;">
                        <i class="ph ph-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" name="update_password" class="btn btn-danger" style="background:var(--danger); color:white;">
                <i class="ph ph-shield-check"></i> Change Password
            </button>
        </form>
    </div>

</div>

<script>
// Toggle password visibility
document.querySelectorAll('.toggle-pw').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'ph ph-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'ph ph-eye';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
