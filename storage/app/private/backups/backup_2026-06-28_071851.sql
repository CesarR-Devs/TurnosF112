-- TurnosF112 Database Backup;
-- Date: 2026-06-28 07:18:51;
-- Database: cvnjyhuyqd_turnosf112;
;
SET FOREIGN_KEY_CHECKS=0;
;
-- Table: cache;
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: cache_locks;
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: failed_jobs;
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: job_batches;
DROP TABLE IF EXISTS `job_batches`;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: jobs;
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: locations;
DROP TABLE IF EXISTS `locations`;
CREATE TABLE `locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
INSERT INTO `locations` VALUES ('1', 'VALENCIA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('2', 'TERUEL', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('3', 'BETERA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('4', 'TORRENT', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('5', 'SAGUNTO', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('6', 'LLIRIA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('7', 'PATERNA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('8', 'AMPOSTA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('9', 'CASTELLON', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('10', 'TARRAGONA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('11', 'CHOVAR', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('12', 'MONCADA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('13', 'BARRACAS', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('14', 'LA ELIANA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `locations` VALUES ('15', 'MUSEROS', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
;
-- Table: migrations;
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
INSERT INTO `migrations` VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` VALUES ('4', '2024_01_01_000003_create_resources_table', '1');
INSERT INTO `migrations` VALUES ('5', '2024_01_01_000004_create_catalogs_table', '1');
INSERT INTO `migrations` VALUES ('6', '2024_01_01_000005_create_shifts_table', '1');
INSERT INTO `migrations` VALUES ('7', '2024_01_01_000006_create_otp_codes_table', '1');
INSERT INTO `migrations` VALUES ('8', '2024_01_01_000007_create_notifications_table', '1');
;
-- Table: notifications;
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `message` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: otp_codes;
DROP TABLE IF EXISTS `otp_codes`;
CREATE TABLE `otp_codes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `code` char(6) NOT NULL,
  `expires_at` timestamp NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `otp_codes_user_id_code_index` (`user_id`,`code`),
  CONSTRAINT `otp_codes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: password_reset_tokens;
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: resources;
DROP TABLE IF EXISTS `resources`;
CREATE TABLE `resources` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('vehicle','tes','due','doctor') NOT NULL,
  `name` varchar(150) NOT NULL,
  `color_hex` char(7) NOT NULL DEFAULT '#6B7280',
  `full_name` varchar(200) DEFAULT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `college_num` varchar(50) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resources_type_active_index` (`type`,`active`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
INSERT INTO `resources` VALUES ('1', 'vehicle', '101', '#ef4444', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('2', 'vehicle', '102', '#3b82f6', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('3', 'vehicle', '103', '#22c55e', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('4', 'vehicle', '104', '#f59e0b', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('5', 'vehicle', '105', '#8b5cf6', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('6', 'vehicle', '106', '#06b6d4', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('7', 'vehicle', '107', '#f97316', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('8', 'vehicle', '108', '#ec4899', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('9', 'vehicle', '109', '#14b8a6', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('10', 'vehicle', 'ASERVAL', '#6b7280', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('11', 'vehicle', 'AUTONOMAS', '#84cc16', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('12', 'vehicle', 'CSA', '#a78bfa', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('13', 'vehicle', 'BASE', '#64748b', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('14', 'vehicle', 'CAMILLERO', '#fb923c', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('15', 'tes', 'DANIEL GUILLEN', '#dc2626', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('16', 'tes', 'ALEJANDRO DURAN', '#2563eb', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('17', 'tes', 'COSMIN', '#16a34a', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('18', 'tes', 'MIQUEL', '#d97706', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('19', 'tes', 'ELISABET', '#7c3aed', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('20', 'due', 'ISABEL SAN FELIX', '#be185d', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('21', 'due', 'LIDIA', '#0891b2', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('22', 'due', 'AINOA', '#65a30d', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('23', 'due', 'PILAR RAMON', '#7c3aed', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('24', 'due', 'ALFONSO', '#d97706', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('25', 'doctor', 'ROBERTO', '#1d4ed8', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('26', 'doctor', 'IVETTE', '#be185d', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('27', 'doctor', 'BRIAN ANGELO', '#15803d', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `resources` VALUES ('28', 'doctor', 'MAURIZIO', '#92400e', NULL, NULL, NULL, NULL, '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
;
-- Table: services;
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
INSERT INTO `services` VALUES ('1', 'TOROS', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('2', 'TOROS CEREZOS', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('3', 'ROIG ENDESA BASKET', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('4', 'RESIDENCIA EL PINAR', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('5', 'CROQUETA FEST', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('6', 'FITKIDS', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('7', 'FERIA GASTRONOMICA', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('8', 'TRAIL', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('9', 'CARRERA POPULAR', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `services` VALUES ('10', 'EVENTO DEPORTIVO', '1', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
;
-- Table: sessions;
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
;
-- Table: shifts;
DROP TABLE IF EXISTS `shifts`;
CREATE TABLE `shifts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `location_id` bigint(20) unsigned DEFAULT NULL,
  `service_id` bigint(20) unsigned DEFAULT NULL,
  `tramo_id` bigint(20) unsigned DEFAULT NULL,
  `departure_time` time DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `total_minutes` smallint(5) unsigned NOT NULL DEFAULT 0,
  `extra_minutes` smallint(5) unsigned NOT NULL DEFAULT 0,
  `vehicle_id` bigint(20) unsigned DEFAULT NULL,
  `vehicle_raw` varchar(100) DEFAULT NULL,
  `tes_id` bigint(20) unsigned DEFAULT NULL,
  `tes_raw` varchar(150) DEFAULT NULL,
  `due_id` bigint(20) unsigned DEFAULT NULL,
  `due_raw` varchar(150) DEFAULT NULL,
  `doctor_id` bigint(20) unsigned DEFAULT NULL,
  `doctor_raw` varchar(150) DEFAULT NULL,
  `billed` varchar(200) DEFAULT NULL,
  `repeat_group_id` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shifts_service_id_foreign` (`service_id`),
  KEY `shifts_tramo_id_foreign` (`tramo_id`),
  KEY `shifts_vehicle_id_foreign` (`vehicle_id`),
  KEY `shifts_tes_id_foreign` (`tes_id`),
  KEY `shifts_due_id_foreign` (`due_id`),
  KEY `shifts_doctor_id_foreign` (`doctor_id`),
  KEY `shifts_date_index` (`date`),
  KEY `shifts_location_id_index` (`location_id`),
  KEY `shifts_repeat_group_id_index` (`repeat_group_id`),
  CONSTRAINT `shifts_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `resources` (`id`) ON DELETE SET NULL,
  CONSTRAINT `shifts_due_id_foreign` FOREIGN KEY (`due_id`) REFERENCES `resources` (`id`) ON DELETE SET NULL,
  CONSTRAINT `shifts_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `shifts_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  CONSTRAINT `shifts_tes_id_foreign` FOREIGN KEY (`tes_id`) REFERENCES `resources` (`id`) ON DELETE SET NULL,
  CONSTRAINT `shifts_tramo_id_foreign` FOREIGN KEY (`tramo_id`) REFERENCES `tramos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `shifts_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `resources` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
INSERT INTO `shifts` VALUES ('1', '2026-05-30', '4', '5', '2', NULL, '12:00:00', '00:00:00', '720', '480', '8', NULL, '16', NULL, NULL, NULL, '25', NULL, 'Fx320', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('2', '2026-05-30', '4', '5', '2', NULL, '12:00:00', '00:00:00', '720', '480', '1', NULL, NULL, NULL, '21', NULL, NULL, NULL, 'Fx321', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('3', '2026-05-31', '4', '5', '2', NULL, '12:00:00', '22:00:00', '600', '360', '9', NULL, '17', NULL, NULL, NULL, '25', NULL, 'Fx322', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('4', '2026-05-07', '1', '3', '2', NULL, '17:00:00', '21:00:00', '240', '0', '10', NULL, NULL, NULL, '20', NULL, '27', NULL, 'Fx226', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('5', '2026-05-10', '1', '3', '2', NULL, '17:30:00', '21:10:00', '220', '0', '10', NULL, NULL, NULL, '22', NULL, '28', NULL, 'Fx226', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('6', '2026-05-17', '1', '3', '2', NULL, '15:30:00', '19:20:00', '230', '0', '10', NULL, NULL, NULL, '20', NULL, '27', NULL, 'Fx238', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('7', '2026-05-11', '2', '4', '1', NULL, '10:00:00', '11:00:00', '60', '0', '9', NULL, '17', NULL, NULL, NULL, NULL, NULL, 'FX243', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('8', '2026-05-11', '2', '4', '2', NULL, '18:00:00', '19:00:00', '60', '0', '9', NULL, '17', NULL, NULL, NULL, NULL, NULL, 'FX243', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('9', '2026-05-12', '2', '4', '1', NULL, '10:00:00', '11:00:00', '60', '0', '9', NULL, '17', NULL, NULL, NULL, NULL, NULL, 'FX243', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('10', '2026-05-12', '2', '4', '2', NULL, '18:00:00', '19:00:00', '60', '0', '9', NULL, '17', NULL, NULL, NULL, NULL, NULL, 'FX243', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('11', '2026-05-29', '3', '1', '2', NULL, '19:00:00', '22:00:00', '180', '0', '4', NULL, '16', NULL, '20', NULL, NULL, NULL, NULL, NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('12', '2026-05-29', '3', '1', '3', NULL, '23:59:00', '02:00:00', '121', '0', '4', NULL, '16', NULL, '20', NULL, NULL, NULL, NULL, NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('13', '2026-05-30', '3', '1', '2', NULL, '19:00:00', '22:00:00', '180', '0', '1', NULL, '17', NULL, '21', NULL, '26', NULL, NULL, NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('14', '2026-06-01', '5', '7', '4', NULL, '09:30:00', '20:00:00', '630', '390', '10', NULL, NULL, NULL, NULL, NULL, '27', NULL, NULL, NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('15', '2026-06-02', '5', '7', '4', NULL, '09:30:00', '20:00:00', '630', '390', '10', NULL, NULL, NULL, NULL, NULL, '27', NULL, NULL, NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('16', '2026-06-03', '5', '7', '4', NULL, '09:30:00', '20:00:00', '630', '390', '10', NULL, NULL, NULL, NULL, NULL, '27', NULL, NULL, NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('17', '2026-05-03', '14', '6', '4', NULL, '08:00:00', '22:00:00', '840', '600', '9', NULL, '18', NULL, '21', NULL, NULL, NULL, 'FX206', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('18', '2026-06-06', '14', '6', '4', NULL, '08:00:00', '22:00:00', '840', '600', '1', NULL, '16', NULL, '21', NULL, NULL, NULL, 'FX206', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('19', '2026-05-09', '15', '1', '2', NULL, '18:00:00', '22:00:00', '240', '0', '2', NULL, '18', NULL, '23', NULL, '26', NULL, 'Fx221', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('20', '2026-05-09', '15', '1', '3', NULL, '23:59:00', '04:00:00', '241', '1', '2', NULL, '18', NULL, '23', NULL, '26', NULL, 'Fx221', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('21', '2026-05-01', '11', '1', '2', NULL, '17:00:00', NULL, '0', '0', '3', NULL, '17', NULL, '20', NULL, '25', NULL, 'FX205', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('22', '2026-05-01', '11', '1', '3', NULL, '23:30:00', NULL, '0', '0', '3', NULL, '17', NULL, '20', NULL, '25', NULL, 'FX205', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('23', '2026-05-10', '1', '9', '1', NULL, '08:00:00', '10:15:00', '135', '0', '11', NULL, NULL, NULL, '24', NULL, NULL, NULL, 'Fx227', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('24', '2026-05-24', '12', '9', '1', NULL, '08:00:00', '13:30:00', '330', '90', '1', NULL, '15', NULL, NULL, NULL, NULL, NULL, 'FX178', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('25', '2026-05-16', '8', '7', NULL, NULL, '10:00:00', '21:00:00', '660', '420', '2', NULL, '16', NULL, NULL, NULL, NULL, NULL, 'FX230', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('26', '2026-05-17', '8', '7', NULL, NULL, '10:00:00', '21:00:00', '660', '420', '2', NULL, '16', NULL, NULL, NULL, NULL, NULL, 'FX230', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('27', '2026-05-15', '1', '10', '2', NULL, '16:00:00', '21:00:00', '300', '60', '10', NULL, NULL, NULL, '22', NULL, NULL, NULL, 'Fx236', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('28', '2026-05-16', '1', '10', '4', NULL, '09:30:00', '21:00:00', '690', '450', '10', NULL, NULL, NULL, '21', NULL, NULL, NULL, 'Fx236', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('29', '2026-05-02', '13', '1', '2', NULL, '16:00:00', '21:00:00', '300', '60', '1', NULL, '17', NULL, '20', NULL, '25', NULL, 'FX213', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `shifts` VALUES ('30', '2026-05-02', '13', '1', '3', NULL, '23:00:00', '00:00:00', '60', '0', '2', NULL, '18', NULL, '20', NULL, '25', NULL, 'FX213', NULL, '2026-06-28 06:16:41', '2026-06-28 06:16:41');
;
-- Table: tramos;
DROP TABLE IF EXISTS `tramos`;
CREATE TABLE `tramos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) NOT NULL,
  `label` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tramos_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
INSERT INTO `tramos` VALUES ('1', 'M', 'Mañana', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `tramos` VALUES ('2', 'T', 'Tarde', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `tramos` VALUES ('3', 'N', 'Noche', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `tramos` VALUES ('4', 'MT', 'Mañana-Tarde', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `tramos` VALUES ('5', 'TN', 'Tarde-Noche', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `tramos` VALUES ('6', 'MTN', 'Mañana-Tarde-Noche', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
INSERT INTO `tramos` VALUES ('7', 'MD', 'Mañana-Día', '2026-06-28 06:16:41', '2026-06-28 06:16:41');
;
-- Table: users;
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `username` varchar(80) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','developer','operator','doctor','due','tes') NOT NULL DEFAULT 'operator',
  `email` varchar(200) DEFAULT NULL,
  `is_protected` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
;
INSERT INTO `users` VALUES ('1', 'Administrador', 'admin', '$2y$12$PY86U3TxurihwYD1dtl4AOHhDbfCMvH4lcjraJ4J9IO9wjPlf8lTq', 'admin', 'admin@turnosf112.app', '1', NULL, '2026-06-28 06:16:40', '2026-06-28 06:21:29');
INSERT INTO `users` VALUES ('2', 'Operador 1', 'oper1', '$2y$12$8UiBuGWx6KHp2hYifigsZOKmZOLJRCqNMjR54uuX4XpYgO2XSDKEm', 'operator', 'oper1@turnosf112.app', '0', NULL, '2026-06-28 06:16:41', '2026-06-28 06:21:29');
INSERT INTO `users` VALUES ('3', 'Roberto Médico', 'roberto', '$2y$12$gqCFerSqINEZbHOl7D/GxukK1zirClzadAdLfJwN/I6BxjBm6uQRe', 'doctor', 'roberto@turnosf112.app', '0', NULL, '2026-06-28 06:16:41', '2026-06-28 06:21:29');
INSERT INTO `users` VALUES ('4', 'Diana Enfermera', 'diana', '$2y$12$81xhFxRQ/QD2vJItvIW6seOpNGFINPLe3GMH.fNnx.uvV0tniXaUK', 'due', 'diana@turnosf112.app', '0', NULL, '2026-06-28 06:16:41', '2026-06-28 06:21:29');
INSERT INTO `users` VALUES ('5', 'Carlos TES', 'carlos', '$2y$12$JSy2kUeRe8aRZJNOaXWymeywjb7r4N7kJQNog4/UqVw2zmHLl5MrO', 'tes', 'carlos@turnosf112.app', '0', NULL, '2026-06-28 06:16:41', '2026-06-28 06:21:29');
;
SET FOREIGN_KEY_CHECKS=1