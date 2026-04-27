SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `portfolio_db`.`experiences` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(200) NOT NULL,
    `company` varchar(200) NOT NULL,
    `start_date` date NOT NULL,
    `end_date` date DEFAULT NULL,
    `description` text,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
);

TRUNCATE TABLE `portfolio_db`.`skills`;
INSERT INTO `portfolio_db`.`skills` (`name`, `proficiency`, `icon_class`) VALUES 
('HTML5 & CSS3', 95, 'ph ph-file-html'),
('JavaScript & jQuery', 90, 'ph ph-file-code'),
('PHP & MySQL', 90, 'ph ph-database'),
('React.js', 75, 'ph ph-atom'),
('Flutter & Dart', 70, 'ph ph-device-mobile'),
('Java, C, C++, C#', 70, 'ph ph-terminal-window'),
('Python', 65, 'ph ph-code');

TRUNCATE TABLE `portfolio_db`.`academic_background`;
INSERT INTO `portfolio_db`.`academic_background` (`degree`, `institution`, `start_date`, `end_date`, `description`) VALUES 
('Licence en Génie Informatique', 'École Nationale des Sciences de l\'Ingénieur (ENSI), Tanger.', '2025-01-01', '2026-12-31', NULL),
('Diplôme de Technicien Spécialisé en Développement Informatique', 'Institut Spécialisé de Technologie Appliquée NTIC, Béni Mellal.', '2019-01-01', '2021-12-31', NULL),
('Licence en Chariaa et Droit', 'Université Ibn Zohr, Aït Melloul.', '2015-01-01', '2018-12-31', NULL),
('Diplôme en Autogestion et Gestion des Institutions', 'Centre Resala pour le Développement des Capacités, Agadir.', '2016-01-01', '2017-12-31', NULL),
('Baccalauréat – Sciences de la Vie et de la Terre (SVT)', 'Lycée Qualifiant Ezarktouni, Tanant – Azilal.', '2014-01-01', '2015-12-31', NULL);

TRUNCATE TABLE `portfolio_db`.`certifications`;
INSERT INTO `portfolio_db`.`certifications` (`title`, `issuer`, `date_obtained`) VALUES 
('Attestation de formation FJIJ – Finding a Job Is a Job', 'Fondation Marocaine de l\'Éducation pour l\'Emploi (FMEE), Béni Mellal', '2021-09-16'),
('Master Java Tutorial', 'Shiyar Academy – Online School', '2020-05-16'),
('SQL & MySQL Tutorial', 'Shiyar Academy – Online School', '2020-03-02'),
('Master PHP Tutorial', 'Shiyar Academy – Online School', '2021-02-26'),
('International Computer Driving License (ICDL) – Base', 'Edraak', '2020-12-29'),
('Écrire du JavaScript pour le Web', 'OpenClassrooms', '2020-12-23'),
('Retrieve Data Using SQL', 'OpenClassrooms', '2020-12-17');

TRUNCATE TABLE `portfolio_db`.`project_categories`;
TRUNCATE TABLE `portfolio_db`.`projects`;
INSERT INTO `portfolio_db`.`projects` (`title`, `description`, `technologies`, `status`, `project_url`) VALUES 
('WMN Platform', 'Plateforme web de gestion et de création de campagnes d\'email marketing.', 'HTML, CSS3, JAVASCRIPT, PHP', 'active', NULL),
('WMN2 APP SERVICES', 'Application web regroupant plus de 50 outils pour optimiser le temps et améliorer la performance des tâches quotidiennes.', 'React.js', 'active', NULL),
('Hijabi', 'Site e-commerce dédié à la vente de vêtements et d\'accessoires pour femmes.', 'HTML, CSS3, BOOTSTRAP, JAVASCRIPT, PHP, SQL', 'active', NULL),
('Portfolio', 'Nous y présentons nos projets ainsi que notre parcours académique et professionnel.', 'PHP, MySQL', 'active', 'https://rachidtounsy-aa46b.web.app/'),
('Application mobile All Courses', 'Développement d\'une application Android dédiée à l\'apprentissage du développement informatique.', 'Java, Android Studio', 'active', NULL);

TRUNCATE TABLE `portfolio_db`.`experiences`;
INSERT INTO `portfolio_db`.`experiences` (`title`, `company`, `start_date`, `end_date`, `description`) VALUES 
('Agent Mailer', 'Cloud Marketing Hub (Tanger)', '2022-01-01', '2026-04-07', 'Participation à des missions liées au numérique : campagnes emailing, développement d\'outils digitaux, automatisation, support technique et accompagnement de la transformation digitale.'),
('Stage Libre : Développement d\'un site web', 'US2I - Univers Systèmes d\'Information et Informatique (Béni Mellal)', '2021-10-01', '2021-11-30', 'Développement d\'un site spécialisé en linguistique.'),
('Stage PFE : Développeur web', 'DECTANOVA (Béni Mellal)', '2021-02-15', '2021-03-31', 'Développement d\'une application pour présenter les produits des coopératives affiliées à Dectanova BM-Shop (HTML-CSS3-BOOTSTRAP- JAVASCRIPT-PHP).');

SET FOREIGN_KEY_CHECKS = 1;
