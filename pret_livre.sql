-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 13 mars 2026 à 17:58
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
-- Base de données : `pret_livre`
--

-- --------------------------------------------------------

--
-- Structure de la table `emprunts`
--

CREATE TABLE `emprunts` (
  `id_emprunt` int(11) NOT NULL,
  `livre_id` int(11) NOT NULL,
  `membre_id` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `emprunts`
--

INSERT INTO `emprunts` (`id_emprunt`, `livre_id`, `membre_id`, `date_debut`, `date_fin`) VALUES
(34, 10, 1, '2026-03-13', '2026-03-27'),
(35, 11, 1, '2026-03-13', '2026-03-27');

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

CREATE TABLE `livres` (
  `id_livre` int(11) NOT NULL,
  `titre_livre` varchar(100) NOT NULL,
  `categorie` enum('roman','aventure','bd','horreur','policiere') NOT NULL,
  `description_livre` text NOT NULL,
  `auteur_livre` varchar(50) NOT NULL,
  `etat_livre` enum('libre','emprunte') NOT NULL DEFAULT 'libre'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id_livre`, `titre_livre`, `categorie`, `description_livre`, `auteur_livre`, `etat_livre`) VALUES
(1, 'Petit Prince', 'bd', 'Ce conte philosophique raconte l\'histoire d\'un aviateur échoué dans le désert qui rencontre un jeune prince venu d\'un astéroïde, explorant des thèmes comme l\'amitié, l\'amour et la solitude à travers des rencontres poétiques et des illustrations charmantes. Publié en 1943, il reste l\'un des ouvrages les plus traduits au monde.', 'Antoine de Saint-Exupéry', 'libre'),
(2, 'Cent ans de solitude', 'aventure', 'décrit la saga de la famille Buendía sur sept générations dans la ville fictive de Macondo, mêlant réalisme magique, histoire et destin familial dans un style envoûtant.', 'Gabriel García Márquez', 'libre'),
(4, 'Madame Bovary d\'Honoré', 'roman', 'dépeint la vie d\'Emma Bovary, une femme provinciale en quête d\'amour et de passion, confrontée à la réalité décevante de son mariage, dans une critique acerbe de la société du XIXe siècle', 'Balzac', 'libre'),
(5, 'L\'Étrange Prédiction', 'roman', 'Ce livre raconte une enquête mystérieuse autour d\'une prédiction énigmatique qui se réalise de manière troublante, mêlant suspense, destins croisés et secrets enfouis', 'Gabrielle Clémence', 'libre'),
(6, 'La peste', 'roman', 'Roman existentialiste sur une épidémie dans une ville algérienne. Couverture classique : fond sombre avec titre blanc/gris et silhouette épurée.', ' Albert Camus', 'libre'),
(7, ' Parfum', 'policiere', 'Histoire d\'un meurtrier obsédé par les odeurs au XVIIIe siècle. Interface : flacon noir mystérieux sur fond beige, typographie élégante serif.', 'Patrick Süskind', 'libre'),
(8, 'Les aventure de Tintin', 'bd', 'Cette bande dessinée raconte les aventures du jeune reporter Tintin qui voyage à travers le monde pour résoudre des mystères et aider les autres. Accompagné de son chien Milou, il vit des aventures pleines d’action, d’humour et de suspense.', 'Hergé', 'libre'),
(9, 'L\'île au trésor', 'aventure', 'Ce roman raconte l’histoire de Jim Hawkins, un jeune garçon qui part à la recherche d’un trésor caché sur une île mystérieuse. Il devra affronter des pirates dangereux et vivre de nombreuses aventures en mer.', 'Robert Louis Stevenson', 'libre'),
(10, 'Meurtre dans l\'expresse Orient', 'policiere', 'Dans ce roman policier, le célèbre détective Hercule Poirot enquête sur un meurtre commis dans un train de luxe bloqué par la neige. Tous les passagers deviennent suspects, et Poirot doit découvrir la vérité.', 'Agatha Christie', 'emprunte'),
(11, 'Dracula', 'horreur', 'Ce roman raconte l’histoire du comte Dracula, un vampire mystérieux qui quitte son château de Transylvanie pour répandre la terreur en Angleterre. Plusieurs personnages vont tenter de l’arrêter avant qu’il ne fasse plus de victimes.', 'Bram Stoker', 'emprunte');

-- --------------------------------------------------------

--
-- Structure de la table `membre`
--

CREATE TABLE `membre` (
  `id_membre` int(11) NOT NULL,
  `nom_membre` varchar(50) NOT NULL,
  `prenom_membre` varchar(50) NOT NULL,
  `email_membre` varchar(100) NOT NULL,
  `role_membre` enum('admin','membre') NOT NULL,
  `mdp_membre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `membre`
--

INSERT INTO `membre` (`id_membre`, `nom_membre`, `prenom_membre`, `email_membre`, `role_membre`, `mdp_membre`) VALUES
(1, 'Kanto', 'Toky', 'kanto@gmail.com', 'membre', 'kanto'),
(2, 'Mendrika', 'Fanilo', 'mendrika@gmail.com', 'admin', 'mendrika');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `emprunts`
--
ALTER TABLE `emprunts`
  ADD PRIMARY KEY (`id_emprunt`),
  ADD KEY `livre_id` (`livre_id`),
  ADD KEY `membre_id` (`membre_id`);

--
-- Index pour la table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id_livre`);

--
-- Index pour la table `membre`
--
ALTER TABLE `membre`
  ADD PRIMARY KEY (`id_membre`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `emprunts`
--
ALTER TABLE `emprunts`
  MODIFY `id_emprunt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT pour la table `livres`
--
ALTER TABLE `livres`
  MODIFY `id_livre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `membre`
--
ALTER TABLE `membre`
  MODIFY `id_membre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `emprunts`
--
ALTER TABLE `emprunts`
  ADD CONSTRAINT `emprunts_ibfk_1` FOREIGN KEY (`livre_id`) REFERENCES `livres` (`id_livre`),
  ADD CONSTRAINT `emprunts_ibfk_2` FOREIGN KEY (`membre_id`) REFERENCES `membre` (`id_membre`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
