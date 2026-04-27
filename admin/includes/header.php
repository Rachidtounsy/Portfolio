<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@800&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="dashboard.php" class="sidebar-logo">Portfo<span>lio.</span> Admin</a>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="dashboard.php" id="nav-dashboard">
                    <i class="ph ph-squares-four"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="skills.php" id="nav-skills">
                    <i class="ph ph-lightning"></i> Skills
                </a>
            </li>
            <li class="nav-item">
                <a href="projects.php" id="nav-projects">
                    <i class="ph ph-folder-open"></i> Projects
                </a>
            </li>
            <li class="nav-item">
                <a href="academic.php" id="nav-academic">
                    <i class="ph ph-graduation-cap"></i> Academic
                </a>
            </li>
            <li class="nav-item">
                <a href="certifications.php" id="nav-certifications">
                    <i class="ph ph-certificate"></i> Certifications
                </a>
            </li>
            <li class="nav-item">
                <a href="experiences.php" id="nav-experiences">
                    <i class="ph ph-briefcase"></i> Experiences
                </a>
            </li>
            <li class="nav-item">
                <a href="cv_upload.php" id="nav-cv">
                    <i class="ph ph-file-pdf"></i> Manage CV
                </a>
            </li>
            <li class="nav-item">
                <a href="socials.php" id="nav-socials">
                    <i class="ph ph-share-network"></i> Social Links
                </a>
            </li>
            <li class="nav-item">
                <a href="settings.php" id="nav-settings">
                    <i class="ph ph-gear"></i> Settings
                </a>
            </li>
            <!-- push logout to bottom -->
            <li class="nav-item logout">
                <a href="logout.php">
                    <i class="ph ph-sign-out"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
