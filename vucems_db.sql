-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 10:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vucems_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Webinar', 'Online seminars and virtual presentations', '2026-02-19 14:40:44', '2026-02-19 14:40:44'),
(2, 'Workshop', 'Hands-on training and practical sessions', '2026-02-19 14:40:44', '2026-02-19 14:40:44'),
(3, 'Seminar', 'Academic seminars and expert talks', '2026-02-19 14:40:44', '2026-02-19 14:40:44'),
(4, 'Sports', 'Sports events and athletic competitions', '2026-02-19 14:40:44', '2026-02-19 14:40:44'),
(5, 'Cultural', 'Cultural festivals and artistic performances', '2026-02-19 14:40:44', '2026-02-19 14:40:44'),
(6, 'Academic', 'Academic conferences and educational events', '2026-02-19 14:40:44', '2026-02-19 14:40:44');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `online_link` varchar(255) DEFAULT NULL,
  `capacity` int(11) NOT NULL,
  `status` enum('upcoming','ongoing','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `banner_image` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `organizer_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `date`, `time`, `location`, `online_link`, `capacity`, `status`, `banner_image`, `category_id`, `organizer_id`, `created_at`, `updated_at`) VALUES
(1, 'Introduction to Machine Learning', 'A comprehensive webinar covering the basics of machine learning and its applications in real-world scenarios.', '2026-02-26', '10:00:00', 'Online via Zoom', 'https://zoom.us/meeting/example1', 100, 'upcoming', NULL, 6, 2, '2026-02-19 14:40:45', '2026-02-20 16:11:42'),
(2, 'Web Development Workshop', 'Hands-on workshop on modern web development using Laravel and Vue.js.', '2026-03-05', '09:00:00', 'Computer Lab 1, IT Building', NULL, 30, 'upcoming', NULL, 5, 3, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(3, 'Research Methodology Seminar', 'Seminar on advanced research methodologies for graduate students.', '2026-03-12', '14:00:00', 'Seminar Hall, Library Building', NULL, 50, 'upcoming', NULL, 3, 2, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(4, 'Annual Sports Gala', 'Annual sports competition featuring cricket, football, and athletics.', '2026-03-21', '08:00:00', 'University Sports Complex', NULL, 200, 'upcoming', NULL, 4, 3, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(5, 'Cultural Festival 2024', 'Week-long cultural festival celebrating diversity with music, dance, and food.', '2026-02-19', '18:00:00', 'Main Auditorium', NULL, 300, 'ongoing', NULL, 1, 2, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(6, 'Academic Conference on AI', 'International conference on artificial intelligence and its future implications.', '2026-02-19', '09:00:00', 'Conference Center', 'https://zoom.us/meeting/example2', 150, 'ongoing', NULL, 2, 3, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(7, 'Python Programming Bootcamp', 'Intensive 3-day bootcamp on Python programming for beginners.', '2026-02-12', '10:00:00', 'Computer Lab 2, IT Building', NULL, 25, 'completed', NULL, 5, 2, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(8, 'Career Fair 2024', 'Annual career fair connecting students with top employers.', '2026-02-05', '10:00:00', 'Main Hall', NULL, 500, 'completed', NULL, 2, 3, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(9, 'Music Concert', 'Live music concert featuring local bands.', '2026-02-24', '19:00:00', 'Open Air Theater', NULL, 400, 'cancelled', NULL, 1, 2, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(10, 'Data Science Webinar Series', 'Three-part webinar series on data science fundamentals.', '2026-03-01', '15:00:00', 'Online via Microsoft Teams', 'https://teams.microsoft.com/meeting/example', 80, 'upcoming', NULL, 6, 3, '2026-02-19 14:40:45', '2026-02-19 14:40:45');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_01_01_000003_create_categories_table', 1),
(6, '2024_01_01_000005_create_events_table', 1),
(7, '2024_01_01_000006_create_registrations_table', 1),
(8, '2024_01_01_000007_create_feedbacks_table', 1),
(9, '2024_01_01_000008_create_notifications_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `type` enum('registration','reminder','announcement') NOT NULL DEFAULT 'announcement',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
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
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('registered','cancelled') NOT NULL DEFAULT 'registered',
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','organizer','admin') NOT NULL DEFAULT 'student',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `profile_picture` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `profile_picture`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin@vucems.com', NULL, '$2y$10$5U83iK8OjQdfMpz19dPhV.yFgEy1NpV46n1Pmk.16YB2Zj5DJ5Ary', 'admin', 1, NULL, NULL, '2026-02-19 14:40:44', '2026-02-19 14:40:44'),
(2, 'Dr. Aisha Rahman', 'aisha.rahman@vucems.com', NULL, '$2y$10$XgXSZa4BDD8tGvszEN06jO4SCd/AOIzMLo0oRYQYj.mBQuVioR22u', 'organizer', 1, NULL, NULL, '2026-02-19 14:40:44', '2026-02-20 16:13:00'),
(3, 'Prof. Imran Ahmed', 'imran.ahmed@vucems.com', NULL, '$2y$10$lNyS1039V8IrtV933dpyf.CIpskN7YRvcaN5kMiV0pHpiSHZLMcoa', 'organizer', 1, NULL, NULL, '2026-02-19 14:40:44', '2026-02-19 14:40:44'),
(4, 'Ahmed Khan', 'ahmed.khan@vucems.com', NULL, '$2y$10$KDDn/XwXFBGKKi0vL.W2Zu1ZYQ4iNcm.uJQ3pYZQ1SwJK8d2pJmuK', 'organizer', 1, NULL, NULL, '2026-02-19 14:40:45', '2026-02-20 16:27:03'),
(5, 'Sara Ali', 'sara.ali@vucems.com', NULL, '$2y$10$/jVHPT/mMHoGwTzcZQyP0OuyvnS5trwMgcLNIZk9xQWE1Wwm2gWKu', 'student', 1, NULL, NULL, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(6, 'Muhammad Hassan', 'hassan@vucems.com', NULL, '$2y$10$QTEZFYFOSYQ/BHdd2pDdeeQUYC9O3Qq2Xt3s/8g4FzwUg98Axi.2S', 'student', 1, NULL, NULL, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(7, 'Fatima Zahra', 'fatima@vucems.com', NULL, '$2y$10$s7UwjtbdjK/KiZpHYiDnAu53QRgMvBdpr7FBI9AYA/T79q7aQhX7i', 'student', 1, NULL, NULL, '2026-02-19 14:40:45', '2026-02-19 14:40:45'),
(8, 'Usman Malik', 'usman@vucems.com', NULL, '$2y$10$SW5KGm8FETey6o9Os8w/BeVKXYW9LO5FYcXl6crTkHfEJOwxMor4i', 'student', 0, NULL, NULL, '2026-02-19 14:40:45', '2026-02-20 16:26:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_category_id_foreign` (`category_id`),
  ADD KEY `events_organizer_id_foreign` (`organizer_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `feedbacks_user_id_event_id_unique` (`user_id`,`event_id`),
  ADD KEY `feedbacks_event_id_foreign` (`event_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_is_read_index` (`user_id`,`is_read`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registrations_user_id_event_id_unique` (`user_id`,`event_id`),
  ADD KEY `registrations_event_id_foreign` (`event_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD CONSTRAINT `feedbacks_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
