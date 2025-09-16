-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 23 juin 2025 à 21:46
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
-- Base de données : `diplomation_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `matricule` varchar(20) NOT NULL,
  `sexe` enum('M','F') NOT NULL,
  `date_naissance` date NOT NULL,
  `lieu_naissance` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id`, `nom`, `prenom`, `matricule`, `sexe`, `date_naissance`, `lieu_naissance`, `created_at`, `updated_at`) VALUES
(1, 'Dupont', 'Marie', 'ICT2021001', 'F', '2000-05-15', 'Yaoundé', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(2, 'Ngono', 'Jean', 'ICT2021002', 'M', '1999-08-22', 'Douala', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(3, 'Fotsing', 'Sarah', 'ICT2021003', 'F', '2001-03-10', 'Bafoussam', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(4, 'Tchokouani', 'Pierre', 'ICT2021004', 'M', '2000-11-28', 'Garoua', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(5, 'Mvondo', 'Alice', 'ICT2021005', 'F', '2001-07-03', 'Bamenda', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(6, 'Etoa', 'David', 'ICT2021006', 'M', '1999-12-14', 'Kribi', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(7, 'Nguemo', 'Claire', 'ICT2021007', 'F', '2000-09-05', 'Bertoua', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(8, 'Kouam', 'Thomas', 'ICT2021008', 'M', '2001-01-20', 'Ebolowa', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(9, 'Mefire', 'Sophie', 'ICT2021009', 'F', '2000-06-12', 'Maroua', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(10, 'Tchakounte', 'Marc', 'ICT2021010', 'M', '1999-04-30', 'Ngaoundéré', '2025-06-22 23:35:20', '2025-06-22 23:35:20'),
(16, 'wade', 'Baudoin ', '21Q2328', 'M', '2004-11-12', 'yaounde', '2025-06-23 00:20:20', '2025-06-23 00:20:20'),
(17, 'william', 'nipo', '14A1547', 'M', '2004-01-28', 'yaounde', '2025-06-23 00:45:17', '2025-06-23 00:45:17');

-- --------------------------------------------------------

--
-- Structure de la table `pieces`
--

CREATE TABLE `pieces` (
  `id` int(11) NOT NULL,
  `etudiant_id` int(11) NOT NULL,
  `piece_name` varchar(100) NOT NULL,
  `present` tinyint(1) DEFAULT 0,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT NULL,
  `date_ajout` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `pieces`
--

INSERT INTO `pieces` (`id`, `etudiant_id`, `piece_name`, `present`, `file_path`, `uploaded_at`, `date_ajout`) VALUES
(1, 1, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(2, 1, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(3, 1, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(4, 1, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(5, 1, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(6, 1, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(7, 1, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(8, 1, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(16, 2, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(17, 2, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(18, 2, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(19, 2, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(20, 2, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(21, 2, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(22, 2, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(23, 2, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(31, 3, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(32, 3, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(33, 3, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(34, 3, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(35, 3, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(36, 3, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(37, 3, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(38, 3, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(46, 4, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(47, 5, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(48, 6, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(49, 7, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(50, 8, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(51, 9, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(52, 10, 'Acte de naissance', 0, NULL, NULL, '2025-06-22 23:35:21'),
(53, 4, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(54, 5, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(55, 6, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(56, 7, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(57, 8, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(58, 9, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(59, 10, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-22 23:35:21'),
(60, 4, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(61, 5, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(62, 6, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(63, 7, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(64, 8, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(65, 9, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(66, 10, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-22 23:35:21'),
(67, 4, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(68, 5, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(69, 6, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(70, 7, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(71, 8, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(72, 9, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(73, 10, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-22 23:35:21'),
(74, 4, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(75, 5, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(76, 6, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(77, 7, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(78, 8, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(79, 9, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(80, 10, 'Photo d\'identité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(81, 4, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(82, 5, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(83, 6, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(84, 7, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(85, 8, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(86, 9, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(87, 10, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-22 23:35:21'),
(88, 4, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(89, 5, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(90, 6, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(91, 7, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(92, 8, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(93, 9, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(94, 10, 'Attestation de réussite', 0, NULL, NULL, '2025-06-22 23:35:21'),
(95, 4, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(96, 5, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(97, 6, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(98, 7, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(99, 8, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(100, 9, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(101, 10, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-22 23:35:21'),
(109, 16, 'Acte de naissance', 0, NULL, NULL, '2025-06-23 00:20:46'),
(110, 16, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-23 00:21:01'),
(111, 16, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-23 00:21:09'),
(112, 16, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-23 00:20:20'),
(113, 16, 'Photo d\'identité', 0, NULL, NULL, '2025-06-23 00:20:20'),
(114, 16, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-23 00:20:20'),
(115, 16, 'Attestation de réussite', 0, NULL, NULL, '2025-06-23 00:20:20'),
(116, 16, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-23 00:20:20'),
(117, 17, 'Acte de naissance', 1, '17_Acte_de_naissance_1750639834.pdf', '2025-06-23 00:50:34', '2025-06-23 00:45:18'),
(118, 17, 'Relevé de notes L1', 0, NULL, NULL, '2025-06-23 00:45:18'),
(119, 17, 'Relevé de notes L2', 0, NULL, NULL, '2025-06-23 00:45:18'),
(120, 17, 'Relevé de notes L3', 0, NULL, NULL, '2025-06-23 00:45:18'),
(121, 17, 'Photo d\'identité', 0, NULL, NULL, '2025-06-23 00:45:18'),
(122, 17, 'Certificat de nationalité', 0, NULL, NULL, '2025-06-23 00:45:18'),
(123, 17, 'Attestation de réussite', 0, NULL, NULL, '2025-06-23 00:45:18'),
(124, 17, 'Fiche d\'inscription', 0, NULL, NULL, '2025-06-23 00:45:18');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`),
  ADD KEY `idx_matricule` (`matricule`),
  ADD KEY `idx_nom_prenom` (`nom`,`prenom`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Index pour la table `pieces`
--
ALTER TABLE `pieces`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_piece_etudiant` (`etudiant_id`,`piece_name`),
  ADD KEY `idx_pieces_etudiant` (`etudiant_id`,`present`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `pieces`
--
ALTER TABLE `pieces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `pieces`
--
ALTER TABLE `pieces`
  ADD CONSTRAINT `pieces_ibfk_1` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
