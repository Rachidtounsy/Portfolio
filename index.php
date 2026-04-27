<?php
session_start();
// We use a try-catch around including the DB so the page still loads even if XAMPP/MySQL isn't fully set up yet.
$dbConnected = false;
try {
    require_once 'config/db.php';
    $dbConnected = true;
    
    // Fetch Skills
    $stmt = $pdo->query("SELECT * FROM skills ORDER BY proficiency DESC");
    $skills = $stmt->fetchAll();

    // Fetch Projects
    $stmt = $pdo->query("SELECT * FROM projects WHERE status='active' ORDER BY created_at DESC");
    $projects = $stmt->fetchAll();

    // Fetch Academic
    $stmt = $pdo->query("SELECT * FROM academic_background ORDER BY start_date DESC");
    $academics = $stmt->fetchAll();

    // Fetch Certifications
    $stmt = $pdo->query("SELECT * FROM certifications ORDER BY date_obtained DESC");
    $certifications = $stmt->fetchAll();

    // Fetch Experiences
    $stmt = $pdo->query("SELECT * FROM experiences ORDER BY start_date DESC");
    $experiences = $stmt->fetchAll();

    // Fetch Social Links from database
    $stmt = $pdo->query("SELECT * FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    $socialLinks = $stmt->fetchAll();

} catch (Exception $e) {
    // If database connection fails, fallback to empty arrays
    $skills = [];
    $projects = [];
    $academics = [];
    $certifications = [];
    $experiences = [];
    $socialLinks = [];
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    if ($dbConnected) {
        $name = htmlspecialchars($_POST['name'] ?? '');
        $email = htmlspecialchars($_POST['email'] ?? '');
        $subject = htmlspecialchars($_POST['subject'] ?? '');
        $message = htmlspecialchars($_POST['message'] ?? '');

        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $_SESSION['messageStatus'] = "<div class='success-msg'>Message sent successfully! I'll get back to you soon.</div>";
        } else {
            $_SESSION['messageStatus'] = "<div class='error-msg'>There was an error sending your message.</div>";
        }
    } else {
        $_SESSION['messageStatus'] = "<div class='error-msg'>Connection error. Please try again later.</div>";
    }
    // Redirect to the same page with fragment to prevent double submission
    header("Location: index.php#contact");
    exit;
}

// Get message status from session and clear it
$messageStatus = "";
if (isset($_SESSION['messageStatus'])) {
    $messageStatus = $_SESSION['messageStatus'];
    unset($_SESSION['messageStatus']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="My Professional Portfolio">
    <title>Creative Developer Portfolio</title>
    <!-- Modern Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Space+Grotesk:wght@400;700&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .timeline-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-top: 3rem;
        }
        @media(min-width: 768px) {
            .timeline-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        .timeline-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
            padding: 2rem;
            position: relative;
            transition: transform 0.3s ease;
        }
        .timeline-card:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.5);
        }
        .timeline-icon {
            position: absolute;
            top: -1.5rem;
            left: 2rem;
            width: 3rem;
            height: 3rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .timeline-date {
            color: var(--primary);
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            margin-top: 1rem;
        }
        .timeline-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }
        .timeline-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 1rem;
            font-weight: 300;
        }
        .cert-card {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 1rem;
            transition: all 0.3s ease;
        }
        .cert-card:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(10px);
        }
        .cert-icon {
            font-size: 2.5rem;
            color: var(--primary);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-content">
            <a href="index.php" class="logo">RACHID -<span>TOUNSY.</span></a>
            <ul class="nav-links">
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#resume">Resume</a></li>
                <li><a href="#contact" class="btn-primary-sm">Let's Talk</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero" id="home">
        <div class="hero-container" id="about">
            <div class="hero-content">
                <div class="profile-wrapper">
                    <img src="./rachidtounsy.png" class="avatar profile-img" alt="rachid TOUNSY">
                    <span class="verified-badge"><i class="ph-fill ph-check-circle"></i></span>
                </div>
                
                <h1 class="hero-title" style="font-size: 3.5rem; margin-top: 0; line-height: 1.1;">Full Stack Developer & <br><span class="gradient-text" style="font-size: 0.6em;">Digital Marketing </span></h1>
                
                <p class="hero-subtitle" style="margin-left: 0; font-size: 1rem; margin-top: 1rem;">Développeur Full Stack et spécialiste en marketing digital avec 4 ans d’expérience dans la création et l’optimisation de solutions d’email marketing. Rigoureux, autonome et orienté résultats, je contribue au développement d’outils performants et à l’automatisation des processus.</p>
                
                <div class="hero-socials" style="display: flex; gap: 1rem; margin-top: 1.5rem; justify-content: flex-start; flex-wrap: wrap;">
                    <?php if (!empty($socialLinks)): ?>
                        <?php foreach ($socialLinks as $social): ?>
                            <a href="<?php echo htmlspecialchars($social['url']); ?>" target="_blank"
                               title="<?php echo htmlspecialchars($social['platform']); ?>"
                               style="color: var(--text-secondary); font-size: 1.2rem;">
                                <i class="<?php echo htmlspecialchars($social['icon_class']); ?>"></i>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Fallback: shown if social_links table not yet created -->
                        <a href="https://www.linkedin.com/in/rachid-tounsy-b19023203/" target="_blank" style="color: var(--text-secondary); font-size: 1.2rem;"><i class="ph-fill ph-linkedin-logo"></i></a>
                        <a href="https://www.youtube.com/@rachidtounsy4787/" target="_blank" style="color: var(--text-secondary); font-size: 1.2rem;"><i class="ph-fill ph-youtube-logo"></i></a>
                        <a href="https://github.com/Rachidtounsy" target="_blank" style="color: var(--text-secondary); font-size: 1.2rem;"><i class="ph-fill ph-github-logo"></i></a>
                        <a href="https://web.facebook.com/TounsyRachid" target="_blank" style="color: var(--text-secondary); font-size: 1.2rem;"><i class="ph-fill ph-facebook-logo"></i></a>
                        <a href="https://www.instagram.com/tounsyrachid" target="_blank" style="color: var(--text-secondary); font-size: 1.2rem;"><i class="ph-fill ph-instagram-logo"></i></a>
                        <a href="https://x.com/waPhzHYG2ojrf8v" target="_blank" style="color: var(--text-secondary); font-size: 1.2rem;"><i class="ph-fill ph-twitter-logo"></i></a>
                    <?php endif; ?>
                </div>
                
                <div class="hero-cta" style="margin-top: 2.5rem; flex-wrap: wrap;">
                    <a href="#projects" class="btn-primary">View My Work <i class="ph ph-arrow-right"></i></a>
                    <a href="#contact" class="btn-secondary">Contact Me</a> 
                    <br>
                    <!-- CV Buttons -->
                    <a href="assets/docs/cv.pdf" target="_blank" class="btn-primary" style="background:var(--accent-2); box-shadow: 0 4px 15px rgba(168, 85, 247, 0.4);">Voir CV <i class="ph ph-eye"></i></a>
                    <a href="assets/docs/cv.pdf" download class="btn-secondary">Télécharger CV <i class="ph ph-download-simple"></i></a>
                </div>
            </div>
            
            
        </div>
            <?php if (!$dbConnected): ?>
                <div class="db-warning" style="margin-top:2rem; color:#ffb703;">
                    <i class="ph ph-warning-circle"></i> Note: Database not connected. Fallback content active.
                </div>
            <?php endif; ?>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
        </div>
    </header>


    <!-- Skills Section -->
    <section class="skills-section" id="skills">
        <div class="section-header">
            <h2>My <span class="gradient-text">Skills</span></h2>
            <p>Technologies and tools I work with.</p>
        </div>
        
        <div class="skills-grid">
            <?php if (!empty($skills)): ?>
                <?php foreach ($skills as $skill): ?>
                    <div class="skill-card">
                        <div class="skill-icon">
                            <i class="<?php echo $skill['icon_class'] ? htmlspecialchars($skill['icon_class']) : 'ph ph-code'; ?>"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($skill['name']); ?></h3>
                        <div class="progress-bar">
                            <div class="progress" style="width: <?php echo (int)$skill['proficiency']; ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; color:gray;">Skills will appear here once added in the admin panel.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="projects-section" id="projects">
        <div class="section-header">
            <h2>Featured <span class="gradient-text">Projects</span></h2>
            <p>Some of my recent work.</p>
        </div>

        <div class="projects-grid">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('<?php echo $project['image'] ? htmlspecialchars($project['image']) : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&q=80&w=600'; ?>')">
                            <div class="project-overlay">
                                <?php if($project['project_url']): ?>
                                    <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" class="icon-link"><i class="ph ph-link"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="project-info">
                            <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p><?php echo htmlspecialchars($project['description']); ?></p>
                            <?php if($project['technologies']): ?>
                                <div class="tech-badges">
                                    <?php 
                                    $techs = explode(',', $project['technologies']);
                                    foreach($techs as $tech): 
                                        $tech = trim($tech);
                                        if($tech):
                                    ?>
                                        <span class="tech-badge"><?php echo htmlspecialchars($tech); ?></span>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; color:gray; grid-column: 1/-1;">Projects will appear here once added in the admin panel.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Resume Section (Academic & Certifications) -->
    <section class="skills-section" id="resume" style="background-color: var(--bg-dark);">
        <div class="section-header">
            <h2>My <span class="gradient-text">Background</span></h2>
            <p>Education and Certifications.</p>
        </div>

        <div style="max-width: 1000px; margin: 0 auto; display: grid; gap: 4rem;">
            <!-- Experiences -->
            <div>
                <h3><i class="ph ph-briefcase" style="color:var(--primary); margin-right:0.5rem;"></i> Professional Experience</h3>
                <div class="timeline-grid">
                    <?php if(!empty($experiences)): ?>
                        <?php foreach($experiences as $exp): ?>
                            <div class="timeline-card">
                                <div class="timeline-icon"><i class="ph ph-briefcase"></i></div>
                                <div class="timeline-date">
                                    <?php 
                                        echo substr($exp['start_date'], 0, 4);
                                        echo ' - ';
                                        echo $exp['end_date'] ? substr($exp['end_date'], 0, 4) : 'Present';
                                    ?>
                                </div>
                                <h3><?php echo htmlspecialchars($exp['title']); ?></h3>
                                <div class="timeline-subtitle"><?php echo htmlspecialchars($exp['company']); ?></div>
                                <?php if($exp['description']): ?>
                                    <p style="color:var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($exp['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color:gray;">No work experiences found.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Academic -->
            <div>
                <h3><i class="ph ph-graduation-cap" style="color:var(--primary); margin-right:0.5rem;"></i> Academic Journey</h3>
                <div class="timeline-grid">
                    <?php if(!empty($academics)): ?>
                        <?php foreach($academics as $acad): ?>
                            <div class="timeline-card">
                                <div class="timeline-icon"><i class="ph ph-student"></i></div>
                                <div class="timeline-date">
                                    <?php 
                                        echo substr($acad['start_date'], 0, 4);
                                        echo ' - ';
                                        echo $acad['end_date'] ? substr($acad['end_date'], 0, 4) : 'Present';
                                    ?>
                                </div>
                                <h3><?php echo htmlspecialchars($acad['degree']); ?></h3>
                                <div class="timeline-subtitle"><?php echo htmlspecialchars($acad['institution']); ?></div>
                                <?php if($acad['description']): ?>
                                    <p style="color:var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($acad['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color:gray;">No academic records found.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Certifications -->
            <div>
                <h3><i class="ph ph-certificate" style="color:var(--primary); margin-right:0.5rem;"></i> Certifications</h3>
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top:2rem;">
                    <?php if(!empty($certifications)): ?>
                        <?php foreach($certifications as $cert): ?>
                            <div class="cert-card">
                                <i class="ph ph-medal cert-icon"></i>
                                <div>
                                    <h4 style="font-size:1.1rem; margin-bottom:0.25rem;"><?php echo htmlspecialchars($cert['title']); ?></h4>
                                    <p style="color:var(--text-muted); font-size:0.9rem;"><?php echo htmlspecialchars($cert['issuer']); ?> • <?php echo substr($cert['date_obtained'], 0, 4); ?></p>
                                    <?php if($cert['credential_url']): ?>
                                        <a href="<?php echo htmlspecialchars($cert['credential_url']); ?>" target="_blank" style="color:var(--primary); font-size:0.8rem; text-decoration:none; display:inline-block; margin-top:0.5rem;">View Credential <i class="ph ph-arrow-up-right"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                         <p style="color:gray;">No certifications found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="contact-container">
            <div class="contact-info">
                <h2>Let's work <br><span class="gradient-text">together</span></h2>
                <p>Have a project in mind or want to discuss opportunities? I'd love to hear from you!</p>
                <div class="contact-details">
                    <div class="detail-item">
                        <i class="ph ph-phone"></i>
                        <span>0610134497</span>
                    </div>
                    <div class="detail-item">
                        <i class="ph ph-envelope-simple"></i>
                        <span>Rachidtounsy1@gmail.com</span>
                    </div>
                    <div class="detail-item">
                        <i class="ph ph-map-pin"></i>
                        <span> Tanger</span>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper">
                <?php echo $messageStatus; ?>
                <form action="index.php#contact" method="POST" class="contact-form">
                    <div class="input-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required placeholder="John Doe">
                    </div>
                    <div class="input-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="john@example.com">
                    </div>
                    <div class="input-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required placeholder="Project Inquiry">
                    </div>
                    <div class="input-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Tell me about your project..."></textarea>
                    </div>
                    <button type="submit" name="submit_contact" class="btn-primary w-100">Send Message <i class="ph ph-paper-plane-right"></i></button>
                </form>
            </div>
        </div>
    </section>

    <!-- Quote Section (Moved to bottom) -->
    <section style="padding: 0 5%; margin-top: 4rem; margin-bottom: 2rem;">
        <div class="quote-container" style="margin: 0 auto;">
            <div class="quote-logo">
                <div class="rt-logo-mock">
                    <span class="rt-brace">}</span><span class="rt-r">R</span><span class="rt-t">T<i class="ph-fill ph-graduation-cap"></i></span>
                </div>
                <div class="rt-name">Rachid <span>Tounsy</span></div>
            </div>
            <div class="quote-content">
                <p>
                    <i class="ph-fill ph-quotes quote-icon"></i>
                    I don't care how long I stay in a certain place; what matters is that when I leave, I leave a good mark and a positive impression for those who come after me.
                    <i class="ph-fill ph-quotes quote-icon" style="transform: scaleX(-1); display:inline-block;"></i>
                </p>
                <cite>Rachid TOUNSY</cite>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Portfolio. Created by Rachid TOUNSY.</p>
            <div class="social-links">
                <?php if (!empty($socialLinks)): ?>
                    <?php foreach ($socialLinks as $social): ?>
                        <a href="<?php echo htmlspecialchars($social['url']); ?>" target="_blank"
                           title="<?php echo htmlspecialchars($social['platform']); ?>">
                            <i class="<?php echo htmlspecialchars($social['icon_class']); ?>"></i>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="https://www.linkedin.com/in/rachid-tounsy-b19023203/" target="_blank"><i class="ph ph-linkedin-logo"></i></a>
                    <a href="https://github.com/Rachidtounsy" target="_blank"><i class="ph ph-github-logo"></i></a>
                    <a href="https://x.com/waPhzHYG2ojrf8v" target="_blank"><i class="ph ph-twitter-logo"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </footer>


    <script src="assets/js/script.js"></script>
</body>
</html>
