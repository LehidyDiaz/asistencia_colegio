-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3307
-- Tiempo de generación: 27-12-2024 a las 20:52:08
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
-- Base de datos: `comercio_asistencias`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id` int(11) NOT NULL,
  `dni` varchar(30) NOT NULL,
  `apellido_paterno` varchar(100) NOT NULL,
  `apellido_materno` varchar(100) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `sexo` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `tiene_discapacidad` varchar(50) NOT NULL DEFAULT 'NO',
  `id_tipo_seguro` int(11) NOT NULL,
  `id_grado` int(11) NOT NULL,
  `id_seccion` int(11) NOT NULL,
  `deshabilitado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`id`, `dni`, `apellido_paterno`, `apellido_materno`, `nombres`, `sexo`, `fecha_nacimiento`, `tiene_discapacidad`, `id_tipo_seguro`, `id_grado`, `id_seccion`, `deshabilitado`) VALUES
(1, '62488167', 'AGUILAR', 'AVALOS', 'CARLOS JAFET', 'HOMBRE', '2010-09-26', 'NO', 1, 2, 1, 0),
(2, '62788291', 'ALMEYDA', 'TORRES', 'CARLOS EDUARDO', 'HOMBRE', '2011-05-20', 'NO', 1, 2, 2, 0),
(3, '63183034', 'ALMEYDA', 'YOVERA', 'VALESKA JAKELINE', 'MUJER', '2012-02-28', 'NO', 2, 1, 1, 1),
(4, '62586194', 'ALVINO', 'POMA', 'YOHANA ALESSANDRA', 'MUJER', '2010-04-05', 'NO', 1, 1, 1, 1),
(5, '78323200', 'ANTON', 'QUISPE', 'LUIGUI ALEXANDER', 'HOMBRE', '2011-12-19', 'NO', 1, 5, 1, 1),
(6, '62771579', 'ATAPOMA', 'SIGUAS', 'FLOR YASMIN', 'MUJER', '2011-04-11', 'NO', 2, 1, 2, 0),
(7, '62722577', 'AVALOS', 'NAVARRO', 'ANA LUCIA', 'MUJER', '2010-11-06', 'NO', 1, 1, 1, 0),
(8, '63344415', 'BARILLAS', 'VILLARRUEL', 'YAZURI AYELEN', 'MUJER', '2012-02-19', 'NO', 2, 1, 1, 0),
(9, '21028244200038', 'BARRERA', 'RIVERO', 'YONAIKERT JOSE', 'HOMBRE', '2010-08-02', 'NO', 4, 1, 1, 0),
(10, '62487508', 'BARRIENTOS', 'CONZA', 'MARY ANYELY', 'MUJER', '2010-06-24', 'NO', 1, 1, 1, 0),
(11, '63058652', 'BARRIONUEVO', 'GUTIERREZ', 'ANTONELLA', 'MUJER', '2011-10-11', 'NO', 1, 1, 1, 0),
(12, '63406386', 'CAHUANA', 'TORRES', 'ADRIANA ANGELYN', 'MUJER', '2011-09-04', 'NO', 2, 1, 1, 0),
(13, '62788381', 'CHUQUISPUMA', 'ATUNCAR', 'ZAIRA ZAMIRA', 'MUJER', '2011-05-24', 'NO', 2, 1, 1, 0),
(14, '62892069', 'CONDE', 'HUAMAN', 'DIEGO MARTIN', 'HOMBRE', '2011-07-06', 'NO', 1, 1, 1, 0),
(15, '62891981', 'CONDOR', 'PEREZ', 'ALEXANDRA PAOLA', 'MUJER', '2011-06-16', 'NO', 1, 1, 1, 0),
(16, '74523933', 'CRISOSTOMO', 'CARPIO', 'CESAR ANTUAN', 'HOMBRE', '2010-08-24', 'NO', 1, 1, 1, 0),
(17, '63183127', 'DE LA CRUZ', 'CASTILLA', 'JESUS ADRIAN', 'HOMBRE', '2012-03-13', 'SÍ', 1, 1, 1, 0),
(18, '63182911', 'FELIX', 'REYES', 'JHARMANDO SMITH', 'HOMBRE', '2012-02-26', 'NO', 1, 1, 1, 0),
(19, '63059732', 'GABRIEL', 'RAMIREZ', 'DAYANA KATHERINE', 'MUJER', '2012-01-25', 'NO', 2, 1, 1, 0),
(20, '62892049', 'LEVANO', 'MENDOZA', 'FLOR LIZBETH', 'MUJER', '2011-07-01', 'NO', 2, 1, 1, 0),
(21, '63183216', 'LEVANO', 'SANDIGA', 'DIEGO VALENTIN', 'HOMBRE', '2012-03-31', 'NO', 2, 1, 1, 0),
(22, '63183069', 'LOPEZ', 'MENESES', 'LUANA RAFAELA', 'MUJER', '2012-03-08', 'NO', 2, 1, 1, 0),
(23, '63182777', 'MARTINEZ', 'LAURA', 'AYMAR DIDDIERE', 'HOMBRE', '2012-02-05', 'NO', 1, 1, 1, 0),
(24, '63030230', 'NOLBERTO', 'BAUTISTA', 'ALEXIS LIONEL', 'HOMBRE', '2012-03-21', 'NO', 1, 1, 1, 0),
(25, '63424719', 'ORTIZ', 'CANALES', 'VANESSA LIZETH', 'MUJER', '2011-12-05', 'NO', 2, 1, 1, 0),
(26, '63435897', 'PACAYA', 'PEREZ', 'STEFANY VALERIA', 'MUJER', '2012-01-15', 'NO', 2, 1, 1, 0),
(27, '63029844', 'PECHO', 'JUBE', 'ZAORY', 'MUJER', '2011-10-10', 'NO', 2, 1, 1, 0),
(28, '63183247', 'RUIZ', 'QUISPE', 'YANELLA GRISEL', 'MUJER', '2012-03-29', 'NO', 2, 1, 1, 0),
(29, '63059159', 'TASAYCO', 'CASTILLA', 'ANDREA FERNANDA', 'MUJER', '2011-11-24', 'NO', 1, 1, 1, 0),
(30, '62892704', 'TASAYCO', 'HERRERA', 'ASTRID KAORI', 'MUJER', '2011-09-13', 'NO', 1, 1, 1, 0),
(31, '12345678', 'CAHUANA', 'AVALOS', 'LEHIDY PAMELA', 'MUJER', '2024-10-30', 'SÍ', 1, 3, 6, 0),
(33, '12345688', 'CAHUANA', 'CASIANO', 'LEHIDY PAMELA', 'MUJER', '2024-11-22', 'SÍ', 2, 3, 6, 0),
(34, '12345888', 'AGUILAR', 'DIAZ', 'LEHIDY PAMELA', 'MUJER', '2024-11-28', 'NO', 4, 3, 6, 0),
(35, '12348888', 'TORRES', 'MUNAYCO', 'CARLOS JAFET', 'HOMBRE', '2024-11-04', 'SÍ', 1, 3, 6, 0),
(36, '12388888', 'MUNAYCO', 'SEBASTIÁN', 'CARLOS EDUARDO', 'HOMBRE', '2024-11-16', 'NO', 5, 3, 6, 0),
(37, '123123123', 'ALMEYDA', 'AVALOS', 'LEHIDY PAMELA', 'MUJER', '2024-11-15', 'NO', 2, 3, 6, 0),
(38, '71717319', 'canelo', 'torres', 'wilder ', 'HOMBRE', '2024-12-19', 'NO', 1, 5, 1, 0),
(40, '81237777', 'CANELO', 'TORRES', 'WILDER', 'HOMBRE', '2013-06-12', 'SÍ', 2, 4, 6, 0),
(41, '72372737', 'CANELO', 'TORRES', 'WILDER', 'HOMBRE', '2014-06-11', 'NO', 1, 1, 1, 0),
(43, '71237815', 'CANELO', 'TORRES', 'WILDER', 'HOMBRE', '2024-12-18', 'NO', 1, 1, 1, 0),
(45, '83858883', 'TORRES', 'WILDER', 'CANELO', 'HOMBRE', '2024-12-18', 'NO', 1, 5, 1, 0),
(46, '82348928', 'TORRES', 'CANELO', 'WILDER', 'HOMBRE', '2024-12-08', 'NO', 2, 2, 1, 0),
(47, '83473473', 'DIAZ', 'RODRIGUEZ', 'JUNIOR', 'HOMBRE', '2024-12-20', 'NO', 1, 3, 1, 0),
(48, '81831727', 'HERNANDEZ', 'DEL PIERO', 'LUIS', 'HOMBRE', '2024-12-15', 'NO', 1, 1, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_alumnos`
--

CREATE TABLE `asistencias_alumnos` (
  `id` int(11) NOT NULL,
  `id_asistencia_taller` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `id_estado` int(11) NOT NULL DEFAULT 0,
  `justificacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencias_alumnos`
--

INSERT INTO `asistencias_alumnos` (`id`, `id_asistencia_taller`, `id_alumno`, `id_estado`, `justificacion`) VALUES
(507, 27, 6, 1, NULL),
(508, 27, 7, 1, NULL),
(509, 27, 8, 2, NULL),
(510, 27, 9, 3, NULL),
(511, 27, 10, 2, NULL),
(512, 27, 11, 1, NULL),
(513, 27, 12, 1, NULL),
(514, 27, 13, 1, NULL),
(515, 27, 14, 1, NULL),
(516, 27, 15, 1, NULL),
(517, 27, 16, 1, NULL),
(518, 27, 17, 1, NULL),
(519, 27, 18, 1, NULL),
(520, 27, 19, 1, NULL),
(521, 27, 20, 1, NULL),
(522, 27, 21, 1, NULL),
(523, 27, 22, 1, NULL),
(524, 27, 23, 1, NULL),
(525, 27, 24, 1, NULL),
(526, 27, 25, 1, NULL),
(527, 27, 26, 1, NULL),
(528, 27, 27, 1, NULL),
(529, 27, 28, 1, NULL),
(530, 27, 29, 1, NULL),
(531, 27, 30, 1, NULL),
(532, 28, 1, 2, NULL),
(533, 29, 1, 3, NULL),
(534, 30, 7, 2, NULL),
(535, 30, 8, 1, NULL),
(536, 30, 9, 2, NULL),
(537, 30, 10, 1, NULL),
(538, 30, 11, 3, NULL),
(539, 30, 12, 2, NULL),
(540, 30, 13, 3, NULL),
(541, 30, 14, 1, NULL),
(542, 30, 15, 1, NULL),
(543, 30, 16, 1, NULL),
(544, 30, 17, 1, NULL),
(545, 30, 18, 1, NULL),
(546, 30, 19, 1, NULL),
(547, 30, 20, 1, NULL),
(548, 30, 21, 1, NULL),
(549, 30, 22, 1, NULL),
(550, 30, 23, 1, NULL),
(551, 30, 24, 1, NULL),
(552, 30, 25, 1, NULL),
(553, 30, 26, 1, NULL),
(554, 30, 27, 1, NULL),
(555, 30, 28, 1, NULL),
(556, 30, 29, 1, NULL),
(557, 30, 30, 1, NULL),
(558, 31, 1, 2, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias_talleres`
--

CREATE TABLE `asistencias_talleres` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `dia` varchar(100) NOT NULL,
  `id_trabajador` int(11) NOT NULL,
  `id_grado` int(11) NOT NULL,
  `id_seccion` int(11) NOT NULL,
  `produccion_tema` varchar(150) NOT NULL,
  `id_horario` int(11) NOT NULL,
  `hora_entrada` time DEFAULT NULL,
  `hora_salida` time DEFAULT NULL,
  `horas_efectivas` int(11) NOT NULL,
  `horas_no_efectivas` int(11) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `id_periodo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencias_talleres`
--

INSERT INTO `asistencias_talleres` (`id`, `fecha`, `dia`, `id_trabajador`, `id_grado`, `id_seccion`, `produccion_tema`, `id_horario`, `hora_entrada`, `hora_salida`, `horas_efectivas`, `horas_no_efectivas`, `observaciones`, `id_periodo`) VALUES
(27, '2024-12-12', 'JUEVES', 2, 1, 1, 'PSeInt', 1, '11:01:00', '16:01:00', 3, 1, '', 1),
(28, '2024-12-18', 'MIERCOLES', 2, 2, 1, 'Programación Orientada a Objetos (POO)', 5, '08:15:00', '10:10:00', 2, 1, '', 1),
(29, '2024-12-18', 'MIERCOLES', 2, 2, 1, 'Programación multihilo', 5, '08:15:00', '09:45:00', 2, 0, 'Un niño salió volando.', 1),
(30, '2024-12-19', 'JUEVES', 2, 1, 1, 'MySQL', 1, '11:01:00', '14:01:00', 4, 1, '', 1),
(31, '2024-12-19', 'JUEVES', 14, 2, 1, 'Excel', 5, '08:15:00', '12:45:00', 4, 1, '', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado_alumno`
--

CREATE TABLE `estado_alumno` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado_alumno`
--

INSERT INTO `estado_alumno` (`id`, `nombre`) VALUES
(1, 'FALTA'),
(2, 'PRESENTE'),
(3, 'TARDANZA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grados`
--

CREATE TABLE `grados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grados`
--

INSERT INTO `grados` (`id`, `nombre`) VALUES
(4, 'CUARTO'),
(1, 'PRIMERO'),
(5, 'QUINTO'),
(2, 'SEGUNDO'),
(3, 'TERCERO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id` int(11) NOT NULL,
  `id_grado` int(11) NOT NULL,
  `id_seccion` int(11) NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time NOT NULL,
  `deshabilitado` int(11) NOT NULL DEFAULT 0,
  `id_periodo` int(11) NOT NULL,
  `id_taller` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id`, `id_grado`, `id_seccion`, `hora_entrada`, `hora_salida`, `deshabilitado`, `id_periodo`, `id_taller`) VALUES
(1, 1, 1, '11:01:00', '14:01:00', 0, 1, 2),
(3, 3, 6, '01:40:00', '03:40:00', 0, 1, 3),
(5, 2, 1, '08:15:00', '09:45:00', 0, 1, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodos`
--

CREATE TABLE `periodos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `periodos`
--

INSERT INTO `periodos` (`id`, `nombre`) VALUES
(1, '2024');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'ADMINISTRADOR'),
(2, 'DOCENTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `secciones`
--

CREATE TABLE `secciones` (
  `id` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `secciones`
--

INSERT INTO `secciones` (`id`, `nombre`) VALUES
(1, 'A'),
(2, 'B'),
(3, 'C'),
(4, 'D'),
(5, 'E'),
(6, 'F'),
(7, 'G'),
(8, 'H'),
(9, 'I'),
(10, 'J'),
(11, 'K'),
(12, 'L'),
(13, 'M'),
(14, 'N');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `talleres`
--

CREATE TABLE `talleres` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `talleres`
--

INSERT INTO `talleres` (`id`, `nombre`) VALUES
(1, 'TALLER 1'),
(2, 'TALLER 2'),
(3, 'TALLER 3'),
(4, 'TALLER 4');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_seguro`
--

CREATE TABLE `tipos_seguro` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_seguro`
--

INSERT INTO `tipos_seguro` (`id`, `nombre`) VALUES
(2, 'ESSALUD'),
(4, 'NO CUENTA CON SEGURO'),
(5, 'NO ESPECIFICADO'),
(3, 'OTRO'),
(1, 'SIS');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trabajadores`
--

CREATE TABLE `trabajadores` (
  `id` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellido_paterno` varchar(100) NOT NULL,
  `apellido_materno` varchar(100) NOT NULL,
  `dni` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefono` int(11) NOT NULL,
  `genero` varchar(100) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `estado` enum('NOMBRADO','CONTRATADO') DEFAULT NULL,
  `deshabilitado` int(11) NOT NULL DEFAULT 0,
  `id_rol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `trabajadores`
--

INSERT INTO `trabajadores` (`id`, `nombres`, `apellido_paterno`, `apellido_materno`, `dni`, `email`, `telefono`, `genero`, `direccion`, `estado`, `deshabilitado`, `id_rol`) VALUES
(1, 'ÁNGEL ALONSO', 'HUAMÁN', 'DEL AGUILA', '74959408', 'angel.huaman0528@gmail.com', 966230642, 'MASCULINO', 'URB. LEÓN DE VIVERO MZ N1 LT-29', NULL, 0, 1),
(2, 'LEHIDY', 'DIAZ', 'MUNAYCO', '71590508', 'pamela.diaz@gmail.com', 977419841, 'FEMENINO', 'GROCIO PRADO', 'CONTRATADO', 0, 2),
(4, 'EDUARDO DANIEL', 'TASAYCO', 'ANICAMA', '72800643', 'eduardo.tasayco@gmail.com', 987654321, 'MASCULINO', 'CHINCHA ALTA', 'NOMBRADO', 0, 2),
(5, ' BRIGNER MARK', 'CAHUANA', 'CASIANO', '44113156', 'brigner.cahuana@gmail.com', 987654322, 'MASCULINO', 'CHINCHA ALTA', 'CONTRATADO', 0, 2),
(14, 'ANGELO MICHAEL', 'TORRES', 'SEBASTIÁN', '71590522', 'angelo.torres@gmail.com', 998795466, 'MASCULINO', 'ALTO LARÁN', 'NOMBRADO', 0, 2),
(15, 'ANTHONY MARTIN', 'VALENCIA', 'HEREDIA', '73636490', 'anthony.valencia@gmail.com', 960412900, 'MASCULINO', 'PISCO', 'NOMBRADO', 0, 2),
(16, 'YOURI YORKAEF', 'ORE', 'HERNANDEZ', '71856893', 'youri.ore@gmail.com', 962724986, 'MASCULINO', 'SAN PABLO MZ B LT-1', 'NOMBRADO', 0, 2),
(17, 'CRISPIN', 'IZAGUIRRE', 'CAYLLAHUA', '74418899', 'crispin.izaguirre@gmail.com', 989789899, 'MASCULINO', 'CHINCHA', 'CONTRATADO', 0, 2),
(19, 'CARLOS JAFET', 'PEREZ', 'MOLINA', '12312321', 'carlosperez@gmail.com', 128371372, 'MASCULINO', 'CHINCHA BAJA', 'CONTRATADO', 1, 2),
(20, 'ANGELO', 'AGUILAR', 'ANICAMA', '71590500', 'angelo@ejemplo.com', 922267349, 'MASCULINO', 'LOS ANGELES', 'CONTRATADO', 0, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `turnos`
--

INSERT INTO `turnos` (`id`, `nombre`) VALUES
(1, 'MAÑANA'),
(3, 'NOCHE'),
(2, 'TARDE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `id_trabajador` int(11) NOT NULL,
  `deshabilitado` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `contrasena`, `id_trabajador`, `deshabilitado`) VALUES
(1, 'angel', '$2y$10$pinA8BN.7km7EIb1QOFkLOSyJo6OJ5KTF.EKw9ZguKlDZC7qfwyuK', 1, 0),
(2, '71590508', '$2y$10$9CkcLKZRIukWjmsH89niiOy4h.ZYaEHAwDkzenipcKAtoC4wmexlK', 2, 0),
(3, '72800643', '$2y$10$k9427OJJaOIgFc1xK2Eyfu8GNPW6Zdt7ZXUSUTm3.nadJoZDo7IAG', 4, 0),
(4, '44113156', '$2y$10$FAz7fgwzjtMA/E/gO9a4cOjPXpFP7fc2U3zslIfFSBPiQhBTnOKaO', 5, 0),
(13, '71590522', '$2y$10$8y/PiV/CmvHg9PtSH.0aI.qqon56MzgH7R/CQNemZmXMm3i3tiJN.', 14, 0),
(14, '73636490', '$2y$10$LftRqc6Wmgz0VsEoq/rxNe4WcSMPT.fqXOJRbLqkIATF2W75Py7jK', 15, 0),
(15, '71856893', '$2y$10$4svZ6Airn4gTB06M8VroHeAKHQoxucO/GsYlUPLUDSt9Y3cXcv/Vq', 16, 0),
(16, '74418899', '$2y$10$Dp28CcGrTp6AmM6jnOs1zeRpz9Z7z0RSH0bMuvGNQKOuI7Y7PvAf6', 17, 0),
(18, '12312321', '$2y$10$R1/e44Og35nLJyO4JSvh5eHtgzGDQpzS8iza3el/X2SLczmbCTz32', 19, 1),
(19, '71590500', '$2y$10$ijH9rr06MW4H/rX9zrmgkuk1xg35hdoldgIhDe8bs4e/OYTOiTcwG', 20, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `fk_alumnos_tipos_seguro` (`id_tipo_seguro`),
  ADD KEY `fk_alumnos_grados` (`id_grado`),
  ADD KEY `fk_alumnos_secciones` (`id_seccion`);

--
-- Indices de la tabla `asistencias_alumnos`
--
ALTER TABLE `asistencias_alumnos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_asistencias_alumnos_asistencias_talleres` (`id_asistencia_taller`),
  ADD KEY `fk_asistencias_alumnos_alumnos` (`id_alumno`),
  ADD KEY `fk_asistencias_alumnos_estado_alumno` (`id_estado`);

--
-- Indices de la tabla `asistencias_talleres`
--
ALTER TABLE `asistencias_talleres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_asistencias__talleres_trabajadores` (`id_trabajador`),
  ADD KEY `fk_asistencias_talleres_grados` (`id_grado`),
  ADD KEY `fk_asistencias_talleres_secciones` (`id_seccion`),
  ADD KEY `fk_asistencias_talleres_horarios` (`id_horario`),
  ADD KEY `fk_asistencias_talleres_periodos` (`id_periodo`);

--
-- Indices de la tabla `estado_alumno`
--
ALTER TABLE `estado_alumno`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `grados`
--
ALTER TABLE `grados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_horarios_grados` (`id_grado`),
  ADD KEY `fk_horarios_secciones` (`id_seccion`),
  ADD KEY `fk_horarios_periodos` (`id_periodo`),
  ADD KEY `fk_horarios_talleres` (`id_taller`);

--
-- Indices de la tabla `periodos`
--
ALTER TABLE `periodos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `secciones`
--
ALTER TABLE `secciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `talleres`
--
ALTER TABLE `talleres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `tipos_seguro`
--
ALTER TABLE `tipos_seguro`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `telefono` (`telefono`),
  ADD KEY `fk_trabajadores_roles` (`id_rol`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `fk_usuarios_trabajadores` (`id_trabajador`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de la tabla `asistencias_alumnos`
--
ALTER TABLE `asistencias_alumnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=559;

--
-- AUTO_INCREMENT de la tabla `asistencias_talleres`
--
ALTER TABLE `asistencias_talleres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `estado_alumno`
--
ALTER TABLE `estado_alumno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `grados`
--
ALTER TABLE `grados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `periodos`
--
ALTER TABLE `periodos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `secciones`
--
ALTER TABLE `secciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `talleres`
--
ALTER TABLE `talleres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipos_seguro`
--
ALTER TABLE `tipos_seguro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD CONSTRAINT `fk_alumnos_grados` FOREIGN KEY (`id_grado`) REFERENCES `grados` (`id`),
  ADD CONSTRAINT `fk_alumnos_secciones` FOREIGN KEY (`id_seccion`) REFERENCES `secciones` (`id`),
  ADD CONSTRAINT `fk_alumnos_tipos_seguro` FOREIGN KEY (`id_tipo_seguro`) REFERENCES `tipos_seguro` (`id`);

--
-- Filtros para la tabla `asistencias_alumnos`
--
ALTER TABLE `asistencias_alumnos`
  ADD CONSTRAINT `fk_asistencias_alumnos_alumnos` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`),
  ADD CONSTRAINT `fk_asistencias_alumnos_asistencias_talleres` FOREIGN KEY (`id_asistencia_taller`) REFERENCES `asistencias_talleres` (`id`),
  ADD CONSTRAINT `fk_asistencias_alumnos_estado_alumno` FOREIGN KEY (`id_estado`) REFERENCES `estado_alumno` (`id`);

--
-- Filtros para la tabla `asistencias_talleres`
--
ALTER TABLE `asistencias_talleres`
  ADD CONSTRAINT `fk_asistencias__talleres_trabajadores` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajadores` (`id`),
  ADD CONSTRAINT `fk_asistencias_talleres_grados` FOREIGN KEY (`id_grado`) REFERENCES `grados` (`id`),
  ADD CONSTRAINT `fk_asistencias_talleres_horarios` FOREIGN KEY (`id_horario`) REFERENCES `horarios` (`id`),
  ADD CONSTRAINT `fk_asistencias_talleres_periodos` FOREIGN KEY (`id_periodo`) REFERENCES `periodos` (`id`),
  ADD CONSTRAINT `fk_asistencias_talleres_secciones` FOREIGN KEY (`id_seccion`) REFERENCES `secciones` (`id`);

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `fk_horarios_grados` FOREIGN KEY (`id_grado`) REFERENCES `grados` (`id`),
  ADD CONSTRAINT `fk_horarios_periodos` FOREIGN KEY (`id_periodo`) REFERENCES `periodos` (`id`),
  ADD CONSTRAINT `fk_horarios_secciones` FOREIGN KEY (`id_seccion`) REFERENCES `secciones` (`id`),
  ADD CONSTRAINT `fk_horarios_talleres` FOREIGN KEY (`id_taller`) REFERENCES `talleres` (`id`);

--
-- Filtros para la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  ADD CONSTRAINT `fk_trabajadores_roles` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_trabajadores` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajadores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
