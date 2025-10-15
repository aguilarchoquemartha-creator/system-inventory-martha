-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-10-2025 a las 19:31:07
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `venv_pcshop`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `audits`
--

CREATE TABLE `audits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `table_name` varchar(255) NOT NULL,
  `record_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `method` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `audits`
--

INSERT INTO `audits` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `url`, `method`, `description`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'logout', 'users', 1, NULL, '{\"logout_successful\":true}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, '2025-10-15 04:23:16', '2025-10-15 04:23:16'),
(2, 1, 'update', 'users', 1, '{\"remember_token\":\"J6qbNlQtlTHaU2hAyjWxDJ9cGIFG4z4vWZ4CDeqOzi4qCrqmkliUPHDnA25B\"}', '{\"remember_token\":\"GovlVPTQkptStlAOfsFeQBZfplGYhFh8x5Fp9chIgYXCPiOMXTDbUC4FRKst\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/logout', 'POST', NULL, NULL, NULL, '2025-10-15 04:23:16', '2025-10-15 04:23:16'),
(3, 1, 'update', 'users', 1, '{\"remember_token\":\"J6qbNlQtlTHaU2hAyjWxDJ9cGIFG4z4vWZ4CDeqOzi4qCrqmkliUPHDnA25B\"}', '{\"remember_token\":\"8u408d54927t6gkMYwBuVcs7e4Np6HqZBceW7AdmHhwk0QCXVNKOa7ajDyK9\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/logout', 'POST', NULL, NULL, NULL, '2025-10-15 04:46:02', '2025-10-15 04:46:02'),
(4, 1, 'update', 'users', 1, '{\"remember_token\":\"J6qbNlQtlTHaU2hAyjWxDJ9cGIFG4z4vWZ4CDeqOzi4qCrqmkliUPHDnA25B\"}', '{\"remember_token\":\"uMkNBRJ6bvquHOP39fIw06uDqoLV7cv4Ahqu2diVT3ZBDDz1MPwtMvJSvXmd\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/logout', 'POST', NULL, NULL, NULL, '2025-10-15 04:52:23', '2025-10-15 04:52:23'),
(5, 2, 'update', 'users', 2, '{\"remember_token\":null}', '{\"remember_token\":\"derrB6YgXZlKcelGFvL1KS4UbqeDHCkligqphKtCvdxtHArfMZJfyB7TjktW\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/login', 'POST', NULL, NULL, NULL, '2025-10-15 04:52:50', '2025-10-15 04:52:50'),
(6, 1, 'update', 'users', 1, '{\"remember_token\":\"J6qbNlQtlTHaU2hAyjWxDJ9cGIFG4z4vWZ4CDeqOzi4qCrqmkliUPHDnA25B\"}', '{\"remember_token\":\"BJVSrIBVNCWOSYHOsH1htiCVdXWlUc9bSFWZeYBfq3IJWF47U73RG967et86\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/logout', 'POST', NULL, NULL, NULL, '2025-10-15 04:54:07', '2025-10-15 04:54:07'),
(7, 1, 'update', 'users', 1, '{\"remember_token\":\"J6qbNlQtlTHaU2hAyjWxDJ9cGIFG4z4vWZ4CDeqOzi4qCrqmkliUPHDnA25B\"}', '{\"remember_token\":\"Hl3Mmfyl6GflBfIzX7s1sEn8iTmn8x5Y0F4RAOS5sHFO56tYTmsGTyKPleMu\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/logout', 'POST', NULL, NULL, NULL, '2025-10-15 04:57:28', '2025-10-15 04:57:28'),
(8, 2, 'update', 'users', 2, '{\"remember_token\":null}', '{\"remember_token\":\"F53PZREB8zgzk6zelFJGGXD0bqjdjAMjDPQ3u5YfccP5N96VpcWawMc6NPj4\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/login', 'POST', NULL, NULL, NULL, '2025-10-15 04:57:58', '2025-10-15 04:57:58'),
(9, 2, 'update', 'users', 2, '{\"remember_token\":null}', '{\"remember_token\":\"TYuCHTD604wUJyoOgjqjtQvS7DTDVZgYMnmhH4IrxBAu535wEa0KlzQ0z4bc\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/login', 'POST', NULL, NULL, NULL, '2025-10-15 04:58:34', '2025-10-15 04:58:34'),
(10, 2, 'update', 'users', 2, '{\"remember_token\":null}', '{\"remember_token\":\"GmuC73u0MOQ1jUv3CeyTSOZSOVAzp0SRsnpZp33JuaWCfWv1UqsdnkG49pLh\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/login', 'POST', NULL, NULL, NULL, '2025-10-15 04:59:46', '2025-10-15 04:59:46'),
(11, 2, 'update', 'products', 2, '{\"stock\":138}', '{\"stock\":115}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/sales', 'POST', NULL, NULL, NULL, '2025-10-15 05:00:34', '2025-10-15 05:00:34'),
(12, 2, 'create', 'sales', 7, NULL, '{\"user_id\":2,\"customer_id\":\"2\",\"subtotal\":276,\"discount\":\"0\",\"tax\":0,\"total\":276,\"status\":\"completed\",\"notes\":null,\"created_by\":2,\"updated_at\":\"2025-10-15 01:00:34\",\"created_at\":\"2025-10-15 01:00:34\",\"id\":7}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/sales', 'POST', NULL, NULL, NULL, '2025-10-15 05:00:34', '2025-10-15 05:00:34'),
(13, 2, 'update', 'users', 2, '{\"remember_token\":\"GmuC73u0MOQ1jUv3CeyTSOZSOVAzp0SRsnpZp33JuaWCfWv1UqsdnkG49pLh\"}', '{\"remember_token\":\"7hDaNVFb4AsTeRjvgLytFS8YdyUXHdyglXRQyJCOEfAX04gaLVqAsW5fiWwF\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/logout', 'POST', NULL, NULL, NULL, '2025-10-15 05:11:14', '2025-10-15 05:11:14'),
(14, 1, 'create', 'suppliers', 2, NULL, '{\"name\":\"Salvietti\",\"contact_name\":\"Cayo Jesus\",\"phone\":\"566789\",\"email\":\"cayojesus123@gmail.com\",\"address\":\"Zona Yurac Yurac\",\"tax_id\":\"67899634\",\"notes\":null,\"active\":true,\"created_by\":1,\"updated_at\":\"2025-10-15 01:13:17\",\"created_at\":\"2025-10-15 01:13:17\",\"id\":2}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/suppliers', 'POST', NULL, NULL, NULL, '2025-10-15 05:13:17', '2025-10-15 05:13:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `active`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 'Snacks', NULL, 1, '2025-10-15 02:16:06', 1, '2025-10-15 02:16:06', NULL, NULL, NULL),
(2, 'Test Category', NULL, 1, '2025-10-15 03:01:53', NULL, '2025-10-15 03:01:53', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `credit_limit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `current_debt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `email`, `address`, `document`, `credit_limit`, `current_debt`, `active`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 'Juan Diaz Gonzales', '60303990', 'sillycatgoofy@gmail.com', 'Calle La Paz #12', '7488144', 0.00, 0.00, 1, '2025-10-15 00:56:08', NULL, '2025-10-15 00:56:08', NULL, NULL, NULL),
(2, 'Marco Aurelio Calle', '60303990', 'aracely245@gmail.com', NULL, '7488144', 10.00, 0.00, 1, '2025-10-15 01:44:37', NULL, '2025-10-15 01:44:37', NULL, NULL, NULL),
(3, 'Victor Manuel Puma', '60303990', 'sweetkilla51@gmail.com', NULL, '7488144', 1000.00, 0.00, 1, '2025-10-15 02:17:44', 1, '2025-10-15 02:17:44', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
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
-- Estructura de tabla para la tabla `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `business_tax_id` varchar(255) DEFAULT NULL,
  `business_address` text DEFAULT NULL,
  `business_phone` varchar(255) DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_tax_id` varchar(255) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `customer_phone` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `status` enum('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_10_13_000955_add_role_to_users_table', 2),
(6, '2025_10_13_004121_create_products_table', 3),
(7, '2025_10_13_004123_create_customers_table', 3),
(8, '2025_10_13_004124_create_sales_table', 3),
(9, '2025_10_13_004126_create_sale_details_table', 3),
(10, '2025_10_13_004127_create_purchases_table', 3),
(11, '2025_10_14_210304_create_categories_table', 4),
(12, '2025_10_14_210419_add_category_id_to_products_table', 4),
(13, '2025_10_14_210707_create_suppliers_table', 5),
(14, '2025_10_14_210742_add_supplier_id_to_purchases_table', 5),
(15, '2025_10_14_211801_create_invoices_table', 6),
(16, '2025_10_14_212919_create_payment_methods_table', 7),
(17, '2025_10_14_212920_create_payments_table', 7),
(18, '2025_10_14_214821_add_audit_fields_to_all_tables', 8),
(19, '2025_10_14_230757_create_payment_method_providers_table', 9),
(20, '2025_10_14_230802_create_units_table', 9),
(21, '2025_10_14_230807_add_payment_method_and_profit_to_purchases_table', 10),
(22, '2025_10_14_230908_add_unit_id_to_products_table', 10),
(23, '2025_10_14_234707_create_permissions_table', 11),
(24, '2025_10_14_234715_create_role_permissions_table', 11),
(25, '2025_10_14_234721_add_security_fields_to_users_table', 12),
(26, '2025_10_14_234729_create_password_resets_table', 12),
(27, '2025_10_15_000020_add_soft_deletes_to_users_table', 13),
(28, '2025_10_15_001157_create_audits_table', 14);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used_at` timestamp NULL DEFAULT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `attempts` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `reference_number` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','completed','failed') NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `payments`
--

INSERT INTO `payments` (`id`, `sale_id`, `invoice_id`, `payment_method_id`, `amount`, `payment_date`, `reference_number`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 1, 11.00, '2025-10-14', NULL, NULL, 'completed', '2025-10-15 01:43:33', '2025-10-15 01:43:33'),
(2, 5, NULL, 1, 11.00, '2025-10-14', NULL, NULL, 'completed', '2025-10-15 01:44:49', '2025-10-15 01:44:49'),
(3, 6, NULL, 1, 144.00, '2025-10-14', NULL, NULL, 'completed', '2025-10-15 02:20:16', '2025-10-15 02:20:16'),
(4, 7, NULL, 1, 276.00, '2025-10-15', NULL, NULL, 'completed', '2025-10-15 05:00:34', '2025-10-15 05:00:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('cash','card','transfer','qr','other') NOT NULL DEFAULT 'cash',
  `description` text DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `account_holder` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `qr_code_path` varchar(255) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `type`, `description`, `account_number`, `account_holder`, `bank_name`, `qr_code_path`, `instructions`, `active`, `sort_order`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 'Por Codigo QR', 'qr', 'Pagos por codigo QR', '12345566789', 'Martha Aguilar', 'BCP', 'qr-codes/O2B0rz0yG6qIX7GO9qFDPmhZjb6lcADkup1gn0Yx.png', NULL, 1, 5, '2025-10-15 01:41:46', NULL, '2025-10-15 01:41:46', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payment_method_providers`
--

CREATE TABLE `payment_method_providers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `payment_method_providers`
--

INSERT INTO `payment_method_providers` (`id`, `name`, `description`, `active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Efectivo', 'Pago en efectivo', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(2, 'Transferencia Bancaria', 'Transferencia desde cuenta bancaria', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(3, 'Cheque', 'Pago con cheque', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(4, 'Tarjeta de Crédito', 'Pago con tarjeta de crédito', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(5, 'Tarjeta de Débito', 'Pago con tarjeta de débito', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(6, 'Crédito Proveedor', 'Crédito otorgado por el proveedor', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(7, 'Contra Entrega', 'Pago contra entrega de mercancía', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(8, 'Letra de Cambio', 'Pago mediante letra de cambio', 1, NULL, NULL, NULL, '2025-10-15 03:12:20', '2025-10-15 03:12:20', NULL),
(9, 'Efectivo', 'Pago en efectivo', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL),
(10, 'Transferencia Bancaria', 'Transferencia desde cuenta bancaria', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL),
(11, 'Cheque', 'Pago con cheque', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL),
(12, 'Tarjeta de Crédito', 'Pago con tarjeta de crédito', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL),
(13, 'Tarjeta de Débito', 'Pago con tarjeta de débito', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL),
(14, 'Crédito Proveedor', 'Crédito otorgado por el proveedor', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL),
(15, 'Contra Entrega', 'Pago contra entrega de mercancía', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL),
(16, 'Letra de Cambio', 'Pago mediante letra de cambio', 1, NULL, NULL, NULL, '2025-10-15 05:10:47', '2025-10-15 05:10:47', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `display_name`, `module`, `action`, `description`, `active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'dashboard.view', 'Ver Dashboard', 'dashboard', 'view', 'Ver el panel principal', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(2, 'users.view', 'Ver Usuarios', 'users', 'view', 'Ver lista de usuarios', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(3, 'users.create', 'Crear Usuarios', 'users', 'create', 'Crear nuevos usuarios', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(4, 'users.edit', 'Editar Usuarios', 'users', 'edit', 'Editar usuarios existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(5, 'users.delete', 'Eliminar Usuarios', 'users', 'delete', 'Eliminar usuarios', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(6, 'products.view', 'Ver Productos', 'products', 'view', 'Ver lista de productos', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(7, 'products.create', 'Crear Productos', 'products', 'create', 'Crear nuevos productos', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(8, 'products.edit', 'Editar Productos', 'products', 'edit', 'Editar productos existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(9, 'products.delete', 'Eliminar Productos', 'products', 'delete', 'Eliminar productos', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(10, 'categories.view', 'Ver Categorías', 'categories', 'view', 'Ver lista de categorías', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(11, 'categories.create', 'Crear Categorías', 'categories', 'create', 'Crear nuevas categorías', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(12, 'categories.edit', 'Editar Categorías', 'categories', 'edit', 'Editar categorías existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(13, 'categories.delete', 'Eliminar Categorías', 'categories', 'delete', 'Eliminar categorías', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(14, 'suppliers.view', 'Ver Proveedores', 'suppliers', 'view', 'Ver lista de proveedores', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(15, 'suppliers.create', 'Crear Proveedores', 'suppliers', 'create', 'Crear nuevos proveedores', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(16, 'suppliers.edit', 'Editar Proveedores', 'suppliers', 'edit', 'Editar proveedores existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(17, 'suppliers.delete', 'Eliminar Proveedores', 'suppliers', 'delete', 'Eliminar proveedores', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(18, 'customers.view', 'Ver Clientes', 'customers', 'view', 'Ver lista de clientes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(19, 'customers.create', 'Crear Clientes', 'customers', 'create', 'Crear nuevos clientes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(20, 'customers.edit', 'Editar Clientes', 'customers', 'edit', 'Editar clientes existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(21, 'customers.delete', 'Eliminar Clientes', 'customers', 'delete', 'Eliminar clientes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(22, 'sales.view', 'Ver Ventas', 'sales', 'view', 'Ver lista de ventas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(23, 'sales.create', 'Crear Ventas', 'sales', 'create', 'Crear nuevas ventas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(24, 'sales.edit', 'Editar Ventas', 'sales', 'edit', 'Editar ventas existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(25, 'sales.delete', 'Eliminar Ventas', 'sales', 'delete', 'Eliminar ventas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(26, 'sales.print', 'Imprimir Ventas', 'sales', 'print', 'Imprimir recibos de ventas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(27, 'purchases.view', 'Ver Compras', 'purchases', 'view', 'Ver lista de compras', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(28, 'purchases.create', 'Crear Compras', 'purchases', 'create', 'Crear nuevas compras', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(29, 'purchases.edit', 'Editar Compras', 'purchases', 'edit', 'Editar compras existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(30, 'purchases.delete', 'Eliminar Compras', 'purchases', 'delete', 'Eliminar compras', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(31, 'invoices.view', 'Ver Facturas', 'invoices', 'view', 'Ver lista de facturas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(32, 'invoices.create', 'Crear Facturas', 'invoices', 'create', 'Crear nuevas facturas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(33, 'invoices.edit', 'Editar Facturas', 'invoices', 'edit', 'Editar facturas existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(34, 'invoices.delete', 'Eliminar Facturas', 'invoices', 'delete', 'Eliminar facturas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(35, 'invoices.print', 'Imprimir Facturas', 'invoices', 'print', 'Imprimir facturas', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(36, 'reports.view', 'Ver Reportes', 'reports', 'view', 'Ver reportes del sistema', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(37, 'reports.utility', 'Ver Utilidades', 'reports', 'utility', 'Ver reportes de utilidades', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(38, 'units.view', 'Ver Unidades', 'units', 'view', 'Ver lista de unidades', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(39, 'units.create', 'Crear Unidades', 'units', 'create', 'Crear nuevas unidades', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(40, 'units.edit', 'Editar Unidades', 'units', 'edit', 'Editar unidades existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(41, 'units.delete', 'Eliminar Unidades', 'units', 'delete', 'Eliminar unidades', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(42, 'payment_method_providers.view', 'Ver Métodos de Pago', 'payment_method_providers', 'view', 'Ver lista de métodos de pago', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(43, 'payment_method_providers.create', 'Crear Métodos de Pago', 'payment_method_providers', 'create', 'Crear nuevos métodos de pago', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(44, 'payment_method_providers.edit', 'Editar Métodos de Pago', 'payment_method_providers', 'edit', 'Editar métodos de pago existentes', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(45, 'payment_method_providers.delete', 'Eliminar Métodos de Pago', 'payment_method_providers', 'delete', 'Eliminar métodos de pago', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(46, 'audit.view', 'Ver Auditoría', 'audit', 'view', 'Ver registro de auditoría', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL),
(47, 'system.settings', 'Configuración del Sistema', 'system', 'settings', 'Acceso a configuración del sistema', 1, NULL, NULL, NULL, '2025-10-15 03:52:45', '2025-10-15 03:52:45', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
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
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `purchase_price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 5,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `code`, `purchase_price`, `sale_price`, `stock`, `min_stock`, `unit_id`, `category`, `category_id`, `active`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 'Coca Cola', 'Gaseosa', '1234567', 10.00, 11.00, 4, 40, NULL, 'Gaseosa', NULL, 1, '2025-10-13 04:59:38', NULL, '2025-10-15 01:44:49', NULL, NULL, NULL),
(2, 'Papas Fritas', NULL, '7501234567890', 8.45, 12.00, 115, 100, NULL, 'Snacks', NULL, 1, '2025-10-15 02:00:53', 1, '2025-10-15 05:00:34', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `unit_cost` decimal(10,2) DEFAULT NULL,
  `profit_margin` decimal(5,2) DEFAULT NULL,
  `total_profit` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_method_provider_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `purchases`
--

INSERT INTO `purchases` (`id`, `user_id`, `product_id`, `quantity`, `unit_price`, `unit_cost`, `profit_margin`, `total_profit`, `total`, `supplier`, `supplier_id`, `payment_method_provider_id`, `notes`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 1, 1, 1, 10.00, NULL, NULL, NULL, 10.00, 'Coca Cola', NULL, NULL, NULL, '2025-10-15 00:56:44', NULL, '2025-10-15 00:56:44', NULL, NULL, NULL),
(2, 1, 2, 100, 8.45, NULL, NULL, NULL, 845.00, 'Pat-Frit', NULL, NULL, NULL, '2025-10-15 02:15:50', 1, '2025-10-15 02:15:50', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','card','transfer','credit') NOT NULL DEFAULT 'cash',
  `status` enum('completed','pending','cancelled') NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sales`
--

INSERT INTO `sales` (`id`, `user_id`, `customer_id`, `subtotal`, `tax`, `discount`, `total`, `payment_method`, `status`, `notes`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 1, 1, 11.00, 0.00, 0.00, 11.00, 'cash', 'cancelled', NULL, '2025-10-15 00:57:21', NULL, '2025-10-15 01:35:07', NULL, NULL, NULL),
(2, 1, 1, 44.00, 0.00, 0.00, 44.00, 'transfer', 'cancelled', NULL, '2025-10-15 01:21:28', NULL, '2025-10-15 01:21:57', NULL, NULL, NULL),
(3, 1, 1, 11.00, 0.00, 0.00, 11.00, 'transfer', 'cancelled', NULL, '2025-10-15 01:33:16', NULL, '2025-10-15 01:33:29', NULL, NULL, NULL),
(4, 1, 1, 11.00, 0.00, 0.00, 11.00, 'cash', 'completed', NULL, '2025-10-15 01:43:33', NULL, '2025-10-15 01:43:33', NULL, NULL, NULL),
(5, 1, 2, 11.00, 0.00, 0.00, 11.00, 'cash', 'completed', NULL, '2025-10-15 01:44:49', NULL, '2025-10-15 01:44:49', NULL, NULL, NULL),
(6, 1, 3, 144.00, 0.00, 0.00, 144.00, 'cash', 'completed', NULL, '2025-10-15 02:20:16', 1, '2025-10-15 02:20:16', NULL, NULL, NULL),
(7, 2, 2, 276.00, 0.00, 0.00, 276.00, 'cash', 'completed', NULL, '2025-10-15 05:00:34', 2, '2025-10-15 05:00:34', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sale_details`
--

CREATE TABLE `sale_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sale_details`
--

INSERT INTO `sale_details` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 11.00, 11.00, '2025-10-15 00:57:21', '2025-10-15 00:57:21'),
(2, 2, 1, 4, 11.00, 44.00, '2025-10-15 01:21:28', '2025-10-15 01:21:28'),
(3, 3, 1, 1, 11.00, 11.00, '2025-10-15 01:33:16', '2025-10-15 01:33:16'),
(4, 4, 1, 1, 11.00, 11.00, '2025-10-15 01:43:33', '2025-10-15 01:43:33'),
(5, 5, 1, 1, 11.00, 11.00, '2025-10-15 01:44:49', '2025-10-15 01:44:49'),
(6, 6, 2, 12, 12.00, 144.00, '2025-10-15 02:20:16', '2025-10-15 02:20:16'),
(7, 7, 2, 23, 12.00, 276.00, '2025-10-15 05:00:34', '2025-10-15 05:00:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_name`, `phone`, `email`, `address`, `tax_id`, `notes`, `active`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 'Pat-Frit', 'Maria Gonzales', '60303990', 'samuel123@gmail.com', 'Calle Camargo, # 12, zona centrar', '3456789', NULL, 1, '2025-10-15 02:17:19', 1, '2025-10-15 02:17:19', NULL, NULL, NULL),
(2, 'Salvietti', 'Cayo Jesus', '566789', 'cayojesus123@gmail.com', 'Zona Yurac Yurac', '67899634', NULL, 1, '2025-10-15 05:13:17', 1, '2025-10-15 05:13:17', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `symbol` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `units`
--

INSERT INTO `units` (`id`, `name`, `symbol`, `description`, `active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Unidad', 'ud', 'Unidad individual', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(2, 'Caja', 'cj', 'Caja de productos', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(3, 'Paquete', 'pq', 'Paquete de productos', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(4, 'Litro', 'lt', 'Litro de líquido', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(5, 'Kilogramo', 'kg', 'Kilogramo de peso', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(6, 'Gramo', 'g', 'Gramo de peso', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(7, 'Mililitro', 'ml', 'Mililitro de líquido', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(8, 'Botella', 'bot', 'Botella', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(9, 'Lata', 'lata', 'Lata de producto', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL),
(10, 'Saco', 'saco', 'Saco de producto', 1, NULL, NULL, NULL, '2025-10-15 03:12:13', '2025-10-15 03:12:13', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(255) DEFAULT NULL,
  `login_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` timestamp NULL DEFAULT NULL,
  `force_password_change` tinyint(1) NOT NULL DEFAULT 0,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_secret` varchar(255) DEFAULT NULL,
  `recovery_tokens` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `last_login_at`, `last_login_ip`, `login_attempts`, `locked_until`, `force_password_change`, `permissions`, `two_factor_enabled`, `two_factor_secret`, `recovery_tokens`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Martha Aguilar Choque', 'aguilar.martha@gmail.com', 'admin', NULL, NULL, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '$2y$12$JCWTOG1u5w7CqtbfeZEoluJaNsEhUpf0yHfAoGLszzUHDMS57ouK.', 'J6qbNlQtlTHaU2hAyjWxDJ9cGIFG4z4vWZ4CDeqOzi4qCrqmkliUPHDnA25B', '2025-10-13 04:31:25', '2025-10-13 04:31:25', NULL),
(2, 'Victor Manuel Puma', 'sillycatgoofy@gmail.com', 'user', NULL, NULL, NULL, 0, NULL, 0, NULL, 0, NULL, NULL, '$2y$12$1Nl7bx.AIDqF/HOU3yfbc.zNGhJJ/GBeROpZM77FvtkoO0aue/mhC', '7hDaNVFb4AsTeRjvgLytFS8YdyUXHdyglXRQyJCOEfAX04gaLVqAsW5fiWwF', '2025-10-15 04:46:58', '2025-10-15 04:46:58', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `audits`
--
ALTER TABLE `audits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audits_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `audits_table_name_record_id_index` (`table_name`,`record_id`),
  ADD KEY `audits_action_created_at_index` (`action`,`created_at`);

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD KEY `categories_created_by_foreign` (`created_by`),
  ADD KEY `categories_updated_by_foreign` (`updated_by`),
  ADD KEY `categories_deleted_by_foreign` (`deleted_by`);

--
-- Indices de la tabla `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_created_by_foreign` (`created_by`),
  ADD KEY `customers_updated_by_foreign` (`updated_by`),
  ADD KEY `customers_deleted_by_foreign` (`deleted_by`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_sale_id_foreign` (`sale_id`),
  ADD KEY `invoices_customer_id_foreign` (`customer_id`),
  ADD KEY `invoices_created_by_foreign` (`created_by`),
  ADD KEY `invoices_updated_by_foreign` (`updated_by`),
  ADD KEY `invoices_deleted_by_foreign` (`deleted_by`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_resets_email_token_index` (`email`,`token`),
  ADD KEY `password_resets_email_is_used_index` (`email`,`is_used`),
  ADD KEY `password_resets_expires_at_index` (`expires_at`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_sale_id_foreign` (`sale_id`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`),
  ADD KEY `payments_payment_method_id_foreign` (`payment_method_id`);

--
-- Indices de la tabla `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_methods_created_by_foreign` (`created_by`),
  ADD KEY `payment_methods_updated_by_foreign` (`updated_by`),
  ADD KEY `payment_methods_deleted_by_foreign` (`deleted_by`);

--
-- Indices de la tabla `payment_method_providers`
--
ALTER TABLE `payment_method_providers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_method_providers_active_name_index` (`active`,`name`);

--
-- Indices de la tabla `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_module_action_unique` (`module`,`action`),
  ADD KEY `permissions_active_module_index` (`active`,`module`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_code_unique` (`code`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_created_by_foreign` (`created_by`),
  ADD KEY `products_updated_by_foreign` (`updated_by`),
  ADD KEY `products_deleted_by_foreign` (`deleted_by`),
  ADD KEY `products_unit_id_foreign` (`unit_id`);

--
-- Indices de la tabla `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchases_user_id_foreign` (`user_id`),
  ADD KEY `purchases_product_id_foreign` (`product_id`),
  ADD KEY `purchases_supplier_id_foreign` (`supplier_id`),
  ADD KEY `purchases_created_by_foreign` (`created_by`),
  ADD KEY `purchases_updated_by_foreign` (`updated_by`),
  ADD KEY `purchases_deleted_by_foreign` (`deleted_by`),
  ADD KEY `purchases_payment_method_provider_id_foreign` (`payment_method_provider_id`);

--
-- Indices de la tabla `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_id_permission_id_unique` (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`),
  ADD KEY `role_permissions_role_id_allowed_index` (`role_id`,`allowed`);

--
-- Indices de la tabla `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_user_id_foreign` (`user_id`),
  ADD KEY `sales_customer_id_foreign` (`customer_id`),
  ADD KEY `sales_created_by_foreign` (`created_by`),
  ADD KEY `sales_updated_by_foreign` (`updated_by`),
  ADD KEY `sales_deleted_by_foreign` (`deleted_by`);

--
-- Indices de la tabla `sale_details`
--
ALTER TABLE `sale_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_details_sale_id_foreign` (`sale_id`),
  ADD KEY `sale_details_product_id_foreign` (`product_id`);

--
-- Indices de la tabla `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `suppliers_created_by_foreign` (`created_by`),
  ADD KEY `suppliers_updated_by_foreign` (`updated_by`),
  ADD KEY `suppliers_deleted_by_foreign` (`deleted_by`);

--
-- Indices de la tabla `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `units_symbol_unique` (`symbol`),
  ADD KEY `units_active_name_index` (`active`,`name`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `audits`
--
ALTER TABLE `audits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `payment_method_providers`
--
ALTER TABLE `payment_method_providers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `sale_details`
--
ALTER TABLE `sale_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `audits`
--
ALTER TABLE `audits`
  ADD CONSTRAINT `audits_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `categories_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `categories_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `customers_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `customers_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`),
  ADD CONSTRAINT `payments_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD CONSTRAINT `payment_methods_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payment_methods_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payment_methods_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_payment_method_provider_id_foreign` FOREIGN KEY (`payment_method_provider_id`) REFERENCES `payment_method_providers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `sale_details`
--
ALTER TABLE `sale_details`
  ADD CONSTRAINT `sale_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_details_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `suppliers`
--
ALTER TABLE `suppliers`
  ADD CONSTRAINT `suppliers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `suppliers_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `suppliers_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
