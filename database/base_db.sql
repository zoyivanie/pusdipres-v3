/*
 Navicat Premium Data Transfer

 Source Server         : Local MAMP
 Source Server Type    : MySQL
 Source Server Version : 50734 (5.7.34)
 Source Host           : localhost:8889
 Source Schema         : pelaporan_pju

 Target Server Type    : MySQL
 Target Server Version : 50734 (5.7.34)
 File Encoding         : 65001

 Date: 22/06/2023 20:14:14
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for app_menu
-- ----------------------------
DROP TABLE IF EXISTS `app_menu`;
CREATE TABLE `app_menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `route_name` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `show_badge` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL,
  `sort` smallint(6) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id` (`id`,`parent_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of app_menu
-- ----------------------------
BEGIN;
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (1, NULL, 'Dashboard', 'dashboard.index', 'dashboard', 1, 'home', 0, '2022-12-19 20:51:06', '2022-12-31 01:32:20', 1, 'single');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (2, NULL, 'Manajemen Role', '', 'role-management', 1, 'settings', 0, '2022-12-19 20:51:10', '2023-01-28 15:20:28', 6, 'parent');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (3, 2, 'Role', 'role-management.list-role.index', 'role-management/list-role', 1, NULL, 0, '2022-12-19 20:51:10', '2022-12-05 00:29:40', NULL, 'sub');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (5, 2, 'Menu', 'role-management.list-menu.index', 'role-management/list-menu', 1, NULL, 0, '2022-12-19 20:51:10', '2022-12-15 22:21:51', NULL, 'sub');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (6, 2, 'Permissions', 'role-management.list-permissions.index', 'role-management/list-permissions', 1, NULL, 0, '2022-12-19 20:51:10', '2022-12-15 22:21:51', NULL, 'sub');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (13, 2, 'Hak Akses', 'role-management.access-rights.index', 'role-management/access-rights', 1, NULL, 0, '2022-12-19 20:51:10', '2022-12-12 22:28:23', NULL, 'sub');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (18, NULL, 'Master', NULL, 'master', 1, 'database', NULL, '2022-12-22 20:39:10', '2023-01-28 15:20:25', 7, 'parent');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (23, 18, 'Pengguna', 'master.list-users.index', 'master/list-users', 1, NULL, NULL, '2022-12-23 05:16:06', '2022-12-23 19:16:06', NULL, 'sub');
INSERT INTO `app_menu` (`id`, `parent_id`, `name`, `route_name`, `url`, `is_active`, `icon`, `show_badge`, `created_at`, `updated_at`, `sort`, `type`) VALUES (24, NULL, 'Profile', 'profile.index', 'master/profile', 0, 'user', NULL, '2022-12-24 23:30:49', '2023-01-28 15:20:22', 8, 'single');
COMMIT;

-- ----------------------------
-- Table structure for failed_jobs
-- ----------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` text NOT NULL,
  `exception` text NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of failed_jobs
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for menu_permissions
-- ----------------------------
DROP TABLE IF EXISTS `menu_permissions`;
CREATE TABLE `menu_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id` (`id`,`menu_id`,`permission_id`) USING BTREE,
  KEY `menu_id` (`menu_id`) USING BTREE,
  CONSTRAINT `menu_permissions_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `app_menu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=160 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of menu_permissions
-- ----------------------------
BEGIN;
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (31, 5, 4, '2022-12-25 11:02:05', '2022-12-25 11:02:05');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (32, 5, 5, '2022-12-25 11:02:06', '2022-12-25 11:02:06');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (33, 5, 16, '2022-12-25 11:02:07', '2022-12-25 11:02:07');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (34, 5, 19, '2022-12-25 11:02:08', '2022-12-25 11:02:08');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (35, 5, 20, '2022-12-25 11:02:11', '2022-12-25 11:02:11');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (36, 5, 21, '2022-12-25 11:02:12', '2022-12-25 11:02:12');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (39, 6, 8, '2022-12-30 08:25:32', '2022-12-30 08:25:32');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (40, 6, 9, '2022-12-30 08:25:33', '2022-12-30 08:25:33');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (41, 6, 10, '2022-12-30 08:25:34', '2022-12-30 08:25:34');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (42, 6, 11, '2022-12-30 08:25:35', '2022-12-30 08:25:35');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (43, 6, 12, '2022-12-30 08:25:35', '2022-12-30 08:25:35');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (44, 6, 13, '2022-12-30 08:25:36', '2022-12-30 08:25:36');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (45, 6, 17, '2022-12-30 08:25:37', '2022-12-30 08:25:37');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (46, 13, 25, '2022-12-30 08:26:07', '2022-12-30 08:26:07');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (47, 13, 18, '2022-12-30 08:26:08', '2022-12-30 08:26:08');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (48, 1, 53, '2022-12-30 11:43:23', '2022-12-30 11:43:23');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (49, 5, 55, '2022-12-30 11:45:27', '2022-12-30 11:45:27');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (50, 5, 54, '2022-12-30 11:45:28', '2022-12-30 11:45:28');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (53, 5, 58, '2022-12-30 12:00:43', '2022-12-30 12:00:43');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (91, 23, 27, '2023-01-05 12:23:02', '2023-01-05 12:23:02');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (92, 23, 28, '2023-01-05 12:23:02', '2023-01-05 12:23:02');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (93, 23, 29, '2023-01-05 12:23:02', '2023-01-05 12:23:02');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (94, 23, 30, '2023-01-05 12:23:03', '2023-01-05 12:23:03');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (95, 23, 31, '2023-01-05 12:23:03', '2023-01-05 12:23:03');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (96, 23, 32, '2023-01-05 12:23:04', '2023-01-05 12:23:04');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (97, 24, 90, '2023-01-05 12:23:22', '2023-01-05 12:23:22');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (98, 24, 89, '2023-01-05 12:23:22', '2023-01-05 12:23:22');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (99, 24, 88, '2023-01-05 12:23:23', '2023-01-05 12:23:23');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (100, 24, 62, '2023-01-05 12:23:28', '2023-01-05 12:23:28');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (126, 3, 92, '2023-01-05 12:27:04', '2023-01-05 12:27:04');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (127, 3, 93, '2023-01-05 12:27:05', '2023-01-05 12:27:05');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (128, 3, 94, '2023-01-05 12:27:06', '2023-01-05 12:27:06');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (129, 3, 95, '2023-01-05 12:27:07', '2023-01-05 12:27:07');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (135, 1, 128, '2023-01-09 16:47:44', '2023-01-09 16:47:44');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (154, 24, 132, '2023-01-15 21:23:10', '2023-01-15 21:23:10');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (157, 23, 133, '2023-01-16 11:18:16', '2023-01-16 11:18:16');
INSERT INTO `menu_permissions` (`id`, `menu_id`, `permission_id`, `created_at`, `updated_at`) VALUES (159, 5, 131, '2023-01-16 11:23:05', '2023-01-16 11:23:05');
COMMIT;

-- ----------------------------
-- Table structure for menu_role
-- ----------------------------
DROP TABLE IF EXISTS `menu_role`;
CREATE TABLE `menu_role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id` (`id`,`menu_id`,`role_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of menu_role
-- ----------------------------
BEGIN;
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (1, 1, 4, '2022-12-02 17:56:18', '2022-12-02 17:56:20');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (2, 2, 4, '2022-12-04 17:26:50', '2022-12-04 17:26:55');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (6, 3, 4, '2022-12-15 15:37:15', NULL);
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (7, 5, 4, '2022-12-15 15:37:15', NULL);
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (8, 6, 4, '2022-12-15 15:37:15', NULL);
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (13, 13, 4, '2022-12-12 15:28:23', '2022-12-12 15:28:23');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (14, 14, 4, '2022-12-18 04:51:48', '2022-12-18 04:51:48');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (15, 15, 4, '2022-12-20 04:12:41', '2022-12-20 04:12:41');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (16, 16, 4, '2022-12-20 04:15:08', '2022-12-20 04:15:08');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (17, 17, 4, '2022-12-20 04:16:53', '2022-12-20 04:16:53');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (18, 18, 4, '2022-12-23 03:39:10', '2022-12-23 03:39:10');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (20, 20, 4, '2022-12-23 04:07:42', '2022-12-23 04:07:42');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (21, 21, 4, '2022-12-23 08:48:14', '2022-12-23 08:48:14');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (23, 23, 4, '2022-12-23 12:16:06', '2022-12-23 12:16:06');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (24, 24, 4, '2022-12-25 06:30:49', '2022-12-25 06:30:49');
INSERT INTO `menu_role` (`id`, `menu_id`, `role_id`, `created_at`, `updated_at`) VALUES (47, 24, 4, '2023-01-01 02:18:05', '2023-01-01 02:18:05');
COMMIT;

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of migrations
-- ----------------------------
BEGIN;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '2014_10_12_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '2014_10_12_100000_create_password_resets_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '2019_08_19_000000_create_failed_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2019_12_14_000001_create_personal_access_tokens_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2022_12_04_154858_create_permission_tables', 2);
COMMIT;

-- ----------------------------
-- Table structure for model_has_permissions
-- ----------------------------
DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE `model_has_permissions` (
  `permission_id` int(11) NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` int(11) NOT NULL,
  KEY `permission_id` (`permission_id`,`model_id`) USING BTREE,
  CONSTRAINT `model_has_permissions_ibfk_1` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of model_has_permissions
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for model_has_roles
-- ----------------------------
DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE `model_has_roles` (
  `role_id` int(11) NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` int(11) NOT NULL,
  KEY `role_id` (`role_id`,`model_id`) USING BTREE,
  KEY `model_id` (`model_id`) USING BTREE,
  CONSTRAINT `model_has_roles_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `model_has_roles_ibfk_2` FOREIGN KEY (`model_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of model_has_roles
-- ----------------------------
BEGIN;
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (4, 'App\\Models\\User', 1);
COMMIT;

-- ----------------------------
-- Table structure for notification_user
-- ----------------------------
DROP TABLE IF EXISTS `notification_user`;
CREATE TABLE `notification_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_read` enum('0','1') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of notification_user
-- ----------------------------
BEGIN;
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (13, 5, 1, '1', '2023-02-19 17:00:01', '2023-04-09 10:08:50', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (14, 5, 5, '0', '2023-02-19 17:00:01', '2023-02-19 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (15, 5, 6, '0', '2023-02-19 17:00:01', '2023-02-19 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (16, 6, 1, '1', '2023-02-23 17:00:02', '2023-04-09 10:08:48', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (17, 6, 5, '0', '2023-02-23 17:00:02', '2023-02-23 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (18, 6, 6, '0', '2023-02-23 17:00:02', '2023-02-23 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (19, 7, 1, '1', '2023-03-03 17:00:01', '2023-04-09 10:08:48', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (20, 7, 5, '0', '2023-03-03 17:00:01', '2023-03-03 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (21, 7, 6, '0', '2023-03-03 17:00:01', '2023-03-03 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (22, 8, 1, '1', '2023-03-12 17:00:01', '2023-04-09 10:09:49', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (23, 8, 5, '0', '2023-03-12 17:00:01', '2023-03-12 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (24, 8, 6, '0', '2023-03-12 17:00:01', '2023-03-12 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (25, 9, 1, '1', '2023-03-25 17:00:01', '2023-04-09 10:10:00', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (26, 9, 5, '0', '2023-03-25 17:00:01', '2023-03-25 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (27, 9, 6, '0', '2023-03-25 17:00:01', '2023-03-25 17:00:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (28, 10, 1, '0', '2023-04-14 17:00:02', '2023-04-14 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (29, 10, 5, '0', '2023-04-14 17:00:02', '2023-04-14 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (30, 10, 6, '0', '2023-04-14 17:00:02', '2023-04-14 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (31, 11, 1, '0', '2023-04-30 17:00:03', '2023-04-30 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (32, 11, 5, '0', '2023-04-30 17:00:03', '2023-04-30 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (33, 11, 6, '0', '2023-04-30 17:00:03', '2023-04-30 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (34, 12, 1, '0', '2023-05-18 17:00:02', '2023-05-18 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (35, 12, 5, '0', '2023-05-18 17:00:02', '2023-05-18 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (36, 12, 6, '0', '2023-05-18 17:00:02', '2023-05-18 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (37, 13, 1, '0', '2023-05-29 01:54:01', '2023-05-29 01:54:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (38, 13, 5, '0', '2023-05-29 01:54:01', '2023-05-29 01:54:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (39, 13, 6, '0', '2023-05-29 01:54:01', '2023-05-29 01:54:01', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (40, 14, 1, '0', '2023-06-02 17:00:07', '2023-06-02 17:00:07', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (41, 14, 5, '0', '2023-06-02 17:00:07', '2023-06-02 17:00:07', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (42, 14, 6, '0', '2023-06-02 17:00:07', '2023-06-02 17:00:07', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (43, 15, 1, '0', '2023-06-03 17:00:02', '2023-06-03 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (44, 15, 5, '0', '2023-06-03 17:00:02', '2023-06-03 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (45, 15, 6, '0', '2023-06-03 17:00:02', '2023-06-03 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (46, 16, 1, '0', '2023-06-09 17:00:02', '2023-06-09 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (47, 16, 5, '0', '2023-06-09 17:00:02', '2023-06-09 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (48, 16, 6, '0', '2023-06-09 17:00:02', '2023-06-09 17:00:02', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (49, 17, 1, '0', '2023-06-10 17:00:04', '2023-06-10 17:00:04', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (50, 17, 5, '0', '2023-06-10 17:00:04', '2023-06-10 17:00:04', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (51, 17, 6, '0', '2023-06-10 17:00:04', '2023-06-10 17:00:04', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (52, 18, 1, '0', '2023-06-16 17:00:03', '2023-06-16 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (53, 18, 5, '0', '2023-06-16 17:00:03', '2023-06-16 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (54, 18, 6, '0', '2023-06-16 17:00:03', '2023-06-16 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (55, 19, 1, '0', '2023-06-16 17:00:03', '2023-06-16 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (56, 19, 5, '0', '2023-06-16 17:00:03', '2023-06-16 17:00:03', NULL);
INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES (57, 19, 6, '0', '2023-06-16 17:00:03', '2023-06-16 17:00:03', NULL);
COMMIT;

-- ----------------------------
-- Table structure for notifications
-- ----------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ref_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `type` enum('HARVEST','TREATMENT','ARCHIVE') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of notifications
-- ----------------------------
BEGIN;
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (5, 135, 'Waktunya pengobatan ke- 1 di :Resort, Ciater, Subang', 'TREATMENT', '2023-02-20 00:00:01', '2023-02-20 00:00:01', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (6, 17, 'Arsip data lahan  :Resort, Ciater, Subang.', 'ARCHIVE', '2023-02-24 00:00:02', '2023-02-24 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (7, 15, 'Sudah waktunya panen di Resort, Ciater, Subang. dalam waktu 30 hari,data akan terarsip secara otomatis', 'HARVEST', '2023-03-04 00:00:01', '2023-03-04 00:00:01', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (8, 136, 'Waktunya pengobatan ke- 2 di :Resort, Ciater, Subang', 'TREATMENT', '2023-03-13 00:00:01', '2023-03-13 00:00:01', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (9, 17, 'Sudah waktunya panen di Resort, Ciater, Subang. dalam waktu 30 hari,data akan terarsip secara otomatis', 'HARVEST', '2023-03-26 00:00:01', '2023-03-26 00:00:01', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (10, 18, 'Arsip data lahan  :Resort, Ciater, Subang.', 'ARCHIVE', '2023-04-15 00:00:02', '2023-04-15 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (11, 25, 'Arsip data lahan  :Bukit Cinta, Ciater, Subang.', 'ARCHIVE', '2023-05-01 00:00:02', '2023-05-01 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (12, 26, 'Arsip data lahan  :Resort, Ciater, Subang.', 'ARCHIVE', '2023-05-19 00:00:02', '2023-05-19 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (13, 27, 'Sudah waktunya panen di Resort, Ciater, Subang. dalam waktu 30 hari,data akan terarsip secara otomatis', 'HARVEST', '2023-05-29 08:54:01', '2023-05-29 08:54:01', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (14, 183, 'Waktunya pengobatan ke- 3 di :BS, Lembang, Bandung Barat', 'TREATMENT', '2023-06-03 00:00:02', '2023-06-03 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (15, 177, 'Waktunya pengobatan ke- 5 di :BS, Lembang, Bandung Barat', 'TREATMENT', '2023-06-04 00:00:02', '2023-06-04 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (16, 184, 'Waktunya pengobatan ke- 4 di :BS, Lembang, Bandung Barat', 'TREATMENT', '2023-06-10 00:00:02', '2023-06-10 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (17, 178, 'Waktunya pengobatan ke- 6 di :BS, Lembang, Bandung Barat', 'TREATMENT', '2023-06-11 00:00:02', '2023-06-11 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (18, 185, 'Waktunya pengobatan ke- 5 di :BS, Lembang, Bandung Barat', 'TREATMENT', '2023-06-17 00:00:02', '2023-06-17 00:00:02', NULL);
INSERT INTO `notifications` (`id`, `ref_id`, `message`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES (19, 28, 'Arsip data lahan  :BS, Lembang, Bandung Barat.', 'ARCHIVE', '2023-06-17 00:00:03', '2023-06-17 00:00:03', NULL);
COMMIT;

-- ----------------------------
-- Table structure for password_resets
-- ----------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of password_resets
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for permissions
-- ----------------------------
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `alias` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `is_dev` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of permissions
-- ----------------------------
BEGIN;
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (3, 'role-management.index', 'web', '2022-12-05 09:56:14', '2023-01-05 11:59:55', 'Halaman Role', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (4, 'role-management.list-menu.index', 'web', '2022-12-06 07:05:05', '2023-01-05 11:56:28', 'Halaman Menu', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (5, 'role-management.list-menu.get-all', 'web', '2022-12-06 07:05:05', '2023-01-05 11:59:46', 'Fungsi Ambil Data', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (6, 'role-management.list-role.index', 'web', '2022-12-06 08:39:56', '2023-01-05 12:00:59', 'Halaman Role', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (8, 'role-management.list-permissions.index', 'web', '2022-12-08 07:34:59', '2023-01-05 11:59:11', 'Halaman Permission', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (9, 'role-management.list-permissions.get-all', 'web', '2022-12-08 07:34:59', '2023-01-05 11:59:32', 'Fungsi Ambil Data', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (10, 'role-management.list-permissions.update-permission', 'web', '2022-12-08 07:34:59', '2023-01-05 11:59:21', 'Fungsi Update', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (11, 'role-management.list-permissions.sync-permission', 'web', '2022-12-08 08:29:56', '2023-01-05 11:58:37', 'Fungsi Update - Sync Permission', NULL, 1);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (12, 'role-management.list-permissions.edit-permission', 'web', '2022-12-08 08:29:56', '2023-01-05 11:58:44', 'Halaman Edit', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (13, 'role-management.list-permissions.store-permission', 'web', '2022-12-08 08:29:56', '2023-01-05 11:59:01', 'Fungsi Tambah', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (16, 'role-management.list-menu.store-menu', 'web', '2022-12-09 09:45:53', '2023-01-05 11:58:53', 'Fungsi Tambah', NULL, 1);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (17, 'role-management.list-permissions.delete-permission', 'web', '2022-12-09 09:45:53', '2023-01-05 11:58:08', 'Fungsi Delete', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (18, 'role-management.access-rights.index', 'web', '2022-12-12 08:25:15', '2023-01-05 11:56:09', 'Halaman Hak Akses', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (19, 'role-management.list-menu.delete-menu', 'web', '2022-12-12 10:10:48', '2023-01-05 11:58:00', 'Fungsi Delete', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (20, 'role-management.list-menu.mapping-permission', 'web', '2022-12-12 10:10:48', '2023-01-05 12:00:12', 'Halaman Modal Mapping Permission', NULL, 1);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (21, 'role-management.list-menu.mapping-permission-update', 'web', '2022-12-12 10:10:48', '2023-01-05 12:00:03', 'Fungsi Update - Mapping Permission', NULL, 1);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (25, 'role-management.access-rights.update', 'web', '2022-12-25 10:55:18', '2023-01-05 11:56:19', 'Fungsi Update', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (27, 'master.list-users.index', 'web', '2022-12-25 10:55:18', '2023-01-05 11:56:52', 'Halaman Pengguna', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (28, 'master.list-users.get-all', 'web', '2022-12-25 10:55:18', '2023-01-05 11:57:03', 'Fungsi Ambil Data', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (29, 'master.list-users.store', 'web', '2022-12-25 10:55:18', '2023-01-05 11:57:10', 'Fungsi Tambah', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (30, 'master.list-users.edit', 'web', '2022-12-25 10:55:18', '2023-01-05 11:57:21', 'Halaman Edit', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (31, 'master.list-users.update', 'web', '2022-12-25 10:55:18', '2023-01-05 11:57:29', 'Fungsi Update', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (32, 'master.list-users.delete', 'web', '2022-12-25 10:55:18', '2023-01-05 11:57:36', 'Fungsi Delete', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (53, 'dashboard.index', 'web', '2022-12-30 11:32:20', '2023-01-05 12:00:44', 'Halaman Dashboard', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (54, 'role-management.list-menu.edit-menu', 'web', '2022-12-30 11:42:05', '2023-01-05 12:00:27', 'Halaman Edit', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (55, 'role-management.list-menu.update-menu', 'web', '2022-12-30 11:42:05', '2023-01-05 12:00:34', 'Fungsi Update', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (62, 'profile.index', 'web', '2023-01-01 02:18:05', '2023-01-05 12:02:03', 'Halaman Profil', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (88, 'profile.update', 'web', '2023-01-01 02:22:00', '2023-01-05 12:06:58', 'Fungsi Update Profil', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (89, 'profile.security', 'web', '2023-01-01 02:22:00', '2023-01-05 12:07:12', 'Halaman Security Profil', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (90, 'profile.update-password', 'web', '2023-01-01 02:22:00', '2023-01-05 12:07:24', 'Fungsi Update Password', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (91, 'role-management.list-role.store', 'web', '2023-01-02 02:52:44', '2023-01-05 12:07:33', 'Fungsi Tambah', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (92, 'role-management.list-role.edit', 'web', '2023-01-02 02:52:44', '2023-01-05 12:07:40', 'Halaman Edit', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (93, 'role-management.list-role.destroy', 'web', '2023-01-02 02:52:44', '2023-01-05 12:07:50', 'Fungsi Hapus', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (94, 'role-management.list-role.update', 'web', '2023-01-02 02:52:44', '2023-01-05 12:07:58', 'Fungsi Update', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (95, 'role-management.list-role.user-data', 'web', '2023-01-02 02:52:44', '2023-01-05 12:08:28', 'Fungsi Ambil Data Pengguna Berdasarkan Role', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (128, 'dashboard.getData', 'web', '2023-01-09 16:38:53', '2023-01-15 00:24:55', 'Fungsi Ambil Data', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (129, 'notification.readAll', 'web', '2023-01-09 16:38:53', '2023-01-09 16:40:30', 'Fungsi Read Notifikasi', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (130, 'notification.readOne', 'web', '2023-01-09 16:38:53', '2023-01-09 16:40:46', 'Fungsi Baca 1 Notifikasi', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (131, 'role-management.list-menu.sort-menu', 'web', '2023-01-09 16:38:53', '2023-01-09 16:41:14', 'Fungsi Sorting Menu', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (132, 'master.list-users.resetPassword', 'web', '2023-01-09 16:38:53', '2023-01-09 16:44:47', 'Halaman Ubah Password', NULL, NULL);
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`, `alias`, `type`, `is_dev`) VALUES (133, 'master.list-users.upddatePassword', 'web', '2023-01-09 16:38:53', '2023-01-09 16:44:58', 'Fungsi Ubah Password', NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for personal_access_tokens
-- ----------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `abilities` text NOT NULL,
  `last_used_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of personal_access_tokens
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for role_has_permissions
-- ----------------------------
DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE `role_has_permissions` (
  `permission_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  KEY `permission_id` (`permission_id`,`role_id`) USING BTREE,
  KEY `role_id` (`role_id`) USING BTREE,
  CONSTRAINT `role_has_permissions_ibfk_1` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_has_permissions_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of role_has_permissions
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of roles
-- ----------------------------
BEGIN;
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (4, 'Developer', 'web', '2022-12-05 09:59:08', '2022-12-05 09:59:08');
COMMIT;

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT NULL,
  `profile` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of users
-- ----------------------------
BEGIN;
INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `is_active`, `profile`, `created_at`, `updated_at`) VALUES (1, 'Willy', 'willy@alizwell.id', '$2y$10$8ki25XUhz20ujk3/ZiT3/uK.YISY1aH/IVqmXa4CdkmoiZ6C.KxQy', NULL, 1, '1675990399c4ca4238a0b923820dcc509a6f75849b.jpeg', '2022-12-02 02:22:24', '2023-06-22 16:03:28');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
