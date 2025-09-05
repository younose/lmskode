-- -------------------------------------------------------------
-- TablePlus 6.6.8(632)
--
-- https://tableplus.com/
--
-- Database: db_lms
-- Generation Time: 2025-08-05 15:32:09.3810
-- -------------------------------------------------------------


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `carts`;
CREATE TABLE `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `price` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_user_id_foreign` (`user_id`),
  KEY `carts_course_id_foreign` (`course_id`),
  CONSTRAINT `carts_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` enum('beginner','intermediate','advanced') COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` double NOT NULL,
  `discount_price` double DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `demo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_slug_unique` (`slug`),
  KEY `courses_user_id_foreign` (`user_id`),
  KEY `courses_category_id_foreign` (`category_id`),
  CONSTRAINT `courses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `courses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `enrollments_user_id_foreign` (`user_id`),
  KEY `enrollments_course_id_foreign` (`course_id`),
  CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `lessons`;
CREATE TABLE `lessons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `module_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('video','text') COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_free` tinyint(1) NOT NULL DEFAULT '0',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lessons_module_id_foreign` (`module_id`),
  CONSTRAINT `lessons_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `modules`;
CREATE TABLE `modules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `modules_course_id_foreign` (`course_id`),
  CONSTRAINT `modules_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `post_tag`;
CREATE TABLE `post_tag` (
  `post_id` int NOT NULL,
  `tag_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `posts_user_id_foreign` (`user_id`),
  CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `progress`;
CREATE TABLE `progress` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `lesson_id` bigint unsigned NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `progress_user_id_foreign` (`user_id`),
  KEY `progress_lesson_id_foreign` (`lesson_id`),
  CONSTRAINT `progress_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `progress_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `rating` int NOT NULL,
  `review` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_course_id_foreign` (`course_id`),
  CONSTRAINT `reviews_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `tags`;
CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `transaction_details`;
CREATE TABLE `transaction_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `price` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_details_transaction_id_foreign` (`transaction_id`),
  KEY `transaction_details_course_id_foreign` (`course_id`),
  CONSTRAINT `transaction_details_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transaction_details_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `invoice` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','success','failed','expired') COLLATE utf8mb4_unicode_ci NOT NULL,
  `grand_total` double NOT NULL,
  `payment_gateway` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transactions_invoice_unique` (`invoice`),
  KEY `transactions_user_id_foreign` (`user_id`),
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Web Design', 'web-design', 'bi bi-display-fill', '2025-07-24 02:43:02', '2025-07-24 03:13:22'),
(3, 'Development', 'development', 'bi bi-code-slash', '2025-07-24 03:05:02', '2025-07-24 03:05:02'),
(4, 'Graphic Design', 'graphic-design', 'bi bi-image', '2025-07-24 03:05:14', '2025-07-24 03:05:14'),
(5, 'Marketing', 'marketing', 'bi bi-shop-window', '2025-07-24 03:06:16', '2025-07-24 03:11:37'),
(6, 'Finance', 'finance', 'bi bi-bank', '2025-07-24 03:10:47', '2025-07-24 03:10:47');

INSERT INTO `courses` (`id`, `user_id`, `category_id`, `title`, `slug`, `description`, `image`, `level`, `price`, `discount_price`, `status`, `demo`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Sketch from A to Z: for app designer', 'sketch-from-a-to-z-for-app-designer', 'Welcome to the Digital Marketing Ultimate Course Bundle - 12 Courses in 1 (Over 36 hours of content)\r\n\r\nIn this practical hands-on training, you’re going to learn to become a digital marketing expert with this ultimate course bundle that includes 12 digital marketing courses in 1!\r\n\r\nIf you wish to find out the skills that should be covered in a basic digital marketing course syllabus in India or anywhere around the world, then reading this blog will help. Before we delve into the advanced digital marketing course syllabus, let’s look at the scope of digital marketing and what the future holds.\r\n\r\nWe focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn’t going to get the job done so that’s why this course is packed with practical hands-on examples that you can follow step by step.', 'd2801794ea1ddb84e69dfa19cedc7e8f99667ed0500601006e76ea91bcf3d93e.jpg', 'advanced', 200000, NULL, 'published', 'https://www.youtube.com/embed/xjd6DymqGNE?si=AkVuay0abDWHYmHo', '2025-07-24 02:44:21', '2025-07-24 03:29:53'),
(2, 1, 1, 'Graphic Design Masterclass', 'graphic-design-masterclass', 'Welcome to the Digital Marketing Ultimate Course Bundle - 12 Courses in 1 (Over 36 hours of content)\r\n\r\nIn this practical hands-on training, you’re going to learn to become a digital marketing expert with this ultimate course bundle that includes 12 digital marketing courses in 1!\r\n\r\nIf you wish to find out the skills that should be covered in a basic digital marketing course syllabus in India or anywhere around the world, then reading this blog will help. Before we delve into the advanced digital marketing course syllabus, let’s look at the scope of digital marketing and what the future holds.\r\n\r\nWe focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn’t going to get the job done so that’s why this course is packed with practical hands-on examples that you can follow step by step.', '6a8e88da5c2edaf9ce0d8f60b242cfc6e4070dc6cd8d0352fca1ae1ff9a0e34a.jpg', 'advanced', 150000, NULL, 'published', 'https://www.youtube.com/embed/xjd6DymqGNE?si=AkVuay0abDWHYmHo', '2025-07-24 03:48:20', '2025-07-24 23:31:30'),
(3, 1, 1, 'Create a Design System in Figma', 'create-a-design-system-in-figma', 'Welcome to the Digital Marketing Ultimate Course Bundle - 12 Courses in 1 (Over 36 hours of content)\r\n\r\nIn this practical hands-on training, you’re going to learn to become a digital marketing expert with this ultimate course bundle that includes 12 digital marketing courses in 1!\r\n\r\nIf you wish to find out the skills that should be covered in a basic digital marketing course syllabus in India or anywhere around the world, then reading this blog will help. Before we delve into the advanced digital marketing course syllabus, let’s look at the scope of digital marketing and what the future holds.\r\n\r\nWe focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn’t going to get the job done so that’s why this course is packed with practical hands-on examples that you can follow step by step.', '72f46332a86933fb5b0ac3aa234c594945d12a94a8a0de5be42555e4fd3a78a7.jpg', 'advanced', 350000, 300000, 'published', 'https://www.youtube.com/embed/xjd6DymqGNE?si=AkVuay0abDWHYmHo', '2025-07-24 03:51:02', '2025-07-24 03:51:02'),
(4, 1, 1, 'Deep Learning with React-Native', 'deep-learning-with-react-native', '<h5 class=\"mt-4\"><strong>What you&rsquo;ll learn</strong></h5>\r\n<div class=\"row mb-3\">\r\n<div class=\"col-md-6\">\r\n<ul class=\"list-group list-group-borderless\">\r\n<li class=\"list-group-item h6 fw-light d-flex mb-0\">✅ Digital marketing course introduction</li>\r\n<li class=\"list-group-item h6 fw-light d-flex mb-0\">✅ Customer Life cycle</li>\r\n<li class=\"list-group-item h6 fw-light d-flex mb-0\">✅ What is Search engine optimization(SEO)</li>\r\n<li class=\"list-group-item h6 fw-light d-flex mb-0\">✅ Facebook ADS</li>\r\n<li class=\"list-group-item h6 fw-light d-flex mb-0\">✅ Facebook Messenger Chatbot</li>\r\n<li class=\"list-group-item h6 fw-light d-flex mb-0\">✅ Search engine optimization tools</li>\r\n</ul>\r\n</div>\r\n</div>\r\n<p class=\"mb-0\">As it so contrasted oh estimating instrument. Size like body someone had. Are conduct viewing boy minutes warrant the expense? Tolerably behavior may admit daughters offending her ask own. Praise effect wishes change way and any wanted. Lively use looked latter regard had. Do he it part more last in.</p>', '3f7c0aca1d71c383efe183580cd0369db094a2822bda7ab4f823ba95eae02a3a.jpg', 'advanced', 400000, 380000, 'published', 'https://www.youtube.com/embed/xjd6DymqGNE?si=AkVuay0abDWHYmHo', '2025-07-24 03:52:47', '2025-07-24 03:57:40');

INSERT INTO `lessons` (`id`, `module_id`, `title`, `type`, `content`, `video_url`, `is_free`, `order`, `created_at`, `updated_at`) VALUES
(5, 1, 'Lesson 1: What is Graphic Design??', 'text', '<p>Graphic design adalah seni menggabungkan teks dan gambar untuk komunikasi visual. Tujuannya bisa informatif, promosi, atau estetika.</p>\n<pre class=\"language-javascript\"><code>&lt;script&gt;\nimport LayoutAdmin from \'../../../Layouts/Admin.vue\';\nimport { Head, Link, useForm } from \'@inertiajs/vue3\';\nimport Editor from \'@tinymce/tinymce-vue\'\n\nexport default {\n    layout: LayoutAdmin,\n    components: {\n        Head,\n        Link,\n        Editor\n    },\n    props: {\n        TinyMCEApiKey: String,\n        module: Object,\n        course: Object,\n        lesson: Object,\n    },\n    setup(props) {\n        const form = useForm({\n            title: props.lesson.title,\n            type: props.lesson.type,\n            content: props.lesson.content || null,\n            video_url: props.lesson.video_url || null,\n            is_free: props.lesson.is_free,\n            order: props.lesson.order,\n        });\n\n        const submit = () =&gt; {\n            form.put(`/admin/courses/${props.course.id}/modules/${props.module.id}/lessons/${props.lesson.id}`, {\n                onSuccess: () =&gt; {\n                    form.reset();\n                },\n            });\n        };\n\n        return { form, submit };\n    },\n};\n&lt;/script&gt;\n</code></pre>', NULL, 1, 1, '2025-07-24 05:07:56', '2025-07-25 00:57:38'),
(6, 1, 'Lesson 2: Elements of Design', 'text', 'Unsur utama desain meliputi:\n\nGaris\n\nBentuk\nWarna\nTekstur\nRuang (space)\nElemen ini adalah blok penyusun visual.', NULL, 0, 2, '2025-07-24 05:08:16', '2025-07-24 05:08:16'),
(8, 3, 'Lesson 3: Branding & Visual Identity', 'text', 'Branding adalah proses menciptakan identitas visual untuk sebuah produk atau perusahaan.\nKomponen: logo, warna brand, tipografi, dan gaya visual yang konsisten.', NULL, 0, 3, '2025-07-24 05:10:16', '2025-07-24 08:31:50'),
(9, 3, 'lesson 4', 'video', NULL, 'https://www.youtube.com/embed/xyLGNrpvq4k?si=WuAooanS8_DHAlyo', 0, 4, '2025-07-24 08:32:03', '2025-07-24 08:32:03');

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_03_065921_create_categories_table', 1),
(5, '2025_07_03_065935_create_courses_table', 1),
(6, '2025_07_03_065953_create_modules_table', 1),
(7, '2025_07_03_070021_create_lessons_table', 1),
(8, '2025_07_03_070117_create_transactions_table', 1),
(9, '2025_07_03_070134_create_transaction_details_table', 1),
(10, '2025_07_03_070150_create_enrollments_table', 1),
(11, '2025_07_03_070159_create_progress_table', 1),
(12, '2025_07_03_070221_create_reviews_table', 1),
(13, '2025_07_03_070231_create_carts_table', 1),
(14, '2025_07_03_081447_add_two_factor_columns_to_users_table', 1),
(15, '2025_07_03_084026_create_permission_tables', 1),
(16, '2025_07_05_043506_add_snap_url_to_transactions_table', 1),
(17, '2025_07_23_151736_create_tags_table', 1),
(18, '2025_07_23_151803_create_posts_table', 1),
(19, '2025_07_24_162200_create_personal_access_tokens_table', 2);

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(2, 'App\\Models\\User', 5),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8);

INSERT INTO `modules` (`id`, `course_id`, `title`, `created_at`, `updated_at`) VALUES
(1, 2, 'Fundamentals of Graphic Design', '2025-07-24 05:00:36', '2025-07-24 05:00:36'),
(3, 2, 'Modul 2: Applied Design & Creative Projects', '2025-07-24 05:09:15', '2025-07-24 05:09:15');

INSERT INTO `post_tag` (`post_id`, `tag_id`) VALUES
(1, 4),
(1, 3),
(2, 1);

INSERT INTO `posts` (`id`, `user_id`, `image`, `title`, `slug`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 'WOVQTFjnqTrVDOX8EMSmSnkgiJjt9OlfLh4Fi2VU.jpg', 'Bad habits that people in the industry need to quit', 'bad-habits-that-people-in-the-industry-need-to-quit', '<h4 class=\"mt-4\"><strong>Productive rant about business</strong></h4>\r\n<div>\r\n<div>\r\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\r\n</div>\r\n<div>\r\n<div>\r\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\r\n</div>\r\n<div>\r\n<div>\r\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\r\n</div>\r\n<div>\r\n<div>\r\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\r\n</div>\r\n<div>\r\n<div>\r\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\r\n</div>\r\n<div>&nbsp;</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>', '2025-07-24 04:01:13', '2025-07-24 04:16:24'),
(2, 1, 'zjZKo2ojFyGIk7nt7C0Q78JhheVS7Rg0MoSvLJlE.jpg', 'Campus Support for First-Year Students', 'campus-support-for-first-year-students', '<div>\r\n<p class=\"mt-2\">For who thoroughly her boy estimating conviction. Removed demands expense account in outward tedious do. Particular way thoroughly unaffected projection favorable Mrs can be projecting own. Thirty it matter enable become admire in giving. See resolved goodness felicity shy civility domestic had but. Drawings offended yet answered Jennings perceive laughing six did far.</p>\r\n<p class=\"mb-0 mb-lg-3\">Perceived end knowledge certainly day sweetness why cordially. On forth doubt miles of child. Exercise joy man children rejoiced. Yet uncommonly his ten who diminution astonished. Demesne new manners savings staying had. Under folly balls, death own point now men. Match way these she avoids seeing death. She who drift their fat off. Ask a quick six seven offer see among. Handsome met debating sir dwelling age material. As style lived he worse dried. Offered related so visitors we private removed.</p>\r\n<pre class=\"language-javascript\"><code>&lt;!-- Place the first &lt;script&gt; tag in your HTML\'s &lt;head&gt; --&gt;\r\n&lt;script src=\"https://cdn.tiny.cloud/1/lywl85wmyjrnsfsadrkgzkbqpajdz7829puxw1573gtswnrj/tinymce/8/tinymce.min.js\" referrerpolicy=\"origin\" crossorigin=\"anonymous\"&gt;&lt;/script&gt;\r\n\r\n&lt;!-- Place the following &lt;script&gt; and &lt;textarea&gt; tags your HTML\'s &lt;body&gt; --&gt;\r\n&lt;script&gt;\r\n  tinymce.init({\r\n    selector: \'textarea\',\r\n    plugins: \'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount\',\r\n    toolbar: \'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat\',\r\n  });\r\n&lt;/script&gt;\r\n&lt;textarea&gt;\r\n  Welcome to TinyMCE!\r\n&lt;/textarea&gt;</code></pre>\r\n</div>', '2025-07-24 04:20:30', '2025-07-24 04:23:21'),
(3, 1, '0uaaB7bnHgoPjbJ9NOCeAJhf7yhsDoHGkEvl1yJr.jpg', 'The Olympics are over, now what?', 'the-olympics-are-over-now-what', '<div id=\"bannerR\">\r\n<div id=\"lipsumcom_right_siderail\" align=\"center\" data-freestar-ad=\"__300x600\"></div>\r\n</div>\r\n<div class=\"boxed\">\r\n<div id=\"lipsum\">\r\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris pharetra lorem mauris, nec accumsan neque volutpat lobortis. Praesent non ipsum consectetur, egestas felis sit amet, cursus nunc. Nam eu augue posuere, semper leo sed, tristique tortor. Nulla facilisi. Nunc eros velit, aliquam quis enim eu, scelerisque scelerisque enim. Cras accumsan turpis at lacus lacinia imperdiet. Sed imperdiet tincidunt accumsan.</p>\r\n<p>Quisque nec hendrerit urna, a aliquet risus. In eget urna diam. Sed pulvinar, est in faucibus faucibus, massa ante malesuada quam, non iaculis est diam sit amet felis. Quisque dolor elit, pretium vel malesuada a, consectetur ac velit. Mauris non ex in est mattis tempus. Mauris quam augue, aliquet nec tristique ac, dignissim sit amet dui. Aliquam et posuere mauris, non dictum mi. Morbi sed mi dui. Integer elementum laoreet consequat. Vivamus sagittis hendrerit mattis. Integer quis metus egestas, semper diam ac, pulvinar urna. Pellentesque suscipit neque nec egestas scelerisque. Mauris laoreet porttitor hendrerit. Vivamus non rutrum eros, vel vestibulum justo. Curabitur interdum tempus lorem, ut pulvinar nunc ornare eu. Nam at augue porta, hendrerit dui quis, dapibus odio.</p>\r\n<p>Nam convallis nisl sed tempus elementum. Aenean vestibulum lectus quam, vel rutrum sapien posuere eget. Suspendisse non magna leo. Cras sapien libero, cursus ac tempus ut, scelerisque in dolor. Ut sed nisl at ligula dignissim porta. Vestibulum mollis nisi vel faucibus euismod. Nunc eu luctus leo. Etiam id tincidunt augue.</p>\r\n<p>Donec ante urna, convallis a orci dapibus, blandit condimentum leo. Ut imperdiet nisl ut interdum laoreet. Nulla ornare est et mauris malesuada tristique. Morbi non varius arcu, vitae venenatis mauris. Phasellus sollicitudin maximus maximus. Sed sed neque dolor. Vivamus pulvinar lectus sem, id semper quam mattis nec. Vestibulum sed arcu quis eros convallis convallis. Maecenas sit amet blandit neque, id vulputate neque. Duis mollis consequat nibh, ut condimentum libero pharetra eu. Maecenas non purus a nisl vulputate maximus in vel ante. Curabitur maximus blandit convallis. Donec ac dui non diam molestie cursus sit amet sit amet risus. Etiam dolor orci, aliquet nec enim sed, sagittis euismod nulla. Maecenas et magna felis. Phasellus faucibus laoreet magna vitae venenatis.</p>\r\n<p>Pellentesque aliquet tempor neque eu pellentesque. Mauris malesuada, orci a tincidunt convallis, libero nulla congue eros, a euismod orci purus et dolor. Curabitur hendrerit diam non arcu eleifend, sed porta nisl tincidunt. Nulla a odio quis mauris tincidunt porta ac a ante. Cras ultrices diam sed risus dignissim, ac volutpat justo pretium. Nunc posuere, nunc eget vulputate luctus, velit erat elementum enim, vitae pulvinar mauris ex nec ante. Maecenas pulvinar malesuada justo nec maximus. Morbi at mi non libero pulvinar gravida. Fusce id libero tellus.</p>\r\n</div>\r\n</div>', '2025-07-24 09:17:24', '2025-07-24 09:17:24'),
(4, 1, 'ZdDnEdz5653MC6wyekahIJ2rB86629FatuspoJxG.jpg', 'Best Pinterest Boards for learning about business', 'best-pinterest-boards-for-learning-about-business', '<div id=\"lipsum\">\r\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris pharetra lorem mauris, nec accumsan neque volutpat lobortis. Praesent non ipsum consectetur, egestas felis sit amet, cursus nunc. Nam eu augue posuere, semper leo sed, tristique tortor. Nulla facilisi. Nunc eros velit, aliquam quis enim eu, scelerisque scelerisque enim. Cras accumsan turpis at lacus lacinia imperdiet. Sed imperdiet tincidunt accumsan.</p>\r\n<p>Quisque nec hendrerit urna, a aliquet risus. In eget urna diam. Sed pulvinar, est in faucibus faucibus, massa ante malesuada quam, non iaculis est diam sit amet felis. Quisque dolor elit, pretium vel malesuada a, consectetur ac velit. Mauris non ex in est mattis tempus. Mauris quam augue, aliquet nec tristique ac, dignissim sit amet dui. Aliquam et posuere mauris, non dictum mi. Morbi sed mi dui. Integer elementum laoreet consequat. Vivamus sagittis hendrerit mattis. Integer quis metus egestas, semper diam ac, pulvinar urna. Pellentesque suscipit neque nec egestas scelerisque. Mauris laoreet porttitor hendrerit. Vivamus non rutrum eros, vel vestibulum justo. Curabitur interdum tempus lorem, ut pulvinar nunc ornare eu. Nam at augue porta, hendrerit dui quis, dapibus odio.</p>\r\n<p>Nam convallis nisl sed tempus elementum. Aenean vestibulum lectus quam, vel rutrum sapien posuere eget. Suspendisse non magna leo. Cras sapien libero, cursus ac tempus ut, scelerisque in dolor. Ut sed nisl at ligula dignissim porta. Vestibulum mollis nisi vel faucibus euismod. Nunc eu luctus leo. Etiam id tincidunt augue.</p>\r\n<p>Donec ante urna, convallis a orci dapibus, blandit condimentum leo. Ut imperdiet nisl ut interdum laoreet. Nulla ornare est et mauris malesuada tristique. Morbi non varius arcu, vitae venenatis mauris. Phasellus sollicitudin maximus maximus. Sed sed neque dolor. Vivamus pulvinar lectus sem, id semper quam mattis nec. Vestibulum sed arcu quis eros convallis convallis. Maecenas sit amet blandit neque, id vulputate neque. Duis mollis consequat nibh, ut condimentum libero pharetra eu. Maecenas non purus a nisl vulputate maximus in vel ante. Curabitur maximus blandit convallis. Donec ac dui non diam molestie cursus sit amet sit amet risus. Etiam dolor orci, aliquet nec enim sed, sagittis euismod nulla. Maecenas et magna felis. Phasellus faucibus laoreet magna vitae venenatis.</p>\r\n<p>Pellentesque aliquet tempor neque eu pellentesque. Mauris malesuada, orci a tincidunt convallis, libero nulla congue eros, a euismod orci purus et dolor. Curabitur hendrerit diam non arcu eleifend, sed porta nisl tincidunt. Nulla a odio quis mauris tincidunt porta ac a ante. Cras ultrices diam sed risus dignissim, ac volutpat justo pretium. Nunc posuere, nunc eget vulputate luctus, velit erat elementum enim, vitae pulvinar mauris ex nec ante. Maecenas pulvinar malesuada justo nec maximus. Morbi at mi non libero pulvinar gravida. Fusce id libero tellus.</p>\r\n</div>', '2025-07-24 09:18:20', '2025-07-24 09:18:20');

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2025-07-24 01:47:53', '2025-07-24 01:47:53'),
(2, 'member', 'web', '2025-07-24 01:47:53', '2025-07-24 01:47:53');

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('CzByPcZi5X6FVWF0e1xGSPVsBABQ7VkMEn5nzhe6', 1, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoid0pWQjBrMU9ETU9LbHJ4Vk5nQkVSTVFWNzJJS0hDMUVSamc3S3lRdyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozODoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2NhdGVnb3JpZXMiO319', 1754381091),
('hiu8cwPJsCNEh30VJMbK2k4GBBy96ckH1aju2nVU', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiaDNnblV5QXA3YzkxU0h1R2k0ZEhzMzlXcTJRYXpGSVY1NUl4UURLTCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1754381786),
('iEzyKbTqvRH79JYXgrJqjq4wO1Z06fK2hxmVl0E0', 1, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3ptR2JVQlhRVmhpWE5CRmhTNWMwaW5ScUcwcmt4YlZEYnVBYWc5OSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1754381431),
('ubSNF4JH8w3mxdpZ3twLrymYeHkXOGvkBGktbDXW', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFlOTkRiMUd4VlFkZGVrTWx0dEdqWlBYbkpvMjJsQ2w4eEdaMXJVUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1754382683),
('UqfugKBYD2wJnjvmB06XVZEJiZChDuHssVsPJtcc', 1, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibGxvcnplM1RPdDRSQ0x1ODZ1TGRER2tJVGhYalRMRFhxVGNNdUNFZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1754382540);

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'blog', 'blog', '2025-07-24 03:58:51', '2025-07-24 03:58:51'),
(2, 'business', 'business', '2025-07-24 03:59:00', '2025-07-24 03:59:00'),
(3, 'bootstrap', 'bootstrap', '2025-07-24 03:59:10', '2025-07-24 03:59:10'),
(4, 'deep learning', 'deep-learning', '2025-07-24 03:59:19', '2025-07-24 03:59:19');

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `avatar`, `bio`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'niko', 'admin@gmail.com', NULL, '$2y$12$5idocLR9t9RL4sJjtyEnrOZOb4vyVY7nz2CyCRfJ.XNb69LnJMMV6', NULL, NULL, NULL, 'tyTv97rSHdCV1xzhPLXZUeCqUQCI3px4PBmshIjw.jpg', 'Instructor', 'Arg6Tr2YIKCZkYmEIXY9YfOI65wiWaV4Orw5KoSvd9twivMYxQz11ghw1s20', '2025-07-24 01:47:56', '2025-08-05 08:10:31');



/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;