-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2023 at 07:57 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` char(36) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` smallint(5) UNSIGNED NOT NULL,
  `cookie_id` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `cart_id`, `user_id`, `product_id`, `quantity`, `cookie_id`, `created_at`, `updated_at`) VALUES
(31, 'e3a80700-3f52-4e23-bb35-447bbd9d08b1', NULL, 6, 4, 'c2889ff8-9333-4713-a6ff-f873b2851f47', '2023-07-10 19:00:05', '2023-07-10 19:00:34');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `description`, `status`, `parent_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(32, 'shoes', 'category/1689056721_image_shoes.jpg', 'shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoesshoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes    shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes  shoes', 'active', NULL, NULL, '2023-07-11 03:25:21', '2023-07-11 03:25:21'),
(34, 'mobiles', 'category/1689056865_image_mobiles.jpg', 'mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles mobiles', 'active', NULL, NULL, '2023-07-11 03:27:45', '2023-07-11 03:27:45'),
(35, 'tech', 'category/1689056908_image_tech.jpg', 'tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tectech tech tech tech tech tech tech tech tech h tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech tech', 'active', NULL, NULL, '2023-07-11 03:28:28', '2023-07-11 03:28:28'),
(37, 'clothes', 'category/1689057045_image_clothes.jpg', 'clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes clothes', 'active', NULL, NULL, '2023-07-11 03:30:45', '2023-07-11 03:30:45');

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
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `images` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `product_id`, `images`, `created_at`, `updated_at`) VALUES
(50, 38, 'product/1680555170_image_velit1.jpg', '2023-04-03 17:52:50', '2023-04-03 17:52:50'),
(51, 38, 'product/1680555170_image_velit2.jpg', '2023-04-03 17:52:50', '2023-04-03 17:52:50'),
(52, 38, 'product/1680555170_image_velit3.jpg', '2023-04-03 17:52:50', '2023-04-03 17:52:50'),
(53, 38, 'product/1680555170_image_velit4.jpg', '2023-04-03 17:52:50', '2023-04-03 17:52:50'),
(55, 99, 'product/1689048975_image_Tamara ffffff1.png', '2023-07-11 01:16:15', '2023-07-11 01:16:15'),
(56, 99, 'product/1689048975_image_Tamara ffffff2.png', '2023-07-11 01:16:15', '2023-07-11 01:16:15'),
(57, 99, 'product/1689048975_image_Tamara ffffff3.png', '2023-07-11 01:16:15', '2023-07-11 01:16:15'),
(61, 101, 'product/1689056491_image_itache1.png', '2023-07-11 03:21:31', '2023-07-11 03:21:31'),
(62, 101, 'product/1689056491_image_itache2.png', '2023-07-11 03:21:31', '2023-07-11 03:21:31'),
(63, 101, 'product/1689056491_image_itache3.png', '2023-07-11 03:21:31', '2023-07-11 03:21:31'),
(64, 102, 'product/1689057216_image_White Shoes1.jpg', '2023-07-11 03:33:36', '2023-07-11 03:33:36'),
(65, 102, 'product/1689057216_image_White Shoes2.jpg', '2023-07-11 03:33:36', '2023-07-11 03:33:36'),
(66, 103, 'product/1689057389_image_black shoes1.jpg', '2023-07-11 03:36:29', '2023-07-11 03:36:29'),
(67, 103, 'product/1689057389_image_black shoes2.jpg', '2023-07-11 03:36:29', '2023-07-11 03:36:29'),
(68, 103, 'product/1689057389_image_black shoes3.jpg', '2023-07-11 03:36:29', '2023-07-11 03:36:29'),
(69, 104, 'product/1689057477_image_blue shoes1.jpg', '2023-07-11 03:37:57', '2023-07-11 03:37:57'),
(70, 104, 'product/1689057477_image_blue shoes2.jpg', '2023-07-11 03:37:57', '2023-07-11 03:37:57'),
(71, 104, 'product/1689057477_image_blue shoes3.jpg', '2023-07-11 03:37:57', '2023-07-11 03:37:57'),
(72, 104, 'product/1689057477_image_blue shoes4.jpg', '2023-07-11 03:37:57', '2023-07-11 03:37:57'),
(73, 104, 'product/1689057477_image_blue shoes5.jpg', '2023-07-11 03:37:57', '2023-07-11 03:37:57'),
(74, 105, 'product/1689057758_image_Mobile white1.jpg', '2023-07-11 03:42:38', '2023-07-11 03:42:38'),
(75, 105, 'product/1689057758_image_Mobile white2.jpg', '2023-07-11 03:42:38', '2023-07-11 03:42:38'),
(76, 105, 'product/1689057758_image_Mobile white3.jpg', '2023-07-11 03:42:38', '2023-07-11 03:42:38'),
(77, 106, 'product/1689057855_image_Mobile Black1.jpg', '2023-07-11 03:44:15', '2023-07-11 03:44:15'),
(78, 107, 'product/1689057957_image_Clothes Pink1.jpg', '2023-07-11 03:45:57', '2023-07-11 03:45:57'),
(79, 108, 'product/1689058042_image_Clothis Black1.jpg', '2023-07-11 03:47:22', '2023-07-11 03:47:22'),
(80, 109, 'product/1689058142_image_Laptop Black1.jpg', '2023-07-11 03:49:02', '2023-07-11 03:49:02'),
(81, 110, 'product/1689058220_image_headphone white1.jpg', '2023-07-11 03:50:20', '2023-07-11 03:50:20');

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
(5, '2023_03_30_214034_create_stores_table', 1),
(6, '2023_03_30_214301_create_categories_table', 1),
(7, '2023_03_30_214659_create_products_table', 1),
(8, '2023_03_30_220537_create_galleries_table', 1),
(9, '2023_03_30_220752_create_carts_table', 1),
(16, '2023_03_30_221018_create_orders_table', 2),
(17, '2023_03_30_221110_create_order_items_table', 2),
(18, '2023_03_30_221457_create_order_addresses_table', 2),
(19, '2023_04_27_161325_create_wishlists_table', 3),
(20, '2023_06_04_090942_create_support_tickets_table', 4),
(21, '2023_06_04_115241_create_support_ticket_messages_table', 5),
(24, '2023_07_08_142350_create_roles_table', 6),
(25, '2023_07_08_142357_create_role_abilities_table', 6),
(26, '2023_07_08_142404_create_role_user_table', 6),
(27, '2023_07_10_152221_create_product_ratings_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `store_id` bigint(20) DEFAULT NULL,
  `billing_firstname` varchar(255) NOT NULL,
  `billing_lastname` varchar(255) NOT NULL,
  `billing_email` varchar(255) NOT NULL,
  `billing_phone` varchar(255) NOT NULL,
  `billing_address` varchar(255) NOT NULL,
  `billing_city` varchar(255) NOT NULL,
  `billing_postalcode` varchar(255) NOT NULL,
  `billing_country` char(2) NOT NULL,
  `shipping_firstname` varchar(255) DEFAULT NULL,
  `shipping_lastname` varchar(255) DEFAULT NULL,
  `shipping_email` varchar(255) DEFAULT NULL,
  `shipping_phone` varchar(255) DEFAULT NULL,
  `shipping_address` varchar(255) DEFAULT NULL,
  `shipping_city` varchar(255) DEFAULT NULL,
  `shipping_postalcode` varchar(255) DEFAULT NULL,
  `shipping_country` char(2) DEFAULT NULL,
  `tax` double(8,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `discount` double(8,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `total` double(8,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `status` enum('Completed','Failed','Delivering','Processing','Pending') NOT NULL,
  `payment_status` enum('pending','paid','failed') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `number`, `user_id`, `store_id`, `billing_firstname`, `billing_lastname`, `billing_email`, `billing_phone`, `billing_address`, `billing_city`, `billing_postalcode`, `billing_country`, `shipping_firstname`, `shipping_lastname`, `shipping_email`, `shipping_phone`, `shipping_address`, `shipping_city`, `shipping_postalcode`, `shipping_country`, `tax`, `discount`, `total`, `status`, `payment_status`, `created_at`, `updated_at`) VALUES
(34, '202300001', 13, 1, 'Aquila', 'Black', 'qosaguris@mailinator.com', '+1 (486) 603-6076', 'Consequatur ut ut la', 'Labore tempor ea rat', 'Aperiam nihil qui ei', 'TC', 'Berk', 'Shaw', 'sige@mailinator.com', '+1 (344) 369-4666', 'Molestiae cillum har', 'Asperiores earum eum', 'Autem eligendi corru', 'LS', 0.00, 0.00, 980.00, 'Completed', 'pending', '2023-07-11 04:44:30', '2023-07-11 04:44:30'),
(35, '202300002', 13, 1, 'yahya', 'alqanoo', 'yalqano@smail.ucas.edu.ps', '0592770300', 'gaza', 'gaza-north', 'fdbdfbg', 'PS', 'yahya', 'alqanoo', 'yalqano@smail.ucas.edu.ps', '0592770300', 'gaza', 'gaza-north', 'Voluptatibus at dict', 'PS', 0.00, 0.00, 30.00, 'Completed', 'pending', '2023-07-11 04:47:37', '2023-07-11 04:47:37'),
(36, '202300003', 13, NULL, 'Sharon Hicks', 'Sharon Hicks', 'E1gyhywyti@mailinator.com', '0592770300', 'yabhABD', 'Gaza', '953', 'ER', 'Sharon Hicks', 'Sharon Hicks', 'E1gyhywyti@mailinator.com', '0592205023', 'DFHMNFGHM', 'gAZA', '951', 'IS', 0.00, 0.00, 160.00, 'Completed', 'pending', '2023-07-11 06:00:50', '2023-07-11 06:00:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_addresses`
--

CREATE TABLE `order_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('billing','shipping') NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) NOT NULL,
  `street_address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` char(2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` smallint(5) UNSIGNED NOT NULL,
  `price` double(8,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`) VALUES
(1, 1, 2, 'Tamara Frank', 5, 1000.00),
(2, 1, 7, 'ea', 1, 284.00),
(3, 32, 6, 'enim', 1, 278.00),
(4, 33, 1, 'Madrid', 5, 1000.00),
(5, 34, 104, 'blue shoes', 5, 150.00),
(6, 34, 109, 'laptop black', 5, 40.00),
(7, 34, 103, 'black shoes', 1, 30.00),
(8, 35, 103, 'black shoes', 1, 30.00),
(9, 36, 104, 'blue shoes', 1, 150.00),
(10, 36, 108, 'Clothis Black', 1, 10.00);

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` double(8,2) NOT NULL DEFAULT 0.00,
  `previous_price` double DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('Published','Scheduled','Inactive') NOT NULL DEFAULT 'Published',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `store_id`, `name`, `description`, `image`, `price`, `previous_price`, `quantity`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(102, 32, 1, 'White Shoes', 'White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes White Shoes', 'product/1689057215_image_White Shoes.jpg', 100.00, 150, 10, 'Inactive', NULL, '2023-07-11 03:33:35', '2023-07-11 05:11:46'),
(103, 32, 1, 'black shoes', 'black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes black shoes', 'product/1689057389_image_black shoes.jpg', 30.00, 50, 10, 'Scheduled', NULL, '2023-07-11 03:36:29', '2023-07-11 05:12:45'),
(104, 32, 2, 'blue shoes', 'blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes blue shoes', 'product/1689057477_image_blue shoes.jpg', 150.00, 50, 10, 'Published', NULL, '2023-07-11 03:37:57', '2023-07-11 03:37:57'),
(105, 34, 1, 'mobile white', 'Mobile white Mobile white Mobile white Mobile white Mobile white Mobile white Mobile white Mobile white Mobile white Mobile white Mobile white', 'product/1689057758_image_Mobile white.jpg', 140.00, 300, 10, 'Published', NULL, '2023-07-11 03:42:38', '2023-07-11 03:42:38'),
(106, 34, 2, 'Mobile Black', 'Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black Mobile Black', 'product/1689057855_image_Mobile Black.jpg', 20.00, 1200, 10, 'Published', NULL, '2023-07-11 03:44:15', '2023-07-11 03:44:15'),
(107, 37, 1, 'Clothes Pink', 'Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink Clothes Pink', 'product/1689057957_image_Clothes Pink.jpg', 15.00, 70, 10, 'Published', NULL, '2023-07-11 03:45:57', '2023-07-11 03:45:57'),
(108, 37, 1, 'Clothis Black', 'Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black Clothis Black', 'product/1689058042_image_Clothis Black.jpg', 10.00, 40, 10, 'Published', NULL, '2023-07-11 03:47:22', '2023-07-11 03:47:22'),
(109, 35, 1, 'laptop black', 'Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black Laptop Black', 'product/1689058141_image_Laptop Black.jpg', 40.00, 1000, 10, 'Published', NULL, '2023-07-11 03:49:01', '2023-07-11 03:49:01'),
(110, 35, 1, 'headphone white', 'headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white headphone white', 'product/1689058220_image_headphone white.jpg', 5.00, 100, 10, 'Published', NULL, '2023-07-11 03:50:20', '2023-07-11 03:50:20');

-- --------------------------------------------------------

--
-- Table structure for table `product_ratings`
--

CREATE TABLE `product_ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `message` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_ratings`
--

INSERT INTO `product_ratings` (`id`, `user_id`, `product_id`, `rating`, `message`, `created_at`, `updated_at`) VALUES
(6, 13, 103, 5, 'yabhjbsdnzsv', '2023-07-11 05:59:28', '2023-07-11 05:59:28');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'seller', '2023-07-08 11:37:07', '2023-07-11 02:11:57'),
(3, 'Admin', '2023-07-08 12:10:51', '2023-07-08 12:10:51');

-- --------------------------------------------------------

--
-- Table structure for table `role_abilities`
--

CREATE TABLE `role_abilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `ability` varchar(191) NOT NULL,
  `type` enum('allow','deny','inherit') NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_abilities`
--

INSERT INTO `role_abilities` (`id`, `role_id`, `ability`, `type`) VALUES
(1, 1, 'categories.index', 'allow'),
(2, 1, 'categories.view', 'allow'),
(3, 1, 'categories.create', 'allow'),
(4, 1, 'categories.update', 'allow'),
(5, 1, 'categories.delete', 'deny'),
(6, 1, 'products.index', 'allow'),
(7, 1, 'products.view', 'allow'),
(8, 1, 'products.create', 'deny'),
(9, 1, 'products.update', 'deny'),
(10, 1, 'products.delete', 'deny'),
(11, 2, 'categories.index', 'allow'),
(12, 2, 'categories.view', 'allow'),
(13, 2, 'categories.create', 'allow'),
(14, 2, 'categories.update', 'deny'),
(15, 2, 'categories.delete', 'allow'),
(16, 2, 'products.index', 'allow'),
(17, 2, 'products.view', 'allow'),
(18, 2, 'products.create', 'allow'),
(19, 2, 'products.update', 'allow'),
(20, 2, 'products.delete', 'allow'),
(21, 3, 'categories.index', 'allow'),
(22, 3, 'categories.view', 'allow'),
(23, 3, 'categories.create', 'allow'),
(24, 3, 'categories.update', 'allow'),
(25, 3, 'categories.delete', 'allow'),
(26, 3, 'products.index', 'allow'),
(27, 3, 'products.view', 'allow'),
(28, 3, 'products.create', 'allow'),
(29, 3, 'products.update', 'allow'),
(30, 3, 'products.delete', 'allow'),
(31, 3, 'orders.index', 'allow'),
(32, 3, 'orders.view', 'allow'),
(33, 3, 'orders.create', 'allow'),
(34, 3, 'orders.update', 'allow'),
(35, 3, 'orders.delete', 'allow'),
(36, 3, 'customers.index', 'allow'),
(37, 3, 'customers.view', 'allow'),
(38, 3, 'customers.create', 'allow'),
(39, 3, 'customers.update', 'allow'),
(40, 3, 'customers.delete', 'allow'),
(41, 3, 'sellers.index', 'allow'),
(42, 3, 'sellers.view', 'allow'),
(43, 3, 'sellers.create', 'allow'),
(44, 3, 'sellers.update', 'allow'),
(45, 3, 'sellers.delete', 'allow'),
(46, 3, 'tickets.index', 'allow'),
(47, 3, 'tickets.view', 'allow'),
(48, 3, 'tickets.create', 'allow'),
(49, 3, 'tickets.update', 'allow'),
(50, 3, 'tickets.delete', 'allow'),
(51, 3, 'roles.index', 'allow'),
(52, 3, 'roles.view', 'allow'),
(53, 3, 'roles.create', 'allow'),
(54, 3, 'roles.update', 'allow'),
(55, 3, 'roles.delete', 'allow'),
(56, 4, 'categories.index', 'deny'),
(57, 4, 'categories.view', 'allow'),
(58, 4, 'categories.create', 'allow'),
(59, 4, 'categories.update', 'allow'),
(60, 4, 'categories.delete', 'allow'),
(61, 4, 'products.index', 'deny'),
(62, 4, 'products.view', 'allow'),
(63, 4, 'products.create', 'allow'),
(64, 4, 'products.update', 'deny'),
(65, 4, 'products.delete', 'deny'),
(66, 4, 'orders.index', 'deny'),
(67, 4, 'orders.view', 'deny'),
(68, 4, 'orders.create', 'allow'),
(69, 4, 'orders.update', 'deny'),
(70, 4, 'orders.delete', 'deny'),
(71, 4, 'customers.index', 'deny'),
(72, 4, 'customers.view', 'deny'),
(73, 4, 'customers.create', 'allow'),
(74, 4, 'customers.update', 'deny'),
(75, 4, 'customers.delete', 'allow'),
(76, 4, 'sellers.index', 'deny'),
(77, 4, 'sellers.view', 'deny'),
(78, 4, 'sellers.create', 'allow'),
(79, 4, 'sellers.update', 'deny'),
(80, 4, 'sellers.delete', 'allow'),
(81, 4, 'tickets.index', 'allow'),
(82, 4, 'tickets.view', 'deny'),
(83, 4, 'tickets.create', 'deny'),
(84, 4, 'tickets.update', 'deny'),
(85, 4, 'tickets.delete', 'deny'),
(86, 4, 'roles.index', 'allow'),
(87, 4, 'roles.view', 'deny'),
(88, 4, 'roles.create', 'deny'),
(89, 4, 'roles.update', 'deny'),
(90, 4, 'roles.delete', 'allow'),
(91, 1, 'orders.index', 'allow'),
(92, 1, 'orders.view', 'allow'),
(93, 1, 'orders.create', 'deny'),
(94, 1, 'orders.update', 'deny'),
(95, 1, 'orders.delete', 'deny'),
(96, 1, 'customers.index', 'allow'),
(97, 1, 'customers.view', 'allow'),
(98, 1, 'customers.create', 'allow'),
(99, 1, 'customers.update', 'allow'),
(100, 1, 'customers.delete', 'allow'),
(101, 1, 'sellers.index', 'allow'),
(102, 1, 'sellers.view', 'allow'),
(103, 1, 'sellers.create', 'deny'),
(104, 1, 'sellers.update', 'deny'),
(105, 1, 'sellers.delete', 'deny'),
(106, 1, 'tickets.index', 'deny'),
(107, 1, 'tickets.view', 'deny'),
(108, 1, 'tickets.create', 'deny'),
(109, 1, 'tickets.update', 'deny'),
(110, 1, 'tickets.delete', 'deny'),
(111, 1, 'roles.index', 'deny'),
(112, 1, 'roles.view', 'deny'),
(113, 1, 'roles.create', 'deny'),
(114, 1, 'roles.update', 'deny'),
(115, 1, 'roles.delete', 'deny');

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `authorizable_type` varchar(191) NOT NULL,
  `authorizable_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`authorizable_type`, `authorizable_id`, `role_id`) VALUES
('App\\Models\\User', 14, 3),
('App\\Models\\User', 20, 1),
('App\\Models\\User', 21, 1);

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `logo_image` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `user_id` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `name`, `description`, `logo_image`, `cover_image`, `status`, `user_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Mart Morning ', 'Read madraid the best team in the world', 'https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f6e190f4c.png', 'https://6valley.6amtech.com/storage/app/public/shop/banner/2022-04-23-62640f74f2bde.png', 'active', 20, NULL, NULL, NULL),
(2, 'Deluxe Online\r\n', 'Deluxe Online\r\nDeluxe Online\r\nDeluxe Online\r\nDeluxe Online\r\n', 'https://6valley.6amtech.com/storage/app/public/shop/2022-04-21-6260f790349f7.png', 'https://6valley.6amtech.com/storage/app/public/shop/banner/2022-04-23-62640fd8794c3.png', 'active', 21, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` enum('Info Inquiry','Complaint','Partner request','Website Problem') NOT NULL DEFAULT 'Info Inquiry',
  `priority` enum('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Low',
  `description` text NOT NULL,
  `status` enum('open','close') NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_ticket_messages`
--

CREATE TABLE `support_ticket_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `support_ticket_id` bigint(20) UNSIGNED DEFAULT NULL,
  `message` text NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_ticket_messages`
--

INSERT INTO `support_ticket_messages` (`id`, `support_ticket_id`, `message`, `user_id`, `created_at`, `updated_at`) VALUES
(31, 8, 'قققققس ق ساس ا ءفا', 14, '2023-07-11 01:55:25', '2023-07-11 01:55:25'),
(26, 5, 'Ullamco quod tempor', 15, '2023-06-05 08:33:30', '2023-06-05 08:33:30'),
(27, 6, 'Ipsum ea sit maiore', 15, '2023-06-05 08:35:50', '2023-06-05 08:35:50'),
(28, 5, 'Voluptatem Voluptat', 15, '2023-06-05 08:36:04', '2023-06-05 08:36:04'),
(29, 7, 'Eos animi consequa', 14, '2023-06-05 13:43:15', '2023-06-05 13:43:15'),
(30, 7, 'ttttttttttttttttt', 14, '2023-07-08 12:54:16', '2023-07-08 12:54:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `image` varchar(50) DEFAULT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `type` enum('user','seller','admin') NOT NULL DEFAULT 'user',
  `last_active_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `image`, `phone`, `email`, `email_verified_at`, `password`, `remember_token`, `type`, `last_active_at`, `created_at`, `updated_at`) VALUES
(13, 'Sharon Hicks', 'Sharon', 'Hicks', 'users/1684941320_image_Ainsleyqq Farrellqqrr.jpg', '2010201020', 'E1gyhywyti@mailinator.com', NULL, '$2y$10$IjO8rp6kDu.ZuQ2jG33i8eqmCJ4z7S71Kah4bIUPBd76Ri8wJeNEO', NULL, 'user', '2023-07-11 05:30:15', '2023-06-03 15:24:05', '2023-07-11 05:30:15'),
(14, 'Yahya ALQanoo', 'Yahya', 'ALQanoo', 'users/1684941320_image_Ainsleyqq Farrellqqrr.jpg', '0592770300', 'E2test@example.com', NULL, '$2y$10$rsNL4KTky7RnQj9ww8lmpuDIrPMTzxd8tBiXTn5H/2vlGz3ivGXG6', NULL, 'admin', '2023-07-11 06:02:50', '2023-06-04 14:56:21', '2023-07-11 06:02:50'),
(20, 'yahyatt alqanoott', 'yahyatt', 'alqanoott', 'user/1689034211imageyahyatt alqanoott.png', '0592770300', 'henuke@mailinator.com', NULL, '$2y$10$8H8XmoG9yBjE/xgHuF/0DuXBXGuIkgL5boVP6Y38HBVdeFyl66XiS', NULL, 'seller', NULL, '2023-07-10 21:10:11', '2023-07-10 21:10:11'),
(21, 'yahya alqanoo', 'yahya', 'alqanoo', 'user/1689034335imageyahya alqanoo.png', '0592770300', 'henukwwe@mailinator.com', NULL, '$2y$10$c23XUx3uCDp6ah34HwDSnu17C7O2uovL5VmNru5yMslMC8FLzP866', NULL, 'seller', '2023-07-11 04:53:36', '2023-07-10 21:12:15', '2023-07-11 04:53:36'),
(22, 'yahyas alqanoos', 'yahyas', 'alqanoos', 'users/1684941320_image_Ainsleyqq Farrellqqrr.jpg', '0592770300', 'henukae@mailinator.com', NULL, '$2y$10$OiEUU6l9D.mFr3EIj6KoleHRiMp1FMlAfoeKyj2PQbu0CUe6RWJIK', NULL, 'user', '2023-07-11 02:01:20', '2023-07-11 02:01:20', '2023-07-11 02:01:20');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `product_id`, `user_id`, `created_at`, `updated_at`) VALUES
(26, 104, 13, '2023-07-11 04:41:51', '2023-07-11 04:41:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carts_cart_id_product_id_unique` (`cart_id`,`product_id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `galleries_product_id_foreign` (`product_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_number_unique` (`number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_addresses_order_id_foreign` (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_items_order_id_product_id_unique` (`order_id`,`product_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_store_id_foreign` (`store_id`);

--
-- Indexes for table `product_ratings`
--
ALTER TABLE `product_ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_ratings_user_id_foreign` (`user_id`),
  ADD KEY `product_ratings_product_id_foreign` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_abilities`
--
ALTER TABLE `role_abilities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_abilities_role_id_ability_unique` (`role_id`,`ability`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`authorizable_id`,`authorizable_type`,`role_id`),
  ADD KEY `role_user_authorizable_type_authorizable_id_index` (`authorizable_type`,`authorizable_id`),
  ADD KEY `role_user_role_id_foreign` (`role_id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_tickets_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_ticket_messages_support_ticket_id_foreign` (`support_ticket_id`),
  ADD KEY `support_ticket_messages_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`),
  ADD KEY `wishlists_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `order_addresses`
--
ALTER TABLE `order_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `product_ratings`
--
ALTER TABLE `product_ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `role_abilities`
--
ALTER TABLE `role_abilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
