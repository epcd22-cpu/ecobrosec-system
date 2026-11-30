-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 30-11-2026 a las 12:59:02
-- Versión del servidor: 11.4.14-MariaDB
-- Versión de PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cobrosec_sistema_mensajes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `campanas`
--

CREATE TABLE `campanas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `plantilla` text NOT NULL,
  `total_envios` int(11) DEFAULT 0,
  `exitosos` int(11) DEFAULT 0,
  `fallidos` int(11) DEFAULT 0,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `fecha_ejecucion` timestamp NULL DEFAULT NULL,
  `estado` enum('en_cola','ejecutando','pausada','completada','cancelada') DEFAULT 'en_cola',
  `usuario_creacion` varchar(50) DEFAULT NULL,
  `gateway_id` int(11) NOT NULL DEFAULT 1,
  `plantilla_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `campanas`
--

INSERT INTO `campanas` (`id`, `nombre`, `descripcion`, `plantilla`, `total_envios`, `exitosos`, `fallidos`, `fecha_creacion`, `fecha_ejecucion`, `estado`, `usuario_creacion`, `gateway_id`, `plantilla_id`) VALUES
(78, '08092026 MXC TI L01', NULL, '{nombre} EDMA informa: obligación pendiente con Bco. Solidario. Comuníquese al {tel_eje} o visite www.edma.ec.', 6, 6, 0, '2026-09-14 21:43:45', '2026-09-14 21:43:57', 'completada', 'sistema', 1, NULL),
(79, '15092026 prueba', NULL, '{nombre} EDMA informa: obligación pendiente con Bco. Solidario. Comuníquese al {tel_eje} o visite www.edma.ec.', 6, 6, 0, '2026-09-15 15:35:58', '2026-09-15 15:36:03', 'completada', 'sistema', 1, NULL),
(80, '08092026 MXC TI L01', NULL, '{nombre} EDMA informa: obligación pendiente con Bco. Solidario. Comuníquese al {tel_eje} o visite www.edma.ec.', 6, 6, 0, '2026-09-15 15:43:36', '2026-09-15 15:43:39', 'completada', 'sistema', 1, NULL),
(85, 'Prueba 25092026', NULL, '{nombre},EDMA informa: obligación pendiente con Bco. Solidario. Comuníquese al {tel_eje} o visite www.edma.ec.', 2, 2, 0, '2026-09-25 18:06:25', '2026-09-25 18:06:28', 'completada', 'admin', 1, NULL),
(86, 'Campaña 08/09/2026', NULL, 'EDMA solicita comunicarse con {nombre} por un asunto de Bco. Solidario. Por favor, indíquele llamar al {tel_eje} o visitar www.edma.ec', 6, 6, 0, '2026-09-26 13:50:41', '2026-09-26 13:50:45', 'completada', 'admin', 1, NULL),
(88, '26092026 SLE RF MYVM', NULL, 'EDMA solicita comunicarse con {nombre} por un asunto de Bco. Solidario. Por favor, indíquele llamar al {tel_eje} o visitar www.edma.ec', 102, 102, 0, '2026-09-26 15:31:55', '2026-09-26 15:31:59', 'completada', 'sistema', 1, NULL),
(92, '29092026 DNE TI AMGV', NULL, 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al {tel_eje}', 130, 130, 0, '2026-09-29 20:54:41', '2026-09-29 20:55:59', 'completada', 'admin', 1, NULL),
(113, 'prueba', NULL, 'Hola {nombre}, tenemos una novedad sobre su cuenta ALFANET. Contáctenos al https://wa.me/0984328025', 1, 1, 0, '2026-10-16 23:05:49', '2026-10-16 23:05:52', 'completada', 'epcenteno', 1, NULL),
(123, 'Prueba', NULL, 'Estimado cliente {nombre}, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec. o cumuniquese al {tel_eje}', 2, 2, 0, '2026-11-27 20:12:01', '2026-11-27 20:12:06', 'completada', 'epcenteno', 2, NULL),
(124, 'Prueba', NULL, 'Estimado cliente {nombre} , le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec. o cumuniquese al {tel_eje}', 2, 2, 0, '2026-11-27 20:13:35', '2026-11-27 20:13:39', 'completada', 'epcenteno', 2, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `campana_detalles`
--

CREATE TABLE `campana_detalles` (
  `id` int(11) NOT NULL,
  `campana_id` int(11) NOT NULL,
  `cedente_codigo` varchar(10) DEFAULT NULL,
  `cedente_tipo` varchar(5) DEFAULT NULL,
  `telefono` varchar(20) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `tel_eje` varchar(20) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `estado` enum('pendiente','enviado','fallido','cancelado') DEFAULT 'pendiente',
  `respuesta` text DEFAULT NULL,
  `fecha_envio` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `campana_detalles`
--

INSERT INTO `campana_detalles` (`id`, `campana_id`, `cedente_codigo`, `cedente_tipo`, `telefono`, `nombre`, `tel_eje`, `mensaje`, `estado`, `respuesta`, `fecha_envio`) VALUES
(181, 78, NULL, NULL, '0987047648', 'Geovanny Lema', '0979358368', 'Geovanny Lema EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P5]', '2026-09-14 21:43:57'),
(182, 78, NULL, NULL, '0987738820', 'Kasandra Guacapiña', '0979358368', 'Kasandra Guacapina EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P6]', '2026-09-14 21:44:00'),
(183, 78, NULL, NULL, '0987738820', 'Viviana Caiza', '0979358368', 'Viviana Caiza EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P9]', '2026-09-14 21:44:03'),
(184, 78, NULL, NULL, '0960403358', 'Erika barreno', '0979358368', 'Erika barreno EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P10]', '2026-09-14 21:44:06'),
(185, 78, NULL, NULL, '0979038342', 'Jessica Calvachi', '0979358368', 'Jessica Calvachi EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P11]', '2026-09-14 21:44:09'),
(186, 78, NULL, NULL, '0996442682', 'Mery Vasquez', '0979358368', 'Mery Vasquez EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P5]', '2026-09-14 21:44:44'),
(187, 79, NULL, NULL, '0987047648', 'Geovanny Lema', '0979358368', 'Geovanny Lema EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P5]', '2026-09-15 15:36:03'),
(188, 79, NULL, NULL, '0996420706', 'Kasandra Guacapiña', '0979358368', 'Kasandra Guacapina EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P6]', '2026-09-15 15:36:06'),
(189, 79, NULL, NULL, '0960403358', 'Erika barreno', '0979358368', 'Erika barreno EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P9]', '2026-09-15 15:36:09'),
(190, 79, NULL, NULL, '0979038342', 'Jessica Calvachi', '0979358368', 'Jessica Calvachi EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P10]', '2026-09-15 15:36:13'),
(191, 79, NULL, NULL, '0996442682', 'Mery Vasquez', '0979358368', 'Mery Vasquez EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P11]', '2026-09-15 15:36:16'),
(192, 79, NULL, NULL, '0979358368', 'Elvis Centeno', '0979358368', 'Elvis Centeno EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P5]', '2026-09-15 15:36:17'),
(193, 80, NULL, NULL, '0987047648', 'Geovanny Lema', '0979358368', 'Geovanny Lema EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P5]', '2026-09-15 15:43:39'),
(194, 80, NULL, NULL, '0996420706', 'Kasandra Guacapiña', '0979358368', 'Kasandra Guacapina EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P6]', '2026-09-15 15:43:42'),
(195, 80, NULL, NULL, '0960403358', 'Erika barreno', '0979358368', 'Erika barreno EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P9]', '2026-09-15 15:43:46'),
(196, 80, NULL, NULL, '0996427878', 'Jessica Calvachi', '0979358368', 'Jessica Calvachi EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P10]', '2026-09-15 15:43:49'),
(197, 80, NULL, NULL, '0996442682', 'Mery Vasquez', '0979358368', 'Mery Vasquez EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P11]', '2026-09-15 15:43:52'),
(198, 80, NULL, NULL, '0979358368', 'Elvis Centeno', '0979358368', 'Elvis Centeno EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P5]', '2026-09-15 15:43:53'),
(211, 85, NULL, NULL, '0996442682', 'Mery Vasquez', '0979358368', 'Mery Vasquez,EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P2.3]', '2026-09-25 18:06:28'),
(212, 85, NULL, NULL, '0979358368', 'Elvis Centeno', '0979358368', 'Elvis Centeno,EDMA informa: obligacion pendiente con Bco. Solidario. Comuniquese al 0979358368 o visite www.edma.ec.', 'enviado', 'OK - Enviado [P2.4]', '2026-09-25 18:06:31'),
(213, 86, NULL, NULL, '0996435116', 'Geovanny Lema', '0979358368', 'EDMA solicita comunicarse con Geovanny Lema por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0979358368 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P8.29]', '2026-09-26 13:50:45'),
(214, 86, NULL, NULL, '0960403358', 'Erika barreno', '0979358368', 'EDMA solicita comunicarse con Erika barreno por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0979358368 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P8.29]', '2026-09-26 13:50:48'),
(215, 86, NULL, NULL, '0996427878', 'Jessica Calvachi', '0979358368', 'EDMA solicita comunicarse con Jessica Calvachi por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0979358368 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P8.29]', '2026-09-26 13:50:51'),
(216, 86, NULL, NULL, '0996442682', 'Mery Vasquez', '0979358368', 'EDMA solicita comunicarse con Mery Vasquez por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0979358368 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P8.29]', '2026-09-26 13:50:55'),
(217, 86, NULL, NULL, '0996438168', 'Viviana Caiza', '0979358368', 'EDMA solicita comunicarse con Viviana Caiza por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0979358368 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P8.29]', '2026-09-26 13:50:58'),
(218, 86, NULL, NULL, '0996437552', 'Danilo Chiguano', '0979358368', 'EDMA solicita comunicarse con Danilo Chiguano por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0979358368 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P8.29]', '2026-09-26 13:50:59'),
(302, 88, NULL, NULL, '0987241626', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:31:59'),
(303, 88, NULL, NULL, '0996424920', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:02'),
(304, 88, NULL, NULL, '0983336462', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:05'),
(305, 88, NULL, NULL, '0988873841', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:08'),
(306, 88, NULL, NULL, '0967221976', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:11'),
(307, 88, NULL, NULL, '0994437363', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:13'),
(308, 88, NULL, NULL, '0991871766', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:16'),
(309, 88, NULL, NULL, '0995553882', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:19'),
(310, 88, NULL, NULL, '0984113047', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:22'),
(311, 88, NULL, NULL, '0992120036', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:26'),
(312, 88, NULL, NULL, '0996424920', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:27'),
(313, 88, NULL, NULL, '0984113047', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:30'),
(314, 88, NULL, NULL, '0987672442', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:33'),
(315, 88, NULL, NULL, '0991174456', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:36'),
(316, 88, NULL, NULL, '0991222558', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:40'),
(317, 88, NULL, NULL, '0994437363', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:41'),
(318, 88, NULL, NULL, '0990262296', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:44'),
(319, 88, NULL, NULL, '0992801276', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:47'),
(320, 88, NULL, NULL, '0996424920', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:50'),
(321, 88, NULL, NULL, '0993193856', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:54'),
(322, 88, NULL, NULL, '0963932029', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:55'),
(323, 88, NULL, NULL, '0996079844', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:32:58'),
(324, 88, NULL, NULL, '0961286785', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:01'),
(325, 88, NULL, NULL, '0982614232', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:04'),
(326, 88, NULL, NULL, '0968176140', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:08'),
(327, 88, NULL, NULL, '0980723779', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:09'),
(328, 88, NULL, NULL, '0959716330', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:12'),
(329, 88, NULL, NULL, '0988374628', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:15'),
(330, 88, NULL, NULL, '0978827412', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:18'),
(331, 88, NULL, NULL, '0987565245', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:22'),
(332, 88, NULL, NULL, '0995571641', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:23'),
(333, 88, NULL, NULL, '0990952521', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:26'),
(334, 88, NULL, NULL, '0991790613', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:29'),
(335, 88, NULL, NULL, '0992219477', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:32'),
(336, 88, NULL, NULL, '0992307666', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:36'),
(337, 88, NULL, NULL, '0990242980', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:37'),
(338, 88, NULL, NULL, '0991871766', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:40'),
(339, 88, NULL, NULL, '0994744387', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:43'),
(340, 88, NULL, NULL, '0981826876', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:46'),
(341, 88, NULL, NULL, '0963448337', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:50'),
(342, 88, NULL, NULL, '0963457864', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:51'),
(343, 88, NULL, NULL, '0967205354', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:54'),
(344, 88, NULL, NULL, '0986095981', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:33:57'),
(345, 88, NULL, NULL, '0986827228', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:01'),
(346, 88, NULL, NULL, '0990581463', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:04'),
(347, 88, NULL, NULL, '0990235064', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:05'),
(348, 88, NULL, NULL, '0991908596', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:08'),
(349, 88, NULL, NULL, '0991484005', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:11'),
(350, 88, NULL, NULL, '0978681839', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:15'),
(351, 88, NULL, NULL, '0983506303', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:18'),
(352, 88, NULL, NULL, '0996424920', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:19'),
(353, 88, NULL, NULL, '0969064899', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:22'),
(354, 88, NULL, NULL, '0981765519', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:26'),
(355, 88, NULL, NULL, '0984975145', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:29'),
(356, 88, NULL, NULL, '0980116447', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:32'),
(357, 88, NULL, NULL, '0999351233', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:33'),
(358, 88, NULL, NULL, '0969061561', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:36'),
(359, 88, NULL, NULL, '0984944242', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:40'),
(360, 88, NULL, NULL, '0984771116', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:43'),
(361, 88, NULL, NULL, '0979005963', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:46'),
(362, 88, NULL, NULL, '0986118114', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:47'),
(363, 88, NULL, NULL, '0986335982', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:50'),
(364, 88, NULL, NULL, '0990242980', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:54'),
(365, 88, NULL, NULL, '0967221976', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:34:57'),
(366, 88, NULL, NULL, '0991574897', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:00'),
(367, 88, NULL, NULL, '0993851772', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:01'),
(368, 88, NULL, NULL, '0994494056', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:04'),
(369, 88, NULL, NULL, '0984414003', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:08'),
(370, 88, NULL, NULL, '0983346727', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:11'),
(371, 88, NULL, NULL, '0983989356', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:14'),
(372, 88, NULL, NULL, '0999776360', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:15'),
(373, 88, NULL, NULL, '0968176140', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:18'),
(374, 88, NULL, NULL, '0968669357', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:22'),
(375, 88, NULL, NULL, '0991539600', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:25'),
(376, 88, NULL, NULL, '0982878628', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:28'),
(377, 88, NULL, NULL, '0981116502', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:30'),
(378, 88, NULL, NULL, '0984629471', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:33'),
(379, 88, NULL, NULL, '0993006425', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:36'),
(380, 88, NULL, NULL, '0993706989', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:39'),
(381, 88, NULL, NULL, '0994437363', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:42'),
(382, 88, NULL, NULL, '0967221976', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:44'),
(383, 88, NULL, NULL, '0984762222', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:47'),
(384, 88, NULL, NULL, '0968669357', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:50'),
(385, 88, NULL, NULL, '0994165151', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:53'),
(386, 88, NULL, NULL, '0992628058', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:56'),
(387, 88, NULL, NULL, '0983064635', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:35:58'),
(388, 88, NULL, NULL, '0984997281', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:01'),
(389, 88, NULL, NULL, '0995188780', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:04'),
(390, 88, NULL, NULL, '0996424920', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:07'),
(391, 88, NULL, NULL, '0983346727', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:10'),
(392, 88, NULL, NULL, '0989656568', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:12'),
(393, 88, NULL, NULL, '0992951773', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:15'),
(394, 88, NULL, NULL, '0997480509', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:18'),
(395, 88, NULL, NULL, '0984414003', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:21'),
(396, 88, NULL, NULL, '0099100661', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:25'),
(397, 88, NULL, NULL, '0991006610', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:26'),
(398, 88, NULL, NULL, '0990656240', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:29'),
(399, 88, NULL, NULL, '0985780142', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:32'),
(400, 88, NULL, NULL, '0991574897', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:35'),
(401, 88, NULL, NULL, '0994437363', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:39'),
(402, 88, NULL, NULL, '0967221976', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:40'),
(403, 88, NULL, NULL, '0979358368', 'MUÑOZ ANDRADE XAVIER STALIN', '0967221976', 'EDMA solicita comunicarse con MUNOZ ANDRADE XAVIER STALIN por un asunto de Bco. Solidario. Por favor, indiquele llamar al 0967221976 o visitar www.edma.ec', 'enviado', 'OK - Enviado [P5.17]', '2026-09-26 15:36:43'),
(407, 92, NULL, NULL, '0979358368', 'Elvis Centeno', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:55:59'),
(408, 92, NULL, NULL, '0982169409', 'ANA MARIA GUZMAN VILLAMARIN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:03'),
(409, 92, NULL, NULL, '0999793324', 'ACOSTA LILIAN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:56:06'),
(410, 92, NULL, NULL, '0990209382', 'GARCIA FREDDY', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:09'),
(411, 92, NULL, NULL, '0961076584', 'MANZANO AMABLE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:12'),
(412, 92, NULL, NULL, '0996580832', 'NARANJO ELIZABE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:14'),
(413, 92, NULL, NULL, '0983846203', 'MAYORGA JANETH', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:17'),
(414, 92, NULL, NULL, '0983913325', 'ANDRANGO LILIAN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:56:20'),
(415, 92, NULL, NULL, '0997812966', 'CASTILLO BLADIMIR', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:23'),
(416, 92, NULL, NULL, '0978678057', 'FRANCO JUAN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:26'),
(417, 92, NULL, NULL, '0985170068', 'MERO JACQUELINE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:28'),
(418, 92, NULL, NULL, '0987284207', 'CORREDORES BELEN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:31'),
(419, 92, NULL, NULL, '0992566406', 'BAZANTES BELEN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:56:34'),
(420, 92, NULL, NULL, '0939410259', 'BAJANA JOEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:37'),
(421, 92, NULL, NULL, '0983074483', 'VILLARREAL PAUL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:40'),
(422, 92, NULL, NULL, '0988905203', 'MEDINA LEONARDO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:42'),
(423, 92, NULL, NULL, '0981402810', 'MAISINCHO FERN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:45'),
(424, 92, NULL, NULL, '0991221128', 'SUAREZ ABEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:56:48'),
(425, 92, NULL, NULL, '0999611135', 'CUSQUILLO MARIB', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:51'),
(426, 92, NULL, NULL, '0989114861', 'DIAZ MARIA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:55'),
(427, 92, NULL, NULL, '0992662839', 'VILLACIS RAUL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:56:56'),
(428, 92, NULL, NULL, '0981806565', 'RIZZO JULIO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:56:59'),
(429, 92, NULL, NULL, '0988665162', 'LOPEZ JESSENIA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:57:02'),
(430, 92, NULL, NULL, '0980641061', 'MOLINA JACQUELIN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:06'),
(431, 92, NULL, NULL, '0992020085', 'BERMEO RAMIRO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:09'),
(432, 92, NULL, NULL, '0995469557', 'BAUTISTA MIGUE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:10'),
(433, 92, NULL, NULL, '0939668886', 'SANCHEZ ANGE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:13'),
(434, 92, NULL, NULL, '0988627047', 'PESANTEZ ALFON', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:57:17'),
(435, 92, NULL, NULL, '0939992926', 'CEDENO ONOFRE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:20'),
(436, 92, NULL, NULL, '0968114239', 'ARREAGA A', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:23'),
(437, 92, NULL, NULL, '0958723641', 'FARIAS ALEXANDE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:24'),
(438, 92, NULL, NULL, '0969002965', 'SANCHEZ BLADIMI', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:28'),
(439, 92, NULL, NULL, '0994562132', 'LOPEZ ALFREDO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:57:31'),
(440, 92, NULL, NULL, '0969093197', 'ESPINALES RAMON', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:34'),
(441, 92, NULL, NULL, '0993438952', 'GONZALEZ ESTEBAN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:37'),
(442, 92, NULL, NULL, '0996778971', 'MERCHAN ROBINSON', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:38'),
(443, 92, NULL, NULL, '0960702506', 'VARGAS MAGDALENA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:42'),
(444, 92, NULL, NULL, '0999061516', 'PALACIOS ALEXA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:57:45'),
(445, 92, NULL, NULL, '0994213475', 'ORDONEZ ELIZABET', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:48'),
(446, 92, NULL, NULL, '0997215800', 'QUINDE ANDRES', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:51'),
(447, 92, NULL, NULL, '0981748853', 'MAILA OMAR', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:57:52'),
(448, 92, NULL, NULL, '0998609796', 'ANDRADE DENNI', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:57:56'),
(449, 92, NULL, NULL, '0985382539', 'ANDRADE GUILLERMO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:57:59'),
(450, 92, NULL, NULL, '0959852069', 'CEREZO ROSARIO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:02'),
(451, 92, NULL, NULL, '0980780297', 'PLAZA ENRIQUE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:05'),
(452, 92, NULL, NULL, '0983318365', 'RODRIGUEZ FERN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:07'),
(453, 92, NULL, NULL, '0992925016', 'PROANO ESTEFANI', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:10'),
(454, 92, NULL, NULL, '0969993522', 'CEDENO FAVIANA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:58:13'),
(455, 92, NULL, NULL, '0989092637', 'PADILLA EFRAIN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:16'),
(456, 92, NULL, NULL, '0958988121', 'ESCOBAR CRISTINA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:19');
INSERT INTO `campana_detalles` (`id`, `campana_id`, `cedente_codigo`, `cedente_tipo`, `telefono`, `nombre`, `tel_eje`, `mensaje`, `estado`, `respuesta`, `fecha_envio`) VALUES
(457, 92, NULL, NULL, '0961883464', 'CASTANEDA JOSE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:21'),
(458, 92, NULL, NULL, '0963818892', 'LEON DAVID', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:24'),
(459, 92, NULL, NULL, '0962760126', 'ARIAS JACQUELINE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:58:27'),
(460, 92, NULL, NULL, '0999038453', 'ALBAN BELEN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:30'),
(461, 92, NULL, NULL, '0960915603', 'FONSECA RAQUEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:33'),
(462, 92, NULL, NULL, '0988067747', 'LOOR ELIZABETH', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:35'),
(463, 92, NULL, NULL, '0994477194', 'GUAMANQUISHPE NELSON', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:38'),
(464, 92, NULL, NULL, '0997087751', 'SANCHEZ MIGUEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:58:41'),
(465, 92, NULL, NULL, '0939476058', 'VINCES ANDRES', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:44'),
(466, 92, NULL, NULL, '0984305983', 'VILLACIS V', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:47'),
(467, 92, NULL, NULL, '0995330846', 'BORJA MARISOL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:49'),
(468, 92, NULL, NULL, '0992097772', 'VERA MERCEDES', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:58:52'),
(469, 92, NULL, NULL, '0967441781', 'ANDRADE ROLANDO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:58:55'),
(470, 92, NULL, NULL, '0983942212', 'DEL ARTURO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:58:58'),
(471, 92, NULL, NULL, '0984600968', 'HEREDIA ALEXANDR', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:01'),
(472, 92, NULL, NULL, '0982169409', 'ANA MARIA GUZMAN VILLAMARIN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:03'),
(473, 92, NULL, NULL, '0992818088', 'LOJA PAOLA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:06'),
(474, 92, NULL, NULL, '0995447462', 'FIGUEROA KATE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:59:09'),
(475, 92, NULL, NULL, '0995637620', 'ANDRADE JAVIER', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:12'),
(476, 92, NULL, NULL, '0960439233', 'MACIAS DAVID', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:16'),
(477, 92, NULL, NULL, '0995973745', 'ALARCON JOEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:17'),
(478, 92, NULL, NULL, '0987757296', 'VERA ALEXANDRA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:20'),
(479, 92, NULL, NULL, '0984479000', 'MONTERO WLADI', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:59:23'),
(480, 92, NULL, NULL, '0987321794', 'BENITEZ ALEJAND', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:27'),
(481, 92, NULL, NULL, '0969060635', 'TUPIZA ELIZABETH', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:30'),
(482, 92, NULL, NULL, '0983371337', 'COLOMA ERNESTINA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:31'),
(483, 92, NULL, NULL, '0988414882', 'SALCEDO JOSE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:34'),
(484, 92, NULL, NULL, '0988806331', 'ROJAS AMELIA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:59:37'),
(485, 92, NULL, NULL, '0984470754', 'PILICITA ANDRES', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:41'),
(486, 92, NULL, NULL, '0990256076', 'CHIRIGUAYA SULA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:44'),
(487, 92, NULL, NULL, '0969685371', 'ORTIZ ANGEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:45'),
(488, 92, NULL, NULL, '0997824331', 'MACIAS VICTORIA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:48'),
(489, 92, NULL, NULL, '0993674412', 'PIN STEVEN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 20:59:51'),
(490, 92, NULL, NULL, '0987219165', 'HERRAES EFREN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:55'),
(491, 92, NULL, NULL, '0960467828', 'TIGUA MONSERRA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 20:59:58'),
(492, 92, NULL, NULL, '0981742781', 'VELEZ KARINA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 20:59:59'),
(493, 92, NULL, NULL, '0994632120', 'MEDINA VANES', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:02'),
(494, 92, NULL, NULL, '0999967566', 'DELGADO BRAYAN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:00:06'),
(495, 92, NULL, NULL, '0995574132', 'DELGADO JOSE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:09'),
(496, 92, NULL, NULL, '0987884210', 'RODRIGUEZ YE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:12'),
(497, 92, NULL, NULL, '0996483424', 'MUNOZ EDUARDO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:13'),
(498, 92, NULL, NULL, '0994393730', 'RODRIGUEZ MILENA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:16'),
(499, 92, NULL, NULL, '0991840721', 'PIHUAVE JU', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:00:20'),
(500, 92, NULL, NULL, '0939793111', 'MOSQUERA JOEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:23'),
(501, 92, NULL, NULL, '0998591458', 'CONTRERAS DAVID', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:26'),
(502, 92, NULL, NULL, '0983541396', 'MARTILLO MAR', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:27'),
(503, 92, NULL, NULL, '0959534287', 'URGILES REDENTOR', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:31'),
(504, 92, NULL, NULL, '0959027550', 'MOREIRA ISABEL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:00:34'),
(505, 92, NULL, NULL, '0990906170', 'GUTIERREZ ALEXA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:37'),
(506, 92, NULL, NULL, '0996799336', 'SILVA JANETH', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:40'),
(507, 92, NULL, NULL, '0962988830', 'OROZCO ALFREDO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:41'),
(508, 92, NULL, NULL, '0961560401', 'PENARANDA ANGE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:45'),
(509, 92, NULL, NULL, '0989962990', 'CRUZ VERONICA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:00:48'),
(510, 92, NULL, NULL, '0996742538', 'UNDA ISOLINA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:51'),
(511, 92, NULL, NULL, '0994092163', 'DONOSO MICHELLE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:54'),
(512, 92, NULL, NULL, '0987436200', 'LOPEZ BEATRIZ', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:00:55'),
(513, 92, NULL, NULL, '0998788509', 'MORA BEATRIZ', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:00:59'),
(514, 92, NULL, NULL, '0995796957', 'BARAHONA AL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:01:02'),
(515, 92, NULL, NULL, '0984056433', 'LUCERO MARIELA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:05'),
(516, 92, NULL, NULL, '0988744750', 'ROBLES ANTONIO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:08'),
(517, 92, NULL, NULL, '0990078777', 'PAZMINO WLADIM', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:10'),
(518, 92, NULL, NULL, '0967312702', 'CARVACHE ALBER', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:13'),
(519, 92, NULL, NULL, '0999580078', 'VEGA ORLANDO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:01:16'),
(520, 92, NULL, NULL, '0982249331', 'ASANZA PATRICIO', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:19'),
(521, 92, NULL, NULL, '0979764229', 'YEPEZ ALEJANDR', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:22'),
(522, 92, NULL, NULL, '0961603593', 'GARCIA MANUELA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:24'),
(523, 92, NULL, NULL, '0992476943', 'LOOR RENE', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:27'),
(524, 92, NULL, NULL, '0999472017', 'BENITEZ VANESSA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:01:30'),
(525, 92, NULL, NULL, '0986238362', 'ERIQUE STEFANN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:33'),
(526, 92, NULL, NULL, '0991575785', 'MENDOZA KATHERI', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:36'),
(527, 92, NULL, NULL, '0987433015', 'PAZMINO EST', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:38'),
(528, 92, NULL, NULL, '0994075851', 'GUADAMUD EL', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:41'),
(529, 92, NULL, NULL, '0998678432', 'RAMIREZ JOHANNA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:01:44'),
(530, 92, NULL, NULL, '0958979819', 'ERAS VALENTIN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:47'),
(531, 92, NULL, NULL, '0990921054', 'IDROVO ODALIA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:50'),
(532, 92, NULL, NULL, '0978830502', 'YELA JOHANNA', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:01:52'),
(533, 92, NULL, NULL, '0968103564', 'ALMEIDA ALEJAND', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:01:55'),
(534, 92, NULL, NULL, '0983003789', 'VILLARRUEL GER', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.3] [GW1]', '2026-09-29 21:01:58'),
(535, 92, NULL, NULL, '0939410093', 'AVILA STEVEN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.1] [GW1]', '2026-09-29 21:02:01'),
(536, 92, NULL, NULL, '0982169409', 'ANA MARIA GUZMAN VILLAMARIN', '0982169409', 'Estimado cliente, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec o cumuniquese al 0982169409', 'enviado', 'OK - Enviado [P1.2] [GW1]', '2026-09-29 21:02:04'),
(1699, 113, NULL, NULL, '0979358368', 'Elvis Centeno', '', 'Hola Elvis Centeno, tenemos una novedad sobre su cuenta ALFANET. Contactenos al https://wa.me/0984328025', 'enviado', 'OK - Enviado [P8.29] [GW1]', '2026-10-16 23:05:52'),
(13210, 123, NULL, NULL, '0979358368', 'Elvis', '0979358368', 'Estimado cliente Elvis, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec. o cumuniquese al 0979358368', 'enviado', 'OK - Enviado [P1.1] [GW2]', '2026-11-27 20:12:06'),
(13211, 123, NULL, NULL, '0996448682', 'Mery', '0979358368', 'Estimado cliente Mery, le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec. o cumuniquese al 0979358368', 'enviado', 'OK - Enviado [P1.2] [GW2]', '2026-11-27 20:12:09'),
(13212, 124, NULL, NULL, '0979358368', 'Elvis', '0979358368', 'Estimado cliente Elvis , le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec. o cumuniquese al 0979358368', 'enviado', 'OK - Enviado [P1.1] [GW2]', '2026-11-27 20:13:40'),
(13213, 124, NULL, NULL, '0996448682', 'Mery', '0979358368', 'Estimado cliente Mery , le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec. o cumuniquese al 0979358368', 'enviado', 'OK - Enviado [P1.2] [GW2]', '2026-11-27 20:13:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cedentes`
--

CREATE TABLE `cedentes` (
  `id` int(11) NOT NULL,
  `codigo` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `cupo_diario` int(11) DEFAULT 0,
  `prioridad` int(11) DEFAULT 1,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cedentes`
--

INSERT INTO `cedentes` (`id`, `codigo`, `nombre`, `cupo_diario`, `prioridad`, `activo`, `created_at`) VALUES
(1, 'SLE', 'Solidario Edma', 4000, 1, 1, '2026-09-22 17:54:28'),
(2, 'SLC', 'Solidario Cobrosec', 3500, 2, 1, '2026-09-22 17:54:28'),
(3, 'DNE', 'Diners Edma', 3000, 2, 1, '2026-09-22 17:54:28'),
(4, 'MXE', 'Marcimex Edma', 2500, 3, 1, '2026-09-22 17:54:28'),
(5, 'MXC', 'Marcimex Cobrosec', 2500, 3, 1, '2026-09-22 17:54:28'),
(6, 'ETC', 'Etafashion', 2000, 4, 1, '2026-09-22 17:54:28'),
(7, 'RMC', 'RM', 2500, 3, 1, '2026-09-22 17:54:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chips`
--

CREATE TABLE `chips` (
  `id` int(11) NOT NULL,
  `numero` varchar(15) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `tipo_uso` enum('PERSONAL','SISTEMA','AUTOMATICO') DEFAULT 'PERSONAL',
  `gateway_id` int(11) NOT NULL DEFAULT 1,
  `uso` enum('sms','ivr','ambos') NOT NULL DEFAULT 'ambos',
  `puerto` int(11) DEFAULT NULL,
  `ejecutivo` varchar(100) DEFAULT NULL,
  `cedula_ejecutivo` varchar(20) DEFAULT NULL,
  `detalle_uso` varchar(200) DEFAULT NULL,
  `activo_equipo` tinyint(1) DEFAULT 1,
  `propietario` enum('EMPRESA','PERSONAL') DEFAULT 'EMPRESA',
  `operadora` varchar(50) DEFAULT NULL,
  `plan_sms` tinyint(1) DEFAULT 0,
  `tiene_plan_minutos` tinyint(1) DEFAULT 0,
  `cant_mensajes` int(11) DEFAULT 0,
  `cant_minutos` int(11) DEFAULT 0,
  `categoria` enum('TEL_EMPRESA','TEL_PERSONAL','WP_ACTIVO','WP_INACTIVO') DEFAULT 'TEL_EMPRESA',
  `notas` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `chips`
--

INSERT INTO `chips` (`id`, `numero`, `codigo`, `tipo_uso`, `gateway_id`, `uso`, `puerto`, `ejecutivo`, `cedula_ejecutivo`, `detalle_uso`, `activo_equipo`, `propietario`, `operadora`, `plan_sms`, `tiene_plan_minutos`, `cant_mensajes`, `cant_minutos`, `categoria`, `notas`, `created_at`, `updated_at`) VALUES
(1, '0996044281', 'CHIP-0001', 'PERSONAL', 1, 'ambos', NULL, 'GUZMAN VILLANARIN ANA MARIA', '1716747512', 'SMS Y NOTIFICACIONES ABOGADO', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', '', '2026-09-21 10:28:53', '2026-11-28 09:53:57'),
(2, '0992711457', 'CHIP-0002', 'PERSONAL', 1, 'ambos', NULL, 'ANA MARIA GUZMAN VILLAMARIN', '1716747512', 'MASIVOS', 1, 'EMPRESA', 'MOVISTAR', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(3, '0982169409', 'CHIP-0003', 'PERSONAL', 1, 'ambos', NULL, 'ANA MARIA GUZMAN VILLAMARIN', '1716747512', 'PAGOS Y GRUPO EMPRESA', 1, 'PERSONAL', 'CNT', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(4, '0985348431', 'CHIP-0004', 'PERSONAL', 1, 'ambos', NULL, 'MAYRA VIVIANA CAIZA ASIMBAYA', '1721447454', 'PAGOS EDMA Y GRUPO EMPRESA', 1, 'PERSONAL', 'CLARO', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(5, '0999705194', 'CHIP-0005', 'PERSONAL', 1, 'ambos', NULL, 'MAYRA VIVIANA CAIZA ASIMBAYA', '1721447454', 'PAGOS COBROSEC Y GRUPO EMPRESA', 1, 'PERSONAL', 'MOVISTAR', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(6, '0995159368', 'CHIP-0006', 'PERSONAL', 1, 'ambos', NULL, 'MAYRA VIVIANA CAIZA ASIMBAYA', '1721447454', 'MASIVOS EDMA', 0, 'PERSONAL', 'TUENTI', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(7, '0984682454', 'CHIP-0007', 'PERSONAL', 1, 'ambos', NULL, 'MAYRA VIVIANA CAIZA ASIMBAYA', '1721447454', 'MASIVOS EDMA', 0, 'PERSONAL', 'TUENTI', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(8, '0978721005', 'CHIP-0008', 'PERSONAL', 1, 'ambos', NULL, 'MAYRA VIVIANA CAIZA ASIMBAYA', '1721447454', 'MASIVOS COBROSEC', 0, 'PERSONAL', 'TUENTI', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(9, '0999206989', 'CHIP-0009', 'PERSONAL', 1, 'ambos', NULL, 'MAYRA VIVIANA CAIZA ASIMBAYA', '1721447454', 'MASIVOS COBROSEC', 0, 'PERSONAL', 'TUENTI', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(10, '0996438168', 'CHIP-0010', 'PERSONAL', 1, 'ambos', NULL, 'MAYRA VIVIANA CAIZA ASIMBAYA', '1721447454', 'SMS - COBROSEC -EDMA', 1, 'PERSONAL', 'CNT', 1, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(11, '0995042343', 'CHIP-0011', 'PERSONAL', 1, 'ambos', NULL, 'KASANDRA ELIZABETH GUACAPIÑA AGUIRRE ', '1727646372', 'MASIVOS', 0, 'PERSONAL', 'MOVISTAR', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(12, '0992990244', 'CHIP-0012', 'PERSONAL', 1, 'ambos', NULL, 'KASANDRA ELIZABETH GUACAPIÑA AGUIRRE ', '1727646372', 'MASIVOS', 1, 'PERSONAL', 'MOVISTAR', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(13, '0983244136', 'CHIP-0013', 'PERSONAL', 1, 'ambos', NULL, 'KASANDRA ELIZABETH GUACAPIÑA AGUIRRE ', '1727646372', 'MASIVOS', 0, 'PERSONAL', 'MOVISTAR', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(14, '0996420706', 'CHIP-0014', 'PERSONAL', 1, 'ambos', NULL, 'KASANDRA ELIZABETH GUACAPIÑA AGUIRRE ', '1727646372', 'SMS Y MASIVOS', 1, 'PERSONAL', 'CNT', 1, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(15, '0998726623', 'CHIP-0015', 'PERSONAL', 1, 'ambos', NULL, 'KASANDRA ELIZABETH GUACAPIÑA AGUIRRE ', '1727646372', 'PAGOS Y GRUPO EMPRESA', 1, 'EMPRESA', 'MOVISTAR', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(16, '0998844234', 'CHIP-0016', 'PERSONAL', 1, 'ambos', NULL, 'KASANDRA ELIZABETH GUACAPIÑA AGUIRRE ', '1727646372', 'PAGOS', 0, 'EMPRESA', 'TUENTI', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(17, '0979038342', 'CHIP-0017', 'PERSONAL', 1, 'ambos', NULL, 'JESSICA EUGENIA CALVACHI CHANGO', '1722529300', 'PAGOS', 1, 'PERSONAL', 'TUENTI', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(18, '0995114144', 'CHIP-0018', 'PERSONAL', 1, 'ambos', NULL, 'JESSICA EUGENIA CALVACHI CHANGO', '1722529300', 'MASIVOS', 0, 'EMPRESA', 'MOVISTAR', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(19, '0998613146', 'CHIP-0019', 'PERSONAL', 1, 'ambos', NULL, 'JESSICA EUGENIA CALVACHI CHANGO', '1722529300', 'MASIVOS', 0, 'EMPRESA', 'MOVISTAR', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(20, '0984078475', 'CHIP-0020', 'PERSONAL', 1, 'ambos', NULL, 'JESSICA EUGENIA CALVACHI CHANGO', '1722529300', 'MASIVOS', 0, 'EMPRESA', 'TUENTI', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(21, '0960562262', 'CHIP-0021', 'PERSONAL', 1, 'ambos', NULL, 'JESSICA EUGENIA CALVACHI CHANGO', '1722529300', 'MASIVOS', 1, 'EMPRESA', 'CNT', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(22, '0996427878', 'CHIP-0022', 'PERSONAL', 1, 'ambos', NULL, 'JESSICA EUGENIA CALVACHI CHANGO', '1722529300', 'SMS NO SIRVE WP', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(23, '0982125269', 'CHIP-0023', 'PERSONAL', 1, 'ambos', NULL, 'DANILO DAMIAN CHIGUANO QUEZADA', '1727896274', 'PAGOS', 1, 'EMPRESA', 'CNT', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(24, '0996437552', 'CHIP-0024', 'PERSONAL', 1, 'ambos', NULL, 'DANILO DAMIAN CHIGUANO QUEZADA', '1727896274', 'SMS NO ACTIVADO WP', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(25, '0987207719', 'CHIP-0025', 'PERSONAL', 1, 'ambos', NULL, 'DANILO DAMIAN CHIGUANO QUEZADA', '1727896274', 'MASIVOS', 0, 'EMPRESA', 'MOVISTAR', 0, 0, 0, 0, 'TEL_EMPRESA', '', '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(26, '0983058237', 'CHIP-0026', 'PERSONAL', 1, 'ambos', NULL, 'DANILO DAMIAN CHIGUANO QUEZADA', '1727896274', 'MASIVOS', 0, 'EMPRESA', 'MOVISTAR', 0, 0, 0, 0, 'TEL_EMPRESA', 'Bloqueado', '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(27, '0963289065', 'CHIP-0027', 'PERSONAL', 1, 'ambos', NULL, 'DANILO DAMIAN CHIGUANO QUEZADA', '1727896274', 'MASIVOS - CEL ERICA', 1, 'EMPRESA', 'TUENTI', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(28, '0960562345', 'CHIP-0028', 'PERSONAL', 1, 'ambos', NULL, 'DANILO DAMIAN CHIGUANO QUEZADA', '1727896274', 'MASIVOS', 0, 'PERSONAL', 'CNT', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(29, '0960403358', 'CHIP-0029', 'PERSONAL', 1, 'ambos', NULL, 'ERICA EUGENIA BARRENO ALBUJA', '1714898754', 'SUPERVISION - GRUPOS', 1, 'EMPRESA', 'CNT', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(30, '0962240106', 'CHIP-0030', 'PERSONAL', 1, 'ambos', NULL, 'ERICA EUGENIA BARRENO ALBUJA', '1714898754', 'PAGOS COBROSEC', 1, 'EMPRESA', 'CNT', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(31, '0996157752', '3771F', 'PERSONAL', 1, 'ambos', NULL, 'BARRENO ALBUJA ERICA BIVIANA', '1714898754', 'SMS Y MASIVOS COBROSEC TT', 1, 'EMPRESA', 'CNT', 1, 1, 150, 0, 'TEL_EMPRESA', '', '2026-09-21 10:28:53', '2026-11-28 11:04:48'),
(32, '0960252705', 'CHIP-0032', 'PERSONAL', 1, 'ambos', NULL, 'ERICA EUGENIA BARRENO ALBUJA', '1714898754', 'PAGOS EDMA', 1, 'PERSONAL', 'CNT', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(33, '0996582013', 'CHIP-0033', 'PERSONAL', 1, 'ambos', NULL, 'ERICA EUGENIA BARRENO ALBUJA', '1714898754', 'MASIVOS COBROSEC FAMILIAR', 1, 'PERSONAL', 'CNT', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(34, '0987865494', 'CHIP-0034', 'PERSONAL', 1, 'ambos', NULL, 'ELIAS GEOVANNY LEMA TINTIN', '1721268637', 'PAGOS Y CONTACTO CLIENTES', 1, 'EMPRESA', 'TUENTI', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(35, '0987047648', 'CHIP-0035', 'PERSONAL', 1, 'ambos', NULL, 'ELIAS GEOVANNY LEMA TINTIN', '1721268637', 'PAGOS Y CONTACTO CLIENTES', 1, 'EMPRESA', 'MOVISTAR', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(36, '0996435116', 'CHIP-0036', 'PERSONAL', 1, 'ambos', NULL, 'ELIAS GEOVANNY LEMA TINTIN', '1721268637', 'SMS', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(37, '0996435169', '7131F', 'PERSONAL', 1, 'ambos', NULL, 'LEMA TINTIN ELIAS GEOVANNY', '1721268637', 'SMS', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', '', '2026-09-21 10:28:53', '2026-11-28 09:50:14'),
(38, '0996877465', 'CHIP-0038', 'PERSONAL', 1, 'ambos', NULL, 'ELIAS GEOVANNY LEMA TINTIN', '1721268637', 'MASIVOS', 0, 'EMPRESA', 'CNT', 0, 0, 0, 0, 'TEL_EMPRESA', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(39, '0987847576', 'CHIP-0039', 'PERSONAL', 1, 'ambos', NULL, 'ELIAS GEOVANNY LEMA TINTIN', '1721268637', 'MASIVOS', 1, 'PERSONAL', 'MOVISTAR', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(40, '0983712448', 'CHIP-0040', 'PERSONAL', 1, 'ambos', NULL, 'ELIAS GEOVANNY LEMA TINTIN', '1721268637', 'MASIVOS', 1, 'PERSONAL', 'TUENTI', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(41, '0967221976', 'CHIP-0041', 'PERSONAL', 1, 'ambos', NULL, 'MERY YOLANDA VASQUEZ MOLINA', '1713780821', 'PAGOS CLIENTES Y GRUPO DE TRABAJO SMS CHIP PERSONAL', 1, 'PERSONAL', 'CLARO', 1, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(42, '0996442682', '7214F', 'PERSONAL', 1, 'ambos', NULL, 'VASQUEZ MOLINA MERY YOLANDA', '1713780821', 'SMS Y MASIVOS WP', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', '', '2026-09-21 10:28:53', '2026-11-28 09:54:20'),
(43, '0993113003', 'CHIP-0043', 'PERSONAL', 1, 'ambos', NULL, 'MERY YOLANDA VASQUEZ MOLINA', '1713780821', 'PAGOS CLIENTES Y SMS CHIP PERSONAL', 0, 'PERSONAL', 'CLARO', 0, 0, 0, 0, 'TEL_PERSONAL', NULL, '2026-09-21 10:28:53', '2026-10-09 10:15:09'),
(44, '0996409073', 'CHIP-0044', 'PERSONAL', 1, 'ambos', NULL, 'ERICA BIVIANA BARRENO ALBUJA', '1714898754', 'SMS Y WHATSAPP', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', '', '2026-10-06 17:40:11', '2026-10-09 10:09:58'),
(45, '0996288457', '5845F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 96, 0, 'WP_INACTIVO', 'Saldo 29.511,33', '2026-10-09 10:17:20', '2026-11-28 11:00:58'),
(57, '0996096588', '5852F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 100, 0, 'TEL_EMPRESA', 'Saldo 29.969,98', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(58, '0996288301', '5829F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'IVR', 1, 'EMPRESA', 'CNT', 1, 0, 0, 0, 'TEL_EMPRESA', '', '2026-10-09 10:19:53', '2026-10-09 10:19:53'),
(59, '0996288348', '5837F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 98, 0, 'TEL_EMPRESA', 'Saldo 29.577,33', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(60, '0996168661', '5811F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 97, 0, 'TEL_EMPRESA', 'Saldo 29.516,00', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(61, '0962332485', '5795F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 100, 0, 'TEL_EMPRESA', 'Saldo 29.606,65', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(62, '0996088999', '5787F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 100, 0, 'TEL_EMPRESA', 'Saldo 29.014,66', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(63, '0996089215', '5761F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'IVR', 1, 'EMPRESA', 'CNT', 1, 1, 1500, 0, 'TEL_EMPRESA', 'CENTRAL TELEF 1', '2026-10-09 10:19:53', '2026-11-28 10:49:52'),
(64, '0996089012', '5977F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 1498, 0, 'TEL_EMPRESA', 'Saldo 13.835,02', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(65, '0996101800', '5779F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 199, 0, 'TEL_EMPRESA', 'Saldo 29.047,85', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(66, '0996168648', '5803F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 100, 0, 'TEL_EMPRESA', 'Saldo 29.558,52', '2026-10-09 10:19:53', '2026-11-28 11:00:58'),
(67, '0996129300', '1972F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 29.711,55', '2026-11-27 12:28:00', '2026-11-28 11:00:58'),
(68, '0996097074', '2630F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 29.725,68', '2026-11-27 12:31:48', '2026-11-28 11:00:58'),
(161, '0962330352', '5707F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 98, 0, 'TEL_EMPRESA', 'Saldo 29.526,18', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(162, '0996091958', '3361F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 199, 0, 'TEL_EMPRESA', 'Saldo 29.253,28', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(163, '0996118046', '2004F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 29.048,71', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(164, '0996135211', '8406F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 28.944,08', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(165, '0996139208', '1956F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 28.769,60', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(166, '0996128080', '1980F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 29.011,80', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(167, '0962330167', '5699F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 29.522,28', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(168, '0996114793', '1931F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 28.751,87', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(169, '0996127955', '1998F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 98, 0, 'TEL_EMPRESA', 'Saldo 28.759,02', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(170, '0996288369', '5657F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 29.509,62', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(171, '0996091371', '3395F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 199, 0, 'TEL_EMPRESA', 'Saldo 28.750,92', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(172, '0996143837', '2061F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 28.765,51', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(173, '0996143191', '2053F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 99, 0, 'TEL_EMPRESA', 'Saldo 28.733,48', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(174, '0996138425', '1964F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 94, 0, 'TEL_EMPRESA', 'Saldo 28.746,68', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(175, '0996142877', '2020F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 94, 0, 'TEL_EMPRESA', 'Saldo 28.773,55', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(176, '0996143107', '2038F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 94, 0, 'TEL_EMPRESA', 'Saldo 28.732,35', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(177, '0996117879', '1949F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 98, 0, 'TEL_EMPRESA', 'Saldo 29.606,06', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(178, '0996084317', '2046F', 'SISTEMA', 1, 'ivr', NULL, NULL, NULL, 'CENTRAL TELEF 2', 1, 'EMPRESA', 'CNT', 1, 1, 93, 0, 'TEL_EMPRESA', 'Saldo 28.748,33', '2026-11-27 12:46:45', '2026-11-28 11:00:58'),
(180, '09960392909', '9177F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'GESTION LLAMADAS', 0, 'EMPRESA', 'CNT', 1, 1, 1500, 0, 'TEL_EMPRESA', 'CENTRAL TELEF 1', '2026-11-28 10:20:27', '2026-11-28 10:47:30'),
(181, '0996436851', '9151F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 1', 1, 'EMPRESA', 'CNT', 1, 1, 1500, 0, 'TEL_EMPRESA', 'Saldo 14.988,33', '2026-11-28 10:54:41', '2026-11-28 10:54:41'),
(182, '0996423487', '9144F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 1', 1, 'EMPRESA', 'CNT', 1, 1, 1500, 0, 'TEL_EMPRESA', 'Saldo 14.982,28', '2026-11-28 10:54:41', '2026-11-28 10:54:41'),
(183, '0996198132', '9136F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 1', 1, 'EMPRESA', 'CNT', 1, 1, 1500, 0, 'TEL_EMPRESA', 'Saldo 15.000,00', '2026-11-28 10:54:41', '2026-11-28 10:54:41'),
(184, '0996443918', '9169F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 1', 1, 'EMPRESA', 'CNT', 1, 1, 1500, 0, 'TEL_EMPRESA', 'Saldo 14.990,83', '2026-11-28 10:54:41', '2026-11-28 10:54:41'),
(185, '0996443868', '7230F', 'SISTEMA', 1, 'ambos', NULL, NULL, NULL, 'CENTRAL TELEF 1', 1, 'EMPRESA', 'CNT', 1, 1, 1500, 0, 'TEL_EMPRESA', 'Saldo 14.982,28', '2026-11-28 10:54:41', '2026-11-28 10:54:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chips_ejecutivos`
--

CREATE TABLE `chips_ejecutivos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `area` varchar(50) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ejecutivos`
--

CREATE TABLE `ejecutivos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `cedente_id` int(11) DEFAULT NULL,
  `cupo_diario` int(11) DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gateways`
--

CREATE TABLE `gateways` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `ip` varchar(50) NOT NULL,
  `puerto` int(11) NOT NULL DEFAULT 80,
  `tunel_host` varchar(255) DEFAULT NULL,
  `tunel_port` int(11) NOT NULL,
  `usuario_api` varchar(50) DEFAULT NULL,
  `password_api` varchar(255) DEFAULT NULL,
  `modelo` varchar(50) DEFAULT 'OpenVox',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `prioridad` int(11) NOT NULL DEFAULT 1,
  `notas` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `gateways`
--

INSERT INTO `gateways` (`id`, `nombre`, `ip`, `puerto`, `tunel_host`, `tunel_port`, `usuario_api`, `password_api`, `modelo`, `activo`, `prioridad`, `notas`, `created_at`, `updated_at`) VALUES
(1, 'Gateway 1', '192.168.5.202', 80, 'gw1.cobrosec.ec', 80, 'api_user', 'Cobros*001', 'OpenVox VoxStack', 1, 1, 'Gateway existente — 7 chips MOVISTAR', '2026-09-26 12:05:49', '2026-10-14 09:37:55'),
(2, 'Gateway 2', '192.168.5.203', 80, 'gw2.cobrosec.ec', 80, 'smsedmauser', 'Edm@2o24', 'OpenVox VoxStack', 1, 2, 'Gateway nuevo — 20 chips (en instalación)', '2026-09-26 12:05:49', '2026-11-27 16:09:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ivr_campanas`
--

CREATE TABLE `ivr_campanas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `prioridad` int(11) DEFAULT 2,
  `plantilla_id` int(11) NOT NULL,
  `texto_custom` text DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `fecha_fin` date NOT NULL,
  `hora_fin` time NOT NULL,
  `estado` enum('pendiente','ejecutando','pausada','finalizada') DEFAULT 'ejecutando',
  `dial_seg` int(11) NOT NULL DEFAULT 5,
  `intervalo_seg` int(11) NOT NULL DEFAULT 20,
  `timeout_timbrado` int(11) NOT NULL DEFAULT 25,
  `max_concurrentes` int(11) NOT NULL DEFAULT 3,
  `creado_en` datetime DEFAULT current_timestamp(),
  `ejecutivo` varchar(50) DEFAULT NULL,
  `cedente` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ivr_campanas`
--

INSERT INTO `ivr_campanas` (`id`, `nombre`, `prioridad`, `plantilla_id`, `texto_custom`, `fecha_inicio`, `hora_inicio`, `fecha_fin`, `hora_fin`, `estado`, `dial_seg`, `intervalo_seg`, `timeout_timbrado`, `max_concurrentes`, `creado_en`, `ejecutivo`, `cedente`) VALUES
(54, '24112026 SLC TI BAEB', 1, 23, '{nombre} Le saludamos del estudio juridico cobrosec por su relacion comercial que mantiene con almacenes RM para informarle que tiene un descuento del cuarenta por ciento  comuniquese al 0963224393 para mayor informacion', '2026-11-24', '17:00:00', '2026-11-24', '17:01:00', 'finalizada', 2, 2, 15, 3, '2026-11-24 17:01:16', 'BAEB', 'SLC');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ivr_capacidad_diaria`
--

CREATE TABLE `ivr_capacidad_diaria` (
  `fecha` date NOT NULL,
  `puertos` int(11) NOT NULL DEFAULT 0,
  `multiplicador` int(11) NOT NULL DEFAULT 1000,
  `capacidad` int(11) NOT NULL DEFAULT 0,
  `cerrado` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ivr_capacidad_historica`
--

CREATE TABLE `ivr_capacidad_historica` (
  `gateway_id` int(11) NOT NULL DEFAULT 1,
  `fecha` date NOT NULL,
  `puertos` int(11) NOT NULL DEFAULT 0,
  `multiplicador` int(11) NOT NULL DEFAULT 1000,
  `capacidad` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ivr_capacidad_historica`
--

INSERT INTO `ivr_capacidad_historica` (`gateway_id`, `fecha`, `puertos`, `multiplicador`, `capacidad`, `created_at`) VALUES
(1, '2026-09-21', 22, 1000, 22000, '2026-09-25 01:30:32'),
(1, '2026-09-22', 22, 1000, 22000, '2026-09-25 01:30:22'),
(1, '2026-09-23', 20, 1000, 20000, '2026-09-25 01:44:24'),
(1, '2026-09-24', 20, 1000, 20000, '2026-09-24 21:57:26'),
(2, '2026-10-19', 30, 866, 25980, '2026-10-23 17:56:56'),
(2, '2026-10-20', 30, 866, 25980, '2026-10-23 17:56:54'),
(2, '2026-10-21', 30, 866, 25980, '2026-10-23 17:56:58'),
(2, '2026-10-22', 30, 866, 25980, '2026-10-23 17:56:59'),
(2, '2026-10-23', 30, 866, 25980, '2026-10-23 18:04:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ivr_detalles`
--

CREATE TABLE `ivr_detalles` (
  `id` int(11) NOT NULL,
  `campana_id` int(11) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `nombre` varchar(150) DEFAULT '',
  `datos_json` text DEFAULT NULL,
  `estado` enum('pendiente','procesado','fallido','cancelado') DEFAULT 'pendiente',
  `estado_llamada` varchar(20) DEFAULT NULL,
  `resultado_llamada` varchar(50) DEFAULT NULL,
  `duracion_llamada` int(11) DEFAULT 0,
  `intentos` int(11) DEFAULT 0,
  `fecha_procesado` datetime DEFAULT NULL,
  `ultimo_intento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ivr_detalles`
--

INSERT INTO `ivr_detalles` (`id`, `campana_id`, `telefono`, `nombre`, `datos_json`, `estado`, `estado_llamada`, `resultado_llamada`, `duracion_llamada`, `intentos`, `fecha_procesado`, `ultimo_intento`) VALUES
(6630, 54, '0996437552', 'danilo damian chiguano quezada', '{\"telefono\":\"0996437552\",\"nombre\":\"danilo damian chiguano quezada\"}', 'procesado', 'NO ANSWER', NULL, 30, 1, '2026-11-24 17:02:15', '2026-11-24 17:02:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ivr_plantillas`
--

CREATE TABLE `ivr_plantillas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `texto` text NOT NULL,
  `voz` varchar(64) NOT NULL DEFAULT 'es-MX-DaliaNeural',
  `archivo_wav` varchar(255) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `creado_por` int(11) DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp(),
  `actualizado_en` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ivr_plantillas`
--

INSERT INTO `ivr_plantillas` (`id`, `nombre`, `texto`, `voz`, `archivo_wav`, `estado`, `creado_por`, `creado_en`, `actualizado_en`) VALUES
(17, 'RF SLE 07/11/2026', 'estimado edma solidario solicita su colaboración para comunicarnos con  por favor indíquele visitar edma punto e c muchas gracias.', 'es-MX-DaliaNeural', 'cobrosec/tpl_17.mp3', 'activo', NULL, '2026-11-07 10:06:13', '2026-11-07 10:12:05'),
(18, 'TI DNE 07/11/2026', 'edma dainers club le comunica que tiene un descuento del 30% valido hasta el 15 de noviembre del 2026 visite edma punto e c', 'es-PE-AlexNeural', 'cobrosec/tpl_18.mp3', 'activo', NULL, '2026-11-07 10:11:51', '2026-11-07 10:29:05'),
(19, 'TI SLE 07/11/2026', 'Estimado cliente EDMA Solidario le comunica que tiene un pago pendiente visite edma punto e c o acérquese a nuestras oficinas gracias', 'es-MX-DaliaNeural', 'cobrosec/tpl_19.mp3', 'activo', NULL, '2026-11-07 10:31:02', '2026-11-07 10:32:05'),
(22, 'Alfanet', 'Edma Alfanet le comunica que usted tiene una deuda pendiente, regularice llamando al 0984328025 o visite  edma punto e c', 'es-MX-DaliaNeural', 'cobrosec/tpl_22.mp3', 'activo', NULL, '2026-11-09 16:35:47', '2026-11-09 16:38:07'),
(23, 'RMC TI', 'Le saludamos del estudio juridico cobrosec por su relacion comercial que mantiene con almacenes RM para informarle que tiene un descuento del cuarenta por ciento  comuniquese al 0963224393 para mayor informacion', 'es-MX-DaliaNeural', 'cobrosec/tpl_23.mp3', 'activo', NULL, '2026-11-11 10:40:15', '2026-11-11 11:22:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nomina_trabajadores`
--

CREATE TABLE `nomina_trabajadores` (
  `id` int(11) NOT NULL,
  `cedula` varchar(10) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `empresa` varchar(40) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `producto` varchar(50) DEFAULT NULL,
  `tipo_cartera` varchar(50) DEFAULT NULL,
  `oficina` varchar(60) DEFAULT NULL,
  `cargo` varchar(80) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `notas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `nomina_trabajadores`
--

INSERT INTO `nomina_trabajadores` (`id`, `cedula`, `nombre`, `empresa`, `email`, `telefono`, `producto`, `tipo_cartera`, `oficina`, `cargo`, `activo`, `notas`, `created_at`, `updated_at`) VALUES
(1, '1714898754', 'BARRENO ALBUJA ERICA BIVIANA ', NULL, 'ervita_rac@hotmail.com', '0958703925', 'SOLIDARIO', 'PROPIA', 'ALOAG', 'SUPERVISOR', 1, NULL, '2026-09-28 13:51:49', '2026-10-09 14:31:42'),
(2, '1721447454', 'CAIZA ASIMBAYA MAYRA VIVIANA', NULL, 'mayriscaiza1@gmail.com', '0984434689', 'SOLIDARIO', 'PROPIA', 'ALOAG', 'GESTOR TELEFONICO', 1, NULL, '2026-09-28 13:51:49', '2026-09-28 13:51:49'),
(4, '1722369251', 'CENTENO DEFAS ELVIS PAUL ', NULL, 'Epcd22@gmail.com', '0979358368', 'ADMINISTRATIVO', NULL, 'ALOAG', 'ADMINISTRATIVO', 1, NULL, '2026-09-28 13:51:49', '2026-10-09 14:31:56'),
(5, '1727896274', 'CHIGUANO QUEZADA DANILO DAMIAN ', NULL, 'danilo-chiguano3264@outlook.com', '0997786642', 'SOLIDARIO', 'PROPIA', 'ALOAG', 'GESTOR TELEFONICO', 1, NULL, '2026-09-28 13:51:49', '2026-10-09 14:32:08'),
(6, '1727646372', 'GUACAPIÑA AGUIRRE KASANDRA ELIZABETH', NULL, 'kasandraelizabeth14@gmail.com', '0969545226', 'SOLIDARIO', 'PROPIA', 'ALOAG', 'GESTOR TELEFONICO', 1, NULL, '2026-09-28 13:51:49', '2026-09-28 13:51:49'),
(7, '1716747512', 'GUZMAN VILLANARIN ANA MARIA ', NULL, 'Mianitag@gmail.com', '0999140163', 'SOLIDARIO', 'PROPIA', 'ALOAG', 'GESTOR TELEFONICO', 1, NULL, '2026-09-28 13:51:49', '2026-10-09 14:35:27'),
(8, '1721268637', 'LEMA TINTIN ELIAS GEOVANNY ', NULL, 'geovanny.geovanny.lema@gmail.com', '0987881122', 'SOLIDARIO Y MX', 'PROPIA/ADMIN', 'ALOAG', 'GESTOR TELEFONICO', 1, NULL, '2026-09-28 13:51:49', '2026-10-09 14:32:37'),
(10, '1713780821', 'VASQUEZ MOLINA MERY YOLANDA', NULL, 'mevasquez2810@gmail.com', '0993113003', 'SOLIDARIO', 'PROPIA', 'QUITO-ALOAG', 'GESTOR TELEFONICO', 1, NULL, '2026-09-28 13:51:49', '2026-09-28 13:51:49'),
(11, '1725779043', 'GRANIZO BASTIDAS MARCELO VLADIMIR ', 'COBROSEC', 'marcelogranizo1990@hotmail.es', '0963224393', NULL, NULL, 'COBROSEC', 'GESTOR TELEFONICO', 1, 'Nac: 18/02/1990 · Ingreso: 06/05/2024 · Vacaciones: 6 días', '2026-09-29 03:01:58', '2026-10-09 14:33:08'),
(12, '1752698728', 'GRANIZO BASTIDAS JOSE MATEO ', 'COBROSEC', 'granizomateo@gmail.com', '0986912000', NULL, NULL, 'COBROSEC', 'GESTOR TELEFONICO', 1, 'Nac: 13/07/1997 · Ingreso: 04/08/2025 · Vacaciones: 0 días', '2026-09-29 03:01:58', '2026-10-09 14:35:43'),
(16, '1713970836', 'CARVAJAL YEPEZ LORENA MARIBEL ', 'COBROSEC', 'lorenacarvajalyepez@gmail.com', '0960497553', NULL, NULL, 'COBROSEC', 'GESTOR TELEFONICO', 1, 'Nac: 25/03/1977 · Ingreso: 04/11/2024 · Vacaciones: 4 días', '2026-09-29 03:01:58', '2026-10-09 14:44:35'),
(18, '1721196366', 'VASQUEZ MOLINA PAOLA ALEXANDRA ', 'COBROSEC', 'voikalex01@hotmail.com', '0984138704', NULL, NULL, 'COBROSEC', 'GESTOR TELEFONICO', 1, 'Nac: 01/01/1984 · Ingreso: 21/01/2026 · Vacaciones: 0 días', '2026-09-29 03:01:58', '2026-10-09 14:48:36'),
(19, '1728738244', 'PAEZ ANDRADE GIOVANNY SEBASTIAN ', 'COBROSEC', 'sebpaez48@gmail.com', '0983911930', NULL, NULL, 'COBROSEC', 'GESTOR TELEFONICO', 1, 'Nac: 14/08/2007 · Ingreso: 13/04/2026 · Vacaciones: 0 días', '2026-09-29 03:01:58', '2026-10-09 14:50:05'),
(21, '1750403048', 'ORDOÑEZ ORTIZ REBECA MAYTE ', 'ADMINISTRATIVO', 'rebecaordonez2@gmail.com', '0996140949', NULL, NULL, 'COBROSEC', 'ADMINISTRATIVO', 1, 'Nac: 01/06/2026 · Ingreso: 01/03/2026 · Turno: 8-5 · Vacaciones: 0 días', '2026-09-29 03:01:58', '2026-10-09 14:48:55'),
(22, '1710544683', 'ANDRADE LUNA JUAN FRANCISCO ', 'ADMINISTRATIVO', 'operaciones@edmacontactcenter.com', '0996089020', NULL, NULL, 'COBROSEC', 'JEFE DE OPERACIONES', 1, 'Nac: 27/09/1969 · Turno: 8-5', '2026-09-29 03:01:58', '2026-10-09 14:48:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planificacion_config`
--

CREATE TABLE `planificacion_config` (
  `gateway_id` int(11) NOT NULL DEFAULT 1,
  `clave` varchar(50) NOT NULL,
  `valor` varchar(255) NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `planificacion_config`
--

INSERT INTO `planificacion_config` (`gateway_id`, `clave`, `valor`, `updated_at`) VALUES
(1, 'cupo_global_diario', '22500', '2026-09-24 10:15:22'),
(1, 'dia_cerrado_2026-09-21', '1', '2026-09-25 01:30:32'),
(1, 'dia_cerrado_2026-09-22', '1', '2026-09-25 01:30:22'),
(1, 'dia_cerrado_2026-09-23', '1', '2026-09-25 01:44:24'),
(1, 'dia_cerrado_2026-09-24', '1', '2026-09-24 18:02:30'),
(2, 'dia_cerrado_2026-10-19', '1', '2026-10-23 17:56:56'),
(2, 'dia_cerrado_2026-10-20', '1', '2026-10-23 17:56:54'),
(2, 'dia_cerrado_2026-10-21', '1', '2026-10-23 17:56:58'),
(2, 'dia_cerrado_2026-10-22', '1', '2026-10-23 17:56:59'),
(2, 'dia_cerrado_2026-10-23', '1', '2026-10-23 18:04:37'),
(2, 'dia_cerrado_2026-10-24', '0', '2026-10-23 18:05:27'),
(2, 'dia_cerrado_2026-10-25', '0', '2026-10-23 18:05:26'),
(1, 'dia_cerrado_2026-10-26', '0', '2026-10-26 14:27:40'),
(2, 'dia_cerrado_2026-10-26', '0', '2026-10-26 09:37:17'),
(1, 'dia_cerrado_2026-10-27', '0', '2026-10-26 14:38:36'),
(2, 'dia_cerrado_2026-10-27', '0', '2026-10-26 09:37:16'),
(1, 'dia_cerrado_2026-10-28', '0', '2026-10-26 14:27:38'),
(2, 'dia_cerrado_2026-10-28', '0', '2026-10-26 09:37:14'),
(1, 'dia_cerrado_2026-10-29', '0', '2026-10-26 14:27:36'),
(2, 'dia_cerrado_2026-10-29', '0', '2026-10-26 09:37:12'),
(1, 'dia_cerrado_2026-10-30', '0', '2026-10-26 14:27:35'),
(2, 'dia_cerrado_2026-10-30', '0', '2026-10-26 09:37:10'),
(1, 'dia_referencia_default', '2,4,6,7', '2026-09-23 12:19:24'),
(1, 'dia_titular_default', '1,3,5', '2026-09-23 12:19:24'),
(1, 'meta_diaria', '20001', '2026-09-22 17:41:39'),
(1, 'meta_referencias_total', '100000', '2026-09-23 12:19:24'),
(1, 'meta_titulares_total', '24643', '2026-09-23 12:19:24'),
(1, 'multiplicador_ivr', '1000', '2026-10-13 17:35:04'),
(2, 'multiplicador_ivr', '866', '2026-10-23 16:38:40'),
(1, 'puertos_ivr', '1,2,3,4,33,39', '2026-09-24 21:45:00'),
(1, 'puertos_numero_ivr', '6', '2026-10-14 17:22:57'),
(2, 'puertos_numero_ivr', '30', '2026-10-23 16:35:50'),
(1, 'semana_actual_anio', '2026', '2026-09-23 12:19:24'),
(1, 'semana_actual_autoriza_dom', '0', '2026-09-23 13:21:33'),
(1, 'semana_actual_autoriza_sab', '0', '2026-09-25 01:56:04'),
(1, 'semana_actual_estado', 'guardado', '2026-09-23 12:34:25'),
(2, 'semana_actual_estado', 'guardado', '2026-10-06 16:41:21'),
(1, 'semana_actual_fin', '2026-09-27', '2026-09-23 12:19:24'),
(1, 'semana_actual_inicio', '2026-09-21', '2026-09-23 12:19:24'),
(1, 'semana_actual_numero', '39', '2026-09-23 12:19:24'),
(1, 'semana_bloqueada', '0', '2026-10-06 16:04:51'),
(2, 'semana_bloqueada', '0', '2026-10-06 17:05:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planificacion_diaria`
--

CREATE TABLE `planificacion_diaria` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `cedente_codigo` varchar(10) NOT NULL,
  `gateway_id` int(11) NOT NULL DEFAULT 1,
  `cedente_tipo` enum('TI','RF','TT') NOT NULL,
  `meta_asignada` int(11) DEFAULT 0,
  `cargados` int(11) DEFAULT 0,
  `enviados` int(11) DEFAULT 0,
  `estado` enum('pendiente','en_proceso','completada','sin_datos') DEFAULT 'pendiente',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `planificacion_diaria`
--

INSERT INTO `planificacion_diaria` (`id`, `fecha`, `cedente_codigo`, `gateway_id`, `cedente_tipo`, `meta_asignada`, `cargados`, `enviados`, `estado`, `updated_at`) VALUES
(14, '2026-09-21', 'AFE', 1, 'TI', 0, 0, 0, 'sin_datos', '2026-09-23 16:23:25'),
(62, '2026-09-22', 'AFE', 1, 'RF', 0, 0, 0, 'pendiente', '2026-09-22 17:40:37'),
(82, '2026-07-20', 'SLE', 1, 'TI', 3000, 0, 0, 'pendiente', '2026-09-23 16:23:25'),
(83, '2026-07-20', 'SLC', 1, 'TI', 3000, 0, 0, 'pendiente', '2026-09-23 16:23:25'),
(84, '2026-07-20', 'DNE', 1, 'TI', 3000, 0, 0, 'pendiente', '2026-09-23 16:23:25'),
(85, '2026-07-20', 'MXE', 1, 'TI', 3000, 0, 0, 'pendiente', '2026-09-23 16:23:25'),
(86, '2026-07-20', 'MXC', 1, 'TI', 3000, 0, 0, 'pendiente', '2026-09-23 16:23:25'),
(87, '2026-07-20', 'RM', 1, 'TI', 2500, 0, 0, 'pendiente', '2026-09-23 16:23:25'),
(88, '2026-07-20', 'ETC', 1, 'TI', 2500, 0, 0, 'pendiente', '2026-09-23 17:21:25'),
(133, '2026-09-23', 'SLE', 1, 'TI', 1878, 1878, 0, 'pendiente', '2026-09-23 17:36:25'),
(134, '2026-09-23', 'SLC', 1, 'TI', 149, 149, 0, 'pendiente', '2026-09-23 17:38:00'),
(135, '2026-09-23', 'DNE', 1, 'TI', 242, 242, 0, 'pendiente', '2026-09-23 17:42:17'),
(136, '2026-09-23', 'ETC', 1, 'TI', 3008, 3008, 0, 'pendiente', '2026-09-23 17:46:10'),
(137, '2026-09-23', 'RMC', 1, 'TI', 3026, 3026, 0, 'pendiente', '2026-09-23 17:46:07'),
(138, '2026-09-23', 'MXE', 1, 'TI', 4002, 4002, 0, 'pendiente', '2026-09-23 17:46:59'),
(139, '2026-09-23', 'MXC', 1, 'TI', 4019, 4019, 0, 'pendiente', '2026-09-23 17:47:27'),
(140, '2026-09-24', 'SLC', 1, 'RF', 150, 150, 0, 'pendiente', '2026-09-24 18:02:03'),
(141, '2026-09-24', 'SLE', 1, 'RF', 1878, 1878, 0, 'pendiente', '2026-09-24 17:53:30'),
(142, '2026-09-24', 'DNE', 1, 'RF', 182, 182, 0, 'pendiente', '2026-09-24 17:53:54'),
(143, '2026-09-24', 'MXE', 1, 'RF', 4039, 4039, 0, 'pendiente', '2026-09-24 17:59:46'),
(144, '2026-09-24', 'MXC', 1, 'RF', 4004, 4004, 0, 'pendiente', '2026-09-24 18:00:17'),
(145, '2026-09-24', 'ETC', 1, 'RF', 3008, 3008, 0, 'pendiente', '2026-09-24 18:00:25'),
(146, '2026-09-24', 'RMC', 1, 'RF', 3026, 3026, 0, 'pendiente', '2026-09-24 18:00:35'),
(147, '2026-10-05', 'SLE', 2, 'TI', 4000, 4000, 0, 'pendiente', '2026-10-06 16:40:01'),
(148, '2026-10-05', 'DNE', 2, 'TI', 179, 179, 0, 'pendiente', '2026-10-06 16:42:00'),
(149, '2026-10-05', 'MXE', 2, 'TI', 4004, 4004, 0, 'pendiente', '2026-10-06 16:42:44'),
(150, '2026-10-05', 'MXC', 2, 'TI', 4003, 4003, 0, 'pendiente', '2026-10-06 16:44:27'),
(151, '2026-10-05', 'ETC', 2, 'TI', 3403, 3403, 0, 'pendiente', '2026-10-06 16:45:15'),
(152, '2026-10-05', 'RMC', 2, 'TI', 3065, 3065, 0, 'pendiente', '2026-10-06 16:46:26'),
(153, '2026-10-06', 'SLE', 2, 'RF', 1800, 1800, 0, 'pendiente', '2026-10-07 09:57:50'),
(154, '2026-10-06', 'SLC', 2, 'RF', 145, 145, 0, 'pendiente', '2026-10-07 09:58:16'),
(155, '2026-10-06', 'DNE', 2, 'RF', 179, 179, 0, 'pendiente', '2026-10-07 09:59:01'),
(156, '2026-10-06', 'MXE', 2, 'RF', 4151, 4151, 0, 'pendiente', '2026-10-07 09:59:31'),
(157, '2026-10-06', 'MXC', 2, 'RF', 4002, 4002, 0, 'pendiente', '2026-10-07 09:59:54'),
(158, '2026-10-06', 'ETC', 2, 'RF', 3401, 3401, 0, 'pendiente', '2026-10-07 10:00:24'),
(159, '2026-10-06', 'RMC', 2, 'RF', 3125, 3125, 0, 'pendiente', '2026-10-07 10:00:48'),
(160, '2026-10-07', 'SLE', 2, 'TI', 1800, 1800, 0, 'pendiente', '2026-10-08 13:31:03'),
(161, '2026-10-07', 'SLC', 2, 'TI', 145, 145, 0, 'pendiente', '2026-10-08 13:31:12'),
(162, '2026-10-07', 'DNE', 2, 'TI', 179, 179, 0, 'pendiente', '2026-10-08 13:34:12'),
(163, '2026-10-07', 'MXE', 2, 'TI', 4111, 4111, 0, 'pendiente', '2026-10-08 13:35:00'),
(164, '2026-10-07', 'MXC', 2, 'TI', 4062, 4062, 0, 'pendiente', '2026-10-08 13:34:34'),
(165, '2026-10-07', 'ETC', 2, 'TI', 3401, 3401, 0, 'pendiente', '2026-10-08 13:35:33'),
(166, '2026-10-07', 'RMC', 2, 'TI', 3125, 3125, 0, 'pendiente', '2026-10-08 13:36:19'),
(167, '2026-10-08', 'MXE', 2, 'RF', 4000, 4000, 0, 'pendiente', '2026-10-08 13:57:23'),
(168, '2026-10-08', 'MXC', 2, 'RF', 3993, 3993, 0, 'pendiente', '2026-10-08 13:57:12'),
(169, '2026-10-08', 'DNE', 2, 'RF', 179, 179, 0, 'pendiente', '2026-10-08 16:13:59'),
(170, '2026-10-09', 'RMC', 2, 'TI', 3001, 3001, 0, 'pendiente', '2026-10-08 16:24:02'),
(171, '2026-10-09', 'ETC', 2, 'TI', 3000, 3000, 0, 'pendiente', '2026-10-08 16:24:28'),
(172, '2026-10-08', 'ETC', 2, 'RF', 3000, 3000, 0, 'pendiente', '2026-10-09 09:59:35'),
(173, '2026-10-08', 'RMC', 2, 'RF', 3001, 3001, 0, 'pendiente', '2026-10-09 09:59:40'),
(174, '2026-10-08', 'SLE', 2, 'RF', 4000, 4000, 0, 'pendiente', '2026-10-09 09:55:59'),
(175, '2026-10-08', 'SLC', 2, 'RF', 145, 145, 0, 'pendiente', '2026-10-09 09:56:06'),
(176, '2026-10-13', 'MXE', 2, 'RF', 4002, 4004, 0, 'pendiente', '2026-10-14 11:32:09'),
(177, '2026-10-13', 'MXC', 2, 'RF', 4004, 4004, 0, 'pendiente', '2026-10-14 11:32:21'),
(178, '2026-10-14', 'MXE', 2, 'TI', 4003, 4003, 0, 'pendiente', '2026-10-15 10:38:45'),
(179, '2026-10-14', 'MXC', 2, 'TI', 4003, 4003, 0, 'pendiente', '2026-10-15 10:39:47'),
(180, '2026-10-14', 'ETC', 2, 'TI', 1205, 1205, 0, 'pendiente', '2026-10-15 10:42:55'),
(181, '2026-10-14', 'RMC', 2, 'TI', 1380, 1380, 0, 'pendiente', '2026-10-15 10:53:52'),
(182, '2026-10-14', 'SLE', 2, 'TI', 1848, 1848, 0, 'pendiente', '2026-10-15 10:54:43'),
(183, '2026-10-14', 'SLC', 2, 'TI', 145, 145, 0, 'pendiente', '2026-10-15 10:55:37'),
(185, '2026-10-19', 'MXE', 2, 'TI', 4000, 4000, 0, 'pendiente', '2026-10-20 09:12:06'),
(186, '2026-10-19', 'MXC', 2, 'TI', 3056, 3056, 0, 'pendiente', '2026-10-20 09:12:02'),
(187, '2026-10-19', 'ETC', 2, 'TI', 3114, 3114, 0, 'pendiente', '2026-10-20 09:11:57'),
(188, '2026-10-19', 'RMC', 2, 'TI', 3579, 3579, 0, 'pendiente', '2026-10-20 09:11:53'),
(189, '2026-10-19', 'SLE', 2, 'TI', 1843, 1843, 0, 'pendiente', '2026-10-20 09:13:32'),
(190, '2026-10-19', 'SLC', 2, 'TI', 145, 145, 0, 'pendiente', '2026-10-20 09:13:35'),
(191, '2026-10-20', 'SLE', 2, 'RF', 3611, 3611, 0, 'pendiente', '2026-10-20 17:44:07'),
(192, '2026-10-20', 'SLC', 2, 'RF', 1000, 1000, 0, 'pendiente', '2026-10-20 17:44:10'),
(193, '2026-10-20', 'DNE', 2, 'RF', 174, 174, 0, 'pendiente', '2026-10-20 17:44:47'),
(194, '2026-10-20', 'MXE', 2, 'RF', 5000, 5000, 0, 'pendiente', '2026-10-20 17:45:03'),
(195, '2026-10-20', 'MXC', 2, 'RF', 5000, 5000, 0, 'pendiente', '2026-10-20 17:45:16'),
(196, '2026-10-20', 'ETC', 2, 'RF', 3114, 3114, 0, 'pendiente', '2026-10-20 17:45:27'),
(197, '2026-10-20', 'RMC', 2, 'RF', 3579, 3579, 0, 'pendiente', '2026-10-20 17:46:14'),
(198, '2026-10-21', 'SLE', 2, 'TI', 4000, 4000, 0, 'pendiente', '2026-10-22 08:47:12'),
(199, '2026-10-21', 'DNE', 2, 'TI', 1000, 1000, 0, 'pendiente', '2026-10-22 08:47:12'),
(200, '2026-10-21', 'ETC', 2, 'TI', 3678, 3678, 0, 'pendiente', '2026-10-22 08:47:12'),
(201, '2026-10-21', 'RMC', 2, 'TI', 2751, 2751, 0, 'pendiente', '2026-10-22 08:47:12'),
(202, '2026-10-21', 'SLC', 2, 'TI', 1000, 1000, 0, 'pendiente', '2026-10-22 08:47:12'),
(203, '2026-10-21', 'MXE', 2, 'TI', 5000, 5000, 0, 'pendiente', '2026-10-22 08:46:53'),
(204, '2026-10-21', 'MXC', 2, 'TI', 5000, 4997, 0, 'pendiente', '2026-10-22 08:46:57'),
(207, '2026-10-22', 'SLC', 2, 'RF', 1000, 1000, 0, 'pendiente', '2026-10-23 09:04:12'),
(209, '2026-10-22', 'DNE', 2, 'RF', 1000, 1000, 0, 'pendiente', '2026-10-23 09:04:56'),
(210, '2026-10-22', 'MXE', 2, 'RF', 5000, 5000, 0, 'pendiente', '2026-10-23 09:05:56'),
(211, '2026-10-22', 'MXC', 2, 'TI', 5000, 5000, 0, 'pendiente', '2026-10-23 09:05:44'),
(212, '2026-10-22', 'ETC', 2, 'TI', 5440, 5440, 0, 'pendiente', '2026-10-23 09:06:46'),
(213, '2026-10-22', 'RMC', 2, 'TI', 4541, 4541, 0, 'pendiente', '2026-10-23 09:07:51'),
(214, '2026-10-22', 'SLE', 2, 'RF', 4000, 4000, 0, 'pendiente', '2026-10-23 11:05:32'),
(216, '2026-10-23', 'SLE', 2, 'RF', 4000, 4000, 0, 'pendiente', '2026-10-23 18:03:57'),
(217, '2026-10-23', 'SLC', 2, 'RF', 1000, 1000, 0, 'pendiente', '2026-10-23 18:04:02'),
(218, '2026-10-23', 'DNE', 2, 'RF', 1000, 1000, 0, 'pendiente', '2026-10-23 18:04:07'),
(219, '2026-10-23', 'MXE', 2, 'TI', 4980, 4980, 0, 'pendiente', '2026-10-23 18:04:19'),
(220, '2026-10-23', 'MXC', 2, 'RF', 5001, 5001, 0, 'pendiente', '2026-10-23 18:04:24'),
(221, '2026-10-23', 'ETC', 2, 'TI', 5440, 5440, 0, 'pendiente', '2026-10-23 18:04:33'),
(222, '2026-10-23', 'RMC', 2, 'TI', 4541, 4541, 0, 'pendiente', '2026-10-23 18:04:37'),
(3041, '2026-10-26', 'SLE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:09'),
(3044, '2026-10-28', 'SLE', 2, 'TI', 20, 0, 0, 'pendiente', '2026-10-26 14:02:55'),
(3045, '2026-10-28', 'SLE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3046, '2026-10-29', 'SLE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3047, '2026-10-29', 'SLE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3048, '2026-10-30', 'SLE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3049, '2026-10-30', 'SLE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3050, '2026-10-31', 'SLE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3051, '2026-10-31', 'SLE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3052, '2026-11-01', 'SLE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3053, '2026-11-01', 'SLE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:10'),
(3054, '2026-10-26', 'SLC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3055, '2026-10-26', 'SLC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3056, '2026-10-27', 'SLC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3057, '2026-10-27', 'SLC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3058, '2026-10-28', 'SLC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3059, '2026-10-28', 'SLC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3060, '2026-10-29', 'SLC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3061, '2026-10-29', 'SLC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3062, '2026-10-30', 'SLC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3063, '2026-10-30', 'SLC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:11'),
(3064, '2026-10-31', 'SLC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3065, '2026-10-31', 'SLC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3066, '2026-11-01', 'SLC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3067, '2026-11-01', 'SLC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3068, '2026-10-26', 'DNE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3069, '2026-10-26', 'DNE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3070, '2026-10-27', 'DNE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3071, '2026-10-27', 'DNE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3072, '2026-10-28', 'DNE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3073, '2026-10-28', 'DNE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:12'),
(3074, '2026-10-29', 'DNE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3075, '2026-10-29', 'DNE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3076, '2026-10-30', 'DNE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3077, '2026-10-30', 'DNE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3078, '2026-10-31', 'DNE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3079, '2026-10-31', 'DNE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3080, '2026-11-01', 'DNE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3081, '2026-11-01', 'DNE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3082, '2026-10-26', 'MXE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3083, '2026-10-26', 'MXE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:13'),
(3084, '2026-10-27', 'MXE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3085, '2026-10-27', 'MXE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3086, '2026-10-28', 'MXE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3087, '2026-10-28', 'MXE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3088, '2026-10-29', 'MXE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3089, '2026-10-29', 'MXE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3090, '2026-10-30', 'MXE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3091, '2026-10-30', 'MXE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3092, '2026-10-31', 'MXE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3093, '2026-10-31', 'MXE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:14'),
(3094, '2026-11-01', 'MXE', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3095, '2026-11-01', 'MXE', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3096, '2026-10-26', 'MXC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3097, '2026-10-26', 'MXC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3098, '2026-10-27', 'MXC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3099, '2026-10-27', 'MXC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3100, '2026-10-28', 'MXC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3101, '2026-10-28', 'MXC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3102, '2026-10-29', 'MXC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:15'),
(3103, '2026-10-29', 'MXC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3104, '2026-10-30', 'MXC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3105, '2026-10-30', 'MXC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3106, '2026-10-31', 'MXC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3107, '2026-10-31', 'MXC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3108, '2026-11-01', 'MXC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3109, '2026-11-01', 'MXC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3110, '2026-10-26', 'ETC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3111, '2026-10-26', 'ETC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3112, '2026-10-27', 'ETC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:16'),
(3113, '2026-10-27', 'ETC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3114, '2026-10-28', 'ETC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3115, '2026-10-28', 'ETC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3116, '2026-10-29', 'ETC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3117, '2026-10-29', 'ETC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3118, '2026-10-30', 'ETC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3119, '2026-10-30', 'ETC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3120, '2026-10-31', 'ETC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3121, '2026-10-31', 'ETC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3122, '2026-11-01', 'ETC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:17'),
(3123, '2026-11-01', 'ETC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3124, '2026-10-26', 'RMC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3125, '2026-10-26', 'RMC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3126, '2026-10-27', 'RMC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3127, '2026-10-27', 'RMC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3128, '2026-10-28', 'RMC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3129, '2026-10-28', 'RMC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3130, '2026-10-29', 'RMC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3131, '2026-10-29', 'RMC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3132, '2026-10-30', 'RMC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:18'),
(3133, '2026-10-30', 'RMC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:19'),
(3134, '2026-10-31', 'RMC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:19'),
(3135, '2026-10-31', 'RMC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:19'),
(3136, '2026-11-01', 'RMC', 2, 'TI', 0, 0, 0, 'pendiente', '2026-10-26 12:48:19'),
(3137, '2026-11-01', 'RMC', 2, 'RF', 0, 0, 0, 'pendiente', '2026-10-26 12:48:19'),
(3139, '2026-10-26', 'SLE', 2, 'TI', 10, 0, 0, 'pendiente', '2026-10-26 14:06:56'),
(3141, '2026-10-27', 'SLE', 2, 'RF', 5, 0, 0, 'pendiente', '2026-10-26 14:07:07'),
(3142, '2026-10-27', 'SLE', 2, 'TI', 10, 0, 0, 'pendiente', '2026-10-26 14:07:11'),
(3291, '2026-10-26', 'SLE', 2, '', 10, 0, 0, 'pendiente', '2026-10-26 14:11:59'),
(3292, '2026-10-27', 'SLE', 2, '', 10, 0, 0, 'pendiente', '2026-10-26 14:11:59'),
(3293, '2026-10-28', 'SLE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:11:59'),
(3294, '2026-10-29', 'SLE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:11:59'),
(3295, '2026-10-30', 'SLE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:11:59'),
(3296, '2026-10-31', 'SLE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:11:59'),
(3297, '2026-11-01', 'SLE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:11:59'),
(3298, '2026-10-26', 'SLC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3299, '2026-10-27', 'SLC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3300, '2026-10-28', 'SLC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3301, '2026-10-29', 'SLC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3302, '2026-10-30', 'SLC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3303, '2026-10-31', 'SLC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3304, '2026-11-01', 'SLC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3305, '2026-10-26', 'DNE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3306, '2026-10-27', 'DNE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3307, '2026-10-28', 'DNE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:00'),
(3308, '2026-10-29', 'DNE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3309, '2026-10-30', 'DNE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3310, '2026-10-31', 'DNE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3311, '2026-11-01', 'DNE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3312, '2026-10-26', 'MXE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3313, '2026-10-27', 'MXE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3314, '2026-10-28', 'MXE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3315, '2026-10-29', 'MXE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3316, '2026-10-30', 'MXE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3317, '2026-10-31', 'MXE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:01'),
(3318, '2026-11-01', 'MXE', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3319, '2026-10-26', 'MXC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3320, '2026-10-27', 'MXC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3321, '2026-10-28', 'MXC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3322, '2026-10-29', 'MXC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3323, '2026-10-30', 'MXC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3324, '2026-10-31', 'MXC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3325, '2026-11-01', 'MXC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3326, '2026-10-26', 'ETC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3327, '2026-10-27', 'ETC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:02'),
(3328, '2026-10-28', 'ETC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3329, '2026-10-29', 'ETC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3330, '2026-10-30', 'ETC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3331, '2026-10-31', 'ETC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3332, '2026-11-01', 'ETC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3333, '2026-10-26', 'RMC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3334, '2026-10-27', 'RMC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3335, '2026-10-28', 'RMC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3336, '2026-10-29', 'RMC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3337, '2026-10-30', 'RMC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3338, '2026-10-31', 'RMC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:03'),
(3339, '2026-11-01', 'RMC', 2, '', 0, 0, 0, 'pendiente', '2026-10-26 14:12:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planificacion_ivr_v2`
--

CREATE TABLE `planificacion_ivr_v2` (
  `id` int(11) NOT NULL,
  `gateway_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `cedente_codigo` varchar(50) NOT NULL,
  `tipo` varchar(10) NOT NULL,
  `cantidad` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `planificacion_ivr_v2`
--

INSERT INTO `planificacion_ivr_v2` (`id`, `gateway_id`, `fecha`, `cedente_codigo`, `tipo`, `cantidad`) VALUES
(1, 2, '2026-10-26', 'SLE', 'TI', 50),
(2, 2, '2026-10-26', 'SLE', 'RF', 20),
(3, 2, '2026-10-27', 'SLE', 'TI', 0),
(4, 2, '2026-10-27', 'SLE', 'RF', 0),
(5, 2, '2026-10-28', 'SLE', 'TI', 0),
(6, 2, '2026-10-28', 'SLE', 'RF', 0),
(7, 2, '2026-10-29', 'SLE', 'TI', 0),
(8, 2, '2026-10-29', 'SLE', 'RF', 0),
(9, 2, '2026-10-30', 'SLE', 'TI', 0),
(10, 2, '2026-10-30', 'SLE', 'RF', 0),
(11, 2, '2026-10-31', 'SLE', 'TI', 0),
(12, 2, '2026-10-31', 'SLE', 'RF', 0),
(13, 2, '2026-11-01', 'SLE', 'TI', 0),
(14, 2, '2026-11-01', 'SLE', 'RF', 0),
(15, 2, '2026-10-26', 'SLC', 'TI', 0),
(16, 2, '2026-10-26', 'SLC', 'RF', 0),
(17, 2, '2026-10-27', 'SLC', 'TI', 0),
(18, 2, '2026-10-27', 'SLC', 'RF', 0),
(19, 2, '2026-10-28', 'SLC', 'TI', 0),
(20, 2, '2026-10-28', 'SLC', 'RF', 0),
(21, 2, '2026-10-29', 'SLC', 'TI', 0),
(22, 2, '2026-10-29', 'SLC', 'RF', 0),
(23, 2, '2026-10-30', 'SLC', 'TI', 0),
(24, 2, '2026-10-30', 'SLC', 'RF', 0),
(25, 2, '2026-10-31', 'SLC', 'TI', 0),
(26, 2, '2026-10-31', 'SLC', 'RF', 0),
(27, 2, '2026-11-01', 'SLC', 'TI', 0),
(28, 2, '2026-11-01', 'SLC', 'RF', 0),
(29, 2, '2026-10-26', 'DNE', 'TI', 0),
(30, 2, '2026-10-26', 'DNE', 'RF', 0),
(31, 2, '2026-10-27', 'DNE', 'TI', 0),
(32, 2, '2026-10-27', 'DNE', 'RF', 0),
(33, 2, '2026-10-28', 'DNE', 'TI', 0),
(34, 2, '2026-10-28', 'DNE', 'RF', 0),
(35, 2, '2026-10-29', 'DNE', 'TI', 0),
(36, 2, '2026-10-29', 'DNE', 'RF', 0),
(37, 2, '2026-10-30', 'DNE', 'TI', 0),
(38, 2, '2026-10-30', 'DNE', 'RF', 0),
(39, 2, '2026-10-31', 'DNE', 'TI', 0),
(40, 2, '2026-10-31', 'DNE', 'RF', 0),
(41, 2, '2026-11-01', 'DNE', 'TI', 0),
(42, 2, '2026-11-01', 'DNE', 'RF', 0),
(43, 2, '2026-10-26', 'MXE', 'TI', 0),
(44, 2, '2026-10-26', 'MXE', 'RF', 0),
(45, 2, '2026-10-27', 'MXE', 'TI', 0),
(46, 2, '2026-10-27', 'MXE', 'RF', 0),
(47, 2, '2026-10-28', 'MXE', 'TI', 0),
(48, 2, '2026-10-28', 'MXE', 'RF', 0),
(49, 2, '2026-10-29', 'MXE', 'TI', 0),
(50, 2, '2026-10-29', 'MXE', 'RF', 0),
(51, 2, '2026-10-30', 'MXE', 'TI', 0),
(52, 2, '2026-10-30', 'MXE', 'RF', 0),
(53, 2, '2026-10-31', 'MXE', 'TI', 0),
(54, 2, '2026-10-31', 'MXE', 'RF', 0),
(55, 2, '2026-11-01', 'MXE', 'TI', 0),
(56, 2, '2026-11-01', 'MXE', 'RF', 0),
(57, 2, '2026-10-26', 'MXC', 'TI', 0),
(58, 2, '2026-10-26', 'MXC', 'RF', 0),
(59, 2, '2026-10-27', 'MXC', 'TI', 0),
(60, 2, '2026-10-27', 'MXC', 'RF', 0),
(61, 2, '2026-10-28', 'MXC', 'TI', 0),
(62, 2, '2026-10-28', 'MXC', 'RF', 0),
(63, 2, '2026-10-29', 'MXC', 'TI', 0),
(64, 2, '2026-10-29', 'MXC', 'RF', 0),
(65, 2, '2026-10-30', 'MXC', 'TI', 0),
(66, 2, '2026-10-30', 'MXC', 'RF', 0),
(67, 2, '2026-10-31', 'MXC', 'TI', 0),
(68, 2, '2026-10-31', 'MXC', 'RF', 0),
(69, 2, '2026-11-01', 'MXC', 'TI', 0),
(70, 2, '2026-11-01', 'MXC', 'RF', 0),
(71, 2, '2026-10-26', 'ETC', 'TI', 0),
(72, 2, '2026-10-26', 'ETC', 'RF', 0),
(73, 2, '2026-10-27', 'ETC', 'TI', 0),
(74, 2, '2026-10-27', 'ETC', 'RF', 0),
(75, 2, '2026-10-28', 'ETC', 'TI', 0),
(76, 2, '2026-10-28', 'ETC', 'RF', 0),
(77, 2, '2026-10-29', 'ETC', 'TI', 0),
(78, 2, '2026-10-29', 'ETC', 'RF', 0),
(79, 2, '2026-10-30', 'ETC', 'TI', 0),
(80, 2, '2026-10-30', 'ETC', 'RF', 0),
(81, 2, '2026-10-31', 'ETC', 'TI', 0),
(82, 2, '2026-10-31', 'ETC', 'RF', 0),
(83, 2, '2026-11-01', 'ETC', 'TI', 0),
(84, 2, '2026-11-01', 'ETC', 'RF', 0),
(85, 2, '2026-10-26', 'RMC', 'TI', 0),
(86, 2, '2026-10-26', 'RMC', 'RF', 0),
(87, 2, '2026-10-27', 'RMC', 'TI', 0),
(88, 2, '2026-10-27', 'RMC', 'RF', 0),
(89, 2, '2026-10-28', 'RMC', 'TI', 0),
(90, 2, '2026-10-28', 'RMC', 'RF', 0),
(91, 2, '2026-10-29', 'RMC', 'TI', 0),
(92, 2, '2026-10-29', 'RMC', 'RF', 0),
(93, 2, '2026-10-30', 'RMC', 'TI', 0),
(94, 2, '2026-10-30', 'RMC', 'RF', 0),
(95, 2, '2026-10-31', 'RMC', 'TI', 0),
(96, 2, '2026-10-31', 'RMC', 'RF', 0),
(97, 2, '2026-11-01', 'RMC', 'TI', 0),
(98, 2, '2026-11-01', 'RMC', 'RF', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planificacion_log`
--

CREATE TABLE `planificacion_log` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `cedente_origen` varchar(10) DEFAULT NULL,
  `cedente_destino` varchar(10) DEFAULT NULL,
  `tipo` varchar(5) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 0,
  `motivo` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plantillas`
--

CREATE TABLE `plantillas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `contenido` text NOT NULL,
  `descripcion` text DEFAULT NULL,
  `variables` text DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `usuario_creacion` varchar(50) DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `plantillas`
--

INSERT INTO `plantillas` (`id`, `nombre`, `contenido`, `descripcion`, `variables`, `fecha_creacion`, `fecha_actualizacion`, `usuario_creacion`, `estado`) VALUES
(2, 'Plantilla EDMA SOLIDARIO RF', 'EDMA solicita comunicarse con  por un asunto de Bco. Solidario. Por favor, indíquele llamar al o visitar www.edma.ec', '', '', '2026-09-08 20:08:51', '2026-09-10 23:09:23', 'admin', 'activo'),
(4, 'Plantilla EDMA SOLIDARIO TI', 'EDMA informa: obligación pendiente con Bco. Solidario. Comuníquese al  o visite www.edma.ec.', '', '', '2026-09-10 22:14:58', '2026-09-10 22:48:51', 'admin', 'activo'),
(7, 'Plantilla EDMA DINERS', 'Estimado cliente , le comunicamos que tiene un pago pendiente con EDMA DINERS CLUB, visite edma.ec. o cumuniquese al {tel_eje}', NULL, NULL, '2026-09-29 20:28:28', '2026-09-29 20:52:16', NULL, 'activo'),
(12, 'ref', 'Hola ,EDMA solicita su ayuda para comunicar un mensaje a {nombre} relacionado con ALFANET. Contacto 0984328025', NULL, NULL, '2026-10-30 23:08:48', '2026-10-30 23:08:48', NULL, 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puertos_config`
--

CREATE TABLE `puertos_config` (
  `id` int(11) NOT NULL,
  `puerto` int(11) NOT NULL,
  `gateway_id` int(11) NOT NULL DEFAULT 1,
  `uso` enum('sms','ivr','ambos') NOT NULL DEFAULT 'ambos',
  `activo` tinyint(1) DEFAULT 0,
  `estado` varchar(50) DEFAULT 'desconocido',
  `operadora` varchar(50) DEFAULT '',
  `numero` varchar(20) DEFAULT NULL,
  `senal` int(11) DEFAULT 0,
  `resultado_raw` varchar(255) DEFAULT '',
  `ultima_verificacion` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `puertos_config`
--

INSERT INTO `puertos_config` (`id`, `puerto`, `gateway_id`, `uso`, `activo`, `estado`, `operadora`, `numero`, `senal`, `resultado_raw`, `ultima_verificacion`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:08', '2026-09-10 16:52:24', '2026-11-27 17:17:08'),
(2, 2, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:08', '2026-09-10 16:52:25', '2026-11-27 17:17:08'),
(3, 3, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:08', '2026-09-10 16:52:25', '2026-11-27 17:17:08'),
(4, 4, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:09', '2026-09-10 16:52:25', '2026-11-27 17:17:09'),
(5, 5, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:09', '2026-09-10 16:52:26', '2026-11-27 17:17:09'),
(6, 6, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:09', '2026-09-10 16:52:26', '2026-11-27 17:17:09'),
(7, 7, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:09', '2026-09-10 16:52:26', '2026-11-27 17:17:09'),
(8, 8, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:10', '2026-09-10 16:52:26', '2026-11-27 17:17:10'),
(9, 9, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:10', '2026-09-10 16:52:27', '2026-11-27 17:17:10'),
(10, 10, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:10', '2026-09-10 16:52:27', '2026-11-27 17:17:10'),
(11, 11, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:11', '2026-09-10 16:52:27', '2026-11-27 17:17:11'),
(12, 12, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:11', '2026-09-10 16:52:27', '2026-11-27 17:17:11'),
(37, 13, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:11', '2026-09-10 17:37:44', '2026-11-27 17:17:11'),
(38, 14, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:12', '2026-09-10 17:37:44', '2026-11-27 17:17:12'),
(39, 15, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:12', '2026-09-10 17:37:45', '2026-11-27 17:17:12'),
(40, 16, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:12', '2026-09-10 17:37:45', '2026-11-27 17:17:12'),
(41, 17, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-11-27 17:17:12', '2026-09-10 17:37:45', '2026-11-27 17:17:12'),
(59, 18, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-11-27 17:17:13', '2026-09-10 17:37:57', '2026-11-27 17:17:13'),
(60, 19, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-11-27 17:17:13', '2026-09-10 17:37:57', '2026-11-27 17:17:13'),
(61, 20, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-11-27 17:17:13', '2026-09-10 17:37:57', '2026-11-27 17:17:13'),
(82, 21, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:14', '2026-09-10 17:38:09', '2026-11-27 17:17:14'),
(83, 22, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-11-27 17:17:14', '2026-09-10 17:38:10', '2026-11-27 17:17:14'),
(84, 23, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:14', '2026-09-10 17:38:10', '2026-11-27 17:17:14'),
(85, 24, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:14', '2026-09-10 17:38:10', '2026-11-27 17:17:14'),
(86, 25, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:15', '2026-09-10 17:38:10', '2026-11-27 17:17:15'),
(87, 26, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-11-27 17:17:15', '2026-09-10 17:38:11', '2026-11-27 17:17:15'),
(88, 27, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:15', '2026-09-10 17:38:11', '2026-11-27 17:17:15'),
(89, 28, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:15', '2026-09-10 17:38:11', '2026-11-27 17:17:15'),
(90, 29, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:16', '2026-09-10 17:38:11', '2026-11-27 17:17:16'),
(91, 30, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:16', '2026-09-10 17:38:12', '2026-11-27 17:17:16'),
(92, 31, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:16', '2026-09-10 17:38:12', '2026-11-27 17:17:16'),
(93, 32, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:16', '2026-09-10 17:38:12', '2026-11-27 17:17:16'),
(1222, 33, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:17', '2026-09-24 11:59:05', '2026-11-27 17:17:17'),
(1223, 34, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:17', '2026-09-24 11:59:05', '2026-11-27 17:17:17'),
(1224, 35, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:17', '2026-09-24 11:59:06', '2026-11-27 17:17:17'),
(1225, 36, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:17', '2026-09-24 11:59:06', '2026-11-27 17:17:17'),
(1226, 37, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:18', '2026-09-24 11:59:06', '2026-11-27 17:17:18'),
(1227, 38, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:18', '2026-09-24 11:59:06', '2026-11-27 17:17:18'),
(1228, 39, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:18', '2026-09-24 11:59:07', '2026-11-27 17:17:18'),
(1229, 40, 1, 'ambos', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-27 17:17:18', '2026-09-24 11:59:07', '2026-11-27 17:17:18'),
(10867, 1, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:41', '2026-09-26 15:05:43', '2026-11-28 10:40:41'),
(10868, 2, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:41', '2026-09-26 15:05:43', '2026-11-28 10:40:41'),
(10869, 3, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:41', '2026-09-26 15:05:43', '2026-11-28 10:40:41'),
(10870, 4, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:41', '2026-09-26 15:05:43', '2026-11-28 10:40:41'),
(10871, 5, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:42', '2026-09-26 15:05:43', '2026-11-28 10:40:42'),
(10872, 6, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:42', '2026-09-26 15:05:43', '2026-11-28 10:40:42'),
(10873, 7, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:42', '2026-09-26 15:05:43', '2026-11-28 10:40:42'),
(10874, 8, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:42', '2026-09-26 15:05:43', '2026-11-28 10:40:42'),
(10875, 9, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:43', '2026-09-26 15:05:43', '2026-11-28 10:40:43'),
(10876, 10, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:43', '2026-09-26 15:05:43', '2026-11-28 10:40:43'),
(10877, 11, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:43', '2026-09-26 15:05:43', '2026-11-28 10:40:43'),
(10878, 12, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:43', '2026-09-26 15:05:43', '2026-11-28 10:40:43'),
(10879, 13, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:44', '2026-09-26 15:05:43', '2026-11-28 10:40:44'),
(10880, 14, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:44', '2026-09-26 15:05:43', '2026-11-28 10:40:44'),
(10881, 15, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:44', '2026-09-26 15:05:43', '2026-11-28 10:40:44'),
(10882, 16, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:44', '2026-09-26 15:05:43', '2026-11-28 10:40:44'),
(10883, 17, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:45', '2026-09-26 15:05:43', '2026-11-28 10:40:45'),
(10884, 18, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:45', '2026-09-26 15:05:43', '2026-11-28 10:40:45'),
(10885, 19, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:45', '2026-09-26 15:05:43', '2026-11-28 10:40:45'),
(10886, 20, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:45', '2026-09-26 15:05:43', '2026-11-28 10:40:45'),
(10887, 21, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:46', '2026-09-26 15:05:43', '2026-11-28 10:40:46'),
(10888, 22, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:46', '2026-09-26 15:05:43', '2026-11-28 10:40:46'),
(10889, 23, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:46', '2026-09-26 15:05:43', '2026-11-28 10:40:46'),
(10890, 24, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:46', '2026-09-26 15:05:43', '2026-11-28 10:40:46'),
(10891, 25, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:47', '2026-09-26 15:05:43', '2026-11-28 10:40:47'),
(10892, 26, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:47', '2026-09-26 15:05:43', '2026-11-28 10:40:47'),
(10893, 27, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:47', '2026-09-26 15:05:43', '2026-11-28 10:40:47'),
(10894, 28, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:47', '2026-09-26 15:05:43', '2026-11-28 10:40:47'),
(10895, 29, 2, 'sms', 1, 'listo', '', NULL, 0, 'sending', '2026-11-28 10:40:48', '2026-09-26 15:05:43', '2026-11-28 10:40:48'),
(10896, 30, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:48', '2026-09-26 15:05:43', '2026-11-28 10:40:48'),
(10897, 31, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:48', '2026-09-26 15:05:43', '2026-11-28 10:40:48'),
(10898, 32, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:48', '2026-09-26 15:05:43', '2026-11-28 10:40:48'),
(10899, 33, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:49', '2026-09-26 15:05:43', '2026-11-28 10:40:49'),
(10900, 34, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:49', '2026-09-26 15:05:43', '2026-11-28 10:40:49'),
(10901, 35, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:49', '2026-09-26 15:05:43', '2026-11-28 10:40:49'),
(10902, 36, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:50', '2026-09-26 15:05:43', '2026-11-28 10:40:50'),
(10903, 37, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:50', '2026-09-26 15:05:43', '2026-11-28 10:40:50'),
(10904, 38, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:51', '2026-09-26 15:05:43', '2026-11-28 10:40:51'),
(10905, 39, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:51', '2026-09-26 15:05:43', '2026-11-28 10:40:51'),
(10906, 40, 2, 'sms', 0, 'no_disponible', '', NULL, 0, 'not ready', '2026-11-28 10:40:51', '2026-09-26 15:05:43', '2026-11-28 10:40:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puertos_config_backup_20260926`
--

CREATE TABLE `puertos_config_backup_20260926` (
  `id` int(11) NOT NULL DEFAULT 0,
  `puerto` int(11) NOT NULL,
  `gateway_id` int(11) NOT NULL DEFAULT 1,
  `uso` enum('sms','ivr','ambos') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'ambos',
  `activo` tinyint(1) DEFAULT 0,
  `estado` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'desconocido',
  `operadora` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '',
  `numero` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `senal` int(11) DEFAULT 0,
  `resultado_raw` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '',
  `ultima_verificacion` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `puertos_config_backup_20260926`
--

INSERT INTO `puertos_config_backup_20260926` (`id`, `puerto`, `gateway_id`, `uso`, `activo`, `estado`, `operadora`, `numero`, `senal`, `resultado_raw`, `ultima_verificacion`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-09-26 14:20:32', '2026-09-10 16:52:24', '2026-09-26 14:20:32'),
(2, 2, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-09-26 14:20:32', '2026-09-10 16:52:25', '2026-09-26 14:20:32'),
(3, 3, 1, 'ambos', 1, 'listo', '', NULL, 0, 'sending', '2026-09-26 14:20:33', '2026-09-10 16:52:25', '2026-09-26 14:20:33'),
(4, 4, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:33', '2026-09-10 16:52:25', '2026-09-26 14:20:33'),
(5, 5, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:33', '2026-09-10 16:52:26', '2026-09-26 14:20:33'),
(6, 6, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:34', '2026-09-10 16:52:26', '2026-09-26 14:20:34'),
(7, 7, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:34', '2026-09-10 16:52:26', '2026-09-26 14:20:34'),
(8, 8, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:34', '2026-09-10 16:52:26', '2026-09-26 14:20:34'),
(9, 9, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:35', '2026-09-10 16:52:27', '2026-09-26 14:20:35'),
(10, 10, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:35', '2026-09-10 16:52:27', '2026-09-26 14:20:35'),
(11, 11, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:35', '2026-09-10 16:52:27', '2026-09-26 14:20:35'),
(12, 12, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:36', '2026-09-10 16:52:27', '2026-09-26 14:20:36'),
(37, 13, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:36', '2026-09-10 17:37:44', '2026-09-26 14:20:36'),
(38, 14, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:36', '2026-09-10 17:37:44', '2026-09-26 14:20:36'),
(39, 15, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:37', '2026-09-10 17:37:45', '2026-09-26 14:20:37'),
(40, 16, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:37', '2026-09-10 17:37:45', '2026-09-26 14:20:37'),
(41, 17, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:37', '2026-09-10 17:37:45', '2026-09-26 14:20:37'),
(59, 18, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:38', '2026-09-10 17:37:57', '2026-09-26 14:20:38'),
(60, 19, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:38', '2026-09-10 17:37:57', '2026-09-26 14:20:38'),
(61, 20, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:38', '2026-09-10 17:37:57', '2026-09-26 14:20:38'),
(82, 21, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:39', '2026-09-10 17:38:09', '2026-09-26 14:20:39'),
(83, 22, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:39', '2026-09-10 17:38:10', '2026-09-26 14:20:39'),
(84, 23, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:39', '2026-09-10 17:38:10', '2026-09-26 14:20:39'),
(85, 24, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:39', '2026-09-10 17:38:10', '2026-09-26 14:20:39'),
(86, 25, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:40', '2026-09-10 17:38:10', '2026-09-26 14:20:40'),
(87, 26, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:40', '2026-09-10 17:38:11', '2026-09-26 14:20:40'),
(88, 27, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:40', '2026-09-10 17:38:11', '2026-09-26 14:20:40'),
(89, 28, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:41', '2026-09-10 17:38:11', '2026-09-26 14:20:41'),
(90, 29, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:41', '2026-09-10 17:38:11', '2026-09-26 14:20:41'),
(91, 30, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:41', '2026-09-10 17:38:12', '2026-09-26 14:20:41'),
(92, 31, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:42', '2026-09-10 17:38:12', '2026-09-26 14:20:42'),
(93, 32, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:42', '2026-09-10 17:38:12', '2026-09-26 14:20:42'),
(1222, 33, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:42', '2026-09-24 11:59:05', '2026-09-26 14:20:42'),
(1223, 34, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:43', '2026-09-24 11:59:05', '2026-09-26 14:20:43'),
(1224, 35, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:43', '2026-09-24 11:59:06', '2026-09-26 14:20:43'),
(1225, 36, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:43', '2026-09-24 11:59:06', '2026-09-26 14:20:43'),
(1226, 37, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:44', '2026-09-24 11:59:06', '2026-09-26 14:20:44'),
(1227, 38, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:44', '2026-09-24 11:59:06', '2026-09-26 14:20:44'),
(1228, 39, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:44', '2026-09-24 11:59:07', '2026-09-26 14:20:44'),
(1229, 40, 1, 'ambos', 0, 'sin_sim', '', NULL, 0, 'not ready', '2026-09-26 14:20:45', '2026-09-24 11:59:07', '2026-09-26 14:20:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_diario`
--

CREATE TABLE `reporte_diario` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `total_envios` int(11) DEFAULT 0,
  `exitosos` int(11) DEFAULT 0,
  `fallidos` int(11) DEFAULT 0,
  `campanas_activas` int(11) DEFAULT 0,
  `detalle` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `reporte_diario`
--

INSERT INTO `reporte_diario` (`id`, `fecha`, `total_envios`, `exitosos`, `fallidos`, `campanas_activas`, `detalle`) VALUES
(1, '2026-09-08', 24, 24, 0, 0, NULL),
(13, '2026-09-09', 32, 32, 0, 0, NULL),
(29, '2026-09-10', 38, 36, 2, 0, NULL),
(45, '2026-09-11', 80, 80, 0, 0, NULL),
(61, '2026-10-28', 601, 601, 0, 0, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `campanas`
--
ALTER TABLE `campanas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_campana_estado` (`estado`),
  ADD KEY `idx_campanas_gateway` (`gateway_id`);

--
-- Indices de la tabla `campana_detalles`
--
ALTER TABLE `campana_detalles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detalle_campana` (`campana_id`),
  ADD KEY `idx_detalle_estado` (`estado`),
  ADD KEY `idx_cedente` (`cedente_codigo`,`cedente_tipo`);

--
-- Indices de la tabla `cedentes`
--
ALTER TABLE `cedentes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_codigo` (`codigo`);

--
-- Indices de la tabla `chips`
--
ALTER TABLE `chips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `idx_chips_gateway` (`gateway_id`),
  ADD KEY `idx_chips_uso` (`uso`),
  ADD KEY `idx_chips_puerto` (`puerto`),
  ADD KEY `idx_cedula_ejecutivo` (`cedula_ejecutivo`);

--
-- Indices de la tabla `chips_ejecutivos`
--
ALTER TABLE `chips_ejecutivos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `ejecutivos`
--
ALTER TABLE `ejecutivos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cedente_id` (`cedente_id`);

--
-- Indices de la tabla `gateways`
--
ALTER TABLE `gateways`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_nombre` (`nombre`);

--
-- Indices de la tabla `ivr_campanas`
--
ALTER TABLE `ivr_campanas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ivr_capacidad_diaria`
--
ALTER TABLE `ivr_capacidad_diaria`
  ADD PRIMARY KEY (`fecha`);

--
-- Indices de la tabla `ivr_capacidad_historica`
--
ALTER TABLE `ivr_capacidad_historica`
  ADD PRIMARY KEY (`fecha`,`gateway_id`);

--
-- Indices de la tabla `ivr_detalles`
--
ALTER TABLE `ivr_detalles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_telefono_fecha` (`telefono`,`fecha_procesado`),
  ADD KEY `idx_det_estado_campana` (`estado`,`campana_id`,`telefono`);

--
-- Indices de la tabla `ivr_plantillas`
--
ALTER TABLE `ivr_plantillas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_nombre` (`nombre`);

--
-- Indices de la tabla `nomina_trabajadores`
--
ALTER TABLE `nomina_trabajadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD KEY `idx_cedula` (`cedula`),
  ADD KEY `idx_oficina` (`oficina`),
  ADD KEY `idx_producto` (`producto`),
  ADD KEY `idx_cargo` (`cargo`);

--
-- Indices de la tabla `planificacion_config`
--
ALTER TABLE `planificacion_config`
  ADD PRIMARY KEY (`clave`,`gateway_id`);

--
-- Indices de la tabla `planificacion_diaria`
--
ALTER TABLE `planificacion_diaria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fecha_ced_tipo` (`fecha`,`cedente_codigo`,`cedente_tipo`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `idx_planif_gateway` (`gateway_id`);

--
-- Indices de la tabla `planificacion_ivr_v2`
--
ALTER TABLE `planificacion_ivr_v2`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_plan` (`gateway_id`,`fecha`,`cedente_codigo`,`tipo`);

--
-- Indices de la tabla `planificacion_log`
--
ALTER TABLE `planificacion_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- Indices de la tabla `plantillas`
--
ALTER TABLE `plantillas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `puertos_config`
--
ALTER TABLE `puertos_config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_gateway_puerto` (`gateway_id`,`puerto`),
  ADD KEY `idx_puertos_gateway` (`gateway_id`),
  ADD KEY `idx_puertos_uso` (`uso`);

--
-- Indices de la tabla `reporte_diario`
--
ALTER TABLE `reporte_diario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fecha_unico` (`fecha`),
  ADD KEY `idx_reporte_fecha` (`fecha`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `campanas`
--
ALTER TABLE `campanas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT de la tabla `campana_detalles`
--
ALTER TABLE `campana_detalles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13214;

--
-- AUTO_INCREMENT de la tabla `cedentes`
--
ALTER TABLE `cedentes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `chips`
--
ALTER TABLE `chips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=216;

--
-- AUTO_INCREMENT de la tabla `chips_ejecutivos`
--
ALTER TABLE `chips_ejecutivos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ejecutivos`
--
ALTER TABLE `ejecutivos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `gateways`
--
ALTER TABLE `gateways`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ivr_campanas`
--
ALTER TABLE `ivr_campanas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT de la tabla `ivr_detalles`
--
ALTER TABLE `ivr_detalles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9633;

--
-- AUTO_INCREMENT de la tabla `ivr_plantillas`
--
ALTER TABLE `ivr_plantillas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `nomina_trabajadores`
--
ALTER TABLE `nomina_trabajadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `planificacion_diaria`
--
ALTER TABLE `planificacion_diaria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3341;

--
-- AUTO_INCREMENT de la tabla `planificacion_ivr_v2`
--
ALTER TABLE `planificacion_ivr_v2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT de la tabla `planificacion_log`
--
ALTER TABLE `planificacion_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `plantillas`
--
ALTER TABLE `plantillas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `puertos_config`
--
ALTER TABLE `puertos_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23570;

--
-- AUTO_INCREMENT de la tabla `reporte_diario`
--
ALTER TABLE `reporte_diario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `campana_detalles`
--
ALTER TABLE `campana_detalles`
  ADD CONSTRAINT `campana_detalles_ibfk_1` FOREIGN KEY (`campana_id`) REFERENCES `campanas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ejecutivos`
--
ALTER TABLE `ejecutivos`
  ADD CONSTRAINT `ejecutivos_ibfk_1` FOREIGN KEY (`cedente_id`) REFERENCES `cedentes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
