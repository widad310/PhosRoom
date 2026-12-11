-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 22 jan. 2026 à 19:23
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
-- Base de données : `phosroom`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

CREATE TABLE `administrateur` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `departement` varchar(100) NOT NULL,
  `utilisateur_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `recipient_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `sender_id`, `recipient_id`, `message`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'salut', NULL, '2026-01-22 16:56:28', '2026-01-22 16:56:28');

-- --------------------------------------------------------

--
-- Structure de la table `equipments`
--

CREATE TABLE `equipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `quantité` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `equipments`
--

INSERT INTO `equipments` (`id`, `nom`, `description`, `quantité`, `created_at`, `updated_at`) VALUES
(1, 'projecteur', NULL, 10, '2026-01-22 16:39:42', '2026-01-22 16:39:42');

-- --------------------------------------------------------

--
-- Structure de la table `equipment_reservation`
--

CREATE TABLE `equipment_reservation` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `equipment_id` bigint(20) UNSIGNED NOT NULL,
  `reservation_id` bigint(20) UNSIGNED NOT NULL,
  `quantité` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `equipment_reservation`
--

INSERT INTO `equipment_reservation` (`id`, `equipment_id`, `reservation_id`, `quantité`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-01-22 16:55:27', '2026-01-22 16:55:27');

-- --------------------------------------------------------

--
-- Structure de la table `equipment_salle`
--

CREATE TABLE `equipment_salle` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `equipment_id` bigint(20) UNSIGNED NOT NULL,
  `salle_id` bigint(20) UNSIGNED NOT NULL,
  `quantité` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `equipment_salle`
--

INSERT INTO `equipment_salle` (`id`, `equipment_id`, `salle_id`, `quantité`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-01-22 16:48:23', '2026-01-22 16:48:39');

-- --------------------------------------------------------

--
-- Structure de la table `evenement`
--

CREATE TABLE `evenement` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(100) NOT NULL,
  `theme` varchar(200) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `statut` varchar(50) NOT NULL DEFAULT 'Planifié',
  `formateur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `salle_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `evenement_participants`
--

CREATE TABLE `evenement_participants` (
  `evenement_id` bigint(20) UNSIGNED NOT NULL,
  `participant_id` bigint(20) UNSIGNED NOT NULL,
  `date_inscription` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `name`, `email`, `message`, `rating`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'ertyhujk', 3, '2026-01-22 16:51:04', '2026-01-22 16:51:04');

-- --------------------------------------------------------

--
-- Structure de la table `formateur`
--

CREATE TABLE `formateur` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `specialite` varchar(100) NOT NULL,
  `utilisateur_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `histories`
--

CREATE TABLE `histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `historiques`
--

CREATE TABLE `historiques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action_type` varchar(255) DEFAULT NULL,
  `historizable_type` varchar(255) NOT NULL,
  `historizable_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_07_02_161140_create_utilisateurs_table', 1),
(6, '2025_07_02_161141_create_formateur_table', 1),
(7, '2025_07_02_161142_create_administrateur_table', 1),
(8, '2025_07_02_161143_create_participants_table', 1),
(9, '2025_07_02_161144_create_salles_table', 1),
(10, '2025_07_02_161146_create_evenement_table', 1),
(11, '2025_07_02_161147_create_evenement_participants_table', 1),
(12, '2025_07_02_161148_create_reservation_table', 1),
(13, '2025_07_02_161149_create_notifications_table', 1),
(14, '2025_07_03_075815_create_historiques_table', 1),
(15, '2025_07_03_150437_add_is_admin_to_users_table', 1),
(16, '2025_07_04_084654_create_histories_table', 1),
(17, '2025_07_04_160659_remove_administrateur_id_from_rapport_table', 1),
(18, '2025_07_04_162326_drop_administrateur_id_from_rapport_table', 1),
(19, '2025_07_07_103351_add_fields_to_reservation_table', 1),
(20, '2025_07_14_130415_create_feedback_table', 2),
(21, '2025_08_12_160416_add_read_at_to_tables', 3),
(22, '2025_08_04_074826_create_equipment_table', 4),
(23, '2025_08_04_075057_create_equipment_salle_table', 5),
(24, '2026_01_22_174544_add_description_to_salles_table', 6),
(25, '2026_01_22_174725_add_image_to_salles_table', 7),
(26, '2025_07_14_133846_add_rating_to_feedbacks_table', 8),
(27, '2025_07_21_134437_add_demi_journee_choix_to_reservations_table', 9),
(28, '2025_07_21_130337_add_nbr_participants_to_reservation_table', 10),
(29, '2025_07_31_151700_create_contact_messages_table', 11),
(30, '2025_07_07_131303_create_rapport_table', 12),
(31, '2025_07_15_075538_add_columns_to_rapport_table', 13),
(32, '2026_01_22_180954_add_type_to_reports_table', 14);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `date_envoi` date NOT NULL DEFAULT curdate(),
  `destinataire_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `message`, `date_envoi`, `destinataire_id`, `created_at`, `updated_at`, `read_at`) VALUES
(1, 'reservation_nouvelle_user', 'Votre réservation #1 a été créée et est en attente de confirmation.', '2026-01-22', 1, '2026-01-22 16:55:26', '2026-01-22 16:55:26', NULL),
(2, 'reservation_nouvelle_admin', 'Nouvelle réservation #1 par yassmine laassibi pour la salle salle conference le 2026-01-30.', '2026-01-22', 2, '2026-01-22 16:55:27', '2026-01-22 16:55:27', NULL),
(3, 'nouveau_message_admin', 'Nouveau message de yassmine es semmami: salut...', '2026-01-22', 2, '2026-01-22 16:56:28', '2026-01-22 16:56:28', NULL),
(4, 'reservation_statut_user', 'Le statut de votre réservation #1 est passé de \'en attente\' à \'confirmée\'.', '2026-01-22', 1, '2026-01-22 16:57:17', '2026-01-22 16:57:17', NULL),
(5, 'reservation_statut_admin', 'La réservation #1 de yassmine es semmami est passée de \'en attente\' à \'confirmée\'.', '2026-01-22', 2, '2026-01-22 16:57:17', '2026-01-22 16:57:17', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `participants`
--

CREATE TABLE `participants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service` varchar(100) NOT NULL,
  `utilisateur_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` text DEFAULT NULL,
  `date_generation` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date_debut_periode` date DEFAULT NULL,
  `date_fin_periode` date DEFAULT NULL,
  `nb_reservations` int(11) NOT NULL DEFAULT 0,
  `utilisateurs_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reports`
--

INSERT INTO `reports` (`id`, `titre`, `contenu`, `date_generation`, `created_at`, `updated_at`, `date_debut_periode`, `date_fin_periode`, `nb_reservations`, `utilisateurs_id`, `type`) VALUES
(1, 'annuel du 2026-01-01 au 2026-12-31', NULL, '2026-01-22 17:14:59', '2026-01-22 17:14:59', '2026-01-22 17:14:59', '2026-01-01', '2026-12-31', 1, NULL, 'annuel');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `date_demande` date NOT NULL DEFAULT curdate(),
  `motif` enum('réunion','formation','workshop','autre') NOT NULL DEFAULT 'autre',
  `duree_type` enum('semi journée','journée complète','2 jours','3 jours','plus') NOT NULL,
  `demi_journee_choix` varchar(255) DEFAULT NULL,
  `duree` int(11) DEFAULT NULL,
  `equipements` text DEFAULT NULL,
  `pause_the` tinyint(1) NOT NULL DEFAULT 0,
  `pause_dejeuner` tinyint(1) NOT NULL DEFAULT 0,
  `statut` varchar(50) NOT NULL DEFAULT 'En attente',
  `utilisateur_id` bigint(20) UNSIGNED NOT NULL,
  `salle_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nbr_participants` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id`, `nom`, `date_demande`, `motif`, `duree_type`, `demi_journee_choix`, `duree`, `equipements`, `pause_the`, `pause_dejeuner`, `statut`, `utilisateur_id`, `salle_id`, `created_at`, `updated_at`, `nbr_participants`) VALUES
(1, 'sql', '2026-01-30', 'workshop', '2 jours', NULL, 2, 'projecteur', 1, 1, 'confirmée', 1, 1, '2026-01-22 16:55:26', '2026-01-22 16:57:17', 22);

-- --------------------------------------------------------

--
-- Structure de la table `salles`
--

CREATE TABLE `salles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `capacite` int(11) NOT NULL,
  `localisation` varchar(50) NOT NULL,
  `disponible` tinyint(1) NOT NULL DEFAULT 1,
  `statut` enum('disponible','reserve','en_maintenance') NOT NULL DEFAULT 'disponible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `salles`
--

INSERT INTO `salles` (`id`, `nom`, `capacite`, `localisation`, `disponible`, `statut`, `created_at`, `updated_at`, `description`, `image`) VALUES
(1, 'salle conference', 40, 'RDC', 1, 'disponible', NULL, '2026-01-22 16:48:38', 'salle pour les reunions', 'salles/Uz3LY7M8medbw9rdRDUoeIs12OZ2smjIyR0PbSrk.jpg'),
(2, 'Salle Informatique 101', 30, '1er étage', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Salle avec 30 PC pour travaux pratiques', 'salles/informatique101.jpg'),
(3, 'Salle Réunion 202', 20, '2ème étage', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Salle de réunion avec projecteur', 'salles/reunion202.jpg'),
(4, 'Salle Polyvalente 303', 50, 'RDC', 0, '', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Salle pour séminaires et activités diverses', 'salles/polyvalente303.jpg'),
(5, 'Salle Atelier 404', 25, '1er étage', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 17:01:39', 'Salle pour ateliers pratiques', 'salles/YxTgxBnktzA1Mt0xjx5YZr6VfEoib7sSqjVctWTQ.jpg'),
(6, 'Salle Formation 505', 35, '2ème étage', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Salle pour formations et cours spécialisés', 'salles/formation505.jpg'),
(7, 'Salle Réunion 606', 15, '3ème étage', 0, '', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Petite salle de réunion pour 15 personnes', 'salles/reunion606.jpg'),
(8, 'Salle Informatique 707', 40, 'RDC', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Salle informatique équipée de 40 PC', 'salles/informatique707.jpg'),
(9, 'Salle Atelier 808', 20, '1er étage', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Salle pour travaux pratiques et ateliers', 'salles/atelier808.jpg'),
(10, 'Salle Polyvalente 909', 60, '2ème étage', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 18:00:19', 'Salle pour conférences et événements', 'salles/polyvalente909.jpg'),
(11, 'Salle Formation 1010', 30, 'RDC', 1, 'disponible', '2026-01-22 18:00:19', '2026-01-22 17:02:32', 'Salle pour formations techniques et séminaires', 'salles/XUx3LnIdoeuFsJfS0sNFmQjWho7XDC2SbCAXV2xq.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `seConnecter` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `seConnecter`, `created_at`, `updated_at`, `is_admin`) VALUES
(1, 'yassmine', 'es semmami', 'laassibiwidad1@gmail.com', '$2y$10$Jc6jS5b3QgIXagZUSscc2uq.k2V2vdGs1n77.L32zJpxm5b1klK52', 0, '2026-01-22 16:31:00', '2026-01-22 16:55:47', 0),
(2, 'widad', 'laassibi', 'laassibiwidad@gmail.com', '$2y$10$cplIJXtBRLVOtpbKGRgFXOnKRiBK2/eRNpLjFRQ0zkL1elrqc78ei', 0, '2026-01-22 16:34:50', '2026-01-22 16:34:50', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD PRIMARY KEY (`id`),
  ADD KEY `administrateur_utilisateur_id_foreign` (`utilisateur_id`);

--
-- Index pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_sender_id_foreign` (`sender_id`),
  ADD KEY `contact_messages_recipient_id_foreign` (`recipient_id`);

--
-- Index pour la table `equipments`
--
ALTER TABLE `equipments`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `equipment_reservation`
--
ALTER TABLE `equipment_reservation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipment_reservation_equipment_id_foreign` (`equipment_id`);

--
-- Index pour la table `equipment_salle`
--
ALTER TABLE `equipment_salle`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipment_salle_equipment_id_salle_id_unique` (`equipment_id`,`salle_id`),
  ADD KEY `equipment_salle_salle_id_foreign` (`salle_id`);

--
-- Index pour la table `evenement`
--
ALTER TABLE `evenement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evenement_formateur_id_foreign` (`formateur_id`),
  ADD KEY `evenement_salle_id_foreign` (`salle_id`);

--
-- Index pour la table `evenement_participants`
--
ALTER TABLE `evenement_participants`
  ADD PRIMARY KEY (`evenement_id`,`participant_id`),
  ADD KEY `evenement_participants_participant_id_foreign` (`participant_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `formateur`
--
ALTER TABLE `formateur`
  ADD PRIMARY KEY (`id`),
  ADD KEY `formateur_utilisateur_id_foreign` (`utilisateur_id`);

--
-- Index pour la table `histories`
--
ALTER TABLE `histories`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `historiques`
--
ALTER TABLE `historiques`
  ADD PRIMARY KEY (`id`),
  ADD KEY `historiques_user_id_foreign` (`user_id`),
  ADD KEY `historiques_historizable_type_historizable_id_index` (`historizable_type`,`historizable_id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_destinataire_id_foreign` (`destinataire_id`);

--
-- Index pour la table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participants_utilisateur_id_foreign` (`utilisateur_id`);

--
-- Index pour la table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_utilisateurs_id_foreign` (`utilisateurs_id`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_utilisateur_id_foreign` (`utilisateur_id`),
  ADD KEY `reservation_salle_id_foreign` (`salle_id`);

--
-- Index pour la table `salles`
--
ALTER TABLE `salles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `utilisateurs_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `administrateur`
--
ALTER TABLE `administrateur`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `equipments`
--
ALTER TABLE `equipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `equipment_reservation`
--
ALTER TABLE `equipment_reservation`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `equipment_salle`
--
ALTER TABLE `equipment_salle`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `evenement`
--
ALTER TABLE `evenement`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `formateur`
--
ALTER TABLE `formateur`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `histories`
--
ALTER TABLE `histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historiques`
--
ALTER TABLE `historiques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `salles`
--
ALTER TABLE `salles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD CONSTRAINT `administrateur_utilisateur_id_foreign` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contact_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `equipment_reservation`
--
ALTER TABLE `equipment_reservation`
  ADD CONSTRAINT `equipment_reservation_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipments` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `equipment_salle`
--
ALTER TABLE `equipment_salle`
  ADD CONSTRAINT `equipment_salle_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `equipment_salle_salle_id_foreign` FOREIGN KEY (`salle_id`) REFERENCES `salles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `evenement`
--
ALTER TABLE `evenement`
  ADD CONSTRAINT `evenement_formateur_id_foreign` FOREIGN KEY (`formateur_id`) REFERENCES `formateur` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `evenement_salle_id_foreign` FOREIGN KEY (`salle_id`) REFERENCES `salles` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `evenement_participants`
--
ALTER TABLE `evenement_participants`
  ADD CONSTRAINT `evenement_participants_evenement_id_foreign` FOREIGN KEY (`evenement_id`) REFERENCES `evenement` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evenement_participants_participant_id_foreign` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `formateur`
--
ALTER TABLE `formateur`
  ADD CONSTRAINT `formateur_utilisateur_id_foreign` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `historiques`
--
ALTER TABLE `historiques`
  ADD CONSTRAINT `historiques_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_destinataire_id_foreign` FOREIGN KEY (`destinataire_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_utilisateur_id_foreign` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_utilisateurs_id_foreign` FOREIGN KEY (`utilisateurs_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_salle_id_foreign` FOREIGN KEY (`salle_id`) REFERENCES `salles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_utilisateur_id_foreign` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
