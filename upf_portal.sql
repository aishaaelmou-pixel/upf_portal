-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 09 juin 2026 à 10:03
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
-- Base de données : `upf_portal`
--

-- --------------------------------------------------------

--
-- Structure de la table `absences`
--

CREATE TABLE `absences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `session_type` varchar(255) DEFAULT NULL,
  `is_justified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `absences`
--

INSERT INTO `absences` (`id`, `student_id`, `module_id`, `date`, `session_type`, `is_justified`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-05-28', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(2, 1, 6, '2026-05-23', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(3, 1, 11, '2026-05-18', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(4, 2, 5, '2026-05-23', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(5, 2, 10, '2026-05-18', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(6, 3, 4, '2026-05-23', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(7, 3, 9, '2026-05-18', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(8, 4, 3, '2026-05-23', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(9, 4, 8, '2026-05-18', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(10, 5, 14, '2026-05-23', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(11, 5, 19, '2026-05-18', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(12, 5, 24, '2026-05-13', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(13, 6, 13, '2026-05-23', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(14, 6, 18, '2026-05-18', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(15, 6, 23, '2026-05-13', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(16, 7, 17, '2026-05-18', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(17, 7, 22, '2026-05-13', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(18, 8, 16, '2026-05-18', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(19, 8, 21, '2026-05-13', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(20, 9, 27, '2026-05-18', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(21, 9, 32, '2026-05-13', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(22, 10, 26, '2026-05-18', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(23, 10, 31, '2026-05-13', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(24, 10, 36, '2026-05-08', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(25, 11, 25, '2026-05-18', 'cours', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(26, 11, 30, '2026-05-13', 'td', 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(27, 11, 35, '2026-05-08', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(28, 12, 29, '2026-05-13', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(29, 12, 34, '2026-05-08', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(30, 13, 40, '2026-05-13', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(31, 13, 45, '2026-05-08', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(32, 14, 39, '2026-05-13', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(33, 14, 44, '2026-05-08', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(34, 15, 38, '2026-05-13', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(35, 15, 43, '2026-05-08', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(36, 15, 48, '2026-05-03', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(37, 16, 37, '2026-05-13', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(38, 16, 42, '2026-05-08', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(39, 16, 47, '2026-05-03', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(40, 17, 53, '2026-05-08', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(41, 17, 58, '2026-05-03', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(42, 18, 52, '2026-05-08', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(43, 18, 57, '2026-05-03', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(44, 19, 51, '2026-05-08', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(45, 19, 56, '2026-05-03', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(46, 20, 50, '2026-05-08', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(47, 20, 55, '2026-05-03', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(48, 21, 59, '2026-05-08', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(49, 21, 64, '2026-05-03', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(50, 22, 63, '2026-05-03', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(51, 22, 68, '2026-04-28', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(52, 23, 62, '2026-05-03', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(53, 23, 67, '2026-04-28', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(54, 24, 61, '2026-05-03', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(55, 24, 66, '2026-04-28', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(56, 25, 70, '2026-05-03', 'td', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(57, 25, 75, '2026-04-28', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(58, 26, 69, '2026-05-03', 'cours', 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(59, 26, 74, '2026-04-28', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(60, 27, 73, '2026-04-28', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(61, 27, 78, '2026-04-23', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(62, 28, 72, '2026-04-28', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(63, 28, 77, '2026-04-23', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(64, 29, 81, '2026-04-28', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(65, 29, 86, '2026-04-23', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(66, 30, 80, '2026-04-28', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(67, 30, 85, '2026-04-23', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(68, 31, 79, '2026-04-28', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(69, 31, 84, '2026-04-23', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(70, 32, 83, '2026-04-23', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(71, 32, 88, '2026-04-18', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(72, 33, 92, '2026-04-23', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(73, 33, 97, '2026-04-18', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(74, 34, 91, '2026-04-23', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(75, 34, 96, '2026-04-18', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(76, 35, 90, '2026-04-23', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(77, 35, 95, '2026-04-18', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(78, 36, 89, '2026-04-23', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(79, 36, 94, '2026-04-18', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(80, 37, 103, '2026-04-18', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(81, 38, 102, '2026-04-18', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(82, 39, 101, '2026-04-18', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(83, 39, 106, '2026-04-13', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(84, 40, 100, '2026-04-18', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(85, 40, 105, '2026-04-13', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(86, 41, 107, '2026-04-18', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(87, 41, 112, '2026-04-13', 'td', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(88, 42, 111, '2026-04-13', 'cours', 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(89, 43, 110, '2026-04-13', 'td', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(90, 44, 109, '2026-04-13', 'cours', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(91, 44, 114, '2026-04-08', 'td', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(92, 45, 116, '2026-04-13', 'td', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(93, 45, 121, '2026-04-08', 'cours', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(94, 46, 115, '2026-04-13', 'cours', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(95, 46, 120, '2026-04-08', 'td', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(96, 47, 119, '2026-04-08', 'cours', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(97, 48, 118, '2026-04-08', 'td', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(98, 49, 125, '2026-04-08', 'cours', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(99, 49, 130, '2026-04-03', 'td', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(100, 50, 124, '2026-04-08', 'td', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(101, 50, 129, '2026-04-03', 'cours', 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37');

-- --------------------------------------------------------

--
-- Structure de la table `absence_justifications`
--

CREATE TABLE `absence_justifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admin_requests`
--

CREATE TABLE `admin_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `tracking_token` varchar(255) DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `verification_hash` varchar(255) DEFAULT NULL,
  `signature_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `announcements`
--

INSERT INTO `announcements` (`id`, `module_id`, `professor_id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Bienvenue au module Algorithmique 1', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(2, 2, 2, 'Bienvenue au module Programmation C', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(3, 3, 3, 'Bienvenue au module Mathématiques 1', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(4, 4, 4, 'Bienvenue au module Architecture des ordinateurs', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(5, 5, 5, 'Bienvenue au module Anglais technique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(6, 6, 6, 'Bienvenue au module Communication', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(7, 7, 7, 'Bienvenue au module Algorithmique 2', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(8, 8, 8, 'Bienvenue au module Structures de données', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(9, 9, 9, 'Bienvenue au module Mathématiques 2', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(10, 10, 10, 'Bienvenue au module Systèmes d\'exploitation', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(11, 11, 11, 'Bienvenue au module Base de données', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(12, 12, 12, 'Bienvenue au module Python', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(13, 13, 13, 'Bienvenue au module Java', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(14, 14, 14, 'Bienvenue au module UML', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(15, 15, 15, 'Bienvenue au module Réseaux informatiques', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(16, 16, 16, 'Bienvenue au module Développement Web', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(17, 17, 17, 'Bienvenue au module Linux', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(18, 18, 18, 'Bienvenue au module Probabilités', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(19, 19, 19, 'Bienvenue au module Génie logiciel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(20, 20, 20, 'Bienvenue au module PHP/Laravel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(21, 21, 1, 'Bienvenue au module Administration réseau', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(22, 22, 2, 'Bienvenue au module Sécurité informatique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(23, 23, 3, 'Bienvenue au module Mobile Development', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(24, 24, 4, 'Bienvenue au module SQL Avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(25, 25, 5, 'Bienvenue au module Intelligence artificielle', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(26, 26, 6, 'Bienvenue au module Cloud Computing', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(27, 27, 7, 'Bienvenue au module Full Stack', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(28, 28, 8, 'Bienvenue au module Data Mining', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(29, 29, 9, 'Bienvenue au module API REST', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(30, 30, 10, 'Bienvenue au module UI/UX', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(31, 31, 11, 'Bienvenue au module Machine Learning', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(32, 32, 12, 'Bienvenue au module Big Data', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(33, 33, 13, 'Bienvenue au module Docker & DevOps', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(34, 34, 14, 'Bienvenue au module Cybersécurité', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(35, 35, 15, 'Bienvenue au module Projet informatique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(36, 36, 16, 'Bienvenue au module IoT', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(37, 37, 17, 'Bienvenue au module Deep Learning', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(38, 38, 18, 'Bienvenue au module Blockchain', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(39, 39, 19, 'Bienvenue au module Systèmes distribués', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(40, 40, 20, 'Bienvenue au module Microservices', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(41, 41, 1, 'Bienvenue au module Data Science', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(42, 42, 2, 'Bienvenue au module Gestion de projet', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(43, 43, 3, 'Bienvenue au module Architecture logicielle', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(44, 44, 4, 'Bienvenue au module CI/CD', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(45, 45, 5, 'Bienvenue au module Kubernetes', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(46, 46, 6, 'Bienvenue au module Business Intelligence', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(47, 47, 7, 'Bienvenue au module Entrepreneuriat', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(48, 48, 8, 'Bienvenue au module Projet avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(49, 49, 9, 'Bienvenue au module Stage professionnel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(50, 50, 10, 'Bienvenue au module PFE', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(51, 51, 11, 'Bienvenue au module Innovation digitale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(52, 52, 12, 'Bienvenue au module Audit informatique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(53, 53, 13, 'Bienvenue au module Technologies émergentes', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(54, 54, 14, 'Bienvenue au module Mémoire', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(55, 55, 15, 'Bienvenue au module Soutenance', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(56, 56, 16, 'Bienvenue au module Projet final IA', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(57, 57, 17, 'Bienvenue au module Management IT', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(58, 58, 18, 'Bienvenue au module Veille technologique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(59, 59, 19, 'Bienvenue au module Algorithmique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(60, 60, 20, 'Bienvenue au module Programmation C', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(61, 61, 1, 'Bienvenue au module Mathématiques', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(62, 62, 2, 'Bienvenue au module Physique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(63, 63, 3, 'Bienvenue au module Électronique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(64, 64, 4, 'Bienvenue au module C avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(65, 65, 5, 'Bienvenue au module Systèmes numériques', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(66, 66, 6, 'Bienvenue au module Microprocesseurs', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(67, 67, 7, 'Bienvenue au module Signaux', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(68, 68, 8, 'Bienvenue au module Linux', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(69, 69, 9, 'Bienvenue au module Microcontrôleurs', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(70, 70, 10, 'Bienvenue au module Électronique numérique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(71, 71, 11, 'Bienvenue au module C++', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(72, 72, 12, 'Bienvenue au module Temps réel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(73, 73, 13, 'Bienvenue au module Réseaux', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(74, 74, 14, 'Bienvenue au module Arduino', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(75, 75, 15, 'Bienvenue au module FPGA', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(76, 76, 16, 'Bienvenue au module Raspberry Pi', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(77, 77, 17, 'Bienvenue au module Capteurs', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(78, 78, 18, 'Bienvenue au module Actionneurs', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(79, 79, 19, 'Bienvenue au module Robotique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(80, 80, 20, 'Bienvenue au module IoT', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(81, 81, 1, 'Bienvenue au module Linux embarqué', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(82, 82, 2, 'Bienvenue au module Automobile embarquée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(83, 83, 3, 'Bienvenue au module Sécurité embarquée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(84, 84, 4, 'Bienvenue au module AI embarquée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(85, 85, 5, 'Bienvenue au module Communication sans fil', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(86, 86, 6, 'Bienvenue au module Edge Computing', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(87, 87, 7, 'Bienvenue au module Vision embarquée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(88, 88, 8, 'Bienvenue au module Projet', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(89, 89, 9, 'Bienvenue au module Smart Systems', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(90, 90, 10, 'Bienvenue au module Drone Systems', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(91, 91, 11, 'Bienvenue au module Deep Embedded', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(92, 92, 12, 'Bienvenue au module Cybersécurité', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(93, 93, 13, 'Bienvenue au module Cloud IoT', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(94, 94, 14, 'Bienvenue au module Temps réel avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(95, 95, 15, 'Bienvenue au module ARM Architecture', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(96, 96, 16, 'Bienvenue au module Protocoles IoT', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(97, 97, 17, 'Bienvenue au module Projet industriel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(98, 98, 18, 'Bienvenue au module Stage', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(99, 99, 19, 'Bienvenue au module PFE', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(100, 100, 20, 'Bienvenue au module Innovation embarquée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(101, 101, 1, 'Bienvenue au module Véhicules intelligents', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(102, 102, 2, 'Bienvenue au module Industrie 4.0', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(103, 103, 3, 'Bienvenue au module Soutenance', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(104, 104, 4, 'Bienvenue au module Projet IA embarquée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(105, 105, 5, 'Bienvenue au module Smart Robotics', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(106, 106, 6, 'Bienvenue au module Management industriel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(107, 107, 7, 'Bienvenue au module Économie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(108, 108, 8, 'Bienvenue au module Comptabilité', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(109, 109, 9, 'Bienvenue au module Marketing', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(110, 110, 10, 'Bienvenue au module Communication', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(111, 111, 11, 'Bienvenue au module Finance', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(112, 112, 12, 'Bienvenue au module Management', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(113, 113, 13, 'Bienvenue au module Statistiques', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(114, 114, 14, 'Bienvenue au module Mathématiques financières', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(115, 115, 15, 'Bienvenue au module Ressources humaines', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(116, 116, 16, 'Bienvenue au module Commerce international', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(117, 117, 17, 'Bienvenue au module Fiscalité', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(118, 118, 18, 'Bienvenue au module E-commerce', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(119, 119, 19, 'Bienvenue au module Business Intelligence', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(120, 120, 20, 'Bienvenue au module Gestion projet', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(121, 121, 1, 'Bienvenue au module Analyse financière', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(122, 122, 2, 'Bienvenue au module Droit des affaires', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(123, 123, 3, 'Bienvenue au module Leadership', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(124, 124, 4, 'Bienvenue au module Supply Chain', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(125, 125, 5, 'Bienvenue au module Digital Marketing', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(126, 126, 6, 'Bienvenue au module Innovation', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(127, 127, 7, 'Bienvenue au module Entrepreneuriat', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(128, 128, 8, 'Bienvenue au module Startup Management', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(129, 129, 9, 'Bienvenue au module CRM', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(130, 130, 10, 'Bienvenue au module Business Analytics', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(131, 131, 11, 'Bienvenue au module Management stratégique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(132, 132, 12, 'Bienvenue au module Intelligence économique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(133, 133, 13, 'Bienvenue au module Audit', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(134, 134, 14, 'Bienvenue au module Gestion risques', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(135, 135, 15, 'Bienvenue au module Data Business', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(136, 136, 16, 'Bienvenue au module Finance avancée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(137, 137, 17, 'Bienvenue au module Transformation digitale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(138, 138, 18, 'Bienvenue au module Stage', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(139, 139, 19, 'Bienvenue au module Projet Business', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(140, 140, 20, 'Bienvenue au module PFE', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(141, 141, 1, 'Bienvenue au module Consulting', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(142, 142, 2, 'Bienvenue au module Management international', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(143, 143, 3, 'Bienvenue au module Soutenance', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(144, 144, 4, 'Bienvenue au module Stage professionnel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(145, 145, 5, 'Bienvenue au module Innovation Business', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(146, 146, 6, 'Bienvenue au module Leadership avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(147, 147, 7, 'Bienvenue au module Dessin architectural', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(148, 148, 8, 'Bienvenue au module Géométrie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(149, 149, 9, 'Bienvenue au module Arts plastiques', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(150, 150, 10, 'Bienvenue au module Histoire architecture', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(151, 151, 11, 'Bienvenue au module Perspective', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(152, 152, 12, 'Bienvenue au module Design intérieur', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(153, 153, 13, 'Bienvenue au module Matériaux construction', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(154, 154, 14, 'Bienvenue au module DAO', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(155, 155, 15, 'Bienvenue au module Urbanisme', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(156, 156, 16, 'Bienvenue au module Architecture résidentielle', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(157, 157, 17, 'Bienvenue au module Structures', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(158, 158, 18, 'Bienvenue au module Paysagisme', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(159, 159, 19, 'Bienvenue au module BIM', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(160, 160, 20, 'Bienvenue au module Architecture commerciale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(161, 161, 1, 'Bienvenue au module Modélisation 3D', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(162, 162, 2, 'Bienvenue au module Construction durable', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(163, 163, 3, 'Bienvenue au module Smart Cities', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(164, 164, 4, 'Bienvenue au module Patrimoine architectural', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(165, 165, 5, 'Bienvenue au module VR Architecture', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(166, 166, 6, 'Bienvenue au module Design urbain', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(167, 167, 7, 'Bienvenue au module Architecture avancée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(168, 168, 8, 'Bienvenue au module Gestion projet', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(169, 169, 9, 'Bienvenue au module Architecture écologique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(170, 170, 10, 'Bienvenue au module Stage', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(171, 171, 11, 'Bienvenue au module Urbanisme avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(172, 172, 12, 'Bienvenue au module BIM avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(173, 173, 13, 'Bienvenue au module Architecture moderne', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(174, 174, 14, 'Bienvenue au module Structures complexes', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(175, 175, 15, 'Bienvenue au module Architecture hospitalière', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(176, 176, 16, 'Bienvenue au module Architecture intelligente', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(177, 177, 17, 'Bienvenue au module Projet urbain', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(178, 178, 18, 'Bienvenue au module Stage', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(179, 179, 19, 'Bienvenue au module Projet architectural', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(180, 180, 20, 'Bienvenue au module Cabinet architecture', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(181, 181, 1, 'Bienvenue au module Innovation design', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(182, 182, 2, 'Bienvenue au module Smart Building', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(183, 183, 3, 'Bienvenue au module Projet urbain avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(184, 184, 4, 'Bienvenue au module Management architecture', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(185, 185, 5, 'Bienvenue au module Stage professionnel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(186, 186, 6, 'Bienvenue au module Pré-PFE', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(187, 187, 7, 'Bienvenue au module PFE', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(188, 188, 8, 'Bienvenue au module Mémoire', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(189, 189, 9, 'Bienvenue au module Recherche architecture', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(190, 190, 10, 'Bienvenue au module Architecture internationale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(191, 191, 11, 'Bienvenue au module Soutenance', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(192, 192, 12, 'Bienvenue au module Projet final', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(193, 193, 13, 'Bienvenue au module Entrepreneuriat architecture', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(194, 194, 14, 'Bienvenue au module Urbanisme durable', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(195, 195, 15, 'Bienvenue au module Anatomie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(196, 196, 16, 'Bienvenue au module Biologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(197, 197, 17, 'Bienvenue au module Chimie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(198, 198, 18, 'Bienvenue au module Histologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(199, 199, 19, 'Bienvenue au module Physiologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(200, 200, 20, 'Bienvenue au module Biochimie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(201, 201, 1, 'Bienvenue au module Microbiologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(202, 202, 2, 'Bienvenue au module Santé publique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(203, 203, 3, 'Bienvenue au module Pharmacologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(204, 204, 4, 'Bienvenue au module Radiologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(205, 205, 5, 'Bienvenue au module Pathologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(206, 206, 6, 'Bienvenue au module Matériaux dentaires', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(207, 207, 7, 'Bienvenue au module Dentisterie conservatrice', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(208, 208, 8, 'Bienvenue au module Endodontie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(209, 209, 9, 'Bienvenue au module Chirurgie buccale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(210, 210, 10, 'Bienvenue au module Prothèse', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(211, 211, 11, 'Bienvenue au module Orthodontie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(212, 212, 12, 'Bienvenue au module Implantologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(213, 213, 13, 'Bienvenue au module Pédodontie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(214, 214, 14, 'Bienvenue au module Parodontologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(215, 215, 15, 'Bienvenue au module Clinique dentaire', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(216, 216, 16, 'Bienvenue au module Esthétique dentaire', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(217, 217, 17, 'Bienvenue au module Stage clinique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(218, 218, 18, 'Bienvenue au module Cas médicaux', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(219, 219, 19, 'Bienvenue au module Chirurgie avancée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(220, 220, 20, 'Bienvenue au module Diagnostic', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(221, 221, 1, 'Bienvenue au module Imagerie dentaire', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(222, 222, 2, 'Bienvenue au module Santé bucco-dentaire', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(223, 223, 3, 'Bienvenue au module Stage hospitalier', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(224, 224, 4, 'Bienvenue au module Orthodontie avancée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(225, 225, 5, 'Bienvenue au module Implantologie avancée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(226, 226, 6, 'Bienvenue au module Recherche', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(227, 227, 7, 'Bienvenue au module Clinique avancée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(228, 228, 8, 'Bienvenue au module Cas complexes', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(229, 229, 9, 'Bienvenue au module Gestion cabinet', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(230, 230, 10, 'Bienvenue au module PFE', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(231, 231, 11, 'Bienvenue au module Internat', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(232, 232, 12, 'Bienvenue au module Stage professionnel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(233, 233, 13, 'Bienvenue au module Projet médical', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(234, 234, 14, 'Bienvenue au module Soutenance', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(235, 235, 15, 'Bienvenue au module Recherche médicale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(236, 236, 16, 'Bienvenue au module Cas cliniques avancés', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(237, 237, 17, 'Bienvenue au module Chirurgie spécialisée', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(238, 238, 18, 'Bienvenue au module Innovation médicale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(239, 239, 19, 'Bienvenue au module Soutenance finale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(240, 240, 20, 'Bienvenue au module Projet final', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(241, 241, 1, 'Bienvenue au module Gestion clinique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(242, 242, 2, 'Bienvenue au module Éthique médicale', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(243, 243, 3, 'Bienvenue au module Mathématiques', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(244, 244, 4, 'Bienvenue au module Physique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(245, 245, 5, 'Bienvenue au module Dessin technique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(246, 246, 6, 'Bienvenue au module Chimie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(247, 247, 7, 'Bienvenue au module Informatique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(248, 248, 8, 'Bienvenue au module Communication', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(249, 249, 9, 'Bienvenue au module Résistance des matériaux', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(250, 250, 10, 'Bienvenue au module Topographie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(251, 251, 11, 'Bienvenue au module Mécanique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(252, 252, 12, 'Bienvenue au module Géologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(253, 253, 13, 'Bienvenue au module DAO/CAO', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(254, 254, 14, 'Bienvenue au module Anglais technique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(255, 255, 15, 'Bienvenue au module Béton armé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(256, 256, 16, 'Bienvenue au module Hydraulique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49');
INSERT INTO `announcements` (`id`, `module_id`, `professor_id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(257, 257, 17, 'Bienvenue au module Construction métallique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(258, 258, 18, 'Bienvenue au module Géotechnique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(259, 259, 19, 'Bienvenue au module Matériaux de construction', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(260, 260, 20, 'Bienvenue au module Mécanique des sols', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(261, 261, 1, 'Bienvenue au module Structures', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(262, 262, 2, 'Bienvenue au module Routes', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(263, 263, 3, 'Bienvenue au module Assainissement', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(264, 264, 4, 'Bienvenue au module Urbanisme', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(265, 265, 5, 'Bienvenue au module Ponts', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(266, 266, 6, 'Bienvenue au module Barrages', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(267, 267, 7, 'Bienvenue au module Calcul des structures', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(268, 268, 8, 'Bienvenue au module BIM', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(269, 269, 9, 'Bienvenue au module Génie parasismique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(270, 270, 10, 'Bienvenue au module Transport', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(271, 271, 11, 'Bienvenue au module Gestion de chantier', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(272, 272, 12, 'Bienvenue au module Construction durable', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(273, 273, 13, 'Bienvenue au module VRD', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(274, 274, 14, 'Bienvenue au module Projet génie civil', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(275, 275, 15, 'Bienvenue au module Structures avancées', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(276, 276, 16, 'Bienvenue au module Management de projet', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(277, 277, 17, 'Bienvenue au module Architecture technique', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(278, 278, 18, 'Bienvenue au module Estimation des coûts', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(279, 279, 19, 'Bienvenue au module Hydrologie', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(280, 280, 20, 'Bienvenue au module BIM avancé', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(281, 281, 1, 'Bienvenue au module Sécurité chantier', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(282, 282, 2, 'Bienvenue au module Génie environnemental', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(283, 283, 3, 'Bienvenue au module Ouvrages spéciaux', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(284, 284, 4, 'Bienvenue au module Stage', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(285, 285, 5, 'Bienvenue au module PFE', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(286, 286, 6, 'Bienvenue au module Stage professionnel', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(287, 287, 7, 'Bienvenue au module Smart Construction', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(288, 288, 8, 'Bienvenue au module Audit bâtiment', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(289, 289, 9, 'Bienvenue au module Soutenance', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(290, 290, 10, 'Bienvenue au module Expertise bâtiment', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(291, 291, 11, 'Bienvenue au module Management BTP', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(292, 292, 12, 'Bienvenue au module Innovation construction', 'Chers étudiants, bienvenue dans ce module. Toutes les ressources et vidéos seront postées ici.', '2026-05-28 00:47:51', '2026-05-28 00:47:51');

-- --------------------------------------------------------

--
-- Structure de la table `assignments`
--

CREATE TABLE `assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attendance_session_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `is_present` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `attendance_sessions`
--

CREATE TABLE `attendance_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `attendance_sessions`
--

INSERT INTO `attendance_sessions` (`id`, `module_id`, `professor_id`, `date`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(2, 2, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(3, 3, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(4, 4, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(5, 5, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(6, 6, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(7, 7, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(8, 8, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(9, 9, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(10, 10, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(11, 11, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(12, 12, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(13, 13, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(14, 14, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(15, 15, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(16, 16, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(17, 17, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(18, 18, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(19, 19, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(20, 20, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(21, 21, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(22, 22, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(23, 23, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(24, 24, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(25, 25, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(26, 26, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(27, 27, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(28, 28, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(29, 29, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(30, 30, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(31, 31, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(32, 32, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(33, 33, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(34, 34, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(35, 35, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(36, 36, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(37, 37, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(38, 38, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(39, 39, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(40, 40, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(41, 41, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(42, 42, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(43, 43, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(44, 44, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(45, 45, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(46, 46, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(47, 47, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(48, 48, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(49, 49, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(50, 50, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(51, 51, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(52, 52, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(53, 53, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(54, 54, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(55, 55, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(56, 56, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(57, 57, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(58, 58, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(59, 59, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(60, 60, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(61, 61, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(62, 62, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(63, 63, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(64, 64, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(65, 65, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(66, 66, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(67, 67, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(68, 68, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(69, 69, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(70, 70, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(71, 71, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(72, 72, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(73, 73, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(74, 74, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(75, 75, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(76, 76, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(77, 77, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(78, 78, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(79, 79, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(80, 80, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(81, 81, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(82, 82, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(83, 83, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(84, 84, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(85, 85, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(86, 86, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(87, 87, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(88, 88, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(89, 89, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(90, 90, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(91, 91, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(92, 92, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(93, 93, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(94, 94, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(95, 95, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(96, 96, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(97, 97, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(98, 98, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(99, 99, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(100, 100, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(101, 101, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(102, 102, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(103, 103, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(104, 104, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(105, 105, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(106, 106, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(107, 107, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(108, 108, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(109, 109, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(110, 110, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(111, 111, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(112, 112, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(113, 113, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(114, 114, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(115, 115, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(116, 116, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(117, 117, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(118, 118, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(119, 119, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(120, 120, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(121, 121, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(122, 122, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(123, 123, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(124, 124, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(125, 125, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(126, 126, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(127, 127, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(128, 128, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(129, 129, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(130, 130, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(131, 131, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(132, 132, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(133, 133, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(134, 134, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(135, 135, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(136, 136, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(137, 137, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(138, 138, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(139, 139, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(140, 140, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(141, 141, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(142, 142, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(143, 143, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(144, 144, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(145, 145, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(146, 146, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(147, 147, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(148, 148, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(149, 149, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(150, 150, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(151, 151, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(152, 152, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(153, 153, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(154, 154, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(155, 155, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(156, 156, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(157, 157, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(158, 158, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(159, 159, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(160, 160, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(161, 161, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(162, 162, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(163, 163, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(164, 164, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(165, 165, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(166, 166, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(167, 167, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(168, 168, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(169, 169, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(170, 170, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(171, 171, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(172, 172, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(173, 173, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(174, 174, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(175, 175, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(176, 176, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(177, 177, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(178, 178, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(179, 179, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(180, 180, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(181, 181, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(182, 182, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(183, 183, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(184, 184, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(185, 185, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(186, 186, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(187, 187, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(188, 188, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(189, 189, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(190, 190, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(191, 191, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(192, 192, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(193, 193, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(194, 194, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(195, 195, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(196, 196, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(197, 197, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(198, 198, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(199, 199, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(200, 200, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(201, 201, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(202, 202, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(203, 203, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(204, 204, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(205, 205, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(206, 206, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(207, 207, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(208, 208, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(209, 209, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(210, 210, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(211, 211, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(212, 212, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(213, 213, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(214, 214, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(215, 215, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(216, 216, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(217, 217, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(218, 218, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(219, 219, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(220, 220, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(221, 221, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(222, 222, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(223, 223, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(224, 224, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(225, 225, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(226, 226, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(227, 227, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(228, 228, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(229, 229, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(230, 230, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(231, 231, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(232, 232, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(233, 233, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(234, 234, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(235, 235, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(236, 236, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(237, 237, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(238, 238, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(239, 239, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(240, 240, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(241, 241, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(242, 242, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(243, 243, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(244, 244, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(245, 245, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(246, 246, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(247, 247, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(248, 248, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(249, 249, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(250, 250, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(251, 251, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(252, 252, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(253, 253, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(254, 254, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(255, 255, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(256, 256, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(257, 257, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(258, 258, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(259, 259, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(260, 260, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(261, 261, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(262, 262, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(263, 263, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(264, 264, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(265, 265, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(266, 266, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(267, 267, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(268, 268, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(269, 269, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(270, 270, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(271, 271, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(272, 272, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(273, 273, 13, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(274, 274, 14, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(275, 275, 15, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(276, 276, 16, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(277, 277, 17, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(278, 278, 18, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(279, 279, 19, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(280, 280, 20, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(281, 281, 1, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(282, 282, 2, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(283, 283, 3, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(284, 284, 4, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(285, 285, 5, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(286, 286, 6, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(287, 287, 7, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(288, 288, 8, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(289, 289, 9, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(290, 290, 10, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(291, 291, 11, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(292, 292, 12, '2026-05-27', '08:30:00', '10:30:00', '2026-05-28 00:47:51', '2026-05-28 00:47:51');

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `comments`
--

INSERT INTO `comments` (`id`, `module_id`, `user_id`, `content`, `parent_id`, `created_at`, `updated_at`) VALUES
(1, 1, 22, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(2, 1, 23, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(3, 1, 24, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(4, 1, 25, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(5, 13, 26, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(6, 13, 27, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(7, 13, 28, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(8, 13, 29, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(9, 25, 30, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(10, 25, 31, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(11, 25, 32, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(12, 25, 33, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(13, 37, 34, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(14, 37, 35, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(15, 37, 36, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(16, 37, 37, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(17, 49, 38, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(18, 49, 39, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(19, 49, 40, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(20, 49, 41, 'Merci pour ce cours très clair !', NULL, '2026-05-28 00:47:51', '2026-05-28 00:47:51');

-- --------------------------------------------------------

--
-- Structure de la table `course_materials`
--

CREATE TABLE `course_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'document',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `course_materials`
--

INSERT INTO `course_materials` (`id`, `module_id`, `professor_id`, `title`, `file_path`, `type`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(2, 1, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(3, 2, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(4, 2, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(5, 3, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(6, 3, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(7, 4, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(8, 4, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(9, 5, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(10, 5, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(11, 6, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(12, 6, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(13, 7, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(14, 7, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(15, 8, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(16, 8, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(17, 9, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(18, 9, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(19, 10, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(20, 10, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(21, 11, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(22, 11, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(23, 12, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(24, 12, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(25, 13, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(26, 13, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(27, 14, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(28, 14, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(29, 15, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(30, 15, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(31, 16, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(32, 16, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(33, 17, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(34, 17, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(35, 18, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(36, 18, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(37, 19, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(38, 19, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(39, 20, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(40, 20, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(41, 21, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(42, 21, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(43, 22, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(44, 22, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(45, 23, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(46, 23, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(47, 24, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(48, 24, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(49, 25, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(50, 25, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(51, 26, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(52, 26, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(53, 27, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(54, 27, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(55, 28, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(56, 28, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(57, 29, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(58, 29, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(59, 30, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(60, 30, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(61, 31, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(62, 31, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(63, 32, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(64, 32, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(65, 33, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(66, 33, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(67, 34, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(68, 34, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(69, 35, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(70, 35, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(71, 36, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(72, 36, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(73, 37, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(74, 37, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(75, 38, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(76, 38, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(77, 39, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(78, 39, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(79, 40, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(80, 40, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(81, 41, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(82, 41, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(83, 42, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(84, 42, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(85, 43, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(86, 43, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(87, 44, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(88, 44, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(89, 45, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(90, 45, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(91, 46, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(92, 46, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(93, 47, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(94, 47, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(95, 48, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(96, 48, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(97, 49, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(98, 49, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(99, 50, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(100, 50, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(101, 51, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(102, 51, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(103, 52, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(104, 52, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(105, 53, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(106, 53, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(107, 54, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(108, 54, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(109, 55, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(110, 55, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(111, 56, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(112, 56, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(113, 57, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(114, 57, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(115, 58, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(116, 58, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(117, 59, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(118, 59, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(119, 60, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(120, 60, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(121, 61, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(122, 61, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(123, 62, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(124, 62, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(125, 63, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(126, 63, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(127, 64, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(128, 64, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(129, 65, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(130, 65, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(131, 66, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(132, 66, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(133, 67, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(134, 67, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(135, 68, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(136, 68, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(137, 69, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(138, 69, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(139, 70, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(140, 70, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(141, 71, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(142, 71, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(143, 72, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(144, 72, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(145, 73, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(146, 73, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(147, 74, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(148, 74, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(149, 75, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(150, 75, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(151, 76, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(152, 76, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(153, 77, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(154, 77, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(155, 78, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(156, 78, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(157, 79, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(158, 79, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(159, 80, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(160, 80, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(161, 81, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(162, 81, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(163, 82, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(164, 82, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(165, 83, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(166, 83, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(167, 84, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(168, 84, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(169, 85, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(170, 85, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(171, 86, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(172, 86, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(173, 87, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(174, 87, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(175, 88, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(176, 88, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(177, 89, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(178, 89, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(179, 90, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(180, 90, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(181, 91, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(182, 91, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(183, 92, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(184, 92, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(185, 93, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(186, 93, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(187, 94, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(188, 94, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(189, 95, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(190, 95, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(191, 96, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(192, 96, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(193, 97, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(194, 97, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(195, 98, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(196, 98, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(197, 99, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(198, 99, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(199, 100, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(200, 100, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(201, 101, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(202, 101, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(203, 102, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(204, 102, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(205, 103, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(206, 103, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(207, 104, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(208, 104, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(209, 105, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(210, 105, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(211, 106, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(212, 106, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(213, 107, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(214, 107, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(215, 108, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(216, 108, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(217, 109, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(218, 109, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(219, 110, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(220, 110, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(221, 111, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(222, 111, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(223, 112, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(224, 112, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(225, 113, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(226, 113, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(227, 114, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(228, 114, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(229, 115, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(230, 115, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(231, 116, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(232, 116, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(233, 117, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(234, 117, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(235, 118, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(236, 118, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(237, 119, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(238, 119, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(239, 120, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(240, 120, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(241, 121, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(242, 121, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(243, 122, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(244, 122, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(245, 123, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(246, 123, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(247, 124, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(248, 124, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(249, 125, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(250, 125, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(251, 126, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(252, 126, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(253, 127, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(254, 127, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(255, 128, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(256, 128, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(257, 129, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(258, 129, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(259, 130, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(260, 130, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(261, 131, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(262, 131, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(263, 132, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(264, 132, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(265, 133, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(266, 133, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(267, 134, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(268, 134, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(269, 135, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(270, 135, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(271, 136, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(272, 136, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(273, 137, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(274, 137, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(275, 138, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(276, 138, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(277, 139, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(278, 139, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(279, 140, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(280, 140, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(281, 141, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(282, 141, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(283, 142, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(284, 142, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(285, 143, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(286, 143, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(287, 144, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(288, 144, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(289, 145, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(290, 145, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(291, 146, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(292, 146, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(293, 147, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(294, 147, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(295, 148, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(296, 148, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(297, 149, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(298, 149, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(299, 150, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(300, 150, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(301, 151, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(302, 151, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(303, 152, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(304, 152, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(305, 153, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(306, 153, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(307, 154, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(308, 154, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(309, 155, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(310, 155, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(311, 156, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(312, 156, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(313, 157, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(314, 157, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(315, 158, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(316, 158, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(317, 159, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(318, 159, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(319, 160, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(320, 160, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(321, 161, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(322, 161, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(323, 162, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(324, 162, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(325, 163, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(326, 163, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(327, 164, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(328, 164, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(329, 165, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(330, 165, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(331, 166, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(332, 166, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(333, 167, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(334, 167, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(335, 168, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(336, 168, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(337, 169, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(338, 169, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(339, 170, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(340, 170, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(341, 171, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(342, 171, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(343, 172, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(344, 172, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(345, 173, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(346, 173, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(347, 174, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(348, 174, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(349, 175, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(350, 175, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(351, 176, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(352, 176, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(353, 177, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(354, 177, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(355, 178, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(356, 178, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(357, 179, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(358, 179, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(359, 180, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(360, 180, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(361, 181, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(362, 181, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(363, 182, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(364, 182, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(365, 183, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(366, 183, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(367, 184, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(368, 184, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(369, 185, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(370, 185, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(371, 186, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(372, 186, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(373, 187, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(374, 187, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(375, 188, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(376, 188, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(377, 189, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(378, 189, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(379, 190, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(380, 190, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(381, 191, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(382, 191, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(383, 192, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(384, 192, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(385, 193, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(386, 193, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(387, 194, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(388, 194, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(389, 195, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(390, 195, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(391, 196, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(392, 196, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(393, 197, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(394, 197, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(395, 198, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(396, 198, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(397, 199, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(398, 199, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(399, 200, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(400, 200, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(401, 201, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(402, 201, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(403, 202, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(404, 202, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(405, 203, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(406, 203, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(407, 204, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(408, 204, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(409, 205, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(410, 205, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(411, 206, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46');
INSERT INTO `course_materials` (`id`, `module_id`, `professor_id`, `title`, `file_path`, `type`, `created_at`, `updated_at`) VALUES
(412, 206, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(413, 207, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(414, 207, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(415, 208, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(416, 208, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(417, 209, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(418, 209, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(419, 210, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(420, 210, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(421, 211, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(422, 211, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(423, 212, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(424, 212, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(425, 213, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(426, 213, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(427, 214, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(428, 214, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(429, 215, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(430, 215, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(431, 216, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(432, 216, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(433, 217, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(434, 217, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(435, 218, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(436, 218, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(437, 219, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(438, 219, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(439, 220, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(440, 220, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(441, 221, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(442, 221, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(443, 222, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(444, 222, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(445, 223, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(446, 223, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(447, 224, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(448, 224, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(449, 225, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(450, 225, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(451, 226, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(452, 226, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(453, 227, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(454, 227, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(455, 228, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(456, 228, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(457, 229, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(458, 229, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(459, 230, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(460, 230, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(461, 231, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(462, 231, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(463, 232, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(464, 232, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(465, 233, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(466, 233, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(467, 234, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(468, 234, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(469, 235, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(470, 235, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(471, 236, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(472, 236, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(473, 237, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(474, 237, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(475, 238, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(476, 238, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(477, 239, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(478, 239, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(479, 240, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(480, 240, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(481, 241, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(482, 241, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(483, 242, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(484, 242, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(485, 243, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(486, 243, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(487, 244, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(488, 244, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(489, 245, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(490, 245, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(491, 246, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(492, 246, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(493, 247, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(494, 247, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(495, 248, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(496, 248, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(497, 249, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(498, 249, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(499, 250, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(500, 250, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(501, 251, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(502, 251, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(503, 252, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(504, 252, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(505, 253, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(506, 253, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(507, 254, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(508, 254, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(509, 255, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(510, 255, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(511, 256, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(512, 256, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(513, 257, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(514, 257, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(515, 258, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(516, 258, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(517, 259, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(518, 259, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(519, 260, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(520, 260, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(521, 261, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(522, 261, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(523, 262, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(524, 262, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(525, 263, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(526, 263, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(527, 264, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(528, 264, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(529, 265, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(530, 265, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(531, 266, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(532, 266, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(533, 267, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(534, 267, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(535, 268, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(536, 268, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(537, 269, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(538, 269, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(539, 270, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(540, 270, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(541, 271, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(542, 271, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(543, 272, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(544, 272, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(545, 273, 13, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(546, 273, 13, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(547, 274, 14, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(548, 274, 14, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(549, 275, 15, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(550, 275, 15, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(551, 276, 16, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(552, 276, 16, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(553, 277, 17, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(554, 277, 17, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(555, 278, 18, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(556, 278, 18, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(557, 279, 19, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(558, 279, 19, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(559, 280, 20, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(560, 280, 20, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(561, 281, 1, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(562, 281, 1, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(563, 282, 2, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(564, 282, 2, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(565, 283, 3, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(566, 283, 3, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(567, 284, 4, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(568, 284, 4, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(569, 285, 5, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(570, 285, 5, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(571, 286, 6, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(572, 286, 6, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(573, 287, 7, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(574, 287, 7, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(575, 288, 8, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(576, 288, 8, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(577, 289, 9, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(578, 289, 9, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(579, 290, 10, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(580, 290, 10, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(581, 291, 11, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(582, 291, 11, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(583, 292, 12, 'Support de Cours - Chapitre 1', 'materials/sample-cours.pdf', 'cours', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(584, 292, 12, 'TD 1 - Exercices', 'materials/sample-td.pdf', 'td', '2026-05-28 00:47:51', '2026-05-28 00:47:51');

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
-- Structure de la table `filieres`
--

CREATE TABLE `filieres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `filieres`
--

INSERT INTO `filieres` (`id`, `name`, `code`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Génie Informatique', 'GI', 'Informatics engineering', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(2, 'Systèmes Embarqués', 'SE', 'Embedded systems', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(3, 'Business', 'BUS', 'Business studies', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(4, 'Architecture', 'AR', 'Architecture studies', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(5, 'Dentaire', 'DA', 'Dental studies', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(6, 'Génie Civil', 'GC', 'Civil engineering', '2026-05-28 00:46:53', '2026-05-28 00:46:53');

-- --------------------------------------------------------

--
-- Structure de la table `grades`
--

CREATE TABLE `grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `cc1` decimal(4,2) DEFAULT NULL,
  `cc2` decimal(4,2) DEFAULT NULL,
  `exam` decimal(4,2) DEFAULT NULL,
  `final_grade` decimal(4,2) DEFAULT NULL,
  `is_validated` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `module_id`, `cc1`, `cc2`, `exam`, `final_grade`, `is_validated`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 8.50, 9.00, 10.00, 9.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(2, 1, 2, 9.50, 10.25, 12.00, 11.15, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(3, 1, 3, 10.50, 11.50, 14.00, 12.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(4, 1, 4, 11.50, 12.00, 10.00, 10.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(5, 1, 5, 12.50, 13.25, 12.00, 12.35, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(6, 1, 6, 13.50, 14.50, 14.00, 14.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(7, 1, 7, 14.50, 15.00, 10.00, 11.90, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(8, 1, 8, 15.50, 9.25, 12.00, 12.15, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(9, 1, 9, 8.50, 10.50, 14.00, 12.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(10, 1, 10, 9.50, 11.00, 10.00, 10.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(11, 1, 11, 10.50, 12.25, 12.00, 11.75, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(12, 1, 12, 11.50, 13.50, 14.00, 13.40, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(13, 2, 1, 9.50, 11.00, 11.50, 11.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(14, 2, 2, 11.00, 12.25, 13.50, 12.75, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(15, 2, 3, 12.50, 13.50, 15.50, 14.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(16, 2, 4, 12.00, 14.00, 11.50, 12.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(17, 2, 5, 13.50, 15.25, 13.50, 13.85, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(18, 2, 6, 15.00, 9.50, 15.50, 14.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(19, 2, 7, 16.50, 10.00, 11.50, 12.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(20, 2, 8, 8.00, 11.25, 13.50, 11.95, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(21, 2, 9, 9.50, 12.50, 15.50, 13.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(22, 2, 10, 11.00, 13.00, 11.50, 11.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(23, 2, 11, 12.50, 14.25, 13.50, 13.45, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(24, 2, 12, 12.00, 15.50, 15.50, 14.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(25, 3, 1, 10.50, 13.00, 13.00, 12.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(26, 3, 2, 12.50, 14.25, 15.00, 14.35, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(27, 3, 3, 12.50, 15.50, 11.00, 12.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(28, 3, 4, 14.50, 9.00, 13.00, 12.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(29, 3, 5, 14.50, 10.25, 15.00, 13.95, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(30, 3, 6, 16.50, 11.50, 11.00, 12.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(31, 3, 7, 8.50, 12.00, 13.00, 11.90, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(32, 3, 8, 10.50, 13.25, 15.00, 13.75, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(33, 3, 9, 10.50, 14.50, 11.00, 11.60, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(34, 3, 10, 12.50, 15.00, 13.00, 13.30, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(35, 3, 11, 12.50, 9.25, 15.00, 13.35, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(36, 3, 12, 14.50, 10.50, 11.00, 11.60, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(37, 4, 1, 11.50, 15.00, 14.50, 14.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(38, 4, 2, 12.00, 9.25, 16.50, 14.15, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(39, 4, 3, 14.50, 10.50, 12.50, 12.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(40, 4, 4, 15.00, 11.00, 14.50, 13.90, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(41, 4, 5, 15.50, 12.25, 16.50, 15.45, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(42, 4, 6, 8.00, 13.50, 12.50, 11.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(43, 4, 7, 10.50, 14.00, 14.50, 13.60, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(44, 4, 8, 11.00, 15.25, 16.50, 15.15, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(45, 4, 9, 11.50, 9.50, 12.50, 11.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(46, 4, 10, 12.00, 10.00, 14.50, 13.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(47, 4, 11, 14.50, 11.25, 16.50, 15.05, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(48, 4, 12, 15.00, 12.50, 12.50, 13.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(49, 5, 13, 12.50, 10.00, 16.00, 14.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(50, 5, 14, 13.50, 11.25, 12.00, 12.15, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(51, 5, 15, 14.50, 12.50, 14.00, 13.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(52, 5, 16, 15.50, 13.00, 16.00, 15.30, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(53, 5, 17, 8.50, 14.25, 12.00, 11.75, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(54, 5, 18, 9.50, 15.50, 14.00, 13.40, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(55, 5, 19, 10.50, 9.00, 16.00, 13.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(56, 5, 20, 11.50, 10.25, 12.00, 11.55, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(57, 5, 21, 12.50, 11.50, 14.00, 13.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(58, 5, 22, 13.50, 12.00, 16.00, 14.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(59, 5, 23, 14.50, 13.25, 12.00, 12.75, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(60, 5, 24, 15.50, 14.50, 14.00, 14.40, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(61, 6, 13, 13.50, 12.00, 15.00, 14.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(62, 6, 14, 15.00, 13.25, 11.00, 12.25, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(63, 6, 15, 16.50, 14.50, 13.00, 14.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(64, 6, 16, 8.00, 15.00, 15.00, 13.60, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(65, 6, 17, 9.50, 9.25, 11.00, 10.35, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(66, 6, 18, 11.00, 10.50, 13.00, 12.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(67, 6, 19, 12.50, 11.00, 15.00, 13.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(68, 6, 20, 12.00, 12.25, 11.00, 11.45, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(69, 6, 21, 13.50, 13.50, 13.00, 13.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(70, 6, 22, 15.00, 14.00, 15.00, 14.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(71, 6, 23, 16.50, 15.25, 11.00, 12.95, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(72, 6, 24, 8.00, 9.50, 13.00, 11.30, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(73, 7, 13, 14.50, 14.00, 10.50, 12.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(74, 7, 14, 16.50, 15.25, 12.50, 13.85, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(75, 7, 15, 8.50, 9.50, 14.50, 12.30, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(76, 7, 16, 10.50, 10.00, 10.50, 10.40, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(77, 7, 17, 10.50, 11.25, 12.50, 11.85, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(78, 7, 18, 12.50, 12.50, 14.50, 13.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(79, 7, 19, 12.50, 13.00, 10.50, 11.40, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(80, 7, 20, 14.50, 14.25, 12.50, 13.25, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(81, 7, 21, 14.50, 15.50, 14.50, 14.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(82, 7, 22, 16.50, 9.00, 10.50, 11.40, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(83, 7, 23, 8.50, 10.25, 12.50, 11.25, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(84, 7, 24, 10.50, 11.50, 14.50, 13.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(85, 8, 13, 15.50, 9.00, 12.00, 12.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(86, 8, 14, 8.00, 10.25, 14.00, 12.05, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(87, 8, 15, 10.50, 11.50, 16.00, 14.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(88, 8, 16, 11.00, 12.00, 12.00, 11.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(89, 8, 17, 11.50, 13.25, 14.00, 13.35, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(90, 8, 18, 12.00, 14.50, 16.00, 14.90, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(91, 8, 19, 14.50, 15.00, 12.00, 13.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(92, 8, 20, 15.00, 9.25, 14.00, 13.25, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(93, 8, 21, 15.50, 10.50, 16.00, 14.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(94, 8, 22, 8.00, 11.00, 12.00, 11.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(95, 8, 23, 10.50, 12.25, 14.00, 12.95, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(96, 8, 24, 11.00, 13.50, 16.00, 14.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(97, 9, 25, 8.50, 11.00, 13.50, 12.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(98, 9, 26, 9.50, 12.25, 15.50, 13.65, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(99, 9, 27, 10.50, 13.50, 11.50, 11.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(100, 9, 28, 11.50, 14.00, 13.50, 13.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(101, 9, 29, 12.50, 15.25, 15.50, 14.85, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(102, 9, 30, 13.50, 9.50, 11.50, 11.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(103, 9, 31, 14.50, 10.00, 13.50, 13.00, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(104, 9, 32, 15.50, 11.25, 15.50, 14.65, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(105, 9, 33, 8.50, 12.50, 11.50, 11.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(106, 9, 34, 9.50, 13.00, 13.50, 12.60, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(107, 9, 35, 10.50, 14.25, 15.50, 14.25, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(108, 9, 36, 11.50, 15.50, 11.50, 12.30, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(109, 10, 25, 9.50, 13.00, 15.00, 13.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(110, 10, 26, 11.00, 14.25, 17.00, 15.25, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(111, 10, 27, 12.50, 15.50, 13.00, 13.40, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(112, 10, 28, 12.00, 9.00, 15.00, 13.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(113, 10, 29, 13.50, 10.25, 17.00, 14.95, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(114, 10, 30, 15.00, 11.50, 13.00, 13.10, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(115, 10, 31, 16.50, 12.00, 15.00, 14.70, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(116, 10, 32, 8.00, 13.25, 17.00, 14.45, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(117, 10, 33, 9.50, 14.50, 13.00, 12.60, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(118, 10, 34, 11.00, 15.00, 15.00, 14.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(119, 10, 35, 12.50, 9.25, 17.00, 14.55, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(120, 10, 36, 12.00, 10.50, 13.00, 12.30, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(121, 11, 25, 10.50, 15.00, 14.00, 13.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(122, 11, 26, 12.50, 9.25, 10.00, 10.35, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(123, 11, 27, 12.50, 10.50, 12.00, 11.80, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(124, 11, 28, 14.50, 11.00, 14.00, 13.50, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(125, 11, 29, 14.50, 12.25, 10.00, 11.35, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(126, 11, 30, 16.50, 13.50, 12.00, 13.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(127, 11, 31, 8.50, 14.00, 14.00, 12.90, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(128, 11, 32, 10.50, 15.25, 10.00, 11.15, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(129, 11, 33, 10.50, 9.50, 12.00, 11.20, 0, '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(130, 11, 34, 12.50, 10.00, 14.00, 12.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(131, 11, 35, 12.50, 11.25, 10.00, 10.75, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(132, 11, 36, 14.50, 12.50, 12.00, 12.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(133, 12, 25, 11.50, 10.00, 15.50, 13.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(134, 12, 26, 12.00, 11.25, 11.50, 11.55, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(135, 12, 27, 14.50, 12.50, 13.50, 13.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(136, 12, 28, 15.00, 13.00, 15.50, 14.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(137, 12, 29, 15.50, 14.25, 11.50, 12.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(138, 12, 30, 8.00, 15.50, 13.50, 12.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(139, 12, 31, 10.50, 9.00, 15.50, 13.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(140, 12, 32, 11.00, 10.25, 11.50, 11.15, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(141, 12, 33, 11.50, 11.50, 13.50, 12.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(142, 12, 34, 12.00, 12.00, 15.50, 14.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(143, 12, 35, 14.50, 13.25, 11.50, 12.45, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(144, 12, 36, 15.00, 14.50, 13.50, 14.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(145, 13, 37, 12.50, 12.00, 11.00, 11.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(146, 13, 38, 13.50, 13.25, 13.00, 13.15, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(147, 13, 39, 14.50, 14.50, 15.00, 14.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(148, 13, 40, 15.50, 15.00, 11.00, 12.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(149, 13, 41, 8.50, 9.25, 13.00, 11.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(150, 13, 42, 9.50, 10.50, 15.00, 13.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(151, 13, 43, 10.50, 11.00, 11.00, 10.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(152, 13, 44, 11.50, 12.25, 13.00, 12.55, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(153, 13, 45, 12.50, 13.50, 15.00, 14.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(154, 13, 46, 13.50, 14.00, 11.00, 12.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(155, 13, 47, 14.50, 15.25, 13.00, 13.75, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(156, 13, 48, 15.50, 9.50, 15.00, 14.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(157, 14, 37, 13.50, 14.00, 12.50, 13.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(158, 14, 38, 15.00, 15.25, 14.50, 14.75, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(159, 14, 39, 16.50, 9.50, 16.50, 15.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(160, 14, 40, 8.00, 10.00, 12.50, 11.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(161, 14, 41, 9.50, 11.25, 14.50, 12.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(162, 14, 42, 11.00, 12.50, 16.50, 14.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(163, 14, 43, 12.50, 13.00, 12.50, 12.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(164, 14, 44, 12.00, 14.25, 14.50, 13.95, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(165, 14, 45, 13.50, 15.50, 16.50, 15.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(166, 14, 46, 15.00, 9.00, 12.50, 12.30, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(167, 14, 47, 16.50, 10.25, 14.50, 14.05, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(168, 14, 48, 8.00, 11.50, 16.50, 13.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(169, 15, 37, 14.50, 9.00, 14.00, 13.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(170, 15, 38, 16.50, 10.25, 16.00, 14.95, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(171, 15, 39, 8.50, 11.50, 12.00, 11.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(172, 15, 40, 10.50, 12.00, 14.00, 12.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(173, 15, 41, 10.50, 13.25, 16.00, 14.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(174, 15, 42, 12.50, 14.50, 12.00, 12.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(175, 15, 43, 12.50, 15.00, 14.00, 13.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(176, 15, 44, 14.50, 9.25, 16.00, 14.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(177, 15, 45, 14.50, 10.50, 12.00, 12.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(178, 15, 46, 16.50, 11.00, 14.00, 13.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(179, 15, 47, 8.50, 12.25, 16.00, 13.75, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(180, 15, 48, 10.50, 13.50, 12.00, 12.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(181, 16, 37, 15.50, 11.00, 13.00, 13.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(182, 16, 38, 8.00, 12.25, 15.00, 13.05, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(183, 16, 39, 10.50, 13.50, 11.00, 11.40, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(184, 16, 40, 11.00, 14.00, 13.00, 12.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(185, 16, 41, 11.50, 15.25, 15.00, 14.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(186, 16, 42, 12.00, 9.50, 11.00, 10.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(187, 16, 43, 14.50, 10.00, 13.00, 12.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(188, 16, 44, 15.00, 11.25, 15.00, 14.25, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(189, 16, 45, 15.50, 12.50, 11.00, 12.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(190, 16, 46, 8.00, 13.00, 13.00, 12.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(191, 16, 47, 10.50, 14.25, 15.00, 13.95, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(192, 16, 48, 11.00, 15.50, 11.00, 11.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(193, 17, 49, 8.50, 13.00, 14.50, 13.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(194, 17, 50, 9.50, 14.25, 10.50, 11.05, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(195, 17, 51, 10.50, 15.50, 12.50, 12.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(196, 17, 52, 11.50, 9.00, 14.50, 12.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(197, 17, 53, 12.50, 10.25, 10.50, 10.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(198, 17, 54, 13.50, 11.50, 12.50, 12.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(199, 17, 55, 14.50, 12.00, 14.50, 14.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(200, 17, 56, 15.50, 13.25, 10.50, 12.05, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(201, 17, 57, 8.50, 14.50, 12.50, 12.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(202, 17, 58, 9.50, 15.00, 14.50, 13.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(203, 18, 49, 9.50, 15.00, 16.00, 14.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(204, 18, 50, 11.00, 9.25, 12.00, 11.25, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(205, 18, 51, 12.50, 10.50, 14.00, 13.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(206, 18, 52, 12.00, 11.00, 16.00, 14.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(207, 18, 53, 13.50, 12.25, 12.00, 12.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(208, 18, 54, 15.00, 13.50, 14.00, 14.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(209, 18, 55, 16.50, 14.00, 16.00, 15.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(210, 18, 56, 8.00, 15.25, 12.00, 11.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(211, 18, 57, 9.50, 9.50, 14.00, 12.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(212, 18, 58, 11.00, 10.00, 16.00, 13.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(213, 19, 49, 10.50, 10.00, 11.50, 11.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(214, 19, 50, 12.50, 11.25, 13.50, 12.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(215, 19, 51, 12.50, 12.50, 15.50, 14.30, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(216, 19, 52, 14.50, 13.00, 11.50, 12.40, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(217, 19, 53, 14.50, 14.25, 13.50, 13.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(218, 19, 54, 16.50, 15.50, 15.50, 15.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(219, 19, 55, 8.50, 9.00, 11.50, 10.40, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(220, 19, 56, 10.50, 10.25, 13.50, 12.25, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(221, 19, 57, 10.50, 11.50, 15.50, 13.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(222, 19, 58, 12.50, 12.00, 11.50, 11.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(223, 20, 49, 11.50, 12.00, 13.00, 12.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(224, 20, 50, 12.00, 13.25, 15.00, 14.05, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(225, 20, 51, 14.50, 14.50, 17.00, 16.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(226, 20, 52, 15.00, 15.00, 13.00, 13.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(227, 20, 53, 15.50, 9.25, 15.00, 13.95, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(228, 20, 54, 8.00, 10.50, 17.00, 13.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(229, 20, 55, 10.50, 11.00, 13.00, 12.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(230, 20, 56, 11.00, 12.25, 15.00, 13.65, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(231, 20, 57, 11.50, 13.50, 17.00, 15.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(232, 20, 58, 12.00, 14.00, 13.00, 13.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(233, 21, 59, 12.50, 14.00, 12.00, 12.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(234, 21, 60, 13.50, 15.25, 14.00, 14.15, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(235, 21, 61, 14.50, 9.50, 10.00, 10.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(236, 21, 62, 15.50, 10.00, 12.00, 12.30, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(237, 21, 63, 8.50, 11.25, 14.00, 12.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(238, 21, 64, 9.50, 12.50, 10.00, 10.40, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(239, 21, 65, 10.50, 13.00, 12.00, 11.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(240, 21, 66, 11.50, 14.25, 14.00, 13.55, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(241, 21, 67, 12.50, 15.50, 10.00, 11.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(242, 21, 68, 13.50, 9.00, 12.00, 11.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(243, 22, 59, 13.50, 9.00, 13.50, 12.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(244, 22, 60, 15.00, 10.25, 15.50, 14.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(245, 22, 61, 16.50, 11.50, 11.50, 12.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(246, 22, 62, 8.00, 12.00, 13.50, 12.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(247, 22, 63, 9.50, 13.25, 15.50, 13.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(248, 22, 64, 11.00, 14.50, 11.50, 12.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(249, 22, 65, 12.50, 15.00, 13.50, 13.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(250, 22, 66, 12.00, 9.25, 15.50, 13.55, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(251, 22, 67, 13.50, 10.50, 11.50, 11.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(252, 22, 68, 15.00, 11.00, 13.50, 13.30, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(253, 23, 59, 14.50, 11.00, 15.00, 14.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(254, 23, 60, 16.50, 12.25, 11.00, 12.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(255, 23, 61, 8.50, 13.50, 13.00, 12.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(256, 23, 62, 10.50, 14.00, 15.00, 13.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(257, 23, 63, 10.50, 15.25, 11.00, 11.75, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(258, 23, 64, 12.50, 9.50, 13.00, 12.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(259, 23, 65, 12.50, 10.00, 15.00, 13.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(260, 23, 66, 14.50, 11.25, 11.00, 11.75, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(261, 23, 67, 14.50, 12.50, 13.00, 13.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(262, 23, 68, 16.50, 13.00, 15.00, 14.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(263, 24, 59, 15.50, 13.00, 16.50, 15.60, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(264, 24, 60, 8.00, 14.25, 12.50, 11.95, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(265, 24, 61, 10.50, 15.50, 14.50, 13.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(266, 24, 62, 11.00, 9.00, 16.50, 13.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(267, 24, 63, 11.50, 10.25, 12.50, 11.85, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(268, 24, 64, 12.00, 11.50, 14.50, 13.40, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(269, 24, 65, 14.50, 12.00, 16.50, 15.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(270, 24, 66, 15.00, 13.25, 12.50, 13.15, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(271, 24, 67, 15.50, 14.50, 14.50, 14.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(272, 24, 68, 8.00, 15.00, 16.50, 14.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(273, 25, 69, 8.50, 15.00, 12.00, 11.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(274, 25, 70, 9.50, 9.25, 14.00, 12.15, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(275, 25, 71, 10.50, 10.50, 16.00, 13.80, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(276, 25, 72, 11.50, 11.00, 12.00, 11.70, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(277, 25, 73, 12.50, 12.25, 14.00, 13.35, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(278, 25, 74, 13.50, 13.50, 16.00, 15.00, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(279, 25, 75, 14.50, 14.00, 12.00, 12.90, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(280, 25, 76, 15.50, 15.25, 14.00, 14.55, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(281, 25, 77, 8.50, 9.50, 16.00, 13.20, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(282, 25, 78, 9.50, 10.00, 12.00, 11.10, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(283, 26, 69, 9.50, 10.00, 11.00, 10.50, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(284, 26, 70, 11.00, 11.25, 13.00, 12.25, 0, '2026-05-28 00:47:35', '2026-05-28 00:47:35'),
(285, 26, 71, 12.50, 12.50, 15.00, 14.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(286, 26, 72, 12.00, 13.00, 11.00, 11.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(287, 26, 73, 13.50, 14.25, 13.00, 13.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(288, 26, 74, 15.00, 15.50, 15.00, 15.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(289, 26, 75, 16.50, 9.00, 11.00, 11.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(290, 26, 76, 8.00, 10.25, 13.00, 11.45, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(291, 26, 77, 9.50, 11.50, 15.00, 13.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(292, 26, 78, 11.00, 12.00, 11.00, 11.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(293, 27, 69, 10.50, 12.00, 12.50, 12.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(294, 27, 70, 12.50, 13.25, 14.50, 13.85, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(295, 27, 71, 12.50, 14.50, 10.50, 11.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(296, 27, 72, 14.50, 15.00, 12.50, 13.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(297, 27, 73, 14.50, 9.25, 14.50, 13.45, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(298, 27, 74, 16.50, 10.50, 10.50, 11.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(299, 27, 75, 8.50, 11.00, 12.50, 11.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(300, 27, 76, 10.50, 12.25, 14.50, 13.25, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(301, 27, 77, 10.50, 13.50, 10.50, 11.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(302, 27, 78, 12.50, 14.00, 12.50, 12.80, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(303, 28, 69, 11.50, 14.00, 14.00, 13.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(304, 28, 70, 12.00, 15.25, 16.00, 15.05, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(305, 28, 71, 14.50, 9.50, 12.00, 12.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(306, 28, 72, 15.00, 10.00, 14.00, 13.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(307, 28, 73, 15.50, 11.25, 16.00, 14.95, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(308, 28, 74, 8.00, 12.50, 12.00, 11.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(309, 28, 75, 10.50, 13.00, 14.00, 13.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(310, 28, 76, 11.00, 14.25, 16.00, 14.65, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(311, 28, 77, 11.50, 15.50, 12.00, 12.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(312, 28, 78, 12.00, 9.00, 14.00, 12.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(313, 29, 79, 12.50, 9.00, 15.50, 13.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(314, 29, 80, 13.50, 10.25, 11.50, 11.65, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(315, 29, 81, 14.50, 11.50, 13.50, 13.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(316, 29, 82, 15.50, 12.00, 15.50, 14.80, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(317, 29, 83, 8.50, 13.25, 11.50, 11.25, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(318, 29, 84, 9.50, 14.50, 13.50, 12.90, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(319, 29, 85, 10.50, 15.00, 15.50, 14.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(320, 29, 86, 11.50, 9.25, 11.50, 11.05, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(321, 29, 87, 12.50, 10.50, 13.50, 12.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(322, 29, 88, 13.50, 11.00, 15.50, 14.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(323, 30, 79, 13.50, 11.00, 17.00, 15.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(324, 30, 80, 15.00, 12.25, 13.00, 13.25, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(325, 30, 81, 16.50, 13.50, 15.00, 15.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(326, 30, 82, 8.00, 14.00, 17.00, 14.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(327, 30, 83, 9.50, 15.25, 13.00, 12.75, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(328, 30, 84, 11.00, 9.50, 15.00, 13.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(329, 30, 85, 12.50, 10.00, 17.00, 14.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(330, 30, 86, 12.00, 11.25, 13.00, 12.45, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(331, 30, 87, 13.50, 12.50, 15.00, 14.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(332, 30, 88, 15.00, 13.00, 17.00, 15.80, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(333, 31, 79, 14.50, 13.00, 10.00, 11.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(334, 31, 80, 16.50, 14.25, 12.00, 13.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(335, 31, 81, 8.50, 15.50, 14.00, 13.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(336, 31, 82, 10.50, 9.00, 10.00, 9.90, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(337, 31, 83, 10.50, 10.25, 12.00, 11.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(338, 31, 84, 12.50, 11.50, 14.00, 13.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(339, 31, 85, 12.50, 12.00, 10.00, 10.90, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(340, 31, 86, 14.50, 13.25, 12.00, 12.75, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(341, 31, 87, 14.50, 14.50, 14.00, 14.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(342, 31, 88, 16.50, 15.00, 10.00, 12.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(343, 32, 79, 15.50, 15.00, 11.50, 13.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(344, 32, 80, 8.00, 9.25, 13.50, 11.55, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(345, 32, 81, 10.50, 10.50, 15.50, 13.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(346, 32, 82, 11.00, 11.00, 11.50, 11.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(347, 32, 83, 11.50, 12.25, 13.50, 12.85, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(348, 32, 84, 12.00, 13.50, 15.50, 14.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(349, 32, 85, 14.50, 14.00, 11.50, 12.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(350, 32, 86, 15.00, 15.25, 13.50, 14.15, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(351, 32, 87, 15.50, 9.50, 15.50, 14.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(352, 32, 88, 8.00, 10.00, 11.50, 10.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(353, 33, 89, 8.50, 10.00, 13.00, 11.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(354, 33, 90, 9.50, 11.25, 15.00, 13.15, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(355, 33, 91, 10.50, 12.50, 11.00, 11.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(356, 33, 92, 11.50, 13.00, 13.00, 12.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(357, 33, 93, 12.50, 14.25, 15.00, 14.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(358, 33, 94, 13.50, 15.50, 11.00, 12.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(359, 33, 95, 14.50, 9.00, 13.00, 12.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(360, 33, 96, 15.50, 10.25, 15.00, 14.15, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(361, 33, 97, 8.50, 11.50, 11.00, 10.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(362, 33, 98, 9.50, 12.00, 13.00, 12.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(363, 34, 89, 9.50, 12.00, 14.50, 13.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(364, 34, 90, 11.00, 13.25, 16.50, 14.75, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(365, 34, 91, 12.50, 14.50, 12.50, 12.90, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(366, 34, 92, 12.00, 15.00, 14.50, 14.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(367, 34, 93, 13.50, 9.25, 16.50, 14.45, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(368, 34, 94, 15.00, 10.50, 12.50, 12.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(369, 34, 95, 16.50, 11.00, 14.50, 14.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(370, 34, 96, 8.00, 12.25, 16.50, 13.95, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(371, 34, 97, 9.50, 13.50, 12.50, 12.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(372, 34, 98, 11.00, 14.00, 14.50, 13.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(373, 35, 89, 10.50, 14.00, 16.00, 14.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(374, 35, 90, 12.50, 15.25, 12.00, 12.75, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(375, 35, 91, 12.50, 9.50, 14.00, 12.80, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(376, 35, 92, 14.50, 10.00, 16.00, 14.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(377, 35, 93, 14.50, 11.25, 12.00, 12.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(378, 35, 94, 16.50, 12.50, 14.00, 14.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(379, 35, 95, 8.50, 13.00, 16.00, 13.90, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(380, 35, 96, 10.50, 14.25, 12.00, 12.15, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(381, 35, 97, 10.50, 15.50, 14.00, 13.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(382, 35, 98, 12.50, 9.00, 16.00, 13.90, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(383, 36, 89, 11.50, 9.00, 15.00, 13.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(384, 36, 90, 12.00, 10.25, 11.00, 11.05, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(385, 36, 91, 14.50, 11.50, 13.00, 13.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(386, 36, 92, 15.00, 12.00, 15.00, 14.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(387, 36, 93, 15.50, 13.25, 11.00, 12.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(388, 36, 94, 8.00, 14.50, 13.00, 12.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(389, 36, 95, 10.50, 15.00, 15.00, 14.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(390, 36, 96, 11.00, 9.25, 11.00, 10.65, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(391, 36, 97, 11.50, 10.50, 13.00, 12.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(392, 36, 98, 12.00, 11.00, 15.00, 13.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(393, 37, 99, 12.50, 11.00, 10.50, 11.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(394, 37, 100, 13.50, 12.25, 12.50, 12.65, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(395, 37, 101, 14.50, 13.50, 14.50, 14.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(396, 37, 102, 15.50, 14.00, 10.50, 12.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(397, 37, 103, 8.50, 15.25, 12.50, 12.25, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(398, 37, 104, 9.50, 9.50, 14.50, 12.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(399, 37, 105, 10.50, 10.00, 10.50, 10.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(400, 37, 106, 11.50, 11.25, 12.50, 12.05, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(401, 38, 99, 13.50, 13.00, 12.00, 12.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(402, 38, 100, 15.00, 14.25, 14.00, 14.25, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(403, 38, 101, 16.50, 15.50, 16.00, 16.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(404, 38, 102, 8.00, 9.00, 12.00, 10.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(405, 38, 103, 9.50, 10.25, 14.00, 12.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(406, 38, 104, 11.00, 11.50, 16.00, 14.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(407, 38, 105, 12.50, 12.00, 12.00, 12.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(408, 38, 106, 12.00, 13.25, 14.00, 13.45, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(409, 39, 99, 14.50, 15.00, 13.50, 14.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(410, 39, 100, 16.50, 9.25, 15.50, 14.45, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(411, 39, 101, 8.50, 10.50, 11.50, 10.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(412, 39, 102, 10.50, 11.00, 13.50, 12.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(413, 39, 103, 10.50, 12.25, 15.50, 13.85, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(414, 39, 104, 12.50, 13.50, 11.50, 12.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(415, 39, 105, 12.50, 14.00, 13.50, 13.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(416, 39, 106, 14.50, 15.25, 15.50, 15.25, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(417, 40, 99, 15.50, 10.00, 15.00, 14.10, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(418, 40, 100, 8.00, 11.25, 17.00, 14.05, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(419, 40, 101, 10.50, 12.50, 13.00, 12.40, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(420, 40, 102, 11.00, 13.00, 15.00, 13.80, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(421, 40, 103, 11.50, 14.25, 17.00, 15.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(422, 40, 104, 12.00, 15.50, 13.00, 13.30, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(423, 40, 105, 14.50, 9.00, 15.00, 13.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(424, 40, 106, 15.00, 10.25, 17.00, 15.25, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(425, 41, 107, 8.50, 12.00, 14.00, 12.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(426, 41, 108, 9.50, 13.25, 10.00, 10.55, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(427, 41, 109, 10.50, 14.50, 12.00, 12.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(428, 41, 110, 11.50, 15.00, 14.00, 13.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(429, 41, 111, 12.50, 9.25, 10.00, 10.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(430, 41, 112, 13.50, 10.50, 12.00, 12.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(431, 41, 113, 14.50, 11.00, 14.00, 13.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(432, 41, 114, 15.50, 12.25, 10.00, 11.55, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(433, 42, 107, 9.50, 14.00, 15.50, 14.00, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(434, 42, 108, 11.00, 15.25, 11.50, 12.15, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(435, 42, 109, 12.50, 9.50, 13.50, 12.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(436, 42, 110, 12.00, 10.00, 15.50, 13.70, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(437, 42, 111, 13.50, 11.25, 11.50, 11.85, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(438, 42, 112, 15.00, 12.50, 13.50, 13.60, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(439, 42, 113, 16.50, 13.00, 15.50, 15.20, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(440, 42, 114, 8.00, 14.25, 11.50, 11.35, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(441, 43, 107, 10.50, 9.00, 11.00, 10.50, 0, '2026-05-28 00:47:36', '2026-05-28 00:47:36'),
(442, 43, 108, 12.50, 10.25, 13.00, 12.35, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(443, 43, 109, 12.50, 11.50, 15.00, 13.80, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(444, 43, 110, 14.50, 12.00, 11.00, 11.90, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(445, 43, 111, 14.50, 13.25, 13.00, 13.35, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(446, 43, 112, 16.50, 14.50, 15.00, 15.20, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(447, 43, 113, 8.50, 15.00, 11.00, 11.30, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(448, 43, 114, 10.50, 9.25, 13.00, 11.75, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(449, 44, 107, 11.50, 11.00, 12.50, 12.00, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(450, 44, 108, 12.00, 12.25, 14.50, 13.55, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(451, 44, 109, 14.50, 13.50, 16.50, 15.50, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(452, 44, 110, 15.00, 14.00, 12.50, 13.30, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(453, 44, 111, 15.50, 15.25, 14.50, 14.85, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(454, 44, 112, 8.00, 9.50, 16.50, 13.40, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(455, 44, 113, 10.50, 10.00, 12.50, 11.60, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(456, 44, 114, 11.00, 11.25, 14.50, 13.15, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(457, 45, 115, 12.50, 13.00, 14.00, 13.50, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(458, 45, 116, 13.50, 14.25, 16.00, 15.15, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(459, 45, 117, 14.50, 15.50, 12.00, 13.20, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(460, 45, 118, 15.50, 9.00, 14.00, 13.30, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(461, 45, 119, 8.50, 10.25, 16.00, 13.35, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(462, 45, 120, 9.50, 11.50, 12.00, 11.40, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(463, 45, 121, 10.50, 12.00, 14.00, 12.90, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(464, 45, 122, 11.50, 13.25, 16.00, 14.55, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(465, 46, 115, 13.50, 15.00, 13.00, 13.50, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(466, 46, 116, 15.00, 9.25, 15.00, 13.85, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(467, 46, 117, 16.50, 10.50, 11.00, 12.00, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(468, 46, 118, 8.00, 11.00, 13.00, 11.60, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(469, 46, 119, 9.50, 12.25, 15.00, 13.35, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(470, 46, 120, 11.00, 13.50, 11.00, 11.50, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(471, 46, 121, 12.50, 14.00, 13.00, 13.10, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(472, 46, 122, 12.00, 15.25, 15.00, 14.45, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(473, 47, 115, 14.50, 10.00, 14.50, 13.60, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(474, 47, 116, 16.50, 11.25, 10.50, 11.85, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(475, 47, 117, 8.50, 12.50, 12.50, 11.70, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(476, 47, 118, 10.50, 13.00, 14.50, 13.40, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(477, 47, 119, 10.50, 14.25, 10.50, 11.25, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(478, 47, 120, 12.50, 15.50, 12.50, 13.10, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(479, 47, 121, 12.50, 9.00, 14.50, 13.00, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(480, 47, 122, 14.50, 10.25, 10.50, 11.25, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(481, 48, 115, 15.50, 12.00, 16.00, 15.10, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(482, 48, 116, 8.00, 13.25, 12.00, 11.45, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(483, 48, 117, 10.50, 14.50, 14.00, 13.40, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(484, 48, 118, 11.00, 15.00, 16.00, 14.80, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(485, 48, 119, 11.50, 9.25, 12.00, 11.35, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(486, 48, 120, 12.00, 10.50, 14.00, 12.90, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(487, 48, 121, 14.50, 11.00, 16.00, 14.70, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(488, 48, 122, 15.00, 12.25, 12.00, 12.65, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(489, 49, 123, 8.50, 14.00, 11.50, 11.40, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(490, 49, 124, 9.50, 15.25, 13.50, 13.05, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(491, 49, 125, 10.50, 9.50, 15.50, 13.30, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(492, 49, 126, 11.50, 10.00, 11.50, 11.20, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(493, 49, 127, 12.50, 11.25, 13.50, 12.85, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(494, 49, 128, 13.50, 12.50, 15.50, 14.50, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(495, 49, 129, 14.50, 13.00, 11.50, 12.40, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(496, 49, 130, 15.50, 14.25, 13.50, 14.05, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(497, 50, 123, 9.50, 9.00, 13.00, 11.50, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(498, 50, 124, 11.00, 10.25, 15.00, 13.25, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(499, 50, 125, 12.50, 11.50, 17.00, 15.00, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(500, 50, 126, 12.00, 12.00, 13.00, 12.60, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(501, 50, 127, 13.50, 13.25, 15.00, 14.35, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(502, 50, 128, 15.00, 14.50, 17.00, 16.10, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(503, 50, 129, 16.50, 15.00, 13.00, 14.10, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(504, 50, 130, 8.00, 9.25, 15.00, 12.45, 0, '2026-05-28 00:47:37', '2026-05-28 00:47:37');

-- --------------------------------------------------------

--
-- Structure de la table `grade_histories`
--

CREATE TABLE `grade_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grade_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `old_cc1` decimal(4,2) DEFAULT NULL,
  `old_cc2` decimal(4,2) DEFAULT NULL,
  `old_exam` decimal(4,2) DEFAULT NULL,
  `new_cc1` decimal(4,2) DEFAULT NULL,
  `new_cc2` decimal(4,2) DEFAULT NULL,
  `new_exam` decimal(4,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `groups`
--

CREATE TABLE `groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filiere_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `level` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `groups`
--

INSERT INTO `groups` (`id`, `filiere_id`, `name`, `level`, `created_at`, `updated_at`) VALUES
(1, 1, 'GI-1A', '1', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(2, 1, 'GI-2A', '2', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(3, 1, 'GI-3A', '3', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(4, 1, 'GI-4A', '4', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(5, 1, 'GI-5A', '5', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(6, 2, 'SE-1A', '1', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(7, 2, 'SE-2A', '2', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(8, 2, 'SE-3A', '3', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(9, 2, 'SE-4A', '4', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(10, 2, 'SE-5A', '5', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(11, 3, 'BUS-1A', '1', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(12, 3, 'BUS-2A', '2', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(13, 3, 'BUS-3A', '3', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(14, 3, 'BUS-4A', '4', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(15, 3, 'BUS-5A', '5', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(16, 4, 'AR-1A', '1', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(17, 4, 'AR-2A', '2', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(18, 4, 'AR-3A', '3', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(19, 4, 'AR-4A', '4', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(20, 4, 'AR-5A', '5', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(21, 5, 'DA-1A', '1', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(22, 5, 'DA-2A', '2', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(23, 5, 'DA-3A', '3', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(24, 5, 'DA-4A', '4', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(25, 5, 'DA-5A', '5', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(26, 6, 'GC-1A', '1', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(27, 6, 'GC-2A', '2', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(28, 6, 'GC-3A', '3', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(29, 6, 'GC-4A', '4', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(30, 6, 'GC-5A', '5', '2026-05-28 00:46:55', '2026-05-28 00:46:55');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `lesson_logs`
--

CREATE TABLE `lesson_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `objective` text NOT NULL,
  `ai_summary` text DEFAULT NULL,
  `session_type` enum('cours','td','tp') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lesson_logs`
--

INSERT INTO `lesson_logs` (`id`, `professor_id`, `module_id`, `date`, `start_time`, `end_time`, `objective`, `ai_summary`, `session_type`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(2, 2, 2, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(3, 3, 3, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(4, 4, 4, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(5, 5, 5, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(6, 6, 6, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(7, 7, 7, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(8, 8, 8, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(9, 9, 9, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(10, 10, 10, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(11, 11, 11, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(12, 12, 12, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(13, 13, 13, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(14, 14, 14, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(15, 15, 15, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(16, 16, 16, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(17, 17, 17, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(18, 18, 18, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(19, 19, 19, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(20, 20, 20, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(21, 1, 21, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(22, 2, 22, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(23, 3, 23, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(24, 4, 24, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(25, 5, 25, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(26, 6, 26, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(27, 7, 27, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(28, 8, 28, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(29, 9, 29, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(30, 10, 30, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(31, 11, 31, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(32, 12, 32, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(33, 13, 33, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(34, 14, 34, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(35, 15, 35, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(36, 16, 36, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(37, 17, 37, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(38, 18, 38, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(39, 19, 39, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(40, 20, 40, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(41, 1, 41, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(42, 2, 42, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(43, 3, 43, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(44, 4, 44, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(45, 5, 45, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(46, 6, 46, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(47, 7, 47, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(48, 8, 48, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(49, 9, 49, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(50, 10, 50, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(51, 11, 51, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(52, 12, 52, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(53, 13, 53, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(54, 14, 54, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(55, 15, 55, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(56, 16, 56, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(57, 17, 57, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(58, 18, 58, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(59, 19, 59, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(60, 20, 60, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(61, 1, 61, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(62, 2, 62, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(63, 3, 63, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(64, 4, 64, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(65, 5, 65, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(66, 6, 66, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(67, 7, 67, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(68, 8, 68, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(69, 9, 69, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(70, 10, 70, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(71, 11, 71, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(72, 12, 72, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(73, 13, 73, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(74, 14, 74, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(75, 15, 75, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(76, 16, 76, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(77, 17, 77, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(78, 18, 78, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(79, 19, 79, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(80, 20, 80, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(81, 1, 81, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(82, 2, 82, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(83, 3, 83, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(84, 4, 84, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(85, 5, 85, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(86, 6, 86, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(87, 7, 87, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(88, 8, 88, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(89, 9, 89, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(90, 10, 90, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(91, 11, 91, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(92, 12, 92, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(93, 13, 93, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(94, 14, 94, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(95, 15, 95, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(96, 16, 96, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(97, 17, 97, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(98, 18, 98, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(99, 19, 99, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(100, 20, 100, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(101, 1, 101, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(102, 2, 102, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(103, 3, 103, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(104, 4, 104, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(105, 5, 105, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(106, 6, 106, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(107, 7, 107, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(108, 8, 108, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(109, 9, 109, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(110, 10, 110, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(111, 11, 111, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(112, 12, 112, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(113, 13, 113, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(114, 14, 114, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(115, 15, 115, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(116, 16, 116, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(117, 17, 117, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(118, 18, 118, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(119, 19, 119, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(120, 20, 120, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(121, 1, 121, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(122, 2, 122, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(123, 3, 123, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(124, 4, 124, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(125, 5, 125, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(126, 6, 126, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(127, 7, 127, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(128, 8, 128, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(129, 9, 129, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(130, 10, 130, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(131, 11, 131, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(132, 12, 132, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(133, 13, 133, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(134, 14, 134, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(135, 15, 135, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(136, 16, 136, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(137, 17, 137, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(138, 18, 138, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(139, 19, 139, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(140, 20, 140, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(141, 1, 141, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(142, 2, 142, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(143, 3, 143, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(144, 4, 144, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(145, 5, 145, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(146, 6, 146, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(147, 7, 147, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(148, 8, 148, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(149, 9, 149, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(150, 10, 150, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(151, 11, 151, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(152, 12, 152, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(153, 13, 153, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(154, 14, 154, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(155, 15, 155, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(156, 16, 156, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(157, 17, 157, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(158, 18, 158, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(159, 19, 159, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(160, 20, 160, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(161, 1, 161, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(162, 2, 162, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(163, 3, 163, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(164, 4, 164, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(165, 5, 165, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(166, 6, 166, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(167, 7, 167, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(168, 8, 168, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(169, 9, 169, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(170, 10, 170, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(171, 11, 171, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(172, 12, 172, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(173, 13, 173, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(174, 14, 174, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(175, 15, 175, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(176, 16, 176, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(177, 17, 177, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(178, 18, 178, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(179, 19, 179, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(180, 20, 180, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(181, 1, 181, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(182, 2, 182, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(183, 3, 183, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(184, 4, 184, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(185, 5, 185, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(186, 6, 186, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(187, 7, 187, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(188, 8, 188, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(189, 9, 189, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(190, 10, 190, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(191, 11, 191, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(192, 12, 192, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(193, 13, 193, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(194, 14, 194, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(195, 15, 195, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(196, 16, 196, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(197, 17, 197, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(198, 18, 198, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(199, 19, 199, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(200, 20, 200, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(201, 1, 201, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(202, 2, 202, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(203, 3, 203, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(204, 4, 204, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(205, 5, 205, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(206, 6, 206, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(207, 7, 207, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(208, 8, 208, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(209, 9, 209, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(210, 10, 210, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(211, 11, 211, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(212, 12, 212, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(213, 13, 213, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(214, 14, 214, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(215, 15, 215, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(216, 16, 216, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(217, 17, 217, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(218, 18, 218, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(219, 19, 219, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(220, 20, 220, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(221, 1, 221, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(222, 2, 222, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(223, 3, 223, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(224, 4, 224, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(225, 5, 225, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(226, 6, 226, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(227, 7, 227, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(228, 8, 228, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(229, 9, 229, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(230, 10, 230, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(231, 11, 231, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(232, 12, 232, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(233, 13, 233, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(234, 14, 234, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(235, 15, 235, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(236, 16, 236, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(237, 17, 237, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(238, 18, 238, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(239, 19, 239, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(240, 20, 240, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(241, 1, 241, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(242, 2, 242, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(243, 3, 243, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(244, 4, 244, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(245, 5, 245, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(246, 6, 246, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(247, 7, 247, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(248, 8, 248, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(249, 9, 249, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(250, 10, 250, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(251, 11, 251, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(252, 12, 252, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(253, 13, 253, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(254, 14, 254, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(255, 15, 255, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(256, 16, 256, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(257, 17, 257, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(258, 18, 258, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(259, 19, 259, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(260, 20, 260, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(261, 1, 261, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(262, 2, 262, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(263, 3, 263, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(264, 4, 264, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(265, 5, 265, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(266, 6, 266, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(267, 7, 267, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(268, 8, 268, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(269, 9, 269, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(270, 10, 270, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(271, 11, 271, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(272, 12, 272, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(273, 13, 273, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(274, 14, 274, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(275, 15, 275, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(276, 16, 276, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(277, 17, 277, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(278, 18, 278, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(279, 19, 279, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(280, 20, 280, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(281, 1, 281, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(282, 2, 282, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(283, 3, 283, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(284, 4, 284, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(285, 5, 285, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(286, 6, 286, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(287, 7, 287, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(288, 8, 288, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(289, 9, 289, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(290, 10, 290, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(291, 11, 291, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(292, 12, 292, '2026-05-27', '08:30:00', '10:30:00', 'Introduction aux concepts de base.', NULL, 'cours', '2026-05-28 00:47:51', '2026-05-28 00:47:51');

-- --------------------------------------------------------

--
-- Structure de la table `live_streams`
--

CREATE TABLE `live_streams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `stream_url` varchar(255) NOT NULL,
  `is_live` tinyint(1) NOT NULL DEFAULT 0,
  `started_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `live_streams`
--

INSERT INTO `live_streams` (`id`, `module_id`, `professor_id`, `title`, `description`, `stream_url`, `is_live`, `started_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Session Live : Algorithmique 1', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(2, 2, 2, 'Session Live : Programmation C', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(3, 3, 3, 'Session Live : Mathématiques 1', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(4, 4, 4, 'Session Live : Architecture des ordinateurs', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(5, 5, 5, 'Session Live : Anglais technique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(6, 6, 6, 'Session Live : Communication', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(7, 7, 7, 'Session Live : Algorithmique 2', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(8, 8, 8, 'Session Live : Structures de données', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(9, 9, 9, 'Session Live : Mathématiques 2', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(10, 10, 10, 'Session Live : Systèmes d\'exploitation', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(11, 11, 11, 'Session Live : Base de données', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(12, 12, 12, 'Session Live : Python', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(13, 13, 13, 'Session Live : Java', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:37', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(14, 14, 14, 'Session Live : UML', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(15, 15, 15, 'Session Live : Réseaux informatiques', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(16, 16, 16, 'Session Live : Développement Web', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(17, 17, 17, 'Session Live : Linux', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(18, 18, 18, 'Session Live : Probabilités', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(19, 19, 19, 'Session Live : Génie logiciel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(20, 20, 20, 'Session Live : PHP/Laravel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(21, 21, 1, 'Session Live : Administration réseau', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(22, 22, 2, 'Session Live : Sécurité informatique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(23, 23, 3, 'Session Live : Mobile Development', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(24, 24, 4, 'Session Live : SQL Avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(25, 25, 5, 'Session Live : Intelligence artificielle', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(26, 26, 6, 'Session Live : Cloud Computing', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(27, 27, 7, 'Session Live : Full Stack', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(28, 28, 8, 'Session Live : Data Mining', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(29, 29, 9, 'Session Live : API REST', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(30, 30, 10, 'Session Live : UI/UX', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(31, 31, 11, 'Session Live : Machine Learning', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(32, 32, 12, 'Session Live : Big Data', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(33, 33, 13, 'Session Live : Docker & DevOps', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(34, 34, 14, 'Session Live : Cybersécurité', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(35, 35, 15, 'Session Live : Projet informatique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(36, 36, 16, 'Session Live : IoT', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(37, 37, 17, 'Session Live : Deep Learning', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:38', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(38, 38, 18, 'Session Live : Blockchain', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(39, 39, 19, 'Session Live : Systèmes distribués', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(40, 40, 20, 'Session Live : Microservices', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(41, 41, 1, 'Session Live : Data Science', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(42, 42, 2, 'Session Live : Gestion de projet', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(43, 43, 3, 'Session Live : Architecture logicielle', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(44, 44, 4, 'Session Live : CI/CD', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(45, 45, 5, 'Session Live : Kubernetes', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(46, 46, 6, 'Session Live : Business Intelligence', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(47, 47, 7, 'Session Live : Entrepreneuriat', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(48, 48, 8, 'Session Live : Projet avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(49, 49, 9, 'Session Live : Stage professionnel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(50, 50, 10, 'Session Live : PFE', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(51, 51, 11, 'Session Live : Innovation digitale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(52, 52, 12, 'Session Live : Audit informatique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(53, 53, 13, 'Session Live : Technologies émergentes', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(54, 54, 14, 'Session Live : Mémoire', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(55, 55, 15, 'Session Live : Soutenance', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(56, 56, 16, 'Session Live : Projet final IA', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(57, 57, 17, 'Session Live : Management IT', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(58, 58, 18, 'Session Live : Veille technologique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(59, 59, 19, 'Session Live : Algorithmique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(60, 60, 20, 'Session Live : Programmation C', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:39', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(61, 61, 1, 'Session Live : Mathématiques', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(62, 62, 2, 'Session Live : Physique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(63, 63, 3, 'Session Live : Électronique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(64, 64, 4, 'Session Live : C avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(65, 65, 5, 'Session Live : Systèmes numériques', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(66, 66, 6, 'Session Live : Microprocesseurs', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(67, 67, 7, 'Session Live : Signaux', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(68, 68, 8, 'Session Live : Linux', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(69, 69, 9, 'Session Live : Microcontrôleurs', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(70, 70, 10, 'Session Live : Électronique numérique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(71, 71, 11, 'Session Live : C++', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(72, 72, 12, 'Session Live : Temps réel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(73, 73, 13, 'Session Live : Réseaux', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(74, 74, 14, 'Session Live : Arduino', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(75, 75, 15, 'Session Live : FPGA', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(76, 76, 16, 'Session Live : Raspberry Pi', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(77, 77, 17, 'Session Live : Capteurs', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(78, 78, 18, 'Session Live : Actionneurs', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(79, 79, 19, 'Session Live : Robotique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(80, 80, 20, 'Session Live : IoT', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(81, 81, 1, 'Session Live : Linux embarqué', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(82, 82, 2, 'Session Live : Automobile embarquée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(83, 83, 3, 'Session Live : Sécurité embarquée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(84, 84, 4, 'Session Live : AI embarquée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(85, 85, 5, 'Session Live : Communication sans fil', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:40', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(86, 86, 6, 'Session Live : Edge Computing', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(87, 87, 7, 'Session Live : Vision embarquée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(88, 88, 8, 'Session Live : Projet', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(89, 89, 9, 'Session Live : Smart Systems', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(90, 90, 10, 'Session Live : Drone Systems', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(91, 91, 11, 'Session Live : Deep Embedded', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(92, 92, 12, 'Session Live : Cybersécurité', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(93, 93, 13, 'Session Live : Cloud IoT', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(94, 94, 14, 'Session Live : Temps réel avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(95, 95, 15, 'Session Live : ARM Architecture', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(96, 96, 16, 'Session Live : Protocoles IoT', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(97, 97, 17, 'Session Live : Projet industriel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(98, 98, 18, 'Session Live : Stage', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(99, 99, 19, 'Session Live : PFE', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(100, 100, 20, 'Session Live : Innovation embarquée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(101, 101, 1, 'Session Live : Véhicules intelligents', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(102, 102, 2, 'Session Live : Industrie 4.0', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(103, 103, 3, 'Session Live : Soutenance', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(104, 104, 4, 'Session Live : Projet IA embarquée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(105, 105, 5, 'Session Live : Smart Robotics', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(106, 106, 6, 'Session Live : Management industriel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(107, 107, 7, 'Session Live : Économie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:41', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(108, 108, 8, 'Session Live : Comptabilité', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(109, 109, 9, 'Session Live : Marketing', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(110, 110, 10, 'Session Live : Communication', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(111, 111, 11, 'Session Live : Finance', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(112, 112, 12, 'Session Live : Management', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(113, 113, 13, 'Session Live : Statistiques', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(114, 114, 14, 'Session Live : Mathématiques financières', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(115, 115, 15, 'Session Live : Ressources humaines', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(116, 116, 16, 'Session Live : Commerce international', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(117, 117, 17, 'Session Live : Fiscalité', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(118, 118, 18, 'Session Live : E-commerce', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(119, 119, 19, 'Session Live : Business Intelligence', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(120, 120, 20, 'Session Live : Gestion projet', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(121, 121, 1, 'Session Live : Analyse financière', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(122, 122, 2, 'Session Live : Droit des affaires', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(123, 123, 3, 'Session Live : Leadership', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(124, 124, 4, 'Session Live : Supply Chain', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(125, 125, 5, 'Session Live : Digital Marketing', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(126, 126, 6, 'Session Live : Innovation', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(127, 127, 7, 'Session Live : Entrepreneuriat', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(128, 128, 8, 'Session Live : Startup Management', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(129, 129, 9, 'Session Live : CRM', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(130, 130, 10, 'Session Live : Business Analytics', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(131, 131, 11, 'Session Live : Management stratégique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(132, 132, 12, 'Session Live : Intelligence économique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(133, 133, 13, 'Session Live : Audit', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:42', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(134, 134, 14, 'Session Live : Gestion risques', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(135, 135, 15, 'Session Live : Data Business', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(136, 136, 16, 'Session Live : Finance avancée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(137, 137, 17, 'Session Live : Transformation digitale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(138, 138, 18, 'Session Live : Stage', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(139, 139, 19, 'Session Live : Projet Business', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(140, 140, 20, 'Session Live : PFE', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(141, 141, 1, 'Session Live : Consulting', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(142, 142, 2, 'Session Live : Management international', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(143, 143, 3, 'Session Live : Soutenance', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(144, 144, 4, 'Session Live : Stage professionnel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(145, 145, 5, 'Session Live : Innovation Business', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(146, 146, 6, 'Session Live : Leadership avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(147, 147, 7, 'Session Live : Dessin architectural', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(148, 148, 8, 'Session Live : Géométrie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(149, 149, 9, 'Session Live : Arts plastiques', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(150, 150, 10, 'Session Live : Histoire architecture', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(151, 151, 11, 'Session Live : Perspective', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(152, 152, 12, 'Session Live : Design intérieur', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(153, 153, 13, 'Session Live : Matériaux construction', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(154, 154, 14, 'Session Live : DAO', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(155, 155, 15, 'Session Live : Urbanisme', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(156, 156, 16, 'Session Live : Architecture résidentielle', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:43', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(157, 157, 17, 'Session Live : Structures', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(158, 158, 18, 'Session Live : Paysagisme', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(159, 159, 19, 'Session Live : BIM', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(160, 160, 20, 'Session Live : Architecture commerciale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(161, 161, 1, 'Session Live : Modélisation 3D', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(162, 162, 2, 'Session Live : Construction durable', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(163, 163, 3, 'Session Live : Smart Cities', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(164, 164, 4, 'Session Live : Patrimoine architectural', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(165, 165, 5, 'Session Live : VR Architecture', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(166, 166, 6, 'Session Live : Design urbain', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(167, 167, 7, 'Session Live : Architecture avancée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(168, 168, 8, 'Session Live : Gestion projet', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(169, 169, 9, 'Session Live : Architecture écologique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(170, 170, 10, 'Session Live : Stage', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(171, 171, 11, 'Session Live : Urbanisme avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(172, 172, 12, 'Session Live : BIM avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(173, 173, 13, 'Session Live : Architecture moderne', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(174, 174, 14, 'Session Live : Structures complexes', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(175, 175, 15, 'Session Live : Architecture hospitalière', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(176, 176, 16, 'Session Live : Architecture intelligente', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(177, 177, 17, 'Session Live : Projet urbain', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(178, 178, 18, 'Session Live : Stage', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:44', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(179, 179, 19, 'Session Live : Projet architectural', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(180, 180, 20, 'Session Live : Cabinet architecture', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(181, 181, 1, 'Session Live : Innovation design', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(182, 182, 2, 'Session Live : Smart Building', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(183, 183, 3, 'Session Live : Projet urbain avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(184, 184, 4, 'Session Live : Management architecture', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(185, 185, 5, 'Session Live : Stage professionnel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(186, 186, 6, 'Session Live : Pré-PFE', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(187, 187, 7, 'Session Live : PFE', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(188, 188, 8, 'Session Live : Mémoire', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(189, 189, 9, 'Session Live : Recherche architecture', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(190, 190, 10, 'Session Live : Architecture internationale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(191, 191, 11, 'Session Live : Soutenance', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(192, 192, 12, 'Session Live : Projet final', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(193, 193, 13, 'Session Live : Entrepreneuriat architecture', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(194, 194, 14, 'Session Live : Urbanisme durable', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(195, 195, 15, 'Session Live : Anatomie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(196, 196, 16, 'Session Live : Biologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:45', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(197, 197, 17, 'Session Live : Chimie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(198, 198, 18, 'Session Live : Histologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(199, 199, 19, 'Session Live : Physiologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(200, 200, 20, 'Session Live : Biochimie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(201, 201, 1, 'Session Live : Microbiologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(202, 202, 2, 'Session Live : Santé publique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(203, 203, 3, 'Session Live : Pharmacologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(204, 204, 4, 'Session Live : Radiologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(205, 205, 5, 'Session Live : Pathologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(206, 206, 6, 'Session Live : Matériaux dentaires', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(207, 207, 7, 'Session Live : Dentisterie conservatrice', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(208, 208, 8, 'Session Live : Endodontie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(209, 209, 9, 'Session Live : Chirurgie buccale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(210, 210, 10, 'Session Live : Prothèse', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(211, 211, 11, 'Session Live : Orthodontie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:46', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(212, 212, 12, 'Session Live : Implantologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:46', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(213, 213, 13, 'Session Live : Pédodontie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(214, 214, 14, 'Session Live : Parodontologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(215, 215, 15, 'Session Live : Clinique dentaire', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(216, 216, 16, 'Session Live : Esthétique dentaire', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(217, 217, 17, 'Session Live : Stage clinique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(218, 218, 18, 'Session Live : Cas médicaux', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(219, 219, 19, 'Session Live : Chirurgie avancée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(220, 220, 20, 'Session Live : Diagnostic', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(221, 221, 1, 'Session Live : Imagerie dentaire', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(222, 222, 2, 'Session Live : Santé bucco-dentaire', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(223, 223, 3, 'Session Live : Stage hospitalier', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(224, 224, 4, 'Session Live : Orthodontie avancée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(225, 225, 5, 'Session Live : Implantologie avancée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(226, 226, 6, 'Session Live : Recherche', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(227, 227, 7, 'Session Live : Clinique avancée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(228, 228, 8, 'Session Live : Cas complexes', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(229, 229, 9, 'Session Live : Gestion cabinet', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:47', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(230, 230, 10, 'Session Live : PFE', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48');
INSERT INTO `live_streams` (`id`, `module_id`, `professor_id`, `title`, `description`, `stream_url`, `is_live`, `started_at`, `created_at`, `updated_at`) VALUES
(231, 231, 11, 'Session Live : Internat', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(232, 232, 12, 'Session Live : Stage professionnel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(233, 233, 13, 'Session Live : Projet médical', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(234, 234, 14, 'Session Live : Soutenance', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(235, 235, 15, 'Session Live : Recherche médicale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(236, 236, 16, 'Session Live : Cas cliniques avancés', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(237, 237, 17, 'Session Live : Chirurgie spécialisée', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(238, 238, 18, 'Session Live : Innovation médicale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(239, 239, 19, 'Session Live : Soutenance finale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(240, 240, 20, 'Session Live : Projet final', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(241, 241, 1, 'Session Live : Gestion clinique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(242, 242, 2, 'Session Live : Éthique médicale', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(243, 243, 3, 'Session Live : Mathématiques', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(244, 244, 4, 'Session Live : Physique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(245, 245, 5, 'Session Live : Dessin technique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(246, 246, 6, 'Session Live : Chimie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(247, 247, 7, 'Session Live : Informatique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(248, 248, 8, 'Session Live : Communication', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(249, 249, 9, 'Session Live : Résistance des matériaux', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(250, 250, 10, 'Session Live : Topographie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:48', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(251, 251, 11, 'Session Live : Mécanique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(252, 252, 12, 'Session Live : Géologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(253, 253, 13, 'Session Live : DAO/CAO', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(254, 254, 14, 'Session Live : Anglais technique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(255, 255, 15, 'Session Live : Béton armé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(256, 256, 16, 'Session Live : Hydraulique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(257, 257, 17, 'Session Live : Construction métallique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(258, 258, 18, 'Session Live : Géotechnique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(259, 259, 19, 'Session Live : Matériaux de construction', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(260, 260, 20, 'Session Live : Mécanique des sols', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(261, 261, 1, 'Session Live : Structures', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(262, 262, 2, 'Session Live : Routes', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(263, 263, 3, 'Session Live : Assainissement', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(264, 264, 4, 'Session Live : Urbanisme', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(265, 265, 5, 'Session Live : Ponts', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(266, 266, 6, 'Session Live : Barrages', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(267, 267, 7, 'Session Live : Calcul des structures', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(268, 268, 8, 'Session Live : BIM', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(269, 269, 9, 'Session Live : Génie parasismique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(270, 270, 10, 'Session Live : Transport', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(271, 271, 11, 'Session Live : Gestion de chantier', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:49', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(272, 272, 12, 'Session Live : Construction durable', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(273, 273, 13, 'Session Live : VRD', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(274, 274, 14, 'Session Live : Projet génie civil', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(275, 275, 15, 'Session Live : Structures avancées', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(276, 276, 16, 'Session Live : Management de projet', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(277, 277, 17, 'Session Live : Architecture technique', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(278, 278, 18, 'Session Live : Estimation des coûts', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(279, 279, 19, 'Session Live : Hydrologie', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(280, 280, 20, 'Session Live : BIM avancé', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(281, 281, 1, 'Session Live : Sécurité chantier', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(282, 282, 2, 'Session Live : Génie environnemental', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(283, 283, 3, 'Session Live : Ouvrages spéciaux', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(284, 284, 4, 'Session Live : Stage', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(285, 285, 5, 'Session Live : PFE', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(286, 286, 6, 'Session Live : Stage professionnel', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(287, 287, 7, 'Session Live : Smart Construction', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(288, 288, 8, 'Session Live : Audit bâtiment', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', 0, '2026-05-27 23:47:50', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(289, 289, 9, 'Session Live : Soutenance', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/JGwWNGJdvx8', 0, '2026-05-27 23:47:51', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(290, 290, 10, 'Session Live : Expertise bâtiment', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', 0, '2026-05-27 23:47:51', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(291, 291, 11, 'Session Live : Management BTP', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 1, '2026-05-27 23:47:51', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(292, 292, 12, 'Session Live : Innovation construction', 'Rejoignez-nous en direct pour poser vos questions.', 'https://www.youtube.com/embed/9bZkp7q19f0', 0, '2026-05-27 23:47:51', '2026-05-28 00:47:51', '2026-05-28 00:47:51');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_05_25_000001_create_university_schema', 1),
(5, '2026_05_25_191509_create_personal_access_tokens_table', 1),
(6, '2026_05_26_000000_add_auth_columns_to_users', 1),
(7, '2026_05_26_000001_create_assignments_table', 1),
(8, '2026_05_26_145508_add_photo_to_users_table', 1),
(9, '2026_05_26_150634_create_grade_histories_table', 1),
(10, '2026_05_26_150647_add_validation_to_grades_table', 1),
(11, '2026_05_26_204500_create_classroom_features_tables', 1),
(12, '2026_05_26_205800_add_ai_summary_to_lesson_logs', 1),
(13, '2026_05_27_000001_add_signature_qr_to_admin_requests', 1),
(14, '2026_05_28_000002_add_signature_fields_to_admin_requests', 1),
(15, '2026_05_28_000002_create_years_table', 1),
(16, '2026_05_28_000003_create_semesters_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `modules`
--

CREATE TABLE `modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filiere_id` bigint(20) UNSIGNED DEFAULT NULL,
  `year` tinyint(3) UNSIGNED NOT NULL,
  `semester` tinyint(3) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `modules`
--

INSERT INTO `modules` (`id`, `filiere_id`, `year`, `semester`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Algorithmique 1', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(2, 1, 1, 1, 'Programmation C', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(3, 1, 1, 1, 'Mathématiques 1', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(4, 1, 1, 1, 'Architecture des ordinateurs', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(5, 1, 1, 1, 'Anglais technique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(6, 1, 1, 1, 'Communication', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(7, 1, 1, 2, 'Algorithmique 2', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(8, 1, 1, 2, 'Structures de données', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(9, 1, 1, 2, 'Mathématiques 2', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(10, 1, 1, 2, 'Systèmes d\'exploitation', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(11, 1, 1, 2, 'Base de données', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(12, 1, 1, 2, 'Python', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(13, 1, 2, 1, 'Java', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(14, 1, 2, 1, 'UML', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(15, 1, 2, 1, 'Réseaux informatiques', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(16, 1, 2, 1, 'Développement Web', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(17, 1, 2, 1, 'Linux', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(18, 1, 2, 1, 'Probabilités', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(19, 1, 2, 2, 'Génie logiciel', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(20, 1, 2, 2, 'PHP/Laravel', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(21, 1, 2, 2, 'Administration réseau', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(22, 1, 2, 2, 'Sécurité informatique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(23, 1, 2, 2, 'Mobile Development', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(24, 1, 2, 2, 'SQL Avancé', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(25, 1, 3, 1, 'Intelligence artificielle', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(26, 1, 3, 1, 'Cloud Computing', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(27, 1, 3, 1, 'Full Stack', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(28, 1, 3, 1, 'Data Mining', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(29, 1, 3, 1, 'API REST', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(30, 1, 3, 1, 'UI/UX', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(31, 1, 3, 2, 'Machine Learning', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(32, 1, 3, 2, 'Big Data', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(33, 1, 3, 2, 'Docker & DevOps', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(34, 1, 3, 2, 'Cybersécurité', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(35, 1, 3, 2, 'Projet informatique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(36, 1, 3, 2, 'IoT', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(37, 1, 4, 1, 'Deep Learning', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(38, 1, 4, 1, 'Blockchain', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(39, 1, 4, 1, 'Systèmes distribués', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(40, 1, 4, 1, 'Microservices', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(41, 1, 4, 1, 'Data Science', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(42, 1, 4, 1, 'Gestion de projet', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(43, 1, 4, 2, 'Architecture logicielle', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(44, 1, 4, 2, 'CI/CD', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(45, 1, 4, 2, 'Kubernetes', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(46, 1, 4, 2, 'Business Intelligence', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(47, 1, 4, 2, 'Entrepreneuriat', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(48, 1, 4, 2, 'Projet avancé', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(49, 1, 5, 1, 'Stage professionnel', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(50, 1, 5, 1, 'PFE', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(51, 1, 5, 1, 'Innovation digitale', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(52, 1, 5, 1, 'Audit informatique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(53, 1, 5, 1, 'Technologies émergentes', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(54, 1, 5, 2, 'Mémoire', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(55, 1, 5, 2, 'Soutenance', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(56, 1, 5, 2, 'Projet final IA', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(57, 1, 5, 2, 'Management IT', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(58, 1, 5, 2, 'Veille technologique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(59, 2, 1, 1, 'Algorithmique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(60, 2, 1, 1, 'Programmation C', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(61, 2, 1, 1, 'Mathématiques', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(62, 2, 1, 1, 'Physique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(63, 2, 1, 1, 'Électronique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(64, 2, 1, 2, 'C avancé', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(65, 2, 1, 2, 'Systèmes numériques', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(66, 2, 1, 2, 'Microprocesseurs', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(67, 2, 1, 2, 'Signaux', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(68, 2, 1, 2, 'Linux', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(69, 2, 2, 1, 'Microcontrôleurs', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(70, 2, 2, 1, 'Électronique numérique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(71, 2, 2, 1, 'C++', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(72, 2, 2, 1, 'Temps réel', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(73, 2, 2, 1, 'Réseaux', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(74, 2, 2, 2, 'Arduino', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(75, 2, 2, 2, 'FPGA', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(76, 2, 2, 2, 'Raspberry Pi', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(77, 2, 2, 2, 'Capteurs', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(78, 2, 2, 2, 'Actionneurs', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(79, 2, 3, 1, 'Robotique', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(80, 2, 3, 1, 'IoT', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(81, 2, 3, 1, 'Linux embarqué', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(82, 2, 3, 1, 'Automobile embarquée', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(83, 2, 3, 1, 'Sécurité embarquée', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(84, 2, 3, 2, 'AI embarquée', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(85, 2, 3, 2, 'Communication sans fil', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(86, 2, 3, 2, 'Edge Computing', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(87, 2, 3, 2, 'Vision embarquée', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(88, 2, 3, 2, 'Projet', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(89, 2, 4, 1, 'Smart Systems', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(90, 2, 4, 1, 'Drone Systems', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(91, 2, 4, 1, 'Deep Embedded', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(92, 2, 4, 1, 'Cybersécurité', '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(93, 2, 4, 1, 'Cloud IoT', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(94, 2, 4, 2, 'Temps réel avancé', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(95, 2, 4, 2, 'ARM Architecture', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(96, 2, 4, 2, 'Protocoles IoT', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(97, 2, 4, 2, 'Projet industriel', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(98, 2, 4, 2, 'Stage', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(99, 2, 5, 1, 'PFE', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(100, 2, 5, 1, 'Innovation embarquée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(101, 2, 5, 1, 'Véhicules intelligents', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(102, 2, 5, 1, 'Industrie 4.0', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(103, 2, 5, 2, 'Soutenance', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(104, 2, 5, 2, 'Projet IA embarquée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(105, 2, 5, 2, 'Smart Robotics', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(106, 2, 5, 2, 'Management industriel', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(107, 3, 1, 1, 'Économie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(108, 3, 1, 1, 'Comptabilité', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(109, 3, 1, 1, 'Marketing', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(110, 3, 1, 1, 'Communication', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(111, 3, 1, 2, 'Finance', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(112, 3, 1, 2, 'Management', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(113, 3, 1, 2, 'Statistiques', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(114, 3, 1, 2, 'Mathématiques financières', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(115, 3, 2, 1, 'Ressources humaines', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(116, 3, 2, 1, 'Commerce international', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(117, 3, 2, 1, 'Fiscalité', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(118, 3, 2, 1, 'E-commerce', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(119, 3, 2, 2, 'Business Intelligence', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(120, 3, 2, 2, 'Gestion projet', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(121, 3, 2, 2, 'Analyse financière', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(122, 3, 2, 2, 'Droit des affaires', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(123, 3, 3, 1, 'Leadership', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(124, 3, 3, 1, 'Supply Chain', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(125, 3, 3, 1, 'Digital Marketing', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(126, 3, 3, 1, 'Innovation', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(127, 3, 3, 2, 'Entrepreneuriat', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(128, 3, 3, 2, 'Startup Management', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(129, 3, 3, 2, 'CRM', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(130, 3, 3, 2, 'Business Analytics', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(131, 3, 4, 1, 'Management stratégique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(132, 3, 4, 1, 'Intelligence économique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(133, 3, 4, 1, 'Audit', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(134, 3, 4, 1, 'Gestion risques', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(135, 3, 4, 2, 'Data Business', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(136, 3, 4, 2, 'Finance avancée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(137, 3, 4, 2, 'Transformation digitale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(138, 3, 4, 2, 'Stage', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(139, 3, 5, 1, 'Projet Business', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(140, 3, 5, 1, 'PFE', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(141, 3, 5, 1, 'Consulting', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(142, 3, 5, 1, 'Management international', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(143, 3, 5, 2, 'Soutenance', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(144, 3, 5, 2, 'Stage professionnel', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(145, 3, 5, 2, 'Innovation Business', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(146, 3, 5, 2, 'Leadership avancé', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(147, 4, 1, 1, 'Dessin architectural', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(148, 4, 1, 1, 'Géométrie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(149, 4, 1, 1, 'Arts plastiques', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(150, 4, 1, 1, 'Histoire architecture', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(151, 4, 1, 2, 'Perspective', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(152, 4, 1, 2, 'Design intérieur', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(153, 4, 1, 2, 'Matériaux construction', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(154, 4, 1, 2, 'DAO', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(155, 4, 2, 1, 'Urbanisme', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(156, 4, 2, 1, 'Architecture résidentielle', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(157, 4, 2, 1, 'Structures', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(158, 4, 2, 1, 'Paysagisme', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(159, 4, 2, 2, 'BIM', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(160, 4, 2, 2, 'Architecture commerciale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(161, 4, 2, 2, 'Modélisation 3D', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(162, 4, 2, 2, 'Construction durable', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(163, 4, 3, 1, 'Smart Cities', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(164, 4, 3, 1, 'Patrimoine architectural', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(165, 4, 3, 1, 'VR Architecture', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(166, 4, 3, 1, 'Design urbain', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(167, 4, 3, 2, 'Architecture avancée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(168, 4, 3, 2, 'Gestion projet', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(169, 4, 3, 2, 'Architecture écologique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(170, 4, 3, 2, 'Stage', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(171, 4, 4, 1, 'Urbanisme avancé', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(172, 4, 4, 1, 'BIM avancé', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(173, 4, 4, 1, 'Architecture moderne', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(174, 4, 4, 1, 'Structures complexes', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(175, 4, 4, 2, 'Architecture hospitalière', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(176, 4, 4, 2, 'Architecture intelligente', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(177, 4, 4, 2, 'Projet urbain', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(178, 4, 4, 2, 'Stage', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(179, 4, 5, 1, 'Projet architectural', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(180, 4, 5, 1, 'Cabinet architecture', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(181, 4, 5, 1, 'Innovation design', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(182, 4, 5, 1, 'Smart Building', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(183, 4, 5, 2, 'Projet urbain avancé', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(184, 4, 5, 2, 'Management architecture', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(185, 4, 5, 2, 'Stage professionnel', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(186, 4, 5, 2, 'Pré-PFE', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(187, 4, 6, 1, 'PFE', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(188, 4, 6, 1, 'Mémoire', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(189, 4, 6, 1, 'Recherche architecture', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(190, 4, 6, 1, 'Architecture internationale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(191, 4, 6, 2, 'Soutenance', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(192, 4, 6, 2, 'Projet final', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(193, 4, 6, 2, 'Entrepreneuriat architecture', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(194, 4, 6, 2, 'Urbanisme durable', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(195, 5, 1, 1, 'Anatomie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(196, 5, 1, 1, 'Biologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(197, 5, 1, 1, 'Chimie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(198, 5, 1, 1, 'Histologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(199, 5, 1, 2, 'Physiologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(200, 5, 1, 2, 'Biochimie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(201, 5, 1, 2, 'Microbiologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(202, 5, 1, 2, 'Santé publique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(203, 5, 2, 1, 'Pharmacologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(204, 5, 2, 1, 'Radiologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(205, 5, 2, 1, 'Pathologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(206, 5, 2, 1, 'Matériaux dentaires', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(207, 5, 2, 2, 'Dentisterie conservatrice', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(208, 5, 2, 2, 'Endodontie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(209, 5, 2, 2, 'Chirurgie buccale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(210, 5, 2, 2, 'Prothèse', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(211, 5, 3, 1, 'Orthodontie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(212, 5, 3, 1, 'Implantologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(213, 5, 3, 1, 'Pédodontie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(214, 5, 3, 1, 'Parodontologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(215, 5, 3, 2, 'Clinique dentaire', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(216, 5, 3, 2, 'Esthétique dentaire', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(217, 5, 3, 2, 'Stage clinique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(218, 5, 3, 2, 'Cas médicaux', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(219, 5, 4, 1, 'Chirurgie avancée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(220, 5, 4, 1, 'Diagnostic', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(221, 5, 4, 1, 'Imagerie dentaire', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(222, 5, 4, 1, 'Santé bucco-dentaire', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(223, 5, 4, 2, 'Stage hospitalier', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(224, 5, 4, 2, 'Orthodontie avancée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(225, 5, 4, 2, 'Implantologie avancée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(226, 5, 4, 2, 'Recherche', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(227, 5, 5, 1, 'Clinique avancée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(228, 5, 5, 1, 'Cas complexes', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(229, 5, 5, 1, 'Gestion cabinet', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(230, 5, 5, 1, 'PFE', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(231, 5, 5, 2, 'Internat', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(232, 5, 5, 2, 'Stage professionnel', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(233, 5, 5, 2, 'Projet médical', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(234, 5, 5, 2, 'Soutenance', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(235, 5, 6, 1, 'Recherche médicale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(236, 5, 6, 1, 'Cas cliniques avancés', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(237, 5, 6, 1, 'Chirurgie spécialisée', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(238, 5, 6, 1, 'Innovation médicale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(239, 5, 6, 2, 'Soutenance finale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(240, 5, 6, 2, 'Projet final', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(241, 5, 6, 2, 'Gestion clinique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(242, 5, 6, 2, 'Éthique médicale', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(243, 6, 1, 1, 'Mathématiques', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(244, 6, 1, 1, 'Physique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(245, 6, 1, 1, 'Dessin technique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(246, 6, 1, 1, 'Chimie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(247, 6, 1, 1, 'Informatique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(248, 6, 1, 1, 'Communication', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(249, 6, 1, 2, 'Résistance des matériaux', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(250, 6, 1, 2, 'Topographie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(251, 6, 1, 2, 'Mécanique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(252, 6, 1, 2, 'Géologie', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(253, 6, 1, 2, 'DAO/CAO', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(254, 6, 1, 2, 'Anglais technique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(255, 6, 2, 1, 'Béton armé', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(256, 6, 2, 1, 'Hydraulique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(257, 6, 2, 1, 'Construction métallique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(258, 6, 2, 1, 'Géotechnique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(259, 6, 2, 1, 'Matériaux de construction', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(260, 6, 2, 2, 'Mécanique des sols', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(261, 6, 2, 2, 'Structures', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(262, 6, 2, 2, 'Routes', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(263, 6, 2, 2, 'Assainissement', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(264, 6, 2, 2, 'Urbanisme', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(265, 6, 3, 1, 'Ponts', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(266, 6, 3, 1, 'Barrages', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(267, 6, 3, 1, 'Calcul des structures', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(268, 6, 3, 1, 'BIM', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(269, 6, 3, 1, 'Génie parasismique', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(270, 6, 3, 2, 'Transport', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(271, 6, 3, 2, 'Gestion de chantier', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(272, 6, 3, 2, 'Construction durable', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(273, 6, 3, 2, 'VRD', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(274, 6, 3, 2, 'Projet génie civil', '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(275, 6, 4, 1, 'Structures avancées', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(276, 6, 4, 1, 'Management de projet', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(277, 6, 4, 1, 'Architecture technique', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(278, 6, 4, 1, 'Estimation des coûts', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(279, 6, 4, 1, 'Hydrologie', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(280, 6, 4, 2, 'BIM avancé', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(281, 6, 4, 2, 'Sécurité chantier', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(282, 6, 4, 2, 'Génie environnemental', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(283, 6, 4, 2, 'Ouvrages spéciaux', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(284, 6, 4, 2, 'Stage', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(285, 6, 5, 1, 'PFE', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(286, 6, 5, 1, 'Stage professionnel', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(287, 6, 5, 1, 'Smart Construction', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(288, 6, 5, 1, 'Audit bâtiment', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(289, 6, 5, 2, 'Soutenance', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(290, 6, 5, 2, 'Expertise bâtiment', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(291, 6, 5, 2, 'Management BTP', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(292, 6, 5, 2, 'Innovation construction', '2026-05-28 00:46:54', '2026-05-28 00:46:54');

-- --------------------------------------------------------

--
-- Structure de la table `module_group`
--

CREATE TABLE `module_group` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `group_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `module_group`
--

INSERT INTO `module_group` (`id`, `module_id`, `group_id`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 4, 1),
(5, 5, 1),
(6, 6, 1),
(7, 7, 1),
(8, 8, 1),
(9, 9, 1),
(10, 10, 1),
(11, 11, 1),
(12, 12, 1),
(13, 13, 2),
(14, 14, 2),
(15, 15, 2),
(16, 16, 2),
(17, 17, 2),
(18, 18, 2),
(19, 19, 2),
(20, 20, 2),
(21, 21, 2),
(22, 22, 2),
(23, 23, 2),
(24, 24, 2),
(25, 25, 3),
(26, 26, 3),
(27, 27, 3),
(28, 28, 3),
(29, 29, 3),
(30, 30, 3),
(31, 31, 3),
(32, 32, 3),
(33, 33, 3),
(34, 34, 3),
(35, 35, 3),
(36, 36, 3),
(37, 37, 4),
(38, 38, 4),
(39, 39, 4),
(40, 40, 4),
(41, 41, 4),
(42, 42, 4),
(43, 43, 4),
(44, 44, 4),
(45, 45, 4),
(46, 46, 4),
(47, 47, 4),
(48, 48, 4),
(49, 49, 5),
(50, 50, 5),
(51, 51, 5),
(52, 52, 5),
(53, 53, 5),
(54, 54, 5),
(55, 55, 5),
(56, 56, 5),
(57, 57, 5),
(58, 58, 5),
(59, 59, 6),
(60, 60, 6),
(61, 61, 6),
(62, 62, 6),
(63, 63, 6),
(64, 64, 6),
(65, 65, 6),
(66, 66, 6),
(67, 67, 6),
(68, 68, 6),
(69, 69, 7),
(70, 70, 7),
(71, 71, 7),
(72, 72, 7),
(73, 73, 7),
(74, 74, 7),
(75, 75, 7),
(76, 76, 7),
(77, 77, 7),
(78, 78, 7),
(79, 79, 8),
(80, 80, 8),
(81, 81, 8),
(82, 82, 8),
(83, 83, 8),
(84, 84, 8),
(85, 85, 8),
(86, 86, 8),
(87, 87, 8),
(88, 88, 8),
(89, 89, 9),
(90, 90, 9),
(91, 91, 9),
(92, 92, 9),
(93, 93, 9),
(94, 94, 9),
(95, 95, 9),
(96, 96, 9),
(97, 97, 9),
(98, 98, 9),
(99, 99, 10),
(100, 100, 10),
(101, 101, 10),
(102, 102, 10),
(103, 103, 10),
(104, 104, 10),
(105, 105, 10),
(106, 106, 10),
(107, 107, 11),
(108, 108, 11),
(109, 109, 11),
(110, 110, 11),
(111, 111, 11),
(112, 112, 11),
(113, 113, 11),
(114, 114, 11),
(115, 115, 12),
(116, 116, 12),
(117, 117, 12),
(118, 118, 12),
(119, 119, 12),
(120, 120, 12),
(121, 121, 12),
(122, 122, 12),
(123, 123, 13),
(124, 124, 13),
(125, 125, 13),
(126, 126, 13),
(127, 127, 13),
(128, 128, 13),
(129, 129, 13),
(130, 130, 13),
(131, 131, 14),
(132, 132, 14),
(133, 133, 14),
(134, 134, 14),
(135, 135, 14),
(136, 136, 14),
(137, 137, 14),
(138, 138, 14),
(139, 139, 15),
(140, 140, 15),
(141, 141, 15),
(142, 142, 15),
(143, 143, 15),
(144, 144, 15),
(145, 145, 15),
(146, 146, 15),
(147, 147, 16),
(148, 148, 16),
(149, 149, 16),
(150, 150, 16),
(151, 151, 16),
(152, 152, 16),
(153, 153, 16),
(154, 154, 16),
(155, 155, 17),
(156, 156, 17),
(157, 157, 17),
(158, 158, 17),
(159, 159, 17),
(160, 160, 17),
(161, 161, 17),
(162, 162, 17),
(163, 163, 18),
(164, 164, 18),
(165, 165, 18),
(166, 166, 18),
(167, 167, 18),
(168, 168, 18),
(169, 169, 18),
(170, 170, 18),
(171, 171, 19),
(172, 172, 19),
(173, 173, 19),
(174, 174, 19),
(175, 175, 19),
(176, 176, 19),
(177, 177, 19),
(178, 178, 19),
(179, 179, 20),
(180, 180, 20),
(181, 181, 20),
(182, 182, 20),
(183, 183, 20),
(184, 184, 20),
(185, 185, 20),
(186, 186, 20),
(187, 195, 21),
(188, 196, 21),
(189, 197, 21),
(190, 198, 21),
(191, 199, 21),
(192, 200, 21),
(193, 201, 21),
(194, 202, 21),
(195, 203, 22),
(196, 204, 22),
(197, 205, 22),
(198, 206, 22),
(199, 207, 22),
(200, 208, 22),
(201, 209, 22),
(202, 210, 22),
(203, 211, 23),
(204, 212, 23),
(205, 213, 23),
(206, 214, 23),
(207, 215, 23),
(208, 216, 23),
(209, 217, 23),
(210, 218, 23),
(211, 219, 24),
(212, 220, 24),
(213, 221, 24),
(214, 222, 24),
(215, 223, 24),
(216, 224, 24),
(217, 225, 24),
(218, 226, 24),
(219, 227, 25),
(220, 228, 25),
(221, 229, 25),
(222, 230, 25),
(223, 231, 25),
(224, 232, 25),
(225, 233, 25),
(226, 234, 25),
(227, 243, 26),
(228, 244, 26),
(229, 245, 26),
(230, 246, 26),
(231, 247, 26),
(232, 248, 26),
(233, 249, 26),
(234, 250, 26),
(235, 251, 26),
(236, 252, 26),
(237, 253, 26),
(238, 254, 26),
(239, 255, 27),
(240, 256, 27),
(241, 257, 27),
(242, 258, 27),
(243, 259, 27),
(244, 260, 27),
(245, 261, 27),
(246, 262, 27),
(247, 263, 27),
(248, 264, 27),
(249, 265, 28),
(250, 266, 28),
(251, 267, 28),
(252, 268, 28),
(253, 269, 28),
(254, 270, 28),
(255, 271, 28),
(256, 272, 28),
(257, 273, 28),
(258, 274, 28),
(259, 275, 29),
(260, 276, 29),
(261, 277, 29),
(262, 278, 29),
(263, 279, 29),
(264, 280, 29),
(265, 281, 29),
(266, 282, 29),
(267, 283, 29),
(268, 284, 29),
(269, 285, 30),
(270, 286, 30),
(271, 287, 30),
(272, 288, 30),
(273, 289, 30),
(274, 290, 30),
(275, 291, 30),
(276, 292, 30);

-- --------------------------------------------------------

--
-- Structure de la table `module_professor`
--

CREATE TABLE `module_professor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `module_professor`
--

INSERT INTO `module_professor` (`id`, `module_id`, `professor_id`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 4),
(5, 5, 5),
(6, 6, 6),
(7, 7, 7),
(8, 8, 8),
(9, 9, 9),
(10, 10, 10),
(11, 11, 11),
(12, 12, 12),
(13, 13, 13),
(14, 14, 14),
(15, 15, 15),
(16, 16, 16),
(17, 17, 17),
(18, 18, 18),
(19, 19, 19),
(20, 20, 20),
(21, 21, 1),
(22, 22, 2),
(23, 23, 3),
(24, 24, 4),
(25, 25, 5),
(26, 26, 6),
(27, 27, 7),
(28, 28, 8),
(29, 29, 9),
(30, 30, 10),
(31, 31, 11),
(32, 32, 12),
(33, 33, 13),
(34, 34, 14),
(35, 35, 15),
(36, 36, 16),
(37, 37, 17),
(38, 38, 18),
(39, 39, 19),
(40, 40, 20),
(41, 41, 1),
(42, 42, 2),
(43, 43, 3),
(44, 44, 4),
(45, 45, 5),
(46, 46, 6),
(47, 47, 7),
(48, 48, 8),
(49, 49, 9),
(50, 50, 10),
(51, 51, 11),
(52, 52, 12),
(53, 53, 13),
(54, 54, 14),
(55, 55, 15),
(56, 56, 16),
(57, 57, 17),
(58, 58, 18),
(59, 59, 19),
(60, 60, 20),
(61, 61, 1),
(62, 62, 2),
(63, 63, 3),
(64, 64, 4),
(65, 65, 5),
(66, 66, 6),
(67, 67, 7),
(68, 68, 8),
(69, 69, 9),
(70, 70, 10),
(71, 71, 11),
(72, 72, 12),
(73, 73, 13),
(74, 74, 14),
(75, 75, 15),
(76, 76, 16),
(77, 77, 17),
(78, 78, 18),
(79, 79, 19),
(80, 80, 20),
(81, 81, 1),
(82, 82, 2),
(83, 83, 3),
(84, 84, 4),
(85, 85, 5),
(86, 86, 6),
(87, 87, 7),
(88, 88, 8),
(89, 89, 9),
(90, 90, 10),
(91, 91, 11),
(92, 92, 12),
(93, 93, 13),
(94, 94, 14),
(95, 95, 15),
(96, 96, 16),
(97, 97, 17),
(98, 98, 18),
(99, 99, 19),
(100, 100, 20),
(101, 101, 1),
(102, 102, 2),
(103, 103, 3),
(104, 104, 4),
(105, 105, 5),
(106, 106, 6),
(107, 107, 7),
(108, 108, 8),
(109, 109, 9),
(110, 110, 10),
(111, 111, 11),
(112, 112, 12),
(113, 113, 13),
(114, 114, 14),
(115, 115, 15),
(116, 116, 16),
(117, 117, 17),
(118, 118, 18),
(119, 119, 19),
(120, 120, 20),
(121, 121, 1),
(122, 122, 2),
(123, 123, 3),
(124, 124, 4),
(125, 125, 5),
(126, 126, 6),
(127, 127, 7),
(128, 128, 8),
(129, 129, 9),
(130, 130, 10),
(131, 131, 11),
(132, 132, 12),
(133, 133, 13),
(134, 134, 14),
(135, 135, 15),
(136, 136, 16),
(137, 137, 17),
(138, 138, 18),
(139, 139, 19),
(140, 140, 20),
(141, 141, 1),
(142, 142, 2),
(143, 143, 3),
(144, 144, 4),
(145, 145, 5),
(146, 146, 6),
(147, 147, 7),
(148, 148, 8),
(149, 149, 9),
(150, 150, 10),
(151, 151, 11),
(152, 152, 12),
(153, 153, 13),
(154, 154, 14),
(155, 155, 15),
(156, 156, 16),
(157, 157, 17),
(158, 158, 18),
(159, 159, 19),
(160, 160, 20),
(161, 161, 1),
(162, 162, 2),
(163, 163, 3),
(164, 164, 4),
(165, 165, 5),
(166, 166, 6),
(167, 167, 7),
(168, 168, 8),
(169, 169, 9),
(170, 170, 10),
(171, 171, 11),
(172, 172, 12),
(173, 173, 13),
(174, 174, 14),
(175, 175, 15),
(176, 176, 16),
(177, 177, 17),
(178, 178, 18),
(179, 179, 19),
(180, 180, 20),
(181, 181, 1),
(182, 182, 2),
(183, 183, 3),
(184, 184, 4),
(185, 185, 5),
(186, 186, 6),
(187, 187, 7),
(188, 188, 8),
(189, 189, 9),
(190, 190, 10),
(191, 191, 11),
(192, 192, 12),
(193, 193, 13),
(194, 194, 14),
(195, 195, 15),
(196, 196, 16),
(197, 197, 17),
(198, 198, 18),
(199, 199, 19),
(200, 200, 20),
(201, 201, 1),
(202, 202, 2),
(203, 203, 3),
(204, 204, 4),
(205, 205, 5),
(206, 206, 6),
(207, 207, 7),
(208, 208, 8),
(209, 209, 9),
(210, 210, 10),
(211, 211, 11),
(212, 212, 12),
(213, 213, 13),
(214, 214, 14),
(215, 215, 15),
(216, 216, 16),
(217, 217, 17),
(218, 218, 18),
(219, 219, 19),
(220, 220, 20),
(221, 221, 1),
(222, 222, 2),
(223, 223, 3),
(224, 224, 4),
(225, 225, 5),
(226, 226, 6),
(227, 227, 7),
(228, 228, 8),
(229, 229, 9),
(230, 230, 10),
(231, 231, 11),
(232, 232, 12),
(233, 233, 13),
(234, 234, 14),
(235, 235, 15),
(236, 236, 16),
(237, 237, 17),
(238, 238, 18),
(239, 239, 19),
(240, 240, 20),
(241, 241, 1),
(242, 242, 2),
(243, 243, 3),
(244, 244, 4),
(245, 245, 5),
(246, 246, 6),
(247, 247, 7),
(248, 248, 8),
(249, 249, 9),
(250, 250, 10),
(251, 251, 11),
(252, 252, 12),
(253, 253, 13),
(254, 254, 14),
(255, 255, 15),
(256, 256, 16),
(257, 257, 17),
(258, 258, 18),
(259, 259, 19),
(260, 260, 20),
(261, 261, 1),
(262, 262, 2),
(263, 263, 3),
(264, 264, 4),
(265, 265, 5),
(266, 266, 6),
(267, 267, 7),
(268, 268, 8),
(269, 269, 9),
(270, 270, 10),
(271, 271, 11),
(272, 272, 12),
(273, 273, 13),
(274, 274, 14),
(275, 275, 15),
(276, 276, 16),
(277, 277, 17),
(278, 278, 18),
(279, 279, 19),
(280, 280, 20),
(281, 281, 1),
(282, 282, 2),
(283, 283, 3),
(284, 284, 4),
(285, 285, 5),
(286, 286, 6),
(287, 287, 7),
(288, 288, 8),
(289, 289, 9),
(290, 290, 10),
(291, 291, 11),
(292, 292, 12);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `link`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Nouvelle inscription en attente', 'L\'utilisateur Houda Aalilija (houda@gmail.com) s\'est inscrit en tant que étudiant et attend votre approbation.', 'http://127.0.0.1:8000/admin/approbations', NULL, '2026-05-28 00:51:25', '2026-05-28 00:51:25');

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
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
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `professors`
--

CREATE TABLE `professors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `speciality` varchar(255) DEFAULT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `professors`
--

INSERT INTO `professors` (`id`, `user_id`, `speciality`, `grade`, `created_at`, `updated_at`) VALUES
(1, 2, 'Informatique, Web', 'Professeur', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(2, 3, 'Bases de données', 'Professeur', '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(3, 4, 'Réseaux, Sécurité', 'Professeur', '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(4, 5, 'IA, Machine Learning', 'Professeur', '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(5, 6, 'Gestion de projet', 'Professeur', '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(6, 7, 'Anglais, Communication', 'Professeur', '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(7, 8, 'Économie, Finance', 'Professeur', '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(8, 9, 'Droit Civil, Pénal', 'Professeur', '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(9, 10, 'Génie Civil, RDM', 'Professeur', '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(10, 11, 'Anatomie, Physiologie', 'Professeur', '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(11, 12, 'Architecture', 'Professeur', '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(12, 13, 'Dentisterie', 'Professeur', '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(13, 14, 'Mathématiques', 'Professeur', '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(14, 15, 'Physique', 'Professeur', '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(15, 16, 'Systèmes Embarqués', 'Professeur', '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(16, 17, 'Marketing', 'Professeur', '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(17, 18, 'Comptabilité', 'Professeur', '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(18, 19, 'Design Urbain', 'Professeur', '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(19, 20, 'Chirurgie Buccale', 'Professeur', '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(20, 21, 'Structures', 'Professeur', '2026-05-28 00:47:00', '2026-05-28 00:47:00');

-- --------------------------------------------------------

--
-- Structure de la table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `duration_minutes` int(10) UNSIGNED NOT NULL DEFAULT 15,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `quiz_answers`
--

CREATE TABLE `quiz_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_question_id` bigint(20) UNSIGNED NOT NULL,
  `answer_text` varchar(255) NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `quiz_submissions`
--

CREATE TABLE `quiz_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reactions`
--

CREATE TABLE `reactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `reactionable_type` varchar(255) NOT NULL,
  `reactionable_id` bigint(20) UNSIGNED NOT NULL,
  `emoji` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `capacity` int(10) UNSIGNED NOT NULL DEFAULT 30,
  `building` varchar(255) DEFAULT NULL,
  `equipment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `capacity`, `building`, `equipment`, `created_at`, `updated_at`) VALUES
(1, 'Amphi A', 200, 'Bâtiment A', 'Projecteur, Son, Climatisation', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(2, 'Amphi B', 150, 'Bâtiment A', 'Projecteur, Micro', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(3, 'Salle B101', 40, 'Bâtiment B', 'PC, Projecteur, Tableau', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(4, 'Salle B102', 40, 'Bâtiment B', 'PC, Projecteur, Tableau', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(5, 'Salle C201', 35, 'Bâtiment C', 'Tableau interactif', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(6, 'Salle C202', 35, 'Bâtiment C', 'Tableau interactif', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(7, 'Labo Informatique', 30, 'Bâtiment D', '30 postes, Internet haut débit', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(8, 'Labo Réseaux', 28, 'Bâtiment D', 'Équipement Cisco, Switch', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(9, 'Salle TD1', 25, 'Bâtiment E', 'Tableau blanc, Vidéo', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(10, 'Salle TD2', 25, 'Bâtiment E', 'Tableau blanc, Vidéo', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(11, 'Salle Architecture', 40, 'Bâtiment F', 'Tables à dessin, Traceurs', '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(12, 'Clinique Dentaire', 50, 'Bâtiment G', 'Fauteuils dentaires, Radiologie', '2026-05-28 00:46:54', '2026-05-28 00:46:54');

-- --------------------------------------------------------

--
-- Structure de la table `room_reservations`
--

CREATE TABLE `room_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'confirmed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `professor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` tinyint(3) UNSIGNED NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `schedules`
--

INSERT INTO `schedules` (`id`, `group_id`, `professor_id`, `module_id`, `room_id`, `day_of_week`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(2, 1, 2, 2, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(3, 1, 3, 3, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(4, 1, 4, 4, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(5, 1, 5, 5, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(6, 1, 6, 6, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(7, 1, 7, 7, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(8, 1, 8, 8, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(9, 1, 9, 9, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(10, 1, 10, 10, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(11, 1, 11, 11, 11, 5, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(12, 1, 12, 12, 12, 6, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(13, 2, 13, 13, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(14, 2, 14, 14, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(15, 2, 15, 15, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(16, 2, 16, 16, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(17, 2, 17, 17, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(18, 2, 18, 18, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(19, 2, 19, 19, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(20, 2, 20, 20, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(21, 2, 1, 21, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(22, 2, 2, 22, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(23, 2, 3, 23, 11, 5, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(24, 2, 4, 24, 12, 6, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(25, 3, 5, 25, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(26, 3, 6, 26, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(27, 3, 7, 27, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(28, 3, 8, 28, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(29, 3, 9, 29, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(30, 3, 10, 30, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(31, 3, 11, 31, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(32, 3, 12, 32, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(33, 3, 13, 33, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(34, 3, 14, 34, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(35, 3, 15, 35, 11, 5, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(36, 3, 16, 36, 12, 6, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(37, 4, 17, 37, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(38, 4, 18, 38, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(39, 4, 19, 39, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(40, 4, 20, 40, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(41, 4, 1, 41, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(42, 4, 2, 42, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(43, 4, 3, 43, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(44, 4, 4, 44, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(45, 4, 5, 45, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(46, 4, 6, 46, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(47, 4, 7, 47, 11, 5, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(48, 4, 8, 48, 12, 6, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(49, 5, 9, 49, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(50, 5, 10, 50, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(51, 5, 11, 51, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(52, 5, 12, 52, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(53, 5, 13, 53, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(54, 5, 14, 54, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(55, 5, 15, 55, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(56, 5, 16, 56, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(57, 5, 17, 57, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(58, 5, 18, 58, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(59, 6, 19, 59, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(60, 6, 20, 60, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(61, 6, 1, 61, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(62, 6, 2, 62, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(63, 6, 3, 63, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(64, 6, 4, 64, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(65, 6, 5, 65, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(66, 6, 6, 66, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(67, 6, 7, 67, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(68, 6, 8, 68, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(69, 7, 9, 69, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(70, 7, 10, 70, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(71, 7, 11, 71, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(72, 7, 12, 72, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(73, 7, 13, 73, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(74, 7, 14, 74, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(75, 7, 15, 75, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(76, 7, 16, 76, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(77, 7, 17, 77, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(78, 7, 18, 78, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(79, 8, 19, 79, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(80, 8, 20, 80, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(81, 8, 1, 81, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(82, 8, 2, 82, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(83, 8, 3, 83, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(84, 8, 4, 84, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(85, 8, 5, 85, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(86, 8, 6, 86, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(87, 8, 7, 87, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(88, 8, 8, 88, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(89, 9, 9, 89, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(90, 9, 10, 90, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(91, 9, 11, 91, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(92, 9, 12, 92, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(93, 9, 13, 93, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(94, 9, 14, 94, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(95, 9, 15, 95, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(96, 9, 16, 96, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(97, 9, 17, 97, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(98, 9, 18, 98, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(99, 10, 19, 99, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(100, 10, 20, 100, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(101, 10, 1, 101, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(102, 10, 2, 102, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(103, 10, 3, 103, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(104, 10, 4, 104, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(105, 10, 5, 105, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(106, 10, 6, 106, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(107, 11, 7, 107, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(108, 11, 8, 108, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(109, 11, 9, 109, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(110, 11, 10, 110, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(111, 11, 11, 111, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(112, 11, 12, 112, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(113, 11, 13, 113, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(114, 11, 14, 114, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(115, 12, 15, 115, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(116, 12, 16, 116, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(117, 12, 17, 117, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(118, 12, 18, 118, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(119, 12, 19, 119, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(120, 12, 20, 120, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(121, 12, 1, 121, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(122, 12, 2, 122, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(123, 13, 3, 123, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(124, 13, 4, 124, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(125, 13, 5, 125, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(126, 13, 6, 126, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(127, 13, 7, 127, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(128, 13, 8, 128, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(129, 13, 9, 129, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(130, 13, 10, 130, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(131, 14, 11, 131, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(132, 14, 12, 132, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(133, 14, 13, 133, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(134, 14, 14, 134, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(135, 14, 15, 135, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(136, 14, 16, 136, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(137, 14, 17, 137, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(138, 14, 18, 138, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(139, 15, 19, 139, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(140, 15, 20, 140, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(141, 15, 1, 141, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(142, 15, 2, 142, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(143, 15, 3, 143, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(144, 15, 4, 144, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(145, 15, 5, 145, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(146, 15, 6, 146, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(147, 16, 7, 147, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(148, 16, 8, 148, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(149, 16, 9, 149, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(150, 16, 10, 150, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(151, 16, 11, 151, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(152, 16, 12, 152, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(153, 16, 13, 153, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(154, 16, 14, 154, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(155, 17, 15, 155, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(156, 17, 16, 156, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(157, 17, 17, 157, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(158, 17, 18, 158, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(159, 17, 19, 159, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(160, 17, 20, 160, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(161, 17, 1, 161, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(162, 17, 2, 162, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(163, 18, 3, 163, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(164, 18, 4, 164, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(165, 18, 5, 165, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(166, 18, 6, 166, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(167, 18, 7, 167, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(168, 18, 8, 168, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(169, 18, 9, 169, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(170, 18, 10, 170, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(171, 19, 11, 171, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(172, 19, 12, 172, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(173, 19, 13, 173, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(174, 19, 14, 174, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(175, 19, 15, 175, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(176, 19, 16, 176, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(177, 19, 17, 177, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(178, 19, 18, 178, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(179, 20, 19, 179, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(180, 20, 20, 180, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(181, 20, 1, 181, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(182, 20, 2, 182, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(183, 20, 3, 183, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(184, 20, 4, 184, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(185, 20, 5, 185, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(186, 20, 6, 186, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(187, 21, 15, 195, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(188, 21, 16, 196, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(189, 21, 17, 197, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(190, 21, 18, 198, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(191, 21, 19, 199, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(192, 21, 20, 200, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(193, 21, 1, 201, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(194, 21, 2, 202, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(195, 22, 3, 203, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(196, 22, 4, 204, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(197, 22, 5, 205, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(198, 22, 6, 206, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(199, 22, 7, 207, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(200, 22, 8, 208, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(201, 22, 9, 209, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(202, 22, 10, 210, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(203, 23, 11, 211, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(204, 23, 12, 212, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(205, 23, 13, 213, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(206, 23, 14, 214, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(207, 23, 15, 215, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(208, 23, 16, 216, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(209, 23, 17, 217, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(210, 23, 18, 218, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(211, 24, 19, 219, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(212, 24, 20, 220, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(213, 24, 1, 221, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(214, 24, 2, 222, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(215, 24, 3, 223, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(216, 24, 4, 224, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(217, 24, 5, 225, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(218, 24, 6, 226, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(219, 25, 7, 227, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(220, 25, 8, 228, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(221, 25, 9, 229, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(222, 25, 10, 230, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(223, 25, 11, 231, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(224, 25, 12, 232, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(225, 25, 13, 233, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(226, 25, 14, 234, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(227, 26, 3, 243, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(228, 26, 4, 244, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(229, 26, 5, 245, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(230, 26, 6, 246, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(231, 26, 7, 247, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(232, 26, 8, 248, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(233, 26, 9, 249, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(234, 26, 10, 250, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(235, 26, 11, 251, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(236, 26, 12, 252, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(237, 26, 13, 253, 11, 5, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(238, 26, 14, 254, 12, 6, '10:45:00', '12:45:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(239, 27, 15, 255, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(240, 27, 16, 256, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(241, 27, 17, 257, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(242, 27, 18, 258, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:33', '2026-05-28 00:47:33'),
(243, 27, 19, 259, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(244, 27, 20, 260, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(245, 27, 1, 261, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(246, 27, 2, 262, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(247, 27, 3, 263, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(248, 27, 4, 264, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(249, 28, 5, 265, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(250, 28, 6, 266, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(251, 28, 7, 267, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(252, 28, 8, 268, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(253, 28, 9, 269, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(254, 28, 10, 270, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(255, 28, 11, 271, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(256, 28, 12, 272, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(257, 28, 13, 273, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(258, 28, 14, 274, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(259, 29, 15, 275, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(260, 29, 16, 276, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(261, 29, 17, 277, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(262, 29, 18, 278, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(263, 29, 19, 279, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(264, 29, 20, 280, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(265, 29, 1, 281, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(266, 29, 2, 282, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(267, 29, 3, 283, 9, 3, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(268, 29, 4, 284, 10, 4, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(269, 30, 5, 285, 1, 1, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(270, 30, 6, 286, 2, 2, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(271, 30, 7, 287, 3, 3, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(272, 30, 8, 288, 4, 4, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(273, 30, 9, 289, 5, 5, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(274, 30, 10, 290, 6, 6, '08:30:00', '10:30:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(275, 30, 11, 291, 7, 1, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34'),
(276, 30, 12, 292, 8, 2, '10:45:00', '12:45:00', '2026-05-28 00:47:34', '2026-05-28 00:47:34');

-- --------------------------------------------------------

--
-- Structure de la table `semesters`
--

CREATE TABLE `semesters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `year_id` bigint(20) UNSIGNED NOT NULL,
  `semester_number` tinyint(3) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `semesters`
--

INSERT INTO `semesters` (`id`, `year_id`, `semester_number`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(2, 1, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(3, 2, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(4, 2, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(5, 3, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(6, 3, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(7, 4, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(8, 4, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(9, 5, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(10, 5, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(11, 6, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(12, 6, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(13, 7, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(14, 7, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(15, 8, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(16, 8, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(17, 9, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(18, 9, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(19, 10, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(20, 10, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(21, 11, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(22, 11, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(23, 12, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(24, 12, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(25, 13, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(26, 13, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(27, 14, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(28, 14, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(29, 15, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(30, 15, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(31, 16, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(32, 16, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(33, 17, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(34, 17, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(35, 18, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(36, 18, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(37, 19, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(38, 19, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(39, 20, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(40, 20, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(41, 21, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(42, 21, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(43, 22, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(44, 22, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(45, 23, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(46, 23, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(47, 24, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(48, 24, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(49, 25, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(50, 25, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(51, 26, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(52, 26, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(53, 27, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(54, 27, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(55, 28, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(56, 28, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(57, 29, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(58, 29, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(59, 30, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(60, 30, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(61, 31, 1, '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(62, 31, 2, '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(63, 32, 1, '2026-05-28 00:46:54', '2026-05-28 00:46:54'),
(64, 32, 2, '2026-05-28 00:46:54', '2026-05-28 00:46:54');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('28kwkG7JZBT6gAsaYp1hoevwcPgGgmr49bdZQNT0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOGhLUW1ZcFA1TWJEV3VzaUw3enp3eW9EVGVJRFZ6OHlFV1k0c1N2UiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1779935721);

-- --------------------------------------------------------

--
-- Structure de la table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `group_id` bigint(20) UNSIGNED NOT NULL,
  `cne` varchar(255) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `students`
--

INSERT INTO `students` (`id`, `user_id`, `group_id`, `cne`, `birth_date`, `created_at`, `updated_at`) VALUES
(1, 22, 1, 'K100000001', '2001-01-01', '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(2, 23, 1, 'K100000002', '2002-01-01', '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(3, 24, 1, 'K100000003', '2003-01-01', '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(4, 25, 1, 'K100000004', '2004-01-01', '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(5, 26, 2, 'K100000005', '2000-01-01', '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(6, 27, 2, 'K100000006', '2001-01-01', '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(7, 28, 2, 'K100000007', '2002-01-01', '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(8, 29, 2, 'K100000008', '2003-01-01', '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(9, 30, 3, 'K100000009', '2004-01-01', '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(10, 31, 3, 'K100000010', '2000-01-01', '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(11, 32, 3, 'K100000011', '2001-01-01', '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(12, 33, 3, 'K100000012', '2002-01-01', '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(13, 34, 4, 'K100000013', '2003-01-01', '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(14, 35, 4, 'K100000014', '2004-01-01', '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(15, 36, 4, 'K100000015', '2000-01-01', '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(16, 37, 4, 'K100000016', '2001-01-01', '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(17, 38, 5, 'K100000017', '2002-01-01', '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(18, 39, 5, 'K100000018', '2003-01-01', '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(19, 40, 5, 'K100000019', '2004-01-01', '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(20, 41, 5, 'K100000020', '2000-01-01', '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(21, 42, 6, 'K100000021', '2001-01-01', '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(22, 43, 6, 'K100000022', '2002-01-01', '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(23, 44, 6, 'K100000023', '2003-01-01', '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(24, 45, 6, 'K100000024', '2004-01-01', '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(25, 46, 7, 'K100000025', '2000-01-01', '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(26, 47, 7, 'K100000026', '2001-01-01', '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(27, 48, 7, 'K100000027', '2002-01-01', '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(28, 49, 7, 'K100000028', '2003-01-01', '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(29, 50, 8, 'K100000029', '2004-01-01', '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(30, 51, 8, 'K100000030', '2000-01-01', '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(31, 52, 8, 'K100000031', '2001-01-01', '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(32, 53, 8, 'K100000032', '2002-01-01', '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(33, 54, 9, 'K100000033', '2003-01-01', '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(34, 55, 9, 'K100000034', '2004-01-01', '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(35, 56, 9, 'K100000035', '2000-01-01', '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(36, 57, 9, 'K100000036', '2001-01-01', '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(37, 58, 10, 'K100000037', '2002-01-01', '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(38, 59, 10, 'K100000038', '2003-01-01', '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(39, 60, 10, 'K100000039', '2004-01-01', '2026-05-28 00:47:10', '2026-05-28 00:47:10'),
(40, 61, 10, 'K100000040', '2000-01-01', '2026-05-28 00:47:10', '2026-05-28 00:47:10'),
(41, 62, 11, 'K100000041', '2001-01-01', '2026-05-28 00:47:10', '2026-05-28 00:47:10'),
(42, 63, 11, 'K100000042', '2002-01-01', '2026-05-28 00:47:11', '2026-05-28 00:47:11'),
(43, 64, 11, 'K100000043', '2003-01-01', '2026-05-28 00:47:11', '2026-05-28 00:47:11'),
(44, 65, 11, 'K100000044', '2004-01-01', '2026-05-28 00:47:11', '2026-05-28 00:47:11'),
(45, 66, 12, 'K100000045', '2000-01-01', '2026-05-28 00:47:12', '2026-05-28 00:47:12'),
(46, 67, 12, 'K100000046', '2001-01-01', '2026-05-28 00:47:12', '2026-05-28 00:47:12'),
(47, 68, 12, 'K100000047', '2002-01-01', '2026-05-28 00:47:12', '2026-05-28 00:47:12'),
(48, 69, 12, 'K100000048', '2003-01-01', '2026-05-28 00:47:13', '2026-05-28 00:47:13'),
(49, 70, 13, 'K100000049', '2004-01-01', '2026-05-28 00:47:13', '2026-05-28 00:47:13'),
(50, 71, 13, 'K100000050', '2000-01-01', '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(51, 72, 13, 'K100000051', '2001-01-01', '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(52, 73, 13, 'K100000052', '2002-01-01', '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(53, 74, 14, 'K100000053', '2003-01-01', '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(54, 75, 14, 'K100000054', '2004-01-01', '2026-05-28 00:47:15', '2026-05-28 00:47:15'),
(55, 76, 14, 'K100000055', '2000-01-01', '2026-05-28 00:47:15', '2026-05-28 00:47:15'),
(56, 77, 14, 'K100000056', '2001-01-01', '2026-05-28 00:47:15', '2026-05-28 00:47:15'),
(57, 78, 15, 'K100000057', '2002-01-01', '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(58, 79, 15, 'K100000058', '2003-01-01', '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(59, 80, 15, 'K100000059', '2004-01-01', '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(60, 81, 15, 'K100000060', '2000-01-01', '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(61, 82, 16, 'K100000061', '2001-01-01', '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(62, 83, 16, 'K100000062', '2002-01-01', '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(63, 84, 16, 'K100000063', '2003-01-01', '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(64, 85, 16, 'K100000064', '2004-01-01', '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(65, 86, 17, 'K100000065', '2000-01-01', '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(66, 87, 17, 'K100000066', '2001-01-01', '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(67, 88, 17, 'K100000067', '2002-01-01', '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(68, 89, 17, 'K100000068', '2003-01-01', '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(69, 90, 18, 'K100000069', '2004-01-01', '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(70, 91, 18, 'K100000070', '2000-01-01', '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(71, 92, 18, 'K100000071', '2001-01-01', '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(72, 93, 18, 'K100000072', '2002-01-01', '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(73, 94, 19, 'K100000073', '2003-01-01', '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(74, 95, 19, 'K100000074', '2004-01-01', '2026-05-28 00:47:20', '2026-05-28 00:47:20'),
(75, 96, 19, 'K100000075', '2000-01-01', '2026-05-28 00:47:20', '2026-05-28 00:47:20'),
(76, 97, 19, 'K100000076', '2001-01-01', '2026-05-28 00:47:20', '2026-05-28 00:47:20'),
(77, 98, 20, 'K100000077', '2002-01-01', '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(78, 99, 20, 'K100000078', '2003-01-01', '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(79, 100, 20, 'K100000079', '2004-01-01', '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(80, 101, 20, 'K100000080', '2000-01-01', '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(81, 102, 21, 'K100000081', '2001-01-01', '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(82, 103, 21, 'K100000082', '2002-01-01', '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(83, 104, 21, 'K100000083', '2003-01-01', '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(84, 105, 21, 'K100000084', '2004-01-01', '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(85, 106, 22, 'K100000085', '2000-01-01', '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(86, 107, 22, 'K100000086', '2001-01-01', '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(87, 108, 22, 'K100000087', '2002-01-01', '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(88, 109, 22, 'K100000088', '2003-01-01', '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(89, 110, 23, 'K100000089', '2004-01-01', '2026-05-28 00:47:24', '2026-05-28 00:47:24'),
(90, 111, 23, 'K100000090', '2000-01-01', '2026-05-28 00:47:24', '2026-05-28 00:47:24'),
(91, 112, 23, 'K100000091', '2001-01-01', '2026-05-28 00:47:24', '2026-05-28 00:47:24'),
(92, 113, 23, 'K100000092', '2002-01-01', '2026-05-28 00:47:24', '2026-05-28 00:47:24'),
(93, 114, 24, 'K100000093', '2003-01-01', '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(94, 115, 24, 'K100000094', '2004-01-01', '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(95, 116, 24, 'K100000095', '2000-01-01', '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(96, 117, 24, 'K100000096', '2001-01-01', '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(97, 118, 25, 'K100000097', '2002-01-01', '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(98, 119, 25, 'K100000098', '2003-01-01', '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(99, 120, 25, 'K100000099', '2004-01-01', '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(100, 121, 25, 'K100000100', '2000-01-01', '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(101, 122, 26, 'K100000101', '2001-01-01', '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(102, 123, 26, 'K100000102', '2002-01-01', '2026-05-28 00:47:27', '2026-05-28 00:47:27'),
(103, 124, 26, 'K100000103', '2003-01-01', '2026-05-28 00:47:27', '2026-05-28 00:47:27'),
(104, 125, 26, 'K100000104', '2004-01-01', '2026-05-28 00:47:27', '2026-05-28 00:47:27'),
(105, 126, 27, 'K100000105', '2000-01-01', '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(106, 127, 27, 'K100000106', '2001-01-01', '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(107, 128, 27, 'K100000107', '2002-01-01', '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(108, 129, 27, 'K100000108', '2003-01-01', '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(109, 130, 28, 'K100000109', '2004-01-01', '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(110, 131, 28, 'K100000110', '2000-01-01', '2026-05-28 00:47:29', '2026-05-28 00:47:29'),
(111, 132, 28, 'K100000111', '2001-01-01', '2026-05-28 00:47:29', '2026-05-28 00:47:29'),
(112, 133, 28, 'K100000112', '2002-01-01', '2026-05-28 00:47:29', '2026-05-28 00:47:29'),
(113, 134, 29, 'K100000113', '2003-01-01', '2026-05-28 00:47:30', '2026-05-28 00:47:30'),
(114, 135, 29, 'K100000114', '2004-01-01', '2026-05-28 00:47:30', '2026-05-28 00:47:30'),
(115, 136, 29, 'K100000115', '2000-01-01', '2026-05-28 00:47:30', '2026-05-28 00:47:30'),
(116, 137, 29, 'K100000116', '2001-01-01', '2026-05-28 00:47:31', '2026-05-28 00:47:31'),
(117, 138, 30, 'K100000117', '2002-01-01', '2026-05-28 00:47:31', '2026-05-28 00:47:31'),
(118, 139, 30, 'K100000118', '2003-01-01', '2026-05-28 00:47:31', '2026-05-28 00:47:31'),
(119, 140, 30, 'K100000119', '2004-01-01', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(120, 141, 30, 'K100000120', '2000-01-01', '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(121, 142, 21, 'D130478291', NULL, '2026-05-28 00:51:25', '2026-05-28 00:51:25');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `phone` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `microsoft_id` varchar(255) DEFAULT NULL,
  `two_factor_secret` varchar(255) DEFAULT NULL,
  `qr_secret` varchar(255) DEFAULT NULL,
  `face_id` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `phone`, `photo`, `is_active`, `email_verified_at`, `password`, `google_id`, `microsoft_id`, `two_factor_secret`, `qr_secret`, `face_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administration UPF', 'admin@upf.ma', 'admin', '0535123456', NULL, 1, '2026-05-28 00:46:52', '$2y$12$NBYneHPoCC2nVLkpcsDxJeVCyt.gu9tst11DhX5Ju1CKvWl3gSnwm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(2, 'Pr. Mohammed Alaoui', 'mkzadri@upf.ma', 'professor', '0661234000', NULL, 1, '2026-05-28 00:46:55', '$2y$12$sy/Ijs/9jrNgANyc3vChW.GblYJu6NhtgWG4jHQ0bnVx.BGn5MuNC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(3, 'Dr. Fatima Bennani', 'prof2@upf.ma', 'professor', '0661234001', NULL, 1, '2026-05-28 00:46:55', '$2y$12$cI5TyqwG/heqeujkrIaA6OmmxtnMBxIQ69P9Pec0odnr8KOFbft86', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:55', '2026-05-28 00:46:55'),
(4, 'Dr. Youssef El Idrissi', 'prof3@upf.ma', 'professor', '0661234002', NULL, 1, '2026-05-28 00:46:56', '$2y$12$PY4uU9WsaMGYpujA6cXQQuKta.oPsiwUo1uveyXMRT1V1FKBA2X6i', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(5, 'Dr. Sara Tazi', 'prof4@upf.ma', 'professor', '0661234003', NULL, 1, '2026-05-28 00:46:56', '$2y$12$R7qQSXxEXNrOBsbDd6PZPekSeEePJzGg4ljiBDPRQlqYRg5C4GQle', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(6, 'M. Karim Cherkaoui', 'prof5@upf.ma', 'professor', '0661234004', NULL, 1, '2026-05-28 00:46:56', '$2y$12$BK7WDXYyL.ws8mxik6JpU.5c/rPDiqTJvqteSqlOc4dhlDIjEM7kq', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(7, 'Mme. Leila Mansouri', 'prof6@upf.ma', 'professor', '0661234005', NULL, 1, '2026-05-28 00:46:56', '$2y$12$F9GBgoLi0o/3AI6Y/V8kD.zODIojXYJfFekO4xnfIsK9o04rU3.dO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:56', '2026-05-28 00:46:56'),
(8, 'Dr. Hassan Ouazzani', 'prof7@upf.ma', 'professor', '0661234006', NULL, 1, '2026-05-28 00:46:57', '$2y$12$suLBZ9GJU0KTFBGOVQ7.LeTmzJsCvgOuAza08AibTew5qg.h/cDJ2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(9, 'Pr. Aicha Berrada', 'prof8@upf.ma', 'professor', '0661234007', NULL, 1, '2026-05-28 00:46:57', '$2y$12$4OKl2D5.90PWGDiDGwsQsOuuKqJogxJ.fxB1kn2g0cdA1UUtOH3r.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(10, 'Dr. Omar Ziani', 'prof9@upf.ma', 'professor', '0661234008', NULL, 1, '2026-05-28 00:46:57', '$2y$12$sSgaw60Rv46UUcD2GN5dEOVnIi4O6gc4hWC25TM6eRl4UwRT5.3o.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(11, 'Pr. Nadia Lahlou', 'prof10@upf.ma', 'professor', '0661234009', NULL, 1, '2026-05-28 00:46:57', '$2y$12$3dNCMHgiLKAbmuHsQV0LwuRVK.6o0uyHNt.1l5NVE.NeJWUGYkpeG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(12, 'Pr. Adil El Fassi', 'prof11@upf.ma', 'professor', '0661234010', NULL, 1, '2026-05-28 00:46:57', '$2y$12$6TlNFfO3HTKmbC9x0.PJkeQPVyid8Kr1HI39F8aQZmCneMFirvRF6', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:57', '2026-05-28 00:46:57'),
(13, 'Dr. Salma Tber', 'prof12@upf.ma', 'professor', '0661234011', NULL, 1, '2026-05-28 00:46:58', '$2y$12$AWTjtcui8RYRo9yvq7VO8.d4CXSWFz8k6tflmVAs1gLKn2XKLnIYS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(14, 'Pr. Reda Chraibi', 'prof13@upf.ma', 'professor', '0661234012', NULL, 1, '2026-05-28 00:46:58', '$2y$12$0wmtxSvMnllcMTRWAKBSm.yQtbYWycZ4rAB1Z9lBNiTAB5KCxIzjC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(15, 'Dr. Imane El Amrani', 'prof14@upf.ma', 'professor', '0661234013', NULL, 1, '2026-05-28 00:46:58', '$2y$12$U34dLAF30miujy8lABPFU.8Uyelits58spATs3rAAT4/YTy7kZNji', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(16, 'Pr. Yassine Bouazza', 'prof15@upf.ma', 'professor', '0661234014', NULL, 1, '2026-05-28 00:46:58', '$2y$12$IImrdOmyj91hQyOuC48iq.Yb18Ld6Fd.aS43Y8dXXnZhlL/ZCtY9i', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:58', '2026-05-28 00:46:58'),
(17, 'Dr. Kenza Filali', 'prof16@upf.ma', 'professor', '0661234015', NULL, 1, '2026-05-28 00:46:59', '$2y$12$TPDZavZBykG.bZoK8pkVF.Q/IWUnl/PrUcD47bD.dZrjfBGpA2gz2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(18, 'M. Hicham Bennis', 'prof17@upf.ma', 'professor', '0661234016', NULL, 1, '2026-05-28 00:46:59', '$2y$12$VXmDkvHshqngPUgUHqMVkO4NVAdXhBRVH1IZmNDVVHw.Kk0t/dUwa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(19, 'Mme. Soukaina Berrada', 'prof18@upf.ma', 'professor', '0661234017', NULL, 1, '2026-05-28 00:46:59', '$2y$12$UAE8SP8w4TL1KRL3ebMJouvRfyKLWIL6tTGpKXZEPlWTYQeVKNW9m', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(20, 'Dr. Mehdi Tazi', 'prof19@upf.ma', 'professor', '0661234018', NULL, 1, '2026-05-28 00:46:59', '$2y$12$R5B2okW4bLbdhQJ1PU3ccugijSudMr/W5So3JEXHK.PBstxy4JXuu', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:46:59', '2026-05-28 00:46:59'),
(21, 'Pr. Ilias Berrada', 'prof20@upf.ma', 'professor', '0661234019', NULL, 1, '2026-05-28 00:47:00', '$2y$12$6/H0VUb34tZLRGxV0VooWuGH/FQkicECsSlC9XZneHm3cZ3EejiwO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:00', '2026-05-28 00:47:00'),
(22, 'Youssef Bennani', 'etudiant1@upf.ma', 'student', '0661100001', NULL, 1, '2026-05-28 00:47:01', '$2y$12$syckDhR/7dabtCtMmcu.u.ocJDrcYjcNTMQ/GpgqjzR6fiISjqPIm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(23, 'Omar Idrissi', 'etudiant2@upf.ma', 'student', '0661100002', NULL, 1, '2026-05-28 00:47:01', '$2y$12$BX/gk65Yf9eIXSXXpCZwJeLnRN3FYagX5bATyVpqKReoLEVyUJgsm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(24, 'Karim Tazi', 'etudiant3@upf.ma', 'student', '0661100003', NULL, 1, '2026-05-28 00:47:01', '$2y$12$S.smyQFYDNp8MOrVI9a8ueovcR9YuyfWeqkDUtuON1YsndMufpeJu', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(25, 'Mehdi Cherkaoui', 'etudiant4@upf.ma', 'student', '0661100004', NULL, 1, '2026-05-28 00:47:01', '$2y$12$2Y6rrKh4LTMfJSKHnQOXpecx4CQXvu2F4f2aOazG01.9zFuZ4Y6oK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:01', '2026-05-28 00:47:01'),
(26, 'Amine Mansouri', 'etudiant5@upf.ma', 'student', '0661100005', NULL, 1, '2026-05-28 00:47:02', '$2y$12$3wjInWkXoGH0xrbt.cV9FO6clbhT2aYIk6ry69jBivui46yhQz8zi', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(27, 'Fatima Berrada', 'etudiant6@upf.ma', 'student', '0661100006', NULL, 1, '2026-05-28 00:47:02', '$2y$12$h3mRjGWCwyI/eZ3il5V2meJYmbzOcFo/uresHyx.3qFRa5BhnbaB2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(28, 'Sara Ouazzani', 'etudiant7@upf.ma', 'student', '0661100007', NULL, 1, '2026-05-28 00:47:02', '$2y$12$kFQJhAL/zdRHwhkT0bua1uI9zpNwyFDjFMHldiRFSLEx0AMloNSie', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(29, 'Lina Ziani', 'etudiant8@upf.ma', 'student', '0661100008', NULL, 1, '2026-05-28 00:47:02', '$2y$12$HaLXqGGYu2YZns5zW.h3muHXYIt8UHoQjFZ3MGAbLxRjy0T.zRbGS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:02', '2026-05-28 00:47:02'),
(30, 'Nadia Lahlou', 'etudiant9@upf.ma', 'student', '0661100009', NULL, 1, '2026-05-28 00:47:03', '$2y$12$lNYkE.uZ8VUySIo/277uvOcCZ.V7A3BaHQTx.p9Josa7.WRDBDC.e', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(31, 'Imane Alaoui', 'etudiant10@upf.ma', 'student', '0661100010', NULL, 1, '2026-05-28 00:47:03', '$2y$12$UodEHGa0O.YHQvLHsHsyteZ/BB2tZ0l72mjrOOMAe0APHKUH7R7S2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(32, 'Hajar Bennani', 'etudiant11@upf.ma', 'student', '0661100011', NULL, 1, '2026-05-28 00:47:03', '$2y$12$cFWDOrYpmGj5YsmbTu1DIe0o6hkoblkFrYfhtrR3SxGbXjgHOnwKa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(33, 'Ahmed Idrissi', 'etudiant12@upf.ma', 'student', '0661100012', NULL, 1, '2026-05-28 00:47:03', '$2y$12$34rvdRQ6gEJL0t3SgXS.meaWW1t3X9KLUx1XrX.QHl1LaF0VkMMem', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:03', '2026-05-28 00:47:03'),
(34, 'Youssef Tazi', 'etudiant13@upf.ma', 'student', '0661100013', NULL, 1, '2026-05-28 00:47:04', '$2y$12$gUNJJN2uIKPKDp4m3PNyne6dzor3QYEhaoy.Vr4Q3c/tpouE.7xK.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(35, 'Omar Cherkaoui', 'etudiant14@upf.ma', 'student', '0661100014', NULL, 1, '2026-05-28 00:47:04', '$2y$12$wTRl3kqsRvZwzQ4bpqIrKeWokuARJbWoXeFMf8glJ3llwKBDTfbdm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(36, 'Karim Mansouri', 'etudiant15@upf.ma', 'student', '0661100015', NULL, 1, '2026-05-28 00:47:04', '$2y$12$V0AchdcGRJerdpZG0ji3z.rSF1C9gZA1yDWf6CyYf8WdxYJTwMK7S', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(37, 'Mehdi Berrada', 'etudiant16@upf.ma', 'student', '0661100016', NULL, 1, '2026-05-28 00:47:04', '$2y$12$BVkZti0c3LsdsbB9.Cy3FOojsmdSoc1FzrR0lqZoTStYNKrxXI1kG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:04', '2026-05-28 00:47:04'),
(38, 'Amine Ouazzani', 'etudiant17@upf.ma', 'student', '0661100017', NULL, 1, '2026-05-28 00:47:04', '$2y$12$hlr.9VQA9kEef4AD4PtLKOzC6LH9CAC1wjc7qbvFEq3o7O3ZNi3Ky', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(39, 'Fatima Ziani', 'etudiant18@upf.ma', 'student', '0661100018', NULL, 1, '2026-05-28 00:47:05', '$2y$12$LnSvtmcScVmVUj8zrrCwhOSOqicjDtkivmLJwoUSCz96wfvhfTk86', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(40, 'Sara Lahlou', 'etudiant19@upf.ma', 'student', '0661100019', NULL, 1, '2026-05-28 00:47:05', '$2y$12$d1crKZPwgO5Y0DJmnF3ca.aWzPYVroCf/S/bP2xKfCUnY9Fe.okyu', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(41, 'Lina Alaoui', 'etudiant20@upf.ma', 'student', '0661100020', NULL, 1, '2026-05-28 00:47:05', '$2y$12$0nvz2lNbsV3zMsttS6KEG.iBa4.ZdzGOE/TmmlULSVuTJ8aMkYBgm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(42, 'Nadia Bennani', 'etudiant21@upf.ma', 'student', '0661100021', NULL, 1, '2026-05-28 00:47:05', '$2y$12$94C.V4hxBSsiuul/tdjC2OxexSgr.mbitRlH3mJofHDHGBOfqwHGu', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:05', '2026-05-28 00:47:05'),
(43, 'Imane Idrissi', 'etudiant22@upf.ma', 'student', '0661100022', NULL, 1, '2026-05-28 00:47:06', '$2y$12$avd5c15ClRPVR9XdsShpmus9IO.e42SALTqocqpf2tu4cMce9ek62', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(44, 'Hajar Tazi', 'etudiant23@upf.ma', 'student', '0661100023', NULL, 1, '2026-05-28 00:47:06', '$2y$12$FE/qcVL7okgUTQaIfRKd/OAFzXCU1JxBhQ52I3nA6IzSZwREc/Q1a', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(45, 'Ahmed Cherkaoui', 'etudiant24@upf.ma', 'student', '0661100024', NULL, 1, '2026-05-28 00:47:06', '$2y$12$HAKyKBD3OxwG9YQcSPG/AuMR1H30OjebNv9r.vjHMpL9lN/ifun3C', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(46, 'Youssef Mansouri', 'etudiant25@upf.ma', 'student', '0661100025', NULL, 1, '2026-05-28 00:47:06', '$2y$12$B66dk5qoszBbU9x9NVHyVeZ9YZsFO06U/RgsHcB98YWqvr69fOpCu', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:06', '2026-05-28 00:47:06'),
(47, 'Omar Berrada', 'etudiant26@upf.ma', 'student', '0661100026', NULL, 1, '2026-05-28 00:47:07', '$2y$12$PHIa3TYOr0Ewo0BQ4Up3uuxyzLMETPi9mEkxbfGhSqD87YS5B8elm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(48, 'Karim Ouazzani', 'etudiant27@upf.ma', 'student', '0661100027', NULL, 1, '2026-05-28 00:47:07', '$2y$12$eGSzCkd0h/JwNHKCBvm33ONxnFqz8/1majCkLh9YeyTepuKH/VWI2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(49, 'Mehdi Ziani', 'etudiant28@upf.ma', 'student', '0661100028', NULL, 1, '2026-05-28 00:47:07', '$2y$12$nV5nPzwEK1TAbpQ/1pROPuPsRDNLr69/jjN82/EMcMhJWQGWiVr6u', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(50, 'Amine Lahlou', 'etudiant29@upf.ma', 'student', '0661100029', NULL, 1, '2026-05-28 00:47:07', '$2y$12$hzeL6dTlj1iuXMmQu6GUduSsId.Q2syEZOJoLniOGrf5i4aj84tUW', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:07', '2026-05-28 00:47:07'),
(51, 'Fatima Alaoui', 'etudiant30@upf.ma', 'student', '0661100030', NULL, 1, '2026-05-28 00:47:08', '$2y$12$kDaR4M8RkVkeQS8jk/eaw.LWNQKBHj/1Qic.lya7whifsSIjERXQW', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(52, 'Sara Bennani', 'etudiant31@upf.ma', 'student', '0661100031', NULL, 1, '2026-05-28 00:47:08', '$2y$12$RtQ9pooep/H0zn6Nz4Swz.7YqxPAEj7fRyiNkZHQEXvsqO8AJ1zpi', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(53, 'Lina Idrissi', 'etudiant32@upf.ma', 'student', '0661100032', NULL, 1, '2026-05-28 00:47:08', '$2y$12$JZw7homgJi/8GoCRY4JRf.bZll72ILVyav9qdwISffQQGQk.5caaW', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(54, 'Nadia Tazi', 'etudiant33@upf.ma', 'student', '0661100033', NULL, 1, '2026-05-28 00:47:08', '$2y$12$sC7Kp.LNuCw.JgxX32ZD.ORVC/PMfHubQQwqY7MTPcQCtQpmw.QjO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:08', '2026-05-28 00:47:08'),
(55, 'Imane Cherkaoui', 'etudiant34@upf.ma', 'student', '0661100034', NULL, 1, '2026-05-28 00:47:09', '$2y$12$e4BrP6ZTPz0bUPmEOHnoJ.j6G4lVSoAgH2wsZy1xvySrX8ygjRgn.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(56, 'Hajar Mansouri', 'etudiant35@upf.ma', 'student', '0661100035', NULL, 1, '2026-05-28 00:47:09', '$2y$12$J2mEpPvYxHNSc7MRgnCzKOytcjzqWcc6MzwrDgroV93W3hQ2Eq1iS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(57, 'Ahmed Berrada', 'etudiant36@upf.ma', 'student', '0661100036', NULL, 1, '2026-05-28 00:47:09', '$2y$12$MprVGPPj/tly8PMJmV3cJeTNu9Nomu8gmmXbkg5qotBXoMgDbrDki', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(58, 'Youssef Ouazzani', 'etudiant37@upf.ma', 'student', '0661100037', NULL, 1, '2026-05-28 00:47:09', '$2y$12$DZ7G4dA.KrPmS6q4FuB9r.Iykug8qONooQMxq186nheEcyTfvmrNW', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(59, 'Omar Ziani', 'etudiant38@upf.ma', 'student', '0661100038', NULL, 1, '2026-05-28 00:47:09', '$2y$12$BnCjGMlFze0HSMbxtcKpBOkSNndsNudRXnFC6OjHMg/nvPEDz6tJC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:09', '2026-05-28 00:47:09'),
(60, 'Karim Lahlou', 'etudiant39@upf.ma', 'student', '0661100039', NULL, 1, '2026-05-28 00:47:10', '$2y$12$oVq0MA1ASbqPAS/HR5e4NuxnocLKm1haJMfGD75ko0I7sMKFHbi.u', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:10', '2026-05-28 00:47:10'),
(61, 'Mehdi Alaoui', 'etudiant40@upf.ma', 'student', '0661100040', NULL, 1, '2026-05-28 00:47:10', '$2y$12$c66bZIN/Vmf1uPy7sF1kSe655kxP5TFfX6ucBvFfxE/b85NokSrom', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:10', '2026-05-28 00:47:10'),
(62, 'Amine Bennani', 'etudiant41@upf.ma', 'student', '0661100041', NULL, 1, '2026-05-28 00:47:10', '$2y$12$X40zdUpFDDaDBBpPuq.6EO/edkqGBSTtcXExUCBkkkOoZ/ccD5yoa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:10', '2026-05-28 00:47:10'),
(63, 'Fatima Idrissi', 'etudiant42@upf.ma', 'student', '0661100042', NULL, 1, '2026-05-28 00:47:11', '$2y$12$SpGJBqsp6NQkK6BhPTsJF.7C3UJAb2xgk.BE.UJbpGmu0NrjVgTfC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:11', '2026-05-28 00:47:11'),
(64, 'Sara Tazi', 'etudiant43@upf.ma', 'student', '0661100043', NULL, 1, '2026-05-28 00:47:11', '$2y$12$F8LcFUaqRi9e6BvEujzUk.OCfuVyF/gwoDq4S7aycOluDqGnXutGK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:11', '2026-05-28 00:47:11'),
(65, 'Lina Cherkaoui', 'etudiant44@upf.ma', 'student', '0661100044', NULL, 1, '2026-05-28 00:47:11', '$2y$12$isH3GkPlhLfyJ5E519.tzeT.1Yt3mNnrCaTJhsgvh75973lENGSNm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:11', '2026-05-28 00:47:11'),
(66, 'Nadia Mansouri', 'etudiant45@upf.ma', 'student', '0661100045', NULL, 1, '2026-05-28 00:47:12', '$2y$12$dgYKZwQ6PNCHcACyZAs/k.kKQMBNu7BFcDJbJRKBV.ottFXnbHbOS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:12', '2026-05-28 00:47:12'),
(67, 'Imane Berrada', 'etudiant46@upf.ma', 'student', '0661100046', NULL, 1, '2026-05-28 00:47:12', '$2y$12$ndHV.Dd2qBDVwlvLFu7kH.u0y4C.VYlDBIFmafqmJBJEZSr3hZYVG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:12', '2026-05-28 00:47:12'),
(68, 'Hajar Ouazzani', 'etudiant47@upf.ma', 'student', '0661100047', NULL, 1, '2026-05-28 00:47:12', '$2y$12$IjnAe2h0F/30HXGZGOE4j.Z.qxixxTepvANHim.OqpBbhn/n5y4kG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:12', '2026-05-28 00:47:12'),
(69, 'Ahmed Ziani', 'etudiant48@upf.ma', 'student', '0661100048', NULL, 1, '2026-05-28 00:47:13', '$2y$12$jfJYwQSydfA/NKwhsN9ECO7MOnN4sYwj3RV4sZ2u9NAJ2ja4q162K', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:13', '2026-05-28 00:47:13'),
(70, 'Youssef Lahlou', 'etudiant49@upf.ma', 'student', '0661100049', NULL, 1, '2026-05-28 00:47:13', '$2y$12$nUY9B36F4CuPgXY9s7kNleQiVIZYRKr62hCQoFigs8dpTHJCyb2Zy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:13', '2026-05-28 00:47:13'),
(71, 'Omar Alaoui', 'etudiant50@upf.ma', 'student', '0661100050', NULL, 1, '2026-05-28 00:47:14', '$2y$12$awf8b8E7QlLhT5XsUKf.YuFbLInyRI4O6lWMXH8up/H/p98UMHfOS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(72, 'Karim Bennani', 'etudiant51@upf.ma', 'student', '0661100051', NULL, 1, '2026-05-28 00:47:14', '$2y$12$3hpkbwc/qs2oiVxY.3r/xuTGapovW6LyqOnCMxq3fRAn0PF5KSvXS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(73, 'Mehdi Idrissi', 'etudiant52@upf.ma', 'student', '0661100052', NULL, 1, '2026-05-28 00:47:14', '$2y$12$HuWoPrrmk8WQ8ufgrMJPxejAeW.y/7seTd8EgOUU1vMG1pjtxUCqm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(74, 'Amine Tazi', 'etudiant53@upf.ma', 'student', '0661100053', NULL, 1, '2026-05-28 00:47:14', '$2y$12$mNij9n/Nb2cEzncHr2Sd1.AOuqGu8WQNz1v9yy4nFZgFMbdDwzgum', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:14', '2026-05-28 00:47:14'),
(75, 'Fatima Cherkaoui', 'etudiant54@upf.ma', 'student', '0661100054', NULL, 1, '2026-05-28 00:47:15', '$2y$12$5ykzkzonaJqcdynWZs9/1.kIvHFHBQgY991g2smnu0W8P47snD7gW', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:15', '2026-05-28 00:47:15'),
(76, 'Sara Mansouri', 'etudiant55@upf.ma', 'student', '0661100055', NULL, 1, '2026-05-28 00:47:15', '$2y$12$UXnI7VUwRS4/6/KHjEA.zOO9Uid0XcBn4N5Uefa3bNUKBqE3fFLi2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:15', '2026-05-28 00:47:15'),
(77, 'Lina Berrada', 'etudiant56@upf.ma', 'student', '0661100056', NULL, 1, '2026-05-28 00:47:15', '$2y$12$id2m8elmNnH36VwfkA5DT.zJeLbt1Kcg2vmQjH2Pfvg8uT7STrss6', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:15', '2026-05-28 00:47:15'),
(78, 'Nadia Ouazzani', 'etudiant57@upf.ma', 'student', '0661100057', NULL, 1, '2026-05-28 00:47:16', '$2y$12$phJZqCXQPR0/5zaMWMFZXeBcGmIt67avIxfexoOFwpN80.dbjMcsq', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(79, 'Imane Ziani', 'etudiant58@upf.ma', 'student', '0661100058', NULL, 1, '2026-05-28 00:47:16', '$2y$12$F3Dj.1hHvyaBZ.0u0W0IuerjC9alOVsnmQFBSDnpM2xMIjmPP.Jbm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(80, 'Hajar Lahlou', 'etudiant59@upf.ma', 'student', '0661100059', NULL, 1, '2026-05-28 00:47:16', '$2y$12$UYju3fMvFbAQrCTHIpJSc.MgtLAwpri/995u30z2GxD.CsH0sRDiC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(81, 'Ahmed Alaoui', 'etudiant60@upf.ma', 'student', '0661100060', NULL, 1, '2026-05-28 00:47:16', '$2y$12$5nsHjiHFEvVU9LTe44oHouS4HcqH34AcBn9UN0W3U9RdVTHeLSjBW', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:16', '2026-05-28 00:47:16'),
(82, 'Youssef Bennani', 'etudiant61@upf.ma', 'student', '0661100061', NULL, 1, '2026-05-28 00:47:17', '$2y$12$R6twV1oYmWeAntzeOTBbcuW9zf9Smw.yb/lN.WZhgfFL0q76mkSfm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(83, 'Omar Idrissi', 'etudiant62@upf.ma', 'student', '0661100062', NULL, 1, '2026-05-28 00:47:17', '$2y$12$09HuHKQsY7KSAjBtuQt4kOGQuefFZl3XCao15mt/GtQegJWTiBWLe', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(84, 'Karim Tazi', 'etudiant63@upf.ma', 'student', '0661100063', NULL, 1, '2026-05-28 00:47:17', '$2y$12$LPJPc6BGuovxghIxv8s7CerdHjW8CSjHAX6yMwGXtBnaRwWpNzhga', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(85, 'Mehdi Cherkaoui', 'etudiant64@upf.ma', 'student', '0661100064', NULL, 1, '2026-05-28 00:47:17', '$2y$12$ff2bm49f9ORCZuAkkTxXtO7KHciA5q4NqBjunBn4KM4TuJh9xOuZS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:17', '2026-05-28 00:47:17'),
(86, 'Amine Mansouri', 'etudiant65@upf.ma', 'student', '0661100065', NULL, 1, '2026-05-28 00:47:18', '$2y$12$NqRBBhgokwnbcA9Sg1XAe.ZtdCpt8eHNhARwPtcQbM81cJjZjWJ3e', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(87, 'Fatima Berrada', 'etudiant66@upf.ma', 'student', '0661100066', NULL, 1, '2026-05-28 00:47:18', '$2y$12$FKEcKWfsKVoca9c0RnJvre0Tv5cRm5c.6ykJDkA3FaVaFRYLp8ukm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(88, 'Sara Ouazzani', 'etudiant67@upf.ma', 'student', '0661100067', NULL, 1, '2026-05-28 00:47:18', '$2y$12$kN7xsGu2SM5aOaApjvEUPOHPR1laxu3a0qeWnes.GfwBbu9xheozO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(89, 'Lina Ziani', 'etudiant68@upf.ma', 'student', '0661100068', NULL, 1, '2026-05-28 00:47:18', '$2y$12$PGcsQNHtMDymD3htftKO4OgQC4ripaUBkw5vL/2NKBL4rQA1iwoLC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(90, 'Nadia Lahlou', 'etudiant69@upf.ma', 'student', '0661100069', NULL, 1, '2026-05-28 00:47:18', '$2y$12$IMIoEfBEd3HZitPra6sCKOLzYnZet3GQS5U9daUJyDbb2MElmWuDO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:18', '2026-05-28 00:47:18'),
(91, 'Imane Alaoui', 'etudiant70@upf.ma', 'student', '0661100070', NULL, 1, '2026-05-28 00:47:19', '$2y$12$HokMKYY33kWegRn0httEgefUHHhIEjGWd40z3fO.CIWcLzDzqgqkO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(92, 'Hajar Bennani', 'etudiant71@upf.ma', 'student', '0661100071', NULL, 1, '2026-05-28 00:47:19', '$2y$12$VjwYQlvjUOfs5pHmB0hyC.LDAefq4xquwYkpO6jLb4sNcMRghYSCO', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(93, 'Ahmed Idrissi', 'etudiant72@upf.ma', 'student', '0661100072', NULL, 1, '2026-05-28 00:47:19', '$2y$12$ANZQ31zGf.TgcnjvbQVx6OhxOOW7jilfPLiXMAdTHVnm53jRKknny', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(94, 'Youssef Tazi', 'etudiant73@upf.ma', 'student', '0661100073', NULL, 1, '2026-05-28 00:47:19', '$2y$12$dLjzBeo0Y6OeP4vWKYjB3OfBCRO0QBy1X9EC0KRHDmGrqScwrZzue', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:19', '2026-05-28 00:47:19'),
(95, 'Omar Cherkaoui', 'etudiant74@upf.ma', 'student', '0661100074', NULL, 1, '2026-05-28 00:47:20', '$2y$12$rKfaW1Y02jHboJpwE8SOo.ZkCRNJT7e40vVF62UzjllEBXHvIsoPK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:20', '2026-05-28 00:47:20'),
(96, 'Karim Mansouri', 'etudiant75@upf.ma', 'student', '0661100075', NULL, 1, '2026-05-28 00:47:20', '$2y$12$qGknQJbdMGHYpDUh1CeSCu02RDQyRXoaBAHjY.alt3BCFlKvyfHqq', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:20', '2026-05-28 00:47:20'),
(97, 'Mehdi Berrada', 'etudiant76@upf.ma', 'student', '0661100076', NULL, 1, '2026-05-28 00:47:20', '$2y$12$EFDwWB1f2DUtPgZdB3sqLuAIx2C17GmdAJmp1Z9MvQVKz2vd11zCi', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:20', '2026-05-28 00:47:20'),
(98, 'Amine Ouazzani', 'etudiant77@upf.ma', 'student', '0661100077', NULL, 1, '2026-05-28 00:47:21', '$2y$12$VqB0ZBHK2yNoBmd5L92GQ.1UwUjhbyPNJbRNF7ldCiad31u6X6W0S', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(99, 'Fatima Ziani', 'etudiant78@upf.ma', 'student', '0661100078', NULL, 1, '2026-05-28 00:47:21', '$2y$12$4FEDNJU.EvFfdeaQ4gsHLe7JQ.o46x4oxX/U3qkX8uNXIzoViXvbS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(100, 'Sara Lahlou', 'etudiant79@upf.ma', 'student', '0661100079', NULL, 1, '2026-05-28 00:47:21', '$2y$12$wIOq5SbdkO146hhKTnLc6OZHvLha5girw/N/Wa8LXFdhto5QMgfmq', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(101, 'Lina Alaoui', 'etudiant80@upf.ma', 'student', '0661100080', NULL, 1, '2026-05-28 00:47:21', '$2y$12$eWXeEY0eThSYaGti94rI7ubljlF0uu/kBJ5u18/7fKq/lk2A.5VIy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:21', '2026-05-28 00:47:21'),
(102, 'Nadia Bennani', 'etudiant81@upf.ma', 'student', '0661100081', NULL, 1, '2026-05-28 00:47:22', '$2y$12$m./YQVQ6PIOHiTAd.VeGOOfN.n6PZ6Uo0SmOA0xLZ2cSR6moAHete', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(103, 'Imane Idrissi', 'etudiant82@upf.ma', 'student', '0661100082', NULL, 1, '2026-05-28 00:47:22', '$2y$12$g8r1pW/94JEX9o5MfgfL8u0GaIf8T8BgowfDMtemWViY39NxYx3uK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(104, 'Hajar Tazi', 'etudiant83@upf.ma', 'student', '0661100083', NULL, 1, '2026-05-28 00:47:22', '$2y$12$6Kxe70deBLhXQFhs5VYSru/aAGS1hWaYwuv1uItvbYq/uWTDzqcpC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(105, 'Ahmed Cherkaoui', 'etudiant84@upf.ma', 'student', '0661100084', NULL, 1, '2026-05-28 00:47:22', '$2y$12$S564.PNsIOBG06TXmXiJH.jQOJFgFSHUJZWPvaHFZJdQXSf8skkL2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:22', '2026-05-28 00:47:22'),
(106, 'Youssef Mansouri', 'etudiant85@upf.ma', 'student', '0661100085', NULL, 1, '2026-05-28 00:47:23', '$2y$12$AYDlbYZVSsDKCHu9GkaUXu0aGie5EaU36ZH3.3RLYNHvU3RrWNOOS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(107, 'Omar Berrada', 'etudiant86@upf.ma', 'student', '0661100086', NULL, 1, '2026-05-28 00:47:23', '$2y$12$XxvwY6Xi3RZweqARebr1buPv9dhpNV4oEGniZk/F8WJ9h2kxaL4j2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(108, 'Karim Ouazzani', 'etudiant87@upf.ma', 'student', '0661100087', NULL, 1, '2026-05-28 00:47:23', '$2y$12$RP3UO1qTkC2CYMpB7Fov8ucTwL2BIZtmg8VFA2VoAxHT9Ez8ei9sS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(109, 'Mehdi Ziani', 'etudiant88@upf.ma', 'student', '0661100088', NULL, 1, '2026-05-28 00:47:23', '$2y$12$4eqZrWUgocqWnewGX20.hu6A5EfNae6SCXpPSUyXqkMt5Cyrx7O0G', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(110, 'Amine Lahlou', 'etudiant89@upf.ma', 'student', '0661100089', NULL, 1, '2026-05-28 00:47:23', '$2y$12$SCkA16Ua4hMaPwM5nbGNBO2RYa6/0Z7JiE8sWQAOg17x4vPL.KMQy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:23', '2026-05-28 00:47:23'),
(111, 'Fatima Alaoui', 'etudiant90@upf.ma', 'student', '0661100090', NULL, 1, '2026-05-28 00:47:24', '$2y$12$R5TnjH3bTMkM1CJDu/2ppeZpiXr0oB.5DKc9yOGoonXUkLERYvjKq', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:24', '2026-05-28 00:47:24'),
(112, 'Sara Bennani', 'etudiant91@upf.ma', 'student', '0661100091', NULL, 1, '2026-05-28 00:47:24', '$2y$12$dY1UfWh1EDMouJrbHjxAe.YZKnAp.oSJr2.vg8rbrU3jxAATYpzkC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:24', '2026-05-28 00:47:24'),
(113, 'Lina Idrissi', 'etudiant92@upf.ma', 'student', '0661100092', NULL, 1, '2026-05-28 00:47:24', '$2y$12$OaJ7xNo6go97/whE653RnuBqrNkeGikPrZ/8AgekC1YHMFTlxK42G', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:24', '2026-05-28 00:47:24'),
(114, 'Nadia Tazi', 'etudiant93@upf.ma', 'student', '0661100093', NULL, 1, '2026-05-28 00:47:25', '$2y$12$ILJTgO6.aznAGZbdceX8q.NP1BaezwxoCDpa28Fs7GXvijaImsmuK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(115, 'Imane Cherkaoui', 'etudiant94@upf.ma', 'student', '0661100094', NULL, 1, '2026-05-28 00:47:25', '$2y$12$5DmuKRT1sqvnhoDQc2hm3.el2V0xJT5DGV029gcXGLX3btsXG9oDW', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(116, 'Hajar Mansouri', 'etudiant95@upf.ma', 'student', '0661100095', NULL, 1, '2026-05-28 00:47:25', '$2y$12$.7/Kt0.033SdzR4SPMiM.eO7PlFS/K1yDOief.WVuBp8GZf5B3.u.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(117, 'Ahmed Berrada', 'etudiant96@upf.ma', 'student', '0661100096', NULL, 1, '2026-05-28 00:47:25', '$2y$12$DbUBwUW2IdQ7KCA9KxZQee/DxBA1nRzxwZlC9CDg5PqbpMXrUiG/O', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:25', '2026-05-28 00:47:25'),
(118, 'Youssef Ouazzani', 'etudiant97@upf.ma', 'student', '0661100097', NULL, 1, '2026-05-28 00:47:26', '$2y$12$EIt4QRf2KRsojHA2UTf3n.4Nl7YCX3.DgBjzIsDsBioU0OHlxOf.u', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(119, 'Omar Ziani', 'etudiant98@upf.ma', 'student', '0661100098', NULL, 1, '2026-05-28 00:47:26', '$2y$12$iAWvGd0RaRqNTQSsSBdaHOfZv8GLgw5Qe1SCZcSgkJKudk/FKJt4O', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(120, 'Karim Lahlou', 'etudiant99@upf.ma', 'student', '0661100099', NULL, 1, '2026-05-28 00:47:26', '$2y$12$LiW7wePFga/0TgBBoGlDUeUObFrn9oGerb69uymvQhtlOs6hrxPda', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(121, 'Mehdi Alaoui', 'etudiant100@upf.ma', 'student', '0661100100', NULL, 1, '2026-05-28 00:47:26', '$2y$12$zNpQDdIb6SCdFr5zmD0R.OXydHee9MY4ZWu36zjgQrH6cccwUCqUK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(122, 'Amine Bennani', 'etudiant101@upf.ma', 'student', '0661100101', NULL, 1, '2026-05-28 00:47:26', '$2y$12$eT0kwIx0w.AwIkK92EvxM.7Y/AzRH6kN0r7sVoG4./tmhl.YPPNgy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:26', '2026-05-28 00:47:26'),
(123, 'Fatima Idrissi', 'etudiant102@upf.ma', 'student', '0661100102', NULL, 1, '2026-05-28 00:47:27', '$2y$12$MnpD/kQVZEFb2VpUJAs8IuNEV1PYNZUKYQAWmI.DW0RQavEK68Haa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:27', '2026-05-28 00:47:27'),
(124, 'Sara Tazi', 'etudiant103@upf.ma', 'student', '0661100103', NULL, 1, '2026-05-28 00:47:27', '$2y$12$L6oDxAnOT2X7KLFePfq4cOaYUY1RVyyP/hr2w3Ruk7CL/jxSkqoOi', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:27', '2026-05-28 00:47:27'),
(125, 'Lina Cherkaoui', 'etudiant104@upf.ma', 'student', '0661100104', NULL, 1, '2026-05-28 00:47:27', '$2y$12$TLRXjh20noKiAVGHln0PcO9KmvRxVyqJYNLJ6bg72Ivw.hI88UU2i', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:27', '2026-05-28 00:47:27'),
(126, 'Nadia Mansouri', 'etudiant105@upf.ma', 'student', '0661100105', NULL, 1, '2026-05-28 00:47:28', '$2y$12$S8v5OVKtQ/JOHHy.DDBeXenyQah0GyBrhAiy8zgo/ZN81zAJylUWy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(127, 'Imane Berrada', 'etudiant106@upf.ma', 'student', '0661100106', NULL, 1, '2026-05-28 00:47:28', '$2y$12$uU/EWEajtFPXkeV0z3CvbeNurQdQpzs3oAGkAW0vo/IcD9TfZCspC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(128, 'Hajar Ouazzani', 'etudiant107@upf.ma', 'student', '0661100107', NULL, 1, '2026-05-28 00:47:28', '$2y$12$aoAav5bYbaXVQciilSe5a.HGpzm7C/3HC3D6zidv2tbYuJsEAQgxG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(129, 'Ahmed Ziani', 'etudiant108@upf.ma', 'student', '0661100108', NULL, 1, '2026-05-28 00:47:28', '$2y$12$yfgowibmzuE8XzriTFJbeeF1FwXDsIH.9WvaNRMSOlgRuTf1.cVgS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(130, 'Youssef Lahlou', 'etudiant109@upf.ma', 'student', '0661100109', NULL, 1, '2026-05-28 00:47:28', '$2y$12$qL9xEfxe/AC7UIm1s/1UsuuR92ZODTNFO.DAyBl3xk/KRQlWcRAZ.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:28', '2026-05-28 00:47:28'),
(131, 'Omar Alaoui', 'etudiant110@upf.ma', 'student', '0661100110', NULL, 1, '2026-05-28 00:47:29', '$2y$12$5REpQjVESnXJVae1NZvjh.bhXb/olUa4tyRmfvblApuXVqIdqvRHm', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:29', '2026-05-28 00:47:29'),
(132, 'Karim Bennani', 'etudiant111@upf.ma', 'student', '0661100111', NULL, 1, '2026-05-28 00:47:29', '$2y$12$9hZ5VjKmRVNLRzHtb0hKYuc.hGVIDLaxn8n9Dw/8eDSWzCcfp9WAy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:29', '2026-05-28 00:47:29'),
(133, 'Mehdi Idrissi', 'etudiant112@upf.ma', 'student', '0661100112', NULL, 1, '2026-05-28 00:47:29', '$2y$12$NgZ3OJTjhQAUuj03plUnl.UCh5m0mLGEGyX5NJ6UxW185k6ikm9zK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:29', '2026-05-28 00:47:29'),
(134, 'Amine Tazi', 'etudiant113@upf.ma', 'student', '0661100113', NULL, 1, '2026-05-28 00:47:30', '$2y$12$2icYEgpKzmyYqqxkXFNzROujyTEqNSLlpkJbNNjAElMSOBvWVRsSS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:30', '2026-05-28 00:47:30'),
(135, 'Fatima Cherkaoui', 'etudiant114@upf.ma', 'student', '0661100114', NULL, 1, '2026-05-28 00:47:30', '$2y$12$aUMTi/hA8TEu8BUcT6UOq.GV4N6pWdvucsZ8j/MBuCDrfWGuz4EYi', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:30', '2026-05-28 00:47:30'),
(136, 'Sara Mansouri', 'etudiant115@upf.ma', 'student', '0661100115', NULL, 1, '2026-05-28 00:47:30', '$2y$12$NoDeaD6aYqRorxqaWe/lQO0w.e4lesmAi6Zs2e.47f0Sq.CxxHYjS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:30', '2026-05-28 00:47:30'),
(137, 'Lina Berrada', 'etudiant116@upf.ma', 'student', '0661100116', NULL, 1, '2026-05-28 00:47:31', '$2y$12$MGo0ACEAqqvgYd0cj0sqy.pyAU5zYu9t7cmBLg2zQvTQau4/5AFXe', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:31', '2026-05-28 00:47:31'),
(138, 'Nadia Ouazzani', 'etudiant117@upf.ma', 'student', '0661100117', NULL, 1, '2026-05-28 00:47:31', '$2y$12$yc7eMGZezVYutnhrwqvilOGeQcmPnySdwLqa8pTCxGlvQAEJWG5lG', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:31', '2026-05-28 00:47:31'),
(139, 'Imane Ziani', 'etudiant118@upf.ma', 'student', '0661100118', NULL, 1, '2026-05-28 00:47:31', '$2y$12$fIsyj/ugiwSLUFICiczUPuiHbbMQbrD4kCUP9SqR1CSXWNAhLbGwK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:31', '2026-05-28 00:47:31'),
(140, 'Hajar Lahlou', 'etudiant119@upf.ma', 'student', '0661100119', NULL, 1, '2026-05-28 00:47:32', '$2y$12$ipBQWMbuSX0b1ipiS7qLVu.tV/QrwuUdcDZMifGkvB4iG01DtMQwS', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(141, 'Ahmed Alaoui', 'etudiant120@upf.ma', 'student', '0661100120', NULL, 1, '2026-05-28 00:47:32', '$2y$12$fQb4eCsUyw0YzFvGfY.YouUsB5KxW/c3OZFdbj3tgwsu6OxcqRLIe', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:47:32', '2026-05-28 00:47:32'),
(142, 'Houda Aalilija', 'houda@gmail.com', 'student', NULL, NULL, 1, '2026-05-28 00:51:45', '$2y$12$1NdnmnLFWugNhqhpnfm2h.Fsuv5N0S3B7VqHnlGq7rXuniin868.W', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-28 00:51:25', '2026-05-28 00:51:45');

-- --------------------------------------------------------

--
-- Structure de la table `video_lessons`
--

CREATE TABLE `video_lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `professor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `video_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `video_lessons`
--

INSERT INTO `video_lessons` (`id`, `module_id`, `professor_id`, `title`, `description`, `video_path`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Algorithmique 1.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(2, 1, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Algorithmique 1.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(3, 2, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Programmation C.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(4, 2, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Programmation C.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(5, 3, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mathématiques 1.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(6, 3, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mathématiques 1.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(7, 4, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture des ordinateurs.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(8, 4, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture des ordinateurs.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(9, 5, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Anglais technique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(10, 5, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Anglais technique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(11, 6, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Communication.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(12, 6, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Communication.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(13, 7, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Algorithmique 2.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(14, 7, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Algorithmique 2.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(15, 8, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Structures de données.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(16, 8, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Structures de données.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(17, 9, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mathématiques 2.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(18, 9, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mathématiques 2.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(19, 10, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Systèmes d\'exploitation.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(20, 10, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Systèmes d\'exploitation.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(21, 11, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Base de données.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(22, 11, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Base de données.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(23, 12, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Python.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(24, 12, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Python.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(25, 13, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Java.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(26, 13, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Java.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(27, 14, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module UML.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:37', '2026-05-28 00:47:37'),
(28, 14, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module UML.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(29, 15, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Réseaux informatiques.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(30, 15, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Réseaux informatiques.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(31, 16, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Développement Web.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(32, 16, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Développement Web.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(33, 17, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Linux.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(34, 17, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Linux.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(35, 18, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Probabilités.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(36, 18, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Probabilités.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(37, 19, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Génie logiciel.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(38, 19, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Génie logiciel.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(39, 20, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module PHP/Laravel.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(40, 20, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module PHP/Laravel.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(41, 21, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Administration réseau.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(42, 21, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Administration réseau.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(43, 22, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Sécurité informatique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(44, 22, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Sécurité informatique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(45, 23, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mobile Development.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(46, 23, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mobile Development.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(47, 24, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module SQL Avancé.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(48, 24, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module SQL Avancé.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(49, 25, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Intelligence artificielle.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(50, 25, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Intelligence artificielle.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(51, 26, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cloud Computing.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(52, 26, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cloud Computing.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(53, 27, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Full Stack.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(54, 27, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Full Stack.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(55, 28, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Data Mining.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(56, 28, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Data Mining.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(57, 29, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module API REST.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(58, 29, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module API REST.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(59, 30, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module UI/UX.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(60, 30, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module UI/UX.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(61, 31, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Machine Learning.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(62, 31, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Machine Learning.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(63, 32, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Big Data.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(64, 32, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Big Data.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(65, 33, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Docker & DevOps.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(66, 33, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Docker & DevOps.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(67, 34, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cybersécurité.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(68, 34, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cybersécurité.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(69, 35, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet informatique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(70, 35, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet informatique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(71, 36, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module IoT.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(72, 36, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module IoT.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(73, 37, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Deep Learning.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(74, 37, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Deep Learning.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:38', '2026-05-28 00:47:38'),
(75, 38, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Blockchain.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(76, 38, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Blockchain.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(77, 39, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Systèmes distribués.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(78, 39, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Systèmes distribués.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(79, 40, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Microservices.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(80, 40, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Microservices.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(81, 41, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Data Science.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(82, 41, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Data Science.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(83, 42, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Gestion de projet.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(84, 42, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Gestion de projet.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(85, 43, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture logicielle.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(86, 43, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture logicielle.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(87, 44, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module CI/CD.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(88, 44, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module CI/CD.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(89, 45, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Kubernetes.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(90, 45, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Kubernetes.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(91, 46, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Business Intelligence.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(92, 46, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Business Intelligence.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(93, 47, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Entrepreneuriat.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(94, 47, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Entrepreneuriat.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(95, 48, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet avancé.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(96, 48, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet avancé.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(97, 49, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage professionnel.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(98, 49, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage professionnel.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(99, 50, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module PFE.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(100, 50, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module PFE.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(101, 51, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Innovation digitale.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(102, 51, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Innovation digitale.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(103, 52, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Audit informatique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(104, 52, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Audit informatique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(105, 53, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Technologies émergentes.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(106, 53, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Technologies émergentes.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(107, 54, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mémoire.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(108, 54, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mémoire.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(109, 55, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Soutenance.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(110, 55, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Soutenance.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(111, 56, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet final IA.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(112, 56, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet final IA.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(113, 57, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management IT.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(114, 57, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management IT.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(115, 58, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Veille technologique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(116, 58, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Veille technologique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(117, 59, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Algorithmique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(118, 59, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Algorithmique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(119, 60, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Programmation C.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(120, 60, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Programmation C.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:39', '2026-05-28 00:47:39'),
(121, 61, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mathématiques.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(122, 61, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mathématiques.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(123, 62, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Physique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(124, 62, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Physique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(125, 63, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Électronique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(126, 63, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Électronique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(127, 64, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module C avancé.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(128, 64, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module C avancé.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(129, 65, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Systèmes numériques.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(130, 65, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Systèmes numériques.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(131, 66, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Microprocesseurs.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(132, 66, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Microprocesseurs.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(133, 67, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Signaux.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(134, 67, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Signaux.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(135, 68, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Linux.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(136, 68, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Linux.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(137, 69, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Microcontrôleurs.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(138, 69, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Microcontrôleurs.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(139, 70, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Électronique numérique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(140, 70, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Électronique numérique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(141, 71, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module C++.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(142, 71, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module C++.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(143, 72, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Temps réel.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(144, 72, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Temps réel.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(145, 73, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Réseaux.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(146, 73, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Réseaux.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(147, 74, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Arduino.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(148, 74, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Arduino.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(149, 75, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module FPGA.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(150, 75, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module FPGA.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(151, 76, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Raspberry Pi.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(152, 76, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Raspberry Pi.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(153, 77, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Capteurs.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(154, 77, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Capteurs.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(155, 78, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Actionneurs.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(156, 78, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Actionneurs.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(157, 79, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Robotique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(158, 79, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Robotique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(159, 80, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module IoT.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(160, 80, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module IoT.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(161, 81, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Linux embarqué.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(162, 81, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Linux embarqué.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(163, 82, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Automobile embarquée.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(164, 82, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Automobile embarquée.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(165, 83, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Sécurité embarquée.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(166, 83, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Sécurité embarquée.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(167, 84, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module AI embarquée.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(168, 84, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module AI embarquée.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(169, 85, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Communication sans fil.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(170, 85, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Communication sans fil.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:40', '2026-05-28 00:47:40'),
(171, 86, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Edge Computing.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(172, 86, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Edge Computing.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(173, 87, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Vision embarquée.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(174, 87, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Vision embarquée.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(175, 88, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(176, 88, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(177, 89, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Smart Systems.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(178, 89, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Smart Systems.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(179, 90, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Drone Systems.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(180, 90, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Drone Systems.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(181, 91, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Deep Embedded.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(182, 91, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Deep Embedded.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(183, 92, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cybersécurité.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(184, 92, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cybersécurité.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(185, 93, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cloud IoT.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(186, 93, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cloud IoT.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(187, 94, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Temps réel avancé.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(188, 94, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Temps réel avancé.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(189, 95, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module ARM Architecture.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(190, 95, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module ARM Architecture.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(191, 96, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Protocoles IoT.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(192, 96, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Protocoles IoT.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(193, 97, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet industriel.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(194, 97, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet industriel.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(195, 98, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(196, 98, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(197, 99, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module PFE.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(198, 99, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module PFE.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(199, 100, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Innovation embarquée.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(200, 100, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Innovation embarquée.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(201, 101, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Véhicules intelligents.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(202, 101, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Véhicules intelligents.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(203, 102, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Industrie 4.0.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(204, 102, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Industrie 4.0.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(205, 103, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Soutenance.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(206, 103, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Soutenance.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(207, 104, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet IA embarquée.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(208, 104, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet IA embarquée.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(209, 105, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Smart Robotics.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(210, 105, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Smart Robotics.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(211, 106, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management industriel.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(212, 106, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management industriel.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(213, 107, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Économie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(214, 107, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Économie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:41', '2026-05-28 00:47:41'),
(215, 108, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Comptabilité.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(216, 108, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Comptabilité.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(217, 109, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Marketing.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(218, 109, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Marketing.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(219, 110, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Communication.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(220, 110, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Communication.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(221, 111, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Finance.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(222, 111, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Finance.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(223, 112, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(224, 112, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(225, 113, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Statistiques.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(226, 113, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Statistiques.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(227, 114, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mathématiques financières.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(228, 114, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mathématiques financières.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(229, 115, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Ressources humaines.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(230, 115, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Ressources humaines.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(231, 116, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Commerce international.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(232, 116, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Commerce international.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(233, 117, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Fiscalité.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(234, 117, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Fiscalité.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(235, 118, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module E-commerce.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(236, 118, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module E-commerce.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(237, 119, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Business Intelligence.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42');
INSERT INTO `video_lessons` (`id`, `module_id`, `professor_id`, `title`, `description`, `video_path`, `created_at`, `updated_at`) VALUES
(238, 119, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Business Intelligence.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(239, 120, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Gestion projet.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(240, 120, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Gestion projet.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(241, 121, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Analyse financière.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(242, 121, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Analyse financière.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(243, 122, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Droit des affaires.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(244, 122, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Droit des affaires.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(245, 123, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Leadership.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(246, 123, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Leadership.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(247, 124, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Supply Chain.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(248, 124, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Supply Chain.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(249, 125, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Digital Marketing.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(250, 125, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Digital Marketing.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(251, 126, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Innovation.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(252, 126, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Innovation.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(253, 127, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Entrepreneuriat.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(254, 127, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Entrepreneuriat.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(255, 128, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Startup Management.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(256, 128, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Startup Management.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(257, 129, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module CRM.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(258, 129, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module CRM.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(259, 130, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Business Analytics.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(260, 130, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Business Analytics.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(261, 131, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management stratégique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(262, 131, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management stratégique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(263, 132, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Intelligence économique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(264, 132, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Intelligence économique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(265, 133, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Audit.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(266, 133, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Audit.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:42', '2026-05-28 00:47:42'),
(267, 134, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Gestion risques.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(268, 134, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Gestion risques.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(269, 135, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Data Business.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(270, 135, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Data Business.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(271, 136, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Finance avancée.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(272, 136, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Finance avancée.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(273, 137, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Transformation digitale.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(274, 137, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Transformation digitale.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(275, 138, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(276, 138, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(277, 139, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet Business.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(278, 139, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet Business.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(279, 140, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module PFE.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(280, 140, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module PFE.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(281, 141, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Consulting.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(282, 141, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Consulting.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(283, 142, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management international.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(284, 142, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management international.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(285, 143, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Soutenance.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(286, 143, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Soutenance.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(287, 144, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage professionnel.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(288, 144, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage professionnel.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(289, 145, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Innovation Business.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(290, 145, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Innovation Business.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(291, 146, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Leadership avancé.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(292, 146, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Leadership avancé.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(293, 147, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Dessin architectural.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(294, 147, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Dessin architectural.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(295, 148, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Géométrie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(296, 148, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Géométrie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(297, 149, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Arts plastiques.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(298, 149, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Arts plastiques.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(299, 150, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Histoire architecture.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(300, 150, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Histoire architecture.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(301, 151, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Perspective.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(302, 151, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Perspective.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(303, 152, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Design intérieur.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(304, 152, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Design intérieur.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(305, 153, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Matériaux construction.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(306, 153, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Matériaux construction.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(307, 154, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module DAO.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(308, 154, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module DAO.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(309, 155, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Urbanisme.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(310, 155, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Urbanisme.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(311, 156, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture résidentielle.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(312, 156, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture résidentielle.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(313, 157, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Structures.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:43', '2026-05-28 00:47:43'),
(314, 157, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Structures.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(315, 158, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Paysagisme.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(316, 158, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Paysagisme.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(317, 159, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module BIM.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(318, 159, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module BIM.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(319, 160, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture commerciale.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(320, 160, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture commerciale.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(321, 161, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Modélisation 3D.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(322, 161, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Modélisation 3D.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(323, 162, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Construction durable.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(324, 162, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Construction durable.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(325, 163, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Smart Cities.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(326, 163, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Smart Cities.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(327, 164, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Patrimoine architectural.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(328, 164, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Patrimoine architectural.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(329, 165, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module VR Architecture.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(330, 165, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module VR Architecture.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(331, 166, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Design urbain.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(332, 166, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Design urbain.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(333, 167, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture avancée.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(334, 167, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture avancée.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(335, 168, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Gestion projet.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(336, 168, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Gestion projet.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(337, 169, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture écologique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(338, 169, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture écologique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(339, 170, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(340, 170, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(341, 171, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Urbanisme avancé.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(342, 171, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Urbanisme avancé.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(343, 172, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module BIM avancé.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(344, 172, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module BIM avancé.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(345, 173, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture moderne.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(346, 173, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture moderne.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(347, 174, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Structures complexes.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(348, 174, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Structures complexes.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(349, 175, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture hospitalière.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(350, 175, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture hospitalière.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(351, 176, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture intelligente.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(352, 176, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture intelligente.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(353, 177, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet urbain.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(354, 177, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet urbain.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(355, 178, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(356, 178, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(357, 179, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet architectural.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(358, 179, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet architectural.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:44', '2026-05-28 00:47:44'),
(359, 180, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cabinet architecture.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(360, 180, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cabinet architecture.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(361, 181, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Innovation design.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(362, 181, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Innovation design.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(363, 182, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Smart Building.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(364, 182, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Smart Building.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(365, 183, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet urbain avancé.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(366, 183, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet urbain avancé.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(367, 184, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management architecture.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(368, 184, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management architecture.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(369, 185, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage professionnel.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(370, 185, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage professionnel.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(371, 186, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Pré-PFE.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(372, 186, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Pré-PFE.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(373, 187, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module PFE.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(374, 187, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module PFE.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(375, 188, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mémoire.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(376, 188, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mémoire.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(377, 189, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Recherche architecture.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(378, 189, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Recherche architecture.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(379, 190, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture internationale.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(380, 190, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture internationale.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(381, 191, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Soutenance.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(382, 191, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Soutenance.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(383, 192, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet final.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(384, 192, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet final.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(385, 193, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Entrepreneuriat architecture.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(386, 193, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Entrepreneuriat architecture.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(387, 194, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Urbanisme durable.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(388, 194, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Urbanisme durable.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(389, 195, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Anatomie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(390, 195, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Anatomie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(391, 196, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Biologie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(392, 196, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Biologie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:45', '2026-05-28 00:47:45'),
(393, 197, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Chimie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(394, 197, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Chimie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(395, 198, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Histologie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(396, 198, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Histologie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(397, 199, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Physiologie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(398, 199, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Physiologie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(399, 200, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Biochimie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(400, 200, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Biochimie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(401, 201, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Microbiologie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(402, 201, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Microbiologie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(403, 202, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Santé publique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(404, 202, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Santé publique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(405, 203, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Pharmacologie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(406, 203, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Pharmacologie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(407, 204, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Radiologie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(408, 204, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Radiologie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(409, 205, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Pathologie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(410, 205, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Pathologie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(411, 206, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Matériaux dentaires.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(412, 206, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Matériaux dentaires.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(413, 207, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Dentisterie conservatrice.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(414, 207, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Dentisterie conservatrice.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(415, 208, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Endodontie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(416, 208, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Endodontie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(417, 209, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Chirurgie buccale.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(418, 209, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Chirurgie buccale.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(419, 210, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Prothèse.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(420, 210, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Prothèse.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(421, 211, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Orthodontie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(422, 211, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Orthodontie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(423, 212, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Implantologie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(424, 212, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Implantologie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:46', '2026-05-28 00:47:46'),
(425, 213, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Pédodontie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(426, 213, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Pédodontie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(427, 214, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Parodontologie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(428, 214, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Parodontologie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(429, 215, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Clinique dentaire.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(430, 215, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Clinique dentaire.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(431, 216, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Esthétique dentaire.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(432, 216, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Esthétique dentaire.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(433, 217, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage clinique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(434, 217, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage clinique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(435, 218, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cas médicaux.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(436, 218, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cas médicaux.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(437, 219, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Chirurgie avancée.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(438, 219, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Chirurgie avancée.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(439, 220, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Diagnostic.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(440, 220, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Diagnostic.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(441, 221, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Imagerie dentaire.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(442, 221, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Imagerie dentaire.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(443, 222, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Santé bucco-dentaire.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(444, 222, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Santé bucco-dentaire.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(445, 223, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage hospitalier.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(446, 223, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage hospitalier.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(447, 224, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Orthodontie avancée.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(448, 224, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Orthodontie avancée.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(449, 225, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Implantologie avancée.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(450, 225, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Implantologie avancée.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(451, 226, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Recherche.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(452, 226, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Recherche.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(453, 227, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Clinique avancée.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(454, 227, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Clinique avancée.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(455, 228, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cas complexes.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(456, 228, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cas complexes.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(457, 229, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Gestion cabinet.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(458, 229, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Gestion cabinet.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:47', '2026-05-28 00:47:47'),
(459, 230, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module PFE.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(460, 230, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module PFE.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(461, 231, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Internat.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(462, 231, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Internat.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(463, 232, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage professionnel.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(464, 232, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage professionnel.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(465, 233, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet médical.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(466, 233, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet médical.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(467, 234, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Soutenance.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(468, 234, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Soutenance.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(469, 235, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Recherche médicale.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(470, 235, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Recherche médicale.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(471, 236, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Cas cliniques avancés.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48');
INSERT INTO `video_lessons` (`id`, `module_id`, `professor_id`, `title`, `description`, `video_path`, `created_at`, `updated_at`) VALUES
(472, 236, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Cas cliniques avancés.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(473, 237, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Chirurgie spécialisée.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(474, 237, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Chirurgie spécialisée.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(475, 238, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Innovation médicale.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(476, 238, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Innovation médicale.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(477, 239, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Soutenance finale.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(478, 239, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Soutenance finale.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(479, 240, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet final.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(480, 240, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet final.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(481, 241, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Gestion clinique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(482, 241, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Gestion clinique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(483, 242, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Éthique médicale.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(484, 242, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Éthique médicale.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(485, 243, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mathématiques.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(486, 243, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mathématiques.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(487, 244, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Physique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(488, 244, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Physique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(489, 245, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Dessin technique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(490, 245, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Dessin technique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(491, 246, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Chimie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(492, 246, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Chimie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(493, 247, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Informatique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(494, 247, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Informatique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(495, 248, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Communication.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(496, 248, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Communication.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(497, 249, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Résistance des matériaux.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(498, 249, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Résistance des matériaux.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(499, 250, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Topographie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(500, 250, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Topographie.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(501, 251, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mécanique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(502, 251, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mécanique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:48', '2026-05-28 00:47:48'),
(503, 252, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Géologie.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(504, 252, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Géologie.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(505, 253, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module DAO/CAO.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(506, 253, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module DAO/CAO.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(507, 254, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Anglais technique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(508, 254, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Anglais technique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(509, 255, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Béton armé.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(510, 255, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Béton armé.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(511, 256, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Hydraulique.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(512, 256, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Hydraulique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(513, 257, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Construction métallique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(514, 257, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Construction métallique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(515, 258, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Géotechnique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(516, 258, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Géotechnique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(517, 259, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Matériaux de construction.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(518, 259, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Matériaux de construction.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(519, 260, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Mécanique des sols.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(520, 260, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Mécanique des sols.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(521, 261, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Structures.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(522, 261, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Structures.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(523, 262, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Routes.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(524, 262, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Routes.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(525, 263, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Assainissement.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(526, 263, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Assainissement.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(527, 264, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Urbanisme.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(528, 264, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Urbanisme.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(529, 265, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Ponts.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(530, 265, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Ponts.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(531, 266, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Barrages.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(532, 266, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Barrages.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(533, 267, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Calcul des structures.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(534, 267, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Calcul des structures.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(535, 268, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module BIM.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(536, 268, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module BIM.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(537, 269, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Génie parasismique.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(538, 269, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Génie parasismique.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(539, 270, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Transport.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(540, 270, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Transport.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(541, 271, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Gestion de chantier.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(542, 271, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Gestion de chantier.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:49', '2026-05-28 00:47:49'),
(543, 272, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Construction durable.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(544, 272, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Construction durable.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(545, 273, 13, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module VRD.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(546, 273, 13, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module VRD.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(547, 274, 14, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Projet génie civil.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(548, 274, 14, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Projet génie civil.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(549, 275, 15, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Structures avancées.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(550, 275, 15, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Structures avancées.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(551, 276, 16, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management de projet.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(552, 276, 16, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management de projet.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(553, 277, 17, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Architecture technique.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(554, 277, 17, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Architecture technique.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(555, 278, 18, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Estimation des coûts.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(556, 278, 18, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Estimation des coûts.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(557, 279, 19, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Hydrologie.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(558, 279, 19, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Hydrologie.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(559, 280, 20, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module BIM avancé.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(560, 280, 20, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module BIM avancé.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(561, 281, 1, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Sécurité chantier.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(562, 281, 1, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Sécurité chantier.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(563, 282, 2, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Génie environnemental.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(564, 282, 2, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Génie environnemental.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(565, 283, 3, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Ouvrages spéciaux.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(566, 283, 3, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Ouvrages spéciaux.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(567, 284, 4, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(568, 284, 4, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(569, 285, 5, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module PFE.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(570, 285, 5, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module PFE.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(571, 286, 6, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Stage professionnel.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(572, 286, 6, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Stage professionnel.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(573, 287, 7, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Smart Construction.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(574, 287, 7, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Smart Construction.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(575, 288, 8, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Audit bâtiment.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(576, 288, 8, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Audit bâtiment.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:50', '2026-05-28 00:47:50'),
(577, 289, 9, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Soutenance.', 'https://www.youtube.com/embed/fJ9rUzIMcZQ', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(578, 289, 9, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Soutenance.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(579, 290, 10, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Expertise bâtiment.', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(580, 290, 10, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Expertise bâtiment.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(581, 291, 11, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Management BTP.', 'https://www.youtube.com/embed/9bZkp7q19f0', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(582, 291, 11, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Management BTP.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(583, 292, 12, 'Vidéo de cours - Partie 1', 'Ce cours couvre les concepts de la partie 1 pour le module Innovation construction.', 'https://www.youtube.com/embed/kJQP7kiw5Fk', '2026-05-28 00:47:51', '2026-05-28 00:47:51'),
(584, 292, 12, 'Vidéo de cours - Partie 2', 'Ce cours couvre les concepts de la partie 2 pour le module Innovation construction.', 'https://www.youtube.com/embed/JGwWNGJdvx8', '2026-05-28 00:47:51', '2026-05-28 00:47:51');

-- --------------------------------------------------------

--
-- Structure de la table `years`
--

CREATE TABLE `years` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filiere_id` bigint(20) UNSIGNED NOT NULL,
  `year_number` tinyint(3) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `years`
--

INSERT INTO `years` (`id`, `filiere_id`, `year_number`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(2, 1, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(3, 1, 3, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(4, 1, 4, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(5, 1, 5, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(6, 2, 1, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(7, 2, 2, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(8, 2, 3, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(9, 2, 4, '2026-05-28 00:46:52', '2026-05-28 00:46:52'),
(10, 2, 5, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(11, 3, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(12, 3, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(13, 3, 3, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(14, 3, 4, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(15, 3, 5, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(16, 4, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(17, 4, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(18, 4, 3, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(19, 4, 4, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(20, 4, 5, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(21, 4, 6, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(22, 5, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(23, 5, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(24, 5, 3, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(25, 5, 4, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(26, 5, 5, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(27, 5, 6, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(28, 6, 1, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(29, 6, 2, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(30, 6, 3, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(31, 6, 4, '2026-05-28 00:46:53', '2026-05-28 00:46:53'),
(32, 6, 5, '2026-05-28 00:46:54', '2026-05-28 00:46:54');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `absences`
--
ALTER TABLE `absences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absences_student_id_foreign` (`student_id`),
  ADD KEY `absences_module_id_foreign` (`module_id`);

--
-- Index pour la table `absence_justifications`
--
ALTER TABLE `absence_justifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absence_justifications_student_id_foreign` (`student_id`),
  ADD KEY `absence_justifications_module_id_foreign` (`module_id`);

--
-- Index pour la table `admin_requests`
--
ALTER TABLE `admin_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_requests_tracking_token_unique` (`tracking_token`),
  ADD KEY `admin_requests_user_id_foreign` (`user_id`);

--
-- Index pour la table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcements_module_id_foreign` (`module_id`),
  ADD KEY `announcements_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignments_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_records_attendance_session_id_student_id_unique` (`attendance_session_id`,`student_id`),
  ADD KEY `attendance_records_student_id_foreign` (`student_id`);

--
-- Index pour la table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_sessions_module_id_foreign` (`module_id`),
  ADD KEY `attendance_sessions_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Index pour la table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_module_id_foreign` (`module_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`),
  ADD KEY `comments_parent_id_foreign` (`parent_id`);

--
-- Index pour la table `course_materials`
--
ALTER TABLE `course_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_materials_module_id_foreign` (`module_id`),
  ADD KEY `course_materials_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `filieres`
--
ALTER TABLE `filieres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `filieres_code_unique` (`code`);

--
-- Index pour la table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grades_student_id_foreign` (`student_id`),
  ADD KEY `grades_module_id_foreign` (`module_id`);

--
-- Index pour la table `grade_histories`
--
ALTER TABLE `grade_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grade_histories_grade_id_foreign` (`grade_id`),
  ADD KEY `grade_histories_user_id_foreign` (`user_id`);

--
-- Index pour la table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `groups_filiere_id_foreign` (`filiere_id`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `lesson_logs`
--
ALTER TABLE `lesson_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_logs_professor_id_foreign` (`professor_id`),
  ADD KEY `lesson_logs_module_id_foreign` (`module_id`);

--
-- Index pour la table `live_streams`
--
ALTER TABLE `live_streams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `live_streams_module_id_foreign` (`module_id`),
  ADD KEY `live_streams_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `modules_filiere_id_foreign` (`filiere_id`);

--
-- Index pour la table `module_group`
--
ALTER TABLE `module_group`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `module_group_module_id_group_id_unique` (`module_id`,`group_id`),
  ADD KEY `module_group_group_id_foreign` (`group_id`);

--
-- Index pour la table `module_professor`
--
ALTER TABLE `module_professor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `module_professor_module_id_professor_id_unique` (`module_id`,`professor_id`),
  ADD KEY `module_professor_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Index pour la table `professors`
--
ALTER TABLE `professors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `professors_user_id_foreign` (`user_id`);

--
-- Index pour la table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quizzes_module_id_foreign` (`module_id`),
  ADD KEY `quizzes_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_answers_quiz_question_id_foreign` (`quiz_question_id`);

--
-- Index pour la table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_questions_quiz_id_foreign` (`quiz_id`);

--
-- Index pour la table `quiz_submissions`
--
ALTER TABLE `quiz_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_submissions_quiz_id_foreign` (`quiz_id`),
  ADD KEY `quiz_submissions_student_id_foreign` (`student_id`);

--
-- Index pour la table `reactions`
--
ALTER TABLE `reactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_reaction_unique` (`user_id`,`reactionable_id`,`reactionable_type`,`emoji`),
  ADD KEY `reactions_reactionable_type_reactionable_id_index` (`reactionable_type`,`reactionable_id`);

--
-- Index pour la table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `room_reservations`
--
ALTER TABLE `room_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_reservations_room_id_foreign` (`room_id`),
  ADD KEY `room_reservations_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_group_id_foreign` (`group_id`),
  ADD KEY `schedules_professor_id_foreign` (`professor_id`),
  ADD KEY `schedules_module_id_foreign` (`module_id`),
  ADD KEY `schedules_room_id_foreign` (`room_id`);

--
-- Index pour la table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `semesters_year_id_foreign` (`year_id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_cne_unique` (`cne`),
  ADD KEY `students_user_id_foreign` (`user_id`),
  ADD KEY `students_group_id_foreign` (`group_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Index pour la table `video_lessons`
--
ALTER TABLE `video_lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_lessons_module_id_foreign` (`module_id`),
  ADD KEY `video_lessons_professor_id_foreign` (`professor_id`);

--
-- Index pour la table `years`
--
ALTER TABLE `years`
  ADD PRIMARY KEY (`id`),
  ADD KEY `years_filiere_id_foreign` (`filiere_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `absences`
--
ALTER TABLE `absences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT pour la table `absence_justifications`
--
ALTER TABLE `absence_justifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `admin_requests`
--
ALTER TABLE `admin_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT pour la table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT pour la table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `course_materials`
--
ALTER TABLE `course_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=585;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `filieres`
--
ALTER TABLE `filieres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=505;

--
-- AUTO_INCREMENT pour la table `grade_histories`
--
ALTER TABLE `grade_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `lesson_logs`
--
ALTER TABLE `lesson_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT pour la table `live_streams`
--
ALTER TABLE `live_streams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT pour la table `module_group`
--
ALTER TABLE `module_group`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=277;

--
-- AUTO_INCREMENT pour la table `module_professor`
--
ALTER TABLE `module_professor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `professors`
--
ALTER TABLE `professors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `quiz_submissions`
--
ALTER TABLE `quiz_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reactions`
--
ALTER TABLE `reactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `room_reservations`
--
ALTER TABLE `room_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=277;

--
-- AUTO_INCREMENT pour la table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT pour la table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT pour la table `video_lessons`
--
ALTER TABLE `video_lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=585;

--
-- AUTO_INCREMENT pour la table `years`
--
ALTER TABLE `years`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `absences`
--
ALTER TABLE `absences`
  ADD CONSTRAINT `absences_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absences_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `absence_justifications`
--
ALTER TABLE `absence_justifications`
  ADD CONSTRAINT `absence_justifications_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `absence_justifications_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `admin_requests`
--
ALTER TABLE `admin_requests`
  ADD CONSTRAINT `admin_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `announcements_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_attendance_session_id_foreign` FOREIGN KEY (`attendance_session_id`) REFERENCES `attendance_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD CONSTRAINT `attendance_sessions_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `course_materials`
--
ALTER TABLE `course_materials`
  ADD CONSTRAINT `course_materials_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_materials_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `grade_histories`
--
ALTER TABLE `grade_histories`
  ADD CONSTRAINT `grade_histories_grade_id_foreign` FOREIGN KEY (`grade_id`) REFERENCES `grades` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `groups_filiere_id_foreign` FOREIGN KEY (`filiere_id`) REFERENCES `filieres` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `lesson_logs`
--
ALTER TABLE `lesson_logs`
  ADD CONSTRAINT `lesson_logs_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lesson_logs_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `live_streams`
--
ALTER TABLE `live_streams`
  ADD CONSTRAINT `live_streams_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `live_streams_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `modules_filiere_id_foreign` FOREIGN KEY (`filiere_id`) REFERENCES `filieres` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `module_group`
--
ALTER TABLE `module_group`
  ADD CONSTRAINT `module_group_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `module_group_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `module_professor`
--
ALTER TABLE `module_professor`
  ADD CONSTRAINT `module_professor_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `module_professor_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `professors`
--
ALTER TABLE `professors`
  ADD CONSTRAINT `professors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quizzes_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `quiz_answers_quiz_question_id_foreign` FOREIGN KEY (`quiz_question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `quiz_submissions`
--
ALTER TABLE `quiz_submissions`
  ADD CONSTRAINT `quiz_submissions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_submissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reactions`
--
ALTER TABLE `reactions`
  ADD CONSTRAINT `reactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `room_reservations`
--
ALTER TABLE `room_reservations`
  ADD CONSTRAINT `room_reservations_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_reservations_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `schedules_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `schedules_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `semesters`
--
ALTER TABLE `semesters`
  ADD CONSTRAINT `semesters_year_id_foreign` FOREIGN KEY (`year_id`) REFERENCES `years` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `video_lessons`
--
ALTER TABLE `video_lessons`
  ADD CONSTRAINT `video_lessons_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_lessons_professor_id_foreign` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `years`
--
ALTER TABLE `years`
  ADD CONSTRAINT `years_filiere_id_foreign` FOREIGN KEY (`filiere_id`) REFERENCES `filieres` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
