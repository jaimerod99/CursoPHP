
--
-- Base de datos: `cadena_gym`
--
create database cadena_gym;
USE cadena_gym;
-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admins`
--

CREATE TABLE `admins` (
  `idAdmin` int(10) UNSIGNED NOT NULL,
  `Nombre` varchar(160) NOT NULL,
  `Email` varchar(180) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultimo_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `admins`
--

INSERT INTO `admins` (`idAdmin`, `Nombre`, `Email`, `PasswordHash`, `creado_en`, `ultimo_login`) VALUES
(1, 'jaime', 'jaime@jaime.es', '$2y$10$49n..yHt5JZwc38d6T81Gu5QjkTuPe7BV.OGcmh/Vh3peEqQc29ha', '2025-12-19 01:27:23', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clases`
--

CREATE TABLE `clases` (
  `idClase` int(10) UNSIGNED NOT NULL,
  `Nombre` varchar(120) NOT NULL,
  `DiaDelMes` tinyint(3) UNSIGNED NOT NULL,
  `HoraInicio` time NOT NULL,
  `HoraFin` time NOT NULL,
  `CupoMax` smallint(5) UNSIGNED NOT NULL DEFAULT '20',
  `idGimnasio` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `clases`
--

INSERT INTO `clases` (`idClase`, `Nombre`, `DiaDelMes`, `HoraInicio`, `HoraFin`, `CupoMax`, `idGimnasio`) VALUES
(1, 'Spinning', 10, '18:00:00', '20:00:00', 25, 1),
(2, 'Pilates', 15, '09:00:00', '10:00:00', 20, 2),
(3, 'CrossFit', 20, '20:00:00', '21:00:00', 18, 3),
(4, 'Aerobic', 23, '12:05:00', '13:05:00', 30, 1),
(5, 'aaaaa', 20, '12:55:00', '13:25:00', 15, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gimnasios`
--

CREATE TABLE `gimnasios` (
  `idGimnasio` int(10) UNSIGNED NOT NULL,
  `Nombre` varchar(120) NOT NULL,
  `Poblacion` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `gimnasios`
--

INSERT INTO `gimnasios` (`idGimnasio`, `Nombre`, `Poblacion`) VALUES
(1, 'Gym Central', 'Madrid'),
(2, 'Gym Costa', 'Valencia'),
(3, 'Gym Norte', 'Bilbao');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `IdSocio` int(10) UNSIGNED NOT NULL,
  `idClase` int(10) UNSIGNED NOT NULL,
  `FechaInscripcion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`IdSocio`, `idClase`, `FechaInscripcion`) VALUES
(1, 1, '2025-12-19 14:23:12'),
(1, 4, '2025-12-23 11:30:35'),
(1, 5, '2025-12-23 11:31:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `socios`
--

CREATE TABLE `socios` (
  `IdSocio` int(10) UNSIGNED NOT NULL,
  `Nombre` varchar(160) NOT NULL,
  `DNI` varchar(12) NOT NULL,
  `Email` varchar(180) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `CuotaMensual` decimal(8,2) NOT NULL DEFAULT '0.00',
  `FechaAlta` date NOT NULL,
  `idGimnasio` int(10) UNSIGNED NOT NULL,
  `Foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `socios`
--

INSERT INTO `socios` (`IdSocio`, `Nombre`, `DNI`, `Email`, `PasswordHash`, `CuotaMensual`, `FechaAlta`, `idGimnasio`, `Foto`) VALUES
(1, 'jaime2', '71207087F', 'jaime2@jaime.es', '$2y$10$HlaxF6XeW1oc9bkj5ijs3eMcSBgVJFa5ZMpnfTOEceIvLBKzTgYEm', '25.00', '2025-12-19', 1, NULL),
(2, 'luis', '12313123', 'luis@luis.es', '$2y$10$tg7Q9yNVM6hxnvsI1Ut9B.H85ycRN1GinCUDfSyJn3q6OvzQOv4Ym', '32.00', '2025-12-19', 2, 'socio_1766107743_c196b1d6.png');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`idAdmin`),
  ADD UNIQUE KEY `uq_admins_email` (`Email`);

--
-- Indices de la tabla `clases`
--
ALTER TABLE `clases`
  ADD PRIMARY KEY (`idClase`),
  ADD KEY `idx_clases_gimnasio` (`idGimnasio`);

--
-- Indices de la tabla `gimnasios`
--
ALTER TABLE `gimnasios`
  ADD PRIMARY KEY (`idGimnasio`),
  ADD UNIQUE KEY `uq_gimnasio_nombre_poblacion` (`Nombre`,`Poblacion`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`IdSocio`,`idClase`),
  ADD KEY `idx_inscripciones_clase` (`idClase`);

--
-- Indices de la tabla `socios`
--
ALTER TABLE `socios`
  ADD PRIMARY KEY (`IdSocio`),
  ADD UNIQUE KEY `uq_socios_dni` (`DNI`),
  ADD UNIQUE KEY `uq_socios_email` (`Email`),
  ADD KEY `idx_socios_gimnasio` (`idGimnasio`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `admins`
--
ALTER TABLE `admins`
  MODIFY `idAdmin` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `clases`
--
ALTER TABLE `clases`
  MODIFY `idClase` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `gimnasios`
--
ALTER TABLE `gimnasios`
  MODIFY `idGimnasio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `socios`
--
ALTER TABLE `socios`
  MODIFY `IdSocio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `clases`
--
ALTER TABLE `clases`
  ADD CONSTRAINT `fk_clases_gimnasios` FOREIGN KEY (`idGimnasio`) REFERENCES `gimnasios` (`idGimnasio`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `fk_inscripciones_clases` FOREIGN KEY (`idClase`) REFERENCES `clases` (`idClase`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_inscripciones_socios` FOREIGN KEY (`IdSocio`) REFERENCES `socios` (`IdSocio`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `socios`
--
ALTER TABLE `socios`
  ADD CONSTRAINT `fk_socios_gimnasios` FOREIGN KEY (`idGimnasio`) REFERENCES `gimnasios` (`idGimnasio`) ON UPDATE CASCADE;
COMMIT;