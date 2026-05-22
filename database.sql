CREATE DATABASE IF NOT EXISTS `bribooks` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bribooks`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `books` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `author` varchar(120) NOT NULL,
  `isbn` varchar(30) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `published_date` date NOT NULL,
  `cover_image` varchar(255) NULL,
  `description` text NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_isbn_unique` (`isbn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `books`
  ADD COLUMN IF NOT EXISTS `deleted_at` datetime NULL AFTER `updated_at`;

ALTER TABLE `books`
  ADD COLUMN IF NOT EXISTS `cover_image` varchar(255) NULL AFTER `published_date`;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Rajat', 'rajat@gmail.com', '$2y$10$BUQzb867dZf1utBvWhw6vOwAwkElorTO3GZStmbhn1GngMhz1g5Xe', '2026-05-21 12:19:52')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `email` = VALUES(`email`);

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `price`, `published_date`, `cover_image`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 'Harry Potter and the Chamber of Secrets', 'J.K. Rowling', 'BRI-002', 299.00, '2026-05-21', 'uploads/books/3a7ecdf6cd568d730d392da2ca6928ed.jpg', 'published as Sorcerer''s Stone in the U.S', '2026-05-21 12:23:22', '2026-05-21 12:56:25', NULL),
(4, 'Harry Potter and the Prisoner of Azkaban', 'J.K. Rowling', 'BRI-003', 299.00, '2026-05-21', 'uploads/books/f5cc4f403c47082f9e6e4caffddcf340.jpg', '', '2026-05-21 12:39:16', '2026-05-21 12:56:54', NULL),
(5, 'Harry Potter and the Goblet of Fire', 'J.K. Rowling', 'BRI-004', 299.00, '2026-05-21', 'uploads/books/58b7b1551c090fe4ac8bac35ca7489e8.jpg', '', '2026-05-21 12:39:54', '2026-05-21 12:57:22', NULL),
(6, 'Harry Potter and the Order of the Phoenix', 'J.K. Rowling', 'BRI-005', 299.00, '2026-05-21', 'uploads/books/f5d15756af7e78367393583993c9dbc0.jpg', '', '2026-05-21 12:40:18', '2026-05-21 12:57:12', NULL),
(7, 'Harry Potter and the Half-Blood Prince', 'J.K. Rowling', 'BRI-006', 299.00, '2026-05-21', 'uploads/books/6e7010a193fe16ea349d7c4307aadb59.jpg', '', '2026-05-21 12:40:46', '2026-05-21 12:55:17', NULL),
(8, 'Harry Potter and the Deathly Hallows', 'J.K. Rowling', 'BRI-007', 299.00, '2026-05-21', 'uploads/books/c9e57bf90b8982c7bbf6c4a82c3c716f.jpg', '', '2026-05-21 12:41:12', '2026-05-21 12:55:06', NULL),
(11, 'Harry Potter and the Philosopher''s Stone', 'J.K. Rowling', 'BRI-001', 299.00, '2026-05-21', 'uploads/books/f7c25939491535fc6c0cc2dead3697a3.jpg', '', '2026-05-21 12:58:46', '2026-05-21 12:58:46', NULL),
(12, 'The Silent Patient', 'Alex Michaelides', 'BRI-008', 299.00, '2026-05-21', 'uploads/books/be36f6dcd85a1fea9b481e93e805353e.jpg', 'A gripping psychological thriller about a woman''s violent act of silence and the psychotherapist obsessed with uncovering her motive.', '2026-05-21 13:02:52', '2026-05-21 13:02:52', NULL),
(13, 'The Alchemist', 'Paulo Coelho', 'BRI-009', 499.00, '2026-05-21', 'uploads/books/496c31e6c7767fc3c37b179d1d4eb72a.jpg', 'A philosophical story about a shepherd boy named Santiago who travels to the Egyptian desert in search of treasure.', '2026-05-21 13:03:27', '2026-05-21 13:03:27', NULL),
(14, 'To Kill a Mockingbird', 'Harper Lee', 'BRI-010', 599.00, '2026-05-21', 'uploads/books/6e6c1229d58caebdbab9faa89ac807aa.jpg', 'A powerful classic exploring themes of justice, racial inequality, and empathy in the American South.', '2026-05-21 13:04:08', '2026-05-21 13:04:08', NULL),
(15, 'Taiwan Travelogue', 'Yáng Shuāng-zǐ', 'BRI-011', 489.00, '2026-05-21', 'uploads/books/8bced18ad532f1abafa46e996dec416d.jpg', '', '2026-05-21 13:06:39', '2026-05-21 13:06:39', NULL)
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `author` = VALUES(`author`),
  `isbn` = VALUES(`isbn`),
  `price` = VALUES(`price`),
  `published_date` = VALUES(`published_date`),
  `cover_image` = VALUES(`cover_image`),
  `description` = VALUES(`description`),
  `updated_at` = VALUES(`updated_at`),
  `deleted_at` = VALUES(`deleted_at`);
