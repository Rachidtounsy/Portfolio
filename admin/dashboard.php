<?php
require_once 'includes/auth.php';

// Fetch stats
$skillsCount = $pdo->query("SELECT count(*) FROM skills")->fetchColumn();
$projectsCount = $pdo->query("SELECT count(*) FROM projects")->fetchColumn();
$academicCount = $pdo->query("SELECT count(*) FROM academic_background")->fetchColumn();
$certsCount = $pdo->query("SELECT count(*) FROM certifications")->fetchColumn();
$messagesCount = $pdo->query("SELECT count(*) FROM contacts")->fetchColumn();

$messageAlert = '';

// Handle Delete Message
if (isset($_GET['delete_msg'])) {
    $id = (int)$_GET['delete_msg'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
    if ($stmt->execute([$id])) {
        $messageAlert = "<div class='alert' style='background:rgba(16,185,129,0.1); color:var(--success); border:1px solid var(--success);'>Message deleted successfully.</div>";
    }
}

// Fetch latest messages from contacts
$stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
$messages = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Dashboard Overview</h1>
    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
</div>

<?php if ($messageAlert) echo $messageAlert; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="ph ph-lightning"></i>
        </div>
        <div class="stat-info">
            <h3>Total Skills</h3>
            <p><?php echo $skillsCount; ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="ph ph-folder-open"></i>
        </div>
        <div class="stat-info">
            <h3>Total Projects</h3>
            <p><?php echo $projectsCount; ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="ph ph-graduation-cap"></i>
        </div>
        <div class="stat-info">
            <h3>Academic Backgrounds</h3>
            <p><?php echo $academicCount; ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="ph ph-certificate"></i>
        </div>
        <div class="stat-info">
            <h3>Certifications</h3>
            <p><?php echo $certsCount; ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="ph ph-envelope-simple"></i>
        </div>
        <div class="stat-info">
            <h3>Total Contacts</h3>
            <p><?php echo $messagesCount; ?></p>
        </div>
    </div>
</div>

<div class="data-card">
    <h2>Recent Messages (Contacts)</h2>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td><?php echo date('M j, Y g:i A', strtotime($msg['created_at'])); ?></td>
                            <td>
                                <?php echo htmlspecialchars($msg['name']); ?>
                                <br><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" style="color:var(--primary); font-size:0.8rem;"><?php echo htmlspecialchars($msg['email']); ?></a>
                            </td>
                            <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                            <td style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?php echo htmlspecialchars($msg['message']); ?>
                            </td>
                            <td>
                                <a href="dashboard.php?delete_msg=<?php echo $msg['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Are you sure you want to delete this message?');">
                                    <i class="ph ph-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted);">No messages found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
