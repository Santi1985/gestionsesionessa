-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-11-2025 a las 04:13:27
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
-- Base de datos: `sistema_de_login`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `contraseña`, `fecha_registro`) VALUES
(3, 'Juan Alvarez', 'juank@gmail.com', '$2y$10$RqGnuISe1NhPRi0aaFPaxu0/BQDHqWo4bPrQRidw0iHU3i1RhIMXm', '2025-11-16 23:32:00'),
(5, 'Eduardo Alvarez', 'edu@gmail.com', '$2y$10$H/1u8wArsvQp8FQuSoUeMO/KpH38LK6CL/b97wGq/7ScVK6d6Zeqe', '2025-11-16 23:42:14'),
(6, 'Andres Alvarez', 'andy@gmail.com', '$2y$10$QobfpVwB0ufd9Zqayogl5uWAlyj0ff6r2FEnT8uqbwgfxj933y8p.', '2025-11-16 23:43:18'),
(7, 'Dolores Badillo', 'lolita@gmail.com', '$2y$10$J/8H6ofLdx9vHJjpwwuQeevuBRV2pxfK7Z/AxpBVKlCq789Pxoj7a', '2025-11-16 23:45:32'),
(16, 'Santiago Alvarez', 'saabnaau@gmail.com', '$2y$10$RdDhKA229jaW84Zbd1LsmuNM6L4tixEt2JBRiTZm8B0BvUMwp8D7O', '2025-11-17 03:11:55');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
