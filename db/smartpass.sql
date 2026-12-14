-- Adminer 5.3.0 MySQL 9.6.0 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `api_tokens`;
CREATE TABLE `api_tokens` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `token` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `api_tokens_user_id_foreign` (`user_id`),
  CONSTRAINT `api_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `api_tokens` (`id`, `user_id`, `token`, `created_at`) VALUES
(1,	1,	'cdd5e17b29d97e153ff92769352e7cfeabc7c4a5abd7ecdce60c6c0437ba8535',	'2026-11-23 07:14:14'),
(2,	2,	'ec86e5442fdc32200c840ec31e9ed1a2b09f3d01ccdceb9e75c92b2cfe705c7b',	'2026-11-23 07:14:19'),
(3,	1,	'7d34695b98e807be78b307373241799cc7f1911ca9d067c534423d3d205822d4',	'2026-11-23 07:15:16'),
(4,	4,	'05101ae89b1873af6eb4558c9c7d882f401d1ccbe58af9ae16554ffe576ad2ae',	'2026-11-23 07:15:22'),
(5,	1,	'5858d87e1d42863d966d3b27ee53e8586ce6c228b9d00c2b79a2956c2deacc91',	'2026-11-23 07:47:37'),
(6,	1,	'f789b4d19c5d9f969cf363b6be858610a9a0ca93957c123df6a9ab188713953f',	'2026-11-23 07:47:48'),
(7,	2,	'bce881bb3bcc7f6708df39cbc21f4f5cedf3cf5e77551474d1972f0adf2fb945',	'2026-11-23 07:48:09'),
(9,	1,	'e0c6b00ea3b00afc1d7564f1e148992d9d86ff6347ef9611995c7e5c47c2db29',	'2026-11-23 07:55:09');

DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `event_date` datetime NOT NULL,
  `location` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `quota` int unsigned NOT NULL,
  `quota_remaining` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `events` (`id`, `title`, `event_date`, `location`, `price`, `quota`, `quota_remaining`, `created_at`, `updated_at`) VALUES
(1,	'Konser Musik Kampus 2026',	'2026-12-15 19:00:00',	'Lapangan Utama Kampus',	75000.00,	200,	198,	'2026-11-23 07:10:35',	NULL),
(2,	'Festival Kuliner Nusantara',	'2026-12-20 10:00:00',	'GOR Serbaguna',	25000.00,	500,	494,	'2026-11-23 07:10:35',	NULL),
(3,	'Wisata Edukasi Museum Nasional',	'2027-01-10 08:00:00',	'Museum Nasional, Jakarta',	50000.00,	100,	99,	'2026-11-23 07:10:35',	NULL),
(4,	'Seminar Teknologi & Karier IT',	'2027-01-17 09:00:00',	'Aula Gedung Rektorat Lt. 3',	15000.00,	300,	297,	'2026-11-23 07:10:35',	NULL),
(5,	'Turnamen E-Sports Antar Fakultas',	'2027-02-05 13:00:00',	'Student Center Lt. 2',	30000.00,	64,	62,	'2026-11-23 07:10:35',	NULL),
(6,	'Pameran Seni Rupa Mahasiswa',	'2027-02-14 10:00:00',	'Galeri Seni Kota',	20000.00,	150,	148,	'2026-11-23 07:10:35',	NULL),
(7,	'Fun Run 5K Sehat Bareng',	'2027-03-01 06:00:00',	'Stadion Kota',	40000.00,	250,	245,	'2026-11-23 07:10:35',	NULL),
(8,	'Festival Budaya Daerah',	'2027-03-15 15:00:00',	'Alun-alun Kota',	35000.00,	400,	397,	'2026-11-23 07:10:35',	NULL);

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(5,	'2026-11-23-000001',	'App\\Database\\Migrations\\CreateSmartpassSchema',	'default',	'App',	1795417832,	1),
(6,	'2026-11-23-000002',	'App\\Database\\Migrations\\AddAdminRole',	'default',	'App',	1795417832,	1);

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `event_id` int unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `total_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','paid') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `payment_proof_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_event_id_foreign` (`event_id`),
  CONSTRAINT `orders_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orders` (`id`, `user_id`, `event_id`, `quantity`, `total_amount`, `status`, `payment_proof_path`, `created_at`, `updated_at`) VALUES
(1,	4,	1,	2,	150000.00,	'paid',	'seed_proof.png',	'2026-11-23 05:10:35',	NULL),
(2,	5,	2,	4,	100000.00,	'paid',	'seed_proof.png',	'2026-11-22 05:10:35',	NULL),
(3,	6,	3,	1,	50000.00,	'pending',	NULL,	'2026-11-21 05:10:35',	NULL),
(4,	4,	4,	3,	45000.00,	'paid',	'seed_proof.png',	'2026-11-20 05:10:35',	NULL),
(5,	5,	5,	2,	60000.00,	'pending',	NULL,	'2026-11-19 05:10:35',	NULL),
(6,	6,	2,	2,	50000.00,	'paid',	'seed_proof.png',	'2026-11-18 05:10:35',	NULL),
(7,	4,	7,	5,	200000.00,	'paid',	'seed_proof.png',	'2026-11-17 05:10:35',	NULL),
(8,	6,	6,	2,	40000.00,	'pending',	NULL,	'2026-11-16 05:10:35',	NULL),
(9,	1,	8,	1,	35000.00,	'paid',	'1795418054_a3eeec0ce06fa7974119.bin',	'2026-11-23 07:14:14',	'2026-11-23 07:14:14'),
(10,	1,	8,	2,	70000.00,	'pending',	NULL,	'2026-11-23 07:15:16',	'2026-11-23 07:15:16');

DROP TABLE IF EXISTS `tickets`;
CREATE TABLE `tickets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `ticket_code` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('paid','used') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'paid',
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_code` (`ticket_code`),
  KEY `tickets_order_id_foreign` (`order_id`),
  CONSTRAINT `tickets_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tickets` (`id`, `order_id`, `ticket_code`, `status`, `used_at`, `created_at`, `updated_at`) VALUES
(1,	1,	'49cf9862-f6e5-454c-a838-6b3dcee79482',	'used',	'2026-11-22 07:10:35',	NULL,	NULL),
(2,	1,	'64842c6a-7719-4c8f-83d9-b5868e1562a5',	'used',	'2026-11-23 07:14:19',	NULL,	NULL),
(3,	2,	'52e0a8a6-86d0-4609-9ac3-dfd2af181c02',	'used',	'2026-11-22 07:10:35',	NULL,	NULL),
(4,	2,	'f24a48b5-0809-40f7-ac1f-a71adf47d09b',	'used',	'2026-11-22 07:10:35',	NULL,	NULL),
(5,	2,	'1a159993-064d-473f-be0a-5b92d6bb3d95',	'paid',	NULL,	NULL,	NULL),
(6,	2,	'ca2a89a3-96c6-4b19-91f1-0db6bbc9c9d9',	'paid',	NULL,	NULL,	NULL),
(7,	4,	'7f8199b1-0040-4c42-9005-5926e2b3e02b',	'paid',	NULL,	NULL,	NULL),
(8,	4,	'd7c895d2-4d3c-4828-bf57-fc727b6b62db',	'paid',	NULL,	NULL,	NULL),
(9,	4,	'89a83de9-d31a-423a-bf83-e56bb1d9ecd8',	'paid',	NULL,	NULL,	NULL),
(10,	6,	'223cab3b-ce75-4a9b-a983-98f4d4738ce3',	'used',	'2026-11-22 07:10:35',	NULL,	NULL),
(11,	6,	'bc478e4c-9696-48ec-8223-aee323454894',	'paid',	NULL,	NULL,	NULL),
(12,	7,	'23d2d067-9a1a-4382-8108-9c7968e330cb',	'paid',	NULL,	NULL,	NULL),
(13,	7,	'a89c262f-9bf0-4025-b0db-911adb2798b6',	'paid',	NULL,	NULL,	NULL),
(14,	7,	'8afec5b6-39fa-4dc3-918c-c45c25645e42',	'paid',	NULL,	NULL,	NULL),
(15,	7,	'ee96e4f1-993f-476d-b015-271e9dfc94d2',	'paid',	NULL,	NULL,	NULL),
(16,	7,	'86197b05-51c9-45e6-a0c6-5cf4527140bd',	'paid',	NULL,	NULL,	NULL),
(17,	9,	'49ed61b5-245e-4a51-be05-08329af1b84a',	'paid',	NULL,	'2026-11-23 07:14:14',	'2026-11-23 07:14:14');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('customer','officer','admin') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'customer',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`, `updated_at`) VALUES
(1,	'Budi Customer',	'customer@smartpass.id',	'$2y$12$qA98uoAx5qHEDH109BTZyeKq1s/ZnfJjSFmSvaKuWWroOh4AWVnDC',	'customer',	'2026-11-23 07:10:32',	NULL),
(2,	'Sari Officer',	'officer@smartpass.id',	'$2y$12$vtQGgFRif0y29Me2vCSB0u4RoxX0fi75PL0QFT1oIkO3D4GRZlM6S',	'officer',	'2026-11-23 07:10:33',	NULL),
(3,	'Administrator',	'admin@smartpass.id',	'$2y$12$mRqR4i3JhiZNOm/bHDAQdODCKc5Q26x23vLuOdmnzh0yc4BEZA8dy',	'admin',	'2026-11-23 07:10:33',	NULL),
(4,	'Andi Pratama',	'andi.pratama@gmail.com',	'$2y$12$iNTafV3cDirj5JsxiT7sieJq.eLlLU7WPHpafkj7V1zxljOa0hPzS',	'customer',	'2026-11-23 07:10:34',	NULL),
(5,	'Dewi Lestari',	'dewi.lestari@gmail.com',	'$2y$12$PCr7aPva3Cm/f.8L85hb4.OLOZppDA77yty82GDDm2qV7XG3dvFc2',	'customer',	'2026-11-23 07:10:34',	NULL),
(6,	'Rian Hidayat',	'rian.hidayat@gmail.com',	'$2y$12$R6wsMFBwQ6i3ZHXFR185kuUGqWZa.HuW6s9ifCohMw8ect1p.K5Ey',	'customer',	'2026-11-23 07:10:34',	NULL),
(7,	'Joko Petugas',	'joko.officer@smartpass.id',	'$2y$12$WxmHdIEGlPU.KB69E0j/Vuisg5/2Eb62n6MwyvMlUYIRDdL0f2oZq',	'officer',	'2026-11-23 07:10:35',	NULL);

-- 2026-12-14 12:28:47 UTC
