-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 27 avr. 2026 à 15:48
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `portfolio_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `academic`
--

CREATE TABLE `academic` (
  `id` int(11) NOT NULL,
  `degree` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `academic_background`
--

CREATE TABLE `academic_background` (
  `id` int(11) NOT NULL,
  `degree` varchar(200) NOT NULL,
  `institution` varchar(200) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `academic_background`
--

INSERT INTO `academic_background` (`id`, `degree`, `institution`, `start_date`, `end_date`, `description`, `created_at`) VALUES
(1, 'Licence en Génie Informatique', 'École Nationale des Sciences de l’Ingénieur (ENSI), Tanger.', '2025-01-01', '2026-12-31', '', '2026-04-11 05:28:45'),
(2, 'Diplôme de Technicien Spécialisé en Développement Informatique', 'Institut Spécialisé de Technologie Appliquée NTIC, Béni Mellal.', '2019-01-09', '2021-01-06', '', '2026-04-11 05:28:45'),
(3, 'Licence en Chariaa et Droit', 'Université Ibn Zohr, Aït Melloul.', '2015-01-09', '2018-06-01', '', '2026-04-11 05:28:45'),
(4, 'Diplôme en Autogestion et Gestion des Institutions', 'Centre Resala pour le Développement des Capacités, Agadir.', '2016-01-01', '2017-12-31', '', '2026-04-11 05:28:45'),
(5, 'Baccalauréat – Sciences de la Vie et de la Terre (SVT)', 'Lycée Qualifiant Ezarktouni, Tanant – Azilal.', '2014-01-01', '2015-12-31', '', '2026-04-11 05:28:45');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `color` varchar(7) DEFAULT '#667eea',
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `color`, `icon`, `created_at`) VALUES
(1, 'Web Development', 'web-development', '#667eea', '🌐', '2026-02-13 15:00:00'),
(2, 'Mobile Apps', 'mobile-apps', '#f093fb', '📱', '2026-02-13 15:00:00'),
(3, 'E-commerce', 'ecommerce', '#4facfe', '🛒', '2026-02-13 15:00:00'),
(4, 'Data Visualization', 'data-visualization', '#43e97b', '📊', '2026-02-13 15:00:00'),
(5, 'UI/UX Design', 'ui-ux-design', '#fa709a', '🎨', '2026-02-13 15:00:00'),
(6, 'Backend', 'backend', '#30cfd0', '⚙️', '2026-02-13 15:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `certifications`
--

CREATE TABLE `certifications` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `issuer` varchar(200) NOT NULL,
  `date_obtained` date NOT NULL,
  `credential_id` varchar(200) DEFAULT NULL,
  `credential_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `certifications`
--

INSERT INTO `certifications` (`id`, `title`, `issuer`, `date_obtained`, `credential_id`, `credential_url`, `created_at`) VALUES
(1, 'Attestation de formation FJIJ – Finding a Job Is a Job', 'Fondation Marocaine de l’Éducation pour l’Emploi (FMEE),', '2021-09-16', '', '', '2026-04-11 05:28:45'),
(2, 'Certificaten of Master Java Development', 'Shiyar Academy – Online School', '2021-05-16', '', 'uploads/certifications/1776201809_1628345656805.png', '2026-04-11 05:28:45'),
(3, 'Certificaten of Master SQL - MySQL', 'Shiyar Academy – Online School', '2021-03-02', '', 'uploads/certifications/1776201930_1628345685586.png', '2026-04-11 05:28:45'),
(8, 'Certificaten of Master PHP web development', 'Shiyar Academy – Online School', '2021-02-26', '', 'uploads/certifications/1776201474_1628345670802.png', '2026-04-14 21:17:54'),
(9, 'Certificaten of Master HTML', 'Shiyar Academy – Online School', '2020-05-12', '', 'uploads/certifications/1776202827_diploma-HTMLCoderShiyar_page-0001.jpg', '2026-04-14 21:19:53'),
(10, 'Certificaten of Master CS', 'Shiyar Academy – Online School', '2021-02-16', '', 'uploads/certifications/1776201685_1628345636556.png', '2026-04-14 21:21:25'),
(11, 'Apprenez à créer votre site web avec HTML5 et CSS3', 'OpenClassrooms', '2020-12-14', '', 'uploads/certifications/1776204118_Créez votre site web avec HTML5 et CSS3.pdf', '2026-04-14 21:43:45'),
(12, 'Retrieve Data Using SQ', 'OpenClassrooms', '2020-12-17', '', 'uploads/certifications/1776204219_Retrieve Data Using SQL.pdf', '2026-04-14 21:46:11'),
(13, 'Apprenez à programmer avec JavaScript', 'OpenClassrooms', '2020-12-20', '', 'uploads/certifications/1776204274_Apprenez à programmer avec JavaScript.pdf', '2026-04-14 21:48:27'),
(14, 'Écrivez du JavaScript pour le web', 'OpenClassrooms', '2020-12-23', '', 'uploads/certifications/1776204298_Écrivez du JavaScript pour le web.pdf', '2026-04-14 21:50:21'),
(15, 'Concevez votre site web avec PHP et MySQ', 'OpenClassrooms', '2021-02-16', '', 'uploads/certifications/1776204328_Concevez votre site web avec PHP et MySQL.pdf', '2026-04-14 21:54:33'),
(16, 'Programmez en orienté objet en PHP', 'OpenClassrooms', '2021-02-22', '', 'uploads/certifications/1776204518_Programmez en orienté objet en PHP.pdf', '2026-04-14 22:08:38'),
(17, 'Adoptez une architecture MVC en PHP', 'OpenClassrooms', '2021-07-11', '', 'uploads/certifications/1776204822_Adoptez une architecture MVC en PHP.pdf', '2026-04-14 22:13:42'),
(19, 'الرخصة الدولية لقيادة الحاسوب - المهارات الأساسية International Computer Driving License - Base', 'EDRAAK', '2020-12-29', '', 'uploads/certifications/1776205414_الرخصة الدولية لقيادة الحاسوب_page-0001.jpg', '2026-04-14 22:23:34'),
(20, 'Certificat de fin formatio the comlete Flutter Development Guide', 'UDEMY', '2021-10-08', '', 'uploads/certifications/1776208396_1643137930622.jpeg', '2026-04-14 22:30:41'),
(21, 'Edraak-Certificate ICDL-Base', 'Edraak', '2020-12-26', '', 'uploads/certifications/1776209199_Edraak-Certificate-1_page-0001.jpg', '2026-04-14 23:26:39'),
(22, 'Certificate EXCEL', 'Edraak', '2020-12-29', '', 'uploads/certifications/1776209335_Edraak-Certificate-3_page-0001.jpg', '2026-04-14 23:28:55'),
(23, 'Certificate Outlook', 'Edraak', '2020-12-29', '', 'uploads/certifications/1776209427_Edraak-Certificate4_page-0001.jpg', '2026-04-14 23:30:27'),
(24, 'Certificate Word', 'Edraak', '2020-12-29', '', 'uploads/certifications/1776209504_Edraak-Certificate -2_page-0001.jpg', '2026-04-14 23:31:44');

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`) VALUES
(16, 'sxxrachidtounsy1@gmail.com', 'sxxrachidtounsy1@gmail.com', 'sxxrachidtounsy1@gmail.com', 'sxxrachidtounsy1@gmail.com', 0, '2026-04-14 22:41:20');

-- --------------------------------------------------------

--
-- Structure de la table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `status` enum('new','read','replied','archived') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `experiences`
--

CREATE TABLE `experiences` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `company` varchar(200) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `experiences`
--

INSERT INTO `experiences` (`id`, `title`, `company`, `start_date`, `end_date`, `description`, `created_at`) VALUES
(1, 'Agent Mailer', 'Chez Cloud Marketing Hub (Tanger)', '2022-01-22', '2026-04-07', 'Participation à des missions liées au numérique : campagnes emailing, développement d’outils digitaux, automatisation, support technique et accompagnement de la transformation digitale.', '2026-04-11 05:28:45'),
(2, 'Stage Libre', 'US2I (Univers Systèmes d’Information et Informatique) – BENI MELLAL.', '2021-05-07', '2021-09-30', 'Développement d’un site spécialisé en linguistique.', '2026-04-11 05:28:45'),
(3, 'Stage PFE : Developpeur web', 'DECTANOVA – BENI MELLAL', '2021-02-15', '2021-03-31', 'Développement d’une application pour présenter les produits des coopératives\r\naffiliées à Dectanova BM-Shop’ (HTML-CSS3-BOOTSTRAP- JAVASCRIPT-PHP).\r\nDECTANOVA – BENI MELLAL', '2026-04-11 05:28:45');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'g', 'hemanrolfson@gmail.co', 'g', '2026-04-10 22:54:23');

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `technologies` varchar(500) NOT NULL,
  `project_url` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `image`, `technologies`, `project_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'WMN Platform', 'Plateforme web de gestion et de cr├®ation de campagnes d\'email marketing.', 'uploads/projects/1775886538_Digital Marketing .png', 'HTML, CSS3, JAVASCRIPT, PHP', 'https://wmn.free.nf/', 'active', '2026-04-11 05:28:45', '2026-04-11 05:48:58'),
(2, 'Send Master-APP SERVICES', 'Application web regroupant plus de 50 outils pour optimiser le temps et am├®liorer la performance des t├óches quotidiennes.', 'uploads/projects/1775888460_Send Master-APP SERVICES.png', 'React.js', 'https://appservices-31e29.web.app/', 'active', '2026-04-11 05:28:45', '2026-04-11 06:21:00'),
(3, 'Hijabi', 'Hijabi\r\nSite web dédié à la vente de vêtements et d’accessoires pour femmes.', 'uploads/projects/1775888633_hijabi.png', 'HTML, CSS3, BOOTSTRAP, JAVASCRIPT, PHP, SQL', 'https://youtu.be/E5e3MAYmuCA', 'active', '2026-04-11 05:28:45', '2026-04-11 06:23:53'),
(5, 'Application mobile All Courses', 'D├®veloppement d\'une application Android d├®di├®e ├á l\'apprentissage du d├®veloppement informatique.', NULL, 'Java, Android Studio', NULL, 'active', '2026-04-11 05:28:45', '2026-04-11 05:28:45');

-- --------------------------------------------------------

--
-- Structure de la table `project_categories`
--

CREATE TABLE `project_categories` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `proficiency` int(11) NOT NULL COMMENT 'Percentage 0-100',
  `icon_class` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `skills`
--

INSERT INTO `skills` (`id`, `name`, `proficiency`, `icon_class`, `created_at`) VALUES
(1, 'HTML5 & CSS3', 95, 'ph ph-file-html', '2026-04-11 05:28:45'),
(2, 'JavaScript & jQuery', 90, 'ph ph-file-code', '2026-04-11 05:28:45'),
(3, 'PHP & MySQL', 90, 'ph ph-database', '2026-04-11 05:28:45'),
(4, 'React.js', 75, 'ph ph-atom', '2026-04-11 05:28:45'),
(5, 'Flutter & Dart', 50, 'ph ph-device-mobile', '2026-04-11 05:28:45'),
(6, 'Java, C, C++, C#', 50, 'ph ph-terminal-window', '2026-04-11 05:28:45'),
(7, 'Python', 65, 'ph ph-code', '2026-04-11 05:28:45');

-- --------------------------------------------------------

--
-- Structure de la table `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `platform` varchar(100) NOT NULL,
  `url` varchar(500) NOT NULL,
  `icon_class` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `social_links`
--

INSERT INTO `social_links` (`id`, `platform`, `url`, `icon_class`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'LinkedIn', 'https://www.linkedin.com/in/rachid-tounsy-b19023203/', 'ph-fill ph-linkedin-logo', 1, 1, '2026-04-14 22:53:44'),
(2, 'YouTube', 'https://www.youtube.com/@rachidtounsy4787/', 'ph-fill ph-youtube-logo', 2, 1, '2026-04-14 22:53:44'),
(3, 'GitHub', 'https://github.com/Rachidtounsy', 'ph-fill ph-github-logo', 3, 1, '2026-04-14 22:53:44'),
(4, 'Facebook', 'https://web.facebook.com/TounsyRachid', 'ph-fill ph-facebook-logo', 4, 1, '2026-04-14 22:53:44'),
(5, 'Instagram', 'https://www.instagram.com/tounsyrachid', 'ph-fill ph-instagram-logo', 5, 1, '2026-04-14 22:53:44'),
(6, 'Twitter/X', 'https://x.com/waPhzHYG2ojrf8v', 'ph-fill ph-twitter-logo', 6, 1, '2026-04-14 22:53:44');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$1rSJFtYi.XIxCkisYW9Yb.7FlZuokseO9d.1.PQaoiv/nei6UZ0Wu', '2026-04-10 22:49:51');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `academic`
--
ALTER TABLE `academic`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `academic_background`
--
ALTER TABLE `academic_background`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_academic_start_date` (`start_date`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_categories_slug` (`slug`);

--
-- Index pour la table `certifications`
--
ALTER TABLE `certifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_certifications_date` (`date_obtained`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contacts_created_at` (`created_at`);

--
-- Index pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Index pour la table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_projects_status` (`status`);

--
-- Index pour la table `project_categories`
--
ALTER TABLE `project_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_project_id` (`project_id`),
  ADD KEY `idx_category_id` (`category_id`);

--
-- Index pour la table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `academic`
--
ALTER TABLE `academic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `academic_background`
--
ALTER TABLE `academic_background`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `certifications`
--
ALTER TABLE `certifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `project_categories`
--
ALTER TABLE `project_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `project_categories`
--
ALTER TABLE `project_categories`
  ADD CONSTRAINT `fk_project_categories_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_project_categories_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
