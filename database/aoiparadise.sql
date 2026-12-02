-- AoiParadise - Base de datos (esquema + datos de ejemplo)
--
-- Importar en phpMyAdmin (pestaña Importar) o por consola:  mysql -u root < database/aoiparadise.sql
-- Funciona en MySQL 5.7+ / MariaDB 10.3+. Crea la base "aoipadarise" (el nombre se configura en config/config.php).
--
-- USUARIOS DE EJEMPLO (cámbialos antes de publicar la tienda de verdad):
--   admin    / admin123     (nivel 8 = administrador)
--   cliente  / cliente123   (nivel 6 = cliente)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `aoipadarise`
--
CREATE DATABASE IF NOT EXISTS `aoipadarise` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `aoipadarise`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `figuras`
--

CREATE TABLE `figuras` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 10,
  `descuento` tinyint(4) NOT NULL DEFAULT 0,
  `descuento_hasta` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `figuras`
--

INSERT INTO `figuras` (`id`, `titulo`, `descripcion`, `precio`, `imagen`, `stock`, `descuento`, `descuento_hasta`) VALUES
(1, 'Yui K-ON', 'Yui K-ON 25 Cm', 120.80, 'figuras/fig4.jpg', 10, 0, NULL),
(2, 'Ryuko Matoi Kill la Kiil', 'Ryuko Matoi Kill la Kiil 18cm', 125.00, 'figuras/fig5.jpg', 10, 50, NULL),
(3, 'Nino Nakano', 'Nino Nakano 15 Cm', 130.00, 'figuras/fig6.jpg', 10, 20, NULL),
(4, 'Dragon ball Z', 'Goku ssj3', 115.00, 'figuras/fig7.jpg', 10, 0, NULL),
(5, 'Uma musume', 'Special weeek', 140.00, 'figuras/fig8.jpg', 10, 10, NULL),
(6, 'Uma musume', 'toka teio', 110.00, 'figuras/fig9.jpg', 10, 0, NULL),
(7, 'Jujutsu Kaisen', 'Rika y Yuta', 110.00, 'figuras/fig10.jpg', 10, 0, NULL),
(8, 'Jujutsu Kaisen', 'Ryomen Sukuna incovanco a mahoraga', 135.00, 'figuras/fig11.jpg', 10, 0, NULL),
(9, 'Attack on titan', 'Eeren y los 7 titanes', 200.00, 'figuras/fig12.jpg', 10, 0, NULL),
(10, 'Death Note', 'Death Note Ligth', 125.00, 'figuras/fig13.jpg', 10, 0, NULL),
(11, 'Dan Dan', 'Momo y Okarun', 125.00, 'figuras/fig14.jpg', 10, 0, NULL),
(12, 'Ranma 1/2', 'Ranma y Panda', 115.50, 'figuras/fig15.jpg', 10, 0, NULL),
(13, 'Hatsume Miku', 'Figura de 30cm', 210.00, 'figuras/figura_20261022140720_748c31.jpg', 10, 30, NULL),
(14, 'Sailor Moon', 'sailor moon crystal figuarts', 190.00, 'figuras/figura_20261106144423_4f1433.jpg', 10, 0, NULL),
(15, 'Pikachu', 'Figura clásica, 12 cm', 65.00, 'figuras/figura_20261113145244_b32137.jpg', 8, 0, NULL),
(16, 'Hatsune Miku', 'Versión Racing, 1/8', 260.00, 'figuras/figura_20261113145411_bab68e.webp', 15, 0, NULL),
(17, 'Nezuko Kamado', 'Figura articulada con caja de bambú', 220.00, 'figuras/figura_20261113145546_ed13c1.webp', 11, 0, NULL),
(18, 'Monkey D. Luffy Gear 5', 'Edición especial, base con efectos', 240.00, 'figuras/figura_20261113145742_e81f58.jpg', 15, 0, NULL),
(19, 'Kasane Teto', 'Figura estilo chibi o prize', 250.00, 'figuras/figura_20261113150231_b67b02.jpg', 5, 0, NULL),
(20, 'Akita Neru', 'Figura con celular amarillo', 250.00, 'figuras/figura_20261113150308_ae7c2b.jpg', 5, 0, NULL),
(21, 'Ado Winter Ver.', 'Figura prize de Taito, exclusiva de arcades Round1, de unos 18 cm', 280.00, 'figuras/figura_20261113150541_d851ce.jpg', 8, 0, NULL),
(22, 'Himiko Toga', 'Figura de 30cm con articulaciones y piezas cambiables', 300.00, 'figuras/figura_20261113151352_cb8bbf.jpg', 10, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mangas`
--

CREATE TABLE `mangas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `genero` varchar(150) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 10,
  `descuento` tinyint(4) NOT NULL DEFAULT 0,
  `descuento_hasta` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mangas`
--

INSERT INTO `mangas` (`id`, `titulo`, `genero`, `precio`, `imagen`, `stock`, `descuento`, `descuento_hasta`) VALUES
(1, 'Another tomo 1', 'Gore, Shonen', 45.00, 'mangas/mang5.jpg', 10, 0, NULL),
(2, 'Kakerugui', 'Drama / misterio / suspenso', 45.00, 'mangas/mang3.jpg', 10, 0, NULL),
(3, 'Darlin in the franxx tomo 2', 'Acción / Gore / Fantasía', 45.00, 'mangas/mang4.jpg', 10, 0, NULL),
(4, 'Tomoko Kuroki', 'Escolar / Comedia', 45.00, 'mangas/mang2.jpg', 10, 0, NULL),
(5, 'Evangelion Tomo 2', 'Gore / Fantasía', 80.00, 'mangas/mang6.jpg', 10, 15, NULL),
(6, 'Jujutsu Kaisen Tomo 1', 'Escolar / Shonen / Gore', 45.00, 'mangas/mang7.jpg', 10, 0, NULL),
(7, 'One Punch Man Tomo 3', 'Ciencia ficción / Comedia', 45.00, 'mangas/mang8.jpg', 10, 0, NULL),
(8, 'My Hero Academia Tomo 1', 'Escolar / Fantasía / Shonen', 45.00, 'mangas/mang9.jpg', 10, 0, NULL),
(9, 'Dragon Ball Super Hero Tomo 7', 'Ciencia ficción / Shonen', 45.00, 'mangas/mang10.jpg', 10, 0, NULL),
(10, 'Uma Musume Tomo 4', 'Acción / Aventura', 45.00, 'mangas/mang11.jpg', 10, 0, NULL),
(11, 'Uma Musume Tomo 6', 'Acción / Aventura / Fantasía', 45.00, 'mangas/mang12.jpg', 10, 0, NULL),
(12, 'Bleach Tomo 4', 'Acción / Fantasía', 45.00, 'mangas/mang13.jpg', 10, 0, NULL),
(13, 'Sailor Moon Tomo 1', 'Fantasia / Escolar', 90.00, 'mangas/manga_20261106144117_8bb6f1.jpg', 10, 0, NULL),
(14, 'One Piece Vol. 1', 'Aventura', 46.00, 'mangas/manga_20261113135724_b9ea34.jpg', 25, 0, NULL),
(15, 'Naruto Vol. 1', 'Acción', 45.00, 'mangas/manga_20261113135845_3f137d.jpg', 15, 0, NULL),
(16, 'Attack on Titan Vol. 1', 'Acción / Drama', 50.00, 'mangas/manga_20261113135952_cadd61.webp', 24, 0, NULL),
(17, 'Fullmetal Alchemist Vol. 1', 'Fantasia', 45.00, 'mangas/manga_20261113140119_3579ae.jpg', 15, 0, NULL),
(18, 'Chainsaw Man Vol. 1', 'Acción / Terror', 49.00, 'mangas/manga_20261113140323_15787d.jpg', 35, 0, NULL),
(19, 'Chainsaw Man Vol. 2', 'Acción / Drama', 45.00, 'mangas/manga_20261113140519_27ad40.jpg', 20, 0, NULL),
(20, 'Death Note Vol. 1', 'suspenso', 48.00, 'mangas/manga_20261113140719_73eb9e.jpg', 15, 0, NULL),
(21, 'Death Note Vol. 2', 'Suspenso / Drama', 48.00, 'mangas/manga_20261113140803_e3c965.jpg', 12, 0, NULL),
(22, 'Death Note Vol. 3', 'Suspenso / Drama', 48.00, 'mangas/manga_20261113140837_2b8e8b.jpg', 14, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `codigo` varchar(30) NOT NULL DEFAULT '',
  `producto` varchar(150) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `nombre_titular` varchar(150) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  `fecha_estado` datetime DEFAULT NULL,
  `tipo` varchar(10) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Pedidos de ejemplo (datos ficticios, del cliente de prueba "cliente")
--

INSERT INTO `pedidos` (`id`, `codigo`, `producto`, `precio`, `cantidad`, `nombre_titular`, `direccion`, `ciudad`, `fecha`, `estado`, `fecha_estado`, `tipo`, `producto_id`, `usuario_id`) VALUES
(1, 'P2601011000AAAA', 'Kakerugui', 45.00, 1, 'Cliente Demo', 'Av. Ejemplo #123', 'La Paz', '2026-01-01 10:00:00', 'Entregado', '2026-01-03 15:30:00', 'manga', 2, 2),
(2, 'P2601051530BBBB', 'Hatsune Miku', 260.00, 1, 'Cliente Demo', 'Av. Ejemplo #123', 'La Paz', '2026-01-05 15:30:00', 'Aprobado', '2026-01-05 16:00:00', 'figura', 16, 2),
(3, 'P2601051530BBBB', 'Bleach Tomo 4', 45.00, 2, 'Cliente Demo', 'Av. Ejemplo #123', 'La Paz', '2026-01-05 15:30:00', 'Aprobado', '2026-01-05 16:00:00', 'manga', 12, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 10,
  `descuento` tinyint(4) NOT NULL DEFAULT 0,
  `descuento_hasta` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `titulo`, `descripcion`, `precio`, `imagen`, `stock`, `descuento`, `descuento_hasta`) VALUES
(1, 'Jujutsu no kaisen', 'LLaveros', 15.00, 'productos/produ1.jpg', 10, 0, NULL),
(2, 'Kimetsu no Yaiba', 'Llaveros', 15.00, 'productos/produ2.jpg', 24, 0, NULL),
(3, 'Death Note', 'Death Note libreta', 45.00, 'productos/produ3.jpg', 10, 0, NULL),
(4, 'My hero academy', 'peluches', 65.00, 'productos/produ4.jpg', 10, 0, NULL),
(5, 'One Piece', 'Gorra choper', 60.00, 'productos/produ5.jpg', 10, 0, NULL),
(6, 'Mando de play station3', 'Inpirado en itachi', 55.00, 'productos/produ6.jpg', 10, 15, NULL),
(7, 'Llavero Naruto Hitai-ate', 'Metal, banda de Konoha', 50.00, 'productos/producto_20261113150731_9e273f.jpg', 10, 0, NULL),
(8, 'Peluche de Totoro', 'Ghibli, 30 cm', 90.00, 'productos/producto_20261113150836_1e0893.jpg', 10, 0, NULL),
(9, 'Hatsume Miku', 'Peluche original de 30cm', 240.00, 'productos/producto_20261113151426_a765a0.jpg', 5, 0, NULL),
(10, 'Poster de Ado', 'poster 80 x 70 cm', 40.00, 'productos/producto_20261113151621_49bc22.webp', 10, 0, NULL),
(11, 'Peluche Kasane Teto', 'Peluche original de 30cm', 240.00, 'productos/producto_20261113151702_4bb3b1.jpg', 5, 0, NULL),
(12, 'Gorra Dragon Ball', 'gorra 👍', 80.00, 'productos/producto_20261113152125_b02a0c.jpg', 15, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `mensaje` varchar(500) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `nivel` int(11) NOT NULL DEFAULT 6
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Usuarios de ejemplo (contraseñas guardadas con bcrypt)
--   admin   / admin123     -> nivel 8 (administrador)
--   cliente / cliente123   -> nivel 6 (cliente)
--

INSERT INTO `usuarios` (`id`, `nombre_usuario`, `contrasena`, `nivel`) VALUES
(1, 'admin', '$2y$10$FvBX9qqAMFUSZ5M1.xeoE.UqUvzgtixJ8kzN1UeLQBQOADP86CiJ.', 8),
(2, 'cliente', '$2y$10$n.lY0nRV.ei5gSu8MhxEL.MDgaJRYYDhHz827XBikQA48cWoz6T9u', 6);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `figuras`
--
ALTER TABLE `figuras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mangas`
--
ALTER TABLE `mangas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedidos_codigo` (`codigo`),
  ADD KEY `idx_pedidos_estado` (`estado`),
  ADD KEY `idx_pedidos_usuario` (`usuario_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `figuras`
--
ALTER TABLE `figuras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `mangas`
--
ALTER TABLE `mangas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
