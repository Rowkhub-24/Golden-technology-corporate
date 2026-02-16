-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 20 juil. 2025 à 18:26
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `golden_digital_corporate`
--

-- --------------------------------------------------------

--
-- Structure de la table `academy_courses`
--

CREATE TABLE `academy_courses` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category` enum('IA','technologie','professionnel','incubateur') NOT NULL,
  `instructor` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `category` enum('actualite','technologie','formation','innovation') DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('nouveau','en_cours','traité','spam') DEFAULT 'nouveau'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `tech_service_id` int(11) DEFAULT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `project_date` date DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `startups`
--

CREATE TABLE `startups` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `founder` varchar(100) DEFAULT NULL,
  `launch_date` date DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `status` enum('en_incubation','gradué','abandonné') DEFAULT 'en_incubation'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tech_services`
--

CREATE TABLE `tech_services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `category` enum('Télécommunications','Intelligence Artificielle','Vidéo Surveillance','Marketing Digital','Sécurité','Consulting') NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tech_services`
--

INSERT INTO `tech_services` (`id`, `title`, `slug`, `icon`, `image_path`, `description`, `category`, `image`, `created_at`) VALUES
(1, 'Ingénierie Télécoms & Informatique', 'telecom-informatique', 'fas fa-network-wired', '/assets/images/services/telecom.svg', 'Solutions complètes en télécommunications et infrastructure informatique pour optimiser votre réseau.', 'Télécommunications', 'assets/images/services/telecom.svg', NOW()),
(2, 'Intelligence Artificielle (IA)', 'intelligence-artificielle', 'fas fa-brain', '/assets/images/services/ia.svg', 'L\'Intelligence Artificielle (IA) est une branche de l\'informatique qui vise à créer des systèmes capables de réaliser des tâches nécessitant normalement l\'intelligence humaine.', 'Intelligence Artificielle', 'assets/images/services/ia.svg', NOW()),
(3, 'Installation de Vidéo Surveillance', 'video-surveillance', 'fas fa-video', '/assets/images/services/surveillance.svg', 'Nous offrons une meilleure qualité de service pour assurer votre sécurité et celle de vos biens avec des systèmes de vidéosurveillance performants.', 'Vidéo Surveillance', 'assets/images/services/surveillance.svg', NOW()),
(4, 'Marketing Digital', 'marketing-digital', 'fas fa-bullhorn', '/assets/images/services/marketing.svg', 'Stratégies marketing innovantes pour augmenter votre visibilité en ligne et générer des leads qualifiés.', 'Marketing Digital', 'assets/images/services/marketing.svg', NOW()),
(5, 'Sécurité Informatique', 'securite-informatique', 'fas fa-shield-alt', '/assets/images/services/security.svg', 'Protection complète de vos données et infrastructure contre les menaces cybernétiques.', 'Sécurité', 'assets/images/services/security.svg', NOW()),
(6, 'Consulting IT', 'consulting-it', 'fas fa-comments', '/assets/images/services/consulting.svg', 'Accompagnement stratégique pour la transformation numérique de votre entreprise.', 'Consulting', 'assets/images/services/consulting.svg', NOW());

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','editor','subscriber') DEFAULT 'subscriber',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `role`, `created_at`) VALUES
(1, 'golden technology', '$2y$10$CruJRzX4/WFpavN19jIuD.VIncf8IN0rOBfWaBa2/2a/BB5iMIRg2', 'goldentechnology@gmail.com', 'golden technology', 'admin', '2025-07-16 20:04:54'),
(2, 'golden techn', '$2y$10$gvYKqupM.vHQkzNCehamu.r.vBDw.FgfaHCRoZOoAhutMQ1Mca1He', 'goldentechn@gmail.com', 'golden techn', 'subscriber', '2025-07-17 08:03:28'),
(3, 'golden', '$2y$10$4KV6ZXkyUNSsSOmqOP/Ob.JClYcWz2kismu/lo/06pDQ8I3z90/cW', 'golden@gmail.com', 'golden', 'subscriber', '2025-07-17 08:14:08');

-- --------------------------------------------------------

--
-- Structure de la table `webtv_content`
--

CREATE TABLE `webtv_content` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `category` enum('nouveau','interview','tutoriel','marketing') NOT NULL,
  `publish_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `academy_courses`
--
ALTER TABLE `academy_courses`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `tech_service_id` (`tech_service_id`);

--
-- Index pour la table `startups`
--
ALTER TABLE `startups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Index pour la table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `tech_services`
--
ALTER TABLE `tech_services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `webtv_content`
--
ALTER TABLE `webtv_content`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `academy_courses`
--
ALTER TABLE `academy_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `startups`
--
ALTER TABLE `startups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `tech_services`
--
ALTER TABLE `tech_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `webtv_content`
--
ALTER TABLE `webtv_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`tech_service_id`) REFERENCES `tech_services` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
