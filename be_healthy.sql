-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 07 déc. 2026 à 18:53
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `be_healthy`
--
CREATE DATABASE IF NOT EXISTS `be_healthy` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `be_healthy`;

-- --------------------------------------------------------

--
-- Structure de la table `bilanjournalier`
--

DROP TABLE IF EXISTS `bilanjournalier`;
CREATE TABLE IF NOT EXISTS `bilanjournalier` (
  `dateBilan` date NOT NULL,
  `nbRepas` int NOT NULL,
  `caloriesJour` float NOT NULL,
  `objCaloriesJour` float NOT NULL,
  `batterieCorporelle` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `exercice`
--

DROP TABLE IF EXISTS `exercice`;
CREATE TABLE IF NOT EXISTS `exercice` (
  `id_exercice` int NOT NULL AUTO_INCREMENT,
  `nomExercice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dureeMinutes` int NOT NULL,
  `difficulte` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `calBrulees` float NOT NULL,
  `lienVideo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_exercice`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `exercice`
--

INSERT INTO `exercice` (`id_exercice`, `nomExercice`, `dureeMinutes`, `difficulte`, `calBrulees`, `lienVideo`, `description`) VALUES
(1, 'Développé Couché', 15, 'Intermédiaire', 120, '', 'Allongé sur un banc, descends la barre jusqu\'à la poitrine puis pousse.'),
(2, 'Élévation Latérale', 10, 'Débutant', 65, '', 'Lève les haltères sur les côtés jusqu\'à hauteur d\'épaules.'),
(3, 'Pompes', 10, 'Débutant', 80, '', 'Garde le dos bien droit et fléchis les bras.'),
(4, 'Curl Biceps', 12, 'Débutant', 75, '', 'Garde les coudes collés au corps et remonte les haltères.'),
(5, 'Dips', 12, 'Intermédiaire', 95, '', 'Descends entre les barres parallèles puis pousse vers le haut.'),
(6, 'Crunch Abdominal', 10, 'Débutant', 60, '', 'Enroule le haut du buste sans tirer sur la nuque.'),
(7, 'Squat', 15, 'Intermédiaire', 110, '', 'Pousse les fesses en arrière et garde les talons au sol.'),
(8, 'Tractions', 12, 'Intermédiaire', 105, '', 'Tire ton menton au-dessus de la barre.');

-- --------------------------------------------------------

--
-- Structure de la table `exercice_muscle`
--

DROP TABLE IF EXISTS `exercice_muscle`;
CREATE TABLE IF NOT EXISTS `exercice_muscle` (
  `id_exercice` int NOT NULL,
  `id_muscle` int NOT NULL,
  PRIMARY KEY (`id_exercice`,`id_muscle`),
  KEY `id_muscle` (`id_muscle`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `exercice_muscle`
--

INSERT INTO `exercice_muscle` (`id_exercice`, `id_muscle`) VALUES
(1, 1),
(1, 4),
(2, 15),
(3, 1),
(3, 4),
(4, 3),
(5, 1),
(5, 4),
(6, 6),
(7, 12),
(8, 8);

-- --------------------------------------------------------

--
-- Structure de la table `favoris_exercice`
--

DROP TABLE IF EXISTS `favoris_exercice`;
CREATE TABLE IF NOT EXISTS `favoris_exercice` (
  `id_user` int NOT NULL,
  `id_exercice` int NOT NULL,
  PRIMARY KEY (`id_user`,`id_exercice`),
  KEY `id_exercice` (`id_exercice`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `favoris_seance`
--

DROP TABLE IF EXISTS `favoris_seance`;
CREATE TABLE IF NOT EXISTS `favoris_seance` (
  `id_user` int NOT NULL,
  `id_seance` int NOT NULL,
  PRIMARY KEY (`id_user`,`id_seance`),
  KEY `id_seance` (`id_seance`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ingredient`
--

DROP TABLE IF EXISTS `ingredient`;
CREATE TABLE IF NOT EXISTS `ingredient` (
  `id_ingredient` int NOT NULL AUTO_INCREMENT,
  `nomIngredient` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_ingredient`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ligue`
--

DROP TABLE IF EXISTS `ligue`;
CREATE TABLE IF NOT EXISTS `ligue` (
  `id_ligue` int NOT NULL,
  `nomLigue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `muscle`
--

DROP TABLE IF EXISTS `muscle`;
CREATE TABLE IF NOT EXISTS `muscle` (
  `id_muscle` int NOT NULL AUTO_INCREMENT,
  `nomMuscle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_muscle`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `muscle`
--

INSERT INTO `muscle` (`id_muscle`, `nomMuscle`) VALUES
(1, 'Pectoraux'),
(2, 'Épaules (Deltoïdes)'),
(3, 'Biceps'),
(4, 'Triceps'),
(5, 'Avant-bras'),
(6, 'Abdominaux'),
(7, 'Obliques'),
(8, 'Grand Dorsal'),
(9, 'Trapèzes'),
(10, 'Lombaires'),
(11, 'Fessiers'),
(12, 'Quadriceps'),
(13, 'Ischio-jambiers'),
(14, 'Mollets'),
(15, 'Épaules');

-- --------------------------------------------------------

--
-- Structure de la table `parametres`
--

DROP TABLE IF EXISTS `parametres`;
CREATE TABLE IF NOT EXISTS `parametres` (
  `id_param` int NOT NULL AUTO_INCREMENT,
  `notifHydratation` tinyint(1) NOT NULL,
  `notifSeance` tinyint(1) NOT NULL,
  `notifRepas` tinyint(1) NOT NULL,
  `langue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connectiviteMontre` tinyint(1) NOT NULL,
  `connectiviteBalance` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_param`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `repas`
--

DROP TABLE IF EXISTS `repas`;
CREATE TABLE IF NOT EXISTS `repas` (
  `id_repas` int NOT NULL AUTO_INCREMENT,
  `nomRepas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateConsommation` date NOT NULL,
  `lienRecetteExterne` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_repas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `seance`
--

DROP TABLE IF EXISTS `seance`;
CREATE TABLE IF NOT EXISTS `seance` (
  `id_seance` int NOT NULL AUTO_INCREMENT,
  `nomSeance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `datePrevue` date NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_seance`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `seance`
--

INSERT INTO `seance` (`id_seance`, `nomSeance`, `datePrevue`, `description`) VALUES
(1, 'Pecs & Triceps', '2026-12-02', '4x10 Développé Couché, 3x15 Pompes, 3x12 Dips.'),
(2, 'Leg Day', '2026-12-04', '4x10 Squat, 3x12 Fentes avant.'),
(3, 'Haut du Corps', '2026-12-06', '4x10 Développé Couché, 4x12 Élévations Latérales, 4x12 Curl Biceps, 4x8 Tractions.'),
(4, 'Core & Abs', '2026-12-08', '4x20 Crunch Abdominal, 3x45s Gainage planche.');

-- --------------------------------------------------------

--
-- Structure de la table `seance_exercice`
--

DROP TABLE IF EXISTS `seance_exercice`;
CREATE TABLE IF NOT EXISTS `seance_exercice` (
  `id_seance` int NOT NULL,
  `id_exercice` int NOT NULL,
  PRIMARY KEY (`id_seance`,`id_exercice`),
  KEY `id_exercice` (`id_exercice`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `seance_exercice`
--

INSERT INTO `seance_exercice` (`id_seance`, `id_exercice`) VALUES
(1, 1),
(1, 3),
(1, 5),
(2, 7),
(3, 1),
(3, 2),
(3, 4),
(3, 8),
(4, 6);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mdp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dateNaissance` date NOT NULL,
  `sexe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `poids` float NOT NULL,
  `taille` float NOT NULL,
  `pointsXP` int NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id_user`, `nom`, `prenom`, `email`, `mdp`, `dateNaissance`, `sexe`, `poids`, `taille`, `pointsXP`) VALUES
(1, 'Dupont', 'Lucas', 'lucas.dupont@gmail.com', 'lucas2026', '2005-04-14', 'Homme', 72, 178, 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
