-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 25 fév. 2026 à 22:46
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
-- Base de données : `retraite_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `documents_kyc`
--

CREATE TABLE `documents_kyc` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type_doc` varchar(50) DEFAULT NULL,
  `nom_fichier` varchar(255) DEFAULT NULL,
  `date_envoi` datetime DEFAULT current_timestamp(),
  `statut` varchar(20) DEFAULT 'En attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `documents_kyc`
--

INSERT INTO `documents_kyc` (`id`, `user_id`, `type_doc`, `nom_fichier`, `date_envoi`, `statut`) VALUES
(1, 10, 'IDENTITE', '1771269270_contact.js', '2026-02-16 20:14:30', 'En attente'),
(2, 11, 'IDENTITE', '1771278760_auth.php', '2026-02-16 22:52:40', 'En attente'),
(3, 13, 'IDENTITE', '1771687217_contact.js', '2026-02-21 16:20:17', 'En attente'),
(4, 13, 'IDENTITE', '1771687248_dashboard.php', '2026-02-21 16:20:48', 'En attente'),
(5, 13, 'DOMICILE', '1771688438_contact.html', '2026-02-21 16:40:38', 'En attente'),
(6, 13, 'REVENUS', '1771688451_contact.html', '2026-02-21 16:40:51', 'En attente'),
(7, 13, 'AUTRE', '1771688463_accueil.html', '2026-02-21 16:41:03', 'En attente');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `age` int(11) DEFAULT NULL,
  `sexe` varchar(10) DEFAULT NULL,
  `profession` varchar(100) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `statut` varchar(20) DEFAULT 'En attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `date_creation`, `age`, `sexe`, `profession`, `pays`, `statut`) VALUES
(1, 'Jean Dupont', NULL, 'test@retraite.fr', 'admin123', '2026-02-08 19:57:05', NULL, NULL, NULL, NULL, 'Validé'),
(9, 'DOE', NULL, 'assankpon@gmail.com', '$2y$10$er5/e0mvJm9sxEYA34iiiuYIba4.cZiFA0q/B/fohxAIK.MD8fEkW', '2026-02-15 19:43:15', 18, 'H', NULL, 'Australie', 'En attente'),
(10, 'DOE', 'Jean', 'aimeassankpon24@gmail.com', '$2y$10$mWOqaukTtRjasFBZmD3skecyxVrXH1s8L2o5SHwO5Dzc3spz96B26', '2026-02-16 17:49:59', 30, 'Homme', NULL, 'Azerbaïdjan', 'En attente'),
(11, 'DOE', 'John', 'assankpon1@gmail.com', '$2y$10$ZWcH5gnVJ4o.jIzbEFNNYOrejGnAv9v1tol1YBK.tS3A50iUtWxVG', '2026-02-16 21:51:10', 26, 'Homme', NULL, 'Argentine', 'En attente'),
(13, 'AZE', 'John', 'assankpon5@gmail.com', '$2y$10$FlpoJYk5J6VFcRXgSdlvVOZSBSrl9Mbd9uwmesSRvSHTLZVWj6mBW', '2026-02-21 15:10:09', 26, 'Homme', NULL, 'Afrique du Sud', 'Membre Actif ✅');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `documents_kyc`
--
ALTER TABLE `documents_kyc`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `documents_kyc`
--
ALTER TABLE `documents_kyc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
