-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 02 oct. 2025 à 20:23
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
-- Base de données : `benin_lodge`
--

-- --------------------------------------------------------

--
-- Structure de la table `hotels`
--

CREATE TABLE `hotels` (
  `id_hotel` int(11) NOT NULL,
  `nom_hotel` varchar(100) NOT NULL,
  `ville` varchar(50) NOT NULL,
  `adresse` varchar(200) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `etoiles` int(11) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `hotels`
--

INSERT INTO `hotels` (`id_hotel`, `nom_hotel`, `ville`, `adresse`, `telephone`, `email`, `etoiles`, `date_creation`) VALUES
(1, 'Golden Tulip Le Diplomate', 'Cotonou', 'Rue des Ambassade', '+229 21 30 40 51', 'contact@goldentulip.com', 4, '2025-10-01 23:58:58'),
(2, 'Azalai Hôtel de la Plage', 'Porto', 'Bord de mer', '+229 21 30 40 51', 'info@azalai.com', 3, '2025-10-01 23:58:58'),
(5, 'Freedom', 'Porto-Novo', 'Bénin, Porto-novo', '015878554', 'freedom@gmail.com', 3, '2025-10-02 11:16:04'),
(6, 'Palais orintale2', 'Porto novo', 'A14', '004789999', 'palais@gmail.com', 1, '2025-10-02 11:17:19'),
(10, 'AYELAWAJE', 'Porto novo', 'A14', '00188454', 'ayelawaje@gmail.com', 3, '2025-10-02 18:56:43');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id_reservation` int(11) NOT NULL,
  `nom_client` varchar(100) NOT NULL,
  `telephone_client` varchar(20) NOT NULL,
  `email_client` varchar(100) NOT NULL,
  `id_hotel` int(11) NOT NULL,
  `id_type` int(11) NOT NULL,
  `date_arrivee` date NOT NULL,
  `date_depart` date NOT NULL,
  `nombre_nuits` int(11) GENERATED ALWAYS AS (to_days(`date_depart`) - to_days(`date_arrivee`)) VIRTUAL,
  `montant_total` decimal(10,2) DEFAULT NULL,
  `statut` enum('confirmée','en_attente','annulée') DEFAULT 'en_attente',
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id_reservation`, `nom_client`, `telephone_client`, `email_client`, `id_hotel`, `id_type`, `date_arrivee`, `date_depart`, `montant_total`, `statut`, `date_creation`) VALUES
(1, 'AGBODJAN Koff', '+229 97 12 34 56', 'k.agbodjan@email.com', 1, 1, '2025-03-15', '2025-03-18', 75000.00, 'en_attente', '2025-10-01 23:58:59'),
(2, 'TOGNON Marie', '+229 96 78 91 23', 'm.tognon@email.com', 2, 3, '2025-03-20', '2025-03-25', 275000.00, 'confirmée', '2025-10-01 23:58:59'),
(3, 'HOUETO Jean', '+229 94 56 78 90', 'j.houeto@email.com', 2, 2, '2025-03-22', '2025-03-24', 70000.00, 'confirmée', '2025-10-01 23:58:59'),
(4, 'Segnon Augustin Alihouenou', '+22999529775', 'augustin2alihouenou@gmail.com', 2, 3, '2025-10-02', '2025-10-03', NULL, 'confirmée', '2025-10-02 00:03:16'),
(5, 'Alibinos', '+22999529775', 'ali@gmail.com', 1, 4, '2025-10-02', '2025-10-11', NULL, 'confirmée', '2025-10-02 09:40:33'),
(6, 'ARINLOYE Orden', '019987558', 'orden@gmail.com', 1, 2, '2025-10-02', '2025-10-11', NULL, 'confirmée', '2025-10-02 09:42:17'),
(7, 'Alvian', '019787551', 'alio@gmail.com', 1, 1, '2025-10-04', '2025-10-24', NULL, 'confirmée', '2025-10-02 10:13:50'),
(8, 'Mélaine', '0155877478', 'adio@gmail.com', 5, 4, '2025-10-02', '2025-10-25', 1955000.00, 'confirmée', '2025-10-02 11:28:46'),
(9, 'Carol', '017787784', 'carolbankole@gmail.com', 6, 4, '2025-10-02', '2025-10-25', NULL, 'annulée', '2025-10-02 11:32:38'),
(10, 'ARINLOYE Orden', '0185878999', 'orden@gmail.com', 2, 8, '2025-10-03', '2025-10-17', 182000.00, 'confirmée', '2025-10-02 17:53:55'),
(11, 'Victoire', '019844758', 'djidjoho@gmail.com', 10, 11, '2025-10-25', '2025-12-31', 1005000.00, 'confirmée', '2025-10-02 18:03:57');

-- --------------------------------------------------------

--
-- Structure de la table `types_chambres`
--

CREATE TABLE `types_chambres` (
  `id_type` int(11) NOT NULL,
  `nom_type` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `tarif_nuit` decimal(10,2) NOT NULL,
  `capacite_personnes` int(11) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `types_chambres`
--

INSERT INTO `types_chambres` (`id_type`, `nom_type`, `description`, `tarif_nuit`, `capacite_personnes`, `date_creation`) VALUES
(1, 'Chambre Standard', 'Chambre confortable avec lit double, salle de bain privée, TV et WiFi', 25000.00, 2, '2025-10-01 23:58:58'),
(2, 'Chambre Supérieure', 'Chambre spacieuse avec vue, mini-bar, climatisation et espace détente', 38000.00, 2, '2025-10-01 23:58:58'),
(3, 'Suite Junior', 'Suite avec salon séparé, kitchenette, et services VIP', 55000.00, 3, '2025-10-01 23:58:58'),
(4, 'Suite Présidentielle', 'Suite de luxe avec jacuzzi, terrasse privée et service en chambre 24h/24', 85000.00, 4, '2025-10-01 23:58:58'),
(5, 'Suite ', 'bon', 40000.00, 2, '2025-10-02 00:11:12'),
(7, 'Chambre Supérieure', 'climatisé', 4000.00, 3, '2025-10-02 15:07:29'),
(8, 'Chambre Supérieure', 'Propre', 13000.00, 2, '2025-10-02 15:10:21'),
(11, 'Chambre ', 'Propre, Climatisé ', 15000.00, 5, '2025-10-02 19:01:10');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id_hotel`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `id_hotel` (`id_hotel`),
  ADD KEY `id_type` (`id_type`);

--
-- Index pour la table `types_chambres`
--
ALTER TABLE `types_chambres`
  ADD PRIMARY KEY (`id_type`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id_hotel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `types_chambres`
--
ALTER TABLE `types_chambres`
  MODIFY `id_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hotels` (`id_hotel`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`id_type`) REFERENCES `types_chambres` (`id_type`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
