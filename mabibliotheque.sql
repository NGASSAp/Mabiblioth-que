-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 25 jan. 2026 à 00:46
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
-- Base de données : `mabibliotheque`
--

-- --------------------------------------------------------

--
-- Structure de la table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `image`, `genre`, `year`, `description`) VALUES
(1, 'Alice aux pays des merveilles', 'Lewis Carroll', 'alice au pays des merveilles.jpg', 'Fantaisie', 1865, 'Un classique de la littérature fantastique où Alice explore un monde merveilleux.'),
(2, 'Cuero Assassino', 'Hazel Diaz', 'cuero assassino.jpg', 'Romance pour ado', 2020, 'Une romance adolescente teintée de mystère et de danger.'),
(3, 'La Vague', 'Todd Strasser', 'la vague.jpg', 'Philosophie', 1981, 'Un roman inspiré d’une expérience réelle sur le conformisme et l’autorité.'),
(4, 'Pourquoi mon chat est gay', 'Leo Talano', 'chatgay.jpg', 'BD', 2019, 'Une bande dessinée humoristique et décalée.'),
(5, 'Les héritiers du silence', 'Alan Retman', 'heritiersilence.jpg', 'Romance', 2021, 'Une romance dramatique autour des secrets familiaux.'),
(6, 'Trop long', 'I.A. DICE', 'trop long.jpg', 'Romance pour ado', 2023, 'Un tome de la saga des frères Hayes, explorant les limites de l’amour.'),
(7, 'La Preuve', 'Stephan Allix', 'la preuve.jpg', 'Sociologie', 2017, 'Un essai sur la recherche de preuves de l’au-delà et les croyances humaines.'),
(8, 'Trop intense', 'I.A. DICE', 'trop intense.jpg', 'Romance pour ado', 2021, 'Un tome de la saga des frères Hayes, marqué par une passion brûlante.'),
(9, 'Dynastie Harriston', 'Nannou AD', 'romance.jpg', 'Romance pour ado', 2024, 'Une saga familiale mêlant romance et intrigues.'),
(10, 'Trop inacceptable', 'I.A. DICE', 'trop inaceptable.jpg', 'Romance pour ado', 2022, 'Un tome de la saga des frères Hayes, où l’amour défie les règles.'),
(11, 'Trop dur', 'I.A. DICE', 'trop dur.jpg', 'Romance pour ado', 2023, 'Un tome de la saga des frères Hayes, explorant la dureté des choix.'),
(12, 'Les grandes oubliées', 'Titiou Lecoq', 'oubliés.jpg', 'Comédie', 2021, 'Un essai humoristique et engagé sur les femmes oubliées de l’histoire.'),
(13, 'Leonid Petrov', 'Nannou AD', 'leonid.jpg', 'Romance pour ado', 2023, 'Une romance sombre autour du personnage de Leonid Petrov.'),
(14, 'Le journal d\'un prisonnier', 'Nicolas Sarkozy', 'prisonnier.jpg', 'Histoire', 2025, 'Un récit fictif autour de la captivité et de la réflexion politique.'),
(15, 'Trop gentil', 'I.A. DICE', 'trop gentil.jpg', 'Romance pour ado', 2022, 'Un tome de la saga des frères Hayes, où la douceur cache des tourments.'),
(16, 'Un automne pour te pardonner', 'Morgane Moncomble', 'automne.jpg', 'Romance', 2023, 'Premier tome de la saga Seasons, une romance où Camélia, avocate en devenir, retrouve Lou, son ancien bourreau, dans une enquête mêlant vengeance et sentiments.'),
(17, 'un hiver pour te succomber', 'Morgane Moncomble', 'hiver.jpg', 'romance', 2023, 'une patineuse professionnelle décide de redonner goût au patinage à son mentor au sombre passé'),
(18, 'un printemps pour te succomber', 'Lewis Carolle', 'printemps.jpg', 'romance', 2023, 'je ne connais pas');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(3, 'cxbfd', 'dupont@gmail.com', '$2y$10$V43OTQ1ozz.JM3B0GaeHz.AFo6ml5iMKzkI69M/cVmI.INBoX8Wf2'),
(4, 'Sagesse', 'sagessethessa@gmail.com', '$2y$10$M7r4Rvbp14RGyvfpKFhhD.6xB.kyYLzKbG1jPkqk26T14MDZM9q0K');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
