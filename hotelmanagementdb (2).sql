-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 25 jan. 2025 à 15:07
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hotelmanagementdb`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `avisID` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `commentaire` text NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`avisID`, `nom`, `email`, `commentaire`, `date`) VALUES
(1, 'anadam ', 'hindanadam2@gmail.com', 'hello', '2025-01-23'),
(2, 'anadam ', 'hindanadam2@gmail.com', 'hihi', '2025-01-23'),
(3, 'indue', 'indue@gmail.com', 'hello', '2025-01-23'),
(4, 'ANADAM', 'hindanadam3@gmail.com', 'hind', '2025-01-23'),
(5, 'ANADAM', 'hindanadam2@gmail.com', 'salam cv', '2025-01-23'),
(6, 'ANADAM', 'hindanadam2@gmail.comj', 'hind mafi', '2025-01-23'),
(7, 'anadam ', 'hindanadam3@gmail.com', 'hind', '2025-01-23'),
(8, 'anadam ', 'hindanadam3@gmail.com', 'hind anadam ', '2025-01-23'),
(9, 'eulalia', 'hindanadam2@gmail.com', 'hello ', '2025-01-24'),
(10, 'HIND', 'HIND@GMAIL.com', 'hello', '2025-01-24');

-- --------------------------------------------------------

--
-- Structure de la table `chambre`
--

CREATE TABLE `chambre` (
  `chambreID` int(11) NOT NULL,
  `typee` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `statut` varchar(50) NOT NULL,
  `prix` int(11) NOT NULL,
  `nomChambre` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `chambre`
--

INSERT INTO `chambre` (`chambreID`, `typee`, `description`, `statut`, `prix`, `nomChambre`) VALUES
(1, 'Simple', 'Chambre simple avec un lit', 'Disponible', 0, NULL),
(2, 'Double', 'Chambre double avec vue sur mer', 'Occupée', 0, NULL),
(3, 'Suite', 'Suite luxueuse avec jacuzzi', 'Disponible', 0, NULL),
(4, 'Simple', 'Chambre individuelle avec un lit confortable.', 'Disponible', 80, 'Chambre 101'),
(5, 'Simple', 'Chambre avec un lit simple', 'Disponible', 50, 'Chambre 101'),
(6, 'Double', 'Chambre avec un lit double', 'Occupée', 80, 'Chambre 102'),
(7, 'Suite', 'Suite avec salon et chambre', 'Disponible', 150, 'Chambre 103'),
(8, 'Simple', 'Chambre avec un lit simple', 'Réservée', 55, 'Chambre 104'),
(9, 'Double', 'Chambre avec un lit double', 'Disponible', 90, 'Chambre 105'),
(10, 'Suite', 'Suite avec vue sur la mer', 'Occupée', 200, 'Chambre 106'),
(11, 'Simple', 'Chambre avec lit simple et bureau', 'Disponible', 60, 'Chambre 107'),
(12, 'Double', 'Chambre avec lit double et bureau', 'Réservée', 85, 'Chambre 108'),
(13, 'Suite', 'Suite de luxe avec baignoire jacuzzi', 'Disponible', 250, 'Chambre 109'),
(14, 'Simple', 'Chambre avec un lit simple et TV', 'Occupée', 65, 'Chambre 110'),
(15, 'Suite', 'Chambre spacieuse et luxueuse', 'libre', 2500, 'Suite Presidentiel'),
(16, 'Familiale', 'Chambre pour toute la famille', 'libre', 1500, 'family-room'),
(17, 'Standard', 'Chambre simple et confortable', 'libre', 1000, 'Standar_room'),
(18, 'Familiale', 'Petite chambre familiale', 'libre', 1200, 'family-room-mini'),
(19, 'VIP', 'Chambre de luxe pour VIP', 'libre', 3000, 'VIP_Room'),
(20, 'Standard', 'Deuxième chambre standard', 'libre', 1100, 'Standar_room2');

-- --------------------------------------------------------

--
-- Structure de la table `historiqueresa`
--

CREATE TABLE `historiqueresa` (
  `historiqueID` int(11) NOT NULL,
  `dateDebut` date NOT NULL,
  `dateFin` date NOT NULL,
  `reservationID` int(11) NOT NULL,
  `chambreID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historiqueresa`
--

INSERT INTO `historiqueresa` (`historiqueID`, `dateDebut`, `dateFin`, `reservationID`, `chambreID`) VALUES
(1, '2025-01-15', '2025-01-17', 1, 2),
(2, '2025-01-18', '2025-01-20', 2, 1),
(3, '2025-01-19', '2025-01-21', 3, 3);

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `reservationID` int(11) NOT NULL,
  `dateDebut` date NOT NULL,
  `type` varchar(50) NOT NULL,
  `etat` varchar(50) NOT NULL,
  `utilisateurID` int(11) NOT NULL,
  `dateFin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`reservationID`, `dateDebut`, `type`, `etat`, `utilisateurID`, `dateFin`) VALUES
(1, '2025-01-20', 'Chambre', 'Confirmée', 1, NULL),
(2, '2025-01-21', 'Restaurant', 'En attente', 2, NULL),
(3, '2025-01-22', 'Massage', 'Annulée', 3, NULL),
(4, '2025-01-16', 'Luxe', 'Confirmée', 6, '2025-01-04'),
(5, '2025-01-16', 'Standard', 'Confirmée', 6, '2025-01-23'),
(6, '2025-01-16', 'Standard', 'Confirmée', 6, '2025-01-23'),
(7, '2025-01-23', 'Luxe', 'Confirmée', 6, '2025-01-18'),
(8, '2025-01-23', 'Luxe', 'Confirmée', 6, '2025-01-18'),
(9, '2025-02-01', 'Luxe', 'Confirmée', 6, '2025-01-24'),
(10, '2025-01-06', 'Salon A', 'Confirmée', 6, '2025-01-10'),
(11, '2025-02-05', 'Chambre 101', 'Confirmée', 6, '2025-02-09'),
(12, '2025-02-28', 'Le Gourmet', 'Confirmée', 6, '2025-02-28'),
(13, '2025-01-31', 'Le Gourmet', 'Confirmée', 8, '2025-01-31'),
(14, '2025-07-31', 'Chez Pierre', 'Confirmée', 11, '2025-09-06'),
(15, '2025-01-30', 'La Belle Table', 'Confirmée', 13, '2025-01-26'),
(16, '2025-01-31', 'Luxe et Saveurs', 'Confirmée', 13, '2025-01-11'),
(17, '2025-01-30', 'La Belle Table', 'Confirmée', 13, '2025-01-19'),
(18, '2025-01-30', 'La Belle Table', 'Confirmée', 13, '2025-01-19'),
(19, '2026-01-30', 'Bien-être Spa', 'Confirmée', 13, '2028-11-24'),
(20, '2025-09-19', 'Spa & Sérénité', 'Confirmée', 13, '2026-02-28'),
(21, '2025-01-25', 'Chambre 105', 'Confirmée', 13, '2025-01-31'),
(22, '2025-05-03', 'Spa & Sérénité', 'Confirmée', 13, '2025-06-26'),
(23, '2026-01-30', 'Salon de Détente', 'Confirmée', 13, '2026-03-28'),
(24, '2025-01-21', 'Luxe Massage', 'Confirmée', 13, '2025-01-26'),
(25, '2025-01-26', 'Spa & Sérénité', 'Confirmée', 13, '2025-02-08'),
(26, '2025-01-16', 'La Table Royale', 'Confirmée', 13, '2025-01-12'),
(27, '2025-01-23', 'Le Gourmet', 'Confirmée', 13, '2025-01-28'),
(28, '2025-03-28', 'Chambre 107', 'Confirmée', 13, '2025-04-26'),
(29, '2025-01-31', 'Chambre 109', 'Confirmée', 13, '2025-03-09'),
(30, '2025-01-25', 'Chambre 101', 'Confirmée', 13, '2025-01-30');

-- --------------------------------------------------------

--
-- Structure de la table `restaurant`
--

CREATE TABLE `restaurant` (
  `tableID` int(11) NOT NULL,
  `capacite` int(11) NOT NULL,
  `statuts` varchar(50) NOT NULL,
  `heureReservation` time NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `nomResteau` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `restaurant`
--

INSERT INTO `restaurant` (`tableID`, `capacite`, `statuts`, `heureReservation`, `nom`, `nomResteau`) VALUES
(1, 4, 'Disponible', '19:00:00', NULL, NULL),
(2, 6, 'Occupée', '20:00:00', NULL, NULL),
(3, 2, 'Disponible', '18:30:00', NULL, NULL),
(4, 4, 'Disponible', '19:30:00', NULL, 'Le Gourmet'),
(5, 4, 'Disponible', '19:00:00', 'Table 1', 'Le Gourmet'),
(6, 2, 'Occupée', '20:00:00', 'Table 2', 'Le Gourmet'),
(7, 6, 'Réservée', '18:30:00', 'Table 3', 'La Belle Table'),
(8, 4, 'Disponible', '21:00:00', 'Table 4', 'La Belle Table'),
(9, 2, 'Disponible', '19:30:00', 'Table 5', 'Chez Pierre'),
(10, 8, 'Occupée', '20:30:00', 'Table 6', 'Chez Pierre'),
(11, 4, 'Réservée', '19:45:00', 'Table 7', 'La Table Royale'),
(12, 6, 'Disponible', '22:00:00', 'Table 8', 'La Table Royale'),
(13, 4, 'Occupée', '20:15:00', 'Table 9', 'Luxe et Saveurs'),
(14, 2, 'Disponible', '21:30:00', 'Table 10', 'Luxe et Saveurs');

-- --------------------------------------------------------

--
-- Structure de la table `salonmassage`
--

CREATE TABLE `salonmassage` (
  `serviceID` int(11) NOT NULL,
  `typeService` varchar(100) NOT NULL,
  `descriptions` text NOT NULL,
  `statut` varchar(50) NOT NULL,
  `duree` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `nomSalon` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `salonmassage`
--

INSERT INTO `salonmassage` (`serviceID`, `typeService`, `descriptions`, `statut`, `duree`, `nom`, `nomSalon`) VALUES
(1, 'Massage relaxant', 'Massage pour détente musculaire et relaxation.', 'disponible', 60, NULL, 'Salon A'),
(2, 'Massage Relaxant', 'Massage pour détente et relaxation', 'Disponible', 30, 'Service 1', 'Salon de Détente'),
(3, 'Massage Deep Tissue', 'Massage profond pour soulager les tensions', 'Occupée', 60, 'Service 2', 'Bien-être Spa'),
(4, 'Massage Aromathérapie', 'Massage avec huiles essentielles', 'Disponible', 45, 'Service 3', 'Salon de Détente'),
(5, 'Massage Suédois', 'Massage léger et tonifiant', 'Réservée', 50, 'Service 4', 'Luxe Massage'),
(6, 'Massage Californien', 'Massage doux et apaisant', 'Disponible', 60, 'Service 5', 'Luxe Massage'),
(7, 'Massage aux pierres chaudes', 'Massage avec pierres chaudes pour la relaxation', 'Occupée', 75, 'Service 6', 'Spa & Sérénité'),
(8, 'Massage Anti-Cellulite', 'Massage pour améliorer l’aspect de la peau', 'Disponible', 30, 'Service 7', 'Spa & Sérénité'),
(9, 'Massage Prénatal', 'Massage spécialement conçu pour les femmes enceintes', 'Réservée', 60, 'Service 8', 'Bien-être Spa'),
(10, 'Massage Thaï', 'Massage traditionnel Thaïlandais', 'Disponible', 90, 'Service 9', 'Salon de Détente'),
(11, 'Massage aux huiles essentielles', 'Massage avec huiles aromatiques', 'Occupée', 60, 'Service 10', 'Luxe Massage');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `utilisateurID` int(11) NOT NULL,
  `pseudo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `motDePasse` varchar(255) NOT NULL,
  `adressePostale` varchar(255) NOT NULL,
  `numeroTelephone` varchar(20) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`utilisateurID`, `pseudo`, `email`, `motDePasse`, `adressePostale`, `numeroTelephone`, `role`) VALUES
(1, 'johndoe', 'johndoe@example.com', 'password123', '123 Rue de Paris', '0612345678', 'client'),
(2, 'janedoe', 'janedoe@example.com', 'securepass456', '456 Avenue Lyon', '0698765432', 'admin'),
(3, 'paulsmith', 'paulsmith@example.com', 'qwerty789', '789 Boulevard Marseille', '0678123456', 'client'),
(4, 'hind', 'hind@gmail.com', '$2y$10$l/PTewoSdC4xTgTkJc0RkOjglBgrq1yYTaOPuImak4rZgT6jrz8Ea', 'hindjdnl', '0646139557', 'utilisateur'),
(5, 'hind', 'hindanadam2@gmail.com', '$2y$10$rPwqzRC3qDaAr8kzXVg8auKb2tlu.ngNVmuczuCxyDCOclWjPPpKu', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur'),
(6, 'hindu', 'hindanadam9@gmail.com', '$2y$10$0bkpSWK1P.r6HIGQcM5shuImTNw7EDgo78W24vhmT/NA3mQrr.5gC', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur'),
(7, 'hindiii', 'hindi@gmail.com', '$2y$10$za/gcSEfi4SLK0jdb9YjHO7GkYy8wqref0YyzWEjWwBKMgJAWsph2', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur'),
(8, 'crisy', 'nisu@gmail.com', '$2y$10$SaJnz1lpxhxVlgclmGTECu5/nNO4dAUsZXZ63RTnXBIgkCMc0zVtq', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur'),
(9, 'hind', 'hindanadam2@gmail.com', '$2y$10$WpV4RKbTCXVy0OZXuErqs.qjY5TtSaZkWoLNiwRE5tEo0dtnV4dPK', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur'),
(10, 'crisy', 'crisy@gmail.com', '$2y$10$5cS3T6tEk6LIEEchawZqH.0qRpyb75tX4e5CJNi4kkns5j5N3VLzS', '8 Boulevard Pasteur, Saint-Gratien, 95, France', '0743295526', 'utilisateur'),
(11, 'nisrine ', 'nisrin@email.com', '$2y$10$meUVpQsHSPXg7kJ48BF1o.qb9zpydMiXiikIUboFGy2Xa8rzBOhWW', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur'),
(12, 'chu', 'chu@gmail.com', '$2y$10$WiBs7CA8IukIWeUyZbV7VOcA6ZWl6HX90ghWK/gKoHmjOz4ict/7y', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur'),
(13, 'rayan', 'rayan@gmail.com', '$2y$10$J9Lm.jduGUuNTchhbX/zp.P2d2x6yOTSvqRVRGx.sNf6cYxVsq9s6', '6 Boulevard Pasteur, Saint-Gratien, 95, France', '0646139557', 'utilisateur');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`avisID`);

--
-- Index pour la table `chambre`
--
ALTER TABLE `chambre`
  ADD PRIMARY KEY (`chambreID`);

--
-- Index pour la table `historiqueresa`
--
ALTER TABLE `historiqueresa`
  ADD PRIMARY KEY (`historiqueID`),
  ADD KEY `reservation` (`reservationID`),
  ADD KEY `chambre` (`chambreID`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`reservationID`),
  ADD KEY ` Utilisateur` (`utilisateurID`);

--
-- Index pour la table `restaurant`
--
ALTER TABLE `restaurant`
  ADD PRIMARY KEY (`tableID`);

--
-- Index pour la table `salonmassage`
--
ALTER TABLE `salonmassage`
  ADD PRIMARY KEY (`serviceID`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`utilisateurID`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `avisID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `chambre`
--
ALTER TABLE `chambre`
  MODIFY `chambreID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `historiqueresa`
--
ALTER TABLE `historiqueresa`
  MODIFY `historiqueID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `reservationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table `restaurant`
--
ALTER TABLE `restaurant`
  MODIFY `tableID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `salonmassage`
--
ALTER TABLE `salonmassage`
  MODIFY `serviceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `utilisateurID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `historiqueresa`
--
ALTER TABLE `historiqueresa`
  ADD CONSTRAINT `chambre` FOREIGN KEY (`chambreID`) REFERENCES `chambre` (`chambreID`),
  ADD CONSTRAINT `reservation` FOREIGN KEY (`reservationID`) REFERENCES `reservation` (`reservationID`);

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT ` Utilisateur` FOREIGN KEY (`utilisateurID`) REFERENCES `utilisateur` (`utilisateurID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
