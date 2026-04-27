<?php
require_once 'config/db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(100) NOT NULL,
    url VARCHAR(500) NOT NULL,
    icon_class VARCHAR(100) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$existing = $pdo->query('SELECT COUNT(*) FROM social_links')->fetchColumn();
if ($existing == 0) {
    $stmt = $pdo->prepare('INSERT INTO social_links (platform, url, icon_class, sort_order) VALUES (?, ?, ?, ?)');
    $socials = [
        ['LinkedIn',   'https://www.linkedin.com/in/rachid-tounsy-b19023203/', 'ph-fill ph-linkedin-logo',  1],
        ['YouTube',    'https://www.youtube.com/@rachidtounsy4787/',            'ph-fill ph-youtube-logo',   2],
        ['GitHub',     'https://github.com/Rachidtounsy',                       'ph-fill ph-github-logo',    3],
        ['Facebook',   'https://web.facebook.com/TounsyRachid',                 'ph-fill ph-facebook-logo',  4],
        ['Instagram',  'https://www.instagram.com/tounsyrachid',                'ph-fill ph-instagram-logo', 5],
        ['Twitter/X',  'https://x.com/waPhzHYG2ojrf8v',                         'ph-fill ph-twitter-logo',   6],
    ];
    foreach ($socials as $s) $stmt->execute($s);
    echo '<p style="color:green;font-family:sans-serif;">✅ Table created and seeded with ' . count($socials) . ' social links.</p>';
} else {
    echo '<p style="color:orange;font-family:sans-serif;">ℹ️ Table already exists with ' . $existing . ' records. No changes made.</p>';
}
echo '<p style="font-family:sans-serif;">You can now <a href="admin/socials.php">delete this file</a> and visit the admin panel.</p>';
