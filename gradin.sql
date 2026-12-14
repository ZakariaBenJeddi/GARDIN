-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 14 déc. 2026 à 13:57
-- Version du serveur : 26.7.0
-- Version de PHP : 8.4.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gradin`
--

-- --------------------------------------------------------

--
-- Structure de la table `matches`
--

CREATE TABLE `matches` (
  `seq` int UNSIGNED NOT NULL,
  `id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `home` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `away` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `when_text` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `place` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sport` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'football'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `matches`
--

INSERT INTO `matches` (`seq`, `id`, `tag`, `home`, `away`, `when_text`, `place`, `sport`) VALUES
(1, 'derby', 'Derby', 'Wydad AC', 'Raja CA', 'Dimanche 13 décembre · 20:00', 'Stade Mohammed V · Casablanca', 'football'),
(2, 'fus', 'Botola', 'FAR Rabat', 'FUS Rabat', 'Samedi 19 décembre · 18:00', 'Stade Mohammed V · Casablanca', 'football'),
(3, 'berkane', 'Botola', 'RS Berkane', 'Maghreb de Fès', 'Dimanche 27 décembre · 16:00', 'Stade Mohammed V · Casablanca', 'football'),
(4, 'real-madrid-barcelona', 'Laliga', 'real madrid', 'barcelona', 'Dimanche 13 décembre · 20:00', 'Santiago Bernabio', 'football'),
(6, 'sale-wydad', 'Nationale 1', 'AS Salé', 'Wydad AC', 'Samedi 12 décembre · 18:00', 'Salle Ibn Yassine · Rabat', 'basket'),
(7, 'fus-fes', 'Nationale 1', 'FUS Rabat', 'Maghreb de Fès', 'Dimanche 20 décembre · 16:30', 'Salle Ibn Yassine · Rabat', 'basket'),
(8, 'raja-far', 'Coupe', 'Raja CA', 'FAR Rabat', 'Vendredi 26 décembre · 20:00', 'Salle Ibn Yassine · Rabat', 'basket'),
(9, 'benchetrit-moundir', 'Challenger', 'Elliot Benchetrit', 'Adam Moundir', 'Samedi 6 décembre · 15:00', 'Court Central · Casablanca', 'tennis'),
(10, 'kabbaj-aouni', 'Circuit', 'Yasmine Kabbaj', 'Aya El Aouni', 'Dimanche 7 décembre · 12:00', 'Court Central · Casablanca', 'tennis'),
(11, 'qostal-ibbou', 'Circuit', 'Lina Qostal', 'Inès Ibbou', 'Lundi 8 décembre · 17:00', 'Court Central · Casablanca', 'tennis'),
(12, 'makhachev-tsarukyan', 'Main event', 'Islam Makhachev', 'Arman Tsarukyan', 'Samedi 13 décembre · 22:00', 'Octogone · Casablanca', 'ufc'),
(13, 'pereira-ankalaev', 'Co-main', 'Alex Pereira', 'Magomed Ankalaev', 'Samedi 13 décembre · 21:00', 'Octogone · Casablanca', 'ufc'),
(14, 'topuria-holloway', 'Fight Night', 'Ilia Topuria', 'Max Holloway', 'Samedi 13 décembre · 20:00', 'Octogone · Casablanca', 'ufc'),
(15, 'simoo-rachid', 'Circuit', 'Simoo', 'Rachid', 'Samedi 6 décembre · 15:00', 'Court Central · Casablanca', 'tennis'),
(17, 'team-1-team-2', 'Nationale 1', 'Team 1', 'Team 2', 'Samedi 20:00', 'Salle Ibn Yassine · Rabat', 'basket'),
(18, 'a1-b1', 'Botola', 'A1', 'B1', 'Dimanche 20:00', 'Stade Mohammed V · Casablanca', 'football'),
(19, 'a1-b1-2', 'Fight Night', 'A1', 'B1', 'Dimanche', 'Octogone · Casablanca', 'ufc');

-- --------------------------------------------------------

--
-- Structure de la table `prices`
--

CREATE TABLE `prices` (
  `sport` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stand_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `prices`
--

INSERT INTO `prices` (`sport`, `stand_id`, `price`) VALUES
('basket', 'est', 350),
('basket', 'nord', 100),
('basket', 'ouest', 180),
('basket', 'sud', 100),
('basket', 'vip', 900),
('football', 'est', 350),
('football', 'nord', 100),
('football', 'ouest', 180),
('football', 'sud', 100),
('football', 'vip', 900),
('tennis', 'est', 350),
('tennis', 'nord', 100),
('tennis', 'ouest', 180),
('tennis', 'sud', 100),
('tennis', 'vip', 900),
('ufc', 'est', 350),
('ufc', 'nord', 100),
('ufc', 'ouest', 180),
('ufc', 'sud', 100),
('ufc', 'vip', 900);

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id` int UNSIGNED NOT NULL,
  `match_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stand_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sector` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `block` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `row_no` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `col_no` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vip` tinyint(1) NOT NULL DEFAULT '0',
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `match_id`, `stand_id`, `sector`, `block`, `row_no`, `col_no`, `vip`, `code`, `created_at`, `price`) VALUES
(1, 'team-1-team-2', 'nord', '01', 'A', '8', '1', 1, 'GRD-9149', '2026-12-13T15:40:20+00:00', 900),
(2, 'team-1-team-2', 'est', '01', 'A', '8', '1', 1, 'GRD-1588', '2026-12-13T15:41:26+00:00', 900),
(3, 'sale-wydad', 'sud', '02', 'B', '1', '12', 0, 'GRD-8172', '2026-12-13T15:42:38+00:00', 100),
(4, 'sale-wydad', 'nord', '01', 'A', '7', '2', 0, 'GRD-7766', '2026-12-13T16:05:04+00:00', 100);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `matches`
--
ALTER TABLE `matches`
  ADD PRIMARY KEY (`seq`),
  ADD UNIQUE KEY `uniq_match_id` (`id`);

--
-- Index pour la table `prices`
--
ALTER TABLE `prices`
  ADD PRIMARY KEY (`sport`,`stand_id`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_seat` (`match_id`,`stand_id`,`sector`,`block`,`row_no`,`col_no`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `matches`
--
ALTER TABLE `matches`
  MODIFY `seq` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservation_match` FOREIGN KEY (`match_id`) REFERENCES `matches` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
