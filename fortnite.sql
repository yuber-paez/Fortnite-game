-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-11-2025 a las 18:34:40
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
-- Base de datos: `fortnite`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `armas`
--

CREATE TABLE `armas` (
  `id_arma` int(10) NOT NULL,
  `arma_name` varchar(100) NOT NULL,
  `arma_dano_cabeza` int(5) NOT NULL,
  `arma_dano_cuerpo` int(5) NOT NULL,
  `arma_foto` varchar(500) NOT NULL,
  `arma_cant_balas` int(10) DEFAULT NULL,
  `arma_id_tip_arma` int(10) DEFAULT NULL,
  `id_rango_minimo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `armas`
--

INSERT INTO `armas` (`id_arma`, `arma_name`, `arma_dano_cabeza`, `arma_dano_cuerpo`, `arma_foto`, `arma_cant_balas`, `arma_id_tip_arma`, `id_rango_minimo`) VALUES
(1, 'Scar', 75, 20, '../../uploads/68e564c0e96ea_Scar.jpeg', 30, 1, 2),
(2, 'Pump Shotgun', 100, 30, '../../uploads/68e6c06b741dc_Pump Shotgun.jpeg', 10, 2, 3),
(3, 'Submachine Gun (SMG)', 80, 10, '../../uploads/68e6c09e2ecbf_Submachine Gun (SMG).jpeg', 10, 3, 3),
(4, 'Escopeta táctica', 100, 40, '../../uploads/68e6c0bb05c5b_Tactical Shotgun.jpeg', 10, 2, 3),
(19, 'Pico', 30, 10, '../../uploads/6906c4eaa78b6_68e6cc699132c_puño.png', 0, 6, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `avatar`
--

CREATE TABLE `avatar` (
  `id_avatar` int(10) NOT NULL,
  `name_avatar` varchar(100) NOT NULL,
  `avatar` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `avatar`
--

INSERT INTO `avatar` (`id_avatar`, `name_avatar`, `avatar`) VALUES
(1, 'Jonesy', '../../uploads/68e5633e33ed2_1.png'),
(2, 'Recruit', '../../uploads/68e56332865a1_2.png'),
(3, 'Blake', '../../uploads/68e5630a54ad5_3.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle`
--

CREATE TABLE `detalle` (
  `id_detalle` int(10) NOT NULL,
  `id_player` int(10) NOT NULL,
  `id_partida` int(10) NOT NULL,
  `id_sala` int(10) NOT NULL,
  `id_estado` int(5) NOT NULL,
  `vivo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `disparo`
--

CREATE TABLE `disparo` (
  `id_disparo` int(11) NOT NULL,
  `id_arma_usada` int(2) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp(),
  `vida_quitada` int(5) NOT NULL,
  `id_enemigo` int(11) NOT NULL,
  `id_detalle` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `id_estado` int(10) NOT NULL,
  `estado_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`id_estado`, `estado_name`) VALUES
(1, 'ACTIVO'),
(2, 'INACTIVO'),
(3, 'EN JUEGO'),
(4, 'EN ESPERA...'),
(5, 'LISTO'),
(6, 'TERMINADA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modos`
--

CREATE TABLE `modos` (
  `id_modos` int(10) NOT NULL,
  `modo_name` varchar(20) NOT NULL,
  `modo_img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `modos`
--

INSERT INTO `modos` (`id_modos`, `modo_name`, `modo_img`) VALUES
(8, 'BR', '../../uploads/68e566ca03989_BR.jpg'),
(9, 'SEM', '../../uploads/68e566d65091e_SEM.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partida`
--

CREATE TABLE `partida` (
  `id_partida` int(10) NOT NULL,
  `part_time_start` datetime NOT NULL,
  `part_time_end` datetime DEFAULT NULL,
  `part_kills` int(2) DEFAULT 0,
  `part_winner` int(10) NOT NULL,
  `part_perdedor` int(2) DEFAULT NULL,
  `part_puntos` int(5) DEFAULT 0,
  `id_estado` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `questions`
--

CREATE TABLE `questions` (
  `id_question` int(10) NOT NULL,
  `question` varchar(500) NOT NULL,
  `id_respuesta` int(10) NOT NULL,
  `rta_a` varchar(50) NOT NULL,
  `rta_b` varchar(50) NOT NULL,
  `rta_c` varchar(50) NOT NULL,
  `rta_d` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `questions`
--

INSERT INTO `questions` (`id_question`, `question`, `id_respuesta`, `rta_a`, `rta_b`, `rta_c`, `rta_d`) VALUES
(1, '¿Qué es una variable en Java?', 2, 'A. Un archivo donde se guarda el código', 'B. Un contenedor para almacenar un valor que puede', 'C. Una herramienta para compilar el programa', 'D. Un error del programa'),
(2, '¿Cuál es el tipo de dato correcto para almacenar números enteros en Java?', 3, 'A. String', 'B. boolean', 'C. int', 'D. double'),
(3, '¿Cómo se imprime texto en la consola en Java?', 3, 'A. print.console(\"Hola\");', 'B. console.log(\"Hola\");', 'C. System.out.println(\"Hola\");', 'D. echo(\"Hola\");'),
(4, '¿Cuál palabra reservada se utiliza para definir una clase en Java?', 1, 'A. class', 'B. object', 'C. package', 'D. public'),
(5, '¿Qué símbolo se usa para terminar una instrucción en Java?', 3, 'A. :', 'B. .', 'C. ;', 'D. ,');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rango`
--

CREATE TABLE `rango` (
  `id_rango` int(10) NOT NULL,
  `rango_name` varchar(20) NOT NULL,
  `rango_foto` varchar(500) NOT NULL,
  `rango_puntos` decimal(10,0) NOT NULL,
  `rango_puntos_max` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rango`
--

INSERT INTO `rango` (`id_rango`, `rango_name`, `rango_foto`, `rango_puntos`, `rango_puntos_max`) VALUES
(1, 'ORO', '../../uploads/68e56953bbe15_oro.webp', 0, 250),
(2, 'PLATINO', '../../uploads/68e5696149c62_platino.webp', 250, 500),
(3, 'DIAMANTE', '../../uploads/68e569709fdfc_diamante.webp', 500, 750),
(4, 'ELITE', '../../uploads/68e569b2ada43_elite.webp', 750, 1000),
(5, 'UNREAL', '../../uploads/68e56a3f16f7f_unreal.webp', 1000, 99999);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas`
--

CREATE TABLE `respuestas` (
  `id_respuesta` int(10) NOT NULL,
  `respuesta` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas`
--

INSERT INTO `respuestas` (`id_respuesta`, `respuesta`) VALUES
(1, 'A'),
(2, 'B'),
(3, 'C'),
(4, 'D');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(2) NOT NULL,
  `rol_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `rol_name`) VALUES
(1, 'ADMIN'),
(2, 'PLAYER');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salaa`
--

CREATE TABLE `salaa` (
  `id_sala` int(10) NOT NULL,
  `sala_cant_max` tinyint(2) NOT NULL,
  `sala_cant_actual` int(2) NOT NULL DEFAULT 0,
  `id_rango` int(10) NOT NULL,
  `id_modo` int(10) NOT NULL,
  `id_estado` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `salaa`
--

INSERT INTO `salaa` (`id_sala`, `sala_cant_max`, `sala_cant_actual`, `id_rango`, `id_modo`, `id_estado`) VALUES
(17, 5, 0, 1, 8, 1),
(18, 5, 0, 1, 9, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_arma`
--

CREATE TABLE `tipo_arma` (
  `id_tip_arma` int(10) NOT NULL,
  `tip_arma_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_arma`
--

INSERT INTO `tipo_arma` (`id_tip_arma`, `tip_arma_name`) VALUES
(1, 'Rifle'),
(2, 'Escopeta'),
(3, 'Subfusil'),
(6, 'Otro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `id_user` int(10) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_username` varchar(15) NOT NULL,
  `user_password` varchar(500) NOT NULL,
  `user_ultimo` datetime NOT NULL,
  `user_puntos` int(10) NOT NULL,
  `user_pin` int(5) NOT NULL,
  `id_estado` int(10) NOT NULL,
  `id_rol` int(2) NOT NULL,
  `id_rango` int(10) NOT NULL,
  `id_avatar` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`id_user`, `user_name`, `user_email`, `user_username`, `user_password`, `user_ultimo`, `user_puntos`, `user_pin`, `id_estado`, `id_rol`, `id_rango`, `id_avatar`) VALUES
(1, 'Yuber Paez', 'santiagopc333@gmail.com', 'yubergas333', '$2y$10$8tI/52UzFQlL.aIM.HsBOuxgXUn.NTe0DHC5ndrgwVX8Sd4aLAf5y', '2025-11-10 12:34:02', 0, 5943, 1, 1, 1, 2),
(2, 'Yuber Santiago', 'paezvillalbayubersantiago@gmail.com', 'yubergas', '$2y$10$wi0XHaObtkl7BvXx66nssOvctSVxXoFBcL6Cfz1ISjXYc5/7oADqi', '2025-11-10 08:36:55', 0, 6210, 1, 2, 1, 1),
(3, 'Prueba', 'yuberasunto@gmail.com', 'yuberasunto', '$2y$10$8tA7kdU.tjty5EhNSmAc8u0Oy7VPp3Sh6f99HncZH7DGFFaQpZHzi', '2025-11-09 22:30:02', 0, 3455, 1, 2, 1, 2),
(5, 'Santiago', 'noimporta@gmail.com', 'yub', '$2y$10$qzSTF.L//mkn6ozpLCFyy.SVHijJeib7XJC52aMhYzgNj4GP3J54m', '2025-11-10 01:05:01', 0, 3866, 1, 2, 1, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `armas`
--
ALTER TABLE `armas`
  ADD PRIMARY KEY (`id_arma`),
  ADD KEY `arma_id_tip_arma` (`arma_id_tip_arma`),
  ADD KEY `fk_rango_minimo` (`id_rango_minimo`);

--
-- Indices de la tabla `detalle`
--
ALTER TABLE `detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_player` (`id_player`),
  ADD KEY `id_partida` (`id_partida`),
  ADD KEY `id_sala` (`id_sala`),
  ADD KEY `id_estado` (`id_estado`);

--
-- Indices de la tabla `disparo`
--
ALTER TABLE `disparo`
  ADD PRIMARY KEY (`id_disparo`),
  ADD KEY `id_arma_usada` (`id_arma_usada`),
  ADD KEY `id_enemigo` (`id_enemigo`),
  ADD KEY `id_detalle` (`id_detalle`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id_estado`);

--
-- Indices de la tabla `modos`
--
ALTER TABLE `modos`
  ADD PRIMARY KEY (`id_modos`);

--
-- Indices de la tabla `partida`
--
ALTER TABLE `partida`
  ADD PRIMARY KEY (`id_partida`),
  ADD KEY `id_estado` (`id_estado`),
  ADD KEY `part_perdedor` (`part_perdedor`);

--
-- Indices de la tabla `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id_question`),
  ADD KEY `id_respuesta` (`id_respuesta`);

--
-- Indices de la tabla `rango`
--
ALTER TABLE `rango`
  ADD PRIMARY KEY (`id_rango`);

--
-- Indices de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  ADD PRIMARY KEY (`id_respuesta`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `salaa`
--
ALTER TABLE `salaa`
  ADD PRIMARY KEY (`id_sala`),
  ADD KEY `id_rango` (`id_rango`),
  ADD KEY `id_modo` (`id_modo`),
  ADD KEY `id_estado` (`id_estado`);

--
-- Indices de la tabla `tipo_arma`
--
ALTER TABLE `tipo_arma`
  ADD PRIMARY KEY (`id_tip_arma`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `user_username` (`user_username`),
  ADD KEY `id_estado` (`id_estado`),
  ADD KEY `id_rol` (`id_rol`),
  ADD KEY `id_rango` (`id_rango`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `armas`
--
ALTER TABLE `armas`
  MODIFY `id_arma` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `detalle`
--
ALTER TABLE `detalle`
  MODIFY `id_detalle` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `disparo`
--
ALTER TABLE `disparo`
  MODIFY `id_disparo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=297;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `id_estado` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `modos`
--
ALTER TABLE `modos`
  MODIFY `id_modos` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `partida`
--
ALTER TABLE `partida`
  MODIFY `id_partida` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `questions`
--
ALTER TABLE `questions`
  MODIFY `id_question` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `rango`
--
ALTER TABLE `rango`
  MODIFY `id_rango` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  MODIFY `id_respuesta` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `salaa`
--
ALTER TABLE `salaa`
  MODIFY `id_sala` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `tipo_arma`
--
ALTER TABLE `tipo_arma`
  MODIFY `id_tip_arma` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `armas`
--
ALTER TABLE `armas`
  ADD CONSTRAINT `armas_ibfk_1` FOREIGN KEY (`arma_id_tip_arma`) REFERENCES `tipo_arma` (`id_tip_arma`),
  ADD CONSTRAINT `fk_rango_minimo` FOREIGN KEY (`id_rango_minimo`) REFERENCES `rango` (`id_rango`);

--
-- Filtros para la tabla `detalle`
--
ALTER TABLE `detalle`
  ADD CONSTRAINT `detalle_ibfk_1` FOREIGN KEY (`id_player`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ibfk_2` FOREIGN KEY (`id_partida`) REFERENCES `partida` (`id_partida`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ibfk_3` FOREIGN KEY (`id_sala`) REFERENCES `salaa` (`id_sala`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ibfk_4` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`);

--
-- Filtros para la tabla `disparo`
--
ALTER TABLE `disparo`
  ADD CONSTRAINT `disparo_ibfk_1` FOREIGN KEY (`id_arma_usada`) REFERENCES `armas` (`id_arma`),
  ADD CONSTRAINT `disparo_ibfk_2` FOREIGN KEY (`id_enemigo`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `disparo_ibfk_3` FOREIGN KEY (`id_detalle`) REFERENCES `detalle` (`id_detalle`);

--
-- Filtros para la tabla `partida`
--
ALTER TABLE `partida`
  ADD CONSTRAINT `partida_ibfk_1` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`) ON DELETE CASCADE,
  ADD CONSTRAINT `partida_ibfk_2` FOREIGN KEY (`part_perdedor`) REFERENCES `user` (`id_user`);

--
-- Filtros para la tabla `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`id_respuesta`) REFERENCES `respuestas` (`id_respuesta`);

--
-- Filtros para la tabla `salaa`
--
ALTER TABLE `salaa`
  ADD CONSTRAINT `salaa_ibfk_1` FOREIGN KEY (`id_rango`) REFERENCES `rango` (`id_rango`) ON DELETE CASCADE,
  ADD CONSTRAINT `salaa_ibfk_2` FOREIGN KEY (`id_modo`) REFERENCES `modos` (`id_modos`) ON DELETE CASCADE,
  ADD CONSTRAINT `salaa_ibfk_3` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`) ON DELETE CASCADE;

--
-- Filtros para la tabla `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`),
  ADD CONSTRAINT `user_ibfk_2` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`),
  ADD CONSTRAINT `user_ibfk_3` FOREIGN KEY (`id_rango`) REFERENCES `rango` (`id_rango`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
