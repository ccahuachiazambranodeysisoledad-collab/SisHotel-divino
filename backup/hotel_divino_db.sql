-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 19:36:33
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
-- Base de datos: `hotel_divino_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Estructura de tabla para la tabla `habitaciones`
--

CREATE TABLE `habitaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero` varchar(255) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `precio` decimal(8,2) NOT NULL,
  `estado` enum('Disponible','Ocupada','Limpieza','Mantenimiento') NOT NULL DEFAULT 'Disponible',
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `habitaciones`
--

INSERT INTO `habitaciones` (`id`, `numero`, `tipo`, `precio`, `estado`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, '101', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 19:00:43', '2026-12-11 19:12:25'),
(3, '201', 'Suite', 200.00, 'Ocupada', NULL, '2026-12-11 19:00:43', '2026-12-11 19:00:43'),
(4, '01', 'Simple', 35.00, 'Limpieza', NULL, '2026-12-11 14:10:40', '2026-12-11 23:33:21'),
(5, '02', 'Simple', 35.00, 'Ocupada', NULL, '2026-12-11 14:10:40', '2026-12-11 23:33:09'),
(6, '03', 'Simple', 35.00, 'Ocupada', NULL, '2026-12-11 14:10:40', '2026-12-11 23:32:56'),
(7, '04', 'Simple', 35.00, 'Ocupada', NULL, '2026-12-11 14:10:40', '2026-12-11 23:34:08'),
(8, '05', 'Simple', 35.00, 'Ocupada', NULL, '2026-12-11 14:10:40', '2026-12-11 23:33:52'),
(9, '06', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:12:44'),
(10, '07', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:13:01'),
(11, '08', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:13:13'),
(12, '09', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:13:28'),
(13, '10', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:12:35'),
(14, '11', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:15:12'),
(15, '12', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:15:24'),
(16, '13', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:15:35'),
(17, '14', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:15:49'),
(18, '15', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:16:00'),
(19, '16', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:16:11'),
(20, '17', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:16:36'),
(21, '18', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:16:46'),
(22, '19', 'Simple', 35.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:16:24'),
(23, '20', 'Doble', 110.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(24, '21', 'Doble', 110.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(25, '22', 'Doble', 110.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(26, '23', 'Doble', 110.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(27, '24', 'Matrimonial', 120.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(28, '25', 'Matrimonial', 120.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(29, '26', 'Matrimonial', 120.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(30, '27', 'Matrimonial', 120.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(31, '28', 'Suite', 200.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(32, '29', 'Suite', 200.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 14:10:40'),
(33, '30', 'Suite', 150.00, 'Disponible', NULL, '2026-12-11 14:10:40', '2026-12-11 19:14:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `huespedes`
--

CREATE TABLE `huespedes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dni` varchar(15) NOT NULL,
  `nombres` varchar(255) NOT NULL,
  `apellidos` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `huespedes`
--

INSERT INTO `huespedes` (`id`, `dni`, `nombres`, `apellidos`, `telefono`, `email`, `created_at`, `updated_at`) VALUES
(1, '70123451', 'Carlos Alberto', 'Quispe Mamani', '984112201', 'carlos.quispe01@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(2, '70123452', 'María Elena', 'Huamán Condori', '984112202', 'maria.huaman02@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(3, '70123453', 'José Luis', 'Ccahuana Ttito', '984112203', 'jose.ccahuana03@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(4, '70123454', 'Lucía Fernanda', 'Apaza Flores', '984112204', 'lucia.apaza04@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(5, '70123455', 'Jorge Armando', 'Choque Mendoza', '984112205', 'jorge.choque05@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(6, '70123456', 'Rosa Angélica', 'Puma Vargas', '984112206', 'rosa.puma06@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(7, '70123457', 'Miguel Ángel', 'Sánchez Rojas', '984112207', 'miguel.sanchez07@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(8, '70123458', 'Diana Carolina', 'Llanos Ccama', '984112208', 'diana.llanos08@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(9, '70123459', 'Diego Alonso', 'Zúñiga Delgado', '984112209', 'diego.zuniga09@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(10, '70123460', 'Valeria Sofía', 'Gutiérrez Cruz', '984112210', 'valeria.gutierrez10@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(11, '70123461', 'Renzo David', 'Cárdenas Salas', '984112211', 'renzo.cardenas11@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(12, '70123462', 'Paola Andrea', 'Ramos Quispe', '984112212', 'paola.ramos12@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(13, '70123463', 'Kevin Joel', 'Espinoza Huamán', '984112213', 'kevin.espinoza13@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(14, '70123464', 'Fiorella Isabel', 'Castro Condori', '984112214', 'fiorella.castro14@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(15, '70123465', 'Brayan Steve', 'Torres Mamani', '984112215', 'brayan.torres15@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(16, '70123466', 'Milagros Janet', 'Vega Choque', '984112216', 'milagros.vega16@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(17, '70123467', 'Aldo Fabrizio', 'Mendoza Puma', '984112217', 'aldo.mendoza17@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(18, '70123468', 'Nataly Xiomara', 'Herrera Apaza', '984112218', 'nataly.herrera18@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(19, '70123469', 'Christian Omar', 'Díaz Flores', '984112219', 'christian.diaz19@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(20, '70123470', 'Estefanía Nicole', 'Salazar Ttito', '984112220', 'estefania.salazar20@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(21, '70123471', 'Héctor Raúl', 'Paredes Vargas', '984112221', 'hector.paredes21@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(22, '70123472', 'Karla Patricia', 'Alarcón Rojas', '984112222', 'karla.alarcon22@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(23, '70123473', 'Fernando José', 'Bustamante Ccama', '984112223', 'fernando.bustamante23@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(24, '70123474', 'Cinthia Marisol', 'Navarro Delgado', '984112224', 'cinthia.navarro24@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(25, '70123475', 'Edwin Roberto', 'Palomino Cruz', '984112225', 'edwin.palomino25@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(26, '70123476', 'Yolanda Esther', 'Cordero Salas', '984112226', 'yolanda.cordero26@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(27, '70123477', 'Omar Alejandro', 'Aguilar Quispe', '984112227', 'omar.aguilar27@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(28, '70123478', 'Rocío Belén', 'Silva Huamán', '984112228', 'rocio.silva28@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(29, '70123479', 'Gianfranco Luis', 'Ortega Condori', '984112229', 'gianfranco.ortega29@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34'),
(30, '70123480', 'Camila Alejandra', 'Montoya Mamani', '984112230', 'camila.montoya30@hoteldivino.test', '2026-12-11 14:19:34', '2026-12-11 14:19:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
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
-- Estructura de tabla para la tabla `job_batches`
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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_19_021826_create_habitacions_table', 1),
(5, '2026_11_19_021827_create_huespeds_table', 1),
(6, '2026_11_19_021828_create_reservas_table', 1);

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
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `habitacion_id` bigint(20) UNSIGNED NOT NULL,
  `huesped_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_entrada` date NOT NULL,
  `fecha_salida` date NOT NULL,
  `total` decimal(8,2) NOT NULL,
  `estado` enum('Activa','Finalizada','Cancelada') NOT NULL DEFAULT 'Activa',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `habitacion_id`, `huesped_id`, `fecha_entrada`, `fecha_salida`, `total`, `estado`, `created_at`, `updated_at`) VALUES
(1, 4, 27, '2026-12-11', '2026-12-12', 35.00, 'Finalizada', '2026-12-11 19:21:49', '2026-12-11 23:33:21'),
(2, 6, 27, '2026-12-11', '2026-12-12', 35.00, 'Activa', '2026-12-11 23:32:56', '2026-12-11 23:32:56'),
(3, 5, 27, '2026-12-11', '2026-12-12', 35.00, 'Activa', '2026-12-11 23:33:09', '2026-12-11 23:33:09'),
(4, 8, 22, '2026-12-11', '2026-12-12', 35.00, 'Activa', '2026-12-11 23:33:52', '2026-12-11 23:33:52'),
(5, 7, 23, '2026-12-11', '2026-12-12', 35.00, 'Activa', '2026-12-11 23:34:08', '2026-12-11 23:34:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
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
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('nyyDGaTSJo15kMvr8HL7RxvgIGUNkhuqQK7lLkor', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiY1c3TW9HOFVNbXF3cmpraFFHdGh2R29YdkdOMTR3SzBqNkt2c3hDYyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjIxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMDU2ZTQxZDJjZjkzZTYyMmU3Y2E5YTYwYzg3MTc5ZjEyZDIwM2UzNTM1NjFhMGJkZmNkOGUzOWRmMDVkZTU0ZSI7fQ==', 1796999000),
('yD9ce5EKsrtbJo3Ejz33Ipcgt0n7WReUgWIZPCCo', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiNkdHdjhQd1BPZDBURTJ5d1FNWkdyeE43MTQyNFNqQ0s4M0ExVWhwRiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjIxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMDU2ZTQxZDJjZjkzZTYyMmU3Y2E5YTYwYzg3MTc5ZjEyZDIwM2UzNTM1NjFhMGJkZmNkOGUzOWRmMDVkZTU0ZSI7fQ==', 1797014048);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'recepcionista',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@hoteldivino.test', NULL, '$2y$12$1C8WPmr/J76U7xUvpZM5S.JC6f3fO40xXk0WhIjjvs0kTuI1QUT/m', 'admin', NULL, '2026-12-11 19:00:42', '2026-12-11 19:00:42'),
(2, 'Recepcionista', 'recepcion@hoteldivino.test', NULL, '$2y$12$x3A7lJvmYUD.H/FZ04OaIevoOxarHwEiob.GT4Vvo/8uK8oXqsqm6', 'recepcionista', NULL, '2026-12-11 19:00:43', '2026-12-11 19:00:43'),
(3, 'Personal Limpieza', 'limpieza@hoteldivino.test', NULL, '$2y$12$kifOa0.QDRlhXuXCEsW65uBBp83JTwnv4Le3MBr3ii4nQHB0d3WUa', 'limpieza', NULL, '2026-12-11 19:00:43', '2026-12-11 19:00:43');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `habitaciones_numero_unique` (`numero`);

--
-- Indices de la tabla `huespedes`
--
ALTER TABLE `huespedes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `huespedes_dni_unique` (`dni`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservas_habitacion_id_foreign` (`habitacion_id`),
  ADD KEY `reservas_huesped_id_foreign` (`huesped_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `huespedes`
--
ALTER TABLE `huespedes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_habitacion_id_foreign` FOREIGN KEY (`habitacion_id`) REFERENCES `habitaciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservas_huesped_id_foreign` FOREIGN KEY (`huesped_id`) REFERENCES `huespedes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
