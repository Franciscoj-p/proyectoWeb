--
-- Base de datos: `proyectoo`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `GenerarRegistrosDiarios` ()   BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE persona_id BIGINT;
    DECLARE tipo_persona VARCHAR(10);
    DECLARE fecha_actual DATE;
    
    -- Cursor para recorrer estudiantes
    DECLARE estudiantes_cursor CURSOR FOR
        SELECT ID_Estudiante, 'Estudiante' FROM estudiantes;
    
    -- Cursor para recorrer profesores
    DECLARE profesores_cursor CURSOR FOR
        SELECT ID_Profesor, 'Profesor' FROM profesores;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    SET fecha_actual = CURDATE();  -- Obtener la fecha actual
    
    OPEN estudiantes_cursor;
    read_students: LOOP
        FETCH estudiantes_cursor INTO persona_id, tipo_persona;
        IF done THEN
            LEAVE read_students;
        END IF;

        -- Insertar registro para el estudiante
        INSERT INTO registros (ID_Persona, Tipo_Persona, Fecha, Hora_Entrada, Llegada, Hora_Salida, Salida)
        VALUES (persona_id, tipo_persona, fecha_actual, NULL, 'Falta', NULL, NULL);
    END LOOP;
    CLOSE estudiantes_cursor;

    SET done = FALSE;  -- Reiniciar la bandera
    
    OPEN profesores_cursor;
    read_professors:LOOP
        FETCH profesores_cursor INTO persona_id, tipo_persona;
        IF done THEN
            LEAVE read_professors;
        END IF;

        -- Insertar registro para el profesor
        INSERT INTO registros (ID_Persona, Tipo_Persona, Fecha, Hora_Entrada, Llegada, Hora_Salida, Salida)
        VALUES (persona_id, tipo_persona, fecha_actual, NULL, 'Falta', NULL, NULL);
    END LOOP;
    CLOSE profesores_cursor;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `id` bigint(20) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contraseña_hash` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`id`, `usuario`, `contraseña_hash`) VALUES
(1, 'Francisco', '$2y$10$Il71O55knhA2kilpPaeqJ.FEU5uOfx7B8bIQ4Sbguv7J0CjcLW6fS');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `ID_Estudiante` bigint(20) UNSIGNED NOT NULL,
  `Nombre` varchar(50) DEFAULT NULL,
  `Apellido` varchar(50) DEFAULT NULL,
  `Grado` varchar(4) DEFAULT NULL,
  `Foto` mediumblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `ID_Profesor` bigint(20) UNSIGNED NOT NULL,
  `Nombre` varchar(50) DEFAULT NULL,
  `Apellido` varchar(50) DEFAULT NULL,
  `Materia` varchar(100) DEFAULT NULL,
  `Director_Grupo` varchar(4) DEFAULT NULL,
  `Foto` mediumblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registros`
--

CREATE TABLE `registros` (
  `ID_Registro` int(11) NOT NULL,
  `ID_Persona` bigint(20) UNSIGNED NOT NULL,
  `Tipo_Persona` enum('Estudiante','Profesor') DEFAULT NULL,
  `Fecha` date DEFAULT NULL,
  `Hora_Entrada` time DEFAULT NULL,
  `Llegada` enum('A tiempo','Tarde','Falta','Excusa') DEFAULT NULL,
  `Hora_Salida` time DEFAULT NULL,
  `Salida` enum('A tiempo','Antes','Tarde','Excusa') DEFAULT NULL,
  `excusaL` text DEFAULT NULL,
  `excusaS` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`ID_Estudiante`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`ID_Profesor`);

--
-- Indices de la tabla `registros`
--
ALTER TABLE `registros`
  ADD PRIMARY KEY (`ID_Registro`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `registros`
--
ALTER TABLE `registros`
  MODIFY `ID_Registro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

DELIMITER $$
--
-- Eventos
--
CREATE DEFINER=`root`@`localhost` EVENT `GenerarRegistrosDiarios` ON SCHEDULE EVERY 1 DAY STARTS '2024-02-07 07:33:42' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    DECLARE day_of_week INT;
    SET day_of_week = DAYOFWEEK(NOW());
    IF day_of_week BETWEEN 2 AND 6 THEN
        -- Ejecutar tu procedimiento almacenado o consulta aquí
        CALL GenerarRegistrosDiarios();
    END IF;
END$$