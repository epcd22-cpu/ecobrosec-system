-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 30-11-2026 a las 12:58:53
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
-- Base de datos: `cobrosec_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cal_cuentas`
--

CREATE TABLE `cal_cuentas` (
  `id` int(11) NOT NULL,
  `cuenta_id` int(11) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `nivel_actual` int(11) DEFAULT 1,
  `enviados_hoy` int(11) DEFAULT 0,
  `ultimo_envio` datetime DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cal_logs`
--

CREATE TABLE `cal_logs` (
  `id` int(11) NOT NULL,
  `cuenta_id` int(11) DEFAULT NULL,
  `destinatario` varchar(255) DEFAULT NULL,
  `asunto` varchar(255) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `campanas_envio`
--

CREATE TABLE `campanas_envio` (
  `id` int(11) NOT NULL,
  `nombre_documento` varchar(255) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `cuenta_email` varchar(255) NOT NULL,
  `cuenta_id` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT 0,
  `enviados` int(11) DEFAULT 0,
  `errores` int(11) DEFAULT 0,
  `estado` varchar(50) DEFAULT 'pendiente',
  `progreso` int(11) DEFAULT 0,
  `archivo_csv` longtext DEFAULT NULL,
  `asunto_general` text DEFAULT NULL,
  `asunto` text DEFAULT NULL,
  `plantilla_id` int(11) DEFAULT NULL,
  `fecha_inicio` datetime DEFAULT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `en_cola` int(11) DEFAULT 0,
  `procesados` int(11) DEFAULT 0,
  `pausado` tinyint(1) DEFAULT 0,
  `fecha_inicio_envio` datetime DEFAULT NULL,
  `fecha_fin_envio` datetime DEFAULT NULL,
  `fecha_pausa` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `campanas_envio`
--

INSERT INTO `campanas_envio` (`id`, `nombre_documento`, `usuario`, `cuenta_email`, `cuenta_id`, `total`, `enviados`, `errores`, `estado`, `progreso`, `archivo_csv`, `asunto_general`, `asunto`, `plantilla_id`, `fecha_inicio`, `fecha_fin`, `created_at`, `en_cola`, `procesados`, `pausado`, `fecha_inicio_envio`, `fecha_fin_envio`, `fecha_pausa`) VALUES
(189, '19082026 MXE TI L01 AMGV', 'admin', 'alexandraaguirrerm30@gmail.com', 17, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, NULL, NULL, '2026-09-02 22:19:47', 0, 2, 0, '2026-09-02 18:19:50', '2026-09-02 18:19:54', NULL),
(190, '19082026 MXE TI L02 AMGV', 'admin', 'consorciojuridicocobrosec@gmail.com', 18, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, NULL, NULL, '2026-09-02 22:53:33', 0, 2, 0, '2026-09-02 18:53:37', '2026-09-02 18:53:40', NULL),
(191, '19082026 MXE TI L01 AMGV', 'admin', 'edmajuridicoamg@gmail.com', 19, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, NULL, NULL, '2026-09-02 23:04:08', 0, 2, 0, '2026-09-02 19:04:10', '2026-09-02 19:04:21', NULL),
(192, '19082026 MXE TI L01 AMGV', 'admin', 'consorciojuridicoedcob@gmail.com', 9, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, NULL, NULL, '2026-09-02 23:10:32', 0, 2, 0, '2026-09-02 19:10:34', '2026-09-02 19:10:40', NULL),
(193, '19082026 MXE TI L01 AMGV', 'admin', 'consorciojuridicocobrosec@gmail.com', 18, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, NULL, NULL, '2026-09-02 23:12:50', 0, 2, 0, '2026-09-02 19:12:52', '2026-09-02 19:12:54', NULL),
(194, '19082026 MXE TI L02 AMGV', 'admin', 'consorciojuridicocobrosec@gmail.com', 18, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, NULL, NULL, '2026-09-02 23:15:30', 0, 2, 0, '2026-09-02 19:15:32', '2026-09-02 19:15:34', NULL),
(195, '19082026 MXE TI L01 AMGV', 'admin', 'consorciojuridicocobrosec@gmail.com', 18, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, NULL, NULL, '2026-09-03 16:40:48', 0, 2, 0, '2026-09-03 12:40:52', '2026-09-03 12:40:56', NULL),
(196, '19082026 MXE TI L01 AMGV', 'admin', 'marcimexjuridico7@gmail.com', 20, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, '2026-09-03 14:12:52', '2026-09-03 14:12:53', '2026-09-03 18:12:49', 0, 0, 0, NULL, NULL, NULL),
(197, '19082026 MXE TI L02 AMGV', 'admin', 'edmasoporte1@outlook.com', 24, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, '2026-09-03 16:29:19', '2026-09-03 16:29:20', '2026-09-03 20:29:17', 0, 0, 0, NULL, NULL, NULL),
(198, '19082026 MXE TI L02 AMGV', 'admin', 'elvis@edma.ec', 25, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, '2026-09-04 12:05:54', '2026-09-04 12:05:55', '2026-09-04 16:05:52', 0, 0, 0, NULL, NULL, NULL),
(199, '24082026 ELVIS PRUEBA', 'admin', 'edmajuridicoamg@gmail.com', 19, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 29, '2026-09-04 12:34:55', '2026-09-04 12:34:56', '2026-09-04 16:34:53', 0, 0, 0, NULL, NULL, NULL),
(200, 'hola', 'admin', 'uefedericofroebelmachachi@gmail.com', 1, 3, 3, 0, 'completado', 100, '﻿correo,nombre,ci,referencia,telefonos_ejecutivo,correo_ejecutivo\r\nelvis_paul100@hotmail.com,Elvis Centeno,1722369261,,0979358368,elvis@edma.ec\r\nepcd22@gmail.com,Carlos Jacome,1722369261,,0979358368,maria@edma.ec\r\nedmasoporte1@gmail.com,Pedro Neto,1722369261,,0979358368,carlos@edma.ec\r\n', NULL, 'Urgente', 29, '2026-09-24 23:50:50', '2026-09-24 23:50:51', '2026-09-25 03:50:47', 0, 0, 0, NULL, NULL, NULL),
(201, 'Prueba 2', 'admin', 'atencionclientesdemacontact01@gmail.com', 3, 3, 3, 0, 'completado', 100, '﻿correo,nombre,ci,referencia,telefonos_ejecutivo,correo_ejecutivo\r\nelvis_paul100@hotmail.com,Elvis Centeno,1722369261,,0979358368,elvis@edma.ec\r\nepcd22@gmail.com,Carlos Jacome,1722369261,,0979358368,maria@edma.ec\r\nedmasoporte1@gmail.com,Pedro Neto,1722369261,,0979358368,carlos@edma.ec\r\n', NULL, 'Prueba', 29, '2026-09-24 23:53:28', '2026-09-24 23:53:29', '2026-09-25 03:53:25', 0, 0, 0, NULL, NULL, NULL),
(202, 'Prueba 2', 'admin', 'edmasoporte1@outlook.com', 24, 3, 3, 0, 'completado', 100, '﻿correo,nombre,ci,referencia,telefonos_ejecutivo,correo_ejecutivo\r\nelvis_paul100@hotmail.com,Elvis Centeno,1722369261,,0979358368,elvis@edma.ec\r\nepcd22@gmail.com,Carlos Jacome,1722369261,,0979358368,maria@edma.ec\r\nedmasoporte1@gmail.com,Pedro Neto,1722369261,,0979358368,carlos@edma.ec\r\n', NULL, 'hola', 29, '2026-09-24 23:57:38', '2026-09-24 23:57:38', '2026-09-25 03:57:35', 0, 0, 0, NULL, NULL, NULL),
(203, 'Prueba 2', 'admin', 'edmasoporte2@outlook.com', 22, 3, 3, 0, 'completado', 100, '﻿correo,nombre,ci,referencia,telefonos_ejecutivo,correo_ejecutivo\r\nelvis_paul100@hotmail.com,Elvis Centeno,1722369261,,0979358368,elvis@edma.ec\r\nepcd22@gmail.com,Carlos Jacome,1722369261,,0979358368,maria@edma.ec\r\nedmasoporte1@gmail.com,Pedro Neto,1722369261,,0979358368,carlos@edma.ec\r\n', NULL, 'Urgente', 29, '2026-09-25 00:28:59', '2026-09-25 00:29:00', '2026-09-25 04:28:56', 0, 0, 0, NULL, NULL, NULL),
(204, 'Prueba 2', 'admin', 'uefedericofroebelmachachi@gmail.com', 1, 3, 3, 0, 'completado', 100, '﻿correo,nombre,ci,referencia,telefonos_ejecutivo,correo_ejecutivo\r\nelvis_paul100@hotmail.com,Elvis Centeno,1722369261,,0979358368,elvis@edma.ec\r\nepcd22@gmail.com,Carlos Jacome,1722369261,,0979358368,maria@edma.ec\r\nedmasoporte1@gmail.com,Pedro Neto,1722369261,,0979358368,carlos@edma.ec\r\n', NULL, 'Urgente', 29, '2026-09-25 00:30:27', '2026-09-25 00:30:28', '2026-09-25 04:30:24', 0, 0, 0, NULL, NULL, NULL),
(205, 'Prueba 2', 'admin', 'edmasoporte1@gmail.com', 21, 3, 3, 0, 'completado', 100, '﻿correo,nombre,ci,referencia,telefonos_ejecutivo,correo_ejecutivo\r\nelvis_paul100@hotmail.com,Elvis Centeno,1722369261,,0979358368,elvis@edma.ec\r\nepcd22@gmail.com,Carlos Jacome,1722369261,,0979358368,maria@edma.ec\r\nedmasoporte1@gmail.com,Pedro Neto,1722369261,,0979358368,carlos@edma.ec\r\n', NULL, 'Regularice su obligación', 29, '2026-09-25 01:18:37', '2026-09-25 01:18:38', '2026-09-25 05:18:32', 0, 0, 0, NULL, NULL, NULL),
(206, '25052026 MXE', 'admin', 'elvis@edma.ec', 25, 3, 3, 0, 'completado', 100, '﻿correo,nombre,ci,referencia,telefonos_ejecutivo,correo_ejecutivo\r\nelvis_paul100@hotmail.com,Elvis Centeno,1722369261,,0979358368,elvis@edma.ec\r\nepcd22@gmail.com,Carlos Jacome,1722369261,,0979358368,maria@edma.ec\r\nedmasoporte1@gmail.com,Pedro Neto,1722369261,,0979358368,carlos@edma.ec\r\n', NULL, 'Urgente', 29, '2026-09-25 02:08:29', '2026-09-25 02:08:30', '2026-09-25 06:02:23', 0, 0, 0, NULL, NULL, NULL),
(207, '19082026 MXE TI L01 AMGV', 'epcenteno', 'uefedericofroebelmachachi@gmail.com', 1, 2, 2, 0, 'completado', 100, '﻿CORREO,NOMBRE,CI,REFERENCIA,TELEFONO_EJECUTIVO,CORREO_EJECUTIVO\r\nedmasoporte1@outlook.com,CENTENO DEFAS ELVIS PAUL,1722369251,,979358368,elvis@edma.ec\r\nedmasoporte2@outlook.com,Juan Pérez,1722369251,,979358368,juan@edma.ec\r\n', NULL, 'Comunicado importante', 45, '2026-10-09 11:51:45', '2026-10-09 11:51:46', '2026-10-09 15:51:43', 0, 0, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cola_envios`
--

CREATE TABLE `cola_envios` (
  `id` int(11) NOT NULL,
  `campana_id` int(11) NOT NULL,
  `cuenta_id` int(11) NOT NULL,
  `plantilla_id` int(11) DEFAULT NULL,
  `destinatario` varchar(255) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `asunto` varchar(255) DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `estado` enum('pendiente','enviado','error','cancelado','pausado') DEFAULT 'pendiente',
  `intentos` int(11) DEFAULT 0,
  `mensaje_error` text DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_envio` datetime DEFAULT NULL,
  `fecha_procesado` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cola_envios`
--

INSERT INTO `cola_envios` (`id`, `campana_id`, `cuenta_id`, `plantilla_id`, `destinatario`, `nombre`, `asunto`, `mensaje`, `estado`, `intentos`, `mensaje_error`, `fecha_creacion`, `fecha_envio`, `fecha_procesado`) VALUES
(1, 181, 22, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 15:55:25', '2026-09-02 16:07:33', NULL),
(2, 181, 22, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 15:55:25', '2026-09-02 16:07:33', NULL),
(7, 184, 8, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 16:34:06', '2026-09-02 16:39:12', NULL),
(8, 184, 8, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 16:34:06', '2026-09-02 16:39:14', NULL),
(9, 184, 8, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 16:41:16', '2026-09-02 16:42:30', NULL),
(10, 184, 8, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 16:41:16', '2026-09-02 16:42:32', NULL),
(25, 186, 6, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:19:26', '2026-09-02 17:24:12', NULL),
(26, 186, 6, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:19:26', '2026-09-02 17:24:13', NULL),
(27, 186, 6, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:37:22', '2026-09-02 17:37:30', NULL),
(28, 186, 6, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:37:22', '2026-09-02 17:37:32', NULL),
(29, 186, 6, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:37:34', '2026-09-02 17:37:39', NULL),
(30, 186, 6, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:37:34', '2026-09-02 17:37:40', NULL),
(31, 186, 6, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:37:40', '2026-09-02 17:37:57', NULL),
(32, 186, 6, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:37:40', '2026-09-02 17:37:58', NULL),
(33, 187, 19, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:55:00', '2026-09-02 17:55:08', NULL),
(34, 187, 19, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:55:00', '2026-09-02 17:55:09', NULL),
(35, 188, 18, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:57:40', '2026-09-02 17:57:47', NULL),
(36, 188, 18, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 17:57:40', '2026-09-02 17:57:48', NULL),
(37, 189, 17, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 18:19:50', '2026-09-02 18:19:52', NULL),
(38, 189, 17, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 18:19:50', '2026-09-02 18:19:54', NULL),
(39, 190, 18, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 18:53:37', '2026-09-02 18:53:40', NULL),
(40, 190, 18, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 18:53:37', '2026-09-02 18:53:40', NULL),
(41, 191, 19, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:04:10', '2026-09-02 19:04:15', NULL),
(42, 191, 19, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:04:10', '2026-09-02 19:04:21', NULL),
(43, 192, 9, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:10:34', '2026-09-02 19:10:38', NULL),
(44, 192, 9, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:10:34', '2026-09-02 19:10:40', NULL),
(45, 193, 18, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:12:52', '2026-09-02 19:12:54', NULL),
(46, 193, 18, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:12:52', '2026-09-02 19:12:54', NULL),
(47, 194, 18, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:15:32', '2026-09-02 19:15:33', NULL),
(48, 194, 18, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 02/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-02 19:15:32', '2026-09-02 19:15:34', NULL),
(49, 195, 18, 29, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'Comunicado importante', 'QUITO, 03/09/2026\r\nEstimado/a CENTENO DEFAS ELVIS PAUL,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: elvis@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-03 12:40:52', '2026-09-03 12:40:56', NULL),
(50, 195, 18, 29, 'edmasoporte2@outlook.com', 'Juan Pérez', 'Comunicado importante', 'QUITO, 03/09/2026\r\nEstimado/a Juan Pérez,\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: 979358368\r\n•	📧 Correo electrónico: juan@edma.ec\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'enviado', 0, NULL, '2026-09-03 12:40:52', '2026-09-03 12:40:56', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_envio`
--

CREATE TABLE `configuracion_envio` (
  `id` int(11) NOT NULL,
  `clave` varchar(50) DEFAULT NULL,
  `valor` text DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `configuracion_envio`
--

INSERT INTO `configuracion_envio` (`id`, `clave`, `valor`, `descripcion`) VALUES
(1, 'pausa_min', '200', 'Pausa mínima entre envíos (ms)'),
(2, 'pausa_max', '400', 'Pausa máxima entre envíos (ms)'),
(3, 'pausa_lote', '2000', 'Pausa cada N envíos (ms)'),
(4, 'envios_por_lote', '25', 'Envíos antes de pausa larga'),
(5, 'limite_diario_global', '2000', 'Límite diario global de envíos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_correo`
--

CREATE TABLE `cuentas_correo` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nombre_mostrar` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `tipo` enum('gmail','outlook','smtp','custom') DEFAULT 'gmail',
  `smtp_host` varchar(255) DEFAULT 'smtp.gmail.com',
  `smtp_port` int(11) DEFAULT 587,
  `smtp_encryption` varchar(10) DEFAULT 'tls',
  `limite_diario` int(11) DEFAULT 500,
  `enviados_hoy` int(11) DEFAULT 0,
  `ultimo_envio` datetime DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `prioridad` int(11) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuentas_correo`
--

INSERT INTO `cuentas_correo` (`id`, `email`, `nombre_mostrar`, `password`, `tipo`, `smtp_host`, `smtp_port`, `smtp_encryption`, `limite_diario`, `enviados_hoy`, `ultimo_envio`, `activo`, `prioridad`, `created_at`, `updated_at`) VALUES
(1, 'uefedericofroebelmachachi@gmail.com', 'Elvis Pruebas', 'uguwopdoyhhbfcns', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 11, '2026-10-09 11:51:46', 1, 1, '2026-08-26 17:55:03', '2026-10-09 11:51:46'),
(2, 'departamentolegalcobrosec@gmail.com', 'ERIKA BARRENO', 'smxbjwhxugcvphpu', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-31 14:24:16', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(3, 'atencionclientesdemacontact01@gmail.com', 'ERIKA BARRENO', 'quibvbuuxognyhes', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 3, '2026-09-24 23:53:29', 1, 1, '2026-08-26 17:55:03', '2026-09-24 23:53:29'),
(4, 'edmacontactcenter5@gmail.com', 'GEOVANNY LEMA', 'dyjecukkwozeaxqo', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-26 18:18:26', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(5, 'edmasolidaro4@gmail.com', 'GEOVANNY LEMA', 'ofggminmmyymtcks', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-27 16:50:10', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(6, 'edmasolidaro3@gmail.com', 'GEOVANNY LEMA', 'eulqeoyiuebkoiie', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-09-02 17:37:58', 1, 1, '2026-08-26 17:55:03', '2026-09-04 10:25:00'),
(7, 'edmacontactcenter8@gmail.com', 'GEOVANNY LEMA', 'czwmuiekifonfwxy', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-31 13:27:27', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(8, 'cobrosecviviana@gmail.com', 'MAYRA CAIZA', 'yhiozzrvjxtaepdf', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-09-02 16:42:32', 1, 1, '2026-08-26 17:55:03', '2026-09-04 10:25:00'),
(9, 'consorciojuridicoedcob@gmail.com', 'MAYRA CAIZA', 'dhinmekhmwrvvujx', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-09-02 19:10:40', 1, 1, '2026-08-26 17:55:03', '2026-09-04 10:25:00'),
(10, 'rmcobrosectores@gmail.com', 'DANILO CHIGUANO', 'zwaiascxfhrdbukw', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-31 13:06:33', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(11, 'torressecdamian@gmail.com', 'DANILO CHIGUANO', 'krkelaexldhltpex', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-31 18:20:23', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(12, 'damiantorressec@gmail.com', 'DANILO CHIGUANO', 'lvsljiaabzpljbhf', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-09-02 17:00:55', 1, 1, '2026-08-26 17:55:03', '2026-09-04 10:25:00'),
(13, 'torrescdamianda@gmail.com', 'DANILO CHIGUANO', 'rtzhrwlrvvjauxgk', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-28 14:09:09', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(15, 'rieranelson74@gmail.com', 'JESICA CALVACHE', 'ajovovihlqcvrqyu', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-09-02 14:46:33', 1, 1, '2026-08-26 17:55:03', '2026-09-04 10:25:00'),
(16, 'nelsonriera39@gmail.com', 'JESICA CALVACHE', 'lygfvwepadjjtqsa', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-08-26 18:23:36', 1, 1, '2026-08-26 17:55:03', '2026-09-02 14:31:07'),
(17, 'alexandraaguirrerm30@gmail.com', 'KASANDRA GUACAPIÑA', 'ljpawbplddylqcsf', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 0, '2026-09-02 18:19:54', 1, 1, '2026-08-26 17:55:03', '2026-09-04 10:25:00'),
(18, 'consorciojuridicocobrosec@gmail.com', 'KASANDRA GUACAPIÑA', 'ddvnkzqaucejhgjm', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 12, '2026-09-03 12:40:56', 1, 1, '2026-08-26 17:55:03', '2026-09-03 12:40:56'),
(19, 'edmajuridicoamg@gmail.com', 'ANA MARIA GUZMAN', 'vikxyeuilwfekvow', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 2, '2026-09-04 12:34:55', 1, 1, '2026-08-26 17:55:03', '2026-09-04 12:34:55'),
(20, 'marcimexjuridico7@gmail.com', 'GEOVANNY LEMA', 'ntinhkqwylkrtjaj', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 2, '2026-09-03 14:12:53', 1, 1, '2026-08-26 17:55:03', '2026-09-03 14:12:53'),
(21, 'edmasoporte1@gmail.com', 'ELVIS CENTENO', 'vjbv mizr xypm guwr', 'gmail', 'smtp.gmail.com', 587, 'tls', 500, 3, '2026-09-25 01:18:38', 1, 1, '2026-08-26 17:55:03', '2026-09-25 01:18:38'),
(22, 'edmasoporte2@outlook.com', 'Elvis Outlook', 'rocafuokhwqevrtf', 'outlook', 'smtp.gmail.com', 587, 'tls', 500, 3, '2026-09-25 00:29:00', 1, 1, '2026-08-28 10:34:01', '2026-09-25 00:29:00'),
(23, 'soporte@cobrosec.ec', 'COBROSEC - Soporte', 'soporte*001', 'custom', 'mail.cobrosec.ec', 587, 'tls', 1000, 3, '2026-09-03 12:41:51', 1, 1, '2026-08-28 11:26:39', '2026-09-03 12:41:51'),
(24, 'edmasoporte1@outlook.com', 'Elvis 6', 'ytxeqnqnqtaljdof', 'outlook', 'smtp.office365.com', 587, 'tls', 500, 5, '2026-09-24 23:57:38', 1, 1, '2026-09-01 11:36:36', '2026-09-24 23:57:38'),
(25, 'elvis@edma.ec', 'EPCD', 'Ecenteno2026', 'custom', '', 0, 'tls', 500, 8, '2026-09-25 02:08:30', 1, 1, '2026-09-04 12:05:24', '2026-09-25 02:08:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_campana`
--

CREATE TABLE `detalle_campana` (
  `id` int(11) NOT NULL,
  `campana_id` int(11) NOT NULL,
  `destinatario` varchar(255) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `estado` varchar(50) DEFAULT 'pendiente',
  `mensaje_error` text DEFAULT NULL,
  `fecha_envio` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_campana`
--

INSERT INTO `detalle_campana` (`id`, `campana_id`, `destinatario`, `nombre`, `estado`, `mensaje_error`, `fecha_envio`) VALUES
(806, 189, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-02 18:19:52'),
(807, 189, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-02 18:19:54'),
(808, 190, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-02 18:53:40'),
(809, 190, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-02 18:53:40'),
(810, 191, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-02 19:04:15'),
(811, 191, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-02 19:04:21'),
(812, 192, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-02 19:10:38'),
(813, 192, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-02 19:10:40'),
(814, 193, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-02 19:12:54'),
(815, 193, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-02 19:12:54'),
(816, 194, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-02 19:15:33'),
(817, 194, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-02 19:15:34'),
(818, 195, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-03 12:40:56'),
(819, 195, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-03 12:40:56'),
(820, 196, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-03 14:12:52'),
(821, 196, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-03 14:12:53'),
(822, 197, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-03 16:29:19'),
(823, 197, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-03 16:29:20'),
(824, 198, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-04 12:05:54'),
(825, 198, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-04 12:05:55'),
(826, 199, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-09-04 12:34:55'),
(827, 199, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-09-04 12:34:55'),
(828, 200, 'elvis_paul100@hotmail.com', 'Elvis Centeno', 'enviado', NULL, '2026-09-24 23:50:50'),
(829, 200, 'epcd22@gmail.com', 'Carlos Jacome', 'enviado', NULL, '2026-09-24 23:50:51'),
(830, 200, 'edmasoporte1@gmail.com', 'Pedro Neto', 'enviado', NULL, '2026-09-24 23:50:51'),
(831, 201, 'elvis_paul100@hotmail.com', 'Elvis Centeno', 'enviado', NULL, '2026-09-24 23:53:28'),
(832, 201, 'epcd22@gmail.com', 'Carlos Jacome', 'enviado', NULL, '2026-09-24 23:53:29'),
(833, 201, 'edmasoporte1@gmail.com', 'Pedro Neto', 'enviado', NULL, '2026-09-24 23:53:29'),
(834, 202, 'elvis_paul100@hotmail.com', 'Elvis Centeno', 'enviado', NULL, '2026-09-24 23:57:38'),
(835, 202, 'epcd22@gmail.com', 'Carlos Jacome', 'enviado', NULL, '2026-09-24 23:57:38'),
(836, 202, 'edmasoporte1@gmail.com', 'Pedro Neto', 'enviado', NULL, '2026-09-24 23:57:38'),
(837, 203, 'elvis_paul100@hotmail.com', 'Elvis Centeno', 'enviado', NULL, '2026-09-25 00:28:59'),
(838, 203, 'epcd22@gmail.com', 'Carlos Jacome', 'enviado', NULL, '2026-09-25 00:28:59'),
(839, 203, 'edmasoporte1@gmail.com', 'Pedro Neto', 'enviado', NULL, '2026-09-25 00:29:00'),
(840, 204, 'elvis_paul100@hotmail.com', 'Elvis Centeno', 'enviado', NULL, '2026-09-25 00:30:27'),
(841, 204, 'epcd22@gmail.com', 'Carlos Jacome', 'enviado', NULL, '2026-09-25 00:30:27'),
(842, 204, 'edmasoporte1@gmail.com', 'Pedro Neto', 'enviado', NULL, '2026-09-25 00:30:28'),
(843, 205, 'elvis_paul100@hotmail.com', 'Elvis Centeno', 'enviado', NULL, '2026-09-25 01:18:37'),
(844, 205, 'epcd22@gmail.com', 'Carlos Jacome', 'enviado', NULL, '2026-09-25 01:18:38'),
(845, 205, 'edmasoporte1@gmail.com', 'Pedro Neto', 'enviado', NULL, '2026-09-25 01:18:38'),
(846, 206, 'elvis_paul100@hotmail.com', 'Elvis Centeno', 'enviado', NULL, '2026-09-25 02:08:29'),
(847, 206, 'epcd22@gmail.com', 'Carlos Jacome', 'enviado', NULL, '2026-09-25 02:08:30'),
(848, 206, 'edmasoporte1@gmail.com', 'Pedro Neto', 'enviado', NULL, '2026-09-25 02:08:30'),
(849, 207, 'edmasoporte1@outlook.com', 'CENTENO DEFAS ELVIS PAUL', 'enviado', NULL, '2026-10-09 11:51:45'),
(850, 207, 'edmasoporte2@outlook.com', 'Juan Pérez', 'enviado', NULL, '2026-10-09 11:51:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oficinas`
--

CREATE TABLE `oficinas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ciudad` varchar(60) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `oficinas`
--

INSERT INTO `oficinas` (`id`, `nombre`, `ciudad`, `direccion`, `telefono`, `latitud`, `longitud`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Oficina Alóag', 'Alóag', 'Calle Principal', NULL, -0.4687420, -78.5836000, 1, '2026-09-29 14:13:10', '2026-09-30 12:16:12'),
(2, 'Quito 1', 'Quito', 'Av. Amazonas N24-123 y Colón', '02345678', -0.2058264, -78.4950058, 1, '2026-09-29 17:43:04', '2026-09-30 11:32:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plantillas_correo`
--

CREATE TABLE `plantillas_correo` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `cuerpo` text NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `plantillas_correo`
--

INSERT INTO `plantillas_correo` (`id`, `nombre`, `asunto`, `cuerpo`, `usuario`, `activo`, `created_at`) VALUES
(29, 'CAMPAÑA SOLIDARIO TITULARES', '', 'QUITO, {FECHA}\r\nEstimado/a {NOMBRE},\r\n\r\nReciba un cordial saludo del Estudio Jurídico EDMA.\r\nLe informamos que, mediante un proceso de cesión de derechos, EDMA es el actual acreedor y titular de la obligación financiera que usted mantenía originalmente con Banco Solidario. A la fecha, dicha obligación registra un saldo en mora y su expediente se encuentra en etapa definitiva de cobro extrajudicial.\r\n\r\nEntendemos que pueden presentarse inconvenientes financieros; por ello, nuestro objetivo principal es brindarle la oportunidad de acuerdo directos o mediación de pago, evitando así que su expediente sea remitido a la vía judicial. Dar paso a la etapa legal implicaría el cobro de honorarios procesales, recargos adicionales y la aplicación de medidas de ejecución previstas por ley.\r\n\r\n¿Cómo regularizar su situación? Le invitamos a ponerse en contacto a la brevedad posible con nuestros asesores para coordinar una alternativa adaptada a su capacidad de pago:\r\n\r\n•	📞 Teléfonos / WhatsApp: {TELEFONOS_EJECUTIVO}\r\n•	📧 Correo electrónico: {CORREO_EJECUTIVO}\r\n•	🌐 Sitio Web: www.edma.ec\r\n\r\nAgradecemos de antemano su atención a la presente comunicación y quedamos a la espera de su pronta respuesta para resolver esta situación de manera favorable.\r\nAtentamente,\r\nDEPARTAMENTO LEGAL EDMA Contact Center.', 'admin', 1, '2026-08-26 16:02:57'),
(43, 'Plantilla MGOMEZ', '', 'hola', 'mgomez', 1, '2026-09-25 07:12:18'),
(44, 'Plantilla MGOMEZ', '', 'hola', 'mgomez', 1, '2026-09-25 07:19:37'),
(45, 'CAMPAÑA GEOVANNY', '', 'holaaaaaaaaaaaaaaa {NOMBRE}', 'epcenteno', 1, '2026-10-09 15:51:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_asignaciones_laborales`
--

CREATE TABLE `rrhh_asignaciones_laborales` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `horario_id` int(10) UNSIGNED NOT NULL,
  `ubicacion_id` int(10) UNSIGNED DEFAULT NULL,
  `dias_semana` varchar(20) NOT NULL,
  `fecha_desde` date DEFAULT NULL,
  `fecha_hasta` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_asignaciones_laborales`
--

INSERT INTO `rrhh_asignaciones_laborales` (`id`, `usuario_id`, `horario_id`, `ubicacion_id`, `dias_semana`, `fecha_desde`, `fecha_hasta`, `activo`) VALUES
(1, 1, 1, NULL, '1', NULL, NULL, 0),
(2, 9, 1, NULL, '1,3,5', NULL, NULL, 0),
(3, 9, 1, NULL, '2,4', NULL, NULL, 0),
(4, 9, 4, NULL, '6', NULL, NULL, 0),
(5, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(6, 8, 2, NULL, '2,4', NULL, NULL, 0),
(7, 8, 4, NULL, '6', NULL, NULL, 0),
(8, 7, 1, NULL, '1,3,5', NULL, NULL, 0),
(9, 7, 2, NULL, '2,4', NULL, NULL, 0),
(10, 7, 4, NULL, '6', NULL, NULL, 0),
(11, 6, 1, NULL, '1,3,5', NULL, NULL, 0),
(12, 6, 2, NULL, '2,4', NULL, NULL, 0),
(13, 6, 4, NULL, '6', NULL, NULL, 0),
(14, 13, 1, NULL, '1,3,5', NULL, NULL, 0),
(15, 13, 2, NULL, '2,4', NULL, NULL, 0),
(16, 4, 2, NULL, '1,3,5', NULL, NULL, 0),
(17, 4, 1, NULL, '2,4', NULL, NULL, 0),
(18, 4, 4, NULL, '6', NULL, NULL, 0),
(19, 12, 2, NULL, '1,3,5', NULL, NULL, 0),
(20, 12, 1, NULL, '2,4', NULL, NULL, 0),
(21, 13, 4, NULL, '6', NULL, NULL, 0),
(22, 11, 2, NULL, '1,3,5', NULL, NULL, 0),
(23, 11, 1, NULL, '2,4', NULL, NULL, 0),
(24, 12, 4, NULL, '6', NULL, NULL, 0),
(25, 11, 4, NULL, '6', NULL, NULL, 0),
(26, 5, 3, NULL, '1,2,3,4,5', NULL, NULL, 0),
(27, 14, 3, NULL, '1,2,3,4,5', NULL, NULL, 0),
(28, 15, 3, NULL, '1,2,3,4,5', NULL, NULL, 0),
(29, 10, 1, NULL, '1,3,5', NULL, NULL, 0),
(30, 10, 2, NULL, '2,4', NULL, NULL, 0),
(31, 10, 4, NULL, '6', NULL, NULL, 0),
(32, 3, 2, NULL, '1,3,5', NULL, NULL, 0),
(33, 3, 1, NULL, '2,4', NULL, NULL, 0),
(34, 1, 3, NULL, '1,2,3,4,5', NULL, NULL, 0),
(35, 16, 3, NULL, '1,2,3,4,5,6,7', NULL, NULL, 0),
(36, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(37, 8, 1, NULL, '4', NULL, NULL, 0),
(38, 8, 2, NULL, '2', NULL, NULL, 0),
(39, 8, 2, NULL, '1,3', NULL, NULL, 0),
(40, 8, 1, NULL, '2,4', NULL, NULL, 0),
(41, 8, 5, NULL, '5', NULL, NULL, 0),
(42, 8, 2, NULL, '1,3', NULL, NULL, 0),
(43, 8, 1, NULL, '2,4', NULL, NULL, 0),
(44, 8, 5, NULL, '5', NULL, NULL, 0),
(45, 6, 2, NULL, '1,3', NULL, NULL, 0),
(46, 6, 1, NULL, '2,4', NULL, NULL, 0),
(47, 6, 5, NULL, '5', NULL, NULL, 0),
(48, 10, 2, NULL, '1,3', NULL, NULL, 0),
(49, 10, 1, NULL, '2,4', NULL, NULL, 0),
(50, 10, 5, NULL, '5', NULL, NULL, 0),
(51, 9, 2, NULL, '1,3', NULL, NULL, 0),
(52, 9, 1, NULL, '2,4', NULL, NULL, 0),
(53, 9, 5, NULL, '5', NULL, NULL, 0),
(54, 7, 2, NULL, '1,3', NULL, NULL, 0),
(55, 7, 1, NULL, '2,4', NULL, NULL, 0),
(56, 7, 5, NULL, '5', NULL, NULL, 0),
(57, 13, 2, NULL, '1,3', NULL, NULL, 0),
(58, 13, 1, NULL, '2,4', NULL, NULL, 0),
(59, 13, 5, NULL, '5', NULL, NULL, 0),
(60, 5, 4, NULL, '6', NULL, NULL, 0),
(61, 4, 2, NULL, '1', NULL, NULL, 0),
(62, 4, 1, NULL, '2', NULL, NULL, 0),
(63, 4, 2, NULL, '3', NULL, NULL, 0),
(64, 4, 1, NULL, '4', NULL, NULL, 0),
(65, 4, 2, NULL, '5', NULL, NULL, 0),
(66, 4, 5, NULL, '5', NULL, NULL, 0),
(67, 3, 1, NULL, '1', NULL, NULL, 0),
(68, 3, 2, NULL, '2', NULL, NULL, 0),
(69, 3, 1, NULL, '3', NULL, NULL, 0),
(70, 3, 2, NULL, '4', NULL, NULL, 0),
(71, 3, 1, NULL, '5', NULL, NULL, 0),
(72, 3, 5, NULL, '5', NULL, NULL, 0),
(73, 4, 1, NULL, '2', NULL, NULL, 0),
(74, 4, 1, NULL, '3', NULL, NULL, 0),
(75, 4, 2, NULL, '2', NULL, NULL, 0),
(76, 4, 2, NULL, '4', NULL, NULL, 0),
(77, 4, 5, NULL, '5', NULL, NULL, 0),
(78, 12, 1, NULL, '1', NULL, NULL, 0),
(79, 12, 2, NULL, '2', NULL, NULL, 0),
(80, 12, 1, NULL, '3', NULL, NULL, 0),
(81, 12, 2, NULL, '4', NULL, NULL, 0),
(82, 12, 1, NULL, '5', NULL, NULL, 0),
(83, 12, 5, NULL, '5', NULL, NULL, 0),
(84, 11, 1, NULL, '1', NULL, NULL, 0),
(85, 11, 2, NULL, '2', NULL, NULL, 0),
(86, 11, 1, NULL, '3', NULL, NULL, 0),
(87, 11, 2, NULL, '4', NULL, NULL, 0),
(88, 11, 5, NULL, '5', NULL, NULL, 0),
(89, 10, 2, NULL, '1', NULL, NULL, 0),
(90, 10, 1, NULL, '3', NULL, NULL, 0),
(91, 5, 1, NULL, '4', NULL, NULL, 0),
(92, 5, 5, NULL, '5', NULL, NULL, 0),
(93, 8, 4, NULL, '5', NULL, NULL, 0),
(94, 6, 4, NULL, '5', NULL, NULL, 0),
(95, 10, 4, NULL, '5', NULL, NULL, 0),
(96, 8, 5, NULL, '5', NULL, NULL, 0),
(97, 6, 5, NULL, '5', NULL, NULL, 0),
(98, 10, 3, NULL, '5', NULL, NULL, 0),
(99, 10, 5, NULL, '5', NULL, NULL, 0),
(100, 10, 5, NULL, '5', NULL, NULL, 0),
(101, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(102, 8, 2, NULL, '2,4', NULL, NULL, 0),
(103, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(104, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(105, 8, 4, NULL, '6', NULL, NULL, 0),
(106, 6, 1, NULL, '1,3,5', NULL, NULL, 0),
(107, 6, 2, NULL, '2,4', NULL, NULL, 0),
(108, 6, 4, NULL, '6', NULL, NULL, 0),
(109, 10, 1, NULL, '1,3,5', NULL, NULL, 0),
(110, 10, 2, NULL, '2,4', NULL, NULL, 0),
(111, 10, 4, NULL, '6', NULL, NULL, 0),
(112, 9, 1, NULL, '1,3,5', NULL, NULL, 0),
(113, 9, 2, NULL, '2,4', NULL, NULL, 0),
(114, 9, 4, NULL, '6', NULL, NULL, 0),
(115, 7, 1, NULL, '1,3,5', NULL, NULL, 0),
(116, 7, 2, NULL, '2,4', NULL, NULL, 0),
(117, 7, 4, NULL, '6', NULL, NULL, 0),
(118, 13, 1, NULL, '1,3,5', NULL, NULL, 0),
(119, 13, 2, NULL, '2,4', NULL, NULL, 0),
(120, 13, 4, NULL, '6', NULL, NULL, 0),
(121, 5, 1, NULL, '1,3,5', NULL, NULL, 0),
(122, 5, 2, NULL, '2,4', NULL, NULL, 0),
(123, 5, 4, NULL, '6', NULL, NULL, 0),
(124, 4, 2, NULL, '1,3,5', NULL, NULL, 0),
(125, 4, 1, NULL, '2,4', NULL, NULL, 0),
(126, 4, 2, NULL, '1', NULL, NULL, 0),
(127, 4, 1, NULL, '2', NULL, NULL, 0),
(128, 4, 2, NULL, '3', NULL, NULL, 0),
(129, 4, 1, NULL, '4', NULL, NULL, 0),
(130, 11, 2, NULL, '1,3,5', NULL, NULL, 0),
(131, 11, 1, NULL, '2,4', NULL, NULL, 0),
(132, 3, 2, NULL, '1,3', NULL, NULL, 0),
(133, 3, 1, NULL, '2,4', NULL, NULL, 0),
(134, 3, 2, NULL, '5', NULL, NULL, 0),
(135, 12, 1, NULL, '1,3,5', NULL, NULL, 0),
(136, 12, 2, NULL, '2,4', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_asignaciones_laborales_backup_20261015`
--

CREATE TABLE `rrhh_asignaciones_laborales_backup_20261015` (
  `id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `horario_id` int(10) UNSIGNED NOT NULL,
  `ubicacion_id` int(10) UNSIGNED DEFAULT NULL,
  `dias_semana` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fecha_desde` date DEFAULT NULL,
  `fecha_hasta` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `rrhh_asignaciones_laborales_backup_20261015`
--

INSERT INTO `rrhh_asignaciones_laborales_backup_20261015` (`id`, `usuario_id`, `horario_id`, `ubicacion_id`, `dias_semana`, `fecha_desde`, `fecha_hasta`, `activo`) VALUES
(1, 1, 1, NULL, '1', NULL, NULL, 0),
(2, 9, 1, NULL, '1,3,5', NULL, NULL, 0),
(3, 9, 1, NULL, '2,4', NULL, NULL, 0),
(4, 9, 4, NULL, '6', NULL, NULL, 0),
(5, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(6, 8, 2, NULL, '2,4', NULL, NULL, 0),
(7, 8, 4, NULL, '6', NULL, NULL, 0),
(8, 7, 1, NULL, '1,3,5', NULL, NULL, 0),
(9, 7, 2, NULL, '2,4', NULL, NULL, 0),
(10, 7, 4, NULL, '6', NULL, NULL, 0),
(11, 6, 1, NULL, '1,3,5', NULL, NULL, 0),
(12, 6, 2, NULL, '2,4', NULL, NULL, 0),
(13, 6, 4, NULL, '6', NULL, NULL, 0),
(14, 13, 1, NULL, '1,3,5', NULL, NULL, 0),
(15, 13, 2, NULL, '2,4', NULL, NULL, 0),
(16, 4, 2, NULL, '1,3,5', NULL, NULL, 0),
(17, 4, 1, NULL, '2,4', NULL, NULL, 0),
(18, 4, 4, NULL, '6', NULL, NULL, 0),
(19, 12, 2, NULL, '1,3,5', NULL, NULL, 0),
(20, 12, 1, NULL, '2,4', NULL, NULL, 0),
(21, 13, 4, NULL, '6', NULL, NULL, 0),
(22, 11, 2, NULL, '1,3,5', NULL, NULL, 0),
(23, 11, 1, NULL, '2,4', NULL, NULL, 0),
(24, 12, 4, NULL, '6', NULL, NULL, 0),
(25, 11, 4, NULL, '6', NULL, NULL, 0),
(26, 5, 3, NULL, '1,2,3,4,5', NULL, NULL, 0),
(27, 14, 3, NULL, '1,2,3,4,5', NULL, NULL, 1),
(28, 15, 3, NULL, '1,2,3,4,5', NULL, NULL, 1),
(29, 10, 1, NULL, '1,3,5', NULL, NULL, 0),
(30, 10, 2, NULL, '2,4', NULL, NULL, 0),
(31, 10, 4, NULL, '6', NULL, NULL, 0),
(32, 3, 2, NULL, '1,3,5', NULL, NULL, 0),
(33, 3, 1, NULL, '2,4', NULL, NULL, 0),
(34, 1, 3, NULL, '1,2,3,4,5', NULL, NULL, 1),
(35, 16, 3, NULL, '1,2,3,4,5,6,7', NULL, NULL, 0),
(36, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(37, 8, 1, NULL, '4', NULL, NULL, 0),
(38, 8, 2, NULL, '2', NULL, NULL, 0),
(39, 8, 2, NULL, '1,3', NULL, NULL, 0),
(40, 8, 1, NULL, '2,4', NULL, NULL, 0),
(41, 8, 5, NULL, '5', NULL, NULL, 0),
(42, 8, 2, NULL, '1,3', NULL, NULL, 0),
(43, 8, 1, NULL, '2,4', NULL, NULL, 0),
(44, 8, 5, NULL, '5', NULL, NULL, 0),
(45, 6, 2, NULL, '1,3', NULL, NULL, 0),
(46, 6, 1, NULL, '2,4', NULL, NULL, 0),
(47, 6, 5, NULL, '5', NULL, NULL, 0),
(48, 10, 2, NULL, '1,3', NULL, NULL, 0),
(49, 10, 1, NULL, '2,4', NULL, NULL, 0),
(50, 10, 5, NULL, '5', NULL, NULL, 0),
(51, 9, 2, NULL, '1,3', NULL, NULL, 0),
(52, 9, 1, NULL, '2,4', NULL, NULL, 0),
(53, 9, 5, NULL, '5', NULL, NULL, 0),
(54, 7, 2, NULL, '1,3', NULL, NULL, 0),
(55, 7, 1, NULL, '2,4', NULL, NULL, 0),
(56, 7, 5, NULL, '5', NULL, NULL, 0),
(57, 13, 2, NULL, '1,3', NULL, NULL, 0),
(58, 13, 1, NULL, '2,4', NULL, NULL, 0),
(59, 13, 5, NULL, '5', NULL, NULL, 0),
(60, 5, 4, NULL, '6', NULL, NULL, 0),
(61, 4, 2, NULL, '1', NULL, NULL, 0),
(62, 4, 1, NULL, '2', NULL, NULL, 0),
(63, 4, 2, NULL, '3', NULL, NULL, 0),
(64, 4, 1, NULL, '4', NULL, NULL, 0),
(65, 4, 2, NULL, '5', NULL, NULL, 0),
(66, 4, 5, NULL, '5', NULL, NULL, 0),
(67, 3, 1, NULL, '1', NULL, NULL, 0),
(68, 3, 2, NULL, '2', NULL, NULL, 0),
(69, 3, 1, NULL, '3', NULL, NULL, 0),
(70, 3, 2, NULL, '4', NULL, NULL, 0),
(71, 3, 1, NULL, '5', NULL, NULL, 0),
(72, 3, 5, NULL, '5', NULL, NULL, 0),
(73, 4, 1, NULL, '2', NULL, NULL, 0),
(74, 4, 1, NULL, '3', NULL, NULL, 0),
(75, 4, 2, NULL, '2', NULL, NULL, 0),
(76, 4, 2, NULL, '4', NULL, NULL, 0),
(77, 4, 5, NULL, '5', NULL, NULL, 1),
(78, 12, 1, NULL, '1', NULL, NULL, 0),
(79, 12, 2, NULL, '2', NULL, NULL, 0),
(80, 12, 1, NULL, '3', NULL, NULL, 0),
(81, 12, 2, NULL, '4', NULL, NULL, 0),
(82, 12, 1, NULL, '5', NULL, NULL, 0),
(83, 12, 5, NULL, '5', NULL, NULL, 0),
(84, 11, 1, NULL, '1', NULL, NULL, 0),
(85, 11, 2, NULL, '2', NULL, NULL, 0),
(86, 11, 1, NULL, '3', NULL, NULL, 0),
(87, 11, 2, NULL, '4', NULL, NULL, 0),
(88, 11, 5, NULL, '5', NULL, NULL, 0),
(89, 10, 2, NULL, '1', NULL, NULL, 0),
(90, 10, 1, NULL, '3', NULL, NULL, 1),
(91, 5, 1, NULL, '4', NULL, NULL, 0),
(92, 5, 5, NULL, '5', NULL, NULL, 0),
(93, 8, 4, NULL, '5', NULL, NULL, 0),
(94, 6, 4, NULL, '5', NULL, NULL, 0),
(95, 10, 4, NULL, '5', NULL, NULL, 0),
(96, 8, 5, NULL, '5', NULL, NULL, 0),
(97, 6, 5, NULL, '5', NULL, NULL, 0),
(98, 10, 3, NULL, '5', NULL, NULL, 0),
(99, 10, 5, NULL, '5', NULL, NULL, 0),
(100, 10, 5, NULL, '5', NULL, NULL, 0),
(101, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(102, 8, 2, NULL, '2,4', NULL, NULL, 1),
(103, 8, 1, NULL, '1,3,5', NULL, NULL, 0),
(104, 8, 1, NULL, '1,3,5', NULL, NULL, 1),
(105, 8, 4, NULL, '6', NULL, NULL, 1),
(106, 6, 1, NULL, '1,3,5', NULL, NULL, 1),
(107, 6, 2, NULL, '2,4', NULL, NULL, 1),
(108, 6, 4, NULL, '6', NULL, NULL, 1),
(109, 10, 1, NULL, '1,3,5', NULL, NULL, 1),
(110, 10, 2, NULL, '2,4', NULL, NULL, 1),
(111, 10, 4, NULL, '6', NULL, NULL, 1),
(112, 9, 1, NULL, '1,3,5', NULL, NULL, 1),
(113, 9, 2, NULL, '2,4', NULL, NULL, 1),
(114, 9, 4, NULL, '6', NULL, NULL, 1),
(115, 7, 1, NULL, '1,3,5', NULL, NULL, 1),
(116, 7, 2, NULL, '2,4', NULL, NULL, 1),
(117, 7, 4, NULL, '6', NULL, NULL, 1),
(118, 13, 1, NULL, '1,3,5', NULL, NULL, 1),
(119, 13, 2, NULL, '2,4', NULL, NULL, 1),
(120, 13, 4, NULL, '6', NULL, NULL, 1),
(121, 5, 1, NULL, '1,3,5', NULL, NULL, 1),
(122, 5, 2, NULL, '2,4', NULL, NULL, 1),
(123, 5, 4, NULL, '6', NULL, NULL, 1),
(124, 4, 2, NULL, '1,3,5', NULL, NULL, 0),
(125, 4, 1, NULL, '2,4', NULL, NULL, 0),
(126, 4, 2, NULL, '1', NULL, NULL, 1),
(127, 4, 1, NULL, '2', NULL, NULL, 1),
(128, 4, 2, NULL, '3', NULL, NULL, 1),
(129, 4, 1, NULL, '4', NULL, NULL, 1),
(130, 11, 2, NULL, '1,3,5', NULL, NULL, 1),
(131, 11, 1, NULL, '2,4', NULL, NULL, 1),
(132, 3, 2, NULL, '1,3', NULL, NULL, 1),
(133, 3, 1, NULL, '2,4', NULL, NULL, 1),
(134, 3, 2, NULL, '5', NULL, NULL, 1),
(135, 12, 1, NULL, '1,3,5', NULL, NULL, 1),
(136, 12, 2, NULL, '2,4', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_asignaciones_semana`
--

CREATE TABLE `rrhh_asignaciones_semana` (
  `id` int(11) NOT NULL,
  `semana_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `horario_id` int(11) NOT NULL,
  `dias_semana` varchar(20) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_asignaciones_semana`
--

INSERT INTO `rrhh_asignaciones_semana` (`id`, `semana_id`, `usuario_id`, `horario_id`, `dias_semana`, `activo`, `created_at`) VALUES
(1, 1, 14, 3, '1,2,3,4,5', 0, '2026-10-12 14:05:44'),
(2, 1, 15, 3, '1,2,3,4,5', 1, '2026-10-12 14:05:44'),
(3, 1, 1, 3, '1,2,3,5', 1, '2026-10-12 14:05:44'),
(4, 1, 4, 5, '5', 0, '2026-10-12 14:05:44'),
(5, 1, 10, 1, '3', 1, '2026-10-12 14:05:44'),
(6, 1, 8, 2, '2,4', 1, '2026-10-12 14:05:44'),
(7, 1, 8, 1, '1,3,5', 1, '2026-10-12 14:05:44'),
(8, 1, 8, 4, '6', 1, '2026-10-12 14:05:44'),
(9, 1, 6, 1, '1,3,5', 1, '2026-10-12 14:05:44'),
(10, 1, 6, 2, '2,4', 1, '2026-10-12 14:05:44'),
(11, 1, 6, 4, '6', 1, '2026-10-12 14:05:44'),
(12, 1, 10, 1, '1,3,5', 0, '2026-10-12 14:05:44'),
(13, 1, 10, 2, '2,4', 1, '2026-10-12 14:05:44'),
(14, 1, 10, 4, '6', 1, '2026-10-12 14:05:44'),
(15, 1, 9, 1, '1,3,5', 1, '2026-10-12 14:05:44'),
(16, 1, 9, 2, '2,4', 1, '2026-10-12 14:05:44'),
(17, 1, 9, 4, '6', 0, '2026-10-12 14:05:44'),
(18, 1, 7, 1, '1,3,5', 1, '2026-10-12 14:05:44'),
(19, 1, 7, 2, '2,4', 1, '2026-10-12 14:05:44'),
(20, 1, 7, 4, '6', 1, '2026-10-12 14:05:44'),
(21, 1, 13, 1, '1,3,5', 1, '2026-10-12 14:05:44'),
(22, 1, 13, 2, '2,4', 1, '2026-10-12 14:05:44'),
(23, 1, 13, 4, '6', 1, '2026-10-12 14:05:44'),
(24, 1, 5, 1, '1,3,5', 1, '2026-10-12 14:05:44'),
(25, 1, 5, 2, '2,4', 1, '2026-10-12 14:05:44'),
(26, 1, 5, 4, '6', 1, '2026-10-12 14:05:44'),
(27, 1, 4, 2, '1', 1, '2026-10-12 14:05:44'),
(28, 1, 4, 1, '2', 1, '2026-10-12 14:05:44'),
(29, 1, 4, 2, '3', 1, '2026-10-12 14:05:44'),
(30, 1, 4, 1, '4', 1, '2026-10-12 14:05:44'),
(31, 1, 11, 2, '1,3,5', 0, '2026-10-12 14:05:44'),
(32, 1, 11, 1, '4', 1, '2026-10-12 14:05:44'),
(33, 1, 3, 2, '1,3', 1, '2026-10-12 14:05:44'),
(34, 1, 3, 1, '2,4', 1, '2026-10-12 14:05:44'),
(35, 1, 3, 2, '5', 1, '2026-10-12 14:05:44'),
(36, 1, 12, 1, '1,3,5', 0, '2026-10-12 14:05:44'),
(37, 1, 12, 2, '2,4', 0, '2026-10-12 14:05:44'),
(64, 1, 1, 4, '6', 0, '2026-10-12 16:06:06'),
(68, 1, 4, 2, '5', 1, '2026-10-13 09:54:58'),
(69, 1, 12, 2, '1', 1, '2026-10-13 09:56:29'),
(70, 1, 12, 1, '2', 1, '2026-10-13 09:56:35'),
(71, 1, 12, 2, '3', 0, '2026-10-13 09:56:46'),
(72, 1, 12, 1, '4', 1, '2026-10-13 09:56:53'),
(73, 1, 12, 2, '5', 1, '2026-10-13 09:57:00'),
(74, 1, 12, 4, '6', 1, '2026-10-13 09:57:21'),
(75, 1, 11, 4, '6', 1, '2026-10-13 09:57:40'),
(76, 1, 3, 4, '6', 1, '2026-10-13 09:57:50'),
(77, 1, 4, 4, '6', 1, '2026-10-13 09:57:57'),
(78, 1, 9, 4, '6', 1, '2026-10-13 09:58:04'),
(79, 1, 12, 1, '3', 0, '2026-10-14 17:36:42'),
(80, 1, 12, 1, '3', 0, '2026-10-14 17:47:11'),
(81, 1, 12, 2, '3', 1, '2026-10-14 17:48:02'),
(82, 1, 14, 3, '1', 0, '2026-10-14 17:50:40'),
(83, 1, 14, 3, '1,2,3,4,5', 0, '2026-10-14 17:50:56'),
(84, 1, 14, 3, '1,2,3,4,5', 0, '2026-10-14 17:51:20'),
(85, 1, 10, 1, '1', 1, '2026-10-14 17:52:17'),
(86, 1, 10, 1, '5', 1, '2026-10-14 17:52:29'),
(87, 1, 11, 2, '1', 1, '2026-10-14 17:54:01'),
(88, 1, 11, 2, '3', 1, '2026-10-14 17:55:04'),
(89, 1, 11, 2, '5', 1, '2026-10-14 17:55:09'),
(90, 1, 11, 5, '2', 0, '2026-10-15 13:18:03'),
(91, 1, 14, 3, '1,2,3,4,5', 1, '2026-10-15 13:28:09'),
(92, 1, 11, 1, '2', 1, '2026-10-15 13:39:17'),
(93, 1, 1, 2, '4', 0, '2026-10-15 13:39:58'),
(94, 1, 1, 5, '4', 0, '2026-10-15 13:40:35'),
(95, 1, 1, 3, '4', 1, '2026-10-15 13:41:32'),
(96, 4, 15, 3, '1,2,3,5', 1, '2026-10-16 13:30:47'),
(97, 4, 1, 3, '1,2,3,5', 1, '2026-10-16 13:30:47'),
(98, 4, 10, 1, '3', 0, '2026-10-16 13:30:47'),
(99, 4, 8, 2, '4', 0, '2026-10-16 13:30:47'),
(100, 4, 8, 1, '5', 0, '2026-10-16 13:30:47'),
(101, 4, 8, 4, '6', 1, '2026-10-16 13:30:47'),
(102, 4, 6, 1, '5', 0, '2026-10-16 13:30:47'),
(103, 4, 6, 2, '4', 0, '2026-10-16 13:30:47'),
(104, 4, 6, 4, '6', 0, '2026-10-16 13:30:47'),
(105, 4, 10, 2, '4', 0, '2026-10-16 13:30:47'),
(106, 4, 10, 4, '6', 1, '2026-10-16 13:30:47'),
(107, 4, 9, 1, '5', 0, '2026-10-16 13:30:47'),
(108, 4, 9, 2, '4', 0, '2026-10-16 13:30:47'),
(109, 4, 7, 1, '5', 0, '2026-10-16 13:30:47'),
(110, 4, 7, 2, '4', 0, '2026-10-16 13:30:47'),
(111, 4, 7, 4, '6', 1, '2026-10-16 13:30:47'),
(112, 4, 13, 1, '5', 0, '2026-10-16 13:30:47'),
(113, 4, 13, 2, '4', 0, '2026-10-16 13:30:47'),
(114, 4, 13, 4, '6', 1, '2026-10-16 13:30:47'),
(115, 4, 5, 1, '5', 0, '2026-10-16 13:30:47'),
(116, 4, 5, 2, '4', 0, '2026-10-16 13:30:47'),
(117, 4, 5, 4, '6', 1, '2026-10-16 13:30:47'),
(118, 4, 4, 2, '1', 0, '2026-10-16 13:30:47'),
(119, 4, 4, 1, '2', 0, '2026-10-16 13:30:47'),
(120, 4, 4, 2, '3', 0, '2026-10-16 13:30:47'),
(121, 4, 4, 1, '4', 0, '2026-10-16 13:30:47'),
(122, 4, 11, 1, '4', 0, '2026-10-16 13:30:47'),
(123, 4, 3, 2, '3', 0, '2026-10-16 13:30:47'),
(124, 4, 3, 1, '4', 0, '2026-10-16 13:30:47'),
(125, 4, 3, 2, '5', 0, '2026-10-16 13:30:47'),
(126, 4, 4, 2, '5', 0, '2026-10-16 13:30:47'),
(127, 4, 12, 2, '1', 0, '2026-10-16 13:30:47'),
(128, 4, 12, 1, '2', 0, '2026-10-16 13:30:47'),
(129, 4, 12, 1, '4', 0, '2026-10-16 13:30:47'),
(130, 4, 12, 2, '5', 0, '2026-10-16 13:30:47'),
(131, 4, 12, 4, '6', 0, '2026-10-16 13:30:47'),
(132, 4, 11, 4, '6', 0, '2026-10-16 13:30:47'),
(133, 4, 3, 4, '6', 0, '2026-10-16 13:30:47'),
(134, 4, 4, 4, '6', 0, '2026-10-16 13:30:47'),
(135, 4, 9, 4, '6', 1, '2026-10-16 13:30:47'),
(136, 4, 12, 2, '3', 0, '2026-10-16 13:30:47'),
(137, 4, 10, 1, '1', 0, '2026-10-16 13:30:47'),
(138, 4, 10, 1, '5', 0, '2026-10-16 13:30:47'),
(139, 4, 11, 2, '1', 0, '2026-10-16 13:30:47'),
(140, 4, 11, 2, '3', 0, '2026-10-16 13:30:47'),
(141, 4, 11, 2, '5', 0, '2026-10-16 13:30:47'),
(142, 4, 14, 3, '1,2,3,4,5', 1, '2026-10-16 13:30:47'),
(143, 4, 11, 1, '2', 0, '2026-10-16 13:30:47'),
(144, 4, 1, 3, '4', 1, '2026-10-16 13:30:47'),
(159, 4, 8, 2, '1,3,5', 1, '2026-10-16 14:24:05'),
(160, 4, 8, 1, '2', 1, '2026-10-16 14:24:47'),
(161, 4, 6, 2, '1,3,5', 1, '2026-10-16 14:27:23'),
(162, 4, 6, 1, '2', 1, '2026-10-16 14:27:33'),
(163, 4, 6, 4, '6', 1, '2026-10-16 14:27:41'),
(164, 4, 10, 2, '1,3,5', 1, '2026-10-16 14:27:55'),
(165, 4, 10, 1, '2', 1, '2026-10-16 14:28:07'),
(166, 4, 9, 2, '1,3,5', 1, '2026-10-16 14:28:22'),
(167, 4, 9, 1, '2', 1, '2026-10-16 14:28:30'),
(168, 4, 7, 2, '1,3,5', 1, '2026-10-16 14:28:53'),
(169, 4, 7, 1, '2', 1, '2026-10-16 14:29:01'),
(170, 4, 13, 2, '1,3,5', 1, '2026-10-16 14:29:19'),
(171, 4, 13, 1, '2', 1, '2026-10-16 14:29:42'),
(172, 4, 5, 2, '3,5', 1, '2026-10-16 14:29:59'),
(173, 4, 5, 1, '2', 1, '2026-10-16 14:30:11'),
(174, 4, 4, 1, '1,3,5', 1, '2026-10-16 14:44:36'),
(175, 4, 4, 2, '2', 1, '2026-10-16 14:44:46'),
(176, 4, 3, 1, '1,3,5', 1, '2026-10-16 14:45:12'),
(177, 4, 3, 2, '2', 1, '2026-10-16 14:45:25'),
(178, 4, 4, 5, '6', 0, '2026-10-16 14:45:32'),
(179, 4, 3, 5, '6', 0, '2026-10-16 14:45:39'),
(180, 4, 12, 1, '1,3,5', 1, '2026-10-16 14:46:17'),
(181, 4, 12, 2, '2', 1, '2026-10-16 14:46:24'),
(182, 4, 12, 4, '6', 1, '2026-10-16 14:46:42'),
(183, 4, 3, 4, '6', 1, '2026-10-16 14:47:03'),
(184, 4, 4, 4, '6', 1, '2026-10-16 14:47:16'),
(185, 4, 11, 1, '1,3,5', 1, '2026-10-16 14:47:42'),
(186, 4, 11, 2, '2', 1, '2026-10-16 14:47:48'),
(187, 4, 11, 4, '6', 1, '2026-10-16 14:47:54'),
(188, 4, 5, 1, '1', 1, '2026-10-19 12:13:37'),
(189, 4, 8, 3, '4', 1, '2026-10-21 13:38:41'),
(190, 4, 6, 3, '4', 1, '2026-10-21 13:39:01'),
(191, 4, 15, 3, '4', 1, '2026-10-21 13:39:10'),
(192, 4, 10, 3, '4', 1, '2026-10-21 13:39:19'),
(193, 4, 9, 3, '4', 1, '2026-10-21 13:39:31'),
(194, 4, 4, 3, '4', 1, '2026-10-21 13:39:46'),
(195, 4, 3, 3, '4', 1, '2026-10-21 13:40:07'),
(196, 4, 12, 3, '4', 1, '2026-10-21 13:40:17'),
(197, 4, 7, 3, '4', 1, '2026-10-21 13:40:26'),
(198, 4, 13, 3, '4', 1, '2026-10-21 13:40:34'),
(199, 4, 5, 3, '4', 1, '2026-10-21 13:40:44'),
(200, 4, 11, 3, '4', 1, '2026-10-21 13:40:51'),
(201, 5, 15, 3, '1,2,3,5', 1, '2026-10-23 12:55:51'),
(202, 5, 1, 3, '1,2,3,5', 1, '2026-10-23 12:55:51'),
(203, 5, 8, 4, '6', 1, '2026-10-23 12:55:51'),
(204, 5, 10, 4, '6', 1, '2026-10-23 12:55:51'),
(205, 5, 7, 4, '6', 1, '2026-10-23 12:55:51'),
(206, 5, 13, 4, '6', 1, '2026-10-23 12:55:51'),
(207, 5, 5, 4, '6', 0, '2026-10-23 12:55:51'),
(208, 5, 9, 4, '6', 1, '2026-10-23 12:55:51'),
(209, 5, 14, 3, '1,2,3,4,5', 1, '2026-10-23 12:55:51'),
(210, 5, 1, 3, '4', 1, '2026-10-23 12:55:51'),
(211, 5, 8, 2, '5', 0, '2026-10-23 12:55:51'),
(212, 5, 8, 1, '2', 0, '2026-10-23 12:55:51'),
(213, 5, 6, 2, '5', 0, '2026-10-23 12:55:51'),
(214, 5, 6, 1, '2', 0, '2026-10-23 12:55:51'),
(215, 5, 6, 4, '6', 1, '2026-10-23 12:55:51'),
(216, 5, 10, 2, '5', 0, '2026-10-23 12:55:51'),
(217, 5, 10, 1, '2', 0, '2026-10-23 12:55:51'),
(218, 5, 9, 2, '5', 0, '2026-10-23 12:55:51'),
(219, 5, 9, 1, '2', 0, '2026-10-23 12:55:51'),
(220, 5, 7, 2, '5', 0, '2026-10-23 12:55:51'),
(221, 5, 7, 1, '2', 0, '2026-10-23 12:55:51'),
(222, 5, 13, 2, '5', 0, '2026-10-23 12:55:51'),
(223, 5, 13, 1, '2', 0, '2026-10-23 12:55:51'),
(224, 5, 5, 2, '5', 0, '2026-10-23 12:55:51'),
(225, 5, 5, 1, '2', 0, '2026-10-23 12:55:51'),
(226, 5, 4, 1, '5', 0, '2026-10-23 12:55:51'),
(227, 5, 4, 2, '2', 0, '2026-10-23 12:55:51'),
(228, 5, 3, 1, '5', 0, '2026-10-23 12:55:51'),
(229, 5, 3, 2, '2', 0, '2026-10-23 12:55:51'),
(230, 5, 12, 1, '5', 0, '2026-10-23 12:55:51'),
(231, 5, 12, 2, '2', 0, '2026-10-23 12:55:51'),
(232, 5, 12, 4, '6', 0, '2026-10-23 12:55:51'),
(233, 5, 3, 4, '6', 0, '2026-10-23 12:55:51'),
(234, 5, 4, 4, '6', 0, '2026-10-23 12:55:51'),
(235, 5, 11, 1, '5', 0, '2026-10-23 12:55:51'),
(236, 5, 11, 2, '2', 0, '2026-10-23 12:55:51'),
(237, 5, 11, 4, '6', 0, '2026-10-23 12:55:51'),
(238, 5, 5, 1, '1', 0, '2026-10-23 12:55:51'),
(239, 5, 8, 3, '4', 0, '2026-10-23 12:55:51'),
(240, 5, 6, 3, '4', 0, '2026-10-23 12:55:51'),
(241, 5, 15, 3, '4', 1, '2026-10-23 12:55:51'),
(242, 5, 10, 3, '4', 0, '2026-10-23 12:55:51'),
(243, 5, 9, 3, '4', 0, '2026-10-23 12:55:51'),
(244, 5, 4, 3, '4', 0, '2026-10-23 12:55:51'),
(245, 5, 3, 3, '4', 0, '2026-10-23 12:55:51'),
(246, 5, 12, 3, '4', 0, '2026-10-23 12:55:51'),
(247, 5, 7, 3, '4', 0, '2026-10-23 12:55:51'),
(248, 5, 13, 3, '4', 0, '2026-10-23 12:55:51'),
(249, 5, 5, 3, '4', 0, '2026-10-23 12:55:51'),
(250, 5, 11, 3, '4', 0, '2026-10-23 12:55:51'),
(264, 5, 8, 1, '1,3,5', 1, '2026-10-23 16:28:17'),
(265, 5, 8, 2, '2,4', 1, '2026-10-23 16:28:44'),
(266, 5, 6, 1, '1,3,5', 1, '2026-10-23 16:29:26'),
(267, 5, 6, 2, '2,4', 1, '2026-10-23 16:29:39'),
(268, 5, 10, 1, '1,3,5', 1, '2026-10-23 16:48:26'),
(269, 5, 10, 2, '2,4', 1, '2026-10-23 16:48:45'),
(270, 5, 9, 2, '2,4', 1, '2026-10-23 16:49:53'),
(271, 5, 9, 1, '3,5', 1, '2026-10-23 16:50:05'),
(272, 5, 7, 1, '1,3,5', 1, '2026-10-23 16:54:50'),
(273, 5, 7, 2, '2,4', 1, '2026-10-23 16:55:00'),
(274, 5, 13, 1, '1,3,5', 1, '2026-10-23 16:55:09'),
(275, 5, 13, 2, '2,4', 1, '2026-10-23 16:55:20'),
(276, 5, 5, 1, '1,3,5', 1, '2026-10-23 16:56:01'),
(277, 5, 5, 2, '2,4', 1, '2026-10-23 16:56:11'),
(278, 5, 5, 4, '6', 1, '2026-10-23 16:56:22'),
(279, 5, 9, 1, '1', 1, '2026-10-23 16:57:51'),
(280, 5, 4, 2, '1,3,5', 1, '2026-10-25 18:11:09'),
(281, 5, 4, 1, '2,4', 1, '2026-10-25 18:11:27'),
(282, 5, 4, 4, '6', 1, '2026-10-25 18:11:51'),
(283, 5, 3, 2, '1,3,5', 1, '2026-10-25 18:12:08'),
(284, 5, 3, 1, '2,4', 1, '2026-10-25 18:12:20'),
(285, 5, 3, 4, '6', 1, '2026-10-25 18:12:30'),
(286, 5, 12, 2, '1,3,5', 1, '2026-10-25 18:12:58'),
(287, 5, 12, 1, '2,4', 1, '2026-10-25 18:13:09'),
(288, 5, 12, 4, '6', 1, '2026-10-25 18:13:17'),
(289, 5, 11, 2, '1,3,5', 1, '2026-10-25 18:13:30'),
(290, 5, 11, 1, '2,4', 1, '2026-10-25 18:13:40'),
(291, 5, 11, 4, '6', 1, '2026-10-25 18:13:49'),
(292, 6, 15, 3, '2,3,5', 1, '2026-10-30 15:53:06'),
(293, 6, 1, 3, '1,2,3,5', 1, '2026-10-30 15:53:06'),
(294, 6, 8, 4, '', 0, '2026-10-30 15:53:06'),
(295, 6, 10, 4, '', 0, '2026-10-30 15:53:06'),
(296, 6, 7, 4, '', 0, '2026-10-30 15:53:06'),
(297, 6, 13, 4, '', 0, '2026-10-30 15:53:06'),
(298, 6, 9, 4, '', 0, '2026-10-30 15:53:06'),
(299, 6, 14, 3, '1,2,3,4,5', 1, '2026-10-30 15:53:06'),
(300, 6, 1, 3, '4', 1, '2026-10-30 15:53:06'),
(301, 6, 6, 4, '', 0, '2026-10-30 15:53:06'),
(302, 6, 15, 3, '4', 1, '2026-10-30 15:53:06'),
(303, 6, 8, 1, '', 0, '2026-10-30 15:53:06'),
(304, 6, 8, 2, '', 0, '2026-10-30 15:53:06'),
(305, 6, 6, 1, '', 0, '2026-10-30 15:53:06'),
(306, 6, 6, 2, '', 0, '2026-10-30 15:53:06'),
(307, 6, 10, 1, '', 0, '2026-10-30 15:53:06'),
(308, 6, 10, 2, '', 0, '2026-10-30 15:53:06'),
(309, 6, 9, 2, '', 0, '2026-10-30 15:53:06'),
(310, 6, 9, 1, '', 0, '2026-10-30 15:53:06'),
(311, 6, 7, 1, '', 0, '2026-10-30 15:53:06'),
(312, 6, 7, 2, '', 0, '2026-10-30 15:53:06'),
(313, 6, 13, 1, '', 0, '2026-10-30 15:53:06'),
(314, 6, 13, 2, '', 0, '2026-10-30 15:53:06'),
(315, 6, 5, 1, '', 0, '2026-10-30 15:53:06'),
(316, 6, 5, 2, '', 0, '2026-10-30 15:53:06'),
(317, 6, 5, 4, '', 0, '2026-10-30 15:53:06'),
(318, 6, 9, 1, '', 0, '2026-10-30 15:53:06'),
(319, 6, 4, 2, '', 0, '2026-10-30 15:53:06'),
(320, 6, 4, 1, '', 0, '2026-10-30 15:53:06'),
(321, 6, 4, 4, '', 0, '2026-10-30 15:53:06'),
(322, 6, 3, 2, '', 0, '2026-10-30 15:53:06'),
(323, 6, 3, 1, '', 0, '2026-10-30 15:53:06'),
(324, 6, 3, 4, '', 0, '2026-10-30 15:53:06'),
(325, 6, 12, 2, '', 0, '2026-10-30 15:53:06'),
(326, 6, 12, 1, '', 0, '2026-10-30 15:53:06'),
(327, 6, 12, 4, '', 0, '2026-10-30 15:53:06'),
(328, 6, 11, 2, '', 0, '2026-10-30 15:53:06'),
(329, 6, 11, 1, '', 0, '2026-10-30 15:53:06'),
(330, 6, 11, 4, '', 0, '2026-10-30 15:53:06'),
(355, 6, 8, 2, '', 0, '2026-10-31 12:25:11'),
(356, 6, 8, 1, '', 0, '2026-10-31 12:25:36'),
(357, 6, 6, 2, '', 0, '2026-10-31 12:26:13'),
(358, 6, 6, 1, '', 0, '2026-10-31 12:26:21'),
(359, 6, 10, 2, '', 0, '2026-10-31 12:27:08'),
(360, 6, 10, 1, '', 0, '2026-10-31 12:27:24'),
(361, 6, 9, 2, '', 0, '2026-10-31 12:27:58'),
(362, 6, 9, 1, '', 0, '2026-10-31 12:28:05'),
(363, 6, 7, 2, '', 0, '2026-10-31 12:28:41'),
(364, 6, 7, 1, '', 0, '2026-10-31 12:28:48'),
(365, 6, 13, 2, '', 0, '2026-10-31 12:29:19'),
(366, 6, 13, 2, '', 0, '2026-10-31 12:29:40'),
(367, 6, 13, 1, '', 0, '2026-10-31 12:29:46'),
(368, 6, 5, 2, '', 0, '2026-10-31 12:30:49'),
(369, 6, 5, 1, '', 0, '2026-10-31 12:30:59'),
(370, 6, 8, 1, '', 0, '2026-10-31 12:39:37'),
(371, 6, 8, 6, '', 0, '2026-10-31 13:03:24'),
(372, 6, 6, 6, '', 0, '2026-10-31 13:03:38'),
(373, 6, 10, 6, '', 0, '2026-10-31 13:03:52'),
(374, 6, 9, 6, '', 0, '2026-10-31 13:04:06'),
(375, 6, 7, 6, '', 0, '2026-10-31 13:04:30'),
(376, 6, 13, 6, '', 0, '2026-10-31 13:04:45'),
(377, 6, 5, 6, '', 0, '2026-10-31 13:05:04'),
(378, 6, 4, 3, '', 0, '2026-11-04 07:58:06'),
(379, 6, 3, 3, '', 0, '2026-11-04 07:58:19'),
(380, 6, 12, 3, '3,4,5', 1, '2026-11-04 07:58:39'),
(381, 6, 11, 3, '', 0, '2026-11-04 07:59:08'),
(382, 6, 15, 3, '1', 1, '2026-11-04 14:51:07'),
(383, 6, 9, 3, '1,2,3,4,5', 1, '2026-11-04 14:51:42'),
(384, 6, 4, 3, '1,2,3,4,5', 1, '2026-11-04 14:52:07'),
(385, 6, 3, 3, '1,2,3,4,5', 1, '2026-11-04 14:52:25'),
(386, 6, 11, 3, '1,2,3,4,5', 1, '2026-11-04 14:53:23'),
(387, 6, 12, 3, '1,2', 1, '2026-11-04 14:53:39'),
(403, 8, 15, 3, '', 0, '2026-11-09 08:24:51'),
(404, 8, 1, 3, '', 0, '2026-11-09 08:24:51'),
(405, 8, 8, 4, '', 1, '2026-11-09 08:24:51'),
(406, 8, 10, 4, '', 1, '2026-11-09 08:24:51'),
(407, 8, 7, 4, '', 1, '2026-11-09 08:24:51'),
(408, 8, 13, 4, '', 1, '2026-11-09 08:24:51'),
(409, 8, 9, 4, '', 1, '2026-11-09 08:24:51'),
(410, 8, 14, 3, '', 0, '2026-11-09 08:24:51'),
(411, 8, 1, 3, '', 0, '2026-11-09 08:24:51'),
(412, 8, 6, 4, '', 1, '2026-11-09 08:24:51'),
(413, 8, 15, 3, '', 0, '2026-11-09 08:24:51'),
(414, 8, 8, 1, '', 1, '2026-11-09 08:24:51'),
(415, 8, 8, 2, '', 1, '2026-11-09 08:24:51'),
(416, 8, 6, 1, '', 1, '2026-11-09 08:24:51'),
(417, 8, 6, 2, '', 1, '2026-11-09 08:24:51'),
(418, 8, 10, 1, '', 1, '2026-11-09 08:24:51'),
(419, 8, 10, 2, '', 1, '2026-11-09 08:24:51'),
(420, 8, 9, 2, '', 1, '2026-11-09 08:24:51'),
(421, 8, 9, 1, '', 1, '2026-11-09 08:24:51'),
(422, 8, 7, 1, '', 1, '2026-11-09 08:24:51'),
(423, 8, 7, 2, '', 1, '2026-11-09 08:24:51'),
(424, 8, 13, 1, '', 1, '2026-11-09 08:24:51'),
(425, 8, 13, 2, '', 1, '2026-11-09 08:24:51'),
(426, 8, 5, 1, '', 1, '2026-11-09 08:24:51'),
(427, 8, 5, 2, '', 1, '2026-11-09 08:24:51'),
(428, 8, 5, 4, '', 1, '2026-11-09 08:24:51'),
(429, 8, 9, 1, '', 1, '2026-11-09 08:24:51'),
(430, 8, 4, 2, '', 1, '2026-11-09 08:24:51'),
(431, 8, 4, 1, '', 1, '2026-11-09 08:24:51'),
(432, 8, 4, 4, '', 1, '2026-11-09 08:24:51'),
(433, 8, 3, 2, '', 1, '2026-11-09 08:24:51'),
(434, 8, 3, 1, '', 1, '2026-11-09 08:24:51'),
(435, 8, 3, 4, '', 1, '2026-11-09 08:24:51'),
(436, 8, 12, 2, '', 1, '2026-11-09 08:24:51'),
(437, 8, 12, 1, '', 1, '2026-11-09 08:24:51'),
(438, 8, 12, 4, '', 1, '2026-11-09 08:24:51'),
(439, 8, 11, 2, '', 1, '2026-11-09 08:24:51'),
(440, 8, 11, 1, '', 1, '2026-11-09 08:24:51'),
(441, 8, 11, 4, '', 1, '2026-11-09 08:24:51'),
(442, 8, 8, 2, '', 1, '2026-11-09 08:24:51'),
(443, 8, 8, 1, '', 1, '2026-11-09 08:24:51'),
(444, 8, 6, 2, '', 1, '2026-11-09 08:24:51'),
(445, 8, 6, 1, '', 1, '2026-11-09 08:24:51'),
(446, 8, 10, 2, '', 1, '2026-11-09 08:24:51'),
(447, 8, 10, 1, '', 1, '2026-11-09 08:24:51'),
(448, 8, 9, 2, '', 1, '2026-11-09 08:24:51'),
(449, 8, 9, 1, '', 1, '2026-11-09 08:24:51'),
(450, 8, 7, 2, '', 1, '2026-11-09 08:24:51'),
(451, 8, 7, 1, '', 1, '2026-11-09 08:24:51'),
(452, 8, 13, 2, '', 1, '2026-11-09 08:24:51'),
(453, 8, 13, 2, '', 1, '2026-11-09 08:24:51'),
(454, 8, 13, 1, '', 1, '2026-11-09 08:24:51'),
(455, 8, 5, 2, '', 1, '2026-11-09 08:24:51'),
(456, 8, 5, 1, '', 1, '2026-11-09 08:24:51'),
(457, 8, 8, 1, '', 1, '2026-11-09 08:24:51'),
(458, 8, 8, 6, '', 1, '2026-11-09 08:24:51'),
(459, 8, 6, 6, '', 1, '2026-11-09 08:24:51'),
(460, 8, 10, 6, '', 1, '2026-11-09 08:24:51'),
(461, 8, 9, 6, '', 1, '2026-11-09 08:24:51'),
(462, 8, 7, 6, '', 1, '2026-11-09 08:24:51'),
(463, 8, 13, 6, '', 1, '2026-11-09 08:24:51'),
(464, 8, 5, 6, '', 1, '2026-11-09 08:24:51'),
(465, 8, 4, 3, '', 1, '2026-11-09 08:24:51'),
(466, 8, 3, 3, '', 1, '2026-11-09 08:24:51'),
(467, 8, 12, 3, '', 0, '2026-11-09 08:24:51'),
(468, 8, 11, 3, '', 1, '2026-11-09 08:24:51'),
(469, 8, 15, 3, '', 0, '2026-11-09 08:24:51'),
(470, 8, 9, 3, '', 0, '2026-11-09 08:24:51'),
(471, 8, 4, 3, '', 0, '2026-11-09 08:24:51'),
(472, 8, 3, 3, '', 0, '2026-11-09 08:24:51'),
(473, 8, 11, 3, '', 0, '2026-11-09 08:24:51'),
(474, 8, 12, 3, '', 0, '2026-11-09 08:24:51'),
(530, 8, 15, 3, '1,2,3,4,5', 1, '2026-11-09 09:03:40'),
(531, 8, 9, 3, '1,2,3,4,5', 1, '2026-11-09 09:03:53'),
(532, 8, 1, 3, '', 0, '2026-11-09 09:04:03'),
(533, 8, 4, 3, '1,2,3,4,5', 1, '2026-11-09 09:04:10'),
(534, 8, 3, 3, '1,2,3,4,5', 1, '2026-11-09 09:04:19'),
(535, 8, 14, 3, '1,2,3,4,5', 1, '2026-11-09 09:04:27'),
(536, 8, 12, 3, '1,2,3,4,5', 1, '2026-11-09 09:04:34'),
(537, 8, 11, 3, '1,2,3,4,5', 1, '2026-11-09 09:05:02'),
(538, 8, 15, 7, '', 0, '2026-11-09 09:07:27'),
(539, 8, 9, 7, '6', 1, '2026-11-09 09:07:32'),
(540, 8, 4, 7, '6', 1, '2026-11-09 09:07:40'),
(541, 8, 3, 7, '6', 1, '2026-11-09 09:07:44'),
(542, 8, 12, 7, '6', 1, '2026-11-09 09:08:03'),
(543, 8, 11, 7, '6', 1, '2026-11-09 09:08:10'),
(544, 9, 15, 3, '', 0, '2026-11-16 10:00:38'),
(545, 9, 9, 3, '', 0, '2026-11-16 10:00:52'),
(546, 9, 4, 3, '', 0, '2026-11-16 10:01:10'),
(547, 9, 3, 3, '', 0, '2026-11-16 10:01:24'),
(548, 9, 14, 3, '', 0, '2026-11-16 10:01:34'),
(549, 9, 12, 3, '', 0, '2026-11-16 10:01:44'),
(550, 9, 11, 3, '', 0, '2026-11-16 10:02:00'),
(551, 9, 15, 3, '1,2,3,4', 1, '2026-11-16 14:31:11'),
(552, 9, 9, 3, '1,2,3,4', 1, '2026-11-16 14:31:25'),
(553, 9, 4, 3, '1,2,3,4', 1, '2026-11-16 14:31:45'),
(554, 9, 3, 3, '1,2,3,4', 1, '2026-11-16 14:31:54'),
(555, 9, 14, 3, '1,2,3,4', 1, '2026-11-16 14:32:05'),
(556, 9, 12, 3, '1,2,3,4', 1, '2026-11-16 14:32:14'),
(557, 9, 11, 3, '1,2,3,4', 1, '2026-11-16 14:32:30'),
(558, 10, 15, 3, '1,2,3,4,5', 1, '2026-11-23 07:48:59'),
(559, 10, 9, 3, '1,2,3,4,5', 1, '2026-11-23 07:49:08'),
(560, 10, 4, 3, '1,2,3,4,5', 1, '2026-11-23 07:49:17'),
(561, 10, 3, 3, '1,2,3,4,5', 1, '2026-11-23 07:49:26'),
(562, 10, 12, 3, '1,2,3,4,5', 1, '2026-11-23 07:49:53'),
(563, 10, 11, 3, '1,2,3,4,5', 1, '2026-11-23 07:51:17'),
(564, 10, 14, 3, '1,2,3,4,5', 1, '2026-11-23 07:52:59'),
(565, 10, 15, 4, '6', 1, '2026-11-23 07:53:08'),
(566, 10, 9, 4, '6', 1, '2026-11-23 07:53:16'),
(567, 10, 4, 4, '6', 1, '2026-11-23 07:53:35'),
(568, 10, 3, 4, '6', 1, '2026-11-23 07:54:33'),
(569, 10, 12, 4, '6', 1, '2026-11-23 07:55:11'),
(570, 10, 11, 4, '6', 1, '2026-11-23 07:55:28'),
(571, 11, 15, 3, '1,2,3,4,5', 1, '2026-11-30 08:48:02'),
(572, 11, 9, 3, '1,2,3,4,5', 1, '2026-11-30 08:48:21'),
(573, 11, 4, 3, '1,2,3,4,5', 1, '2026-11-30 08:48:35'),
(574, 11, 3, 3, '1,2,3,4,5', 1, '2026-11-30 08:48:48'),
(575, 11, 14, 3, '1,2,3,4,5', 1, '2026-11-30 08:49:16'),
(576, 11, 12, 3, '1,2,3,4,5', 1, '2026-11-30 08:49:36'),
(577, 11, 11, 3, '1,2,3,4,5', 1, '2026-11-30 08:49:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_dias_no_laborables`
--

CREATE TABLE `rrhh_dias_no_laborables` (
  `id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `oficina_id` int(10) UNSIGNED DEFAULT NULL,
  `descripcion` varchar(160) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `se_trabaja` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_dias_no_laborables`
--

INSERT INTO `rrhh_dias_no_laborables` (`id`, `fecha`, `usuario_id`, `oficina_id`, `descripcion`, `activo`, `se_trabaja`) VALUES
(1, '2026-01-01', NULL, NULL, 'Año Nuevo', 1, 0),
(2, '2026-02-16', NULL, NULL, 'Carnaval', 1, 0),
(3, '2026-02-17', NULL, NULL, 'Carnaval', 1, 0),
(4, '2026-04-03', NULL, NULL, 'Viernes Santo', 1, 0),
(5, '2026-05-01', NULL, NULL, 'Día del Trabajo', 1, 0),
(6, '2026-05-25', NULL, NULL, 'Batalla del Pichincha', 1, 0),
(7, '2026-08-10', NULL, NULL, 'Primer Grito de Independencia', 1, 0),
(8, '2026-11-02', NULL, NULL, 'Día de los Difuntos', 1, 0),
(9, '2026-11-03', NULL, NULL, 'Independencia de Cuenca', 1, 0),
(10, '2026-12-25', NULL, NULL, 'Navidad', 1, 0),
(11, '2026-10-12', NULL, NULL, 'ejemplo', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_feriados`
--

CREATE TABLE `rrhh_feriados` (
  `id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `descripcion` varchar(120) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_feriados`
--

INSERT INTO `rrhh_feriados` (`id`, `fecha`, `descripcion`, `activo`) VALUES
(1, '2026-01-01', 'Año Nuevo', 1),
(2, '2026-02-16', 'Carnaval', 1),
(3, '2026-02-17', 'Carnaval', 1),
(4, '2026-04-03', 'Viernes Santo', 1),
(5, '2026-05-01', 'Día del Trabajo', 1),
(6, '2026-05-25', 'Batalla del Pichincha', 1),
(7, '2026-08-10', 'Primer Grito de Independencia', 1),
(9, '2026-11-02', 'Día de los Difuntos', 1),
(10, '2026-11-03', 'Independencia de Cuenca', 1),
(11, '2026-12-25', 'Navidad', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_horarios`
--

CREATE TABLE `rrhh_horarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time NOT NULL,
  `tiene_almuerzo` tinyint(1) NOT NULL DEFAULT 1,
  `tolerancia_minutos` int(11) NOT NULL DEFAULT 5,
  `descanso_minutos` int(11) NOT NULL DEFAULT 60,
  `minutos_extra_minimo` int(11) NOT NULL DEFAULT 15,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_horarios`
--

INSERT INTO `rrhh_horarios` (`id`, `nombre`, `hora_entrada`, `hora_salida`, `tiene_almuerzo`, `tolerancia_minutos`, `descanso_minutos`, `minutos_extra_minimo`, `activo`, `creado_en`) VALUES
(1, 'Horario de la mañana 07:00 a 14:00', '07:00:00', '14:00:00', 0, 5, 0, 0, 1, '2026-09-29 11:34:30'),
(2, 'Horario tarde 12:00 a 19:00', '12:00:00', '19:00:00', 0, 5, 0, 0, 1, '2026-09-29 14:01:45'),
(3, 'Horario normal 8:00 a 17:00', '08:00:00', '17:00:00', 1, 5, 60, 0, 1, '2026-09-30 10:49:13'),
(4, 'Horario sábados 8:00 a 12:00', '08:00:00', '13:00:00', 0, 5, 0, 15, 1, '2026-09-30 10:55:01'),
(5, 'Horario Feriado 08:00 a 12:00', '08:00:00', '12:00:00', 0, 5, 0, 15, 1, '2026-10-02 13:59:14'),
(6, 'Horario sábados 8:00 a 11:00', '08:00:00', '11:00:00', 1, 5, 0, 15, 1, '2026-10-31 13:01:55'),
(7, 'Horario quincena Sábado', '08:00:00', '12:00:00', 0, 5, 0, 0, 1, '2026-11-09 09:05:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_horario_estado`
--

CREATE TABLE `rrhh_horario_estado` (
  `id` int(11) NOT NULL,
  `estado` enum('BORRADOR','PENDIENTE_JEFE','EDITADO_JEFATURA') NOT NULL DEFAULT 'BORRADOR',
  `fecha_ultimo_pase_jefe` datetime DEFAULT NULL,
  `fecha_aprobacion_jefe` datetime DEFAULT NULL,
  `fecha_ultima_edicion_jefatura` datetime DEFAULT NULL,
  `id_jefe_aprobador` int(11) DEFAULT NULL,
  `id_ultimo_editor_jefatura` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_horario_excepciones`
--

CREATE TABLE `rrhh_horario_excepciones` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `horario_id` int(10) UNSIGNED NOT NULL,
  `ubicacion_id` int(10) UNSIGNED DEFAULT NULL,
  `motivo` varchar(200) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_horario_firmas`
--

CREATE TABLE `rrhh_horario_firmas` (
  `id` int(11) NOT NULL,
  `semana_id` int(11) NOT NULL,
  `id_supervisor` int(11) NOT NULL,
  `fecha_firma` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_horario_firmas`
--

INSERT INTO `rrhh_horario_firmas` (`id`, `semana_id`, `id_supervisor`, `fecha_firma`) VALUES
(6, 1, 10, '2026-10-12 10:00:00'),
(7, 1, 3, '2026-10-12 10:30:00'),
(9, 4, 10, '2026-10-16 14:31:13'),
(10, 4, 3, '2026-10-16 14:57:01'),
(11, 5, 10, '2026-10-23 16:59:09'),
(12, 5, 3, '2026-10-25 18:13:57'),
(16, 6, 10, '2026-10-31 13:05:33'),
(17, 6, 3, '2026-11-04 07:59:21'),
(18, 8, 3, '2026-11-09 08:59:43'),
(19, 9, 3, '2026-11-16 14:32:54'),
(20, 10, 3, '2026-11-23 07:55:32'),
(21, 11, 3, '2026-11-30 08:50:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_horario_historial`
--

CREATE TABLE `rrhh_horario_historial` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `accion` enum('FIRMA_SUPERVISOR','DESHACE_FIRMA','ENVIO_A_JEFE','APROBACION_JEFE','RECHAZO_JEFE','EDICION_JEFATURA','EDICION_SUPERVISOR') NOT NULL,
  `detalle` text DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_justificaciones`
--

CREATE TABLE `rrhh_justificaciones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_justificada` date NOT NULL,
  `tipo_justificacion` varchar(100) NOT NULL,
  `archivo_ruta` varchar(255) NOT NULL,
  `observacion_ejecutivo` text DEFAULT NULL,
  `estado` enum('PENDIENTE','APROBADO','RECHAZADO') DEFAULT 'PENDIENTE',
  `aprobado_por` int(11) DEFAULT NULL,
  `observacion_jefatura` text DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_marcaciones`
--

CREATE TABLE `rrhh_marcaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `tipo` enum('ENTRADA','SALIDA_ALMUERZO','REGRESO_ALMUERZO','SALIDA') NOT NULL,
  `origen` enum('ROSTRO','MANUAL_ADMIN','MANUAL_RRHH','IMPORTADO') NOT NULL DEFAULT 'ROSTRO',
  `ubicacion_id` int(10) UNSIGNED DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `precision_metros` decimal(7,2) DEFAULT NULL,
  `distancia_oficina_metros` decimal(8,2) DEFAULT NULL,
  `dentro_geocerca` tinyint(1) DEFAULT NULL,
  `biometria_verificada` tinyint(1) NOT NULL DEFAULT 0,
  `estado` enum('VALIDA','ANULADA') NOT NULL DEFAULT 'VALIDA',
  `motivo_ajuste` varchar(200) DEFAULT NULL,
  `editado_por_usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `fecha_ajuste` datetime DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `rrhh_marcaciones`
--

INSERT INTO `rrhh_marcaciones` (`id`, `usuario_id`, `fecha`, `fecha_hora`, `tipo`, `origen`, `ubicacion_id`, `latitud`, `longitud`, `precision_metros`, `distancia_oficina_metros`, `dentro_geocerca`, `biometria_verificada`, `estado`, `motivo_ajuste`, `editado_por_usuario_id`, `fecha_ajuste`, `observacion`, `creado_en`) VALUES
(16, 8, '2026-09-30', '2026-09-30 06:40:05', 'ENTRADA', 'ROSTRO', 3, -0.4686855, -78.5835691, 100.00, 7.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-09-30 13:37:05'),
(17, 1, '2026-09-30', '2026-09-30 17:07:38', 'ENTRADA', 'ROSTRO', 3, -0.4687331, -78.5835691, 21.92, 3.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-09-30 18:07:38'),
(18, 1, '2026-10-01', '2026-10-01 09:09:27', 'ENTRADA', 'ROSTRO', 2, -0.2060585, -78.4951785, 15.74, 32.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:09:27'),
(19, 8, '2026-10-01', '2026-10-01 06:40:50', 'ENTRADA', 'ROSTRO', 2, -0.2058699, -78.4950281, 19.38, 5.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:29:50'),
(20, 14, '2026-10-01', '2026-10-01 07:59:51', 'ENTRADA', 'ROSTRO', 2, -0.2058762, -78.4950237, 19.01, 5.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:34:51'),
(21, 4, '2026-10-01', '2026-10-01 06:54:53', 'ENTRADA', 'ROSTRO', 2, -0.2058437, -78.4950166, 14.03, 2.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:34:53'),
(22, 3, '2026-10-01', '2026-10-01 06:59:16', 'ENTRADA', 'ROSTRO', 2, -0.2058581, -78.4950173, 15.40, 3.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:35:16'),
(23, 5, '2026-10-01', '2026-10-01 06:20:31', 'ENTRADA', 'ROSTRO', 2, -0.2058502, -78.4950181, 9.04, 2.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:44:31'),
(29, 6, '2026-10-01', '2026-10-01 11:59:06', 'ENTRADA', 'ROSTRO', 2, -0.2059144, -78.4949953, 32.86, 9.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:06'),
(30, 9, '2026-10-01', '2026-10-01 11:29:06', 'ENTRADA', 'ROSTRO', 2, -0.2059185, -78.4949790, 22.49, 10.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:06'),
(31, 7, '2026-10-01', '2026-10-01 12:00:00', 'ENTRADA', 'ROSTRO', 2, -0.2059024, -78.4950001, 10.12, 8.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:39'),
(32, 10, '2026-10-01', '2026-10-01 11:59:50', 'ENTRADA', 'ROSTRO', 2, -0.2058983, -78.4951334, 12.53, 16.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:50'),
(33, 12, '2026-10-01', '2026-10-01 12:05:03', 'ENTRADA', 'ROSTRO', 2, -0.2058774, -78.4951427, 8.39, 16.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:43:03'),
(34, 14, '2026-10-01', '2026-10-01 13:47:50', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058409, -78.4950290, 17.19, 3.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 14:47:50'),
(35, 5, '2026-10-01', '2026-10-01 13:49:54', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058866, -78.4950105, 28.44, 6.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 14:49:54'),
(36, 3, '2026-10-01', '2026-10-01 14:00:09', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059815, -78.4953079, 8.27, 37.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:00:09'),
(37, 8, '2026-10-01', '2026-10-01 14:01:02', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058578, -78.4950216, 100.00, 3.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:01:02'),
(38, 4, '2026-10-01', '2026-10-01 14:02:11', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058275, -78.4950047, 16.53, 0.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:02:11'),
(39, 5, '2026-10-01', '2026-10-01 14:40:38', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058629, -78.4950274, 27.83, 4.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:40:38'),
(40, 14, '2026-10-01', '2026-10-01 14:43:20', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058687, -78.4950567, 20.79, 7.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:43:20'),
(41, 5, '2026-10-01', '2026-10-01 17:01:52', 'SALIDA', 'ROSTRO', 2, -0.2058827, -78.4950279, 7.29, 6.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 18:01:52'),
(42, 9, '2026-10-01', '2026-10-01 19:00:54', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059090, -78.4949415, 18.35, 11.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:00:54'),
(43, 12, '2026-10-01', '2026-10-01 19:01:19', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058637, -78.4950160, 10.88, 4.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:01:19'),
(44, 6, '2026-10-01', '2026-10-01 19:01:29', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058435, -78.4950247, 10.94, 2.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:01:29'),
(45, 7, '2026-10-01', '2026-10-01 19:02:14', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058433, -78.4950054, 15.43, 1.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:02:14'),
(46, 8, '2026-10-02', '2026-10-02 06:34:12', 'ENTRADA', 'ROSTRO', 2, -0.2058834, -78.4950776, 100.00, 10.19, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:34:12'),
(47, 5, '2026-10-02', '2026-10-02 06:34:27', 'ENTRADA', 'ROSTRO', 2, -0.2058536, -78.4950092, 7.18, 3.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:34:27'),
(48, 9, '2026-10-02', '2026-10-02 06:35:26', 'ENTRADA', 'ROSTRO', 2, -0.2058796, -78.4949831, 17.74, 6.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:35:26'),
(49, 13, '2026-10-02', '2026-10-02 06:47:47', 'ENTRADA', 'ROSTRO', 2, -0.2058371, -78.4950504, 13.98, 5.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:47:47'),
(50, 10, '2026-10-02', '2026-10-02 06:52:36', 'ENTRADA', 'ROSTRO', 2, -0.2057839, -78.4949572, 32.34, 7.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:52:36'),
(51, 6, '2026-10-02', '2026-10-02 07:00:54', 'ENTRADA', 'ROSTRO', 2, -0.2057602, -78.4948835, 30.34, 15.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 08:00:54'),
(52, 7, '2026-10-02', '2026-10-02 07:18:01', 'ENTRADA', 'ROSTRO', 2, -0.2058750, -78.4950255, 16.98, 5.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 08:18:01'),
(53, 11, '2026-10-02', '2026-10-02 07:27:23', 'ENTRADA', 'ROSTRO', 2, -0.2058924, -78.4950344, 100.00, 8.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 08:27:23'),
(54, 14, '2026-10-02', '2026-10-02 08:06:29', 'ENTRADA', 'ROSTRO', 2, -0.2058481, -78.4950147, 19.42, 2.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 09:06:29'),
(55, 12, '2026-10-02', '2026-10-02 11:44:33', 'ENTRADA', 'ROSTRO', 2, -0.2058984, -78.4950170, 16.66, 8.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 12:44:33'),
(56, 4, '2026-10-02', '2026-10-02 11:56:52', 'ENTRADA', 'ROSTRO', 2, -0.2058566, -78.4950113, 17.24, 3.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 12:56:52'),
(57, 3, '2026-10-02', '2026-10-02 11:58:17', 'ENTRADA', 'ROSTRO', 2, -0.2058609, -78.4950364, 20.00, 5.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 12:58:17'),
(58, 11, '2026-10-02', '2026-10-02 12:17:03', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058725, -78.4950252, 100.00, 5.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 13:17:03'),
(59, 14, '2026-10-02', '2026-10-02 12:58:10', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2060433, -78.4953508, 42.09, 45.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 13:58:10'),
(60, 5, '2026-10-02', '2026-10-02 13:02:46', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059432, -78.4952833, 8.28, 33.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:02:46'),
(61, 11, '2026-10-02', '2026-10-02 13:06:55', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058594, -78.4950331, 100.00, 4.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:06:55'),
(63, 14, '2026-10-02', '2026-10-02 13:29:49', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058732, -78.4950389, 44.47, 6.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:29:49'),
(64, 5, '2026-10-02', '2026-10-02 13:30:40', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058612, -78.4950289, 20.00, 4.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:30:40'),
(65, 8, '2026-10-02', '2026-10-02 14:04:02', 'SALIDA', 'ROSTRO', 2, -0.2058354, -78.4950296, 10.10, 2.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:04:02'),
(66, 13, '2026-10-02', '2026-10-02 14:05:47', 'SALIDA', 'ROSTRO', 2, -0.2060276, -78.4949061, 100.00, 24.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:05:47'),
(67, 6, '2026-10-02', '2026-10-02 14:06:22', 'SALIDA', 'ROSTRO', 2, -0.2058752, -78.4950233, 20.64, 5.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:06:22'),
(68, 9, '2026-10-02', '2026-10-02 14:10:02', 'SALIDA', 'ROSTRO', 2, -0.2058681, -78.4950289, 18.91, 5.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:10:02'),
(69, 10, '2026-10-02', '2026-10-02 14:48:12', 'SALIDA', 'ROSTRO', 2, -0.2058730, -78.4950385, 27.91, 6.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:48:12'),
(70, 5, '2026-10-02', '2026-10-02 17:08:35', 'SALIDA', 'ROSTRO', 2, -0.2058741, -78.4950758, 13.24, 9.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 18:08:35'),
(71, 14, '2026-10-02', '2026-10-02 17:09:55', 'SALIDA', 'ROSTRO', 2, -0.2058813, -78.4950723, 12.65, 9.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 18:09:55'),
(72, 4, '2026-10-02', '2026-10-02 19:02:34', 'SALIDA', 'ROSTRO', 2, -0.2055487, -78.4956781, 1.74, 80.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:02:34'),
(73, 11, '2026-10-02', '2026-10-02 19:02:52', 'SALIDA', 'ROSTRO', 2, -0.2058539, -78.4950024, 20.52, 3.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:02:52'),
(74, 3, '2026-10-02', '2026-10-02 19:03:03', 'SALIDA', 'ROSTRO', 2, -0.2058554, -78.4950278, 12.35, 4.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:03:03'),
(75, 12, '2026-10-02', '2026-10-02 19:03:38', 'SALIDA', 'ROSTRO', 2, -0.2058487, -78.4950045, 16.41, 2.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:03:38'),
(76, 8, '2026-10-03', '2026-10-03 07:42:27', 'ENTRADA', 'ROSTRO', 2, -0.2059003, -78.4949825, 19.47, 8.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:42:27'),
(77, 10, '2026-10-03', '2026-10-03 07:42:58', 'ENTRADA', 'ROSTRO', 2, -0.2058926, -78.4949948, 9.64, 7.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:42:58'),
(78, 12, '2026-10-03', '2026-10-03 07:44:40', 'ENTRADA', 'ROSTRO', 2, -0.2058435, -78.4950136, 15.98, 2.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:44:40'),
(79, 9, '2026-10-03', '2026-10-03 07:47:01', 'ENTRADA', 'ROSTRO', 2, -0.2058470, -78.4949863, 16.80, 3.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:47:01'),
(80, 11, '2026-10-03', '2026-10-03 07:47:44', 'ENTRADA', 'ROSTRO', 2, -0.2058765, -78.4950316, 17.49, 6.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:47:44'),
(81, 6, '2026-10-03', '2026-10-03 07:56:25', 'ENTRADA', 'ROSTRO', 2, -0.2058346, -78.4950258, 14.84, 2.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:56:25'),
(82, 7, '2026-10-03', '2026-10-03 07:58:42', 'ENTRADA', 'ROSTRO', 2, -0.2058714, -78.4950307, 20.60, 5.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:58:42'),
(83, 13, '2026-10-03', '2026-10-03 07:58:59', 'ENTRADA', 'ROSTRO', 2, -0.2058788, -78.4949643, 100.00, 7.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:58:59'),
(84, 4, '2026-10-03', '2026-10-03 08:04:36', 'ENTRADA', 'ROSTRO', 2, -0.2058659, -78.4950956, 14.28, 10.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 09:04:36'),
(85, 5, '2026-10-03', '2026-10-03 08:58:22', 'ENTRADA', 'ROSTRO', 2, -0.2058777, -78.4950286, 18.10, 6.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 09:58:22'),
(86, 4, '2026-10-03', '2026-10-03 13:02:11', 'SALIDA', 'ROSTRO', 2, -0.2058864, -78.4950297, 17.63, 7.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:11'),
(87, 11, '2026-10-03', '2026-10-03 13:02:19', 'SALIDA', 'ROSTRO', 2, -0.2058925, -78.4950316, 30.56, 7.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:19'),
(88, 6, '2026-10-03', '2026-10-03 13:02:50', 'SALIDA', 'ROSTRO', 2, -0.2058540, -78.4950004, 16.35, 3.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:50'),
(89, 12, '2026-10-03', '2026-10-03 13:02:51', 'SALIDA', 'ROSTRO', 2, -0.2059019, -78.4949823, 21.08, 8.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:51'),
(90, 10, '2026-10-03', '2026-10-03 13:03:23', 'SALIDA', 'ROSTRO', 2, -0.2058162, -78.4949549, 25.25, 5.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:03:23'),
(91, 5, '2026-10-03', '2026-10-03 13:04:34', 'SALIDA', 'ROSTRO', 2, -0.2058732, -78.4950023, 8.83, 5.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:04:34'),
(92, 13, '2026-10-03', '2026-10-03 13:05:49', 'SALIDA', 'ROSTRO', 2, -0.2058651, -78.4950516, 4.62, 6.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:05:49'),
(93, 7, '2026-10-03', '2026-10-03 13:11:52', 'SALIDA', 'ROSTRO', 2, -0.2058842, -78.4950149, 20.40, 6.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:11:52'),
(94, 9, '2026-10-03', '2026-10-03 13:12:05', 'SALIDA', 'ROSTRO', 2, -0.2058524, -78.4950158, 15.56, 3.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:12:05'),
(95, 12, '2026-10-05', '2026-10-05 06:59:56', 'ENTRADA', 'ROSTRO', 2, -0.2058795, -78.4950044, 16.40, 5.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 07:59:56'),
(96, 11, '2026-10-05', '2026-10-05 07:00:06', 'ENTRADA', 'ROSTRO', 2, -0.2058311, -78.4947989, 5.82, 23.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 08:00:06'),
(97, 3, '2026-10-05', '2026-10-05 07:01:27', 'ENTRADA', 'ROSTRO', 2, -0.2058620, -78.4950333, 15.03, 5.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 08:01:27'),
(98, 14, '2026-10-05', '2026-10-05 07:58:21', 'ENTRADA', 'ROSTRO', 2, -0.2058780, -78.4950171, 25.90, 5.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 08:58:21'),
(99, 10, '2026-10-05', '2026-10-05 10:09:08', 'ENTRADA', 'ROSTRO', 2, -0.2058704, -78.4950348, 15.87, 5.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 11:09:08'),
(100, 9, '2026-10-05', '2026-10-05 10:44:06', 'ENTRADA', 'ROSTRO', 2, -0.2058744, -78.4949703, 11.83, 6.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 11:44:06'),
(101, 8, '2026-10-05', '2026-10-05 11:32:06', 'ENTRADA', 'ROSTRO', 2, -0.2058349, -78.4950231, 100.00, 2.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:32:06'),
(102, 13, '2026-10-05', '2026-10-05 11:53:46', 'ENTRADA', 'ROSTRO', 2, -0.2058628, -78.4950649, 100.00, 7.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:53:46'),
(103, 4, '2026-10-05', '2026-10-05 11:58:25', 'ENTRADA', 'ROSTRO', 2, -0.2058275, -78.4950044, 16.97, 0.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:58:25'),
(104, 6, '2026-10-05', '2026-10-05 11:59:30', 'ENTRADA', 'ROSTRO', 2, -0.2058238, -78.4950122, 36.90, 0.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:59:30'),
(105, 14, '2026-10-05', '2026-10-05 13:06:57', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059373, -78.4951127, 44.45, 17.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 14:06:57'),
(106, 7, '2026-10-05', '2026-10-05 13:11:54', 'ENTRADA', 'ROSTRO', 2, -0.2058701, -78.4950258, 18.38, 5.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 14:11:54'),
(107, 3, '2026-10-05', '2026-10-05 14:00:13', 'SALIDA', 'ROSTRO', 2, -0.2058841, -78.4950185, 19.78, 6.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 15:00:13'),
(108, 12, '2026-10-05', '2026-10-05 14:02:39', 'SALIDA', 'ROSTRO', 2, -0.2058767, -78.4954200, 13.37, 46.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 15:02:39'),
(109, 14, '2026-10-05', '2026-10-05 15:42:15', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058481, -78.4950401, 30.59, 4.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 16:42:15'),
(110, 11, '2026-10-05', '2026-10-05 16:04:22', 'SALIDA', 'ROSTRO', 2, -0.2058611, -78.4950322, 15.36, 4.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 17:04:22'),
(111, 14, '2026-10-05', '2026-10-05 17:02:19', 'SALIDA', 'ROSTRO', 2, -0.2058480, -78.4949691, 15.54, 4.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 18:02:19'),
(112, 13, '2026-10-05', '2026-10-05 19:00:27', 'SALIDA', 'ROSTRO', 2, -0.2058557, -78.4950357, 100.00, 4.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:00:27'),
(113, 7, '2026-10-05', '2026-10-05 19:00:34', 'SALIDA', 'ROSTRO', 2, -0.2058574, -78.4950043, 16.56, 3.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:00:34'),
(114, 8, '2026-10-05', '2026-10-05 19:00:41', 'SALIDA', 'ROSTRO', 2, -0.2058692, -78.4950197, 100.00, 5.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:00:41'),
(115, 6, '2026-10-05', '2026-10-05 19:01:22', 'SALIDA', 'ROSTRO', 2, -0.2058516, -78.4950145, 13.23, 2.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:01:22'),
(116, 9, '2026-10-05', '2026-10-05 19:01:27', 'SALIDA', 'ROSTRO', 2, -0.2059121, -78.4948862, 12.86, 16.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:01:27'),
(117, 4, '2026-10-05', '2026-10-05 19:02:06', 'SALIDA', 'ROSTRO', 2, -0.2058193, -78.4950032, 15.06, 0.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:02:06'),
(118, 10, '2026-10-05', '2026-10-05 19:04:21', 'SALIDA', 'ROSTRO', 2, -0.2058591, -78.4950325, 14.73, 4.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:04:21'),
(119, 13, '2026-10-06', '2026-10-06 06:39:59', 'ENTRADA', 'ROSTRO', 2, -0.2058070, -78.4950837, 14.82, 8.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 07:39:59'),
(120, 8, '2026-10-06', '2026-10-06 06:46:58', 'ENTRADA', 'ROSTRO', 2, -0.2058800, -78.4950165, 100.00, 6.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 07:46:58'),
(121, 9, '2026-10-06', '2026-10-06 06:48:22', 'ENTRADA', 'ROSTRO', 2, -0.2058516, -78.4949836, 21.53, 3.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 07:48:22'),
(122, 7, '2026-10-06', '2026-10-06 07:00:04', 'ENTRADA', 'ROSTRO', 2, -0.2058613, -78.4950285, 13.92, 4.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 08:00:04'),
(123, 10, '2026-10-06', '2026-10-06 07:03:42', 'ENTRADA', 'ROSTRO', 2, -0.2058833, -78.4949616, 12.98, 8.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 08:03:42'),
(124, 6, '2026-10-06', '2026-10-06 07:08:40', 'ENTRADA', 'ROSTRO', 2, -0.2060369, -78.4950473, 21.83, 23.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 08:08:40'),
(125, 14, '2026-10-06', '2026-10-06 08:01:28', 'ENTRADA', 'ROSTRO', 2, -0.2058702, -78.4950741, 15.35, 9.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 09:01:28'),
(126, 11, '2026-10-06', '2026-10-06 11:01:01', 'ENTRADA', 'ROSTRO', 2, -0.2058667, -78.4950078, 17.09, 4.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 12:01:01'),
(127, 4, '2026-10-06', '2026-10-06 11:54:31', 'ENTRADA', 'ROSTRO', 2, -0.2058731, -78.4950666, 13.84, 8.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 12:54:31'),
(128, 14, '2026-10-06', '2026-10-06 12:33:06', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058437, -78.4950274, 15.48, 3.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 13:33:06'),
(129, 14, '2026-10-06', '2026-10-06 13:31:48', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059227, -78.4953314, 29.76, 37.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 14:31:48'),
(130, 6, '2026-10-06', '2026-10-06 14:10:17', 'SALIDA', 'ROSTRO', 2, -0.2058676, -78.4950791, 13.21, 9.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 15:10:17'),
(131, 13, '2026-10-06', '2026-10-06 14:10:37', 'SALIDA', 'ROSTRO', 2, -0.2059216, -78.4951592, 100.00, 20.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 15:10:37'),
(132, 8, '2026-10-06', '2026-10-06 15:02:36', 'SALIDA', 'ROSTRO', 2, -0.2059003, -78.4950130, 39.22, 8.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 16:02:36'),
(133, 10, '2026-10-06', '2026-10-06 15:05:16', 'SALIDA', 'ROSTRO', 2, -0.2059054, -78.4949790, 29.59, 9.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 16:05:16'),
(134, 7, '2026-10-06', '2026-10-06 15:23:33', 'SALIDA', 'ROSTRO', 2, -0.2058470, -78.4950117, 17.58, 2.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 16:23:33'),
(135, 14, '2026-10-06', '2026-10-06 17:02:01', 'SALIDA', 'ROSTRO', 2, -0.2058611, -78.4950285, 17.89, 4.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 18:02:01'),
(136, 9, '2026-10-06', '2026-10-06 17:53:19', 'SALIDA', 'ROSTRO', 2, -0.2058692, -78.4950143, 17.90, 4.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 18:53:19'),
(137, 4, '2026-10-06', '2026-10-06 19:02:08', 'SALIDA', 'ROSTRO', 2, -0.2058630, -78.4950438, 12.96, 5.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 20:02:08'),
(138, 11, '2026-10-06', '2026-10-06 19:03:06', 'SALIDA', 'ROSTRO', 2, -0.2055295, -78.4945473, 15.00, 60.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 20:03:06'),
(139, 4, '2026-10-07', '2026-10-07 06:58:23', 'ENTRADA', 'ROSTRO', 2, -0.2058854, -78.4951396, 20.63, 16.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 07:58:23'),
(140, 10, '2026-10-07', '2026-10-07 06:59:37', 'ENTRADA', 'ROSTRO', 2, -0.2058547, -78.4950170, 12.35, 3.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 07:59:37'),
(141, 11, '2026-10-07', '2026-10-07 07:00:07', 'ENTRADA', 'ROSTRO', 2, -0.2058612, -78.4951014, 19.73, 11.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 08:00:07'),
(142, 12, '2026-10-07', '2026-10-07 07:00:46', 'ENTRADA', 'ROSTRO', 2, -0.2058485, -78.4950715, 12.04, 7.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 08:00:46'),
(143, 3, '2026-10-07', '2026-10-07 07:01:34', 'ENTRADA', 'ROSTRO', 2, -0.2058905, -78.4950166, 24.52, 7.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 08:01:34'),
(144, 14, '2026-10-07', '2026-10-07 08:11:57', 'ENTRADA', 'ROSTRO', 2, -0.2058537, -78.4950690, 13.35, 7.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 09:11:57'),
(145, 9, '2026-10-07', '2026-10-07 11:06:04', 'ENTRADA', 'ROSTRO', 2, -0.2058487, -78.4950056, 16.66, 2.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:06:04'),
(146, 8, '2026-10-07', '2026-10-07 11:50:54', 'ENTRADA', 'ROSTRO', 2, -0.2059346, -78.4950640, 100.00, 13.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:50:54'),
(147, 13, '2026-10-07', '2026-10-07 11:52:18', 'ENTRADA', 'ROSTRO', 2, -0.2057358, -78.4950245, 34.40, 10.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:52:18'),
(148, 6, '2026-10-07', '2026-10-07 11:58:19', 'ENTRADA', 'ROSTRO', 2, -0.2059756, -78.4949915, 5.70, 16.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:58:19'),
(149, 7, '2026-10-07', '2026-10-07 12:02:17', 'ENTRADA', 'ROSTRO', 2, -0.2059085, -78.4950482, 19.96, 10.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 13:02:17'),
(150, 14, '2026-10-07', '2026-10-07 12:35:22', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058693, -78.4950509, 61.71, 6.92, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 13:35:22'),
(151, 14, '2026-10-07', '2026-10-07 13:24:45', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058665, -78.4950467, 33.98, 6.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 14:24:45'),
(152, 12, '2026-10-07', '2026-10-07 14:01:55', 'SALIDA', 'ROSTRO', 2, -0.2058606, -78.4950322, 21.57, 4.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:01:55'),
(153, 3, '2026-10-07', '2026-10-07 14:02:05', 'SALIDA', 'ROSTRO', 2, -0.2058318, -78.4950115, 15.73, 0.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:02:05'),
(154, 4, '2026-10-07', '2026-10-07 14:02:06', 'SALIDA', 'ROSTRO', 2, -0.2058647, -78.4950248, 15.74, 4.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:02:06'),
(155, 11, '2026-10-07', '2026-10-07 14:02:16', 'SALIDA', 'ROSTRO', 2, -0.2058601, -78.4950363, 20.00, 5.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:02:16'),
(156, 10, '2026-10-07', '2026-10-07 14:58:31', 'SALIDA', 'ROSTRO', 2, -0.2058579, -78.4950239, 16.61, 4.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:58:31'),
(157, 14, '2026-10-07', '2026-10-07 17:05:04', 'SALIDA', 'ROSTRO', 2, -0.2058858, -78.4950804, 14.10, 10.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 18:05:04'),
(158, 8, '2026-10-07', '2026-10-07 19:00:14', 'SALIDA', 'ROSTRO', 2, -0.2058569, -78.4950316, 39.42, 4.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:00:14'),
(159, 13, '2026-10-07', '2026-10-07 19:00:33', 'SALIDA', 'ROSTRO', 2, -0.2058872, -78.4949910, 100.00, 6.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:00:33'),
(160, 6, '2026-10-07', '2026-10-07 19:01:07', 'SALIDA', 'ROSTRO', 2, -0.2058379, -78.4950140, 13.22, 1.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:01:07'),
(161, 7, '2026-10-07', '2026-10-07 19:01:09', 'SALIDA', 'ROSTRO', 2, -0.2058547, -78.4950261, 17.16, 3.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:01:09'),
(162, 9, '2026-10-07', '2026-10-07 19:01:20', 'SALIDA', 'ROSTRO', 2, -0.2058560, -78.4950236, 66.18, 3.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:01:20'),
(163, 8, '2026-10-08', '2026-10-08 06:28:12', 'ENTRADA', 'ROSTRO', 2, -0.2058604, -78.4950380, 4.25, 5.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:28:12'),
(164, 13, '2026-10-08', '2026-10-08 06:46:07', 'ENTRADA', 'ROSTRO', 2, -0.2058721, -78.4950792, 13.09, 9.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:46:07'),
(165, 10, '2026-10-08', '2026-10-08 06:46:37', 'ENTRADA', 'ROSTRO', 2, -0.2058612, -78.4950368, 14.85, 5.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:46:37'),
(166, 9, '2026-10-08', '2026-10-08 06:50:19', 'ENTRADA', 'ROSTRO', 2, -0.2059008, -78.4949527, 23.59, 10.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:50:19'),
(167, 5, '2026-10-08', '2026-10-08 06:52:32', 'ENTRADA', 'ROSTRO', 2, -0.2058948, -78.4949797, 17.67, 8.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:52:32'),
(168, 6, '2026-10-08', '2026-10-08 06:56:37', 'ENTRADA', 'ROSTRO', 2, -0.2060272, -78.4950891, 21.18, 24.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:56:37'),
(169, 7, '2026-10-08', '2026-10-08 07:13:01', 'ENTRADA', 'ROSTRO', 2, -0.2057692, -78.4953114, 15.47, 34.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 08:13:01'),
(170, 14, '2026-10-08', '2026-10-08 07:58:15', 'ENTRADA', 'ROSTRO', 2, -0.2058325, -78.4950263, 17.33, 2.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 08:58:15'),
(171, 15, '2026-10-08', '2026-10-08 09:58:46', 'ENTRADA', 'ROSTRO', 2, -0.2058462, -78.4950202, 21.07, 2.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 10:58:46'),
(172, 4, '2026-10-08', '2026-10-08 11:56:34', 'ENTRADA', 'ROSTRO', 2, -0.2058599, -78.4950882, 14.27, 9.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 12:56:34'),
(173, 3, '2026-10-08', '2026-10-08 11:57:09', 'ENTRADA', 'ROSTRO', 2, -0.2058530, -78.4950146, 15.43, 3.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 12:57:09'),
(174, 11, '2026-10-08', '2026-10-08 11:58:06', 'ENTRADA', 'ROSTRO', 2, -0.2059391, -78.4949728, 19.06, 13.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 12:58:06'),
(175, 12, '2026-10-08', '2026-10-08 12:00:10', 'ENTRADA', 'ROSTRO', 2, -0.2057096, -78.4950067, 5.62, 12.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 13:00:10'),
(176, 14, '2026-10-08', '2026-10-08 12:55:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058237, -78.4949775, 14.77, 3.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 13:55:32'),
(177, 15, '2026-10-08', '2026-10-08 12:56:14', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058579, -78.4950014, 94.00, 3.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 13:56:14'),
(178, 15, '2026-10-08', '2026-10-08 13:12:50', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058036, -78.4949470, 95.00, 7.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 14:12:50'),
(179, 14, '2026-10-08', '2026-10-08 13:47:39', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058489, -78.4950357, 18.90, 4.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 14:47:39'),
(180, 7, '2026-10-08', '2026-10-08 14:05:27', 'SALIDA', 'ROSTRO', 2, -0.2058646, -78.4950330, 20.00, 5.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:05:27'),
(181, 6, '2026-10-08', '2026-10-08 14:11:02', 'SALIDA', 'ROSTRO', 2, -0.2058708, -78.4950348, 15.93, 5.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:11:02'),
(182, 13, '2026-10-08', '2026-10-08 14:11:24', 'SALIDA', 'ROSTRO', 2, -0.2058615, -78.4949974, 100.00, 4.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:11:24'),
(183, 8, '2026-10-08', '2026-10-08 14:11:32', 'SALIDA', 'ROSTRO', 2, -0.2058566, -78.4950362, 48.95, 4.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:11:32'),
(184, 10, '2026-10-08', '2026-10-08 16:11:21', 'SALIDA', 'ROSTRO', 2, -0.2058543, -78.4949838, 16.69, 3.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 17:11:21'),
(185, 14, '2026-10-08', '2026-10-08 17:02:57', 'SALIDA', 'ROSTRO', 2, -0.2058504, -78.4950158, 18.28, 2.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 18:02:57'),
(186, 15, '2026-10-08', '2026-10-08 17:03:12', 'SALIDA', 'ROSTRO', 2, -0.2059240, -78.4949805, 88.00, 11.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 18:03:12'),
(187, 9, '2026-10-08', '2026-10-08 17:04:21', 'SALIDA', 'ROSTRO', 2, -0.2058507, -78.4950262, 14.43, 3.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 18:04:21'),
(188, 4, '2026-10-08', '2026-10-08 19:01:15', 'SALIDA', 'ROSTRO', 2, -0.2058198, -78.4949768, 16.30, 3.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:15'),
(189, 3, '2026-10-08', '2026-10-08 19:01:21', 'SALIDA', 'ROSTRO', 2, -0.2058279, -78.4949714, 15.03, 3.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:21'),
(190, 12, '2026-10-08', '2026-10-08 19:01:30', 'SALIDA', 'ROSTRO', 2, -0.2058321, -78.4949759, 14.76, 3.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:30'),
(191, 11, '2026-10-08', '2026-10-08 19:01:36', 'SALIDA', 'ROSTRO', 2, -0.2057575, -78.4951076, 2.32, 13.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:36'),
(192, 1, '2026-10-09', '2026-10-09 07:58:51', 'ENTRADA', 'ROSTRO', 3, -0.4686752, -78.5835614, 11.80, 8.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 08:58:51'),
(193, 13, '2026-10-09', '2026-10-09 08:01:07', 'ENTRADA', 'ROSTRO', 2, -0.2066282, -78.4952136, 30.78, 92.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:01:07'),
(194, 10, '2026-10-09', '2026-10-09 08:03:22', 'ENTRADA', 'ROSTRO', 2, -0.2058679, -78.4950131, 14.27, 4.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:22'),
(195, 8, '2026-10-09', '2026-10-09 08:03:28', 'ENTRADA', 'ROSTRO', 2, -0.2058584, -78.4950210, 16.36, 3.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:28'),
(196, 9, '2026-10-09', '2026-10-09 08:03:33', 'ENTRADA', 'ROSTRO', 2, -0.2058745, -78.4950208, 10.09, 5.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:33'),
(197, 11, '2026-10-09', '2026-10-09 08:03:38', 'ENTRADA', 'ROSTRO', 2, -0.2058860, -78.4950169, 16.98, 6.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:38'),
(198, 7, '2026-10-09', '2026-10-09 08:03:56', 'ENTRADA', 'ROSTRO', 2, -0.2058887, -78.4950067, 8.80, 6.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:56'),
(199, 6, '2026-10-09', '2026-10-09 08:04:32', 'ENTRADA', 'ROSTRO', 2, -0.2058540, -78.4950146, 8.64, 3.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:04:32'),
(200, 12, '2026-10-09', '2026-10-09 08:08:44', 'ENTRADA', 'ROSTRO', 2, -0.2058864, -78.4950640, 4.14, 9.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:08:44'),
(201, 3, '2026-10-09', '2026-10-09 08:09:50', 'ENTRADA', 'ROSTRO', 2, -0.2058325, -78.4950033, 15.60, 0.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:09:50'),
(202, 12, '2026-10-09', '2026-10-09 12:01:18', 'SALIDA', 'ROSTRO', 2, -0.2059383, -78.4949254, 22.09, 15.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:01:18'),
(203, 3, '2026-10-09', '2026-10-09 12:01:46', 'SALIDA', 'ROSTRO', 2, -0.2058964, -78.4950018, 20.06, 7.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:01:46'),
(204, 11, '2026-10-09', '2026-10-09 12:01:58', 'SALIDA', 'ROSTRO', 2, -0.2058416, -78.4949695, 18.88, 4.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:01:58'),
(205, 4, '2026-10-09', '2026-10-09 12:02:38', 'ENTRADA', 'ROSTRO', 2, -0.2058350, -78.4949776, 15.27, 3.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:02:38'),
(206, 6, '2026-10-09', '2026-10-09 12:46:06', 'SALIDA', 'ROSTRO', 2, -0.2058455, -78.4950115, 17.92, 2.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:46:06'),
(207, 7, '2026-10-09', '2026-10-09 13:11:51', 'SALIDA', 'ROSTRO', 2, -0.2058746, -78.4950104, 10.67, 5.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 14:11:51'),
(208, 10, '2026-10-09', '2026-10-09 13:15:37', 'SALIDA', 'ROSTRO', 2, -0.2058893, -78.4950181, 16.85, 7.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 14:15:37'),
(209, 9, '2026-10-09', '2026-10-09 13:15:51', 'SALIDA', 'ROSTRO', 2, -0.2058737, -78.4950711, 20.13, 8.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 14:15:51'),
(210, 5, '2026-10-12', '2026-10-12 06:41:24', 'ENTRADA', 'ROSTRO', 2, -0.2058680, -78.4950211, 15.36, 4.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:41:24'),
(211, 8, '2026-10-12', '2026-10-12 06:41:29', 'ENTRADA', 'ROSTRO', 2, -0.2058548, -78.4950508, 16.74, 5.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:41:29'),
(212, 15, '2026-10-12', '2026-10-12 06:45:13', 'ENTRADA', 'ROSTRO', 2, -0.2058785, -78.4949904, 92.00, 6.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:45:13'),
(213, 13, '2026-10-12', '2026-10-12 06:49:10', 'ENTRADA', 'ROSTRO', 2, -0.2058433, -78.4950964, 14.84, 10.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:49:10'),
(214, 9, '2026-10-12', '2026-10-12 06:51:14', 'ENTRADA', 'ROSTRO', 2, -0.2058512, -78.4949857, 17.47, 3.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:51:14'),
(215, 10, '2026-10-12', '2026-10-12 06:54:52', 'ENTRADA', 'ROSTRO', 2, -0.2058788, -78.4950053, 17.34, 5.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:54:52'),
(216, 7, '2026-10-12', '2026-10-12 06:56:41', 'ENTRADA', 'ROSTRO', 2, -0.2058479, -78.4951981, 12.07, 21.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:56:41'),
(217, 6, '2026-10-12', '2026-10-12 07:05:02', 'ENTRADA', 'ROSTRO', 2, -0.2058611, -78.4950841, 14.73, 9.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 08:05:02'),
(218, 14, '2026-10-12', '2026-10-12 07:57:45', 'ENTRADA', 'ROSTRO', 2, -0.2058212, -78.4949948, 57.65, 1.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 08:57:45'),
(219, 4, '2026-10-12', '2026-10-12 11:50:53', 'ENTRADA', 'ROSTRO', 2, -0.2058455, -78.4950271, 13.66, 3.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 12:50:53'),
(220, 11, '2026-10-12', '2026-10-12 11:51:02', 'ENTRADA', 'ROSTRO', 2, -0.2058448, -78.4950090, 19.12, 2.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 12:51:02'),
(221, 12, '2026-10-12', '2026-10-12 11:52:13', 'ENTRADA', 'ROSTRO', 2, -0.2057153, -78.4949104, 14.15, 16.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 12:52:13'),
(222, 3, '2026-10-12', '2026-10-12 12:04:18', 'ENTRADA', 'ROSTRO', 2, -0.2058808, -78.4950239, 16.91, 6.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:04:18'),
(223, 14, '2026-10-12', '2026-10-12 12:34:30', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058460, -78.4950278, 16.26, 3.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:34:30'),
(224, 15, '2026-10-12', '2026-10-12 12:41:01', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2057650, -78.4949175, 89.00, 11.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:41:01'),
(225, 15, '2026-10-12', '2026-10-12 12:59:29', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2057650, -78.4949175, 89.00, 11.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:59:29'),
(226, 14, '2026-10-12', '2026-10-12 13:27:25', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058294, -78.4950221, 13.74, 1.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 14:27:25'),
(227, 6, '2026-10-12', '2026-10-12 14:10:27', 'SALIDA', 'ROSTRO', 2, -0.2058957, -78.4950341, 18.74, 8.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 15:10:27'),
(228, 13, '2026-10-12', '2026-10-12 14:12:38', 'SALIDA', 'ROSTRO', 2, -0.2058633, -78.4950239, 24.71, 4.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 15:12:38'),
(229, 5, '2026-10-12', '2026-10-12 15:50:59', 'SALIDA', 'ROSTRO', 2, -0.2058765, -78.4950048, 16.39, 5.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 16:50:59'),
(230, 1, '2026-10-12', '2026-10-12 16:01:36', 'ENTRADA', 'ROSTRO', 3, -0.4686620, -78.5835661, 13.29, 9.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 17:01:36'),
(231, 10, '2026-10-12', '2026-10-12 16:22:26', 'SALIDA', 'ROSTRO', 2, -0.2058628, -78.4950223, 15.69, 4.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 17:22:26'),
(232, 7, '2026-10-12', '2026-10-12 16:44:31', 'SALIDA', 'ROSTRO', 2, -0.2058568, -78.4951215, 16.44, 13.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 17:44:31'),
(233, 15, '2026-10-12', '2026-10-12 17:02:00', 'SALIDA', 'ROSTRO', 2, -0.2058743, -78.4949854, 88.00, 5.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 18:02:00'),
(234, 9, '2026-10-12', '2026-10-12 17:04:12', 'SALIDA', 'ROSTRO', 2, -0.2058653, -78.4950296, 16.41, 5.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 18:04:12'),
(235, 14, '2026-10-12', '2026-10-12 17:04:43', 'SALIDA', 'ROSTRO', 2, -0.2058767, -78.4950333, 15.71, 6.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 18:04:43'),
(236, 12, '2026-10-12', '2026-10-12 19:01:32', 'SALIDA', 'ROSTRO', 2, -0.2058583, -78.4950419, 14.95, 5.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:32'),
(237, 4, '2026-10-12', '2026-10-12 19:01:38', 'SALIDA', 'ROSTRO', 2, -0.2058930, -78.4951198, 7.06, 14.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:38'),
(238, 3, '2026-10-12', '2026-10-12 19:01:39', 'SALIDA', 'ROSTRO', 2, -0.2058865, -78.4950198, 15.95, 6.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:39'),
(239, 11, '2026-10-12', '2026-10-12 19:01:43', 'SALIDA', 'ROSTRO', 2, -0.2058735, -78.4951573, 15.00, 17.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:43'),
(240, 4, '2026-10-13', '2026-10-13 06:53:20', 'ENTRADA', 'ROSTRO', 2, -0.2058585, -78.4950184, 17.36, 3.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 07:53:20'),
(241, 12, '2026-10-13', '2026-10-13 06:59:48', 'ENTRADA', 'ROSTRO', 2, -0.2058767, -78.4949019, 16.71, 12.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 07:59:48'),
(242, 15, '2026-10-13', '2026-10-13 06:59:53', 'ENTRADA', 'ROSTRO', 2, -0.2059129, -78.4949805, 97.00, 10.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 07:59:53'),
(243, 11, '2026-10-13', '2026-10-13 07:01:42', 'ENTRADA', 'ROSTRO', 2, -0.2058156, -78.4949691, 13.61, 4.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 08:01:42'),
(244, 14, '2026-10-13', '2026-10-13 08:09:39', 'ENTRADA', 'ROSTRO', 2, -0.2058636, -78.4950920, 15.20, 10.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 09:09:39'),
(245, 9, '2026-10-13', '2026-10-13 08:15:39', 'ENTRADA', 'ROSTRO', 2, -0.2059120, -78.4949844, 25.59, 9.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 09:15:39'),
(246, 8, '2026-10-13', '2026-10-13 11:39:07', 'ENTRADA', 'ROSTRO', 2, -0.2059397, -78.4951031, 25.42, 16.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 12:39:07'),
(247, 10, '2026-10-13', '2026-10-13 11:52:26', 'ENTRADA', 'ROSTRO', 2, -0.2059209, -78.4951321, 29.52, 17.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 12:52:26'),
(248, 5, '2026-10-13', '2026-10-13 11:52:29', 'ENTRADA', 'ROSTRO', 2, -0.2058915, -78.4950039, 17.95, 7.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 12:52:29'),
(249, 6, '2026-10-13', '2026-10-13 12:02:46', 'ENTRADA', 'ROSTRO', 2, -0.2064309, -78.4952705, 15.95, 73.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 13:02:46'),
(250, 13, '2026-10-13', '2026-10-13 12:04:28', 'ENTRADA', 'ROSTRO', 2, -0.2058694, -78.4949375, 20.70, 8.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 13:04:28'),
(251, 7, '2026-10-13', '2026-10-13 12:16:30', 'ENTRADA', 'ROSTRO', 2, -0.2058772, -78.4950304, 20.29, 6.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 13:16:30'),
(252, 14, '2026-10-13', '2026-10-13 13:06:42', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058289, -78.4950115, 14.94, 0.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 14:06:42'),
(253, 15, '2026-10-13', '2026-10-13 13:07:48', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058216, -78.4949961, 93.00, 1.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 14:07:48'),
(254, 15, '2026-10-13', '2026-10-13 13:43:26', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058216, -78.4949961, 93.00, 1.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 14:43:26'),
(255, 14, '2026-10-13', '2026-10-13 14:00:10', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058626, -78.4950409, 18.27, 5.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:00:10'),
(256, 12, '2026-10-13', '2026-10-13 14:01:41', 'SALIDA', 'ROSTRO', 2, -0.2058563, -78.4950310, 15.81, 4.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:01:41'),
(257, 4, '2026-10-13', '2026-10-13 14:07:52', 'SALIDA', 'ROSTRO', 2, -0.2058195, -78.4949843, 15.99, 2.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:07:52'),
(258, 11, '2026-10-13', '2026-10-13 14:07:58', 'SALIDA', 'ROSTRO', 2, -0.2058195, -78.4949843, 15.99, 2.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:07:58'),
(259, 15, '2026-10-13', '2026-10-13 17:02:44', 'SALIDA', 'ROSTRO', 2, -0.2058938, -78.4949810, 88.00, 7.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 18:02:44'),
(260, 14, '2026-10-13', '2026-10-13 17:07:33', 'SALIDA', 'ROSTRO', 2, -0.2058629, -78.4950248, 20.15, 4.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 18:07:33'),
(261, 8, '2026-10-13', '2026-10-13 19:00:29', 'SALIDA', 'ROSTRO', 2, -0.2058226, -78.4949733, 100.00, 3.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:00:29'),
(262, 13, '2026-10-13', '2026-10-13 19:00:39', 'SALIDA', 'ROSTRO', 2, -0.2058767, -78.4950245, 100.00, 5.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:00:39'),
(263, 10, '2026-10-13', '2026-10-13 19:00:57', 'SALIDA', 'ROSTRO', 2, -0.2058607, -78.4950056, 16.29, 3.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:00:57'),
(264, 9, '2026-10-13', '2026-10-13 19:01:10', 'SALIDA', 'ROSTRO', 2, -0.2059113, -78.4950089, 16.51, 9.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:01:10'),
(265, 5, '2026-10-13', '2026-10-13 19:01:13', 'SALIDA', 'ROSTRO', 2, -0.2058684, -78.4950180, 7.72, 4.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:01:13'),
(266, 7, '2026-10-13', '2026-10-13 19:02:17', 'SALIDA', 'ROSTRO', 2, -0.2058320, -78.4949914, 6.82, 1.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:02:17'),
(267, 6, '2026-10-13', '2026-10-13 19:02:39', 'SALIDA', 'ROSTRO', 2, -0.2058552, -78.4950064, 14.73, 3.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:02:39'),
(268, 15, '2026-10-14', '2026-10-14 06:19:33', 'ENTRADA', 'ROSTRO', 2, -0.2059240, -78.4949805, 88.00, 11.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:19:33'),
(269, 5, '2026-10-14', '2026-10-14 06:20:00', 'ENTRADA', 'ROSTRO', 2, -0.2058726, -78.4950209, 16.93, 5.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:20:00'),
(270, 13, '2026-10-14', '2026-10-14 06:42:23', 'ENTRADA', 'ROSTRO', 2, -0.2058655, -78.4949710, 18.55, 5.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:42:23'),
(271, 8, '2026-10-14', '2026-10-14 06:42:58', 'ENTRADA', 'ROSTRO', 2, -0.2058720, -78.4950959, 100.00, 11.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:42:58'),
(272, 9, '2026-10-14', '2026-10-14 06:43:07', 'ENTRADA', 'ROSTRO', 2, -0.2058187, -78.4950283, 25.93, 2.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:43:07'),
(273, 10, '2026-10-14', '2026-10-14 06:49:16', 'ENTRADA', 'ROSTRO', 2, -0.2060399, -78.4951725, 15.01, 30.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:49:16'),
(274, 6, '2026-10-14', '2026-10-14 06:56:50', 'ENTRADA', 'ROSTRO', 2, -0.2063896, -78.4956259, 26.77, 93.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:56:50'),
(275, 7, '2026-10-14', '2026-10-14 07:00:01', 'ENTRADA', 'ROSTRO', 2, -0.2058777, -78.4950194, 18.29, 5.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 08:00:01'),
(276, 14, '2026-10-14', '2026-10-14 07:57:30', 'ENTRADA', 'ROSTRO', 2, -0.2058487, -78.4951066, 14.04, 11.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 08:57:30'),
(277, 4, '2026-10-14', '2026-10-14 10:54:52', 'ENTRADA', 'ROSTRO', 2, -0.2058523, -78.4951024, 14.95, 11.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 11:54:52'),
(278, 11, '2026-10-14', '2026-10-14 10:55:03', 'ENTRADA', 'ROSTRO', 2, -0.2058522, -78.4950990, 14.29, 10.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 11:55:03'),
(279, 3, '2026-10-14', '2026-10-14 11:58:38', 'ENTRADA', 'ROSTRO', 2, -0.2058414, -78.4950059, 16.08, 1.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 12:58:38'),
(280, 12, '2026-10-14', '2026-10-14 12:00:11', 'ENTRADA', 'ROSTRO', 2, -0.2058222, -78.4949743, 15.42, 3.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 13:00:11'),
(281, 13, '2026-10-14', '2026-10-14 13:03:07', 'SALIDA', 'ROSTRO', 2, -0.2058323, -78.4949852, 15.71, 2.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 14:03:07'),
(282, 7, '2026-10-14', '2026-10-14 14:10:40', 'SALIDA', 'ROSTRO', 2, -0.2058305, -78.4949948, 16.67, 1.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:10:40'),
(283, 6, '2026-10-14', '2026-10-14 14:12:49', 'SALIDA', 'ROSTRO', 2, -0.2058685, -78.4950505, 17.37, 6.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:12:49'),
(284, 5, '2026-10-14', '2026-10-14 14:19:59', 'SALIDA', 'ROSTRO', 2, -0.2058843, -78.4950378, 16.61, 7.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:19:59'),
(285, 14, '2026-10-14', '2026-10-14 14:45:51', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059114, -78.4952486, 33.09, 28.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:45:51'),
(286, 10, '2026-10-14', '2026-10-14 15:03:17', 'SALIDA', 'ROSTRO', 2, -0.2058743, -78.4950160, 15.99, 5.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 16:03:17'),
(287, 14, '2026-10-14', '2026-10-14 15:40:28', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058745, -78.4950329, 20.51, 6.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 16:40:28'),
(288, 15, '2026-10-14', '2026-10-14 16:22:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058954, -78.4949931, 114.00, 7.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 17:22:32'),
(289, 15, '2026-10-14', '2026-10-14 16:38:20', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059189, -78.4949933, 102.00, 10.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 17:38:20'),
(290, 15, '2026-10-14', '2026-10-14 17:19:00', 'SALIDA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 1, NULL, 'Sistema mantenimiento', '2026-10-14 18:20:15'),
(291, 14, '2026-10-14', '2026-10-14 17:20:00', 'SALIDA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 1, NULL, 'Sistema mantenimiento', '2026-10-14 18:20:29'),
(292, 9, '2026-10-14', '2026-10-14 17:20:00', 'SALIDA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 1, NULL, 'Sistema mantenimiento', '2026-10-14 18:20:45'),
(293, 3, '2026-10-14', '2026-10-14 19:01:18', 'SALIDA', 'ROSTRO', 2, -0.2058912, -78.4950205, 18.80, 7.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:18'),
(294, 12, '2026-10-14', '2026-10-14 19:01:26', 'SALIDA', 'ROSTRO', 2, -0.2058804, -78.4950124, 15.54, 6.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:26'),
(295, 11, '2026-10-14', '2026-10-14 19:01:40', 'SALIDA', 'ROSTRO', 2, -0.2058715, -78.4952077, 4.60, 23.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:40'),
(296, 4, '2026-10-14', '2026-10-14 19:01:58', 'SALIDA', 'ROSTRO', 2, -0.2058326, -78.4949716, 16.25, 3.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:58'),
(297, 15, '2026-10-15', '2026-10-15 06:18:08', 'ENTRADA', 'ROSTRO', 2, -0.2058555, -78.4950542, 105.00, 6.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:18:08'),
(298, 3, '2026-10-15', '2026-10-15 06:58:47', 'ENTRADA', 'ROSTRO', 2, -0.2058444, -78.4950016, 15.98, 2.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:58:47'),
(299, 11, '2026-10-15', '2026-10-15 06:58:53', 'ENTRADA', 'ROSTRO', 2, -0.2058522, -78.4950052, 15.06, 2.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:58:53'),
(300, 12, '2026-10-15', '2026-10-15 06:59:13', 'ENTRADA', 'ROSTRO', 2, -0.2058589, -78.4950173, 15.46, 3.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:59:13'),
(301, 4, '2026-10-15', '2026-10-15 07:07:42', 'ENTRADA', 'ROSTRO', 2, -0.2058548, -78.4950931, 13.55, 10.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 08:07:42'),
(302, 14, '2026-10-15', '2026-10-15 07:59:40', 'ENTRADA', 'ROSTRO', 2, -0.2058397, -78.4950991, 13.28, 10.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 08:59:40'),
(303, 9, '2026-10-15', '2026-10-15 08:41:04', 'ENTRADA', 'ROSTRO', 2, -0.2058801, -78.4949413, 18.06, 9.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 09:41:04'),
(304, 10, '2026-10-15', '2026-10-15 11:15:36', 'ENTRADA', 'ROSTRO', 2, -0.2058699, -78.4950225, 15.83, 5.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:15:36'),
(305, 8, '2026-10-15', '2026-10-15 11:31:33', 'ENTRADA', 'ROSTRO', 2, -0.2058820, -78.4951822, 100.00, 20.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:31:33'),
(306, 13, '2026-10-15', '2026-10-15 11:47:56', 'ENTRADA', 'ROSTRO', 2, -0.2058671, -78.4953691, 22.41, 40.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:47:56'),
(307, 6, '2026-10-15', '2026-10-15 11:59:51', 'ENTRADA', 'ROSTRO', 2, -0.2064257, -78.4956271, 42.81, 95.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:59:51'),
(308, 5, '2026-10-15', '2026-10-15 12:06:12', 'ENTRADA', 'ROSTRO', 2, -0.2058615, -78.4950335, 20.00, 4.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 13:06:12'),
(309, 7, '2026-10-15', '2026-10-15 12:06:37', 'ENTRADA', 'ROSTRO', 2, -0.2058901, -78.4950880, 17.13, 11.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 13:06:37'),
(310, 15, '2026-10-15', '2026-10-15 13:07:37', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058594, -78.4950519, 102.00, 6.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 14:07:37');
INSERT INTO `rrhh_marcaciones` (`id`, `usuario_id`, `fecha`, `fecha_hora`, `tipo`, `origen`, `ubicacion_id`, `latitud`, `longitud`, `precision_metros`, `distancia_oficina_metros`, `dentro_geocerca`, `biometria_verificada`, `estado`, `motivo_ajuste`, `editado_por_usuario_id`, `fecha_ajuste`, `observacion`, `creado_en`) VALUES
(311, 14, '2026-10-15', '2026-10-15 13:07:40', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058328, -78.4950293, 14.48, 2.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 14:07:40'),
(312, 15, '2026-10-15', '2026-10-15 13:35:02', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059205, -78.4949885, 128.00, 10.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 14:35:02'),
(313, 14, '2026-10-15', '2026-10-15 13:59:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058507, -78.4950590, 35.35, 6.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 14:59:37'),
(314, 14, '2026-10-15', '2026-10-15 17:04:20', 'SALIDA', 'ROSTRO', 2, -0.2058580, -78.4950428, 30.04, 5.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 18:04:20'),
(315, 15, '2026-10-15', '2026-10-15 17:04:32', 'SALIDA', 'ROSTRO', 2, -0.2058982, -78.4949971, 111.00, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 18:04:32'),
(316, 7, '2026-10-15', '2026-10-15 19:00:23', 'SALIDA', 'ROSTRO', 2, -0.2058332, -78.4949967, 15.04, 1.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 20:00:23'),
(317, 9, '2026-10-15', '2026-10-15 19:01:37', 'SALIDA', 'ROSTRO', 2, -0.2058932, -78.4949901, 19.04, 7.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 20:01:37'),
(318, 13, '2026-10-15', '2026-10-15 19:02:30', 'SALIDA', 'ROSTRO', 2, -0.2058505, -78.4950069, 23.16, 2.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 20:02:30'),
(319, 8, '2026-10-15', '2026-10-15 19:02:36', 'SALIDA', 'ROSTRO', 2, -0.2058677, -78.4949826, 100.00, 5.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 20:02:36'),
(320, 6, '2026-10-15', '2026-10-15 19:02:39', 'SALIDA', 'ROSTRO', 2, -0.2059917, -78.4950000, 9.10, 18.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 20:02:39'),
(321, 10, '2026-10-15', '2026-10-15 19:03:33', 'SALIDA', 'ROSTRO', 2, -0.2058435, -78.4949931, 15.80, 2.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 20:03:33'),
(322, 15, '2026-10-16', '2026-10-16 05:27:58', 'ENTRADA', 'ROSTRO', 2, -0.2058925, -78.4950070, 102.00, 7.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 06:27:58'),
(323, 13, '2026-10-16', '2026-10-16 06:46:10', 'ENTRADA', 'ROSTRO', 2, -0.2058603, -78.4950935, 14.43, 10.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 07:46:10'),
(324, 8, '2026-10-16', '2026-10-16 06:51:02', 'ENTRADA', 'ROSTRO', 2, -0.2059082, -78.4949296, 17.19, 12.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 07:51:02'),
(325, 5, '2026-10-16', '2026-10-16 06:51:34', 'ENTRADA', 'ROSTRO', 2, -0.2058701, -78.4950320, 16.87, 5.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 07:51:34'),
(326, 10, '2026-10-16', '2026-10-16 06:52:37', 'ENTRADA', 'ROSTRO', 2, -0.2058929, -78.4950251, 16.80, 7.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 07:52:37'),
(327, 9, '2026-10-16', '2026-10-16 06:52:48', 'ENTRADA', 'ROSTRO', 2, -0.2058781, -78.4950187, 18.75, 5.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 07:52:48'),
(328, 7, '2026-10-16', '2026-10-16 06:56:43', 'ENTRADA', 'ROSTRO', 2, -0.2058641, -78.4949988, 16.00, 4.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 07:56:43'),
(329, 6, '2026-10-16', '2026-10-16 06:58:33', 'ENTRADA', 'ROSTRO', 2, -0.2064109, -78.4952647, 14.00, 71.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 07:58:33'),
(330, 14, '2026-10-16', '2026-10-16 08:14:53', 'ENTRADA', 'ROSTRO', 2, -0.2058277, -78.4950152, 14.19, 1.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 09:14:53'),
(331, 12, '2026-10-16', '2026-10-16 11:14:14', 'ENTRADA', 'ROSTRO', 2, -0.2058733, -78.4950007, 19.67, 5.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 12:14:14'),
(332, 4, '2026-10-16', '2026-10-16 11:54:57', 'ENTRADA', 'ROSTRO', 2, -0.2058554, -78.4950899, 12.42, 9.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 12:54:57'),
(333, 3, '2026-10-16', '2026-10-16 12:24:19', 'ENTRADA', 'ROSTRO', 2, -0.2058388, -78.4949072, 19.73, 11.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 13:24:19'),
(334, 14, '2026-10-16', '2026-10-16 13:01:05', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058440, -78.4949950, 14.55, 2.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 14:01:05'),
(335, 15, '2026-10-16', '2026-10-16 13:02:13', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058835, -78.4950386, 99.00, 7.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 14:02:13'),
(336, 15, '2026-10-16', '2026-10-16 13:17:14', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058398, -78.4950252, 102.00, 2.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 14:17:14'),
(337, 14, '2026-10-16', '2026-10-16 13:41:13', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058432, -78.4949979, 15.65, 2.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 14:41:13'),
(338, 8, '2026-10-16', '2026-10-16 14:03:16', 'SALIDA', 'ROSTRO', 2, -0.2059599, -78.4949221, 23.96, 17.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 15:03:16'),
(339, 5, '2026-10-16', '2026-10-16 14:03:34', 'SALIDA', 'ROSTRO', 2, -0.2058654, -78.4950207, 15.52, 4.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 15:03:34'),
(340, 6, '2026-10-16', '2026-10-16 14:10:25', 'SALIDA', 'ROSTRO', 2, -0.2058243, -78.4950147, 14.18, 1.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 15:10:25'),
(341, 7, '2026-10-16', '2026-10-16 14:20:53', 'SALIDA', 'ROSTRO', 2, -0.2058678, -78.4950338, 13.81, 5.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 15:20:53'),
(342, 9, '2026-10-16', '2026-10-16 15:00:40', 'SALIDA', 'ROSTRO', 2, -0.2058562, -78.4949858, 18.88, 3.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 16:00:40'),
(343, 15, '2026-10-16', '2026-10-16 15:01:49', 'SALIDA', 'ROSTRO', 2, -0.2058909, -78.4949939, 114.00, 7.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 16:01:49'),
(344, 10, '2026-10-16', '2026-10-16 15:03:46', 'SALIDA', 'ROSTRO', 2, -0.2058810, -78.4952026, 19.24, 22.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 16:03:46'),
(345, 14, '2026-10-16', '2026-10-16 17:08:11', 'SALIDA', 'ROSTRO', 2, -0.2058165, -78.4950417, 12.46, 4.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 18:08:11'),
(346, 4, '2026-10-16', '2026-10-16 19:01:34', 'SALIDA', 'ROSTRO', 2, -0.2058568, -78.4949480, 14.06, 7.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 20:01:34'),
(347, 3, '2026-10-16', '2026-10-16 19:01:41', 'SALIDA', 'ROSTRO', 2, -0.2058740, -78.4949890, 17.08, 5.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 20:01:41'),
(348, 12, '2026-10-16', '2026-10-16 19:01:51', 'SALIDA', 'ROSTRO', 2, -0.2058672, -78.4949882, 15.81, 4.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-16 20:01:51'),
(349, 5, '2026-10-17', '2026-10-17 07:36:53', 'ENTRADA', 'ROSTRO', 2, -0.2058919, -78.4950123, 19.24, 7.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:36:53'),
(350, 9, '2026-10-17', '2026-10-17 07:38:58', 'ENTRADA', 'ROSTRO', 2, -0.2058924, -78.4950018, 27.39, 7.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:38:58'),
(351, 12, '2026-10-17', '2026-10-17 07:48:22', 'ENTRADA', 'ROSTRO', 2, -0.2057361, -78.4948989, 5.43, 15.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:48:22'),
(352, 11, '2026-10-17', '2026-10-17 07:48:59', 'ENTRADA', 'ROSTRO', 2, -0.2058659, -78.4949846, 18.72, 4.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:48:59'),
(353, 10, '2026-10-17', '2026-10-17 07:55:43', 'ENTRADA', 'ROSTRO', 2, -0.2058817, -78.4950197, 19.09, 6.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:55:43'),
(354, 3, '2026-10-17', '2026-10-17 07:59:39', 'ENTRADA', 'ROSTRO', 2, -0.2058617, -78.4951587, 23.64, 17.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:59:39'),
(355, 13, '2026-10-17', '2026-10-17 07:59:42', 'ENTRADA', 'ROSTRO', 2, -0.2058692, -78.4950188, 20.00, 4.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:59:42'),
(356, 6, '2026-10-17', '2026-10-17 07:59:57', 'ENTRADA', 'ROSTRO', 2, -0.2058499, -78.4950808, 12.14, 8.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 08:59:57'),
(357, 7, '2026-10-17', '2026-10-17 08:01:14', 'ENTRADA', 'ROSTRO', 2, -0.2058931, -78.4950709, 16.58, 10.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 09:01:14'),
(358, 8, '2026-10-17', '2026-10-17 08:02:18', 'ENTRADA', 'ROSTRO', 2, -0.2059497, -78.4949332, 100.00, 15.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 09:02:18'),
(359, 4, '2026-10-17', '2026-10-17 08:06:22', 'ENTRADA', 'ROSTRO', 2, -0.2063850, -78.4952581, 14.93, 68.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 09:06:22'),
(360, 9, '2026-10-17', '2026-10-17 12:00:40', 'SALIDA', 'ROSTRO', 2, -0.2058806, -78.4949073, 15.95, 12.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 13:00:40'),
(361, 4, '2026-10-17', '2026-10-17 13:00:26', 'SALIDA', 'ROSTRO', 2, -0.2058419, -78.4949421, 16.80, 7.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:00:26'),
(362, 3, '2026-10-17', '2026-10-17 13:00:32', 'SALIDA', 'ROSTRO', 2, -0.2059035, -78.4950584, 5.65, 10.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:00:32'),
(363, 12, '2026-10-17', '2026-10-17 13:00:44', 'SALIDA', 'ROSTRO', 2, -0.2059119, -78.4950596, 3.60, 11.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:00:44'),
(364, 11, '2026-10-17', '2026-10-17 13:00:52', 'SALIDA', 'ROSTRO', 2, -0.2058826, -78.4949893, 18.64, 6.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:00:52'),
(365, 10, '2026-10-17', '2026-10-17 13:01:23', 'SALIDA', 'ROSTRO', 2, -0.2058768, -78.4950268, 27.62, 6.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:01:23'),
(366, 8, '2026-10-17', '2026-10-17 13:03:12', 'SALIDA', 'ROSTRO', 2, -0.2058625, -78.4949626, 15.09, 6.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:03:12'),
(367, 13, '2026-10-17', '2026-10-17 13:03:21', 'SALIDA', 'ROSTRO', 2, -0.2058731, -78.4950082, 26.89, 5.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:03:21'),
(368, 7, '2026-10-17', '2026-10-17 13:04:05', 'SALIDA', 'ROSTRO', 2, -0.2058856, -78.4949990, 19.00, 6.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:04:05'),
(369, 6, '2026-10-17', '2026-10-17 13:04:48', 'SALIDA', 'ROSTRO', 2, -0.2058887, -78.4950938, 24.75, 11.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-17 14:04:48'),
(370, 15, '2026-10-19', '2026-10-19 06:42:49', 'ENTRADA', 'ROSTRO', 2, -0.2058982, -78.4949971, 111.00, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 07:42:49'),
(371, 4, '2026-10-19', '2026-10-19 06:43:11', 'ENTRADA', 'ROSTRO', 2, -0.2058479, -78.4949830, 16.69, 3.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 07:43:11'),
(372, 5, '2026-10-19', '2026-10-19 06:43:13', 'ENTRADA', 'ROSTRO', 2, -0.2057166, -78.4951034, 9.35, 16.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 07:43:13'),
(373, 11, '2026-10-19', '2026-10-19 06:58:52', 'ENTRADA', 'ROSTRO', 2, -0.2058660, -78.4949481, 30.18, 7.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 07:58:52'),
(374, 12, '2026-10-19', '2026-10-19 06:59:12', 'ENTRADA', 'ROSTRO', 2, -0.2058591, -78.4950281, 16.81, 4.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 07:59:12'),
(375, 3, '2026-10-19', '2026-10-19 07:00:49', 'ENTRADA', 'ROSTRO', 2, -0.2058562, -78.4951070, 13.96, 11.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 08:00:49'),
(376, 9, '2026-10-19', '2026-10-19 12:00:00', 'ENTRADA', 'ROSTRO', 2, -0.2059137, -78.4949789, 17.83, 10.16, 1, 1, 'VALIDA', 'Ajuste de hora', 17, '2026-10-19 15:58:23', NULL, '2026-10-19 08:57:36'),
(377, 14, '2026-10-19', '2026-10-19 07:59:05', 'ENTRADA', 'ROSTRO', 2, -0.2058559, -78.4949914, 14.69, 3.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 08:59:05'),
(378, 10, '2026-10-19', '2026-10-19 12:00:00', 'ENTRADA', 'ROSTRO', 2, -0.2058665, -78.4950262, 14.60, 5.00, 1, 1, 'VALIDA', 'ajuste de horas', 17, '2026-10-19 15:56:53', NULL, '2026-10-19 11:59:30'),
(379, 8, '2026-10-19', '2026-10-19 11:15:21', 'ENTRADA', 'ROSTRO', 2, -0.2058769, -78.4949444, 10.97, 8.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 12:15:21'),
(380, 13, '2026-10-19', '2026-10-19 11:56:34', 'ENTRADA', 'ROSTRO', 2, -0.2058093, -78.4951179, 20.77, 12.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 12:56:34'),
(381, 7, '2026-10-19', '2026-10-19 11:57:24', 'ENTRADA', 'ROSTRO', 2, -0.2058621, -78.4951061, 13.35, 11.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 12:57:24'),
(382, 6, '2026-10-19', '2026-10-19 11:58:35', 'ENTRADA', 'ROSTRO', 2, -0.2063015, -78.4952432, 19.16, 59.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 12:58:35'),
(383, 14, '2026-10-19', '2026-10-19 13:10:20', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058214, -78.4949993, 33.57, 0.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 14:10:20'),
(384, 15, '2026-10-19', '2026-10-19 13:10:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058982, -78.4949971, 111.00, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 14:10:32'),
(385, 15, '2026-10-19', '2026-10-19 13:32:31', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058693, -78.4950423, 99.00, 6.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 14:32:31'),
(386, 14, '2026-10-19', '2026-10-19 13:58:55', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058531, -78.4949781, 23.14, 4.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 14:58:55'),
(387, 4, '2026-10-19', '2026-10-19 14:01:50', 'SALIDA', 'ROSTRO', 2, -0.2058661, -78.4949837, 16.10, 5.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 15:01:50'),
(388, 3, '2026-10-19', '2026-10-19 14:02:08', 'SALIDA', 'ROSTRO', 2, -0.2058684, -78.4950211, 18.13, 4.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 15:02:08'),
(389, 11, '2026-10-19', '2026-10-19 14:18:11', 'SALIDA', 'ROSTRO', 2, -0.2058466, -78.4949759, 16.85, 4.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 15:18:11'),
(390, 15, '2026-10-19', '2026-10-19 17:02:38', 'SALIDA', 'ROSTRO', 2, -0.2058982, -78.4949971, 111.00, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 18:02:38'),
(391, 14, '2026-10-19', '2026-10-19 17:09:14', 'SALIDA', 'ROSTRO', 2, -0.2058937, -78.4951759, 18.60, 20.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 18:09:14'),
(392, 8, '2026-10-19', '2026-10-19 19:00:14', 'SALIDA', 'ROSTRO', 2, -0.2058737, -78.4949343, 68.80, 9.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 20:00:14'),
(393, 13, '2026-10-19', '2026-10-19 19:00:48', 'SALIDA', 'ROSTRO', 2, -0.2058701, -78.4950284, 9.86, 5.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 20:00:48'),
(394, 7, '2026-10-19', '2026-10-19 19:00:49', 'SALIDA', 'ROSTRO', 2, -0.2058600, -78.4949865, 20.37, 4.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 20:00:49'),
(395, 10, '2026-10-19', '2026-10-19 19:00:58', 'SALIDA', 'ROSTRO', 2, -0.2058744, -78.4950261, 18.49, 5.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 20:00:58'),
(396, 6, '2026-10-19', '2026-10-19 19:01:40', 'SALIDA', 'ROSTRO', 2, -0.2058581, -78.4949997, 16.72, 3.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 20:01:40'),
(397, 9, '2026-10-19', '2026-10-19 19:01:48', 'SALIDA', 'ROSTRO', 2, -0.2058952, -78.4949268, 17.08, 11.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-19 20:01:48'),
(398, 15, '2026-10-20', '2026-10-20 06:24:25', 'ENTRADA', 'ROSTRO', 2, -0.2057996, -78.4950870, 92.00, 9.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 07:24:25'),
(399, 8, '2026-10-20', '2026-10-20 06:55:28', 'ENTRADA', 'ROSTRO', 2, -0.2059249, -78.4949770, 100.00, 11.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 07:55:28'),
(400, 13, '2026-10-20', '2026-10-20 06:56:08', 'ENTRADA', 'ROSTRO', 2, -0.2058644, -78.4950308, 100.00, 5.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 07:56:08'),
(401, 7, '2026-10-20', '2026-10-20 06:56:17', 'ENTRADA', 'ROSTRO', 2, -0.2058670, -78.4950733, 9.38, 8.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 07:56:17'),
(402, 10, '2026-10-20', '2026-10-20 06:57:47', 'ENTRADA', 'ROSTRO', 2, -0.2058681, -78.4949985, 17.61, 4.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 07:57:47'),
(403, 9, '2026-10-20', '2026-10-20 07:00:20', 'ENTRADA', 'ROSTRO', 2, -0.2058929, -78.4950107, 17.65, 7.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 08:00:20'),
(404, 5, '2026-10-20', '2026-10-20 07:01:03', 'ENTRADA', 'ROSTRO', 2, -0.2058793, -78.4950045, 14.71, 5.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 08:01:03'),
(405, 6, '2026-10-20', '2026-10-20 07:06:00', 'ENTRADA', 'ROSTRO', 2, -0.2059963, -78.4950281, 47.37, 19.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 08:06:00'),
(406, 14, '2026-10-20', '2026-10-20 07:57:05', 'ENTRADA', 'ROSTRO', 2, -0.2058716, -78.4950279, 17.12, 5.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 08:57:05'),
(407, 4, '2026-10-20', '2026-10-20 11:55:13', 'ENTRADA', 'ROSTRO', 2, -0.2058804, -78.4950356, 17.89, 6.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 12:55:13'),
(408, 11, '2026-10-20', '2026-10-20 11:55:20', 'ENTRADA', 'ROSTRO', 2, -0.2058657, -78.4949984, 17.73, 4.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 12:55:20'),
(409, 12, '2026-10-20', '2026-10-20 11:55:24', 'ENTRADA', 'ROSTRO', 2, -0.2058657, -78.4949984, 17.73, 4.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 12:55:24'),
(410, 15, '2026-10-20', '2026-10-20 12:44:50', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058909, -78.4949939, 114.00, 7.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 13:44:50'),
(411, 14, '2026-10-20', '2026-10-20 12:45:17', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058744, -78.4950218, 16.36, 5.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 13:45:17'),
(412, 15, '2026-10-20', '2026-10-20 13:09:27', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058398, -78.4950252, 102.00, 2.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 14:09:27'),
(413, 14, '2026-10-20', '2026-10-20 13:42:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058777, -78.4950074, 16.06, 5.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 14:42:37'),
(414, 13, '2026-10-20', '2026-10-20 14:00:49', 'SALIDA', 'ROSTRO', 2, -0.2058776, -78.4949288, 100.00, 10.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 15:00:49'),
(415, 10, '2026-10-20', '2026-10-20 14:03:17', 'SALIDA', 'ROSTRO', 2, -0.2059033, -78.4949976, 16.99, 8.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 15:03:17'),
(416, 6, '2026-10-20', '2026-10-20 14:03:40', 'SALIDA', 'ROSTRO', 2, -0.2058489, -78.4951870, 22.44, 20.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 15:03:40'),
(417, 7, '2026-10-20', '2026-10-20 14:11:31', 'SALIDA', 'ROSTRO', 2, -0.2058916, -78.4950095, 22.56, 7.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 15:11:31'),
(418, 8, '2026-10-20', '2026-10-20 14:23:40', 'SALIDA', 'ROSTRO', 2, -0.2059620, -78.4949531, 100.00, 16.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 15:23:40'),
(419, 5, '2026-10-20', '2026-10-20 14:24:07', 'SALIDA', 'ROSTRO', 2, -0.2059243, -78.4950167, 26.68, 10.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 15:24:07'),
(420, 9, '2026-10-20', '2026-10-20 16:59:47', 'SALIDA', 'ROSTRO', 2, -0.2058909, -78.4949766, 15.91, 7.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 17:59:47'),
(421, 15, '2026-10-20', '2026-10-20 17:01:31', 'SALIDA', 'ROSTRO', 2, -0.2058982, -78.4949971, 111.00, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 18:01:31'),
(422, 14, '2026-10-20', '2026-10-20 17:01:40', 'SALIDA', 'ROSTRO', 2, -0.2058676, -78.4950032, 14.71, 4.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 18:01:40'),
(423, 11, '2026-10-20', '2026-10-20 19:02:19', 'SALIDA', 'ROSTRO', 2, -0.2058323, -78.4949957, 6.37, 1.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 20:02:19'),
(424, 12, '2026-10-20', '2026-10-20 19:02:31', 'SALIDA', 'ROSTRO', 2, -0.2060333, -78.4951013, 4.82, 25.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 20:02:31'),
(425, 4, '2026-10-20', '2026-10-20 19:02:44', 'SALIDA', 'ROSTRO', 2, -0.2058376, -78.4949614, 15.52, 5.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-20 20:02:44'),
(426, 15, '2026-10-21', '2026-10-21 06:19:53', 'ENTRADA', 'ROSTRO', 2, -0.2057891, -78.4951061, 97.00, 11.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 07:19:53'),
(427, 12, '2026-10-21', '2026-10-21 06:59:05', 'ENTRADA', 'ROSTRO', 2, -0.2059578, -78.4948847, 43.26, 19.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 07:59:05'),
(428, 11, '2026-10-21', '2026-10-21 06:59:13', 'ENTRADA', 'ROSTRO', 2, -0.2059631, -78.4955552, 8.82, 62.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 07:59:13'),
(429, 3, '2026-10-21', '2026-10-21 07:00:17', 'ENTRADA', 'ROSTRO', 2, -0.2058763, -78.4950264, 15.90, 6.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 08:00:17'),
(430, 4, '2026-10-21', '2026-10-21 07:13:06', 'ENTRADA', 'ROSTRO', 2, -0.2058402, -78.4949674, 15.48, 4.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 08:13:06'),
(431, 14, '2026-10-21', '2026-10-21 08:01:28', 'ENTRADA', 'ROSTRO', 2, -0.2059065, -78.4949569, 17.30, 10.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 09:01:28'),
(432, 9, '2026-10-21', '2026-10-21 11:13:25', 'ENTRADA', 'ROSTRO', 2, -0.2059178, -78.4949827, 20.53, 10.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 12:13:25'),
(433, 10, '2026-10-21', '2026-10-21 11:47:59', 'ENTRADA', 'ROSTRO', 2, -0.2058878, -78.4949890, 16.89, 7.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 12:47:59'),
(434, 13, '2026-10-21', '2026-10-21 11:55:20', 'ENTRADA', 'ROSTRO', 2, -0.2058564, -78.4951413, 28.59, 15.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 12:55:20'),
(435, 5, '2026-10-21', '2026-10-21 11:56:01', 'ENTRADA', 'ROSTRO', 2, -0.2058880, -78.4949989, 18.12, 6.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 12:56:01'),
(436, 7, '2026-10-21', '2026-10-21 11:59:32', 'ENTRADA', 'ROSTRO', 2, -0.2058615, -78.4950163, 17.06, 4.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 12:59:32'),
(437, 6, '2026-10-21', '2026-10-21 12:12:55', 'ENTRADA', 'ROSTRO', 2, -0.2062287, -78.4952952, 21.31, 55.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 13:12:55'),
(438, 14, '2026-10-21', '2026-10-21 13:31:28', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058665, -78.4949976, 19.13, 4.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 14:31:28'),
(439, 15, '2026-10-21', '2026-10-21 13:31:58', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2057679, -78.4950503, 91.00, 8.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 14:31:58'),
(440, 15, '2026-10-21', '2026-10-21 14:07:01', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058982, -78.4949971, 111.00, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 15:07:01'),
(441, 4, '2026-10-21', '2026-10-21 14:14:37', 'SALIDA', 'ROSTRO', 2, -0.2057785, -78.4948801, 5.43, 14.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 15:14:37'),
(442, 14, '2026-10-21', '2026-10-21 14:28:41', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058659, -78.4949974, 39.19, 4.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 15:28:41'),
(443, 15, '2026-10-21', '2026-10-21 17:02:35', 'SALIDA', 'ROSTRO', 2, -0.2058197, -78.4950147, 95.00, 1.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 18:02:35'),
(444, 14, '2026-10-21', '2026-10-21 17:03:10', 'SALIDA', 'ROSTRO', 2, -0.2058627, -78.4949991, 13.87, 4.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 18:03:10'),
(445, 13, '2026-10-21', '2026-10-21 19:01:54', 'SALIDA', 'ROSTRO', 2, -0.2058671, -78.4949029, 100.00, 12.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 20:01:54'),
(446, 9, '2026-10-21', '2026-10-21 19:01:57', 'SALIDA', 'ROSTRO', 2, -0.2059069, -78.4949875, 17.21, 9.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 20:01:57'),
(447, 7, '2026-10-21', '2026-10-21 19:02:06', 'SALIDA', 'ROSTRO', 2, -0.2058742, -78.4950058, 17.23, 5.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 20:02:06'),
(448, 10, '2026-10-21', '2026-10-21 19:02:16', 'SALIDA', 'ROSTRO', 2, -0.2058841, -78.4950082, 17.41, 6.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 20:02:16'),
(449, 5, '2026-10-21', '2026-10-21 19:02:35', 'SALIDA', 'ROSTRO', 2, -0.2058804, -78.4950106, 10.23, 6.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 20:02:35'),
(450, 6, '2026-10-21', '2026-10-21 19:02:37', 'SALIDA', 'ROSTRO', 2, -0.2059203, -78.4951961, 20.66, 23.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-21 20:02:37'),
(451, 15, '2026-10-22', '2026-10-22 06:17:49', 'ENTRADA', 'ROSTRO', 2, -0.2058428, -78.4950278, 95.00, 3.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 07:17:49'),
(452, 10, '2026-10-22', '2026-10-22 07:36:28', 'ENTRADA', 'ROSTRO', 2, -0.2058690, -78.4950188, 14.99, 4.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:36:28'),
(453, 7, '2026-10-22', '2026-10-22 07:47:33', 'ENTRADA', 'ROSTRO', 2, -0.2058695, -78.4950203, 15.08, 5.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:47:33'),
(454, 11, '2026-10-22', '2026-10-22 07:50:27', 'ENTRADA', 'ROSTRO', 2, -0.2065413, -78.4950969, 94.34, 80.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:50:27'),
(455, 13, '2026-10-22', '2026-10-22 07:51:02', 'ENTRADA', 'ROSTRO', 2, -0.2060348, -78.4950592, 3.48, 23.92, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:51:02'),
(456, 9, '2026-10-22', '2026-10-22 07:51:04', 'ENTRADA', 'ROSTRO', 2, -0.2058879, -78.4950160, 17.94, 6.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:51:04'),
(457, 5, '2026-10-22', '2026-10-22 07:53:00', 'ENTRADA', 'ROSTRO', 2, -0.2058682, -78.4950321, 15.96, 5.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:53:00'),
(458, 6, '2026-10-22', '2026-10-22 07:53:46', 'ENTRADA', 'ROSTRO', 2, -0.2064221, -78.4952511, 15.25, 71.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:53:46'),
(459, 4, '2026-10-22', '2026-10-22 07:54:45', 'ENTRADA', 'ROSTRO', 2, -0.2058322, -78.4948778, 13.27, 14.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 08:54:45'),
(460, 12, '2026-10-22', '2026-10-22 08:00:21', 'ENTRADA', 'ROSTRO', 2, -0.2058646, -78.4950953, 3.53, 10.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 09:00:21'),
(461, 3, '2026-10-22', '2026-10-22 08:05:56', 'ENTRADA', 'ROSTRO', 2, -0.2058322, -78.4952093, 26.48, 22.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 09:05:56'),
(462, 14, '2026-10-22', '2026-10-22 08:36:20', 'ENTRADA', 'ROSTRO', 2, -0.2058535, -78.4950107, 24.11, 3.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 09:36:20'),
(463, 3, '2026-10-20', '2026-10-20 12:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'Daño en la moto', '2026-10-22 12:41:53'),
(464, 6, '2026-10-22', '2026-10-22 12:21:39', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058625, -78.4949945, 14.93, 4.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 13:21:39'),
(465, 13, '2026-10-22', '2026-10-22 12:22:41', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058680, -78.4950133, 25.42, 4.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 13:22:41'),
(466, 7, '2026-10-22', '2026-10-22 12:22:49', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058700, -78.4950142, 17.22, 4.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 13:22:49'),
(467, 9, '2026-10-22', '2026-10-22 12:26:36', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058843, -78.4950317, 15.89, 7.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 13:26:36'),
(468, 15, '2026-10-22', '2026-10-22 13:06:37', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058594, -78.4950519, 102.00, 6.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:06:37'),
(469, 14, '2026-10-22', '2026-10-22 13:07:49', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058693, -78.4950004, 15.65, 4.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:07:49'),
(470, 7, '2026-10-22', '2026-10-22 13:14:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058551, -78.4950006, 15.31, 3.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:14:06'),
(471, 3, '2026-10-22', '2026-10-22 13:20:28', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058552, -78.4950199, 13.53, 3.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:20:28'),
(472, 12, '2026-10-22', '2026-10-22 13:20:38', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059190, -78.4952656, 8.36, 30.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:20:38'),
(473, 4, '2026-10-22', '2026-10-22 13:20:44', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058686, -78.4949942, 17.52, 4.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:20:44'),
(474, 6, '2026-10-22', '2026-10-22 13:22:09', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2063089, -78.4952623, 10.30, 60.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:22:09'),
(475, 15, '2026-10-22', '2026-10-22 13:22:43', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058619, -78.4950499, 99.00, 6.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:22:43'),
(476, 13, '2026-10-22', '2026-10-22 13:23:14', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058837, -78.4950476, 20.11, 7.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:23:14'),
(477, 11, '2026-10-22', '2026-10-22 13:23:20', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058654, -78.4950352, 15.69, 5.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:23:20'),
(478, 9, '2026-10-22', '2026-10-22 13:31:46', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058552, -78.4950058, 28.98, 3.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:31:46'),
(479, 14, '2026-10-22', '2026-10-22 13:31:58', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058653, -78.4950037, 15.58, 4.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 14:31:58'),
(480, 4, '2026-10-22', '2026-10-22 14:20:14', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058644, -78.4950110, 14.99, 4.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 15:20:14'),
(481, 11, '2026-10-22', '2026-10-22 14:21:22', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058586, -78.4950298, 13.71, 4.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 15:21:22'),
(482, 12, '2026-10-22', '2026-10-22 14:30:03', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058625, -78.4949728, 15.25, 5.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 15:30:03'),
(483, 12, '2026-10-22', '2026-10-22 17:02:03', 'SALIDA', 'ROSTRO', 2, -0.2058623, -78.4950273, 20.92, 4.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:02:03'),
(484, 4, '2026-10-22', '2026-10-22 17:02:07', 'SALIDA', 'ROSTRO', 2, -0.2058743, -78.4950274, 15.82, 5.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:02:07'),
(485, 5, '2026-10-22', '2026-10-22 17:02:20', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058932, -78.4949781, 18.87, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:02:20'),
(486, 9, '2026-10-22', '2026-10-22 17:02:36', 'SALIDA', 'ROSTRO', 2, -0.2058826, -78.4950165, 17.20, 6.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:02:36'),
(487, 7, '2026-10-22', '2026-10-22 17:02:54', 'SALIDA', 'ROSTRO', 2, -0.2058726, -78.4950045, 15.36, 5.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:02:54'),
(488, 11, '2026-10-22', '2026-10-22 17:03:02', 'SALIDA', 'ROSTRO', 2, -0.2055748, -78.4947126, 15.00, 42.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:03:02'),
(489, 15, '2026-10-22', '2026-10-22 17:03:09', 'SALIDA', 'ROSTRO', 2, -0.2058954, -78.4949931, 114.00, 7.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:03:09'),
(490, 13, '2026-10-22', '2026-10-22 17:03:24', 'SALIDA', 'ROSTRO', 2, -0.2058672, -78.4950763, 46.95, 9.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:03:24'),
(491, 6, '2026-10-22', '2026-10-22 17:03:49', 'SALIDA', 'ROSTRO', 2, -0.2058563, -78.4950561, 15.97, 6.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:03:49'),
(492, 14, '2026-10-22', '2026-10-22 17:05:44', 'SALIDA', 'ROSTRO', 2, -0.2058674, -78.4949947, 14.73, 4.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-22 18:05:44'),
(493, 15, '2026-10-23', '2026-10-23 05:53:48', 'ENTRADA', 'ROSTRO', 2, -0.2058982, -78.4949971, 111.00, 8.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 06:53:48'),
(494, 3, '2026-10-23', '2026-10-23 06:57:13', 'ENTRADA', 'ROSTRO', 2, -0.2058557, -78.4950247, 15.15, 3.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 07:57:13'),
(495, 7, '2026-10-23', '2026-10-23 06:58:28', 'ENTRADA', 'ROSTRO', 2, -0.2058881, -78.4951156, 28.53, 14.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 07:58:28'),
(496, 12, '2026-10-23', '2026-10-23 07:01:23', 'ENTRADA', 'ROSTRO', 2, -0.2058764, -78.4951449, 4.10, 16.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 08:01:23'),
(497, 11, '2026-10-23', '2026-10-23 07:01:31', 'ENTRADA', 'ROSTRO', 2, -0.2058889, -78.4951047, 4.20, 13.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 08:01:31'),
(498, 4, '2026-10-23', '2026-10-23 07:02:24', 'ENTRADA', 'ROSTRO', 2, -0.2058610, -78.4950957, 15.05, 10.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 08:02:24'),
(499, 14, '2026-10-23', '2026-10-23 07:58:07', 'ENTRADA', 'ROSTRO', 2, -0.2058653, -78.4950006, 15.32, 4.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 08:58:07'),
(500, 9, '2026-10-23', '2026-10-23 11:25:25', 'ENTRADA', 'ROSTRO', 2, -0.2059127, -78.4950867, 19.75, 13.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 12:25:25'),
(501, 10, '2026-10-22', '2026-10-22 17:00:00', 'SALIDA', 'ROSTRO', 2, -0.2058599, -78.4950381, 14.52, 5.17, 1, 1, 'VALIDA', 'Visita Marcimex', 17, '2026-10-23 16:32:40', NULL, '2026-10-23 12:40:38'),
(502, 8, '2026-10-23', '2026-10-23 11:41:30', 'ENTRADA', 'ROSTRO', 2, -0.2059132, -78.4952823, 100.00, 32.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 12:41:30'),
(503, 5, '2026-10-22', '2026-10-22 17:00:00', 'SALIDA', 'ROSTRO', 2, -0.2058764, -78.4949968, 14.47, 5.65, 1, 1, 'VALIDA', 'Visita Marcimex', 17, '2026-10-23 16:33:09', NULL, '2026-10-23 12:55:26'),
(504, 13, '2026-10-23', '2026-10-23 12:02:16', 'ENTRADA', 'ROSTRO', 2, -0.2058297, -78.4950104, 13.46, 0.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 13:02:16'),
(505, 6, '2026-10-23', '2026-10-23 12:05:36', 'ENTRADA', 'ROSTRO', 2, -0.2064509, -78.4953828, 27.23, 81.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 13:05:36'),
(506, 15, '2026-10-23', '2026-10-23 13:50:35', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2057394, -78.4949088, 92.00, 14.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 14:50:35'),
(507, 14, '2026-10-23', '2026-10-23 13:50:43', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058669, -78.4949867, 22.02, 4.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 14:50:43'),
(508, 3, '2026-10-23', '2026-10-23 14:02:17', 'SALIDA', 'ROSTRO', 2, -0.2058774, -78.4950129, 16.08, 5.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 15:02:17'),
(509, 7, '2026-10-23', '2026-10-23 14:02:58', 'SALIDA', 'ROSTRO', 2, -0.2058483, -78.4949913, 13.57, 2.92, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 15:02:58'),
(510, 12, '2026-10-23', '2026-10-23 14:03:20', 'SALIDA', 'ROSTRO', 2, -0.2060168, -78.4954894, 8.20, 57.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 15:03:20'),
(511, 11, '2026-10-23', '2026-10-23 14:03:32', 'SALIDA', 'ROSTRO', 2, -0.2057982, -78.4953354, 6.87, 36.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 15:03:32'),
(512, 4, '2026-10-23', '2026-10-23 14:04:29', 'SALIDA', 'ROSTRO', 2, -0.2058556, -78.4950009, 17.76, 3.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 15:04:29'),
(513, 15, '2026-10-23', '2026-10-23 14:18:31', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059205, -78.4949885, 128.00, 10.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 15:18:31'),
(514, 14, '2026-10-23', '2026-10-23 14:33:48', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058670, -78.4950073, 16.30, 4.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 15:33:48'),
(515, 9, '2026-10-23', '2026-10-23 19:00:22', 'SALIDA', 'ROSTRO', 2, -0.2058830, -78.4950055, 15.06, 6.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 20:00:22'),
(516, 13, '2026-10-23', '2026-10-23 19:00:59', 'SALIDA', 'ROSTRO', 2, -0.2058651, -78.4949875, 19.02, 4.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 20:00:59'),
(517, 6, '2026-10-23', '2026-10-23 19:02:13', 'SALIDA', 'ROSTRO', 2, -0.2058706, -78.4949708, 19.26, 6.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 20:02:13'),
(518, 8, '2026-10-23', '2026-10-23 19:03:03', 'SALIDA', 'ROSTRO', 2, -0.2058579, -78.4950103, 100.00, 3.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-23 20:03:03'),
(519, 10, '2026-10-24', '2026-10-24 07:40:45', 'ENTRADA', 'ROSTRO', 2, -0.2058433, -78.4953464, 31.02, 37.92, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 08:40:45'),
(520, 5, '2026-10-24', '2026-10-24 07:47:48', 'ENTRADA', 'ROSTRO', 2, -0.2058649, -78.4950234, 12.16, 4.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 08:47:48'),
(521, 8, '2026-10-24', '2026-10-24 07:50:52', 'ENTRADA', 'ROSTRO', 2, -0.2058671, -78.4950116, 8.21, 4.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 08:50:52'),
(522, 6, '2026-10-24', '2026-10-24 07:56:03', 'ENTRADA', 'ROSTRO', 2, -0.2058844, -78.4951512, 16.61, 17.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 08:56:03'),
(523, 7, '2026-10-24', '2026-10-24 07:58:03', 'ENTRADA', 'ROSTRO', 2, -0.2058687, -78.4951070, 14.38, 12.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 08:58:03'),
(524, 3, '2026-10-24', '2026-10-24 07:58:55', 'ENTRADA', 'ROSTRO', 2, -0.2058687, -78.4950661, 14.38, 8.19, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 08:58:55'),
(525, 13, '2026-10-24', '2026-10-24 08:00:02', 'ENTRADA', 'ROSTRO', 2, -0.2058863, -78.4950458, 13.59, 8.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 09:00:02'),
(526, 12, '2026-10-24', '2026-10-24 08:01:03', 'ENTRADA', 'ROSTRO', 2, -0.2058179, -78.4952353, 4.02, 25.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 09:01:03'),
(527, 11, '2026-10-24', '2026-10-24 08:01:12', 'ENTRADA', 'ROSTRO', 2, -0.2058101, -78.4951315, 4.10, 14.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 09:01:12'),
(528, 4, '2026-10-24', '2026-10-24 08:07:02', 'ENTRADA', 'ROSTRO', 2, -0.2063186, -78.4945676, 10.85, 73.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 09:07:02'),
(529, 13, '2026-10-24', '2026-10-24 12:01:11', 'SALIDA', 'ROSTRO', 2, -0.2058480, -78.4949712, 100.00, 4.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:01:11'),
(530, 8, '2026-10-24', '2026-10-24 12:01:24', 'SALIDA', 'ROSTRO', 2, -0.2058592, -78.4949945, 100.00, 3.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:01:24'),
(531, 12, '2026-10-24', '2026-10-24 12:01:39', 'SALIDA', 'ROSTRO', 2, -0.2058350, -78.4951112, 4.40, 11.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:01:39'),
(532, 4, '2026-10-24', '2026-10-24 12:01:47', 'SALIDA', 'ROSTRO', 2, -0.2058507, -78.4949920, 16.53, 3.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:01:47'),
(533, 11, '2026-10-24', '2026-10-24 12:01:52', 'SALIDA', 'ROSTRO', 2, -0.2058575, -78.4949900, 28.15, 3.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:01:52'),
(534, 3, '2026-10-24', '2026-10-24 12:02:29', 'SALIDA', 'ROSTRO', 2, -0.2058477, -78.4949351, 17.70, 8.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:02:29'),
(535, 10, '2026-10-24', '2026-10-24 12:03:14', 'SALIDA', 'ROSTRO', 2, -0.2059866, -78.4949171, 19.87, 20.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:03:14'),
(536, 5, '2026-10-24', '2026-10-24 12:03:18', 'SALIDA', 'ROSTRO', 2, -0.2058863, -78.4950127, 16.74, 6.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:03:18'),
(537, 6, '2026-10-24', '2026-10-24 12:03:51', 'SALIDA', 'ROSTRO', 2, -0.2058749, -78.4950749, 11.48, 9.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:03:51'),
(538, 7, '2026-10-24', '2026-10-24 12:04:36', 'SALIDA', 'ROSTRO', 2, -0.2058636, -78.4950410, 14.82, 5.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-24 13:04:36'),
(539, 15, '2026-10-26', '2026-10-26 06:54:24', 'ENTRADA', 'ROSTRO', 2, -0.2058665, -78.4950249, 102.00, 4.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 07:54:24'),
(540, 8, '2026-10-26', '2026-10-26 06:54:41', 'ENTRADA', 'ROSTRO', 2, -0.2058408, -78.4950713, 100.00, 7.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 07:54:41'),
(541, 5, '2026-10-26', '2026-10-26 06:55:22', 'ENTRADA', 'ROSTRO', 2, -0.2058646, -78.4950012, 15.32, 4.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 07:55:22'),
(542, 7, '2026-10-26', '2026-10-26 06:56:42', 'ENTRADA', 'ROSTRO', 2, -0.2058723, -78.4950058, 9.01, 5.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 07:56:42'),
(543, 13, '2026-10-26', '2026-10-26 07:00:47', 'ENTRADA', 'ROSTRO', 2, -0.2059028, -78.4951603, 25.63, 19.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 08:00:47'),
(544, 6, '2026-10-26', '2026-10-26 07:01:03', 'ENTRADA', 'ROSTRO', 2, -0.2064351, -78.4954557, 26.76, 84.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 08:01:03'),
(545, 10, '2026-10-26', '2026-10-26 07:01:03', 'ENTRADA', 'ROSTRO', 2, -0.2059029, -78.4951568, 19.40, 18.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 08:01:03'),
(546, 14, '2026-10-26', '2026-10-26 07:59:48', 'ENTRADA', 'ROSTRO', 2, -0.2060276, -78.4949061, 100.00, 24.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 08:59:48'),
(547, 4, '2026-10-26', '2026-10-26 11:38:47', 'ENTRADA', 'ROSTRO', 2, -0.2058643, -78.4949952, 14.91, 4.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 12:38:47'),
(548, 11, '2026-10-26', '2026-10-26 11:54:16', 'ENTRADA', 'ROSTRO', 2, -0.2058763, -78.4950120, 10.90, 5.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 12:54:16'),
(549, 12, '2026-10-26', '2026-10-26 11:55:18', 'ENTRADA', 'ROSTRO', 2, -0.2056506, -78.4954638, 6.61, 54.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 12:55:18'),
(550, 3, '2026-10-26', '2026-10-26 11:58:29', 'ENTRADA', 'ROSTRO', 2, -0.2058772, -78.4950210, 17.65, 5.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 12:58:29'),
(551, 14, '2026-10-26', '2026-10-26 12:31:54', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058770, -78.4950498, 38.08, 7.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 13:31:54'),
(552, 15, '2026-10-26', '2026-10-26 12:32:27', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058478, -78.4949918, 94.00, 2.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 13:32:27'),
(553, 15, '2026-10-26', '2026-10-26 13:20:39', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058650, -78.4950079, 93.00, 4.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 14:20:39'),
(554, 14, '2026-10-26', '2026-10-26 13:27:55', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2057246, -78.4951969, 59.55, 24.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 14:27:55'),
(555, 8, '2026-10-26', '2026-10-26 14:03:20', 'SALIDA', 'ROSTRO', 2, -0.2058651, -78.4950243, 100.00, 4.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 15:03:20'),
(556, 5, '2026-10-26', '2026-10-26 14:03:55', 'SALIDA', 'ROSTRO', 2, -0.2058722, -78.4950295, 17.66, 5.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 15:03:55'),
(557, 13, '2026-10-26', '2026-10-26 14:05:12', 'SALIDA', 'ROSTRO', 2, -0.2058621, -78.4949913, 17.39, 4.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 15:05:12'),
(558, 6, '2026-10-26', '2026-10-26 14:05:52', 'SALIDA', 'ROSTRO', 2, -0.2058770, -78.4950509, 15.08, 7.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 15:05:52'),
(559, 10, '2026-10-26', '2026-10-26 14:08:13', 'SALIDA', 'ROSTRO', 2, -0.2058792, -78.4950052, 16.21, 5.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 15:08:13'),
(560, 7, '2026-10-26', '2026-10-26 14:12:13', 'SALIDA', 'ROSTRO', 2, -0.2058800, -78.4950171, 16.24, 6.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 15:12:13'),
(561, 15, '2026-10-26', '2026-10-26 17:00:22', 'SALIDA', 'ROSTRO', 2, -0.2058517, -78.4949951, 94.00, 3.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 18:00:22'),
(562, 14, '2026-10-26', '2026-10-26 17:01:05', 'SALIDA', 'ROSTRO', 2, -0.2058717, -78.4949952, 14.29, 5.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 18:01:05'),
(563, 3, '2026-10-26', '2026-10-26 19:01:29', 'SALIDA', 'ROSTRO', 2, -0.2059381, -78.4951882, 7.23, 23.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 20:01:29'),
(564, 4, '2026-10-26', '2026-10-26 19:03:54', 'SALIDA', 'ROSTRO', 2, -0.2058685, -78.4949511, 16.80, 7.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 20:03:54'),
(565, 11, '2026-10-26', '2026-10-26 19:04:02', 'SALIDA', 'ROSTRO', 2, -0.2058719, -78.4949534, 29.76, 7.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 20:04:02'),
(566, 12, '2026-10-26', '2026-10-26 19:04:08', 'SALIDA', 'ROSTRO', 2, -0.2058686, -78.4949861, 13.80, 5.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-26 20:04:08'),
(567, 11, '2026-10-27', '2026-10-27 06:54:50', 'ENTRADA', 'ROSTRO', 2, -0.2058887, -78.4949962, 16.81, 7.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 07:54:50'),
(568, 15, '2026-10-27', '2026-10-27 06:54:53', 'ENTRADA', 'ROSTRO', 2, -0.2058329, -78.4949994, 94.00, 1.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 07:54:53'),
(569, 12, '2026-10-27', '2026-10-27 06:55:00', 'ENTRADA', 'ROSTRO', 2, -0.2058991, -78.4951414, 11.39, 17.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 07:55:00'),
(570, 14, '2026-10-27', '2026-10-27 08:18:31', 'ENTRADA', 'ROSTRO', 2, -0.2058642, -78.4950487, 28.95, 6.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 09:18:31'),
(571, 3, '2026-10-27', '2026-10-27 08:33:35', 'ENTRADA', 'ROSTRO', 2, -0.2058630, -78.4950184, 16.20, 4.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 09:33:35'),
(572, 8, '2026-10-27', '2026-10-27 11:25:48', 'ENTRADA', 'ROSTRO', 2, -0.2058563, -78.4949852, 16.92, 4.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 12:25:48'),
(573, 9, '2026-10-27', '2026-10-27 11:39:13', 'ENTRADA', 'ROSTRO', 2, -0.2059686, -78.4949326, 44.68, 17.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 12:39:13'),
(574, 5, '2026-10-27', '2026-10-27 11:46:43', 'ENTRADA', 'ROSTRO', 2, -0.2058735, -78.4950120, 13.52, 5.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 12:46:43'),
(575, 10, '2026-10-27', '2026-10-27 11:48:07', 'ENTRADA', 'ROSTRO', 2, -0.2058100, -78.4952104, 23.00, 22.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 12:48:07'),
(576, 13, '2026-10-27', '2026-10-27 11:55:41', 'ENTRADA', 'ROSTRO', 2, -0.2059265, -78.4952798, 37.91, 32.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 12:55:41'),
(577, 6, '2026-10-27', '2026-10-27 11:56:23', 'ENTRADA', 'ROSTRO', 2, -0.2064265, -78.4952953, 11.26, 74.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 12:56:23'),
(578, 7, '2026-10-27', '2026-10-27 11:57:07', 'ENTRADA', 'ROSTRO', 2, -0.2059605, -78.4950284, 38.26, 15.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 12:57:07'),
(579, 14, '2026-10-27', '2026-10-27 12:43:10', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058773, -78.4950341, 18.71, 6.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 13:43:10'),
(580, 15, '2026-10-27', '2026-10-27 12:43:37', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058357, -78.4949888, 94.00, 2.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 13:43:37'),
(581, 14, '2026-10-27', '2026-10-27 13:18:28', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059078, -78.4949483, 16.15, 11.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 14:18:28'),
(582, 15, '2026-10-27', '2026-10-27 13:34:40', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058565, -78.4949883, 93.00, 3.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 14:34:40'),
(583, 11, '2026-10-27', '2026-10-27 14:04:51', 'SALIDA', 'ROSTRO', 2, -0.2058699, -78.4949983, 11.99, 4.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 15:04:51'),
(584, 12, '2026-10-27', '2026-10-27 14:05:00', 'SALIDA', 'ROSTRO', 2, -0.2058702, -78.4950059, 11.01, 4.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 15:05:00'),
(585, 3, '2026-10-27', '2026-10-27 14:30:18', 'SALIDA', 'ROSTRO', 2, -0.2058699, -78.4950236, 17.07, 5.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 15:30:18'),
(586, 14, '2026-10-27', '2026-10-27 17:18:14', 'SALIDA', 'ROSTRO', 2, -0.2058637, -78.4950313, 14.31, 5.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 18:18:14'),
(587, 15, '2026-10-27', '2026-10-27 17:18:30', 'SALIDA', 'ROSTRO', 2, -0.2058724, -78.4950266, 15.33, 5.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 18:18:30'),
(588, 5, '2026-10-27', '2026-10-27 19:00:49', 'SALIDA', 'ROSTRO', 2, -0.2058680, -78.4950213, 15.53, 4.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 20:00:49'),
(589, 8, '2026-10-27', '2026-10-27 19:01:12', 'SALIDA', 'ROSTRO', 2, -0.2058374, -78.4949586, 40.06, 5.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 20:01:12'),
(590, 6, '2026-10-27', '2026-10-27 19:01:24', 'SALIDA', 'ROSTRO', 2, -0.2058533, -78.4949793, 15.70, 4.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 20:01:24'),
(591, 7, '2026-10-27', '2026-10-27 19:01:26', 'SALIDA', 'ROSTRO', 2, -0.2058686, -78.4950076, 14.61, 4.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 20:01:26'),
(592, 10, '2026-10-27', '2026-10-27 19:01:34', 'SALIDA', 'ROSTRO', 2, -0.2058648, -78.4949982, 17.12, 4.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 20:01:34'),
(593, 13, '2026-10-27', '2026-10-27 19:02:19', 'SALIDA', 'ROSTRO', 2, -0.2059229, -78.4949629, 20.22, 11.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 20:02:19'),
(594, 9, '2026-10-27', '2026-10-27 19:02:35', 'SALIDA', 'ROSTRO', 2, -0.2059788, -78.4948743, 15.08, 22.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-27 20:02:35'),
(595, 15, '2026-10-28', '2026-10-28 06:20:27', 'ENTRADA', 'ROSTRO', 2, -0.2058291, -78.4949531, 92.00, 5.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 07:20:27'),
(596, 9, '2026-10-28', '2026-10-28 06:48:00', 'ENTRADA', 'ROSTRO', 2, -0.2058646, -78.4950334, 19.94, 5.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 07:48:00'),
(597, 8, '2026-10-28', '2026-10-28 06:48:24', 'ENTRADA', 'ROSTRO', 2, -0.2058607, -78.4949589, 17.69, 6.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 07:48:24'),
(598, 13, '2026-10-28', '2026-10-28 06:55:05', 'ENTRADA', 'ROSTRO', 2, -0.2058961, -78.4950054, 25.90, 7.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 07:55:05');
INSERT INTO `rrhh_marcaciones` (`id`, `usuario_id`, `fecha`, `fecha_hora`, `tipo`, `origen`, `ubicacion_id`, `latitud`, `longitud`, `precision_metros`, `distancia_oficina_metros`, `dentro_geocerca`, `biometria_verificada`, `estado`, `motivo_ajuste`, `editado_por_usuario_id`, `fecha_ajuste`, `observacion`, `creado_en`) VALUES
(599, 10, '2026-10-28', '2026-10-28 06:55:33', 'ENTRADA', 'ROSTRO', 2, -0.2058880, -78.4950654, 38.58, 9.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 07:55:33'),
(600, 7, '2026-10-28', '2026-10-28 07:00:35', 'ENTRADA', 'ROSTRO', 2, -0.2059126, -78.4951842, 16.68, 22.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 08:00:35'),
(601, 6, '2026-10-28', '2026-10-28 07:02:37', 'ENTRADA', 'ROSTRO', 2, -0.2064306, -78.4953593, 29.33, 77.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 08:02:37'),
(602, 5, '2026-10-28', '2026-10-28 07:03:43', 'ENTRADA', 'ROSTRO', 2, -0.2058609, -78.4950925, 17.71, 10.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 08:03:43'),
(603, 14, '2026-10-28', '2026-10-28 07:58:24', 'ENTRADA', 'ROSTRO', 2, -0.2059884, -78.4948670, 20.00, 23.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 08:58:24'),
(604, 4, '2026-10-28', '2026-10-28 11:53:53', 'ENTRADA', 'ROSTRO', 2, -0.2058546, -78.4949647, 18.26, 5.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 12:53:53'),
(605, 12, '2026-10-28', '2026-10-28 11:57:19', 'ENTRADA', 'ROSTRO', 2, -0.2058282, -78.4950702, 19.73, 7.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 12:57:19'),
(606, 3, '2026-10-28', '2026-10-28 11:58:36', 'ENTRADA', 'ROSTRO', 2, -0.2058813, -78.4950749, 13.39, 9.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 12:58:36'),
(607, 11, '2026-10-28', '2026-10-28 11:59:13', 'ENTRADA', 'ROSTRO', 2, -0.2058738, -78.4950256, 14.74, 5.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 12:59:13'),
(608, 14, '2026-10-28', '2026-10-28 12:45:06', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058104, -78.4951032, 56.21, 10.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 13:45:06'),
(609, 15, '2026-10-28', '2026-10-28 12:45:09', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058330, -78.4949707, 95.00, 3.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 13:45:09'),
(610, 15, '2026-10-28', '2026-10-28 13:37:44', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058146, -78.4949527, 92.00, 6.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 14:37:44'),
(611, 14, '2026-10-28', '2026-10-28 13:43:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058806, -78.4950571, 36.26, 8.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 14:43:37'),
(612, 8, '2026-10-28', '2026-10-28 14:01:37', 'SALIDA', 'ROSTRO', 2, -0.2058778, -78.4950256, 18.76, 6.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 15:01:37'),
(613, 10, '2026-10-28', '2026-10-28 14:02:08', 'SALIDA', 'ROSTRO', 2, -0.2058692, -78.4950305, 15.68, 5.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 15:02:08'),
(614, 13, '2026-10-28', '2026-10-28 14:04:25', 'SALIDA', 'ROSTRO', 2, -0.2058808, -78.4950265, 23.59, 6.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 15:04:25'),
(615, 5, '2026-10-28', '2026-10-28 14:04:45', 'SALIDA', 'ROSTRO', 2, -0.2059202, -78.4949619, 25.66, 11.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 15:04:45'),
(616, 6, '2026-10-28', '2026-10-28 14:06:58', 'SALIDA', 'ROSTRO', 2, -0.2058745, -78.4950108, 17.26, 5.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 15:06:58'),
(617, 7, '2026-10-28', '2026-10-28 14:14:07', 'SALIDA', 'ROSTRO', 2, -0.2058652, -78.4950595, 30.35, 7.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 15:14:07'),
(618, 9, '2026-10-28', '2026-10-28 16:23:53', 'SALIDA', 'ROSTRO', 2, -0.2059123, -78.4949571, 22.48, 10.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 17:23:53'),
(619, 14, '2026-10-28', '2026-10-28 17:01:12', 'SALIDA', 'ROSTRO', 2, -0.2058630, -78.4950053, 16.96, 4.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 18:01:12'),
(620, 15, '2026-10-28', '2026-10-28 17:02:05', 'SALIDA', 'ROSTRO', 2, -0.2058552, -78.4949915, 94.00, 3.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 18:02:05'),
(621, 4, '2026-10-28', '2026-10-28 19:01:39', 'SALIDA', 'ROSTRO', 2, -0.2058804, -78.4950171, 16.23, 6.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 20:01:39'),
(622, 11, '2026-10-28', '2026-10-28 19:01:44', 'SALIDA', 'ROSTRO', 2, -0.2058803, -78.4950089, 16.42, 6.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 20:01:44'),
(623, 3, '2026-10-28', '2026-10-28 19:01:49', 'SALIDA', 'ROSTRO', 2, -0.2058803, -78.4950089, 16.42, 6.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 20:01:49'),
(624, 12, '2026-10-28', '2026-10-28 19:01:54', 'SALIDA', 'ROSTRO', 2, -0.2058710, -78.4950111, 16.43, 4.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-28 20:01:54'),
(625, 15, '2026-10-29', '2026-10-29 06:25:34', 'ENTRADA', 'ROSTRO', 2, -0.2058403, -78.4949889, 94.00, 2.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 07:25:34'),
(626, 12, '2026-10-29', '2026-10-29 06:59:05', 'ENTRADA', 'ROSTRO', 2, -0.2058575, -78.4949827, 13.93, 4.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 07:59:05'),
(627, 11, '2026-10-29', '2026-10-29 06:59:57', 'ENTRADA', 'ROSTRO', 2, -0.2059291, -78.4951251, 6.60, 17.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 07:59:57'),
(628, 3, '2026-10-29', '2026-10-29 07:00:10', 'ENTRADA', 'ROSTRO', 2, -0.2058809, -78.4950225, 18.29, 6.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 08:00:10'),
(629, 4, '2026-10-29', '2026-10-29 07:15:29', 'ENTRADA', 'ROSTRO', 2, -0.2066888, -78.4952527, 12.43, 99.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 08:15:29'),
(630, 14, '2026-10-29', '2026-10-29 08:16:13', 'ENTRADA', 'ROSTRO', 2, -0.2058823, -78.4951800, 16.77, 20.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 09:16:13'),
(631, 10, '2026-10-29', '2026-10-29 11:26:27', 'ENTRADA', 'ROSTRO', 2, -0.2058721, -78.4950285, 15.55, 5.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 12:26:27'),
(632, 5, '2026-10-29', '2026-10-29 11:27:37', 'ENTRADA', 'ROSTRO', 2, -0.2058712, -78.4950142, 16.44, 5.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 12:27:37'),
(633, 8, '2026-10-29', '2026-10-29 11:47:59', 'ENTRADA', 'ROSTRO', 2, -0.2058783, -78.4950253, 16.33, 6.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 12:47:59'),
(634, 6, '2026-10-29', '2026-10-29 11:54:48', 'ENTRADA', 'ROSTRO', 2, -0.2058729, -78.4950906, 14.58, 10.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 12:54:48'),
(635, 9, '2026-10-29', '2026-10-29 11:58:13', 'ENTRADA', 'ROSTRO', 2, -0.2058992, -78.4949994, 9.76, 8.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 12:58:13'),
(636, 13, '2026-10-29', '2026-10-29 11:59:31', 'ENTRADA', 'ROSTRO', 2, -0.2066800, -78.4947421, 82.50, 99.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 12:59:31'),
(637, 7, '2026-10-29', '2026-10-29 12:03:54', 'ENTRADA', 'ROSTRO', 2, -0.2058645, -78.4950209, 15.63, 4.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 13:03:54'),
(638, 15, '2026-10-29', '2026-10-29 12:37:16', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058332, -78.4949636, 98.00, 4.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 13:37:16'),
(639, 14, '2026-10-29', '2026-10-29 12:37:51', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058578, -78.4949977, 14.76, 3.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 13:37:51'),
(640, 14, '2026-10-29', '2026-10-29 13:20:08', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059172, -78.4949774, 19.52, 10.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 14:20:08'),
(641, 15, '2026-10-29', '2026-10-29 13:23:27', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058371, -78.4949654, 95.00, 4.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 14:23:27'),
(642, 12, '2026-10-29', '2026-10-29 14:01:03', 'SALIDA', 'ROSTRO', 2, -0.2058656, -78.4950163, 19.91, 4.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 15:01:03'),
(643, 3, '2026-10-29', '2026-10-29 14:01:11', 'SALIDA', 'ROSTRO', 2, -0.2058736, -78.4950322, 14.58, 6.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 15:01:11'),
(644, 4, '2026-10-29', '2026-10-29 14:30:54', 'SALIDA', 'ROSTRO', 2, -0.2058576, -78.4950085, 11.18, 3.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 15:30:54'),
(645, 11, '2026-10-29', '2026-10-29 14:33:36', 'SALIDA', 'ROSTRO', 2, -0.2058767, -78.4950195, 16.01, 5.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 15:33:36'),
(646, 15, '2026-10-29', '2026-10-29 17:02:29', 'SALIDA', 'ROSTRO', 2, -0.2058569, -78.4949875, 94.00, 3.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 18:02:29'),
(647, 14, '2026-10-29', '2026-10-29 17:04:32', 'SALIDA', 'ROSTRO', 2, -0.2058777, -78.4950304, 15.63, 6.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 18:04:32'),
(648, 5, '2026-10-29', '2026-10-29 19:00:44', 'SALIDA', 'ROSTRO', 2, -0.2058672, -78.4949997, 16.23, 4.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 20:00:44'),
(649, 8, '2026-10-29', '2026-10-29 19:01:03', 'SALIDA', 'ROSTRO', 2, -0.2058591, -78.4950096, 17.02, 3.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 20:01:03'),
(650, 10, '2026-10-29', '2026-10-29 19:01:19', 'SALIDA', 'ROSTRO', 2, -0.2058869, -78.4950225, 17.13, 6.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 20:01:19'),
(651, 13, '2026-10-29', '2026-10-29 19:01:20', 'SALIDA', 'ROSTRO', 2, -0.2058621, -78.4950060, 7.21, 3.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 20:01:20'),
(652, 7, '2026-10-29', '2026-10-29 19:01:23', 'SALIDA', 'ROSTRO', 2, -0.2058613, -78.4950181, 17.91, 4.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 20:01:23'),
(653, 9, '2026-10-29', '2026-10-29 19:02:17', 'SALIDA', 'ROSTRO', 2, -0.2058665, -78.4950209, 10.19, 4.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 20:02:17'),
(654, 6, '2026-10-29', '2026-10-29 19:02:56', 'SALIDA', 'ROSTRO', 2, -0.2058727, -78.4950248, 15.56, 5.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-29 20:02:56'),
(655, 15, '2026-10-30', '2026-10-30 05:12:53', 'ENTRADA', 'ROSTRO', 2, -0.2057922, -78.4949791, 85.00, 4.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 06:12:53'),
(656, 8, '2026-10-30', '2026-10-30 06:44:52', 'ENTRADA', 'ROSTRO', 2, -0.2058627, -78.4950105, 15.29, 4.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 07:44:52'),
(657, 9, '2026-10-30', '2026-10-30 06:45:04', 'ENTRADA', 'ROSTRO', 2, -0.2058645, -78.4950119, 14.74, 4.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 07:45:04'),
(658, 10, '2026-10-30', '2026-10-30 06:56:32', 'ENTRADA', 'ROSTRO', 2, -0.2058831, -78.4950258, 16.77, 6.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 07:56:32'),
(659, 13, '2026-10-30', '2026-10-30 06:57:27', 'ENTRADA', 'ROSTRO', 2, -0.2058614, -78.4949794, 100.00, 4.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 07:57:27'),
(660, 5, '2026-10-30', '2026-10-30 07:00:11', 'ENTRADA', 'ROSTRO', 2, -0.2058268, -78.4950657, 20.41, 6.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 08:00:11'),
(661, 6, '2026-10-30', '2026-10-30 07:04:06', 'ENTRADA', 'ROSTRO', 2, -0.2059068, -78.4951785, 16.97, 21.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 08:04:06'),
(662, 7, '2026-10-30', '2026-10-30 07:04:52', 'ENTRADA', 'ROSTRO', 2, -0.2059381, -78.4949212, 23.65, 15.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 08:04:52'),
(663, 14, '2026-10-30', '2026-10-30 07:45:12', 'ENTRADA', 'ROSTRO', 2, -0.2058681, -78.4951926, 32.08, 21.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 08:45:12'),
(664, 11, '2026-10-30', '2026-10-30 09:51:49', 'ENTRADA', 'ROSTRO', 2, -0.2059110, -78.4949456, 16.83, 11.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 10:51:49'),
(665, 3, '2026-10-30', '2026-10-30 11:15:22', 'ENTRADA', 'ROSTRO', 2, -0.2058834, -78.4950219, 15.89, 6.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 12:15:22'),
(666, 4, '2026-10-30', '2026-10-30 11:55:34', 'ENTRADA', 'ROSTRO', 2, -0.2058704, -78.4949986, 16.36, 4.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 12:55:34'),
(667, 12, '2026-10-30', '2026-10-30 12:00:17', 'ENTRADA', 'ROSTRO', 2, -0.2058741, -78.4950264, 17.49, 5.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 13:00:17'),
(668, 13, '2026-10-30', '2026-10-30 14:03:56', 'SALIDA', 'ROSTRO', 2, -0.2058279, -78.4949807, 17.20, 2.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 15:03:56'),
(669, 15, '2026-10-30', '2026-10-30 14:06:24', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058548, -78.4949900, 94.00, 3.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 15:06:24'),
(670, 14, '2026-10-30', '2026-10-30 14:09:03', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058941, -78.4949933, 18.40, 7.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 15:09:03'),
(671, 15, '2026-10-30', '2026-10-30 14:26:31', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058548, -78.4949900, 94.00, 3.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 15:26:31'),
(672, 14, '2026-10-30', '2026-10-30 14:33:34', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058756, -78.4950223, 16.13, 5.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 15:33:34'),
(673, 15, '2026-10-30', '2026-10-30 15:00:20', 'SALIDA', 'ROSTRO', 2, -0.2058722, -78.4950156, 99.00, 5.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 16:00:20'),
(674, 8, '2026-10-30', '2026-10-30 15:01:05', 'SALIDA', 'ROSTRO', 2, -0.2058757, -78.4950143, 14.72, 5.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 16:01:05'),
(675, 10, '2026-10-30', '2026-10-30 15:01:22', 'SALIDA', 'ROSTRO', 2, -0.2058836, -78.4949976, 16.86, 6.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 16:01:22'),
(676, 6, '2026-10-30', '2026-10-30 15:05:07', 'SALIDA', 'ROSTRO', 2, -0.2058624, -78.4951035, 14.91, 11.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 16:05:07'),
(677, 7, '2026-10-30', '2026-10-30 15:39:40', 'SALIDA', 'ROSTRO', 2, -0.2058629, -78.4950172, 21.47, 4.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 16:39:40'),
(678, 14, '2026-10-30', '2026-10-30 17:03:02', 'SALIDA', 'ROSTRO', 2, -0.2058633, -78.4950414, 17.69, 5.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 18:03:02'),
(679, 3, '2026-10-30', '2026-10-30 19:01:29', 'SALIDA', 'ROSTRO', 2, -0.2058720, -78.4950308, 15.94, 5.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 20:01:29'),
(680, 11, '2026-10-30', '2026-10-30 19:01:37', 'SALIDA', 'ROSTRO', 2, -0.2058762, -78.4950392, 13.82, 6.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 20:01:37'),
(681, 12, '2026-10-30', '2026-10-30 19:01:48', 'SALIDA', 'ROSTRO', 2, -0.2058733, -78.4950294, 16.63, 5.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 20:01:48'),
(682, 4, '2026-10-30', '2026-10-30 19:01:48', 'SALIDA', 'ROSTRO', 2, -0.2058632, -78.4950245, 15.14, 4.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-30 20:01:48'),
(683, 5, '2026-10-31', '2026-10-31 07:45:40', 'ENTRADA', 'ROSTRO', 2, -0.2058569, -78.4950220, 17.59, 3.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 08:45:40'),
(684, 10, '2026-10-31', '2026-10-31 07:47:09', 'ENTRADA', 'ROSTRO', 2, -0.2058269, -78.4951374, 13.99, 14.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 08:47:09'),
(685, 8, '2026-10-31', '2026-10-31 07:48:45', 'ENTRADA', 'ROSTRO', 2, -0.2058565, -78.4950089, 18.75, 3.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 08:48:45'),
(686, 9, '2026-10-31', '2026-10-31 07:49:00', 'ENTRADA', 'ROSTRO', 2, -0.2058659, -78.4950138, 17.06, 4.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 08:49:00'),
(687, 4, '2026-10-31', '2026-10-31 07:55:34', 'ENTRADA', 'ROSTRO', 2, -0.2064472, -78.4944113, 7.36, 95.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 08:55:34'),
(688, 13, '2026-10-31', '2026-10-31 07:56:14', 'ENTRADA', 'ROSTRO', 2, -0.2058871, -78.4949279, 27.62, 10.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 08:56:14'),
(689, 7, '2026-10-31', '2026-10-31 07:57:26', 'ENTRADA', 'ROSTRO', 2, -0.2058531, -78.4950918, 12.44, 10.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 08:57:26'),
(690, 6, '2026-10-31', '2026-10-31 08:00:36', 'ENTRADA', 'ROSTRO', 2, -0.2064135, -78.4954884, 19.44, 84.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 09:00:36'),
(691, 12, '2026-10-31', '2026-10-31 08:00:43', 'ENTRADA', 'ROSTRO', 2, -0.2058362, -78.4949898, 11.59, 2.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 09:00:43'),
(692, 11, '2026-10-31', '2026-10-31 08:00:44', 'ENTRADA', 'ROSTRO', 2, -0.2058710, -78.4949952, 20.58, 5.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 09:00:44'),
(693, 6, '2026-10-31', '2026-10-31 13:22:01', 'SALIDA', 'ROSTRO', 2, -0.2058669, -78.4949830, 18.05, 5.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-31 14:22:01'),
(694, 4, '2026-11-04', '2026-11-04 08:01:13', 'ENTRADA', 'ROSTRO', 2, -0.2058728, -78.4949601, 20.13, 7.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 08:01:13'),
(695, 3, '2026-11-04', '2026-11-04 08:01:16', 'ENTRADA', 'ROSTRO', 2, -0.2058892, -78.4949734, 19.41, 7.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 08:01:16'),
(696, 11, '2026-11-04', '2026-11-04 08:01:26', 'ENTRADA', 'ROSTRO', 2, -0.2058892, -78.4949734, 19.41, 7.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 08:01:26'),
(697, 15, '2026-11-04', '2026-11-04 08:01:29', 'ENTRADA', 'ROSTRO', 2, -0.2058599, -78.4949670, 99.00, 5.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 08:01:29'),
(698, 12, '2026-11-04', '2026-11-04 08:01:35', 'ENTRADA', 'ROSTRO', 2, -0.2058636, -78.4949949, 21.53, 4.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 08:01:35'),
(699, 14, '2026-11-04', '2026-11-04 08:02:11', 'ENTRADA', 'ROSTRO', 2, -0.2058406, -78.4950410, 37.84, 4.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 08:02:11'),
(700, 9, '2026-11-04', '2026-11-04 08:07:29', 'ENTRADA', 'ROSTRO', 2, -0.2058926, -78.4949539, 18.78, 9.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 08:07:29'),
(701, 11, '2026-11-04', '2026-11-04 12:32:45', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058615, -78.4949370, 18.72, 8.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 12:32:45'),
(702, 12, '2026-11-04', '2026-11-04 12:32:58', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058576, -78.4950227, 17.01, 3.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 12:32:58'),
(703, 14, '2026-11-04', '2026-11-04 12:42:11', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058536, -78.4949197, 15.77, 10.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 12:42:11'),
(704, 15, '2026-11-04', '2026-11-04 12:44:12', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059737, -78.4949063, 33.97, 19.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 12:44:12'),
(705, 15, '2026-11-04', '2026-11-04 13:05:35', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058455, -78.4949748, 94.00, 4.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 13:05:35'),
(706, 14, '2026-11-04', '2026-11-04 13:31:58', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058740, -78.4950173, 48.64, 5.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 13:31:58'),
(707, 3, '2026-11-04', '2026-11-04 13:34:00', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058862, -78.4949549, 22.17, 8.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 13:34:00'),
(708, 4, '2026-11-04', '2026-11-04 13:34:06', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058733, -78.4949579, 24.09, 7.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 13:34:06'),
(709, 3, '2026-11-04', '2026-11-04 14:59:56', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058718, -78.4949255, 19.24, 10.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 14:59:56'),
(710, 15, '2026-11-04', '2026-11-04 17:04:10', 'SALIDA', 'ROSTRO', 2, -0.2058563, -78.4949753, 94.00, 4.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 17:04:10'),
(711, 4, '2026-11-04', '2026-11-04 17:07:12', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059263, -78.4949151, 23.88, 15.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 17:07:12'),
(712, 3, '2026-11-04', '2026-11-04 17:07:51', 'SALIDA', 'ROSTRO', 2, -0.2058717, -78.4949080, 21.31, 11.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 17:07:51'),
(713, 14, '2026-11-04', '2026-11-04 17:08:00', 'SALIDA', 'ROSTRO', 2, -0.2058674, -78.4949355, 23.73, 9.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-04 17:08:00'),
(714, 15, '2026-11-05', '2026-11-05 06:34:05', 'ENTRADA', 'ROSTRO', 2, -0.2059421, -78.4949412, 16.91, 14.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 06:34:05'),
(715, 3, '2026-11-05', '2026-11-05 07:49:11', 'ENTRADA', 'ROSTRO', 2, -0.2058934, -78.4949445, 13.79, 10.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 07:49:11'),
(716, 11, '2026-11-05', '2026-11-05 07:49:18', 'ENTRADA', 'ROSTRO', 2, -0.2058934, -78.4949445, 13.79, 10.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 07:49:18'),
(717, 12, '2026-11-05', '2026-11-05 07:49:23', 'ENTRADA', 'ROSTRO', 2, -0.2059083, -78.4949746, 14.66, 9.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 07:49:23'),
(718, 14, '2026-11-05', '2026-11-05 07:49:36', 'ENTRADA', 'ROSTRO', 2, -0.2059964, -78.4951454, 100.00, 24.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 07:49:36'),
(719, 4, '2026-11-05', '2026-11-05 07:49:43', 'ENTRADA', 'ROSTRO', 2, -0.2063613, -78.4952675, 15.79, 66.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 07:49:43'),
(720, 9, '2026-11-05', '2026-11-05 07:49:45', 'ENTRADA', 'ROSTRO', 2, -0.2059234, -78.4949670, 16.39, 11.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 07:49:45'),
(721, 9, '2026-11-05', '2026-11-05 12:31:13', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059242, -78.4949525, 13.78, 12.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 12:31:13'),
(722, 12, '2026-11-05', '2026-11-05 12:31:44', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059341, -78.4949609, 19.26, 12.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 12:31:44'),
(723, 15, '2026-11-05', '2026-11-05 12:31:45', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058552, -78.4949915, 94.00, 3.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 12:31:45'),
(724, 14, '2026-11-05', '2026-11-05 12:34:25', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059068, -78.4949651, 14.91, 10.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 12:34:25'),
(725, 15, '2026-11-05', '2026-11-05 13:04:43', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058758, -78.4950080, 96.00, 5.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 13:04:43'),
(726, 12, '2026-11-05', '2026-11-05 13:29:31', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058944, -78.4951049, 7.40, 13.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 13:29:31'),
(727, 14, '2026-11-05', '2026-11-05 13:30:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059143, -78.4949921, 15.90, 9.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 13:30:06'),
(728, 9, '2026-11-05', '2026-11-05 13:31:09', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058723, -78.4949607, 13.97, 7.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 13:31:09'),
(729, 3, '2026-11-05', '2026-11-05 13:33:35', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059466, -78.4948602, 31.63, 20.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 13:33:35'),
(730, 4, '2026-11-05', '2026-11-05 13:33:37', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059004, -78.4949080, 15.50, 13.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 13:33:37'),
(731, 4, '2026-11-05', '2026-11-05 14:27:30', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059292, -78.4948864, 16.66, 17.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 14:27:30'),
(732, 3, '2026-11-05', '2026-11-05 14:30:21', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059453, -78.4948953, 18.98, 18.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 14:30:21'),
(733, 14, '2026-11-05', '2026-11-05 17:03:33', 'SALIDA', 'ROSTRO', 2, -0.2058936, -78.4949569, 14.20, 9.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 17:03:33'),
(734, 4, '2026-11-05', '2026-11-05 17:04:13', 'SALIDA', 'ROSTRO', 2, -0.2059013, -78.4949555, 15.46, 10.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 17:04:13'),
(735, 12, '2026-11-05', '2026-11-05 17:04:16', 'SALIDA', 'ROSTRO', 2, -0.2059258, -78.4949821, 13.77, 11.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 17:04:16'),
(736, 3, '2026-11-05', '2026-11-05 17:04:19', 'SALIDA', 'ROSTRO', 2, -0.2059296, -78.4949438, 16.72, 13.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 17:04:19'),
(737, 15, '2026-11-05', '2026-11-05 17:06:16', 'SALIDA', 'ROSTRO', 2, -0.2059153, -78.4949630, 15.70, 10.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 17:06:16'),
(738, 9, '2026-11-05', '2026-11-05 17:06:43', 'SALIDA', 'ROSTRO', 2, -0.2059279, -78.4949398, 14.52, 13.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-05 17:06:43'),
(739, 15, '2026-11-06', '2026-11-06 05:35:47', 'ENTRADA', 'ROSTRO', 2, -0.2058543, -78.4949879, 94.00, 3.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 05:35:47'),
(740, 4, '2026-11-06', '2026-11-06 07:40:42', 'ENTRADA', 'ROSTRO', 2, -0.2058809, -78.4951664, 16.44, 18.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 07:40:42'),
(741, 9, '2026-11-06', '2026-11-06 07:47:31', 'ENTRADA', 'ROSTRO', 2, -0.2059324, -78.4949611, 16.42, 12.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 07:47:31'),
(742, 12, '2026-11-06', '2026-11-06 07:50:59', 'ENTRADA', 'ROSTRO', 2, -0.2058620, -78.4952248, 7.58, 24.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 07:50:59'),
(743, 14, '2026-11-06', '2026-11-06 07:56:47', 'ENTRADA', 'ROSTRO', 2, -0.2059205, -78.4949635, 15.34, 11.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 07:56:47'),
(744, 3, '2026-11-06', '2026-11-06 07:58:34', 'ENTRADA', 'ROSTRO', 2, -0.2059348, -78.4949614, 19.10, 13.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 07:58:34'),
(745, 4, '2026-11-06', '2026-11-06 12:30:49', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059162, -78.4949617, 15.57, 11.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 12:30:49'),
(746, 3, '2026-11-06', '2026-11-06 12:32:47', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2060204, -78.4954869, 48.27, 57.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 12:32:47'),
(747, 12, '2026-11-06', '2026-11-06 12:32:56', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059849, -78.4952629, 35.27, 33.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 12:32:56'),
(748, 4, '2026-11-06', '2026-11-06 13:28:03', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059289, -78.4948958, 20.36, 16.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 13:28:03'),
(749, 3, '2026-11-06', '2026-11-06 13:29:57', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059827, -78.4949330, 43.28, 19.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 13:29:57'),
(750, 12, '2026-11-06', '2026-11-06 13:30:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059280, -78.4949568, 14.90, 12.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 13:30:06'),
(751, 15, '2026-11-06', '2026-11-06 13:58:12', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058527, -78.4949759, 94.00, 4.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 13:58:12'),
(752, 14, '2026-11-06', '2026-11-06 13:59:05', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058878, -78.4949477, 14.52, 9.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 13:59:05'),
(753, 9, '2026-11-06', '2026-11-06 13:59:15', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059058, -78.4949588, 14.31, 10.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 13:59:15'),
(754, 15, '2026-11-06', '2026-11-06 14:24:02', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058519, -78.4949836, 94.00, 3.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 14:24:02'),
(755, 9, '2026-11-06', '2026-11-06 14:38:17', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059087, -78.4949515, 19.59, 10.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 14:38:17'),
(756, 14, '2026-11-06', '2026-11-06 14:52:11', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058906, -78.4949748, 16.97, 7.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 14:52:11'),
(757, 15, '2026-11-06', '2026-11-06 15:01:17', 'SALIDA', 'ROSTRO', 2, -0.2058550, -78.4949866, 94.00, 3.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 15:01:17'),
(758, 11, '2026-11-05', '2026-11-05 12:30:00', 'SALIDA_ALMUERZO', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'inactividad', '2026-11-06 15:47:59'),
(759, 11, '2026-11-05', '2026-11-05 13:29:00', 'REGRESO_ALMUERZO', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'Inactividad', '2026-11-06 15:49:01'),
(760, 11, '2026-11-05', '2026-11-05 17:04:00', 'SALIDA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'Inactividad', '2026-11-06 15:49:31'),
(761, 11, '2026-11-06', '2026-11-06 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'Inactividad', '2026-11-06 15:50:16'),
(762, 11, '2026-11-06', '2026-11-06 12:30:00', 'SALIDA_ALMUERZO', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'Inactividad', '2026-11-06 15:50:47'),
(763, 11, '2026-11-06', '2026-11-06 13:30:00', 'REGRESO_ALMUERZO', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'Inactividad', '2026-11-06 15:51:13'),
(764, 14, '2026-11-06', '2026-11-06 17:02:12', 'SALIDA', 'ROSTRO', 2, -0.2059116, -78.4949507, 15.52, 11.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 17:02:12'),
(765, 9, '2026-11-06', '2026-11-06 17:02:39', 'SALIDA', 'ROSTRO', 2, -0.2059944, -78.4948901, 16.29, 22.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 17:02:39'),
(766, 3, '2026-11-06', '2026-11-06 17:02:51', 'SALIDA', 'ROSTRO', 2, -0.2059293, -78.4949611, 17.30, 12.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 17:02:51'),
(767, 11, '2026-11-06', '2026-11-06 17:02:58', 'SALIDA', 'ROSTRO', 2, -0.2059230, -78.4949632, 15.46, 11.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 17:02:58'),
(768, 4, '2026-11-06', '2026-11-06 17:03:00', 'SALIDA', 'ROSTRO', 2, -0.2059282, -78.4950998, 26.73, 15.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 17:03:00'),
(769, 12, '2026-11-06', '2026-11-06 17:03:08', 'SALIDA', 'ROSTRO', 2, -0.2059102, -78.4949584, 16.19, 10.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-06 17:03:08'),
(770, 15, '2026-11-09', '2026-11-09 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'No subieron horarios', '2026-11-09 09:18:19'),
(771, 9, '2026-11-09', '2026-11-09 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'No subieron horarios', '2026-11-09 09:18:41'),
(772, 4, '2026-11-09', '2026-11-09 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'No subieron horarios', '2026-11-09 09:19:03'),
(773, 3, '2026-11-09', '2026-11-09 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'No subieron horarios', '2026-11-09 09:19:34'),
(774, 14, '2026-11-09', '2026-11-09 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'No subieron horarios', '2026-11-09 09:20:02'),
(775, 12, '2026-11-09', '2026-11-09 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'No subieron horarios', '2026-11-09 09:20:23'),
(776, 11, '2026-11-09', '2026-11-09 08:00:00', 'ENTRADA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 17, NULL, 'No subieron horarios', '2026-11-09 09:20:49'),
(777, 9, '2026-11-09', '2026-11-09 12:31:26', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059349, -78.4949534, 15.34, 13.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 12:31:26'),
(778, 15, '2026-11-09', '2026-11-09 12:36:22', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058613, -78.4949758, 99.00, 5.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 12:36:22'),
(779, 14, '2026-11-09', '2026-11-09 12:37:20', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059418, -78.4949291, 18.30, 15.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 12:37:20'),
(780, 15, '2026-11-09', '2026-11-09 13:11:41', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059052, -78.4949483, 12.96, 10.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 13:11:41'),
(781, 9, '2026-11-09', '2026-11-09 13:18:19', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059454, -78.4949297, 16.81, 15.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 13:18:19'),
(782, 14, '2026-11-09', '2026-11-09 13:18:32', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059834, -78.4949050, 18.37, 20.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 13:18:32'),
(783, 12, '2026-11-09', '2026-11-09 13:30:09', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059065, -78.4949414, 12.41, 11.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 13:30:09'),
(784, 11, '2026-11-09', '2026-11-09 13:30:24', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059423, -78.4949220, 12.41, 15.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 13:30:24'),
(785, 3, '2026-11-09', '2026-11-09 13:30:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059993, -78.4949101, 20.00, 21.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 13:30:32'),
(786, 4, '2026-11-09', '2026-11-09 13:30:43', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059867, -78.4949144, 17.23, 20.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 13:30:43'),
(787, 4, '2026-11-09', '2026-11-09 14:30:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059620, -78.4949396, 15.18, 16.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 14:30:06'),
(788, 3, '2026-11-09', '2026-11-09 14:38:31', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059664, -78.4949132, 17.57, 18.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 14:38:31'),
(789, 12, '2026-11-09', '2026-11-09 14:38:49', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059523, -78.4949439, 16.94, 15.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 14:38:49'),
(790, 9, '2026-11-09', '2026-11-09 17:01:46', 'SALIDA', 'ROSTRO', 2, -0.2059363, -78.4949621, 16.82, 13.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 17:01:46'),
(791, 14, '2026-11-09', '2026-11-09 17:02:39', 'SALIDA', 'ROSTRO', 2, -0.2059427, -78.4949470, 15.49, 14.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 17:02:39'),
(792, 15, '2026-11-09', '2026-11-09 17:02:40', 'SALIDA', 'ROSTRO', 2, -0.2058609, -78.4949788, 99.00, 4.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 17:02:40'),
(793, 12, '2026-11-09', '2026-11-09 17:02:58', 'SALIDA', 'ROSTRO', 2, -0.2059576, -78.4948665, 16.19, 21.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 17:02:58'),
(794, 4, '2026-11-09', '2026-11-09 17:03:00', 'SALIDA', 'ROSTRO', 2, -0.2059088, -78.4949147, 17.41, 13.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 17:03:00'),
(795, 3, '2026-11-09', '2026-11-09 17:03:06', 'SALIDA', 'ROSTRO', 2, -0.2060020, -78.4948817, 17.38, 23.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-09 17:03:06'),
(796, 15, '2026-11-10', '2026-11-10 06:24:47', 'ENTRADA', 'ROSTRO', 2, -0.2058544, -78.4949750, 94.00, 4.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 06:24:47'),
(797, 3, '2026-11-10', '2026-11-10 07:41:49', 'ENTRADA', 'ROSTRO', 2, -0.2059062, -78.4949170, 26.24, 13.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 07:41:49'),
(798, 4, '2026-11-10', '2026-11-10 07:43:43', 'ENTRADA', 'ROSTRO', 2, -0.2059827, -78.4949115, 17.41, 20.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 07:43:43'),
(799, 11, '2026-11-10', '2026-11-10 07:45:43', 'ENTRADA', 'ROSTRO', 2, -0.2059908, -78.4948940, 16.96, 22.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 07:45:43'),
(800, 9, '2026-11-10', '2026-11-10 07:45:52', 'ENTRADA', 'ROSTRO', 2, -0.2059835, -78.4949002, 16.75, 21.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 07:45:52'),
(801, 14, '2026-11-10', '2026-11-10 07:58:11', 'ENTRADA', 'ROSTRO', 2, -0.2058858, -78.4951753, 14.44, 19.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 07:58:11'),
(802, 12, '2026-11-10', '2026-11-10 07:59:37', 'ENTRADA', 'ROSTRO', 2, -0.2059960, -78.4948848, 14.09, 23.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 07:59:37'),
(803, 4, '2026-11-10', '2026-11-10 11:40:41', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059615, -78.4948768, 16.83, 20.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 11:40:41'),
(804, 3, '2026-11-10', '2026-11-10 11:50:30', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059381, -78.4949612, 18.06, 13.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 11:50:30'),
(805, 14, '2026-11-10', '2026-11-10 12:20:48', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059244, -78.4950109, 26.33, 10.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:20:48'),
(806, 9, '2026-11-10', '2026-11-10 12:26:37', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059469, -78.4949385, 17.67, 15.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:26:37'),
(807, 15, '2026-11-10', '2026-11-10 12:27:53', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059760, -78.4948951, 6.38, 20.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:27:53'),
(808, 4, '2026-11-10', '2026-11-10 12:38:11', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2060825, -78.4948546, 39.83, 33.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:38:11'),
(809, 12, '2026-11-10', '2026-11-10 12:42:35', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059586, -78.4949339, 17.28, 16.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:42:35'),
(810, 3, '2026-11-10', '2026-11-10 12:42:51', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058950, -78.4950187, 17.06, 7.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:42:51'),
(811, 15, '2026-11-10', '2026-11-10 12:57:14', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058548, -78.4949900, 94.00, 3.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:57:14'),
(812, 12, '2026-11-10', '2026-11-10 12:59:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059587, -78.4949340, 14.50, 16.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 12:59:37'),
(813, 14, '2026-11-10', '2026-11-10 13:14:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058828, -78.4949634, 16.07, 7.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 13:14:37'),
(814, 14, '2026-11-10', '2026-11-10 17:03:32', 'SALIDA', 'ROSTRO', 2, -0.2059612, -78.4949176, 17.26, 17.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 17:03:32'),
(815, 15, '2026-11-10', '2026-11-10 17:03:44', 'SALIDA', 'ROSTRO', 2, -0.2059177, -78.4949486, 16.69, 11.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 17:03:44'),
(816, 9, '2026-11-10', '2026-11-10 17:05:47', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058996, -78.4949548, 15.44, 9.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 17:05:47'),
(817, 3, '2026-11-10', '2026-11-10 17:05:55', 'SALIDA', 'ROSTRO', 2, -0.2059311, -78.4949744, 16.40, 12.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 17:05:55'),
(818, 12, '2026-11-10', '2026-11-10 17:06:21', 'SALIDA', 'ROSTRO', 2, -0.2059051, -78.4949519, 17.39, 10.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-10 17:06:21'),
(819, 15, '2026-11-11', '2026-11-11 06:17:31', 'ENTRADA', 'ROSTRO', 2, -0.2059179, -78.4950711, 94.00, 12.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 06:17:31'),
(820, 9, '2026-11-11', '2026-11-11 07:25:38', 'ENTRADA', 'ROSTRO', 2, -0.2059517, -78.4949130, 16.14, 17.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 07:25:38'),
(821, 4, '2026-11-11', '2026-11-11 07:49:41', 'ENTRADA', 'ROSTRO', 2, -0.2065517, -78.4953195, 28.10, 87.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 07:49:41'),
(822, 3, '2026-11-11', '2026-11-11 07:54:29', 'ENTRADA', 'ROSTRO', 2, -0.2058320, -78.4952173, 36.63, 23.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 07:54:29'),
(823, 12, '2026-11-11', '2026-11-11 07:54:33', 'ENTRADA', 'ROSTRO', 2, -0.2059087, -78.4949561, 16.68, 10.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 07:54:33'),
(824, 11, '2026-11-11', '2026-11-11 07:54:36', 'ENTRADA', 'ROSTRO', 2, -0.2059777, -78.4948685, 20.38, 22.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 07:54:36'),
(825, 14, '2026-11-11', '2026-11-11 07:57:15', 'ENTRADA', 'ROSTRO', 2, -0.2058964, -78.4949656, 15.81, 8.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 07:57:15'),
(826, 9, '2026-11-11', '2026-11-11 12:31:09', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058665, -78.4949298, 21.62, 9.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 12:31:09'),
(827, 11, '2026-11-11', '2026-11-11 12:32:10', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059885, -78.4948967, 16.49, 21.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 12:32:10'),
(828, 12, '2026-11-11', '2026-11-11 12:32:23', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059527, -78.4948948, 23.30, 18.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 12:32:23'),
(829, 15, '2026-11-11', '2026-11-11 12:41:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058527, -78.4949605, 108.00, 5.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 12:41:32'),
(830, 3, '2026-11-11', '2026-11-11 12:43:17', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058854, -78.4949614, 16.88, 8.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 12:43:17'),
(831, 4, '2026-11-11', '2026-11-11 12:45:37', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059993, -78.4949794, 16.82, 19.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 12:45:37'),
(832, 14, '2026-11-11', '2026-11-11 13:04:40', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059963, -78.4948976, 18.66, 22.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 13:04:40'),
(833, 15, '2026-11-11', '2026-11-11 13:17:22', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058614, -78.4949734, 94.00, 5.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 13:17:22'),
(834, 9, '2026-11-11', '2026-11-11 13:30:24', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058422, -78.4949870, 18.88, 2.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 13:30:24'),
(835, 11, '2026-11-11', '2026-11-11 13:32:57', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059394, -78.4949052, 26.63, 16.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 13:32:57'),
(836, 3, '2026-11-11', '2026-11-11 13:40:27', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059234, -78.4949242, 18.03, 14.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 13:40:27'),
(837, 14, '2026-11-11', '2026-11-11 13:40:58', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058437, -78.4950294, 27.27, 3.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 13:40:58'),
(838, 4, '2026-11-11', '2026-11-11 13:41:59', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058777, -78.4949785, 15.64, 6.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 13:41:59'),
(839, 9, '2026-11-11', '2026-11-11 17:00:58', 'SALIDA', 'ROSTRO', 2, -0.2059140, -78.4949375, 20.11, 12.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 17:00:58'),
(840, 11, '2026-11-11', '2026-11-11 17:01:38', 'SALIDA', 'ROSTRO', 2, -0.2059489, -78.4949064, 19.24, 17.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 17:01:38'),
(841, 14, '2026-11-11', '2026-11-11 17:03:45', 'SALIDA', 'ROSTRO', 2, -0.2059072, -78.4949473, 17.35, 11.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 17:03:45'),
(842, 3, '2026-11-11', '2026-11-11 17:04:04', 'SALIDA', 'ROSTRO', 2, -0.2058996, -78.4949621, 16.33, 9.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 17:04:04'),
(843, 4, '2026-11-11', '2026-11-11 17:04:13', 'SALIDA', 'ROSTRO', 2, -0.2059896, -78.4948916, 15.36, 22.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-11 17:04:13'),
(844, 15, '2026-11-12', '2026-11-12 06:28:50', 'ENTRADA', 'ROSTRO', 2, -0.2057797, -78.4949234, 98.00, 10.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 06:28:50'),
(845, 9, '2026-11-12', '2026-11-12 07:37:20', 'ENTRADA', 'ROSTRO', 2, -0.2058911, -78.4949592, 15.14, 8.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 07:37:20'),
(846, 11, '2026-11-12', '2026-11-12 07:38:01', 'ENTRADA', 'ROSTRO', 2, -0.2059106, -78.4949475, 16.40, 11.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 07:38:01'),
(847, 14, '2026-11-12', '2026-11-12 07:54:36', 'ENTRADA', 'ROSTRO', 2, -0.2058883, -78.4949442, 25.87, 9.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 07:54:36'),
(848, 4, '2026-11-12', '2026-11-12 08:11:56', 'ENTRADA', 'ROSTRO', 2, -0.2058899, -78.4949575, 15.35, 8.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 08:11:56'),
(849, 12, '2026-11-12', '2026-11-12 10:13:49', 'ENTRADA', 'ROSTRO', 2, -0.2058724, -78.4951058, 16.26, 12.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 10:13:49'),
(850, 4, '2026-11-12', '2026-11-12 12:31:55', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058772, -78.4949930, 17.10, 5.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 12:31:55'),
(851, 12, '2026-11-12', '2026-11-12 12:34:44', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058883, -78.4952650, 7.30, 29.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 12:34:44'),
(852, 15, '2026-11-12', '2026-11-12 12:37:48', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2057930, -78.4949513, 102.00, 7.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 12:37:48'),
(853, 9, '2026-11-12', '2026-11-12 12:38:04', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059621, -78.4949259, 17.91, 17.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 12:38:04'),
(854, 14, '2026-11-12', '2026-11-12 12:57:38', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059375, -78.4949189, 20.79, 15.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 12:57:38'),
(855, 4, '2026-11-12', '2026-11-12 13:29:20', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058932, -78.4949430, 18.51, 10.19, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 13:29:20'),
(856, 12, '2026-11-12', '2026-11-12 13:29:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058636, -78.4949583, 16.25, 6.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 13:29:37'),
(857, 9, '2026-11-12', '2026-11-12 13:29:55', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058744, -78.4949628, 19.11, 7.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 13:29:55'),
(858, 15, '2026-11-12', '2026-11-12 13:30:15', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058380, -78.4949363, 103.00, 7.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 13:30:15'),
(859, 14, '2026-11-12', '2026-11-12 13:43:51', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058458, -78.4950050, 19.05, 2.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 13:43:51'),
(860, 15, '2026-11-12', '2026-11-12 17:00:51', 'SALIDA', 'ROSTRO', 2, -0.2059120, -78.4950288, 98.00, 9.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 17:00:51'),
(861, 9, '2026-11-12', '2026-11-12 17:01:07', 'SALIDA', 'ROSTRO', 2, -0.2059450, -78.4949001, 21.66, 17.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 17:01:07'),
(862, 11, '2026-11-12', '2026-11-12 17:01:28', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059622, -78.4948472, 11.40, 23.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 17:01:28'),
(863, 14, '2026-11-12', '2026-11-12 17:02:28', 'SALIDA', 'ROSTRO', 2, -0.2059151, -78.4949400, 16.98, 12.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 17:02:28'),
(864, 4, '2026-11-12', '2026-11-12 17:03:48', 'SALIDA', 'ROSTRO', 2, -0.2058628, -78.4949256, 26.74, 9.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 17:03:48'),
(865, 12, '2026-11-12', '2026-11-12 17:04:04', 'SALIDA', 'ROSTRO', 2, -0.2058972, -78.4949587, 26.54, 9.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-12 17:04:04'),
(866, 15, '2026-11-13', '2026-11-13 05:30:09', 'ENTRADA', 'ROSTRO', 2, -0.2058574, -78.4949368, 99.00, 8.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 05:30:09'),
(867, 9, '2026-11-13', '2026-11-13 07:48:08', 'ENTRADA', 'ROSTRO', 2, -0.2059318, -78.4949240, 16.49, 14.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 07:48:08'),
(868, 11, '2026-11-13', '2026-11-13 07:54:46', 'ENTRADA', 'ROSTRO', 2, -0.2059184, -78.4949419, 10.02, 12.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 07:54:46'),
(869, 14, '2026-11-13', '2026-11-13 07:57:10', 'ENTRADA', 'ROSTRO', 2, -0.2058911, -78.4949663, 16.54, 8.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 07:57:10'),
(870, 12, '2026-11-13', '2026-11-13 07:58:17', 'ENTRADA', 'ROSTRO', 2, -0.2059228, -78.4949318, 16.61, 13.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 07:58:17'),
(871, 4, '2026-11-13', '2026-11-13 08:00:53', 'ENTRADA', 'ROSTRO', 2, -0.2059059, -78.4949305, 18.00, 12.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 08:00:53'),
(872, 3, '2026-11-13', '2026-11-13 08:02:47', 'ENTRADA', 'ROSTRO', 2, -0.2059019, -78.4950940, 25.14, 12.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 08:02:47'),
(873, 12, '2026-11-13', '2026-11-13 12:32:33', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059003, -78.4949441, 19.43, 10.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 12:32:33'),
(874, 9, '2026-11-13', '2026-11-13 12:32:47', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058632, -78.4949807, 17.89, 4.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 12:32:47'),
(875, 14, '2026-11-13', '2026-11-13 12:32:57', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058787, -78.4949681, 16.36, 7.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 12:32:57'),
(876, 11, '2026-11-13', '2026-11-13 12:33:00', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058922, -78.4949671, 15.93, 8.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 12:33:00'),
(877, 15, '2026-11-13', '2026-11-13 13:21:38', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058930, -78.4949784, 108.00, 8.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 13:21:38'),
(878, 12, '2026-11-13', '2026-11-13 13:22:30', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058499, -78.4950115, 19.24, 2.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 13:22:30'),
(879, 11, '2026-11-13', '2026-11-13 13:22:41', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058110, -78.4952265, 6.20, 24.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 13:22:41'),
(880, 14, '2026-11-13', '2026-11-13 13:29:42', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058569, -78.4949807, 100.00, 4.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 13:29:42'),
(881, 4, '2026-11-13', '2026-11-13 13:30:46', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058882, -78.4949849, 17.40, 7.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 13:30:46'),
(882, 15, '2026-11-13', '2026-11-13 13:48:43', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058636, -78.4949205, 105.00, 10.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 13:48:43');
INSERT INTO `rrhh_marcaciones` (`id`, `usuario_id`, `fecha`, `fecha_hora`, `tipo`, `origen`, `ubicacion_id`, `latitud`, `longitud`, `precision_metros`, `distancia_oficina_metros`, `dentro_geocerca`, `biometria_verificada`, `estado`, `motivo_ajuste`, `editado_por_usuario_id`, `fecha_ajuste`, `observacion`, `creado_en`) VALUES
(883, 4, '2026-11-13', '2026-11-13 14:29:52', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058806, -78.4949323, 17.19, 10.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 14:29:52'),
(884, 9, '2026-11-13', '2026-11-13 16:30:35', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059240, -78.4949292, 18.82, 13.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 16:30:35'),
(885, 12, '2026-11-13', '2026-11-13 16:59:50', 'SALIDA', 'ROSTRO', 2, -0.2059505, -78.4949250, 20.00, 16.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 16:59:50'),
(886, 3, '2026-11-13', '2026-11-13 17:00:11', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059757, -78.4949054, 17.04, 20.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 17:00:11'),
(887, 4, '2026-11-13', '2026-11-13 17:00:12', 'SALIDA', 'ROSTRO', 2, -0.2058680, -78.4949288, 15.03, 9.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 17:00:12'),
(888, 11, '2026-11-13', '2026-11-13 17:00:29', 'SALIDA', 'ROSTRO', 2, -0.2059777, -78.4948609, 16.94, 23.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 17:00:29'),
(889, 9, '2026-11-13', '2026-11-13 17:00:41', 'SALIDA', 'ROSTRO', 2, -0.2059293, -78.4949159, 15.69, 15.19, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 17:00:41'),
(890, 14, '2026-11-13', '2026-11-13 17:01:08', 'SALIDA', 'ROSTRO', 2, -0.2057372, -78.4948622, 100.00, 18.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-13 17:01:08'),
(891, 9, '2026-11-14', '2026-11-14 07:55:18', 'ENTRADA', 'ROSTRO', 2, -0.2059083, -78.4949397, 15.35, 11.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-14 07:55:18'),
(892, 11, '2026-11-14', '2026-11-14 07:55:46', 'ENTRADA', 'ROSTRO', 2, -0.2059138, -78.4949391, 17.52, 12.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-14 07:55:46'),
(893, 12, '2026-11-14', '2026-11-14 07:56:55', 'ENTRADA', 'ROSTRO', 2, -0.2059734, -78.4951806, 6.73, 25.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-14 07:56:55'),
(894, 12, '2026-11-14', '2026-11-14 12:03:13', 'SALIDA', 'ROSTRO', 2, -0.2059555, -78.4949002, 17.09, 18.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-14 12:03:13'),
(895, 11, '2026-11-14', '2026-11-14 12:03:17', 'SALIDA', 'ROSTRO', 2, -0.2059399, -78.4949055, 18.21, 16.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-14 12:03:17'),
(896, 15, '2026-11-17', '2026-11-17 06:35:51', 'ENTRADA', 'ROSTRO', 2, -0.2058002, -78.4949241, 103.00, 9.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 06:35:51'),
(897, 12, '2026-11-17', '2026-11-17 07:56:04', 'ENTRADA', 'ROSTRO', 2, -0.2059711, -78.4948586, 20.00, 22.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 07:56:04'),
(898, 11, '2026-11-17', '2026-11-17 07:56:19', 'ENTRADA', 'ROSTRO', 2, -0.2057599, -78.4949107, 6.26, 12.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 07:56:19'),
(899, 4, '2026-11-17', '2026-11-17 07:56:33', 'ENTRADA', 'ROSTRO', 2, -0.2057752, -78.4949433, 4.80, 8.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 07:56:33'),
(900, 3, '2026-11-17', '2026-11-17 08:01:51', 'ENTRADA', 'ROSTRO', 2, -0.2058502, -78.4951886, 23.53, 20.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 08:01:51'),
(901, 14, '2026-11-17', '2026-11-17 08:08:14', 'ENTRADA', 'ROSTRO', 2, -0.2058742, -78.4951208, 14.56, 13.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 08:08:14'),
(902, 9, '2026-11-17', '2026-11-17 12:19:53', 'ENTRADA', 'ROSTRO', 2, -0.2058722, -78.4949520, 15.40, 7.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 12:19:53'),
(903, 14, '2026-11-17', '2026-11-17 12:35:18', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059200, -78.4949205, 18.07, 14.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 12:35:18'),
(904, 11, '2026-11-17', '2026-11-17 12:35:28', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059182, -78.4949565, 92.07, 11.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 12:35:28'),
(905, 15, '2026-11-17', '2026-11-17 13:00:48', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2057963, -78.4949812, 95.00, 4.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:00:48'),
(906, 12, '2026-11-17', '2026-11-17 13:09:42', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2062396, -78.4954575, 7.27, 68.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:09:42'),
(907, 9, '2026-11-17', '2026-11-17 13:26:27', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059428, -78.4949352, 21.08, 15.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:26:27'),
(908, 4, '2026-11-17', '2026-11-17 13:30:54', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058700, -78.4949147, 18.39, 11.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:30:54'),
(909, 14, '2026-11-17', '2026-11-17 13:35:29', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059331, -78.4949048, 19.51, 16.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:35:29'),
(910, 11, '2026-11-17', '2026-11-17 13:35:40', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059294, -78.4949055, 33.20, 15.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:35:40'),
(911, 12, '2026-11-17', '2026-11-17 13:45:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2061132, -78.4952650, 6.88, 42.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:45:06'),
(912, 15, '2026-11-17', '2026-11-17 13:54:30', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058610, -78.4949091, 100.00, 11.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 13:54:30'),
(913, 4, '2026-11-17', '2026-11-17 14:30:33', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059753, -78.4948936, 18.13, 20.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 14:30:33'),
(914, 3, '2026-11-17', '2026-11-17 14:30:42', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059103, -78.4949471, 24.26, 11.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 14:30:42'),
(915, 3, '2026-11-17', '2026-11-17 16:50:11', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059681, -78.4949179, 17.03, 18.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 16:50:11'),
(916, 9, '2026-11-17', '2026-11-17 16:59:31', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059280, -78.4949078, 21.79, 15.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 16:59:31'),
(917, 14, '2026-11-17', '2026-11-17 17:03:34', 'SALIDA', 'ROSTRO', 2, -0.2059116, -78.4949470, 16.44, 11.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 17:03:34'),
(918, 15, '2026-11-17', '2026-11-17 17:03:52', 'SALIDA', 'ROSTRO', 2, -0.2058319, -78.4949693, 103.00, 4.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 17:03:52'),
(919, 4, '2026-11-17', '2026-11-17 17:06:20', 'SALIDA', 'ROSTRO', 2, -0.2058785, -78.4949650, 15.78, 7.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 17:06:20'),
(920, 11, '2026-11-17', '2026-11-17 17:08:38', 'SALIDA', 'ROSTRO', 2, -0.2058842, -78.4949337, 18.84, 10.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 17:08:38'),
(921, 12, '2026-11-17', '2026-11-17 17:08:50', 'SALIDA', 'ROSTRO', 2, -0.2058880, -78.4949644, 14.24, 8.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-17 17:08:50'),
(922, 15, '2026-11-18', '2026-11-18 06:49:37', 'ENTRADA', 'ROSTRO', 2, -0.2058110, -78.4950005, 94.00, 1.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 06:49:37'),
(923, 4, '2026-11-18', '2026-11-18 07:56:50', 'ENTRADA', 'ROSTRO', 2, -0.2059872, -78.4948886, 28.05, 22.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 07:56:50'),
(924, 14, '2026-11-18', '2026-11-18 07:57:20', 'ENTRADA', 'ROSTRO', 2, -0.2059550, -78.4949029, 20.52, 18.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 07:57:20'),
(925, 12, '2026-11-18', '2026-11-18 08:00:38', 'ENTRADA', 'ROSTRO', 2, -0.2058759, -78.4949586, 16.44, 7.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 08:00:38'),
(926, 11, '2026-11-18', '2026-11-18 08:00:57', 'ENTRADA', 'ROSTRO', 2, -0.2057652, -78.4951229, 5.76, 14.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 08:00:57'),
(927, 3, '2026-11-18', '2026-11-18 08:01:21', 'ENTRADA', 'ROSTRO', 2, -0.2059768, -78.4948996, 19.97, 20.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 08:01:21'),
(928, 9, '2026-11-18', '2026-11-18 08:02:18', 'ENTRADA', 'ROSTRO', 2, -0.2059545, -78.4949006, 16.79, 18.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 08:02:18'),
(929, 12, '2026-11-18', '2026-11-18 12:31:54', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058515, -78.4949755, 17.04, 4.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 12:31:54'),
(930, 11, '2026-11-18', '2026-11-18 12:32:02', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058431, -78.4949978, 18.09, 2.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 12:32:02'),
(931, 9, '2026-11-18', '2026-11-18 12:33:44', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059626, -78.4948872, 19.25, 20.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 12:33:44'),
(932, 14, '2026-11-18', '2026-11-18 12:34:27', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058747, -78.4949487, 23.25, 8.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 12:34:27'),
(933, 15, '2026-11-18', '2026-11-18 12:36:47', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2061117, -78.4947477, 149.00, 42.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 12:36:47'),
(934, 15, '2026-11-18', '2026-11-18 13:28:20', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2061071, -78.4947920, 149.00, 39.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 13:28:20'),
(935, 9, '2026-11-18', '2026-11-18 13:28:35', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058727, -78.4949991, 18.37, 5.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 13:28:35'),
(936, 14, '2026-11-18', '2026-11-18 13:29:01', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058517, -78.4949522, 15.58, 6.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 13:29:01'),
(937, 12, '2026-11-18', '2026-11-18 13:29:18', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059274, -78.4949139, 24.48, 15.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 13:29:18'),
(938, 11, '2026-11-18', '2026-11-18 13:29:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058913, -78.4949437, 17.94, 9.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 13:29:37'),
(939, 4, '2026-11-18', '2026-11-18 13:30:53', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058415, -78.4949369, 15.25, 7.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 13:30:53'),
(940, 3, '2026-11-18', '2026-11-18 14:27:31', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059129, -78.4952287, 29.62, 26.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 14:27:31'),
(941, 4, '2026-11-18', '2026-11-18 14:28:02', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059005, -78.4952413, 18.29, 27.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 14:28:02'),
(942, 3, '2026-11-18', '2026-11-18 15:42:16', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059491, -78.4949059, 18.83, 17.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 15:42:16'),
(943, 15, '2026-11-18', '2026-11-18 17:00:20', 'SALIDA', 'ROSTRO', 2, -0.2063972, -78.4952089, 149.00, 67.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 17:00:20'),
(944, 9, '2026-11-18', '2026-11-18 17:01:12', 'SALIDA', 'ROSTRO', 2, -0.2059862, -78.4948508, 18.19, 24.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 17:01:12'),
(945, 4, '2026-11-18', '2026-11-18 17:01:17', 'SALIDA', 'ROSTRO', 2, -0.2058958, -78.4949293, 19.36, 11.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 17:01:17'),
(946, 12, '2026-11-18', '2026-11-18 17:02:58', 'SALIDA', 'ROSTRO', 2, -0.2059007, -78.4949502, 17.55, 10.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 17:02:58'),
(947, 14, '2026-11-18', '2026-11-18 17:03:05', 'SALIDA', 'ROSTRO', 2, -0.2059839, -78.4948997, 18.53, 21.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 17:03:05'),
(948, 3, '2026-11-18', '2026-11-18 17:03:33', 'SALIDA', 'ROSTRO', 2, -0.2058862, -78.4949415, 19.71, 9.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-18 17:03:33'),
(949, 15, '2026-11-19', '2026-11-19 07:44:20', 'ENTRADA', 'ROSTRO', 2, -0.2061104, -78.4947691, 149.00, 41.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 07:44:20'),
(950, 4, '2026-11-19', '2026-11-19 07:54:31', 'ENTRADA', 'ROSTRO', 2, -0.2065002, -78.4952327, 27.25, 79.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 07:54:31'),
(951, 9, '2026-11-19', '2026-11-19 07:57:15', 'ENTRADA', 'ROSTRO', 2, -0.2059095, -78.4949392, 25.84, 11.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 07:57:15'),
(952, 11, '2026-11-19', '2026-11-19 08:00:40', 'ENTRADA', 'ROSTRO', 2, -0.2059464, -78.4948880, 17.19, 18.70, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 08:00:40'),
(953, 12, '2026-11-19', '2026-11-19 08:00:54', 'ENTRADA', 'ROSTRO', 2, -0.2059459, -78.4948865, 17.11, 18.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 08:00:54'),
(954, 3, '2026-11-19', '2026-11-19 08:02:44', 'ENTRADA', 'ROSTRO', 2, -0.2057281, -78.4952092, 22.58, 25.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 08:02:44'),
(955, 14, '2026-11-19', '2026-11-19 08:18:19', 'ENTRADA', 'ROSTRO', 2, -0.2058734, -78.4951538, 16.18, 17.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 08:18:19'),
(956, 9, '2026-11-19', '2026-11-19 12:30:55', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058764, -78.4949656, 20.38, 7.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 12:30:55'),
(957, 12, '2026-11-19', '2026-11-19 12:33:27', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058868, -78.4949630, 18.83, 8.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 12:33:27'),
(958, 11, '2026-11-19', '2026-11-19 12:33:35', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058911, -78.4949676, 18.83, 8.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 12:33:35'),
(959, 15, '2026-11-19', '2026-11-19 12:36:43', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2062299, -78.4947611, 153.00, 52.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 12:36:43'),
(960, 14, '2026-11-19', '2026-11-19 13:14:07', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059476, -78.4949779, 35.09, 13.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:14:07'),
(961, 15, '2026-11-19', '2026-11-19 13:29:05', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058565, -78.4949724, 90.00, 5.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:29:05'),
(962, 12, '2026-11-19', '2026-11-19 13:29:46', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059369, -78.4948467, 15.96, 21.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:29:46'),
(963, 11, '2026-11-19', '2026-11-19 13:30:29', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059527, -78.4948347, 11.62, 23.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:30:29'),
(964, 3, '2026-11-19', '2026-11-19 13:30:34', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058773, -78.4949264, 20.05, 10.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:30:34'),
(965, 4, '2026-11-19', '2026-11-19 13:30:46', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058972, -78.4948973, 18.23, 14.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:30:46'),
(966, 9, '2026-11-19', '2026-11-19 13:31:41', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059371, -78.4948620, 13.61, 20.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:31:41'),
(967, 14, '2026-11-19', '2026-11-19 13:48:22', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058654, -78.4948921, 18.67, 13.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 13:48:22'),
(968, 4, '2026-11-19', '2026-11-19 14:31:09', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2054711, -78.4957927, 15.00, 96.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 14:31:09'),
(969, 3, '2026-11-19', '2026-11-19 14:31:22', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058490, -78.4949425, 13.34, 7.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 14:31:22'),
(970, 4, '2026-11-19', '2026-11-19 15:37:28', 'SALIDA', 'ROSTRO', 2, -0.2058849, -78.4949188, 17.51, 11.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 15:37:28'),
(971, 15, '2026-11-19', '2026-11-19 17:00:26', 'SALIDA', 'ROSTRO', 2, -0.2059189, -78.4948476, 109.00, 20.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 17:00:26'),
(972, 12, '2026-11-19', '2026-11-19 17:03:23', 'SALIDA', 'ROSTRO', 2, -0.2059888, -78.4949908, 32.71, 18.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 17:03:23'),
(973, 3, '2026-11-19', '2026-11-19 17:03:36', 'SALIDA', 'ROSTRO', 2, -0.2059447, -78.4949690, 37.38, 13.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 17:03:36'),
(974, 11, '2026-11-19', '2026-11-19 17:03:43', 'SALIDA', 'ROSTRO', 2, -0.2059037, -78.4950679, 34.25, 11.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 17:03:43'),
(975, 14, '2026-11-19', '2026-11-19 17:12:57', 'SALIDA', 'ROSTRO', 2, -0.2059450, -78.4951658, 16.99, 22.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 17:12:57'),
(976, 9, '2026-11-19', '2026-11-19 17:13:09', 'SALIDA', 'ROSTRO', 2, -0.2061578, -78.4951216, 6.75, 39.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-19 17:13:09'),
(977, 15, '2026-11-23', '2026-11-23 07:59:21', 'ENTRADA', 'ROSTRO', 2, -0.2059356, -78.4947342, 105.00, 32.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 07:59:21'),
(978, 4, '2026-11-23', '2026-11-23 07:59:26', 'ENTRADA', 'ROSTRO', 2, -0.2059166, -78.4949214, 17.43, 13.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 07:59:26'),
(979, 3, '2026-11-23', '2026-11-23 08:00:08', 'ENTRADA', 'ROSTRO', 2, -0.2059071, -78.4948970, 18.99, 15.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 08:00:08'),
(980, 14, '2026-11-23', '2026-11-23 08:04:39', 'ENTRADA', 'ROSTRO', 2, -0.2058810, -78.4951842, 23.60, 20.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 08:04:39'),
(981, 12, '2026-11-23', '2026-11-23 08:27:00', 'ENTRADA', 'ROSTRO', 2, -0.2059908, -78.4949608, 22.23, 18.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 08:27:00'),
(982, 11, '2026-11-23', '2026-11-23 08:27:11', 'ENTRADA', 'ROSTRO', 2, -0.2059728, -78.4948252, 12.52, 25.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 08:27:11'),
(983, 12, '2026-11-23', '2026-11-23 12:32:26', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059047, -78.4948971, 14.96, 14.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 12:32:26'),
(984, 11, '2026-11-23', '2026-11-23 12:32:36', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058342, -78.4950169, 12.69, 1.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 12:32:36'),
(985, 15, '2026-11-23', '2026-11-23 12:56:00', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059347, -78.4947403, 111.00, 31.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 12:56:00'),
(986, 14, '2026-11-23', '2026-11-23 13:14:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059745, -78.4952112, 27.19, 28.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 13:14:32'),
(987, 9, '2026-11-23', '2026-11-23 13:25:16', 'ENTRADA', 'ROSTRO', 2, -0.2059684, -78.4948187, 9.89, 26.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 13:25:16'),
(988, 4, '2026-11-23', '2026-11-23 13:31:05', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059127, -78.4948709, 12.53, 17.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 13:31:05'),
(989, 3, '2026-11-23', '2026-11-23 13:31:16', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059349, -78.4948668, 13.78, 19.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 13:31:16'),
(990, 12, '2026-11-23', '2026-11-23 13:31:34', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059150, -78.4948750, 13.02, 17.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 13:31:34'),
(991, 11, '2026-11-23', '2026-11-23 13:31:47', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058970, -78.4949088, 13.02, 13.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 13:31:47'),
(992, 15, '2026-11-23', '2026-11-23 13:40:44', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059065, -78.4948251, 109.00, 21.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 13:40:44'),
(993, 14, '2026-11-23', '2026-11-23 14:04:46', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058762, -78.4948738, 21.73, 15.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 14:04:46'),
(994, 9, '2026-11-23', '2026-11-23 14:06:14', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059743, -78.4948635, 21.00, 22.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 14:06:14'),
(995, 9, '2026-11-23', '2026-11-23 14:27:59', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059384, -78.4948397, 7.74, 22.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 14:27:59'),
(996, 3, '2026-11-23', '2026-11-23 14:29:58', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2060055, -78.4948738, 16.03, 24.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 14:29:58'),
(997, 4, '2026-11-23', '2026-11-23 14:30:08', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059490, -78.4948835, 18.55, 19.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 14:30:08'),
(998, 15, '2026-11-23', '2026-11-23 17:00:51', 'SALIDA', 'ROSTRO', 2, -0.2059504, -78.4949699, 94.00, 14.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 17:00:51'),
(999, 9, '2026-11-23', '2026-11-23 17:02:58', 'SALIDA', 'ROSTRO', 2, -0.2059603, -78.4948343, 19.63, 24.19, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 17:02:58'),
(1000, 4, '2026-11-23', '2026-11-23 17:03:14', 'SALIDA', 'ROSTRO', 2, -0.2059524, -78.4948752, 20.15, 20.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 17:03:14'),
(1001, 3, '2026-11-23', '2026-11-23 17:03:19', 'SALIDA', 'ROSTRO', 2, -0.2060024, -78.4949603, 20.00, 20.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 17:03:19'),
(1002, 11, '2026-11-23', '2026-11-23 17:03:22', 'SALIDA', 'ROSTRO', 2, -0.2059531, -78.4948850, 34.00, 19.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 17:03:22'),
(1003, 12, '2026-11-23', '2026-11-23 17:03:26', 'SALIDA', 'ROSTRO', 2, -0.2059531, -78.4948850, 34.00, 19.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 17:03:26'),
(1004, 14, '2026-11-23', '2026-11-23 17:04:06', 'SALIDA', 'ROSTRO', 2, -0.2059219, -78.4948647, 18.32, 18.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-23 17:04:06'),
(1005, 15, '2026-11-24', '2026-11-24 06:33:28', 'ENTRADA', 'ROSTRO', 2, -0.2058205, -78.4948709, 106.00, 15.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 06:33:28'),
(1006, 4, '2026-11-24', '2026-11-24 06:59:04', 'ENTRADA', 'ROSTRO', 2, -0.2066328, -78.4952902, 7.97, 95.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 06:59:04'),
(1007, 9, '2026-11-24', '2026-11-24 07:35:49', 'ENTRADA', 'ROSTRO', 2, -0.2058196, -78.4949086, 18.46, 10.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 07:35:49'),
(1008, 11, '2026-11-24', '2026-11-24 07:45:32', 'ENTRADA', 'ROSTRO', 2, -0.2059379, -78.4948084, 12.51, 25.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 07:45:32'),
(1009, 12, '2026-11-24', '2026-11-24 07:46:54', 'ENTRADA', 'ROSTRO', 2, -0.2059707, -78.4948823, 16.86, 21.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 07:46:54'),
(1010, 14, '2026-11-24', '2026-11-24 07:59:05', 'ENTRADA', 'ROSTRO', 2, -0.2058725, -78.4951396, 16.63, 15.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 07:59:05'),
(1011, 3, '2026-11-24', '2026-11-24 08:00:31', 'ENTRADA', 'ROSTRO', 2, -0.2057526, -78.4951817, 51.52, 21.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 08:00:31'),
(1012, 12, '2026-11-24', '2026-11-24 12:32:24', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059319, -78.4948666, 17.74, 19.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 12:32:24'),
(1013, 11, '2026-11-24', '2026-11-24 12:32:36', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059151, -78.4948674, 13.88, 18.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 12:32:36'),
(1014, 9, '2026-11-24', '2026-11-24 12:35:02', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059607, -78.4948312, 13.64, 24.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 12:35:02'),
(1015, 15, '2026-11-24', '2026-11-24 12:40:06', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059091, -78.4947935, 129.00, 25.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 12:40:06'),
(1016, 14, '2026-11-24', '2026-11-24 12:40:08', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059470, -78.4948896, 13.93, 18.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 12:40:08'),
(1017, 15, '2026-11-24', '2026-11-24 13:27:18', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058932, -78.4947908, 111.00, 25.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 13:27:18'),
(1018, 12, '2026-11-24', '2026-11-24 13:28:26', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059753, -78.4948505, 20.90, 23.92, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 13:28:26'),
(1019, 11, '2026-11-24', '2026-11-24 13:28:37', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058651, -78.4951169, 7.00, 13.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 13:28:37'),
(1020, 9, '2026-11-24', '2026-11-24 13:29:05', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059142, -78.4948831, 17.51, 16.78, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 13:29:05'),
(1021, 4, '2026-11-24', '2026-11-24 13:30:22', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059394, -78.4948830, 15.51, 18.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 13:30:22'),
(1022, 4, '2026-11-24', '2026-11-24 14:29:31', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059366, -78.4948987, 17.10, 17.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 14:29:31'),
(1023, 3, '2026-11-24', '2026-11-24 14:30:24', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059919, -78.4949443, 17.54, 19.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 14:30:24'),
(1024, 15, '2026-11-24', '2026-11-24 17:00:36', 'SALIDA', 'ROSTRO', 2, -0.2058288, -78.4948379, 104.00, 18.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 17:00:36'),
(1025, 4, '2026-11-24', '2026-11-24 17:01:52', 'SALIDA', 'ROSTRO', 2, -0.2059109, -78.4948832, 17.67, 16.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 17:01:52'),
(1026, 12, '2026-11-24', '2026-11-24 17:02:00', 'SALIDA', 'ROSTRO', 2, -0.2059290, -78.4949040, 17.67, 16.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 17:02:00'),
(1027, 9, '2026-11-24', '2026-11-24 17:02:05', 'SALIDA', 'ROSTRO', 2, -0.2059272, -78.4948909, 35.92, 17.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 17:02:05'),
(1028, 3, '2026-11-24', '2026-11-24 17:03:56', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059661, -78.4948631, 20.63, 22.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 17:03:56'),
(1029, 14, '2026-11-24', '2026-11-24 17:04:18', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059662, -78.4949852, 18.35, 15.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-24 17:04:18'),
(1030, 15, '2026-11-25', '2026-11-25 06:28:54', 'ENTRADA', 'ROSTRO', 2, -0.2058450, -78.4955880, 154.00, 64.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 06:28:54'),
(1031, 9, '2026-11-25', '2026-11-25 07:34:28', 'ENTRADA', 'ROSTRO', 2, -0.2059647, -78.4948422, 15.20, 23.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 07:34:28'),
(1032, 3, '2026-11-25', '2026-11-25 07:38:33', 'ENTRADA', 'ROSTRO', 2, -0.2057342, -78.4953715, 46.21, 41.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 07:38:33'),
(1033, 14, '2026-11-25', '2026-11-25 08:00:07', 'ENTRADA', 'ROSTRO', 2, -0.2062263, -78.4942857, 13.44, 91.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 08:00:07'),
(1034, 12, '2026-11-25', '2026-11-25 08:00:34', 'ENTRADA', 'ROSTRO', 2, -0.2059599, -78.4948441, 16.55, 23.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 08:00:34'),
(1035, 11, '2026-11-25', '2026-11-25 08:00:40', 'ENTRADA', 'ROSTRO', 2, -0.2060136, -78.4948972, 16.66, 24.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 08:00:40'),
(1036, 4, '2026-11-25', '2026-11-25 08:09:27', 'ENTRADA', 'ROSTRO', 2, -0.2059647, -78.4948877, 20.26, 20.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 08:09:27'),
(1037, 12, '2026-11-25', '2026-11-25 12:32:16', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059226, -78.4948633, 14.61, 19.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 12:32:16'),
(1038, 11, '2026-11-25', '2026-11-25 12:33:08', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059451, -78.4948532, 15.77, 21.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 12:33:08'),
(1039, 15, '2026-11-25', '2026-11-25 12:39:13', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058284, -78.4948945, 90.00, 12.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 12:39:13'),
(1040, 14, '2026-11-25', '2026-11-25 12:39:28', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059162, -78.4948677, 14.39, 18.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 12:39:28'),
(1041, 9, '2026-11-25', '2026-11-25 12:39:45', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059108, -78.4948668, 14.39, 18.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 12:39:45'),
(1042, 12, '2026-11-25', '2026-11-25 13:30:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059354, -78.4948741, 16.56, 19.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 13:30:06'),
(1043, 4, '2026-11-25', '2026-11-25 13:30:26', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058817, -78.4949028, 15.33, 13.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 13:30:26'),
(1044, 15, '2026-11-25', '2026-11-25 13:36:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058781, -78.4949460, 95.00, 8.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 13:36:06'),
(1045, 14, '2026-11-25', '2026-11-25 13:37:09', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059040, -78.4948665, 14.06, 17.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 13:37:09'),
(1046, 9, '2026-11-25', '2026-11-25 13:37:24', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059019, -78.4948778, 13.34, 16.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 13:37:24'),
(1047, 3, '2026-11-25', '2026-11-25 14:23:57', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059178, -78.4948647, 14.36, 18.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 14:23:57'),
(1048, 4, '2026-11-25', '2026-11-25 14:28:05', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058988, -78.4948798, 12.95, 16.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 14:28:05'),
(1049, 3, '2026-11-25', '2026-11-25 15:25:23', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058886, -78.4948894, 17.01, 14.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 15:25:23'),
(1050, 15, '2026-11-25', '2026-11-25 17:01:17', 'SALIDA', 'ROSTRO', 2, -0.2058301, -78.4949049, 90.00, 11.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 17:01:17'),
(1051, 4, '2026-11-25', '2026-11-25 17:04:11', 'SALIDA', 'ROSTRO', 2, -0.2059820, -78.4949790, 20.96, 17.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 17:04:11'),
(1052, 14, '2026-11-25', '2026-11-25 17:04:34', 'SALIDA', 'ROSTRO', 2, -0.2060178, -78.4950160, 54.39, 21.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 17:04:34'),
(1053, 9, '2026-11-25', '2026-11-25 17:05:20', 'SALIDA', 'ROSTRO', 2, -0.2059856, -78.4948613, 13.32, 23.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 17:05:20'),
(1054, 12, '2026-11-25', '2026-11-25 17:07:24', 'SALIDA', 'ROSTRO', 2, -0.2059307, -78.4947854, 41.92, 27.11, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-25 17:07:24'),
(1055, 15, '2026-11-26', '2026-11-26 06:30:17', 'ENTRADA', 'ROSTRO', 2, -0.2058480, -78.4949126, 88.00, 10.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 06:30:17'),
(1056, 9, '2026-11-26', '2026-11-26 07:28:11', 'ENTRADA', 'ROSTRO', 2, -0.2059466, -78.4948609, 15.71, 20.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 07:28:11'),
(1057, 14, '2026-11-26', '2026-11-26 07:58:02', 'ENTRADA', 'ROSTRO', 2, -0.2059228, -78.4949085, 14.30, 15.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 07:58:02'),
(1058, 4, '2026-11-26', '2026-11-26 07:58:40', 'ENTRADA', 'ROSTRO', 2, -0.2058412, -78.4951251, 16.51, 13.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 07:58:40'),
(1059, 12, '2026-11-26', '2026-11-26 08:00:12', 'ENTRADA', 'ROSTRO', 2, -0.2059918, -78.4949535, 20.41, 19.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 08:00:12'),
(1060, 3, '2026-11-26', '2026-11-26 08:00:30', 'ENTRADA', 'ROSTRO', 2, -0.2059934, -78.4949439, 19.60, 19.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 08:00:30'),
(1061, 9, '2026-11-26', '2026-11-26 12:32:02', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059344, -78.4948514, 12.56, 20.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 12:32:02'),
(1062, 12, '2026-11-26', '2026-11-26 12:32:15', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2060143, -78.4948535, 16.04, 26.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 12:32:15'),
(1063, 15, '2026-11-26', '2026-11-26 12:33:10', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058893, -78.4948474, 100.00, 18.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 12:33:10'),
(1064, 14, '2026-11-26', '2026-11-26 12:34:46', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059053, -78.4949017, 18.24, 14.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 12:34:46'),
(1065, 15, '2026-11-26', '2026-11-26 13:13:23', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058121, -78.4949393, 85.00, 7.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 13:13:23'),
(1066, 12, '2026-11-26', '2026-11-26 13:29:51', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2060155, -78.4948612, 17.83, 26.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 13:29:51'),
(1067, 4, '2026-11-26', '2026-11-26 13:30:14', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059601, -78.4949086, 17.59, 18.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 13:30:14'),
(1068, 3, '2026-11-26', '2026-11-26 13:30:15', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059870, -78.4948378, 15.89, 25.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 13:30:15'),
(1069, 14, '2026-11-26', '2026-11-26 13:30:41', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059425, -78.4948715, 14.52, 19.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 13:30:41'),
(1070, 9, '2026-11-26', '2026-11-26 13:32:47', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059489, -78.4948703, 14.76, 20.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 13:32:47'),
(1071, 3, '2026-11-26', '2026-11-26 14:29:26', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059905, -78.4949789, 18.41, 18.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 14:29:26'),
(1072, 4, '2026-11-26', '2026-11-26 14:29:43', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059043, -78.4949008, 15.47, 14.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 14:29:43'),
(1073, 15, '2026-11-26', '2026-11-26 17:03:07', 'SALIDA', 'ROSTRO', 2, -0.2058645, -78.4950145, 90.00, 4.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 17:03:07'),
(1074, 12, '2026-11-26', '2026-11-26 17:06:08', 'SALIDA', 'ROSTRO', 2, -0.2059308, -78.4949109, 17.38, 15.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 17:06:08'),
(1075, 14, '2026-11-26', '2026-11-26 17:06:24', 'SALIDA', 'ROSTRO', 2, -0.2059462, -78.4948638, 15.43, 20.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 17:06:24'),
(1076, 9, '2026-11-26', '2026-11-26 17:06:42', 'SALIDA', 'ROSTRO', 2, -0.2059715, -78.4948770, 16.64, 21.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 17:06:42'),
(1077, 3, '2026-11-26', '2026-11-26 17:12:49', 'SALIDA', 'ROSTRO', 2, -0.2059425, -78.4948818, 15.89, 18.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-26 17:12:49'),
(1078, 15, '2026-11-27', '2026-11-27 05:13:02', 'ENTRADA', 'ROSTRO', 2, -0.2058717, -78.4949149, 91.00, 11.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 05:13:02'),
(1079, 14, '2026-11-27', '2026-11-27 07:56:05', 'ENTRADA', 'ROSTRO', 2, -0.2059208, -78.4948902, 13.71, 16.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 07:56:05'),
(1080, 3, '2026-11-27', '2026-11-27 09:47:00', 'ENTRADA', 'ROSTRO', 2, -0.2059634, -78.4948688, 16.62, 21.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 09:47:00'),
(1081, 12, '2026-11-27', '2026-11-27 09:47:08', 'ENTRADA', 'ROSTRO', 2, -0.2059581, -78.4948707, 16.62, 20.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 09:47:08'),
(1082, 11, '2026-11-27', '2026-11-27 09:47:19', 'ENTRADA', 'ROSTRO', 2, -0.2059366, -78.4949064, 16.04, 16.50, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 09:47:19'),
(1083, 4, '2026-11-27', '2026-11-27 09:53:46', 'ENTRADA', 'ROSTRO', 2, -0.2058301, -78.4950468, 20.04, 4.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 09:53:46'),
(1084, 9, '2026-11-27', '2026-11-27 09:56:04', 'ENTRADA', 'ROSTRO', 2, -0.2059143, -78.4949023, 15.70, 15.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 09:56:04'),
(1085, 12, '2026-11-27', '2026-11-27 12:31:26', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059306, -78.4948785, 12.68, 18.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 12:31:26'),
(1086, 11, '2026-11-27', '2026-11-27 12:31:33', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059357, -78.4948841, 12.68, 18.19, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 12:31:33'),
(1087, 9, '2026-11-27', '2026-11-27 12:35:38', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059140, -78.4948876, 14.25, 16.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 12:35:38'),
(1088, 15, '2026-11-27', '2026-11-27 12:45:33', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058796, -78.4949342, 90.00, 9.92, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 12:45:33'),
(1089, 14, '2026-11-27', '2026-11-27 13:04:13', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2057712, -78.4949221, 100.00, 11.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 13:04:13'),
(1090, 12, '2026-11-27', '2026-11-27 13:29:12', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059201, -78.4948619, 13.45, 19.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 13:29:12'),
(1091, 3, '2026-11-27', '2026-11-27 13:30:12', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059457, -78.4948842, 14.61, 18.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 13:30:12'),
(1092, 4, '2026-11-27', '2026-11-27 13:31:01', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059096, -78.4948776, 15.13, 16.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 13:31:01'),
(1093, 9, '2026-11-27', '2026-11-27 13:38:04', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059176, -78.4948797, 12.20, 17.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 13:38:04'),
(1094, 14, '2026-11-27', '2026-11-27 13:55:41', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059005, -78.4948886, 20.64, 15.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 13:55:41'),
(1095, 15, '2026-11-27', '2026-11-27 14:00:06', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058819, -78.4948702, 100.00, 16.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 14:00:06'),
(1096, 11, '2026-11-27', '2026-11-27 14:02:03', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059488, -78.4948823, 16.70, 19.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 14:02:03'),
(1097, 3, '2026-11-27', '2026-11-27 14:29:11', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2056510, -78.4951002, 22.62, 22.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 14:29:11'),
(1098, 4, '2026-11-27', '2026-11-27 14:29:57', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059283, -78.4948741, 16.03, 18.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 14:29:57'),
(1099, 15, '2026-11-27', '2026-11-27 14:32:17', 'SALIDA', 'ROSTRO', 2, -0.2059105, -78.4950349, 94.00, 9.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 14:32:17'),
(1100, 14, '2026-11-27', '2026-11-27 17:08:21', 'SALIDA', 'ROSTRO', 2, -0.2059145, -78.4948921, 14.71, 15.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 17:08:21'),
(1101, 12, '2026-11-27', '2026-11-27 18:59:11', 'SALIDA', 'ROSTRO', 2, -0.2059526, -78.4948724, 18.69, 20.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 18:59:11'),
(1102, 3, '2026-11-27', '2026-11-27 18:59:47', 'SALIDA', 'ROSTRO', 2, -0.2060122, -78.4948666, 16.28, 25.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 18:59:47'),
(1103, 9, '2026-11-27', '2026-11-27 19:00:01', 'SALIDA', 'ROSTRO', 2, -0.2059693, -78.4948614, 15.88, 22.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 19:00:01'),
(1104, 4, '2026-11-27', '2026-11-27 19:00:22', 'SALIDA', 'ROSTRO', 2, -0.2059226, -78.4948707, 17.39, 18.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 19:00:22'),
(1105, 11, '2026-11-27', '2026-11-27 19:00:47', 'SALIDA', 'ROSTRO', 2, -0.2059137, -78.4948594, 15.64, 18.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-27 19:00:47'),
(1106, 9, '2026-11-28', '2026-11-28 07:43:06', 'ENTRADA', 'ROSTRO', 2, -0.2059049, -78.4948838, 15.39, 16.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 07:43:06'),
(1107, 12, '2026-11-28', '2026-11-28 08:19:53', 'ENTRADA', 'ROSTRO', 2, -0.2059257, -78.4949034, 15.97, 15.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 08:19:53'),
(1108, 11, '2026-11-28', '2026-11-28 08:20:03', 'ENTRADA', 'ROSTRO', 2, -0.2059889, -78.4948691, 15.54, 23.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 08:20:03'),
(1109, 4, '2026-11-28', '2026-11-28 08:22:58', 'ENTRADA', 'ROSTRO', 2, -0.2059496, -78.4948920, 16.98, 18.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 08:22:58'),
(1110, 4, '2026-11-28', '2026-11-28 12:00:34', 'SALIDA', 'ROSTRO', 2, -0.2059677, -78.4948839, 19.80, 20.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 12:00:34'),
(1111, 12, '2026-11-28', '2026-11-28 12:00:51', 'SALIDA', 'ROSTRO', 2, -0.2059359, -78.4948833, 15.37, 18.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 12:00:51'),
(1112, 11, '2026-11-28', '2026-11-28 12:02:58', 'SALIDA', 'ROSTRO', 2, -0.2059640, -78.4948959, 18.31, 19.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 12:02:58'),
(1113, 9, '2026-11-28', '2026-11-28 12:03:09', 'SALIDA', 'ROSTRO', 2, -0.2059714, -78.4948848, 10.31, 21.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-28 12:03:09'),
(1114, 3, '2026-11-30', '2026-11-30 08:59:30', 'ENTRADA', 'ROSTRO', 2, -0.2058305, -78.4949063, 14.45, 11.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 08:59:30'),
(1115, 9, '2026-11-30', '2026-11-30 09:44:45', 'ENTRADA', 'ROSTRO', 2, -0.2059123, -78.4948859, 15.72, 16.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 09:44:45'),
(1116, 11, '2026-11-30', '2026-11-30 10:00:43', 'ENTRADA', 'ROSTRO', 2, -0.2059213, -78.4948815, 15.76, 17.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 10:00:43'),
(1117, 12, '2026-11-30', '2026-11-30 10:00:59', 'ENTRADA', 'ROSTRO', 2, -0.2059293, -78.4948869, 10.84, 17.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 10:00:59'),
(1118, 12, '2026-11-30', '2026-11-30 12:33:49', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058467, -78.4949045, 18.71, 11.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 12:33:49'),
(1119, 9, '2026-11-30', '2026-11-30 12:34:06', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059249, -78.4948904, 15.34, 16.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 12:34:06'),
(1120, 4, '2026-11-30', '2026-11-30 12:41:57', 'ENTRADA', 'ROSTRO', 2, -0.2059556, -78.4948922, 17.32, 19.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 12:41:57'),
(1121, 11, '2026-11-30', '2026-11-30 12:53:12', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059495, -78.4948940, 32.74, 18.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-11-30 12:53:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_marcaciones_backup_20261015`
--

CREATE TABLE `rrhh_marcaciones_backup_20261015` (
  `id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `tipo` enum('ENTRADA','SALIDA_ALMUERZO','REGRESO_ALMUERZO','SALIDA') NOT NULL,
  `origen` enum('ROSTRO','MANUAL_ADMIN','MANUAL_RRHH','IMPORTADO') NOT NULL DEFAULT 'ROSTRO',
  `ubicacion_id` int(10) UNSIGNED DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `precision_metros` decimal(7,2) DEFAULT NULL,
  `distancia_oficina_metros` decimal(8,2) DEFAULT NULL,
  `dentro_geocerca` tinyint(1) DEFAULT NULL,
  `biometria_verificada` tinyint(1) NOT NULL DEFAULT 0,
  `estado` enum('VALIDA','ANULADA') NOT NULL DEFAULT 'VALIDA',
  `motivo_ajuste` varchar(200) DEFAULT NULL,
  `editado_por_usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `fecha_ajuste` datetime DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `rrhh_marcaciones_backup_20261015`
--

INSERT INTO `rrhh_marcaciones_backup_20261015` (`id`, `usuario_id`, `fecha`, `fecha_hora`, `tipo`, `origen`, `ubicacion_id`, `latitud`, `longitud`, `precision_metros`, `distancia_oficina_metros`, `dentro_geocerca`, `biometria_verificada`, `estado`, `motivo_ajuste`, `editado_por_usuario_id`, `fecha_ajuste`, `observacion`, `creado_en`) VALUES
(16, 8, '2026-09-30', '2026-09-30 06:40:05', 'ENTRADA', 'ROSTRO', 3, -0.4686855, -78.5835691, 100.00, 7.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-09-30 13:37:05'),
(17, 1, '2026-09-30', '2026-09-30 17:07:38', 'ENTRADA', 'ROSTRO', 3, -0.4687331, -78.5835691, 21.92, 3.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-09-30 18:07:38'),
(18, 1, '2026-10-01', '2026-10-01 09:09:27', 'ENTRADA', 'ROSTRO', 2, -0.2060585, -78.4951785, 15.74, 32.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:09:27'),
(19, 8, '2026-10-01', '2026-10-01 06:40:50', 'ENTRADA', 'ROSTRO', 2, -0.2058699, -78.4950281, 19.38, 5.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:29:50'),
(20, 14, '2026-10-01', '2026-10-01 07:59:51', 'ENTRADA', 'ROSTRO', 2, -0.2058762, -78.4950237, 19.01, 5.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:34:51'),
(21, 4, '2026-10-01', '2026-10-01 06:54:53', 'ENTRADA', 'ROSTRO', 2, -0.2058437, -78.4950166, 14.03, 2.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:34:53'),
(22, 3, '2026-10-01', '2026-10-01 06:59:16', 'ENTRADA', 'ROSTRO', 2, -0.2058581, -78.4950173, 15.40, 3.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:35:16'),
(23, 5, '2026-10-01', '2026-10-01 06:20:31', 'ENTRADA', 'ROSTRO', 2, -0.2058502, -78.4950181, 9.04, 2.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 10:44:31'),
(29, 6, '2026-10-01', '2026-10-01 11:59:06', 'ENTRADA', 'ROSTRO', 2, -0.2059144, -78.4949953, 32.86, 9.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:06'),
(30, 9, '2026-10-01', '2026-10-01 11:29:06', 'ENTRADA', 'ROSTRO', 2, -0.2059185, -78.4949790, 22.49, 10.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:06'),
(31, 7, '2026-10-01', '2026-10-01 12:00:00', 'ENTRADA', 'ROSTRO', 2, -0.2059024, -78.4950001, 10.12, 8.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:39'),
(32, 10, '2026-10-01', '2026-10-01 11:59:50', 'ENTRADA', 'ROSTRO', 2, -0.2058983, -78.4951334, 12.53, 16.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:42:50'),
(33, 12, '2026-10-01', '2026-10-01 12:05:03', 'ENTRADA', 'ROSTRO', 2, -0.2058774, -78.4951427, 8.39, 16.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 13:43:03'),
(34, 14, '2026-10-01', '2026-10-01 13:47:50', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058409, -78.4950290, 17.19, 3.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 14:47:50'),
(35, 5, '2026-10-01', '2026-10-01 13:49:54', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058866, -78.4950105, 28.44, 6.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 14:49:54'),
(36, 3, '2026-10-01', '2026-10-01 14:00:09', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059815, -78.4953079, 8.27, 37.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:00:09'),
(37, 8, '2026-10-01', '2026-10-01 14:01:02', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058578, -78.4950216, 100.00, 3.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:01:02'),
(38, 4, '2026-10-01', '2026-10-01 14:02:11', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058275, -78.4950047, 16.53, 0.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:02:11'),
(39, 5, '2026-10-01', '2026-10-01 14:40:38', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058629, -78.4950274, 27.83, 4.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:40:38'),
(40, 14, '2026-10-01', '2026-10-01 14:43:20', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058687, -78.4950567, 20.79, 7.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 15:43:20'),
(41, 5, '2026-10-01', '2026-10-01 17:01:52', 'SALIDA', 'ROSTRO', 2, -0.2058827, -78.4950279, 7.29, 6.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 18:01:52'),
(42, 9, '2026-10-01', '2026-10-01 19:00:54', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059090, -78.4949415, 18.35, 11.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:00:54'),
(43, 12, '2026-10-01', '2026-10-01 19:01:19', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058637, -78.4950160, 10.88, 4.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:01:19'),
(44, 6, '2026-10-01', '2026-10-01 19:01:29', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058435, -78.4950247, 10.94, 2.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:01:29'),
(45, 7, '2026-10-01', '2026-10-01 19:02:14', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058433, -78.4950054, 15.43, 1.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-01 20:02:14'),
(46, 8, '2026-10-02', '2026-10-02 06:34:12', 'ENTRADA', 'ROSTRO', 2, -0.2058834, -78.4950776, 100.00, 10.19, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:34:12'),
(47, 5, '2026-10-02', '2026-10-02 06:34:27', 'ENTRADA', 'ROSTRO', 2, -0.2058536, -78.4950092, 7.18, 3.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:34:27'),
(48, 9, '2026-10-02', '2026-10-02 06:35:26', 'ENTRADA', 'ROSTRO', 2, -0.2058796, -78.4949831, 17.74, 6.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:35:26'),
(49, 13, '2026-10-02', '2026-10-02 06:47:47', 'ENTRADA', 'ROSTRO', 2, -0.2058371, -78.4950504, 13.98, 5.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:47:47'),
(50, 10, '2026-10-02', '2026-10-02 06:52:36', 'ENTRADA', 'ROSTRO', 2, -0.2057839, -78.4949572, 32.34, 7.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 07:52:36'),
(51, 6, '2026-10-02', '2026-10-02 07:00:54', 'ENTRADA', 'ROSTRO', 2, -0.2057602, -78.4948835, 30.34, 15.46, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 08:00:54'),
(52, 7, '2026-10-02', '2026-10-02 07:18:01', 'ENTRADA', 'ROSTRO', 2, -0.2058750, -78.4950255, 16.98, 5.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 08:18:01'),
(53, 11, '2026-10-02', '2026-10-02 07:27:23', 'ENTRADA', 'ROSTRO', 2, -0.2058924, -78.4950344, 100.00, 8.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 08:27:23'),
(54, 14, '2026-10-02', '2026-10-02 08:06:29', 'ENTRADA', 'ROSTRO', 2, -0.2058481, -78.4950147, 19.42, 2.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 09:06:29'),
(55, 12, '2026-10-02', '2026-10-02 11:44:33', 'ENTRADA', 'ROSTRO', 2, -0.2058984, -78.4950170, 16.66, 8.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 12:44:33'),
(56, 4, '2026-10-02', '2026-10-02 11:56:52', 'ENTRADA', 'ROSTRO', 2, -0.2058566, -78.4950113, 17.24, 3.41, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 12:56:52'),
(57, 3, '2026-10-02', '2026-10-02 11:58:17', 'ENTRADA', 'ROSTRO', 2, -0.2058609, -78.4950364, 20.00, 5.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 12:58:17'),
(58, 11, '2026-10-02', '2026-10-02 12:17:03', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058725, -78.4950252, 100.00, 5.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 13:17:03'),
(59, 14, '2026-10-02', '2026-10-02 12:58:10', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2060433, -78.4953508, 42.09, 45.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 13:58:10'),
(60, 5, '2026-10-02', '2026-10-02 13:02:46', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059432, -78.4952833, 8.28, 33.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:02:46'),
(61, 11, '2026-10-02', '2026-10-02 13:06:55', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058594, -78.4950331, 100.00, 4.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:06:55'),
(63, 14, '2026-10-02', '2026-10-02 13:29:49', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058732, -78.4950389, 44.47, 6.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:29:49'),
(64, 5, '2026-10-02', '2026-10-02 13:30:40', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058612, -78.4950289, 20.00, 4.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 14:30:40'),
(65, 8, '2026-10-02', '2026-10-02 14:04:02', 'SALIDA', 'ROSTRO', 2, -0.2058354, -78.4950296, 10.10, 2.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:04:02'),
(66, 13, '2026-10-02', '2026-10-02 14:05:47', 'SALIDA', 'ROSTRO', 2, -0.2060276, -78.4949061, 100.00, 24.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:05:47'),
(67, 6, '2026-10-02', '2026-10-02 14:06:22', 'SALIDA', 'ROSTRO', 2, -0.2058752, -78.4950233, 20.64, 5.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:06:22'),
(68, 9, '2026-10-02', '2026-10-02 14:10:02', 'SALIDA', 'ROSTRO', 2, -0.2058681, -78.4950289, 18.91, 5.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:10:02'),
(69, 10, '2026-10-02', '2026-10-02 14:48:12', 'SALIDA', 'ROSTRO', 2, -0.2058730, -78.4950385, 27.91, 6.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 15:48:12'),
(70, 5, '2026-10-02', '2026-10-02 17:08:35', 'SALIDA', 'ROSTRO', 2, -0.2058741, -78.4950758, 13.24, 9.42, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 18:08:35'),
(71, 14, '2026-10-02', '2026-10-02 17:09:55', 'SALIDA', 'ROSTRO', 2, -0.2058813, -78.4950723, 12.65, 9.59, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 18:09:55'),
(72, 4, '2026-10-02', '2026-10-02 19:02:34', 'SALIDA', 'ROSTRO', 2, -0.2055487, -78.4956781, 1.74, 80.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:02:34'),
(73, 11, '2026-10-02', '2026-10-02 19:02:52', 'SALIDA', 'ROSTRO', 2, -0.2058539, -78.4950024, 20.52, 3.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:02:52'),
(74, 3, '2026-10-02', '2026-10-02 19:03:03', 'SALIDA', 'ROSTRO', 2, -0.2058554, -78.4950278, 12.35, 4.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:03:03'),
(75, 12, '2026-10-02', '2026-10-02 19:03:38', 'SALIDA', 'ROSTRO', 2, -0.2058487, -78.4950045, 16.41, 2.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-02 20:03:38'),
(76, 8, '2026-10-03', '2026-10-03 07:42:27', 'ENTRADA', 'ROSTRO', 2, -0.2059003, -78.4949825, 19.47, 8.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:42:27'),
(77, 10, '2026-10-03', '2026-10-03 07:42:58', 'ENTRADA', 'ROSTRO', 2, -0.2058926, -78.4949948, 9.64, 7.47, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:42:58'),
(78, 12, '2026-10-03', '2026-10-03 07:44:40', 'ENTRADA', 'ROSTRO', 2, -0.2058435, -78.4950136, 15.98, 2.09, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:44:40'),
(79, 9, '2026-10-03', '2026-10-03 07:47:01', 'ENTRADA', 'ROSTRO', 2, -0.2058470, -78.4949863, 16.80, 3.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:47:01'),
(80, 11, '2026-10-03', '2026-10-03 07:47:44', 'ENTRADA', 'ROSTRO', 2, -0.2058765, -78.4950316, 17.49, 6.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:47:44'),
(81, 6, '2026-10-03', '2026-10-03 07:56:25', 'ENTRADA', 'ROSTRO', 2, -0.2058346, -78.4950258, 14.84, 2.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:56:25'),
(82, 7, '2026-10-03', '2026-10-03 07:58:42', 'ENTRADA', 'ROSTRO', 2, -0.2058714, -78.4950307, 20.60, 5.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:58:42'),
(83, 13, '2026-10-03', '2026-10-03 07:58:59', 'ENTRADA', 'ROSTRO', 2, -0.2058788, -78.4949643, 100.00, 7.43, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 08:58:59'),
(84, 4, '2026-10-03', '2026-10-03 08:04:36', 'ENTRADA', 'ROSTRO', 2, -0.2058659, -78.4950956, 14.28, 10.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 09:04:36'),
(85, 5, '2026-10-03', '2026-10-03 08:58:22', 'ENTRADA', 'ROSTRO', 2, -0.2058777, -78.4950286, 18.10, 6.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 09:58:22'),
(86, 4, '2026-10-03', '2026-10-03 13:02:11', 'SALIDA', 'ROSTRO', 2, -0.2058864, -78.4950297, 17.63, 7.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:11'),
(87, 11, '2026-10-03', '2026-10-03 13:02:19', 'SALIDA', 'ROSTRO', 2, -0.2058925, -78.4950316, 30.56, 7.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:19'),
(88, 6, '2026-10-03', '2026-10-03 13:02:50', 'SALIDA', 'ROSTRO', 2, -0.2058540, -78.4950004, 16.35, 3.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:50'),
(89, 12, '2026-10-03', '2026-10-03 13:02:51', 'SALIDA', 'ROSTRO', 2, -0.2059019, -78.4949823, 21.08, 8.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:02:51'),
(90, 10, '2026-10-03', '2026-10-03 13:03:23', 'SALIDA', 'ROSTRO', 2, -0.2058162, -78.4949549, 25.25, 5.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:03:23'),
(91, 5, '2026-10-03', '2026-10-03 13:04:34', 'SALIDA', 'ROSTRO', 2, -0.2058732, -78.4950023, 8.83, 5.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:04:34'),
(92, 13, '2026-10-03', '2026-10-03 13:05:49', 'SALIDA', 'ROSTRO', 2, -0.2058651, -78.4950516, 4.62, 6.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:05:49'),
(93, 7, '2026-10-03', '2026-10-03 13:11:52', 'SALIDA', 'ROSTRO', 2, -0.2058842, -78.4950149, 20.40, 6.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:11:52'),
(94, 9, '2026-10-03', '2026-10-03 13:12:05', 'SALIDA', 'ROSTRO', 2, -0.2058524, -78.4950158, 15.56, 3.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-03 14:12:05'),
(95, 12, '2026-10-05', '2026-10-05 06:59:56', 'ENTRADA', 'ROSTRO', 2, -0.2058795, -78.4950044, 16.40, 5.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 07:59:56'),
(96, 11, '2026-10-05', '2026-10-05 07:00:06', 'ENTRADA', 'ROSTRO', 2, -0.2058311, -78.4947989, 5.82, 23.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 08:00:06'),
(97, 3, '2026-10-05', '2026-10-05 07:01:27', 'ENTRADA', 'ROSTRO', 2, -0.2058620, -78.4950333, 15.03, 5.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 08:01:27'),
(98, 14, '2026-10-05', '2026-10-05 07:58:21', 'ENTRADA', 'ROSTRO', 2, -0.2058780, -78.4950171, 25.90, 5.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 08:58:21'),
(99, 10, '2026-10-05', '2026-10-05 10:09:08', 'ENTRADA', 'ROSTRO', 2, -0.2058704, -78.4950348, 15.87, 5.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 11:09:08'),
(100, 9, '2026-10-05', '2026-10-05 10:44:06', 'ENTRADA', 'ROSTRO', 2, -0.2058744, -78.4949703, 11.83, 6.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 11:44:06'),
(101, 8, '2026-10-05', '2026-10-05 11:32:06', 'ENTRADA', 'ROSTRO', 2, -0.2058349, -78.4950231, 100.00, 2.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:32:06'),
(102, 13, '2026-10-05', '2026-10-05 11:53:46', 'ENTRADA', 'ROSTRO', 2, -0.2058628, -78.4950649, 100.00, 7.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:53:46'),
(103, 4, '2026-10-05', '2026-10-05 11:58:25', 'ENTRADA', 'ROSTRO', 2, -0.2058275, -78.4950044, 16.97, 0.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:58:25'),
(104, 6, '2026-10-05', '2026-10-05 11:59:30', 'ENTRADA', 'ROSTRO', 2, -0.2058238, -78.4950122, 36.90, 0.77, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 12:59:30'),
(105, 14, '2026-10-05', '2026-10-05 13:06:57', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059373, -78.4951127, 44.45, 17.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 14:06:57'),
(106, 7, '2026-10-05', '2026-10-05 13:11:54', 'ENTRADA', 'ROSTRO', 2, -0.2058701, -78.4950258, 18.38, 5.34, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 14:11:54'),
(107, 3, '2026-10-05', '2026-10-05 14:00:13', 'SALIDA', 'ROSTRO', 2, -0.2058841, -78.4950185, 19.78, 6.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 15:00:13'),
(108, 12, '2026-10-05', '2026-10-05 14:02:39', 'SALIDA', 'ROSTRO', 2, -0.2058767, -78.4954200, 13.37, 46.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 15:02:39'),
(109, 14, '2026-10-05', '2026-10-05 15:42:15', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058481, -78.4950401, 30.59, 4.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 16:42:15'),
(110, 11, '2026-10-05', '2026-10-05 16:04:22', 'SALIDA', 'ROSTRO', 2, -0.2058611, -78.4950322, 15.36, 4.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 17:04:22'),
(111, 14, '2026-10-05', '2026-10-05 17:02:19', 'SALIDA', 'ROSTRO', 2, -0.2058480, -78.4949691, 15.54, 4.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 18:02:19'),
(112, 13, '2026-10-05', '2026-10-05 19:00:27', 'SALIDA', 'ROSTRO', 2, -0.2058557, -78.4950357, 100.00, 4.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:00:27'),
(113, 7, '2026-10-05', '2026-10-05 19:00:34', 'SALIDA', 'ROSTRO', 2, -0.2058574, -78.4950043, 16.56, 3.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:00:34'),
(114, 8, '2026-10-05', '2026-10-05 19:00:41', 'SALIDA', 'ROSTRO', 2, -0.2058692, -78.4950197, 100.00, 5.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:00:41'),
(115, 6, '2026-10-05', '2026-10-05 19:01:22', 'SALIDA', 'ROSTRO', 2, -0.2058516, -78.4950145, 13.23, 2.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:01:22'),
(116, 9, '2026-10-05', '2026-10-05 19:01:27', 'SALIDA', 'ROSTRO', 2, -0.2059121, -78.4948862, 12.86, 16.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:01:27'),
(117, 4, '2026-10-05', '2026-10-05 19:02:06', 'SALIDA', 'ROSTRO', 2, -0.2058193, -78.4950032, 15.06, 0.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:02:06'),
(118, 10, '2026-10-05', '2026-10-05 19:04:21', 'SALIDA', 'ROSTRO', 2, -0.2058591, -78.4950325, 14.73, 4.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-05 20:04:21'),
(119, 13, '2026-10-06', '2026-10-06 06:39:59', 'ENTRADA', 'ROSTRO', 2, -0.2058070, -78.4950837, 14.82, 8.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 07:39:59'),
(120, 8, '2026-10-06', '2026-10-06 06:46:58', 'ENTRADA', 'ROSTRO', 2, -0.2058800, -78.4950165, 100.00, 6.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 07:46:58'),
(121, 9, '2026-10-06', '2026-10-06 06:48:22', 'ENTRADA', 'ROSTRO', 2, -0.2058516, -78.4949836, 21.53, 3.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 07:48:22'),
(122, 7, '2026-10-06', '2026-10-06 07:00:04', 'ENTRADA', 'ROSTRO', 2, -0.2058613, -78.4950285, 13.92, 4.63, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 08:00:04'),
(123, 10, '2026-10-06', '2026-10-06 07:03:42', 'ENTRADA', 'ROSTRO', 2, -0.2058833, -78.4949616, 12.98, 8.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 08:03:42'),
(124, 6, '2026-10-06', '2026-10-06 07:08:40', 'ENTRADA', 'ROSTRO', 2, -0.2060369, -78.4950473, 21.83, 23.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 08:08:40'),
(125, 14, '2026-10-06', '2026-10-06 08:01:28', 'ENTRADA', 'ROSTRO', 2, -0.2058702, -78.4950741, 15.35, 9.02, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 09:01:28'),
(126, 11, '2026-10-06', '2026-10-06 11:01:01', 'ENTRADA', 'ROSTRO', 2, -0.2058667, -78.4950078, 17.09, 4.49, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 12:01:01'),
(127, 4, '2026-10-06', '2026-10-06 11:54:31', 'ENTRADA', 'ROSTRO', 2, -0.2058731, -78.4950666, 13.84, 8.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 12:54:31'),
(128, 14, '2026-10-06', '2026-10-06 12:33:06', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058437, -78.4950274, 15.48, 3.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 13:33:06'),
(129, 14, '2026-10-06', '2026-10-06 13:31:48', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059227, -78.4953314, 29.76, 37.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 14:31:48'),
(130, 6, '2026-10-06', '2026-10-06 14:10:17', 'SALIDA', 'ROSTRO', 2, -0.2058676, -78.4950791, 13.21, 9.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 15:10:17'),
(131, 13, '2026-10-06', '2026-10-06 14:10:37', 'SALIDA', 'ROSTRO', 2, -0.2059216, -78.4951592, 100.00, 20.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 15:10:37'),
(132, 8, '2026-10-06', '2026-10-06 15:02:36', 'SALIDA', 'ROSTRO', 2, -0.2059003, -78.4950130, 39.22, 8.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 16:02:36'),
(133, 10, '2026-10-06', '2026-10-06 15:05:16', 'SALIDA', 'ROSTRO', 2, -0.2059054, -78.4949790, 29.59, 9.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 16:05:16'),
(134, 7, '2026-10-06', '2026-10-06 15:23:33', 'SALIDA', 'ROSTRO', 2, -0.2058470, -78.4950117, 17.58, 2.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 16:23:33'),
(135, 14, '2026-10-06', '2026-10-06 17:02:01', 'SALIDA', 'ROSTRO', 2, -0.2058611, -78.4950285, 17.89, 4.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 18:02:01'),
(136, 9, '2026-10-06', '2026-10-06 17:53:19', 'SALIDA', 'ROSTRO', 2, -0.2058692, -78.4950143, 17.90, 4.85, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 18:53:19'),
(137, 4, '2026-10-06', '2026-10-06 19:02:08', 'SALIDA', 'ROSTRO', 2, -0.2058630, -78.4950438, 12.96, 5.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 20:02:08'),
(138, 11, '2026-10-06', '2026-10-06 19:03:06', 'SALIDA', 'ROSTRO', 2, -0.2055295, -78.4945473, 15.00, 60.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-06 20:03:06'),
(139, 4, '2026-10-07', '2026-10-07 06:58:23', 'ENTRADA', 'ROSTRO', 2, -0.2058854, -78.4951396, 20.63, 16.26, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 07:58:23'),
(140, 10, '2026-10-07', '2026-10-07 06:59:37', 'ENTRADA', 'ROSTRO', 2, -0.2058547, -78.4950170, 12.35, 3.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 07:59:37'),
(141, 11, '2026-10-07', '2026-10-07 07:00:07', 'ENTRADA', 'ROSTRO', 2, -0.2058612, -78.4951014, 19.73, 11.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 08:00:07'),
(142, 12, '2026-10-07', '2026-10-07 07:00:46', 'ENTRADA', 'ROSTRO', 2, -0.2058485, -78.4950715, 12.04, 7.71, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 08:00:46'),
(143, 3, '2026-10-07', '2026-10-07 07:01:34', 'ENTRADA', 'ROSTRO', 2, -0.2058905, -78.4950166, 24.52, 7.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 08:01:34'),
(144, 14, '2026-10-07', '2026-10-07 08:11:57', 'ENTRADA', 'ROSTRO', 2, -0.2058537, -78.4950690, 13.35, 7.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 09:11:57'),
(145, 9, '2026-10-07', '2026-10-07 11:06:04', 'ENTRADA', 'ROSTRO', 2, -0.2058487, -78.4950056, 16.66, 2.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:06:04'),
(146, 8, '2026-10-07', '2026-10-07 11:50:54', 'ENTRADA', 'ROSTRO', 2, -0.2059346, -78.4950640, 100.00, 13.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:50:54'),
(147, 13, '2026-10-07', '2026-10-07 11:52:18', 'ENTRADA', 'ROSTRO', 2, -0.2057358, -78.4950245, 34.40, 10.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:52:18'),
(148, 6, '2026-10-07', '2026-10-07 11:58:19', 'ENTRADA', 'ROSTRO', 2, -0.2059756, -78.4949915, 5.70, 16.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 12:58:19'),
(149, 7, '2026-10-07', '2026-10-07 12:02:17', 'ENTRADA', 'ROSTRO', 2, -0.2059085, -78.4950482, 19.96, 10.27, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 13:02:17'),
(150, 14, '2026-10-07', '2026-10-07 12:35:22', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058693, -78.4950509, 61.71, 6.92, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 13:35:22'),
(151, 14, '2026-10-07', '2026-10-07 13:24:45', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058665, -78.4950467, 33.98, 6.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 14:24:45'),
(152, 12, '2026-10-07', '2026-10-07 14:01:55', 'SALIDA', 'ROSTRO', 2, -0.2058606, -78.4950322, 21.57, 4.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:01:55'),
(153, 3, '2026-10-07', '2026-10-07 14:02:05', 'SALIDA', 'ROSTRO', 2, -0.2058318, -78.4950115, 15.73, 0.88, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:02:05'),
(154, 4, '2026-10-07', '2026-10-07 14:02:06', 'SALIDA', 'ROSTRO', 2, -0.2058647, -78.4950248, 15.74, 4.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:02:06'),
(155, 11, '2026-10-07', '2026-10-07 14:02:16', 'SALIDA', 'ROSTRO', 2, -0.2058601, -78.4950363, 20.00, 5.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:02:16'),
(156, 10, '2026-10-07', '2026-10-07 14:58:31', 'SALIDA', 'ROSTRO', 2, -0.2058579, -78.4950239, 16.61, 4.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 15:58:31'),
(157, 14, '2026-10-07', '2026-10-07 17:05:04', 'SALIDA', 'ROSTRO', 2, -0.2058858, -78.4950804, 14.10, 10.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 18:05:04'),
(158, 8, '2026-10-07', '2026-10-07 19:00:14', 'SALIDA', 'ROSTRO', 2, -0.2058569, -78.4950316, 39.42, 4.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:00:14'),
(159, 13, '2026-10-07', '2026-10-07 19:00:33', 'SALIDA', 'ROSTRO', 2, -0.2058872, -78.4949910, 100.00, 6.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:00:33'),
(160, 6, '2026-10-07', '2026-10-07 19:01:07', 'SALIDA', 'ROSTRO', 2, -0.2058379, -78.4950140, 13.22, 1.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:01:07'),
(161, 7, '2026-10-07', '2026-10-07 19:01:09', 'SALIDA', 'ROSTRO', 2, -0.2058547, -78.4950261, 17.16, 3.87, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:01:09'),
(162, 9, '2026-10-07', '2026-10-07 19:01:20', 'SALIDA', 'ROSTRO', 2, -0.2058560, -78.4950236, 66.18, 3.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-07 20:01:20'),
(163, 8, '2026-10-08', '2026-10-08 06:28:12', 'ENTRADA', 'ROSTRO', 2, -0.2058604, -78.4950380, 4.25, 5.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:28:12'),
(164, 13, '2026-10-08', '2026-10-08 06:46:07', 'ENTRADA', 'ROSTRO', 2, -0.2058721, -78.4950792, 13.09, 9.62, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:46:07'),
(165, 10, '2026-10-08', '2026-10-08 06:46:37', 'ENTRADA', 'ROSTRO', 2, -0.2058612, -78.4950368, 14.85, 5.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:46:37'),
(166, 9, '2026-10-08', '2026-10-08 06:50:19', 'ENTRADA', 'ROSTRO', 2, -0.2059008, -78.4949527, 23.59, 10.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:50:19'),
(167, 5, '2026-10-08', '2026-10-08 06:52:32', 'ENTRADA', 'ROSTRO', 2, -0.2058948, -78.4949797, 17.67, 8.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:52:32'),
(168, 6, '2026-10-08', '2026-10-08 06:56:37', 'ENTRADA', 'ROSTRO', 2, -0.2060272, -78.4950891, 21.18, 24.17, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 07:56:37'),
(169, 7, '2026-10-08', '2026-10-08 07:13:01', 'ENTRADA', 'ROSTRO', 2, -0.2057692, -78.4953114, 15.47, 34.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 08:13:01'),
(170, 14, '2026-10-08', '2026-10-08 07:58:15', 'ENTRADA', 'ROSTRO', 2, -0.2058325, -78.4950263, 17.33, 2.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 08:58:15'),
(171, 15, '2026-10-08', '2026-10-08 09:58:46', 'ENTRADA', 'ROSTRO', 2, -0.2058462, -78.4950202, 21.07, 2.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 10:58:46'),
(172, 4, '2026-10-08', '2026-10-08 11:56:34', 'ENTRADA', 'ROSTRO', 2, -0.2058599, -78.4950882, 14.27, 9.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 12:56:34'),
(173, 3, '2026-10-08', '2026-10-08 11:57:09', 'ENTRADA', 'ROSTRO', 2, -0.2058530, -78.4950146, 15.43, 3.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 12:57:09'),
(174, 11, '2026-10-08', '2026-10-08 11:58:06', 'ENTRADA', 'ROSTRO', 2, -0.2059391, -78.4949728, 19.06, 13.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 12:58:06'),
(175, 12, '2026-10-08', '2026-10-08 12:00:10', 'ENTRADA', 'ROSTRO', 2, -0.2057096, -78.4950067, 5.62, 12.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 13:00:10'),
(176, 14, '2026-10-08', '2026-10-08 12:55:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058237, -78.4949775, 14.77, 3.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 13:55:32'),
(177, 15, '2026-10-08', '2026-10-08 12:56:14', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058579, -78.4950014, 94.00, 3.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 13:56:14'),
(178, 15, '2026-10-08', '2026-10-08 13:12:50', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058036, -78.4949470, 95.00, 7.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 14:12:50'),
(179, 14, '2026-10-08', '2026-10-08 13:47:39', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058489, -78.4950357, 18.90, 4.16, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 14:47:39'),
(180, 7, '2026-10-08', '2026-10-08 14:05:27', 'SALIDA', 'ROSTRO', 2, -0.2058646, -78.4950330, 20.00, 5.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:05:27'),
(181, 6, '2026-10-08', '2026-10-08 14:11:02', 'SALIDA', 'ROSTRO', 2, -0.2058708, -78.4950348, 15.93, 5.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:11:02'),
(182, 13, '2026-10-08', '2026-10-08 14:11:24', 'SALIDA', 'ROSTRO', 2, -0.2058615, -78.4949974, 100.00, 4.01, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:11:24'),
(183, 8, '2026-10-08', '2026-10-08 14:11:32', 'SALIDA', 'ROSTRO', 2, -0.2058566, -78.4950362, 48.95, 4.76, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 15:11:32'),
(184, 10, '2026-10-08', '2026-10-08 16:11:21', 'SALIDA', 'ROSTRO', 2, -0.2058543, -78.4949838, 16.69, 3.95, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 17:11:21'),
(185, 14, '2026-10-08', '2026-10-08 17:02:57', 'SALIDA', 'ROSTRO', 2, -0.2058504, -78.4950158, 18.28, 2.89, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 18:02:57'),
(186, 15, '2026-10-08', '2026-10-08 17:03:12', 'SALIDA', 'ROSTRO', 2, -0.2059240, -78.4949805, 88.00, 11.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 18:03:12'),
(187, 9, '2026-10-08', '2026-10-08 17:04:21', 'SALIDA', 'ROSTRO', 2, -0.2058507, -78.4950262, 14.43, 3.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 18:04:21'),
(188, 4, '2026-10-08', '2026-10-08 19:01:15', 'SALIDA', 'ROSTRO', 2, -0.2058198, -78.4949768, 16.30, 3.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:15'),
(189, 3, '2026-10-08', '2026-10-08 19:01:21', 'SALIDA', 'ROSTRO', 2, -0.2058279, -78.4949714, 15.03, 3.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:21'),
(190, 12, '2026-10-08', '2026-10-08 19:01:30', 'SALIDA', 'ROSTRO', 2, -0.2058321, -78.4949759, 14.76, 3.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:30'),
(191, 11, '2026-10-08', '2026-10-08 19:01:36', 'SALIDA', 'ROSTRO', 2, -0.2057575, -78.4951076, 2.32, 13.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-08 20:01:36'),
(192, 1, '2026-10-09', '2026-10-09 07:58:51', 'ENTRADA', 'ROSTRO', 3, -0.4686752, -78.5835614, 11.80, 8.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 08:58:51'),
(193, 13, '2026-10-09', '2026-10-09 08:01:07', 'ENTRADA', 'ROSTRO', 2, -0.2066282, -78.4952136, 30.78, 92.10, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:01:07'),
(194, 10, '2026-10-09', '2026-10-09 08:03:22', 'ENTRADA', 'ROSTRO', 2, -0.2058679, -78.4950131, 14.27, 4.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:22'),
(195, 8, '2026-10-09', '2026-10-09 08:03:28', 'ENTRADA', 'ROSTRO', 2, -0.2058584, -78.4950210, 16.36, 3.94, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:28'),
(196, 9, '2026-10-09', '2026-10-09 08:03:33', 'ENTRADA', 'ROSTRO', 2, -0.2058745, -78.4950208, 10.09, 5.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:33'),
(197, 11, '2026-10-09', '2026-10-09 08:03:38', 'ENTRADA', 'ROSTRO', 2, -0.2058860, -78.4950169, 16.98, 6.74, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:38'),
(198, 7, '2026-10-09', '2026-10-09 08:03:56', 'ENTRADA', 'ROSTRO', 2, -0.2058887, -78.4950067, 8.80, 6.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:03:56'),
(199, 6, '2026-10-09', '2026-10-09 08:04:32', 'ENTRADA', 'ROSTRO', 2, -0.2058540, -78.4950146, 8.64, 3.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:04:32'),
(200, 12, '2026-10-09', '2026-10-09 08:08:44', 'ENTRADA', 'ROSTRO', 2, -0.2058864, -78.4950640, 4.14, 9.29, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:08:44'),
(201, 3, '2026-10-09', '2026-10-09 08:09:50', 'ENTRADA', 'ROSTRO', 2, -0.2058325, -78.4950033, 15.60, 0.73, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 09:09:50'),
(202, 12, '2026-10-09', '2026-10-09 12:01:18', 'SALIDA', 'ROSTRO', 2, -0.2059383, -78.4949254, 22.09, 15.32, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:01:18'),
(203, 3, '2026-10-09', '2026-10-09 12:01:46', 'SALIDA', 'ROSTRO', 2, -0.2058964, -78.4950018, 20.06, 7.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:01:46'),
(204, 11, '2026-10-09', '2026-10-09 12:01:58', 'SALIDA', 'ROSTRO', 2, -0.2058416, -78.4949695, 18.88, 4.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:01:58'),
(205, 4, '2026-10-09', '2026-10-09 12:02:38', 'ENTRADA', 'ROSTRO', 2, -0.2058350, -78.4949776, 15.27, 3.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:02:38'),
(206, 6, '2026-10-09', '2026-10-09 12:46:06', 'SALIDA', 'ROSTRO', 2, -0.2058455, -78.4950115, 17.92, 2.22, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 13:46:06'),
(207, 7, '2026-10-09', '2026-10-09 13:11:51', 'SALIDA', 'ROSTRO', 2, -0.2058746, -78.4950104, 10.67, 5.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 14:11:51'),
(208, 10, '2026-10-09', '2026-10-09 13:15:37', 'SALIDA', 'ROSTRO', 2, -0.2058893, -78.4950181, 16.85, 7.13, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 14:15:37'),
(209, 9, '2026-10-09', '2026-10-09 13:15:51', 'SALIDA', 'ROSTRO', 2, -0.2058737, -78.4950711, 20.13, 8.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-09 14:15:51'),
(210, 5, '2026-10-12', '2026-10-12 06:41:24', 'ENTRADA', 'ROSTRO', 2, -0.2058680, -78.4950211, 15.36, 4.93, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:41:24'),
(211, 8, '2026-10-12', '2026-10-12 06:41:29', 'ENTRADA', 'ROSTRO', 2, -0.2058548, -78.4950508, 16.74, 5.91, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:41:29'),
(212, 15, '2026-10-12', '2026-10-12 06:45:13', 'ENTRADA', 'ROSTRO', 2, -0.2058785, -78.4949904, 92.00, 6.04, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:45:13'),
(213, 13, '2026-10-12', '2026-10-12 06:49:10', 'ENTRADA', 'ROSTRO', 2, -0.2058433, -78.4950964, 14.84, 10.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:49:10'),
(214, 9, '2026-10-12', '2026-10-12 06:51:14', 'ENTRADA', 'ROSTRO', 2, -0.2058512, -78.4949857, 17.47, 3.55, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:51:14'),
(215, 10, '2026-10-12', '2026-10-12 06:54:52', 'ENTRADA', 'ROSTRO', 2, -0.2058788, -78.4950053, 17.34, 5.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:54:52'),
(216, 7, '2026-10-12', '2026-10-12 06:56:41', 'ENTRADA', 'ROSTRO', 2, -0.2058479, -78.4951981, 12.07, 21.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 07:56:41'),
(217, 6, '2026-10-12', '2026-10-12 07:05:02', 'ENTRADA', 'ROSTRO', 2, -0.2058611, -78.4950841, 14.73, 9.52, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 08:05:02'),
(218, 14, '2026-10-12', '2026-10-12 07:57:45', 'ENTRADA', 'ROSTRO', 2, -0.2058212, -78.4949948, 57.65, 1.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 08:57:45'),
(219, 4, '2026-10-12', '2026-10-12 11:50:53', 'ENTRADA', 'ROSTRO', 2, -0.2058455, -78.4950271, 13.66, 3.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 12:50:53'),
(220, 11, '2026-10-12', '2026-10-12 11:51:02', 'ENTRADA', 'ROSTRO', 2, -0.2058448, -78.4950090, 19.12, 2.08, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 12:51:02'),
(221, 12, '2026-10-12', '2026-10-12 11:52:13', 'ENTRADA', 'ROSTRO', 2, -0.2057153, -78.4949104, 14.15, 16.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 12:52:13'),
(222, 3, '2026-10-12', '2026-10-12 12:04:18', 'ENTRADA', 'ROSTRO', 2, -0.2058808, -78.4950239, 16.91, 6.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:04:18'),
(223, 14, '2026-10-12', '2026-10-12 12:34:30', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058460, -78.4950278, 16.26, 3.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:34:30'),
(224, 15, '2026-10-12', '2026-10-12 12:41:01', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2057650, -78.4949175, 89.00, 11.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:41:01'),
(225, 15, '2026-10-12', '2026-10-12 12:59:29', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2057650, -78.4949175, 89.00, 11.96, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 13:59:29'),
(226, 14, '2026-10-12', '2026-10-12 13:27:25', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058294, -78.4950221, 13.74, 1.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 14:27:25'),
(227, 6, '2026-10-12', '2026-10-12 14:10:27', 'SALIDA', 'ROSTRO', 2, -0.2058957, -78.4950341, 18.74, 8.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 15:10:27'),
(228, 13, '2026-10-12', '2026-10-12 14:12:38', 'SALIDA', 'ROSTRO', 2, -0.2058633, -78.4950239, 24.71, 4.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 15:12:38'),
(229, 5, '2026-10-12', '2026-10-12 15:50:59', 'SALIDA', 'ROSTRO', 2, -0.2058765, -78.4950048, 16.39, 5.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 16:50:59'),
(230, 1, '2026-10-12', '2026-10-12 16:01:36', 'ENTRADA', 'ROSTRO', 3, -0.4686620, -78.5835661, 13.29, 9.66, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 17:01:36'),
(231, 10, '2026-10-12', '2026-10-12 16:22:26', 'SALIDA', 'ROSTRO', 2, -0.2058628, -78.4950223, 15.69, 4.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 17:22:26'),
(232, 7, '2026-10-12', '2026-10-12 16:44:31', 'SALIDA', 'ROSTRO', 2, -0.2058568, -78.4951215, 16.44, 13.30, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 17:44:31'),
(233, 15, '2026-10-12', '2026-10-12 17:02:00', 'SALIDA', 'ROSTRO', 2, -0.2058743, -78.4949854, 88.00, 5.79, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 18:02:00'),
(234, 9, '2026-10-12', '2026-10-12 17:04:12', 'SALIDA', 'ROSTRO', 2, -0.2058653, -78.4950296, 16.41, 5.07, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 18:04:12'),
(235, 14, '2026-10-12', '2026-10-12 17:04:43', 'SALIDA', 'ROSTRO', 2, -0.2058767, -78.4950333, 15.71, 6.37, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 18:04:43'),
(236, 12, '2026-10-12', '2026-10-12 19:01:32', 'SALIDA', 'ROSTRO', 2, -0.2058583, -78.4950419, 14.95, 5.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:32'),
(237, 4, '2026-10-12', '2026-10-12 19:01:38', 'SALIDA', 'ROSTRO', 2, -0.2058930, -78.4951198, 7.06, 14.68, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:38'),
(238, 3, '2026-10-12', '2026-10-12 19:01:39', 'SALIDA', 'ROSTRO', 2, -0.2058865, -78.4950198, 15.95, 6.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:39'),
(239, 11, '2026-10-12', '2026-10-12 19:01:43', 'SALIDA', 'ROSTRO', 2, -0.2058735, -78.4951573, 15.00, 17.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-12 20:01:43'),
(240, 4, '2026-10-13', '2026-10-13 06:53:20', 'ENTRADA', 'ROSTRO', 2, -0.2058585, -78.4950184, 17.36, 3.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 07:53:20'),
(241, 12, '2026-10-13', '2026-10-13 06:59:48', 'ENTRADA', 'ROSTRO', 2, -0.2058767, -78.4949019, 16.71, 12.84, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 07:59:48'),
(242, 15, '2026-10-13', '2026-10-13 06:59:53', 'ENTRADA', 'ROSTRO', 2, -0.2059129, -78.4949805, 97.00, 10.03, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 07:59:53'),
(243, 11, '2026-10-13', '2026-10-13 07:01:42', 'ENTRADA', 'ROSTRO', 2, -0.2058156, -78.4949691, 13.61, 4.25, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 08:01:42'),
(244, 14, '2026-10-13', '2026-10-13 08:09:39', 'ENTRADA', 'ROSTRO', 2, -0.2058636, -78.4950920, 15.20, 10.44, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 09:09:39'),
(245, 9, '2026-10-13', '2026-10-13 08:15:39', 'ENTRADA', 'ROSTRO', 2, -0.2059120, -78.4949844, 25.59, 9.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 09:15:39'),
(246, 8, '2026-10-13', '2026-10-13 11:39:07', 'ENTRADA', 'ROSTRO', 2, -0.2059397, -78.4951031, 25.42, 16.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 12:39:07'),
(247, 10, '2026-10-13', '2026-10-13 11:52:26', 'ENTRADA', 'ROSTRO', 2, -0.2059209, -78.4951321, 29.52, 17.54, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 12:52:26'),
(248, 5, '2026-10-13', '2026-10-13 11:52:29', 'ENTRADA', 'ROSTRO', 2, -0.2058915, -78.4950039, 17.95, 7.24, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 12:52:29'),
(249, 6, '2026-10-13', '2026-10-13 12:02:46', 'ENTRADA', 'ROSTRO', 2, -0.2064309, -78.4952705, 15.95, 73.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 13:02:46'),
(250, 13, '2026-10-13', '2026-10-13 12:04:28', 'ENTRADA', 'ROSTRO', 2, -0.2058694, -78.4949375, 20.70, 8.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 13:04:28'),
(251, 7, '2026-10-13', '2026-10-13 12:16:30', 'ENTRADA', 'ROSTRO', 2, -0.2058772, -78.4950304, 20.29, 6.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 13:16:30'),
(252, 14, '2026-10-13', '2026-10-13 13:06:42', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058289, -78.4950115, 14.94, 0.69, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 14:06:42'),
(253, 15, '2026-10-13', '2026-10-13 13:07:48', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058216, -78.4949961, 93.00, 1.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 14:07:48'),
(254, 15, '2026-10-13', '2026-10-13 13:43:26', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058216, -78.4949961, 93.00, 1.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 14:43:26'),
(255, 14, '2026-10-13', '2026-10-13 14:00:10', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058626, -78.4950409, 18.27, 5.61, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:00:10'),
(256, 12, '2026-10-13', '2026-10-13 14:01:41', 'SALIDA', 'ROSTRO', 2, -0.2058563, -78.4950310, 15.81, 4.35, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:01:41'),
(257, 4, '2026-10-13', '2026-10-13 14:07:52', 'SALIDA', 'ROSTRO', 2, -0.2058195, -78.4949843, 15.99, 2.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:07:52'),
(258, 11, '2026-10-13', '2026-10-13 14:07:58', 'SALIDA', 'ROSTRO', 2, -0.2058195, -78.4949843, 15.99, 2.51, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 15:07:58'),
(259, 15, '2026-10-13', '2026-10-13 17:02:44', 'SALIDA', 'ROSTRO', 2, -0.2058938, -78.4949810, 88.00, 7.98, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 18:02:44'),
(260, 14, '2026-10-13', '2026-10-13 17:07:33', 'SALIDA', 'ROSTRO', 2, -0.2058629, -78.4950248, 20.15, 4.58, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 18:07:33'),
(261, 8, '2026-10-13', '2026-10-13 19:00:29', 'SALIDA', 'ROSTRO', 2, -0.2058226, -78.4949733, 100.00, 3.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:00:29'),
(262, 13, '2026-10-13', '2026-10-13 19:00:39', 'SALIDA', 'ROSTRO', 2, -0.2058767, -78.4950245, 100.00, 5.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:00:39'),
(263, 10, '2026-10-13', '2026-10-13 19:00:57', 'SALIDA', 'ROSTRO', 2, -0.2058607, -78.4950056, 16.29, 3.81, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:00:57'),
(264, 9, '2026-10-13', '2026-10-13 19:01:10', 'SALIDA', 'ROSTRO', 2, -0.2059113, -78.4950089, 16.51, 9.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:01:10'),
(265, 5, '2026-10-13', '2026-10-13 19:01:13', 'SALIDA', 'ROSTRO', 2, -0.2058684, -78.4950180, 7.72, 4.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:01:13'),
(266, 7, '2026-10-13', '2026-10-13 19:02:17', 'SALIDA', 'ROSTRO', 2, -0.2058320, -78.4949914, 6.82, 1.72, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:02:17'),
(267, 6, '2026-10-13', '2026-10-13 19:02:39', 'SALIDA', 'ROSTRO', 2, -0.2058552, -78.4950064, 14.73, 3.20, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-13 20:02:39'),
(268, 15, '2026-10-14', '2026-10-14 06:19:33', 'ENTRADA', 'ROSTRO', 2, -0.2059240, -78.4949805, 88.00, 11.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:19:33'),
(269, 5, '2026-10-14', '2026-10-14 06:20:00', 'ENTRADA', 'ROSTRO', 2, -0.2058726, -78.4950209, 16.93, 5.40, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:20:00'),
(270, 13, '2026-10-14', '2026-10-14 06:42:23', 'ENTRADA', 'ROSTRO', 2, -0.2058655, -78.4949710, 18.55, 5.82, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:42:23'),
(271, 8, '2026-10-14', '2026-10-14 06:42:58', 'ENTRADA', 'ROSTRO', 2, -0.2058720, -78.4950959, 100.00, 11.23, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:42:58'),
(272, 9, '2026-10-14', '2026-10-14 06:43:07', 'ENTRADA', 'ROSTRO', 2, -0.2058187, -78.4950283, 25.93, 2.64, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:43:07'),
(273, 10, '2026-10-14', '2026-10-14 06:49:16', 'ENTRADA', 'ROSTRO', 2, -0.2060399, -78.4951725, 15.01, 30.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:49:16'),
(274, 6, '2026-10-14', '2026-10-14 06:56:50', 'ENTRADA', 'ROSTRO', 2, -0.2063896, -78.4956259, 26.77, 93.15, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 07:56:50'),
(275, 7, '2026-10-14', '2026-10-14 07:00:01', 'ENTRADA', 'ROSTRO', 2, -0.2058777, -78.4950194, 18.29, 5.90, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 08:00:01'),
(276, 14, '2026-10-14', '2026-10-14 07:57:30', 'ENTRADA', 'ROSTRO', 2, -0.2058487, -78.4951066, 14.04, 11.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 08:57:30'),
(277, 4, '2026-10-14', '2026-10-14 10:54:52', 'ENTRADA', 'ROSTRO', 2, -0.2058523, -78.4951024, 14.95, 11.12, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 11:54:52'),
(278, 11, '2026-10-14', '2026-10-14 10:55:03', 'ENTRADA', 'ROSTRO', 2, -0.2058522, -78.4950990, 14.29, 10.75, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 11:55:03'),
(279, 3, '2026-10-14', '2026-10-14 11:58:38', 'ENTRADA', 'ROSTRO', 2, -0.2058414, -78.4950059, 16.08, 1.67, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 12:58:38'),
(280, 12, '2026-10-14', '2026-10-14 12:00:11', 'ENTRADA', 'ROSTRO', 2, -0.2058222, -78.4949743, 15.42, 3.53, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 13:00:11'),
(281, 13, '2026-10-14', '2026-10-14 13:03:07', 'SALIDA', 'ROSTRO', 2, -0.2058323, -78.4949852, 15.71, 2.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 14:03:07'),
(282, 7, '2026-10-14', '2026-10-14 14:10:40', 'SALIDA', 'ROSTRO', 2, -0.2058305, -78.4949948, 16.67, 1.31, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:10:40'),
(283, 6, '2026-10-14', '2026-10-14 14:12:49', 'SALIDA', 'ROSTRO', 2, -0.2058685, -78.4950505, 17.37, 6.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:12:49'),
(284, 5, '2026-10-14', '2026-10-14 14:19:59', 'SALIDA', 'ROSTRO', 2, -0.2058843, -78.4950378, 16.61, 7.36, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:19:59'),
(285, 14, '2026-10-14', '2026-10-14 14:45:51', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2059114, -78.4952486, 33.09, 28.60, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 15:45:51'),
(286, 10, '2026-10-14', '2026-10-14 15:03:17', 'SALIDA', 'ROSTRO', 2, -0.2058743, -78.4950160, 15.99, 5.45, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 16:03:17'),
(287, 14, '2026-10-14', '2026-10-14 15:40:28', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2058745, -78.4950329, 20.51, 6.14, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 16:40:28'),
(288, 15, '2026-10-14', '2026-10-14 16:22:32', 'SALIDA_ALMUERZO', 'ROSTRO', 2, -0.2058954, -78.4949931, 114.00, 7.80, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 17:22:32'),
(289, 15, '2026-10-14', '2026-10-14 16:38:20', 'REGRESO_ALMUERZO', 'ROSTRO', 2, -0.2059189, -78.4949933, 102.00, 10.38, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 17:38:20'),
(290, 15, '2026-10-14', '2026-10-14 17:19:00', 'SALIDA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 1, NULL, 'Sistema mantenimiento', '2026-10-14 18:20:15'),
(291, 14, '2026-10-14', '2026-10-14 17:20:00', 'SALIDA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 1, NULL, 'Sistema mantenimiento', '2026-10-14 18:20:29'),
(292, 9, '2026-10-14', '2026-10-14 17:20:00', 'SALIDA', 'MANUAL_ADMIN', NULL, NULL, NULL, NULL, NULL, NULL, 0, 'VALIDA', NULL, 1, NULL, 'Sistema mantenimiento', '2026-10-14 18:20:45'),
(293, 3, '2026-10-14', '2026-10-14 19:01:18', 'SALIDA', 'ROSTRO', 2, -0.2058912, -78.4950205, 18.80, 7.39, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:18'),
(294, 12, '2026-10-14', '2026-10-14 19:01:26', 'SALIDA', 'ROSTRO', 2, -0.2058804, -78.4950124, 15.54, 6.05, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:26'),
(295, 11, '2026-10-14', '2026-10-14 19:01:40', 'SALIDA', 'ROSTRO', 2, -0.2058715, -78.4952077, 4.60, 23.00, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:40'),
(296, 4, '2026-10-14', '2026-10-14 19:01:58', 'SALIDA', 'ROSTRO', 2, -0.2058326, -78.4949716, 16.25, 3.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-14 20:01:58'),
(297, 15, '2026-10-15', '2026-10-15 06:18:08', 'ENTRADA', 'ROSTRO', 2, -0.2058555, -78.4950542, 105.00, 6.28, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:18:08'),
(298, 3, '2026-10-15', '2026-10-15 06:58:47', 'ENTRADA', 'ROSTRO', 2, -0.2058444, -78.4950016, 15.98, 2.06, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:58:47'),
(299, 11, '2026-10-15', '2026-10-15 06:58:53', 'ENTRADA', 'ROSTRO', 2, -0.2058522, -78.4950052, 15.06, 2.86, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:58:53'),
(300, 12, '2026-10-15', '2026-10-15 06:59:13', 'ENTRADA', 'ROSTRO', 2, -0.2058589, -78.4950173, 15.46, 3.83, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 07:59:13'),
(301, 4, '2026-10-15', '2026-10-15 07:07:42', 'ENTRADA', 'ROSTRO', 2, -0.2058548, -78.4950931, 13.55, 10.21, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 08:07:42'),
(302, 14, '2026-10-15', '2026-10-15 07:59:40', 'ENTRADA', 'ROSTRO', 2, -0.2058397, -78.4950991, 13.28, 10.48, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 08:59:40'),
(303, 9, '2026-10-15', '2026-10-15 08:41:04', 'ENTRADA', 'ROSTRO', 2, -0.2058801, -78.4949413, 18.06, 9.33, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 09:41:04'),
(304, 10, '2026-10-15', '2026-10-15 11:15:36', 'ENTRADA', 'ROSTRO', 2, -0.2058699, -78.4950225, 15.83, 5.18, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:15:36'),
(305, 8, '2026-10-15', '2026-10-15 11:31:33', 'ENTRADA', 'ROSTRO', 2, -0.2058820, -78.4951822, 100.00, 20.57, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:31:33'),
(306, 13, '2026-10-15', '2026-10-15 11:47:56', 'ENTRADA', 'ROSTRO', 2, -0.2058671, -78.4953691, 22.41, 40.65, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:47:56'),
(307, 6, '2026-10-15', '2026-10-15 11:59:51', 'ENTRADA', 'ROSTRO', 2, -0.2064257, -78.4956271, 42.81, 95.99, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 12:59:51'),
(308, 5, '2026-10-15', '2026-10-15 12:06:12', 'ENTRADA', 'ROSTRO', 2, -0.2058615, -78.4950335, 20.00, 4.97, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 13:06:12'),
(309, 7, '2026-10-15', '2026-10-15 12:06:37', 'ENTRADA', 'ROSTRO', 2, -0.2058901, -78.4950880, 17.13, 11.56, 1, 1, 'VALIDA', NULL, NULL, NULL, NULL, '2026-10-15 13:06:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_notificaciones`
--

CREATE TABLE `rrhh_notificaciones` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `mensaje` text NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `leida` tinyint(1) DEFAULT 0,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_notificaciones`
--

INSERT INTO `rrhh_notificaciones` (`id`, `id_usuario`, `tipo`, `titulo`, `mensaje`, `url`, `leida`, `fecha`) VALUES
(29, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-12 16:32:49'),
(30, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-12 16:32:49'),
(31, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-12 16:32:49'),
(32, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-12 16:32:54'),
(33, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-12 16:32:54'),
(34, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-12 16:32:54'),
(35, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-13 10:00:02'),
(36, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-13 10:00:02'),
(37, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-13 10:00:02'),
(38, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-13 10:00:18'),
(39, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-13 10:00:18'),
(40, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-13 10:00:18'),
(41, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:35:41'),
(42, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:35:41'),
(43, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:35:41'),
(44, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:35:59'),
(45, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:35:59'),
(46, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:35:59'),
(47, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:36:43'),
(48, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:36:43'),
(49, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:36:43'),
(50, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:37:32'),
(51, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:37:32'),
(52, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:37:32'),
(53, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:40:48'),
(54, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:40:48'),
(55, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:40:48'),
(56, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:46:23'),
(57, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:46:23'),
(58, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:46:23'),
(59, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:47:16'),
(60, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:47:16'),
(61, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:47:16'),
(62, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:48:04'),
(63, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:48:04'),
(64, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:48:04'),
(65, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:51:28'),
(66, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:51:28'),
(67, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:51:28'),
(68, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:52:38'),
(69, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:52:38'),
(70, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:52:38'),
(71, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:55:20'),
(72, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:55:20'),
(73, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 12/10 al 16/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=1', 0, '2026-10-14 17:55:20'),
(74, 3, 'HORARIO_NUEVO', 'Nuevo horario para preparar', 'Empezá a editar el horario de la semana del 19/10 al 23/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=4', 0, '2026-10-16 13:30:47'),
(75, 10, 'HORARIO_NUEVO', 'Nuevo horario para preparar', 'Empezá a editar el horario de la semana del 19/10 al 23/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=4', 0, '2026-10-16 13:30:47'),
(76, 15, 'HORARIO_PENDIENTE_JEFE', 'Horario listo para aprobar', 'Los supervisores terminaron el horario de la semana del 19/10 al 24/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=4', 0, '2026-10-16 14:57:01'),
(77, 17, 'HORARIO_APROBADO', 'Horario aprobado', 'El Jefe de Operaciones aprobó el horario de la semana del 19/10 al 24/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=4', 0, '2026-10-19 07:42:20'),
(78, 3, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 19/10 al 24/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=4', 0, '2026-10-21 13:41:56'),
(79, 10, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 19/10 al 24/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=4', 0, '2026-10-21 13:41:56'),
(80, 15, 'HORARIO_EDITADO_JEFATURA', 'Jefatura General editó el horario', 'Se modificó el horario de la semana del 19/10 al 24/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=4', 0, '2026-10-21 13:41:56'),
(81, 3, 'HORARIO_NUEVO', 'Nuevo horario para preparar', 'Empezá a editar el horario de la semana del 26/10 al 31/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=5', 0, '2026-10-23 12:55:51'),
(82, 10, 'HORARIO_NUEVO', 'Nuevo horario para preparar', 'Empezá a editar el horario de la semana del 26/10 al 31/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=5', 0, '2026-10-23 12:55:51'),
(83, 15, 'HORARIO_PENDIENTE_JEFE', 'Horario listo para aprobar', 'Los supervisores terminaron el horario de la semana del 26/10 al 31/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=5', 0, '2026-10-25 18:13:57'),
(84, 17, 'HORARIO_APROBADO', 'Horario aprobado', 'El Jefe de Operaciones aprobó el horario de la semana del 26/10 al 31/10.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=5', 0, '2026-10-26 07:54:00'),
(85, 3, 'HORARIO_NUEVO', 'Nuevo horario para preparar', 'Empezá a editar el horario de la semana del 02/11 al 07/11.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=6', 0, '2026-10-30 15:53:06'),
(86, 10, 'HORARIO_NUEVO', 'Nuevo horario para preparar', 'Empezá a editar el horario de la semana del 02/11 al 07/11.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=6', 0, '2026-10-30 15:53:06'),
(87, 3, 'HORARIO_NUEVO', 'Nuevo horario para preparar', 'Empezá a editar el horario de la semana del 16/11 al 21/11.', '/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=7', 0, '2026-11-09 08:20:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_permisos_horario`
--

CREATE TABLE `rrhh_permisos_horario` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_permiso` date NOT NULL,
  `tipo` enum('ENTRADA','SALIDA','AMBOS') NOT NULL,
  `hora_entrada_nueva` time DEFAULT NULL,
  `hora_salida_nueva` time DEFAULT NULL,
  `minutos_permiso` int(11) NOT NULL DEFAULT 0,
  `motivo` varchar(255) NOT NULL,
  `detalle` text DEFAULT NULL,
  `estado` enum('PENDIENTE','APROBADO','RECHAZADO') NOT NULL DEFAULT 'PENDIENTE',
  `solicitado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `aprobado_por_usuario` int(11) DEFAULT NULL,
  `aprobado_en` datetime DEFAULT NULL,
  `comentario_aprobacion` text DEFAULT NULL,
  `motivo_rechazo` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rrhh_permisos_horario`
--

INSERT INTO `rrhh_permisos_horario` (`id`, `usuario_id`, `fecha_permiso`, `tipo`, `hora_entrada_nueva`, `hora_salida_nueva`, `minutos_permiso`, `motivo`, `detalle`, `estado`, `solicitado_en`, `aprobado_por_usuario`, `aprobado_en`, `comentario_aprobacion`, `motivo_rechazo`, `created_at`, `updated_at`) VALUES
(2, 1, '2026-10-15', 'ENTRADA', '09:00:00', NULL, 60, 'Cita medica', NULL, 'APROBADO', '2026-10-14 09:04:22', 1, '2026-10-14 09:30:57', NULL, NULL, '2026-10-14 09:04:22', '2026-10-14 09:30:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_rostros`
--

CREATE TABLE `rrhh_rostros` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `descriptor_json` longtext NOT NULL,
  `capturas` int(11) NOT NULL DEFAULT 3,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_enrolamiento` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `rrhh_rostros`
--

INSERT INTO `rrhh_rostros` (`id`, `usuario_id`, `descriptor_json`, `capturas`, `activo`, `fecha_enrolamiento`, `fecha_actualizacion`) VALUES
(1, 1, '[[-0.13730745017528533935546875,0.1261169910430908203125,0.0683195590972900390625,-0.02674516849219799041748046875,-0.028577171266078948974609375,0.039566934108734130859375,-0.0108298696577548980712890625,-0.14090061187744140625,0.1732104718685150146484375,-0.082552753388881683349609375,0.24489374458789825439453125,0.059321939945220947265625,-0.2263948917388916015625,-0.14338505268096923828125,0.02722250111401081085205078125,0.147409260272979736328125,-0.16130216419696807861328125,-0.11259089410305023193359375,-0.18070866167545318603515625,-0.0478768646717071533203125,-0.090843625366687774658203125,-0.0543262623250484466552734375,0.067735575139522552490234375,0.016900144517421722412109375,-0.090570650994777679443359375,-0.365566551685333251953125,-0.054386503994464874267578125,-0.122879706323146820068359375,0.01099565066397190093994140625,0.009881981648504734039306640625,-0.0438233651220798492431640625,-0.0246339850127696990966796875,-0.1824671924114227294921875,-0.09932036697864532470703125,-0.0136340595781803131103515625,0.065629370510578155517578125,-0.02877547033131122589111328125,0.00962114147841930389404296875,0.15735237300395965576171875,-0.05094312131404876708984375,-0.131354272365570068359375,-0.036886461079120635986328125,0.047603331506252288818359375,0.24953615665435791015625,0.2085285484790802001953125,0.10282342135906219482421875,0.0750105679035186767578125,-0.037317015230655670166015625,0.09402640163898468017578125,-0.21929590404033660888671875,0.105636753141880035400390625,0.091150455176830291748046875,0.17437504231929779052734375,0.037044428288936614990234375,0.079710014164447784423828125,-0.147072136402130126953125,0.0056540481746196746826171875,0.089691750705242156982421875,-0.15914143621921539306640625,0.025000207126140594482421875,0.057410664856433868408203125,0.01313619129359722137451171875,-0.077163018286228179931640625,-0.00939612090587615966796875,0.3091709315776824951171875,0.167282521724700927734375,-0.1354082524776458740234375,-0.12433721125125885009765625,0.16710938513278961181640625,-0.11352622509002685546875,0.00895003788173198699951171875,-0.0001500658690929412841796875,-0.16046319901943206787109375,-0.157931864261627197265625,-0.295920431613922119140625,0.0709486901760101318359375,0.430849134922027587890625,0.12055309116840362548828125,-0.1594270169734954833984375,-0.0586644150316715240478515625,-0.15457887947559356689453125,-0.0196335613727569580078125,0.01903348602354526519775390625,0.0284242592751979827880859375,-0.10723181068897247314453125,-0.0449406541883945465087890625,-0.065257571637630462646484375,0.0069423057138919830322265625,0.16743946075439453125,-0.00964127480983734130859375,-0.029970116913318634033203125,0.1731819808483123779296875,0.0132309086620807647705078125,-0.081173591315746307373046875,-0.033041693270206451416015625,0.012847739271819591522216796875,-0.07931400835514068603515625,0.0556287132203578948974609375,-0.119146920740604400634765625,-9.013526141643524169921875e-5,0.0576193630695343017578125,-0.02988913096487522125244140625,0.076557792723178863525390625,0.071486003696918487548828125,-0.20054011046886444091796875,0.111513294279575347900390625,-0.0067765931598842144012451171875,0.033410139381885528564453125,0.103827573359012603759765625,0.04399769008159637451171875,-0.1401533782482147216796875,-0.13620524108409881591796875,0.170119464397430419921875,-0.21946775913238525390625,0.181649744510650634765625,0.18881945312023162841796875,0.011660002171993255615234375,0.108471818268299102783203125,0.0544260852038860321044921875,0.12014417350292205810546875,0.0268452800810337066650390625,0.076413042843341827392578125,-0.13957448303699493408203125,-0.067468084394931793212890625,0.05349715054035186767578125,-0.071740619838237762451171875,0.069366864860057830810546875,0.06806050240993499755859375],[-0.14603371918201446533203125,0.11183933913707733154296875,0.104127906262874603271484375,-0.01023319922387599945068359375,-0.06747142970561981201171875,-0.006886534392833709716796875,-0.0098721571266651153564453125,-0.18537421524524688720703125,0.192995011806488037109375,-0.117185868322849273681640625,0.2182121574878692626953125,0.0275029353797435760498046875,-0.251689493656158447265625,-0.083192817866802215576171875,0.008383543230593204498291015625,0.15571677684783935546875,-0.15853492915630340576171875,-0.13691549003124237060546875,-0.1746671199798583984375,-0.0465138219296932220458984375,-0.0562986098229885101318359375,-0.0532885827124118804931640625,0.0567423999309539794921875,-0.03377874195575714111328125,-0.0377497971057891845703125,-0.336735069751739501953125,-0.069461412727832794189453125,-0.11752443015575408935546875,0.0544269979000091552734375,0.00089732254855334758758544921875,-0.01422830112278461456298828125,-0.0731653273105621337890625,-0.17011211812496185302734375,-0.092575110495090484619140625,0.0043746493756771087646484375,0.02104602195322513580322265625,-0.02710756845772266387939453125,-0.010017581284046173095703125,0.21872903406620025634765625,-0.06934510171413421630859375,-0.1747555434703826904296875,-0.005915435962378978729248046875,0.00821304880082607269287109375,0.202819168567657470703125,0.19550360739231109619140625,0.08716595172882080078125,8.3185732364654541015625e-5,-0.04817102849483489990234375,0.11021049320697784423828125,-0.22856700420379638671875,0.0733097493648529052734375,0.074355304241180419921875,0.17917190492153167724609375,0.0455339960753917694091796875,0.089116774499416351318359375,-0.19071842730045318603515625,0.04211948812007904052734375,0.108074672520160675048828125,-0.19101907312870025634765625,0.00236948393285274505615234375,0.05464042723178863525390625,-0.08752886950969696044921875,-0.059881724417209625244140625,0.0520601831376552581787109375,0.26763784885406494140625,0.1370607316493988037109375,-0.11129464209079742431640625,-0.096083216369152069091796875,0.15121369063854217529296875,-0.10111485421657562255859375,0.05203567445278167724609375,0.00040733814239501953125,-0.1280139982700347900390625,-0.11206491291522979736328125,-0.2805162966251373291015625,0.02769146859645843505859375,0.4871058166027069091796875,0.06512010097503662109375,-0.22820477187633514404296875,-0.097454957664012908935546875,-0.120217166841030120849609375,0.012509380467236042022705078125,0.053771324455738067626953125,0.01497402600944042205810546875,-0.1126171052455902099609375,-0.102274954319000244140625,-0.0960477888584136962890625,-0.06683187186717987060546875,0.117696382105350494384765625,-0.033852279186248779296875,-0.02777183055877685546875,0.16806447505950927734375,0.028478093445301055908203125,-0.0462501309812068939208984375,-0.005033314228057861328125,0.02099456451833248138427734375,-0.08607794344425201416015625,-0.02451800368726253509521484375,-0.092825472354888916015625,-0.0368879996240139007568359375,0.03057437948882579803466796875,-0.0419504232704639434814453125,0.03939671814441680908203125,0.077538736164569854736328125,-0.2208769023418426513671875,0.11334605515003204345703125,0.0055174529552459716796875,-0.002949542365968227386474609375,0.05259661376476287841796875,0.035016573965549468994140625,-0.051734507083892822265625,-0.10275493562221527099609375,0.1416116058826446533203125,-0.22981035709381103515625,0.19735686480998992919921875,0.21773253381252288818359375,-0.052719958126544952392578125,0.1510503590106964111328125,-0.011544167064130306243896484375,0.07663811743259429931640625,-0.019332230091094970703125,0.09461288154125213623046875,-0.11115501821041107177734375,-0.11073625087738037109375,0.01700953580439090728759765625,-0.0242512486875057220458984375,0.060580335557460784912109375,0.05926091969013214111328125],[-0.1163668334484100341796875,0.134938538074493408203125,0.089984394609928131103515625,-0.0253444127738475799560546875,-0.0504353903234004974365234375,-0.02327183075249195098876953125,-0.048227511346340179443359375,-0.14011524617671966552734375,0.18725235760211944580078125,-0.02198041044175624847412109375,0.178667962551116943359375,0.035595171153545379638671875,-0.202081263065338134765625,-0.078506447374820709228515625,0.011371794156730175018310546875,0.170669496059417724609375,-0.1564967930316925048828125,-0.13511312007904052734375,-0.11471648514270782470703125,0.01148962788283824920654296875,-0.032387398183345794677734375,0.008265294134616851806640625,0.02475189976394176483154296875,0.062871001660823822021484375,-0.06076897680759429931640625,-0.3203385174274444580078125,-0.0301160551607608795166015625,-0.0960471630096435546875,0.0333079583942890167236328125,-0.001921198214404284954071044921875,-0.114876918494701385498046875,-0.0508693754673004150390625,-0.19022209942340850830078125,-0.065941333770751953125,-0.001487757079303264617919921875,0.109299719333648681640625,-0.027703158557415008544921875,-0.01706860773265361785888671875,0.165676116943359375,-0.036493778228759765625,-0.1819590032100677490234375,-0.0001086094416677951812744140625,0.03050016425549983978271484375,0.20644386112689971923828125,0.22717498242855072021484375,0.115506447851657867431640625,0.052684448659420013427734375,-0.070758469402790069580078125,0.073902316391468048095703125,-0.20008750259876251220703125,0.093333303928375244140625,0.080725841224193572998046875,0.14529764652252197265625,0.0392671488225460052490234375,0.052811682224273681640625,-0.231038033962249755859375,-0.0220626927912235260009765625,0.07230885326862335205078125,-0.16012229025363922119140625,0.01640144921839237213134765625,0.046262003481388092041015625,-0.02715707756578922271728515625,-0.075684867799282073974609375,-0.0340959392488002777099609375,0.31162166595458984375,0.120646201074123382568359375,-0.115994714200496673583984375,-0.10892488062381744384765625,0.17239861190319061279296875,-0.1313669383525848388671875,-0.0398033559322357177734375,0.021662890911102294921875,-0.103072993457317352294921875,-0.113412402570247650146484375,-0.315775394439697265625,0.02143668942153453826904296875,0.434324562549591064453125,0.063911862671375274658203125,-0.2563357055187225341796875,-0.0324581824243068695068359375,-0.112063489854335784912109375,0.0224996916949748992919921875,0.074512757360935211181640625,0.005528318695724010467529296875,-0.067028589546680450439453125,-0.0427454523742198944091796875,-0.14033432304859161376953125,-0.066991887986660003662109375,0.19395639002323150634765625,-0.0144282616674900054931640625,0.01027687080204486846923828125,0.1325420439243316650390625,0.049227394163608551025390625,-0.02478460967540740966796875,-0.01901396922767162322998046875,0.0522085390985012054443359375,-0.0353880263864994049072265625,0.0413910485804080963134765625,-0.112672097980976104736328125,-0.0191851966083049774169921875,0.0571400038897991180419921875,-0.022043086588382720947265625,0.02523381449282169342041015625,0.1054125726222991943359375,-0.22791825234889984130859375,0.110493361949920654296875,0.0603230111300945281982421875,0.00274618528783321380615234375,0.085470676422119140625,0.081519730389118194580078125,-0.12703226506710052490234375,-0.13596267998218536376953125,0.1732339560985565185546875,-0.2590902149677276611328125,0.2081179916858673095703125,0.18445320427417755126953125,-0.0278116576373577117919921875,0.12590454518795013427734375,-0.01557561196386814117431640625,0.1593116223812103271484375,-0.03285534679889678955078125,0.051118187606334686279296875,-0.15767429769039154052734375,-0.086760856211185455322265625,0.0533178560435771942138671875,-0.045558609068393707275390625,0.081425510346889495849609375,0.12835149466991424560546875]]', 3, 1, '2026-09-28 21:11:31', NULL),
(4, 16, '[[-0.030973799526691436767578125,0.119229666888713836669921875,-0.007176206447184085845947265625,-0.04844291508197784423828125,-0.0596990250051021575927734375,-0.01954295672476291656494140625,0.058037497103214263916015625,-0.0697915852069854736328125,0.19307982921600341796875,-0.108922950923442840576171875,0.23753418028354644775390625,-0.1143124997615814208984375,-0.26075947284698486328125,0.0540311820805072784423828125,-0.0253538787364959716796875,0.148029863834381103515625,-0.1631993353366851806640625,-0.05803202092647552490234375,-0.18573749065399169921875,-0.061038888990879058837890625,-0.02614224143326282501220703125,0.0401968695223331451416015625,-0.00383632467128336429595947265625,0.0583930127322673797607421875,-0.14909850060939788818359375,-0.3201598227024078369140625,-0.109739489853382110595703125,-0.10847531259059906005859375,0.05413122475147247314453125,-0.08653938770294189453125,0.0202943496406078338623046875,0.17065940797328948974609375,-0.03317408263683319091796875,-0.00831271149218082427978515625,0.06311167776584625244140625,0.039754860103130340576171875,-0.050855696201324462890625,-0.092494785785675048828125,0.302098095417022705078125,0.083040036261081695556640625,-0.2006213665008544921875,-0.0175814926624298095703125,0.005085408687591552734375,0.3049131333827972412109375,0.14722953736782073974609375,0.011883609928190708160400390625,0.0447552502155303955078125,-0.0808156430721282958984375,0.106931380927562713623046875,-0.24670539796352386474609375,0.0281922817230224609375,0.166549384593963623046875,0.10678590834140777587890625,0.077285759150981903076171875,0.06970350444316864013671875,-0.1022726595401763916015625,0.07470814883708953857421875,0.108037449419498443603515625,-0.24551296234130859375,-0.060776211321353912353515625,0.1117482483386993408203125,-0.132593572139739990234375,-0.061717890202999114990234375,-0.0120423994958400726318359375,0.1562775671482086181640625,0.15649907290935516357421875,-0.083012335002422332763671875,-0.0841655731201171875,0.2020541727542877197265625,-0.17670898139476776123046875,-0.0504285804927349090576171875,0.0541840232908725738525390625,-0.09396927058696746826171875,-0.16653324663639068603515625,-0.201021850109100341796875,0.02043442428112030029296875,0.4648730754852294921875,0.20272232592105865478515625,-0.1435053348541259765625,0.0176832415163516998291015625,-0.046405375003814697265625,-0.073822043836116790771484375,0.13736249506473541259765625,0.08219386637210845947265625,-0.149872481822967529296875,-0.0959701836109161376953125,-0.0530621223151683807373046875,0.0252992622554302215576171875,0.1855685710906982421875,-0.03115051798522472381591796875,-0.0366200096905231475830078125,0.1385716497898101806640625,0.0284853316843509674072265625,-0.03392229974269866943359375,0.0442778356373310089111328125,-0.04739300906658172607421875,-0.1082571446895599365234375,-0.02642023377120494842529296875,-0.0587391890585422515869140625,-0.0162341855466365814208984375,0.064325876533985137939453125,-0.07156603038311004638671875,-0.02381299622356891632080078125,0.09254610538482666015625,-0.2260604798793792724609375,0.22366835176944732666015625,-0.00384499202482402324676513671875,-0.11138005554676055908203125,0.0414881743490695953369140625,-0.004881358705461025238037109375,-0.0306915231049060821533203125,0.013125561177730560302734375,0.20116059482097625732421875,-0.22818873822689056396484375,0.07689340412616729736328125,0.11905002593994140625,-0.0557147450745105743408203125,0.14898581802845001220703125,0.0565289892256259918212890625,0.107302747666835784912109375,-0.0236565768718719482421875,-0.02140383981168270111083984375,-0.21137242019176483154296875,-0.1309626400470733642578125,0.1071936786174774169921875,0.015249858610332012176513671875,0.0644902884960174560546875,-0.066496141254901885986328125],[-0.032990343868732452392578125,0.101662538945674896240234375,-0.01202302612364292144775390625,-0.05468173325061798095703125,-0.057816587388515472412109375,-0.01539393700659275054931640625,0.08117379248142242431640625,-0.0559754073619842529296875,0.1803225576877593994140625,-0.097361214458942413330078125,0.2342266142368316650390625,-0.098089478909969329833984375,-0.24045540392398834228515625,0.0402065701782703399658203125,-0.01656485907733440399169921875,0.1220041811466217041015625,-0.16685354709625244140625,-0.0495213568210601806640625,-0.19235999882221221923828125,-0.050859309732913970947265625,-0.01598522625863552093505859375,0.042142681777477264404296875,0.0116823129355907440185546875,0.0678938329219818115234375,-0.14663974940776824951171875,-0.312222778797149658203125,-0.095331229269504547119140625,-0.12357582151889801025390625,0.06330116093158721923828125,-0.095383159816265106201171875,0.036910198628902435302734375,0.1830019652843475341796875,-0.065459333360195159912109375,-0.0216202102601528167724609375,0.050669185817241668701171875,0.0506303310394287109375,-0.0604084767401218414306640625,-0.0866861641407012939453125,0.2800205051898956298828125,0.083310328423976898193359375,-0.192629158496856689453125,-0.01758239977061748504638671875,-0.0153574086725711822509765625,0.3178161680698394775390625,0.1515273153781890869140625,0.002890272997319698333740234375,0.05021844804286956787109375,-0.084317453205585479736328125,0.09264837205410003662109375,-0.263781249523162841796875,0.0238597504794597625732421875,0.16149790585041046142578125,0.091308139264583587646484375,0.05951787531375885009765625,0.073741137981414794921875,-0.085854589939117431640625,0.085499621927738189697265625,0.07756169140338897705078125,-0.246051490306854248046875,-0.042697481811046600341796875,0.100562833249568939208984375,-0.13236264884471893310546875,-0.04874102771282196044921875,-0.022954858839511871337890625,0.13973610103130340576171875,0.13747300207614898681640625,-0.067916452884674072265625,-0.0769613087177276611328125,0.19598753750324249267578125,-0.19111002981662750244140625,-0.0549724139273166656494140625,0.059812836349010467529296875,-0.08650338649749755859375,-0.173948764801025390625,-0.21767856180667877197265625,0.0175367482006549835205078125,0.460754573345184326171875,0.21394301950931549072265625,-0.13541831076145172119140625,0.0381331741809844970703125,-0.0592433698475360870361328125,-0.074309654533863067626953125,0.1319322288036346435546875,0.097733102738857269287109375,-0.14782123267650604248046875,-0.0631618499755859375,-0.0529221855103969573974609375,0.0539146326482295989990234375,0.18030436336994171142578125,-0.04238437116146087646484375,-0.03861419856548309326171875,0.14562381803989410400390625,0.0253765098750591278076171875,-0.0611628182232379913330078125,0.06428287923336029052734375,-0.0593813546001911163330078125,-0.098175786435604095458984375,-0.026352621614933013916015625,-0.07635748386383056640625,-0.01228536665439605712890625,0.0615141876041889190673828125,-0.08914367854595184326171875,-0.02105136215686798095703125,0.093272052705287933349609375,-0.22373338043689727783203125,0.20616938173770904541015625,-0.01670222543179988861083984375,-0.1343394219875335693359375,0.0423448868095874786376953125,-0.02801966480910778045654296875,-0.04634916782379150390625,0.0032494761981070041656494140625,0.19738869369029998779296875,-0.22224903106689453125,0.076069645583629608154296875,0.1331459581851959228515625,-0.050567410886287689208984375,0.14991821348667144775390625,0.0596114806830883026123046875,0.109716832637786865234375,-0.02684833668172359466552734375,-0.012216962873935699462890625,-0.1957732141017913818359375,-0.11884097754955291748046875,0.108126007020473480224609375,0.03131373226642608642578125,0.054415576159954071044921875,-0.078279323875904083251953125],[0.019446931779384613037109375,0.094712279736995697021484375,-0.01411665417253971099853515625,-0.07337789237499237060546875,-0.0821959078311920166015625,-0.015328012406826019287109375,0.0481717921793460845947265625,-0.062800861895084381103515625,0.171568334102630615234375,-0.13216783106327056884765625,0.20564265549182891845703125,-0.0755908787250518798828125,-0.2165691554546356201171875,0.0494323559105396270751953125,-0.0069052395410835742950439453125,0.07930992543697357177734375,-0.12930651009082794189453125,-0.063963234424591064453125,-0.18846507370471954345703125,-0.0287752635776996612548828125,-0.02735589258372783660888671875,0.06761844456195831298828125,-0.0161188505589962005615234375,0.05104757845401763916015625,-0.124295361340045928955078125,-0.3018310964107513427734375,-0.13401414453983306884765625,-0.08096288144588470458984375,0.0613253414630889892578125,-0.062975235283374786376953125,0.065126471221446990966796875,0.1541354656219482421875,-0.09013859927654266357421875,0.00823466479778289794921875,0.01960279233753681182861328125,0.02479994855821132659912109375,-0.067583240568637847900390625,-0.09663207828998565673828125,0.2461210191249847412109375,0.097382523119449615478515625,-0.20515362918376922607421875,-0.039772808551788330078125,-0.0065179504454135894775390625,0.3173725605010986328125,0.105394370853900909423828125,-0.001865399652160704135894775390625,0.0539826937019824981689453125,-0.046331055462360382080078125,0.0779986083507537841796875,-0.23150475323200225830078125,0.0414270050823688507080078125,0.147224724292755126953125,0.111939691007137298583984375,0.05021832883358001708984375,0.08650247752666473388671875,-0.07608021795749664306640625,0.10659293830394744873046875,0.10390801727771759033203125,-0.24818889796733856201171875,0.012782349251210689544677734375,0.07843820750713348388671875,-0.14226005971431732177734375,-0.04964308440685272216796875,-0.01097112707793712615966796875,0.189748346805572509765625,0.1577396690845489501953125,-0.0444424115121364593505859375,-0.09644596278667449951171875,0.2174507677555084228515625,-0.2048839628696441650390625,-0.08235752582550048828125,0.067201830446720123291015625,-0.08407326042652130126953125,-0.1555360257625579833984375,-0.2379562854766845703125,-0.001428343355655670166015625,0.46503698825836181640625,0.210670650005340576171875,-0.134554922580718994140625,0.055749662220478057861328125,-0.038019604980945587158203125,-0.0666385591030120849609375,0.16109587252140045166015625,0.114135541021823883056640625,-0.1431596279144287109375,-0.0339093469083309173583984375,-0.069496385753154754638671875,0.06746627390384674072265625,0.23058213293552398681640625,-0.04586149752140045166015625,-0.065311484038829803466796875,0.16210676729679107666015625,0.033274225890636444091796875,-0.062525354325771331787109375,0.053439430892467498779296875,-0.099532999098300933837890625,-0.0521337948739528656005859375,-0.046229779720306396484375,-0.067887246608734130859375,0.0050366334617137908935546875,0.08212770521640777587890625,-0.08892105519771575927734375,-0.045154102146625518798828125,0.1005916595458984375,-0.20324485003948211669921875,0.18977044522762298583984375,0.0255245752632617950439453125,-0.12757396697998046875,0.0508501231670379638671875,-0.0056014261208474636077880859375,-0.068289212882518768310546875,-0.03004864789545536041259765625,0.1981303691864013671875,-0.22981558740139007568359375,0.0936008393764495849609375,0.095266632735729217529296875,-0.033520929515361785888671875,0.1379269659519195556640625,0.0439811162650585174560546875,0.10878424346446990966796875,-0.0154492817819118499755859375,-0.0561096370220184326171875,-0.18413053452968597412109375,-0.12377069890499114990234375,0.095128007233142852783203125,0.0168014280498027801513671875,0.0690520703792572021484375,-0.04423005878925323486328125]]', 3, 0, '2026-09-30 12:29:49', '2026-10-01 10:32:10'),
(6, 4, '[[-0.07525672018527984619140625,0.11421532928943634033203125,0.041963942348957061767578125,-0.0260899700224399566650390625,-0.0507125891745090484619140625,-0.010602344758808612823486328125,-0.045643188059329986572265625,-0.14219562709331512451171875,0.16458739340305328369140625,-0.107626549899578094482421875,0.23259781301021575927734375,0.053277395665645599365234375,-0.19341255724430084228515625,-0.043586872518062591552734375,0.015584812499582767486572265625,0.16535095870494842529296875,-0.15348009765148162841796875,-0.1625807583332061767578125,-0.107916735112667083740234375,-0.06941758096218109130859375,-0.00217839726246893405914306640625,0.0479132197797298431396484375,0.011486771516501903533935546875,0.0220408700406551361083984375,-0.159449398517608642578125,-0.290108025074005126953125,-0.1314329206943511962890625,-0.061009787023067474365234375,0.01918653585016727447509765625,-0.019040741026401519775390625,-0.02806983701884746551513671875,0.0307626686990261077880859375,-0.085302628576755523681640625,-0.02615659497678279876708984375,0.08553302288055419921875,0.102800674736499786376953125,-0.021449066698551177978515625,-0.02809875644743442535400390625,0.2093665301799774169921875,-0.007395616732537746429443359375,-0.18227140605449676513671875,0.013923180289566516876220703125,0.124516613781452178955078125,0.29770481586456298828125,0.14246322214603424072265625,0.047550357878208160400390625,0.065629698336124420166015625,-0.08291156589984893798828125,0.090324826538562774658203125,-0.1941423714160919189453125,0.13205905258655548095703125,0.08906652033329010009765625,0.160314142704010009765625,0.061532795429229736328125,0.15381912887096405029296875,-0.17454980313777923583984375,0.01898033916950225830078125,0.1399947702884674072265625,-0.1556885540485382080078125,0.048270098865032196044921875,0.089705370366573333740234375,-0.0600019730627536773681640625,-0.012804777361452579498291015625,-0.0674469769001007080078125,0.258420407772064208984375,0.14089842140674591064453125,-0.1365407407283782958984375,-0.106104053556919097900390625,0.1773892343044281005859375,-0.110274232923984527587890625,-0.115007407963275909423828125,0.02855023927986621856689453125,-0.13172776997089385986328125,-0.13482666015625,-0.3808386623859405517578125,-0.0059201945550739765167236328125,0.525322258472442626953125,0.1731522083282470703125,-0.20118893682956695556640625,0.01598270796239376068115234375,0.009583913721144199371337890625,-0.02668283879756927490234375,0.096275232732295989990234375,0.104392230510711669921875,-0.1529941558837890625,0.010800077579915523529052734375,-0.12598256766796112060546875,0.02857757173478603363037109375,0.19695438444614410400390625,0.0622832216322422027587890625,-0.0696861743927001953125,0.1268704235553741455078125,0.03910620510578155517578125,0.0531801842153072357177734375,0.04029245674610137939453125,0.05443702638149261474609375,-0.10861141979694366455078125,-0.07577763497829437255859375,-0.1615439951419830322265625,-0.04887808859348297119140625,-0.037591747939586639404296875,-0.013215904124081134796142578125,0.0213960669934749603271484375,0.18751953542232513427734375,-0.13002698123455047607421875,0.17673386633396148681640625,0.02279220335185527801513671875,-0.02022147364914417266845703125,-0.046041391789913177490234375,0.15229482948780059814453125,-0.05848361551761627197265625,-0.046239577233791351318359375,0.10416875779628753662109375,-0.22621472179889678955078125,0.072862423956394195556640625,0.121427454054355621337890625,-0.00167900021187961101531982421875,0.124558217823505401611328125,0.05182765424251556396484375,0.114964187145233154296875,-0.067483879625797271728515625,0.0116100646555423736572265625,-0.2035776674747467041015625,-0.08218705654144287109375,0.0059930696152150630950927734375,-0.0568745136260986328125,0.16378413140773773193359375,0.109588630497455596923828125],[-0.075112067162990570068359375,0.089866511523723602294921875,0.08184580504894256591796875,-0.01736448518931865692138671875,-0.1081344783306121826171875,-0.010677178390324115753173828125,-0.0586046166718006134033203125,-0.14120276272296905517578125,0.15088777244091033935546875,-0.142777979373931884765625,0.2554994523525238037109375,0.02830488421022891998291015625,-0.14218638837337493896484375,-0.11091352999210357666015625,-0.0240011624991893768310546875,0.1758864223957061767578125,-0.049754440784454345703125,-0.21510054171085357666015625,-0.057217292487621307373046875,-0.072921335697174072265625,0.0225326158106327056884765625,0.04605065286159515380859375,-0.0290567465126514434814453125,0.02410781197249889373779296875,-0.1274887025356292724609375,-0.2794173061847686767578125,-0.107586599886417388916015625,-0.0315107963979244232177734375,0.068052105605602264404296875,-0.103313840925693511962890625,-0.0567255355417728424072265625,0.06474660336971282958984375,-0.08794653415679931640625,-0.0350304059684276580810546875,0.0502273775637149810791015625,0.1587269008159637451171875,-0.01683907024562358856201171875,-0.0542114712297916412353515625,0.18100707232952117919921875,0.02247486077249050140380859375,-0.2154719829559326171875,0.070827029645442962646484375,0.017285645008087158203125,0.3126004636287689208984375,0.143486559391021728515625,0.015510858036577701568603515625,0.092455089092254638671875,-0.11715100705623626708984375,0.062766008079051971435546875,-0.15444295108318328857421875,0.1191604137420654296875,0.12263308465480804443359375,0.120539076626300811767578125,0.0618652366101741790771484375,0.08444686233997344970703125,-0.0989373624324798583984375,0.0061558610759675502777099609375,0.15338937938213348388671875,-0.1343297064304351806640625,0.049727149307727813720703125,0.121546603739261627197265625,-0.064683377742767333984375,-0.010555802844464778900146484375,-0.0796459019184112548828125,0.19994737207889556884765625,0.128249347209930419921875,-0.073272339999675750732421875,-0.152412950992584228515625,0.17908759415149688720703125,-0.14884202182292938232421875,-0.173458576202392578125,0.073415406048297882080078125,-0.11265750229358673095703125,-0.103729285299777984619140625,-0.2906308472156524658203125,0.0398424528539180755615234375,0.477750480175018310546875,0.194526016712188720703125,-0.22267805039882659912109375,0.015095529146492481231689453125,0.014314028434455394744873046875,0.0175252370536327362060546875,0.13227970898151397705078125,0.08947050571441650390625,-0.08622445166110992431640625,0.00595934689044952392578125,-0.11929665505886077880859375,-0.01320108957588672637939453125,0.231947243213653564453125,0.0757175981998443603515625,-0.0497050918638706207275390625,0.149411976337432861328125,0.070687629282474517822265625,0.0330151505768299102783203125,0.067730106413364410400390625,0.0538361072540283203125,-0.037018477916717529296875,-0.0121904425323009490966796875,-0.104767091572284698486328125,-0.09329576790332794189453125,0.00935885868966579437255859375,-0.0346393696963787078857421875,0.035167984664440155029296875,0.1648426353931427001953125,-0.14928485453128814697265625,0.229246914386749267578125,-0.0263344310224056243896484375,0.0409313701093196868896484375,0.011066335253417491912841796875,0.1283116042613983154296875,-0.00379072059877216815948486328125,-0.01944102905690670013427734375,0.122209124267101287841796875,-0.20200128853321075439453125,0.104986988008022308349609375,0.1523945629596710205078125,0.0461491607129573822021484375,0.100098438560962677001953125,0.0909687578678131103515625,0.13683633506298065185546875,-0.04777701199054718017578125,-0.067455671727657318115234375,-0.1737670600414276123046875,-0.084140889346599578857421875,-0.00121192936785519123077392578125,-0.0547672994434833526611328125,0.133173406124114990234375,0.10162506997585296630859375],[-0.1032398045063018798828125,0.054607190191745758056640625,0.0429260171949863433837890625,-0.01732086203992366790771484375,-0.075081638991832733154296875,-0.0134273469448089599609375,-0.02894129790365695953369140625,-0.11244499683380126953125,0.15729473531246185302734375,-0.13038408756256103515625,0.2529390752315521240234375,0.0075529064051806926727294921875,-0.18504567444324493408203125,-0.043270908296108245849609375,0.0293629728257656097412109375,0.1701069176197052001953125,-0.18199335038661956787109375,-0.1756599247455596923828125,-0.081538118422031402587890625,-0.09363918006420135498046875,-0.0320861302316188812255859375,0.0409498773515224456787109375,-0.0574152357876300811767578125,0.0165485851466655731201171875,-0.174252569675445556640625,-0.3072462975978851318359375,-0.082440078258514404296875,-0.08344733715057373046875,0.04464046657085418701171875,-0.01938690431416034698486328125,-0.007413483224809169769287109375,0.0620802007615566253662109375,-0.06877763569355010986328125,-0.0016594906337559223175048828125,0.09941379725933074951171875,0.122251905500888824462890625,0.0166895687580108642578125,0.02963526360690593719482421875,0.1804811060428619384765625,0.009776725433766841888427734375,-0.18229715526103973388671875,0.057762362062931060791015625,0.09378372132778167724609375,0.3080479800701141357421875,0.13270270824432373046875,0.081308893859386444091796875,0.07168374955654144287109375,-0.14194341003894805908203125,0.0594115443527698516845703125,-0.197535991668701171875,0.12990574538707733154296875,0.12214125692844390869140625,0.17812733352184295654296875,0.067813850939273834228515625,0.107650779187679290771484375,-0.160746753215789794921875,0.01634448952972888946533203125,0.123988248407840728759765625,-0.2089632451534271240234375,0.0571543872356414794921875,0.13151700794696807861328125,-0.00216417829506099224090576171875,-0.010211653076112270355224609375,-0.02843092940747737884521484375,0.24526654183864593505859375,0.1385401785373687744140625,-0.117557309567928314208984375,-0.1312844455242156982421875,0.16037075221538543701171875,-0.1613627374172210693359375,-0.15896324813365936279296875,0.025353841483592987060546875,-0.106239736080169677734375,-0.1544035971164703369140625,-0.339148461818695068359375,0.0065690153278410434722900390625,0.43664801120758056640625,0.18470941483974456787109375,-0.206066548824310302734375,0.0260052494704723358154296875,0.0074615888297557830810546875,-0.0227324627339839935302734375,0.13129138946533203125,0.079247720539569854736328125,-0.13560903072357177734375,-0.0475468374788761138916015625,-0.07452173531055450439453125,0.02672147192060947418212890625,0.18682654201984405517578125,0.0623612590134143829345703125,-0.013960608281195163726806640625,0.117410652339458465576171875,0.059824407100677490234375,-0.01495714671909809112548828125,0.015239334665238857269287109375,0.0493855141103267669677734375,-0.0876196324825286865234375,-0.0232720635831356048583984375,-0.117765448987483978271484375,-0.100847579538822174072265625,-0.0057095228694379329681396484375,0.03042093850672245025634765625,0.077522672712802886962890625,0.15332947671413421630859375,-0.21813942492008209228515625,0.2331124842166900634765625,-0.02562930993735790252685546875,-0.0444121845066547393798828125,-0.00263789691962301731109619140625,0.1259993612766265869140625,0.0182081721723079681396484375,-0.005624982528388500213623046875,0.12801004946231842041015625,-0.2474386394023895263671875,0.120744623243808746337890625,0.16638405621051788330078125,0.0230530463159084320068359375,0.1357338130474090576171875,0.02696336805820465087890625,0.07840798795223236083984375,-0.0534595511853694915771484375,-0.0071482737548649311065673828125,-0.20666484534740447998046875,-0.0658811628818511962890625,-0.02242508716881275177001953125,-0.08181156218051910400390625,0.1320990622043609619140625,0.093193508684635162353515625]]', 3, 1, '2026-10-01 10:28:41', NULL),
(7, 8, '[[-0.13914237916469573974609375,0.0504923574626445770263671875,0.12283788621425628662109375,-0.04812921583652496337890625,-0.15698318183422088623046875,-0.082762025296688079833984375,-0.118593871593475341796875,-0.1331273019313812255859375,0.19965146481990814208984375,-0.17277134954929351806640625,0.113164894282817840576171875,-0.0263724625110626220703125,-0.18908305466175079345703125,0.09790556132793426513671875,-0.0184459276497364044189453125,0.1705123484134674072265625,-0.12623278796672821044921875,-0.1637786924839019775390625,-0.12233941256999969482421875,-0.11027707159519195556640625,0.005851873196661472320556640625,0.0433665551245212554931640625,0.02115320228040218353271484375,0.11926214396953582763671875,-0.14199490845203399658203125,-0.3365762233734130859375,-0.087275207042694091796875,-0.064454972743988037109375,0.00812623836100101470947265625,-0.0383680760860443115234375,0.004770110361278057098388671875,0.0248863287270069122314453125,-0.17673397064208984375,-0.041168384253978729248046875,0.0297828875482082366943359375,0.14510063827037811279296875,-0.075493521988391876220703125,-0.1711463034152984619140625,0.14349831640720367431640625,-0.06378829479217529296875,-0.2708971500396728515625,-0.0254847519099712371826171875,0.080473847687244415283203125,0.189210593700408935546875,0.17042483389377593994140625,0.042034260928630828857421875,0.07611207664012908935546875,-0.104472182691097259521484375,0.102330721914768218994140625,-0.2944462001323699951171875,0.052903510630130767822265625,0.124337621033191680908203125,0.0358183383941650390625,0.062531150877475738525390625,0.12393186986446380615234375,-0.191098630428314208984375,0.080029092729091644287109375,0.1314978301525115966796875,-0.161724090576171875,0.022931851446628570556640625,0.122236274182796478271484375,-0.084555901587009429931640625,-0.00406163744628429412841796875,-0.088769547641277313232421875,0.2585885524749755859375,0.1703366935253143310546875,-0.103275954723358154296875,-0.120962955057621002197265625,0.16287887096405029296875,-0.21692001819610595703125,-0.056740768253803253173828125,0.08111579716205596923828125,-0.0836150944232940673828125,-0.20026881992816925048828125,-0.2997505664825439453125,-0.00926731340587139129638671875,0.4570780098438262939453125,0.244788706302642822265625,-0.12430907785892486572265625,0.065405309200286865234375,-0.0384369455277919769287109375,0.0457851886749267578125,0.0156359262764453887939453125,0.1539396941661834716796875,-0.077952809631824493408203125,0.0342406071722507476806640625,-0.080684661865234375,0.0345165170729160308837890625,0.1933109760284423828125,0.0377554595470428466796875,0.0059658833779394626617431640625,0.22978641092777252197265625,0.059860922396183013916015625,-0.02709530293941497802734375,0.02232782728970050811767578125,0.04349340498447418212890625,-0.19237029552459716796875,-0.068556047976016998291015625,-0.11884807050228118896484375,-0.0528129898011684417724609375,0.0330699272453784942626953125,0.0831127464771270751953125,0.042732052505016326904296875,0.12244866788387298583984375,-0.161157071590423583984375,0.204614162445068359375,-0.100678212940692901611328125,-0.049534998834133148193359375,-0.007703897543251514434814453125,0.053437478840351104736328125,-0.03019750118255615234375,-0.07121372222900390625,0.1297375261783599853515625,-0.1975403726100921630859375,0.05460964143276214599609375,0.14698137342929840087890625,0.0362952835857868194580078125,0.207245528697967529296875,0.056952185928821563720703125,0.122901856899261474609375,-0.01881243288516998291015625,0.002285451628267765045166015625,-0.183022916316986083984375,-0.059011407196521759033203125,0.035875029861927032470703125,-0.073933660984039306640625,0.076179809868335723876953125,0.077660977840423583984375],[-0.134026348590850830078125,0.1161468327045440673828125,0.1359774768352508544921875,-0.0469271838665008544921875,-0.11861796677112579345703125,-0.073800407350063323974609375,-0.044265210628509521484375,-0.121438443660736083984375,0.221206605434417724609375,-0.1290337741374969482421875,0.1711615025997161865234375,-0.06511318683624267578125,-0.20052693784236907958984375,0.0396237075328826904296875,-0.0689629614353179931640625,0.19190303981304168701171875,-0.082303754985332489013671875,-0.1327617466449737548828125,-0.110169135034084320068359375,-0.1037947237491607666015625,0.033638395369052886962890625,0.0382510013878345489501953125,-0.0004897027392871677875518798828125,0.05783922970294952392578125,-0.0773159563541412353515625,-0.3447113931179046630859375,-0.061023391783237457275390625,-0.04383383691310882568359375,0.007807366549968719482421875,-0.01568572036921977996826171875,-0.03118373453617095947265625,0.1171510517597198486328125,-0.161215603351593017578125,-0.0917173326015472412109375,0.005303681828081607818603515625,0.1353311240673065185546875,-0.07111562788486480712890625,-0.0913293361663818359375,0.1702763140201568603515625,-0.0485118962824344635009765625,-0.20638887584209442138671875,-0.062816224992275238037109375,0.08613421022891998291015625,0.189818561077117919921875,0.20588327944278717041015625,0.034199409186840057373046875,0.082913957536220550537109375,-0.13791562616825103759765625,0.094863511621952056884765625,-0.204407393932342529296875,-0.02106707356870174407958984375,0.12717185914516448974609375,0.055096305906772613525390625,0.04757797718048095703125,0.088371753692626953125,-0.1693179905414581298828125,0.02467455901205539703369140625,0.131228744983673095703125,-0.16222493350505828857421875,-0.02901900745928287506103515625,0.07881601154804229736328125,-0.08349509537220001220703125,-0.0748049914836883544921875,-0.07687456905841827392578125,0.26280462741851806640625,0.156800568103790283203125,-0.074866332113742828369140625,-0.1274671852588653564453125,0.2027793824672698974609375,-0.1695417463779449462890625,-0.04207216203212738037109375,0.0585493743419647216796875,-0.09785564243793487548828125,-0.12821102142333984375,-0.2636870443820953369140625,-0.033760748803615570068359375,0.467960894107818603515625,0.084345109760761260986328125,-0.116119273006916046142578125,0.078262738883495330810546875,-0.06616310775279998779296875,-0.0020355391316115856170654296875,0.088661439716815948486328125,0.0705334842205047607421875,-0.1170428097248077392578125,-0.009583464823663234710693359375,-0.07864563167095184326171875,-0.0239574275910854339599609375,0.2015649378299713134765625,0.017563693225383758544921875,-0.0042891553603112697601318359375,0.1359871923923492431640625,0.016379691660404205322265625,-0.004068602807819843292236328125,0.04053254425525665283203125,0.0237616859376430511474609375,-0.14856612682342529296875,0.007856539450585842132568359375,-0.145813405513763427734375,-0.070603407919406890869140625,0.015503893606364727020263671875,-0.030609481036663055419921875,0.012448810040950775146484375,0.084918320178985595703125,-0.17576314508914947509765625,0.11735315620899200439453125,-0.0424058474600315093994140625,0.0301934741437435150146484375,0.02370543219149112701416015625,0.004127982072532176971435546875,-0.077819250524044036865234375,-0.0583037547767162322998046875,0.17327117919921875,-0.16995207965373992919921875,0.06397460401058197021484375,0.09828095138072967529296875,-0.0666825771331787109375,0.1785573065280914306640625,0.11883015930652618408203125,0.154679715633392333984375,-0.020034529268741607666015625,-0.00026613287627696990966796875,-0.18060266971588134765625,-0.023745000362396240234375,0.0906760394573211669921875,-0.045160792768001556396484375,0.08871765434741973876953125,0.0421402715146541595458984375],[-0.078188620507717132568359375,0.114606492221355438232421875,0.1310444772243499755859375,-0.051154322922229766845703125,-0.12980596721172332763671875,-0.08723874390125274658203125,-0.121442638337612152099609375,-0.117483831942081451416015625,0.19194798171520233154296875,-0.08246712386608123779296875,0.127482593059539794921875,-0.026336200535297393798828125,-0.212044775485992431640625,0.094231300055980682373046875,-0.0339103378355503082275390625,0.19327290356159210205078125,-0.12886773049831390380859375,-0.15487833321094512939453125,-0.14263795316219329833984375,-0.051683671772480010986328125,0.03033710829913616180419921875,0.096734382212162017822265625,0.02657555229961872100830078125,0.07005624473094940185546875,-0.1218546926975250244140625,-0.323582947254180908203125,-0.069940187036991119384765625,0.0119256563484668731689453125,0.00289666838943958282470703125,-0.0430406071245670318603515625,0.01118657924234867095947265625,0.100792944431304931640625,-0.18667723238468170166015625,-0.0038531720638275146484375,0.0560927055776119232177734375,0.13132034242153167724609375,-0.0347174294292926788330078125,-0.15755872428417205810546875,0.14937670528888702392578125,-0.0059947208501398563385009765625,-0.3130662143230438232421875,-0.0279472209513187408447265625,0.04538209736347198486328125,0.2319312989711761474609375,0.220103681087493896484375,0.06725920736789703369140625,0.05605159699916839599609375,-0.0825140774250030517578125,0.11745367944240570068359375,-0.2793166935443878173828125,0.050263546407222747802734375,0.11572940647602081298828125,0.0005957796238362789154052734375,0.0347927771508693695068359375,0.0588331110775470733642578125,-0.257468879222869873046875,0.0445022284984588623046875,0.108350954949855804443359375,-0.1767363846302032470703125,-0.047124899923801422119140625,0.118887148797512054443359375,-0.159100830554962158203125,-0.00031137652695178985595703125,-0.11429663002490997314453125,0.2716348171234130859375,0.15397684276103973388671875,-0.124686770141124725341796875,-0.11143968999385833740234375,0.17040447890758514404296875,-0.17656524479389190673828125,-0.001041055656969547271728515625,0.0635167658329010009765625,-0.10814957320690155029296875,-0.13671244680881500244140625,-0.330121517181396484375,-0.02379986457526683807373046875,0.4784505665302276611328125,0.095841191709041595458984375,-0.14018310606479644775390625,0.063329018652439117431640625,0.00984505377709865570068359375,0.08287377655506134033203125,0.04670204222202301025390625,0.1741969883441925048828125,-0.0886603295803070068359375,0.0487366802990436553955078125,-0.103463210165500640869140625,0.004540421068668365478515625,0.24176122248172760009765625,-0.007849455811083316802978515625,-0.01806212961673736572265625,0.23562061786651611328125,0.0187131948769092559814453125,-0.005668559111654758453369140625,0.032863549888134002685546875,0.03848944604396820068359375,-0.107085160911083221435546875,-0.0372531972825527191162109375,-0.095051825046539306640625,0.04134617745876312255859375,-0.0183346830308437347412109375,0.0203660391271114349365234375,0.0044486406259238719940185546875,0.1283833980560302734375,-0.121096335351467132568359375,0.15640895068645477294921875,-0.02935932390391826629638671875,0.02320944331586360931396484375,-0.008409894071519374847412109375,0.01456001587212085723876953125,-0.049320220947265625,-0.12709765136241912841796875,0.12960509955883026123046875,-0.23228271305561065673828125,0.082593567669391632080078125,0.117231719195842742919921875,0.003543426282703876495361328125,0.2006480693817138671875,0.0384249575436115264892578125,0.18891775608062744140625,-0.0181920491158962249755859375,0.02515919506549835205078125,-0.17123679816722869873046875,-0.037704549729824066162109375,0.080225966870784759521484375,-0.0514633767306804656982421875,0.07304711639881134033203125,0.09261785447597503662109375]]', 3, 1, '2026-10-01 10:28:57', NULL);
INSERT INTO `rrhh_rostros` (`id`, `usuario_id`, `descriptor_json`, `capturas`, `activo`, `fecha_enrolamiento`, `fecha_actualizacion`) VALUES
(8, 3, '[[-0.090388484299182891845703125,0.1465865075588226318359375,0.124737799167633056640625,-0.02160863392055034637451171875,-0.13180053234100341796875,0.082610212266445159912109375,-0.08057205379009246826171875,-0.067668072879314422607421875,0.080424480140209197998046875,-0.14135968685150146484375,0.20720167458057403564453125,-0.00263074971735477447509765625,-0.237137973308563232421875,-0.03207910060882568359375,0.02501513622701168060302734375,0.16263973712921142578125,-0.18403832614421844482421875,-0.1570691764354705810546875,-0.15502534806728363037109375,-0.02752135507762432098388671875,-0.072456903755664825439453125,0.0603712759912014007568359375,0.0059232297353446483612060546875,0.02702469192445278167724609375,-0.01695165224373340606689453125,-0.4163753688335418701171875,-0.02903070487082004547119140625,-0.0343881361186504364013671875,0.0557504855096340179443359375,-0.0894691050052642822265625,-0.0982558727264404296875,-0.0346192680299282073974609375,-0.1424159705638885498046875,-0.045123614370822906494140625,0.04260574281215667724609375,0.03106274642050266265869140625,0.0172423422336578369140625,-0.078485526144504547119140625,0.16748391091823577880859375,-0.02238205261528491973876953125,-0.15042646229267120361328125,0.01036715321242809295654296875,0.09690295159816741943359375,0.2870183885097503662109375,0.14465944468975067138671875,0.0550816319882869720458984375,0.0345964469015598297119140625,0.010713472031056880950927734375,0.11031551659107208251953125,-0.270202100276947021484375,0.09443008899688720703125,0.093337237834930419921875,0.16094641387462615966796875,0.0313819944858551025390625,0.13874970376491546630859375,-0.13964198529720306396484375,0.0237851776182651519775390625,0.17351286113262176513671875,-0.13404929637908935546875,0.12952482700347900390625,0.069084905087947845458984375,-0.0494049079716205596923828125,0.059380777180194854736328125,-0.0004912796430289745330810546875,0.3280718028545379638671875,0.094615347683429718017578125,-0.0980228483676910400390625,-0.16553075611591339111328125,0.0723463594913482666015625,-0.08488045632839202880859375,-0.064736627042293548583984375,0.00383705948479473590850830078125,-0.080166839063167572021484375,-0.099110387265682220458984375,-0.2590198516845703125,0.0314711742103099822998046875,0.442602932453155517578125,0.18346057832241058349609375,-0.2529819309711456298828125,-0.0052756122313439846038818359375,-0.09865106642246246337890625,-0.08594535291194915771484375,0.09529633820056915283203125,0.084783323109149932861328125,-0.0959927141666412353515625,-0.035839773714542388916015625,-0.15232540667057037353515625,0.0081158839166164398193359375,0.23257578909397125244140625,0.083474092185497283935546875,-0.0341940037906169891357421875,0.2524225711822509765625,0.0428478680551052093505859375,-0.0465211234986782073974609375,0.0301044099032878875732421875,-0.00309890299104154109954833984375,-0.14236460626125335693359375,-0.0499104298651218414306640625,-0.12427432835102081298828125,-0.07438783347606658935546875,-0.008098470978438854217529296875,-0.0320864878594875335693359375,0.00049176462925970554351806640625,0.1436917483806610107421875,-0.2061585485935211181640625,0.113719053566455841064453125,-0.0760675966739654541015625,0.03231714665889739990234375,0.0467726700007915496826171875,0.06813095510005950927734375,-0.07623849809169769287109375,-0.0668816268444061279296875,0.106887169182300567626953125,-0.2748388350009918212890625,0.0738492310047149658203125,0.1516471207141876220703125,0.064506329596042633056640625,0.1135672032833099365234375,0.0460129417479038238525390625,0.03092196397483348846435546875,0.059901244938373565673828125,0.0067695328034460544586181640625,-0.1256487667560577392578125,-0.114868350327014923095703125,0.0573630519211292266845703125,-0.07505939900875091552734375,0.097012616693973541259765625,0.091824829578399658203125],[-0.1283399760723114013671875,0.1098676621913909912109375,0.06777155399322509765625,0.01334713213145732879638671875,-0.105955384671688079833984375,-0.0869024097919464111328125,-0.0044857524335384368896484375,-0.14605502784252166748046875,0.109841160476207733154296875,-0.05218701064586639404296875,0.2594724595546722412109375,-0.0260135717689990997314453125,-0.264821588993072509765625,-0.0792889297008514404296875,-0.023926682770252227783203125,0.15568493306636810302734375,-0.140485703945159912109375,-0.133829891681671142578125,-0.1103320419788360595703125,0.0042514414526522159576416015625,0.010103442706167697906494140625,-0.005277477204799652099609375,0.0195492245256900787353515625,0.078731410205364227294921875,-0.014910943806171417236328125,-0.3458646237850189208984375,-0.064640842378139495849609375,-0.04091258347034454345703125,0.09182240068912506103515625,-0.099027030169963836669921875,-0.0548214204609394073486328125,0.011409140191972255706787109375,-0.10421679913997650146484375,-0.0458111800253391265869140625,0.02019704692065715789794921875,0.038951791822910308837890625,0.00222848542034626007080078125,-0.113016657531261444091796875,0.2162159979343414306640625,-0.0602991543710231781005859375,-0.2059457600116729736328125,-0.006037457846105098724365234375,0.07418715953826904296875,0.2646265327930450439453125,0.1807452738285064697265625,0.071783460676670074462890625,0.0651350319385528564453125,-0.082014374434947967529296875,0.125559985637664794921875,-0.16309912502765655517578125,0.069902248680591583251953125,0.099295116961002349853515625,0.16411133110523223876953125,0.010789380408823490142822265625,0.055291034281253814697265625,-0.19884490966796875,0.01292108558118343353271484375,0.13700444996356964111328125,-0.1707346439361572265625,0.08974798023700714111328125,0.122761838138103485107421875,-0.09714750945568084716796875,-0.00234143971465528011322021484375,-0.073790214955806732177734375,0.20132111012935638427734375,0.0579870305955410003662109375,-0.097854934632778167724609375,-0.098879404366016387939453125,0.0967117249965667724609375,-0.184153258800506591796875,-0.038770534098148345947265625,0.05162499845027923583984375,-0.116299308836460113525390625,-0.16019020974636077880859375,-0.23517630994319915771484375,-0.0017300434410572052001953125,0.39684236049652099609375,0.161923229694366455078125,-0.17683206498622894287109375,-0.01595028676092624664306640625,-0.0048604975454509258270263671875,-0.0166870243847370147705078125,0.1007188856601715087890625,0.0630234181880950927734375,-0.111143164336681365966796875,-0.066490314900875091552734375,-0.1944086551666259765625,-0.02812594734132289886474609375,0.23143602907657623291015625,0.0471644960343837738037109375,0.0003388678305782377719879150390625,0.198831737041473388671875,0.0067036724649369716644287109375,-0.0339092798531055450439453125,-0.00380977732129395008087158203125,0.007968013174831867218017578125,-0.0973567664623260498046875,0.02894399873912334442138671875,-0.02398551441729068756103515625,-0.020947314798831939697265625,0.037649929523468017578125,-0.1208044588565826416015625,0.0398193262517452239990234375,0.039759494364261627197265625,-0.1856888234615325927734375,0.11546240746974945068359375,-0.0282857529819011688232421875,0.10008583962917327880859375,0.0504326485097408294677734375,0.0057286568917334079742431640625,-0.0715801715850830078125,-0.013557503931224346160888671875,0.142676293849945068359375,-0.19037806987762451171875,0.2004301846027374267578125,0.14489243924617767333984375,0.072371862828731536865234375,0.118098951876163482666015625,0.0250536389648914337158203125,0.1112832129001617431640625,-0.02504556812345981597900390625,-0.024269528687000274658203125,-0.123736135661602020263671875,-0.07046401500701904296875,0.0583336688578128814697265625,-0.09429834783077239990234375,0.191159427165985107421875,0.051009632647037506103515625],[-0.108769766986370086669921875,0.1522091329097747802734375,0.094890408217906951904296875,-0.0527087189257144927978515625,-0.109294116497039794921875,-0.0501675643026828765869140625,-0.077483750879764556884765625,-0.148720204830169677734375,0.13993370532989501953125,-0.0841592848300933837890625,0.21817933022975921630859375,-0.0071884761564433574676513671875,-0.21328474581241607666015625,-0.054879844188690185546875,-0.006480098702013492584228515625,0.1129368841648101806640625,-0.13357202708721160888671875,-0.18208660185337066650390625,-0.0589095167815685272216796875,-0.0481068752706050872802734375,-0.0323867611587047576904296875,0.0604253001511096954345703125,0.01673147641122341156005859375,0.06535629928112030029296875,-0.0522727631032466888427734375,-0.3720508515834808349609375,-0.114122994244098663330078125,-0.091702334582805633544921875,0.080273859202861785888671875,-0.101359434425830841064453125,-0.078360445797443389892578125,0.013738623820245265960693359375,-0.1158415973186492919921875,-0.0287215597927570343017578125,0.0341360755264759063720703125,0.071410946547985076904296875,0.0412453748285770416259765625,-0.0487667024135589599609375,0.17604954540729522705078125,-0.0097281970083713531494140625,-0.14312718808650970458984375,0.00423915125429630279541015625,0.04228483140468597412109375,0.2865440845489501953125,0.15609584748744964599609375,0.069567702710628509521484375,0.086954422295093536376953125,-0.0353827588260173797607421875,0.09560085833072662353515625,-0.15141044557094573974609375,0.1309274733066558837890625,0.090130828320980072021484375,0.16388054192066192626953125,0.0075467969290912151336669921875,0.12832009792327880859375,-0.1760489940643310546875,-0.015780150890350341796875,0.0945903956890106201171875,-0.18101496994495391845703125,0.122950531542301177978515625,0.07944779098033905029296875,-0.03658555448055267333984375,-0.000676528899930417537689208984375,-0.0053639826364815235137939453125,0.2654688358306884765625,0.11537908017635345458984375,-0.07282149791717529296875,-0.1375111043453216552734375,0.147438585758209228515625,-0.18480287492275238037109375,-0.057765357196331024169921875,0.08402289450168609619140625,-0.101196832954883575439453125,-0.0880057811737060546875,-0.21755540370941162109375,0.014320521615445613861083984375,0.4388231337070465087890625,0.13398642838001251220703125,-0.2211369574069976806640625,-0.01610512472689151763916015625,-0.0351338498294353485107421875,-0.072822868824005126953125,0.07871760427951812744140625,0.0316695235669612884521484375,-0.13247661292552947998046875,0.001315812463872134685516357421875,-0.18532164394855499267578125,0.0032834862358868122100830078125,0.257637083530426025390625,0.06789536774158477783203125,-0.0327193476259708404541015625,0.21122504770755767822265625,0.022441484034061431884765625,0.0129852592945098876953125,0.0472336448729038238525390625,0.038312442600727081298828125,-0.08288423717021942138671875,-0.043527327477931976318359375,-0.055864982306957244873046875,-0.0541831366717815399169921875,0.01737198792397975921630859375,-0.070793412625789642333984375,-0.045710451900959014892578125,0.114081852138042449951171875,-0.184665381908416748046875,0.1162383556365966796875,-0.042886041104793548583984375,0.009001524187624454498291015625,-0.056589998304843902587890625,0.0733199417591094970703125,-0.0534113459289073944091796875,-0.0616169832646846771240234375,0.15976822376251220703125,-0.24288506805896759033203125,0.115261249244213104248046875,0.13879956305027008056640625,0.01579066924750804901123046875,0.11593614518642425537109375,-0.0505721978843212127685546875,0.0566907115280628204345703125,0.004336287267506122589111328125,-0.06465221941471099853515625,-0.091630108654499053955078125,-0.112531460821628570556640625,0.02476339228451251983642578125,-0.078879736363887786865234375,0.111135058104991912841796875,0.084591157734394073486328125]]', 3, 1, '2026-10-01 10:30:25', '2026-10-02 12:57:33'),
(9, 14, '[[-0.086391426622867584228515625,0.108719818294048309326171875,0.099590249359607696533203125,-0.0584432184696197509765625,-0.08197669684886932373046875,-0.058966405689716339111328125,-0.00375939882360398769378662109375,-0.12054730951786041259765625,0.1496506631374359130859375,-0.1552588045597076416015625,0.15568183362483978271484375,-0.11169993877410888671875,-0.23634199798107147216796875,0.1262896955013275146484375,-0.0446101129055023193359375,0.230428516864776611328125,-0.22308409214019775390625,-0.14696596562862396240234375,-0.1132090985774993896484375,-0.042268611490726470947265625,0.0472080148756504058837890625,-0.067764461040496826171875,-0.035284601151943206787109375,0.10484446585178375244140625,-0.14542241394519805908203125,-0.284148693084716796875,-0.071627683937549591064453125,-0.070916034281253814697265625,-0.0273132435977458953857421875,-0.015925191342830657958984375,-0.02825245447456836700439453125,0.036430262029170989990234375,-0.14324755966663360595703125,-0.0177376009523868560791015625,0.0608963780105113983154296875,0.09307761490345001220703125,-0.036084182560443878173828125,-0.088166661560535430908203125,0.2295707762241363525390625,0.00882562808692455291748046875,-0.2476422488689422607421875,-0.018644563853740692138671875,0.111753948032855987548828125,0.2417626678943634033203125,0.1567514240741729736328125,0.08231486380100250244140625,0.0027167662046849727630615234375,-0.1228359043598175048828125,0.1269411146640777587890625,-0.30703341960906982421875,0.036371864378452301025390625,0.11884380877017974853515625,0.05576278269290924072265625,0.1609418392181396484375,0.055763490498065948486328125,-0.222653448581695556640625,0.1256993710994720458984375,0.0595787204802036285400390625,-0.21104861795902252197265625,0.03603160381317138671875,0.1201765835285186767578125,-0.122904814779758453369140625,0.0040913703851401805877685546875,-0.074534945189952850341796875,0.2550373077392578125,0.15751941502094268798828125,-0.121970929205417633056640625,-0.112113654613494873046875,0.16681911051273345947265625,-0.1755174100399017333984375,-0.049537599086761474609375,0.0339976884424686431884765625,-0.075662314891815185546875,-0.1839790046215057373046875,-0.2699979245662689208984375,-0.0608558952808380126953125,0.4075706899166107177734375,0.234100043773651123046875,-0.20711182057857513427734375,-0.025517679750919342041015625,-0.036641262471675872802734375,-0.02578645385801792144775390625,0.14198982715606689453125,0.15807449817657470703125,-0.035809934139251708984375,0.0352045856416225433349609375,-0.0608323328197002410888671875,0.0039746579714119434356689453125,0.2008558809757232666015625,-0.03865642845630645751953125,0.0005792908486910164356231689453125,0.24190004169940948486328125,0.0194794200360774993896484375,-0.004474210552871227264404296875,0.0119540356099605560302734375,0.039952389895915985107421875,-0.18217267096042633056640625,-0.0118770264089107513427734375,-0.18807618319988250732421875,-0.065849147737026214599609375,-0.0008622436434961855411529541015625,0.02582546137273311614990234375,0.010433553718030452728271484375,0.110477648675441741943359375,-0.2113349437713623046875,0.17622758448123931884765625,-0.055747695267200469970703125,-0.0466230623424053192138671875,-0.068600840866565704345703125,0.031889073550701141357421875,-0.0828497409820556640625,-0.029910691082477569580078125,0.15907968580722808837890625,-0.19319236278533935546875,0.11778084933757781982421875,0.2095436155796051025390625,-0.019202463328838348388671875,0.10695792734622955322265625,0.073748148977756500244140625,0.0736638009548187255859375,-0.001370702055282890796661376953125,-0.02355437912046909332275390625,-0.20844876766204833984375,-0.0444831959903240203857421875,0.074215613305568695068359375,-0.0521770380437374114990234375,0.083514638245105743408203125,0.015368255786597728729248046875],[-0.11110548675060272216796875,0.11809639632701873779296875,0.091809011995792388916015625,-0.067967005074024200439453125,-0.12697528302669525146484375,-0.000916493474505841732025146484375,-0.037507452070713043212890625,-0.14764524996280670166015625,0.152968823909759521484375,-0.19655369222164154052734375,0.14219684898853302001953125,-0.05215974152088165283203125,-0.19192455708980560302734375,0.117122650146484375,-0.0492362938821315765380859375,0.214897215366363525390625,-0.214820921421051025390625,-0.115869142115116119384765625,-0.099028281867504119873046875,-0.0553098432719707489013671875,0.04759354889392852783203125,0.055761940777301788330078125,-0.005144032649695873260498046875,0.04702748358249664306640625,-0.10483209788799285888671875,-0.254306137561798095703125,-0.082916520535945892333984375,-0.10414136946201324462890625,0.033173508942127227783203125,0.0461871959269046783447265625,-0.0458779595792293548583984375,-0.03966946899890899658203125,-0.116969712078571319580078125,0.015247168950736522674560546875,0.0518349967896938323974609375,0.0364276282489299774169921875,-0.090241290628910064697265625,-0.08900941908359527587890625,0.186772406101226806640625,-0.00624475814402103424072265625,-0.20702175796031951904296875,-0.0232488922774791717529296875,0.1372118890285491943359375,0.2148506641387939453125,0.225987970829010009765625,0.078500322997570037841796875,-0.01571041904389858245849609375,-0.096937708556652069091796875,0.1310349404811859130859375,-0.314594268798828125,-0.01890738867223262786865234375,0.071216352283954620361328125,0.02890579216182231903076171875,0.118036977946758270263671875,0.121254079043865203857421875,-0.24387423694133758544921875,0.076483428478240966796875,0.08871300518512725830078125,-0.19537074863910675048828125,0.0545848123729228973388671875,0.03483684360980987548828125,-0.067436836659908294677734375,0.00763587653636932373046875,-0.0009712459868751466274261474609375,0.2762407362461090087890625,0.1608039438724517822265625,-0.116481028497219085693359375,-0.113807596266269683837890625,0.17924816906452178955078125,-0.18449996411800384521484375,-0.02462988905608654022216796875,0.0494926162064075469970703125,-0.111766569316387176513671875,-0.17760412395000457763671875,-0.23148424923419952392578125,-0.074282981455326080322265625,0.454496681690216064453125,0.18154750764369964599609375,-0.1292340755462646484375,-0.0192733891308307647705078125,0.01329685561358928680419921875,-0.0040690763853490352630615234375,0.1592360436916351318359375,0.103488914668560028076171875,-0.0607735551893711090087890625,-0.070461131632328033447265625,-0.07941891252994537353515625,-0.014845126308500766754150390625,0.20052550733089447021484375,-0.091947637498378753662109375,0.008567430078983306884765625,0.24240155518054962158203125,0.0083176977932453155517578125,-0.039577953517436981201171875,-0.00132197700440883636474609375,0.07016168534755706787109375,-0.1787689626216888427734375,-0.02486598491668701171875,-0.17752166092395782470703125,-0.08691243827342987060546875,0.0047506052069365978240966796875,-0.01227406971156597137451171875,0.0347230099141597747802734375,0.14898264408111572265625,-0.18452958762645721435546875,0.107569448649883270263671875,-0.0604714639484882354736328125,-0.0503855384886264801025390625,-0.06811110675334930419921875,0.00576139427721500396728515625,-0.09458054602146148681640625,-0.0069472230970859527587890625,0.14878188073635101318359375,-0.1452741324901580810546875,0.1339232027530670166015625,0.1872427463531494140625,-0.066206298768520355224609375,0.13684117794036865234375,0.0570499934256076812744140625,0.0482503511011600494384765625,-0.011751725338399410247802734375,0.013656340539455413818359375,-0.16672427952289581298828125,-0.0699186027050018310546875,0.0307961516082286834716796875,-0.042409949004650115966796875,0.050264678895473480224609375,0.013781501911580562591552734375],[-0.117247827351093292236328125,0.0773008167743682861328125,0.0778691470623016357421875,-0.002970364876091480255126953125,-0.0425134412944316864013671875,-0.0513612665235996246337890625,-0.10020567476749420166015625,-0.104723401367664337158203125,0.12958158552646636962890625,-0.16686893999576568603515625,0.2070281207561492919921875,-0.0457900352776050567626953125,-0.17777337133884429931640625,0.039931349456310272216796875,-0.0841401517391204833984375,0.1618914306163787841796875,-0.225939810276031494140625,-0.10685129463672637939453125,-0.071388266980648040771484375,-0.039888702332973480224609375,0.08465878665447235107421875,0.0333442874252796173095703125,-0.00510139763355255126953125,-0.006515092216432094573974609375,-0.1422405540943145751953125,-0.3132434785366058349609375,-0.10996626317501068115234375,-0.077536165714263916015625,0.089266054332256317138671875,-0.02606000937521457672119140625,-0.0469185672700405120849609375,-0.0419640205800533294677734375,-0.13298618793487548828125,-0.010926480405032634735107421875,0.0407865680754184722900390625,0.068441353738307952880859375,-0.0368763320147991180419921875,-0.024292014539241790771484375,0.192290604114532470703125,0.00887827016413211822509765625,-0.2079466879367828369140625,0.005468019284307956695556640625,0.074922978878021240234375,0.2549012601375579833984375,0.1982795298099517822265625,0.139157354831695556640625,-0.01560638658702373504638671875,-0.165683746337890625,0.0848318040370941162109375,-0.26530754566192626953125,0.0141778886318206787109375,0.11688078939914703369140625,0.0709376633167266845703125,0.09244535863399505615234375,0.063770301640033721923828125,-0.18400882184505462646484375,0.0560084320604801177978515625,0.07252919673919677734375,-0.182187020778656005859375,0.078291572630405426025390625,0.079666502773761749267578125,-0.07723902165889739990234375,0.01510721631348133087158203125,0.00867200456559658050537109375,0.254767000675201416015625,0.089500077068805694580078125,-0.14806930720806121826171875,-0.08623857796192169189453125,0.1836924850940704345703125,-0.1972518265247344970703125,-0.0078906007111072540283203125,0.0540515221655368804931640625,-0.0444665141403675079345703125,-0.21544484794139862060546875,-0.2965357303619384765625,-0.038284778594970703125,0.463315904140472412109375,0.1402598917484283447265625,-0.14101703464984893798828125,0.0273496806621551513671875,0.015068774111568927764892578125,-0.02665187604725360870361328125,0.19607627391815185546875,0.1431821882724761962890625,-0.119387544691562652587890625,-0.022046811878681182861328125,-0.07540138065814971923828125,0.01741167344152927398681640625,0.2097519934177398681640625,-0.03776037693023681640625,0.01110312901437282562255859375,0.1932635605335235595703125,-0.0016017281450331211090087890625,0.070696227252483367919921875,0.042788542807102203369140625,0.086552657186985015869140625,-0.140961170196533203125,-0.0148161910474300384521484375,-0.13713626563549041748046875,-0.008146208710968494415283203125,0.02674958668649196624755859375,-0.021907128393650054931640625,0.040758721530437469482421875,0.13310272991657257080078125,-0.091969288885593414306640625,0.113086976110935211181640625,-0.02497175894677639007568359375,-0.0503140427172183990478515625,0.009145558811724185943603515625,0.0335913263261318206787109375,-0.0932481288909912109375,-0.082505285739898681640625,0.13995955884456634521484375,-0.20043571293354034423828125,0.14073817431926727294921875,0.210029900074005126953125,0.004438801668584346771240234375,0.14323772490024566650390625,0.121516935527324676513671875,0.086720354855060577392578125,-0.013960548676550388336181640625,0.020212471485137939453125,-0.21372020244598388671875,-0.02082844078540802001953125,-0.0025293636135756969451904296875,-0.078341789543628692626953125,0.075116120278835296630859375,-0.010909982956945896148681640625]]', 3, 1, '2026-10-01 10:31:37', NULL),
(10, 5, '[[-0.0271291173994541168212890625,0.087405018508434295654296875,0.09220953285694122314453125,-0.018076002597808837890625,-0.0866155922412872314453125,0.09213745594024658203125,-0.02402798645198345184326171875,-0.144875466823577880859375,0.16241468489170074462890625,-0.109345383942127227783203125,0.20989541709423065185546875,0.00862356089055538177490234375,-0.21881116926670074462890625,-0.0059858183376491069793701171875,-0.007518687285482883453369140625,0.13040368258953094482421875,-0.109945960342884063720703125,-0.199693739414215087890625,-0.103005208075046539306640625,-0.0278281159698963165283203125,-0.059438712894916534423828125,0.007793552242219448089599609375,0.06329126656055450439453125,0.0262738727033138275146484375,-0.13993601500988006591796875,-0.3071075975894927978515625,-0.0658792555332183837890625,-0.13891561329364776611328125,0.02831255458295345306396484375,-0.0420456565916538238525390625,-0.06415288150310516357421875,0.008020703680813312530517578125,-0.1428805887699127197265625,-0.01770887337625026702880859375,0.0883681774139404296875,0.077556669712066650390625,-0.0467708967626094818115234375,-0.080194301903247833251953125,0.2594632208347320556640625,0.03163899481296539306640625,-0.15636201202869415283203125,-0.02826062031090259552001953125,0.0526022613048553466796875,0.24448792636394500732421875,0.20675945281982421875,0.0524590872228145599365234375,0.0434343628585338592529296875,-0.08585135638713836669921875,0.08022452890872955322265625,-0.262914180755615234375,0.0550027899444103240966796875,0.124121189117431640625,0.144390046596527099609375,0.077624969184398651123046875,0.05304141342639923095703125,-0.1239455640316009521484375,-0.00072531751357018947601318359375,0.10024647414684295654296875,-0.2044847011566162109375,0.0246127359569072723388671875,0.0336566232144832611083984375,-0.0299488417804241180419921875,-0.062540821731090545654296875,-0.089390076696872711181640625,0.3396314084529876708984375,0.13497106730937957763671875,-0.1503469049930572509765625,-0.066584609448909759521484375,0.18052582442760467529296875,-0.1429772675037384033203125,-0.087777085602283477783203125,0.02632148377597332000732421875,-0.100779466331005096435546875,-0.15312077105045318603515625,-0.15981192886829376220703125,-0.0261754430830478668212890625,0.49215114116668701171875,0.169548213481903076171875,-0.24234771728515625,0.0214348249137401580810546875,-0.135370314121246337890625,-0.0462098009884357452392578125,-0.004694993607699871063232421875,0.062741525471210479736328125,-0.0635762512683868408203125,0.03062795288860797882080078125,-0.00291864597238600254058837890625,-0.056498505175113677978515625,0.24232326447963714599609375,-0.025270275771617889404296875,0.00269797258079051971435546875,0.1901268064975738525390625,0.00653368793427944183349609375,-0.02069989778101444244384765625,0.077159233391284942626953125,-0.0239805690944194793701171875,-0.0477772057056427001953125,-0.0508123934268951416015625,-0.18071265518665313720703125,-0.109144270420074462890625,-0.108818180859088897705078125,-0.0407237112522125244140625,0.0514981262385845184326171875,0.0515770576894283294677734375,-0.268702983856201171875,0.17979602515697479248046875,0.00378736970014870166778564453125,-0.08961592614650726318359375,0.0551791600883007049560546875,0.01719417981803417205810546875,-0.075177110731601715087890625,-0.05742515623569488525390625,0.2135064899921417236328125,-0.347043931484222412109375,0.10534942150115966796875,0.14683640003204345703125,0.019523493945598602294921875,0.1774276196956634521484375,0.0437230579555034637451171875,0.12723793089389801025390625,0.0019684894941747188568115234375,0.01898811757564544677734375,-0.134838879108428955078125,-0.12534652650356292724609375,0.0611316300928592681884765625,-0.046903096139430999755859375,0.0952859222888946533203125,0.0348147489130496978759765625],[-0.045213676989078521728515625,0.15014363825321197509765625,0.111505232751369476318359375,-0.0488316752016544342041015625,-0.17339046299457550048828125,-0.0386753268539905548095703125,-0.0547664165496826171875,-0.1572883129119873046875,0.21573984622955322265625,-0.0869157314300537109375,0.22335048019886016845703125,-0.0357920564711093902587890625,-0.23273797333240509033203125,-0.006047776900231838226318359375,-0.0585736371576786041259765625,0.171816647052764892578125,-0.1737292706966400146484375,-0.15674377977848052978515625,-0.078817121684551239013671875,0.001587075530551373958587646484375,-0.008284561336040496826171875,-0.011475176550447940826416015625,-0.01428563706576824188232421875,0.06509332358837127685546875,-0.07246388494968414306640625,-0.327484071254730224609375,-0.0344275943934917449951171875,-0.071248270571231842041015625,0.033743269741535186767578125,-0.13246731460094451904296875,-0.010536192916333675384521484375,0.1136077344417572021484375,-0.18010997772216796875,-0.0491785816848278045654296875,0.00460389070212841033935546875,0.0604686923325061798095703125,0.00976406224071979522705078125,-0.12826432287693023681640625,0.12177012860774993896484375,-0.08426703512668609619140625,-0.3150582611560821533203125,-0.055556409060955047607421875,0.0249466598033905029296875,0.24781121313571929931640625,0.22370569407939910888671875,-0.0330431051552295684814453125,0.009556047618389129638671875,-0.08708779513835906982421875,0.119998000562191009521484375,-0.2412398159503936767578125,-0.008369323797523975372314453125,0.121676623821258544921875,0.040349058806896209716796875,0.0296167470514774322509765625,0.0153020508587360382080078125,-0.187364518642425537109375,0.00304831750690937042236328125,0.087416462600231170654296875,-0.17101211845874786376953125,-0.056229196488857269287109375,0.12982654571533203125,-0.09183919429779052734375,-0.007559630088508129119873046875,-0.116042025387287139892578125,0.25052344799041748046875,0.110827393829822540283203125,-0.108903281390666961669921875,-0.120377965271472930908203125,0.14629448950290679931640625,-0.1824119389057159423828125,-0.026576317846775054931640625,0.0363781712949275970458984375,-0.11977998912334442138671875,-0.15805207192897796630859375,-0.259136140346527099609375,-0.02506029047071933746337890625,0.4171859920024871826171875,0.12711973488330841064453125,-0.1799173653125762939453125,0.0474538467824459075927734375,-0.1038541495800018310546875,0.02790161781013011932373046875,0.02208625338971614837646484375,0.10147397220134735107421875,-0.0189807303249835968017578125,0.070316679775714874267578125,-0.08180396258831024169921875,-0.0029787807725369930267333984375,0.24936820566654205322265625,-0.04803435504436492919921875,0.03861086070537567138671875,0.2529108226299285888671875,-0.02925217337906360626220703125,-0.07236611843109130859375,0.0210966430604457855224609375,0.0047281417064368724822998046875,-0.0574658811092376708984375,0.0263406299054622650146484375,-0.150515258312225341796875,0.0069330525584518909454345703125,-0.01682318188250064849853515625,-0.0543344803154468536376953125,0.006814482621848583221435546875,0.10849170386791229248046875,-0.22741408646106719970703125,0.134746015071868896484375,0.0309185273945331573486328125,0.052799396216869354248046875,0.0565736591815948486328125,-0.02691439352929592132568359375,-0.0437030494213104248046875,-0.102740533649921417236328125,0.21027581393718719482421875,-0.23521460592746734619140625,0.1858873665332794189453125,0.12591542303562164306640625,0.0840435028076171875,0.151787817478179931640625,0.02244646288454532623291015625,0.10491846501827239990234375,-0.0052196122705936431884765625,-0.073801793158054351806640625,-0.109278775751590728759765625,-0.037895612418651580810546875,0.085415787994861602783203125,-0.0988854467868804931640625,0.02862663008272647857666015625,0.0238431207835674285888671875],[-0.03929381072521209716796875,0.0820603668689727783203125,0.10093724727630615234375,0.03516773879528045654296875,-0.0284969620406627655029296875,0.030306808650493621826171875,-0.0350019074976444244384765625,-0.1697598993778228759765625,0.1775875985622406005859375,-0.096451126039028167724609375,0.22316639125347137451171875,-0.014875776134431362152099609375,-0.17804329097270965576171875,-0.042125172913074493408203125,-0.039962828159332275390625,0.1462208926677703857421875,-0.07721483707427978515625,-0.17738910019397735595703125,-0.04415594041347503662109375,-0.0215113051235675811767578125,0.0043704616837203502655029296875,0.02024725638329982757568359375,0.03728199005126953125,0.01987210847437381744384765625,-0.14576722681522369384765625,-0.33934104442596435546875,-0.102595575153827667236328125,-0.13135708868503570556640625,-0.014363254420459270477294921875,-0.060556299984455108642578125,-0.0601808130741119384765625,0.0494824610650539398193359375,-0.1607605516910552978515625,-0.02808921597898006439208984375,0.0559117607772350311279296875,0.0509981848299503326416015625,-0.008188863284885883331298828125,-0.0343477167189121246337890625,0.195748865604400634765625,0.05653734505176544189453125,-0.212560236454010009765625,-0.018265895545482635498046875,0.0523447208106517791748046875,0.2765238583087921142578125,0.174557507038116455078125,0.04357372224330902099609375,0.02166952751576900482177734375,-0.102282874286174774169921875,0.033155858516693115234375,-0.1859341561794281005859375,0.07188780605792999267578125,0.1035150587558746337890625,0.13223357498645782470703125,0.07563006877899169921875,0.01921415887773036956787109375,-0.16458587348461151123046875,-0.032221935689449310302734375,0.0355764068663120269775390625,-0.1966106593608856201171875,0.0201007165014743804931640625,0.01913524605333805084228515625,-0.011543088592588901519775390625,-0.07759754359722137451171875,-0.0521283335983753204345703125,0.3045662939548492431640625,0.14361737668514251708984375,-0.13601396977901458740234375,-0.06994627416133880615234375,0.1995317637920379638671875,-0.12771181762218475341796875,-0.027249090373516082763671875,0.041822530329227447509765625,-0.1335859596729278564453125,-0.18968476355075836181640625,-0.2008102834224700927734375,0.00373689201660454273223876953125,0.476256310939788818359375,0.0672285556793212890625,-0.24403218924999237060546875,0.02621840126812458038330078125,-0.1119038164615631103515625,-0.0261875279247760772705078125,-0.000987298204563558101654052734375,0.10596978664398193359375,-0.0432384014129638671875,0.096292220056056976318359375,0.022696532309055328369140625,-0.02346327714622020721435546875,0.21086572110652923583984375,-0.01879970543086528778076171875,-0.02351072616875171661376953125,0.2065551578998565673828125,-0.0410385765135288238525390625,-0.02781760133802890777587890625,0.08426916599273681640625,0.025170184671878814697265625,-0.02333290316164493560791015625,-0.02448624186217784881591796875,-0.1800273358821868896484375,-0.11568562686443328857421875,-0.055415086448192596435546875,-0.058517538011074066162109375,0.01471863128244876861572265625,0.08724217116832733154296875,-0.2869209349155426025390625,0.1882217824459075927734375,0.0610458739101886749267578125,-0.064377568662166595458984375,0.06850202381610870361328125,0.0435485430061817169189453125,-0.064730107784271240234375,-0.07347013056278228759765625,0.20457662642002105712890625,-0.3030626475811004638671875,0.1417668759822845458984375,0.1401545703411102294921875,0.045855887234210968017578125,0.18227612972259521484375,0.01193725876510143280029296875,0.123938389122486114501953125,-0.0076141650788486003875732421875,-0.01538763940334320068359375,-0.1546094715595245361328125,-0.0513768494129180908203125,0.064814291894435882568359375,-0.06398133933544158935546875,0.0475541092455387115478515625,0.030752383172512054443359375]]', 3, 1, '2026-10-01 10:43:36', NULL),
(11, 10, '[[-0.104411847889423370361328125,0.034767262637615203857421875,0.009480738081037998199462890625,-0.02011802978813648223876953125,-0.009422720409929752349853515625,-0.0323495306074619293212890625,0.02706904709339141845703125,-0.1567872464656829833984375,0.23223780095577239990234375,-0.08783209323883056640625,0.2411107718944549560546875,-0.0301155187189579010009765625,-0.17086327075958251953125,-0.14487315714359283447265625,-0.01222234405577182769775390625,0.1480253636837005615234375,-0.209232866764068603515625,-0.111939497292041778564453125,-0.08304072916507720947265625,-0.1424543559551239013671875,-0.0410152971744537353515625,-0.043371848762035369873046875,0.04797136783599853515625,0.0544099323451519012451171875,-0.1480262577533721923828125,-0.31441724300384521484375,-0.092471875250339508056640625,-0.20003791153430938720703125,-0.00254770554602146148681640625,-0.00132069247774779796600341796875,0.0389703214168548583984375,0.03225298225879669189453125,-0.15709602832794189453125,-0.0575528778135776519775390625,0.0131366811692714691162109375,0.0528725720942020416259765625,-0.082244031131267547607421875,-0.0505340062081813812255859375,0.2408498227596282958984375,-0.0315786302089691162109375,-0.06683476269245147705078125,-0.0595516972243785858154296875,0.012840382754802703857421875,0.264311015605926513671875,0.222217142581939697265625,0.0397908277809619903564453125,0.036073781549930572509765625,-0.075259394943714141845703125,0.185506522655487060546875,-0.27731859683990478515625,0.04603014886379241943359375,0.112955570220947265625,0.081971995532512664794921875,0.05801256000995635986328125,0.1255808770656585693359375,-0.114929161965847015380859375,0.01476634107530117034912109375,0.13046933710575103759765625,-0.200787365436553955078125,0.051119148731231689453125,-0.006194158457219600677490234375,-0.0409335307776927947998046875,-0.0562467612326145172119140625,-0.0289804376661777496337890625,0.2831395566463470458984375,0.182114660739898681640625,-0.125818073749542236328125,-0.0426389910280704498291015625,0.2196812331676483154296875,-0.12349127233028411865234375,-0.007957571186125278472900390625,0.029008470475673675537109375,-0.136045038700103759765625,-0.23472042381763458251953125,-0.287875711917877197265625,0.044257454574108123779296875,0.49570095539093017578125,0.11400367319583892822265625,-0.124398343265056610107421875,-0.019414089620113372802734375,-0.069454155862331390380859375,-0.00146866776049137115478515625,0.12289498746395111083984375,0.0458473823964595794677734375,-0.0956935584545135498046875,-0.089660465717315673828125,-0.05082227289676666259765625,0.0361352898180484771728515625,0.18179832398891448974609375,-0.0339764617383480072021484375,-0.08093059062957763671875,0.16447164118289947509765625,-0.07347361743450164794921875,0.00327963940799236297607421875,-0.003543808124959468841552734375,-0.00271624140441417694091796875,-0.03500382602214813232421875,0.06697972118854522705078125,-0.10737521946430206298828125,0.040477454662322998046875,0.080505423247814178466796875,-0.03455393016338348388671875,0.065593086183071136474609375,0.031549312174320220947265625,-0.1554987132549285888671875,0.09600864350795745849609375,0.01830241642892360687255859375,-0.0238806903362274169921875,-0.015163739211857318878173828125,-0.045281596481800079345703125,-0.141240894794464111328125,0.0469165258109569549560546875,0.1920616328716278076171875,-0.2789983451366424560546875,0.2548744976520538330078125,0.123176641762256622314453125,-0.026927947998046875,0.20853655040264129638671875,-0.012677903287112712860107421875,0.0486450493335723876953125,-0.0280756056308746337890625,-0.0447849370539188385009765625,-0.147736608982086181640625,-0.033094994723796844482421875,0.039163462817668914794921875,0.0189049243927001953125,0.07973325252532958984375,0.0196581073105335235595703125],[-0.15034975111484527587890625,0.0276558101177215576171875,0.096392236649990081787109375,-0.013427734375,-0.08763442933559417724609375,-0.065203540027141571044921875,-0.0558928549289703369140625,-0.15116660296916961669921875,0.09178911149501800537109375,-0.0657303035259246826171875,0.22269831597805023193359375,-0.049793504178524017333984375,-0.239768803119659423828125,-0.0312783606350421905517578125,-0.095085762441158294677734375,0.14616738259792327880859375,-0.18751628696918487548828125,-0.14221684634685516357421875,-0.112840496003627777099609375,-0.130834877490997314453125,-0.0203833319246768951416015625,0.02791579626500606536865234375,-0.0511323511600494384765625,-0.00055727548897266387939453125,-0.08335943520069122314453125,-0.2654747068881988525390625,-0.0341738052666187286376953125,-0.07386620342731475830078125,0.067218519747257232666015625,-0.082051478326320648193359375,0.093046128749847412109375,0.116067685186862945556640625,-0.1978192627429962158203125,0.00949491374194622039794921875,-0.002077159471809864044189453125,0.1128377020359039306640625,0.00810196809470653533935546875,-0.053618870675563812255859375,0.1827040612697601318359375,-0.020832359790802001953125,-0.167233943939208984375,-0.0549555234611034393310546875,0.041495822370052337646484375,0.320672214031219482421875,0.2370152771472930908203125,0.02294432558119297027587890625,0.0276146419346332550048828125,-0.0702272951602935791015625,0.098735667765140533447265625,-0.3205039799213409423828125,0.01008214056491851806640625,0.15181590616703033447265625,0.090378887951374053955078125,0.074789233505725860595703125,0.01417869888246059417724609375,-0.1612028181552886962890625,0.0464703477919101715087890625,0.078142918646335601806640625,-0.1738723814487457275390625,0.10052575170993804931640625,0.14536191523075103759765625,-0.17797036468982696533203125,-0.036385081708431243896484375,-0.0539660938084125518798828125,0.2864171564579010009765625,0.0603929646313190460205078125,-0.13046945631504058837890625,-0.108089081943035125732421875,0.2508102357387542724609375,-0.1656138002872467041015625,-0.072085924446582794189453125,0.0846426188945770263671875,-0.084862746298313140869140625,-0.15303553640842437744140625,-0.320043742656707763671875,0.04272334277629852294921875,0.4862193763256072998046875,0.130402624607086181640625,-0.164507687091827392578125,0.06145755946636199951171875,-0.102673329412937164306640625,0.01160499639809131622314453125,0.095291264355182647705078125,0.10925810039043426513671875,-0.0131420977413654327392578125,-0.056931979954242706298828125,-0.11273391544818878173828125,0.02203678153455257415771484375,0.25172793865203857421875,-0.0142316035926342010498046875,-0.02857491187751293182373046875,0.20399762690067291259765625,0.01344470866024494171142578125,-0.063393138349056243896484375,0.0029152333736419677734375,0.0574092157185077667236328125,-0.03573666512966156005859375,-0.0013837204314768314361572265625,-0.074814729392528533935546875,-0.005478261969983577728271484375,0.043333999812602996826171875,-0.044155575335025787353515625,0.0697712004184722900390625,0.0993108451366424560546875,-0.1094662845134735107421875,0.20786689221858978271484375,-0.0161343030631542205810546875,0.040904872119426727294921875,0.037821292877197265625,-0.055389821529388427734375,-0.0105990059673786163330078125,-0.011634481139481067657470703125,0.1931598484516143798828125,-0.2803684175014495849609375,0.21342290937900543212890625,0.15302382409572601318359375,0.0593338571488857269287109375,0.1578898131847381591796875,0.01475861109793186187744140625,0.14769913256168365478515625,-0.011608407832682132720947265625,-0.0371457971632480621337890625,-0.1551302373409271240234375,-0.0942857563495635986328125,-0.0349060036242008209228515625,-0.044574461877346038818359375,0.0296641774475574493408203125,0.097429089248180389404296875],[-0.13860179483890533447265625,0.051043771207332611083984375,0.051020778715610504150390625,-0.01820348016917705535888671875,-0.0390192978084087371826171875,0.008772130124270915985107421875,-0.01518001593649387359619140625,-0.0497912466526031494140625,0.14875455200672149658203125,-0.051459379494190216064453125,0.24203397333621978759765625,0.060131095349788665771484375,-0.268864691257476806640625,-0.02391210012137889862060546875,-0.055565059185028076171875,0.1125972568988800048828125,-0.13774974644184112548828125,-0.15151442587375640869140625,-0.16840253770351409912109375,-0.13080568611621856689453125,-0.00795792974531650543212890625,0.0591928698122501373291015625,-0.0068561094813048839569091796875,-0.014568857848644256591796875,-0.114761888980865478515625,-0.276715099811553955078125,-0.059832729399204254150390625,-0.064842879772186279296875,0.0542870126664638519287109375,-0.124455265700817108154296875,0.056505776941776275634765625,-0.0007014535367488861083984375,-0.1985470950603485107421875,-0.01298852078616619110107421875,0.00690483115613460540771484375,0.03692828118801116943359375,-0.019387729465961456298828125,-0.067814536392688751220703125,0.2355067431926727294921875,-0.031025268137454986572265625,-0.146174371242523193359375,0.012733854353427886962890625,0.021762512624263763427734375,0.3335697650909423828125,0.2048315703868865966796875,0.02527769096195697784423828125,0.01931166835129261016845703125,-0.048976190388202667236328125,0.095079958438873291015625,-0.303359806537628173828125,0.08894877135753631591796875,0.168955981731414794921875,0.0760799348354339599609375,0.06798820197582244873046875,0.06412525475025177001953125,-0.14938032627105712890625,-0.0246371440589427947998046875,0.15540693700313568115234375,-0.13622345030307769775390625,0.06520257890224456787109375,0.01022107899188995361328125,-0.0619929172098636627197265625,-0.074214197695255279541015625,-0.08444933593273162841796875,0.23714721202850341796875,0.079845570027828216552734375,-0.185135424137115478515625,-0.13558839261531829833984375,0.172350108623504638671875,-0.1268810331821441650390625,-0.060426928102970123291015625,0.05910153687000274658203125,-0.13386483490467071533203125,-0.18397943675518035888671875,-0.3157605826854705810546875,0.109767161309719085693359375,0.4769516885280609130859375,0.080713689327239990234375,-0.2004048526287078857421875,0.11381809413433074951171875,-0.059620320796966552734375,0.00887304358184337615966796875,0.07120786607265472412109375,0.09196959435939788818359375,-0.06763802468776702880859375,-0.01565148122608661651611328125,-0.07794700562953948974609375,0.052860893309116363525390625,0.2212778031826019287109375,0.018558502197265625,-0.1200225055217742919921875,0.15117473900318145751953125,-0.0080025754868984222412109375,-0.0370290912687778472900390625,0.057036422193050384521484375,0.12352804839611053466796875,-0.01593633554875850677490234375,-0.048020042479038238525390625,-0.113269217312335968017578125,0.0374514870345592498779296875,0.085973136126995086669921875,-0.03781159222126007080078125,-0.0189028494060039520263671875,0.0901525020599365234375,-0.10250432789325714111328125,0.2033912837505340576171875,0.02394596301019191741943359375,0.0248821787536144256591796875,0.015990205109119415283203125,-0.00325667741708457469940185546875,-0.075520388782024383544921875,0.001251525362022221088409423828125,0.15024782717227935791015625,-0.3351100385189056396484375,0.2656956613063812255859375,0.15282581746578216552734375,-0.0141438432037830352783203125,0.16811406612396240234375,0.04244197905063629150390625,0.08480799198150634765625,0.012738474644720554351806640625,0.0587913095951080322265625,-0.1706211268901824951171875,-0.143180549144744873046875,0.0176886618137359619140625,0.004210860468447208404541015625,0.08951394259929656982421875,0.0711288154125213623046875]]', 3, 1, '2026-10-01 12:07:07', NULL);
INSERT INTO `rrhh_rostros` (`id`, `usuario_id`, `descriptor_json`, `capturas`, `activo`, `fecha_enrolamiento`, `fecha_actualizacion`) VALUES
(12, 6, '[[-0.0894767940044403076171875,0.09326855838298797607421875,-0.009138635359704494476318359375,0.011859315447509288787841796875,-0.122092388570308685302734375,-0.048631727695465087890625,0.00352204474620521068572998046875,-0.151003360748291015625,0.17289181053638458251953125,-0.09873928129673004150390625,0.18633158504962921142578125,-0.015216775238513946533203125,-0.23199211061000823974609375,-0.0209433101117610931396484375,-0.0409790016710758209228515625,0.16470108926296234130859375,-0.09964267909526824951171875,-0.097330011427402496337890625,-0.17825372517108917236328125,-0.015592361800372600555419921875,-0.0321309156715869903564453125,0.03427864611148834228515625,0.12285475432872772216796875,0.1377232372760772705078125,-0.02497472800314426422119140625,-0.3656583726406097412109375,-0.055263705551624298095703125,-0.136365354061126708984375,-0.011757931672036647796630859375,-0.0073697953484952449798583984375,0.00325101497583091259002685546875,0.0455686859786510467529296875,-0.14859701693058013916015625,-0.0929524004459381103515625,0.0422034226357936859130859375,0.043485544621944427490234375,-0.082607328891754150390625,-0.01682246662676334381103515625,0.21136538684368133544921875,-0.06535835564136505126953125,-0.2528002262115478515625,-0.03024384193122386932373046875,0.0488952882587909698486328125,0.22974073886871337890625,0.17851139605045318603515625,0.07060615718364715576171875,0.0541863106191158294677734375,-0.1397874355316162109375,0.110645003616809844970703125,-0.2324382960796356201171875,0.0049640857614576816558837890625,0.1092201173305511474609375,0.071138106286525726318359375,0.00686323828995227813720703125,0.08253429830074310302734375,-0.115192234516143798828125,0.0223379991948604583740234375,0.1448286473751068115234375,-0.2487805783748626708984375,-0.009091868065297603607177734375,0.01543260924518108367919921875,-0.0046409587375819683074951171875,-0.0321261473000049591064453125,-0.0611485354602336883544921875,0.270295202732086181640625,0.146445691585540771484375,-0.14160446822643280029296875,-0.112223826348781585693359375,0.14274553954601287841796875,-0.2305277287960052490234375,-0.00630840100347995758056640625,0.14625658094882965087890625,-0.10285051167011260986328125,-0.2353669106960296630859375,-0.26999366283416748046875,-0.0531173646450042724609375,0.503953635692596435546875,0.13274683058261871337890625,-0.09678898751735687255859375,-0.01990824379026889801025390625,-0.114124715328216552734375,-0.0314691700041294097900390625,0.06065334379673004150390625,0.06932802498340606689453125,-0.0498278141021728515625,-0.068823955953121185302734375,-0.073166601359844207763671875,0.00208146148361265659332275390625,0.1632792651653289794921875,-0.04767076671123504638671875,-0.064408250153064727783203125,0.19005410373210906982421875,0.0087324641644954681396484375,-0.02137801982462406158447265625,-0.0162997506558895111083984375,0.098181046545505523681640625,-0.13130407035350799560546875,0.02343611419200897216796875,-0.1363303959369659423828125,-0.01788063533604145050048828125,-0.018669940531253814697265625,0.0288975946605205535888671875,0.0512892790138721466064453125,0.014203756116330623626708984375,-0.1394305527210235595703125,0.117085300385951995849609375,-0.0369007624685764312744140625,-0.00227528414689004421234130859375,0.03902651369571685791015625,0.016937293112277984619140625,-0.116474963724613189697265625,-0.076786167919635772705078125,0.151214182376861572265625,-0.259169638156890869140625,0.190725386142730712890625,0.10430033504962921142578125,-0.0490626879036426544189453125,0.1493242084980010986328125,0.008136562071740627288818359375,0.07472889125347137451171875,-0.0317275933921337127685546875,-0.0476158894598484039306640625,-0.16688467562198638916015625,-0.072302989661693572998046875,0.12321676313877105712890625,-0.0549024231731891632080078125,0.115544699132442474365234375,-0.03631150722503662109375],[-0.0361077003180980682373046875,0.08885680139064788818359375,0.0509441457688808441162109375,-0.0224867276847362518310546875,-0.1134246289730072021484375,-0.07292206585407257080078125,-0.01284845732152462005615234375,-0.15583582222461700439453125,0.171616971492767333984375,-0.08929808437824249267578125,0.2312192618846893310546875,-0.053805075585842132568359375,-0.261350333690643310546875,-0.052979446947574615478515625,-0.02315403334796428680419921875,0.19415335357189178466796875,-0.1757044494152069091796875,-0.09649549424648284912109375,-0.1071492135524749755859375,-0.053808160126209259033203125,0.0406572110950946807861328125,0.0396075285971164703369140625,0.089897833764553070068359375,0.027039788663387298583984375,-0.006551808677613735198974609375,-0.3716281354427337646484375,-0.09120476245880126953125,-0.086682021617889404296875,0.069758780300617218017578125,-0.001883076620288193225860595703125,0.0435984022915363311767578125,0.076213456690311431884765625,-0.11250607669353485107421875,-0.0595141313970088958740234375,0.044370315968990325927734375,-0.024636976420879364013671875,-0.093756608664989471435546875,-0.062059663236141204833984375,0.2298025190830230712890625,-0.04059316217899322509765625,-0.26533448696136474609375,-0.0250798203051090240478515625,0.028439782559871673583984375,0.21371571719646453857421875,0.1836819946765899658203125,0.115860082209110260009765625,0.044257141649723052978515625,-0.127413213253021240234375,0.0801706016063690185546875,-0.22733704745769500732421875,-0.041520886123180389404296875,0.15713290870189666748046875,0.0876311361789703369140625,-0.0504232347011566162109375,0.07570295035839080810546875,-0.12706805765628814697265625,0.0067394743673503398895263671875,0.1377951204776763916015625,-0.274044930934906005859375,-0.010623477399349212646484375,0.076673090457916259765625,-0.0827040970325469970703125,-0.0052551240660250186920166015625,-0.06902636587619781494140625,0.24834905564785003662109375,0.0679376423358917236328125,-0.13511581718921661376953125,-0.06307466328144073486328125,0.18858523666858673095703125,-0.18646116554737091064453125,-0.00179348490200936794281005859375,0.1173394620418548583984375,-0.1089458465576171875,-0.243595898151397705078125,-0.2478098571300506591796875,-0.0667844116687774658203125,0.489576995372772216796875,0.09549178183078765869140625,-0.082135207951068878173828125,-0.0053666415624320507049560546875,-0.0501154847443103790283203125,0.0006574502331204712390899658203125,0.104673616588115692138671875,0.07729916274547576904296875,-0.103750161826610565185546875,-0.07785141468048095703125,-0.099505901336669921875,-0.0560878217220306396484375,0.16140665113925933837890625,-0.09475345909595489501953125,-0.0188405513763427734375,0.25319206714630126953125,0.001811352442018687725067138671875,0.011933705769479274749755859375,-0.0311731882393360137939453125,0.02197895012795925140380859375,-0.07000006735324859619140625,0.01655898056924343109130859375,-0.112476341426372528076171875,-0.034126184880733489990234375,-0.012552711181342601776123046875,-0.0492162369191646575927734375,0.0593818761408329010009765625,0.0527476854622364044189453125,-0.13958418369293212890625,0.07462011277675628662109375,-0.027213640511035919189453125,0.0057602650485932826995849609375,0.01755879260599613189697265625,-0.015011937357485294342041015625,-0.07829441130161285400390625,-0.0958802402019500732421875,0.162189900875091552734375,-0.24368725717067718505859375,0.11746756732463836669921875,0.18384335935115814208984375,-0.01654179953038692474365234375,0.1444225311279296875,0.035271383821964263916015625,0.0879739820957183837890625,-0.0446937978267669677734375,-0.1003685891628265380859375,-0.18726791441440582275390625,-0.0464990474283695220947265625,0.099688351154327392578125,-0.0512177087366580963134765625,0.083993367850780487060546875,-0.02368598617613315582275390625],[-0.0626873672008514404296875,0.104060091078281402587890625,-0.0360533930361270904541015625,-0.0168636143207550048828125,-0.1502109467983245849609375,-0.0370972864329814910888671875,-0.01033967919647693634033203125,-0.15448667109012603759765625,0.16968627274036407470703125,-0.113686449825763702392578125,0.22985906898975372314453125,-0.044212855398654937744140625,-0.27873623371124267578125,-0.0196171663701534271240234375,-0.0316046066582202911376953125,0.17397777736186981201171875,-0.22002971172332763671875,-0.09096945822238922119140625,-0.17481029033660888671875,-0.0188160054385662078857421875,-0.0095461048185825347900390625,0.00923687778413295745849609375,0.087949432432651519775390625,0.084513373672962188720703125,-0.054091997444629669189453125,-0.4208178222179412841796875,-0.0591090507805347442626953125,-0.14444722235202789306640625,0.03000110574066638946533203125,-0.0363128297030925750732421875,0.037078797817230224609375,0.07908008992671966552734375,-0.095506727695465087890625,-0.0480143539607524871826171875,0.0433903597295284271240234375,-0.0286993682384490966796875,-0.070827223360538482666015625,-0.0599280558526515960693359375,0.203852951526641845703125,-0.04957483708858489990234375,-0.24738697707653045654296875,0.020608246326446533203125,0.0505737029016017913818359375,0.25269782543182373046875,0.18273313343524932861328125,0.0579006709158420562744140625,0.07319934666156768798828125,-0.144355237483978271484375,0.07796581089496612548828125,-0.22360657155513763427734375,-0.0341530479490756988525390625,0.14549760520458221435546875,0.051384113729000091552734375,-0.008471638895571231842041015625,0.104092575609683990478515625,-0.101488865911960601806640625,0.041082404553890228271484375,0.109514169394969940185546875,-0.2920579016208648681640625,-0.0118778906762599945068359375,0.066933967173099517822265625,0.0098689459264278411865234375,-0.01816801168024539947509765625,-0.045847512781620025634765625,0.2232883274555206298828125,0.119318656623363494873046875,-0.11700449883937835693359375,-0.11271654069423675537109375,0.116453401744365692138671875,-0.249471187591552734375,-0.04136435687541961669921875,0.073337040841579437255859375,-0.12778301537036895751953125,-0.2665412127971649169921875,-0.244602024555206298828125,-0.086112610995769500732421875,0.4828231334686279296875,0.1793726980686187744140625,-0.088911093771457672119140625,0.0222707204520702362060546875,-0.0572098977863788604736328125,-0.09448488056659698486328125,0.101220630109310150146484375,0.079409845173358917236328125,-0.085834138095378875732421875,-0.0815759003162384033203125,-0.0594541765749454498291015625,0.0469143651425838470458984375,0.172342002391815185546875,-0.0519441552460193634033203125,-0.035334132611751556396484375,0.24228839576244354248046875,0.02391479909420013427734375,-0.0868389308452606201171875,-0.0029411544091999530792236328125,0.020107664167881011962890625,-0.120500676333904266357421875,0.0159760229289531707763671875,-0.1250514090061187744140625,-0.045458972454071044921875,-0.010751664638519287109375,-0.017667539417743682861328125,0.0433654226362705230712890625,0.0063348822295665740966796875,-0.167410790920257568359375,0.11568494141101837158203125,-0.02966382540762424468994140625,-0.0262331925332546234130859375,0.02047348208725452423095703125,-0.00638839416205883026123046875,-0.099093057215213775634765625,-0.04476130008697509765625,0.171000063419342041015625,-0.24841584265232086181640625,0.16976974904537200927734375,0.17230223119258880615234375,0.048204474151134490966796875,0.13477046787738800048828125,0.010972335003316402435302734375,0.0076324469409883022308349609375,-0.0184104032814502716064453125,-0.0373497046530246734619140625,-0.1632789671421051025390625,-0.068683244287967681884765625,0.088595189154148101806640625,-0.056413672864437103271484375,0.107040025293827056884765625,-0.0576660446822643280029296875]]', 3, 1, '2026-10-01 13:32:39', NULL),
(13, 7, '[[-0.00945769250392913818359375,0.1044575870037078857421875,0.09628541767597198486328125,-0.0486151091754436492919921875,-0.11161102354526519775390625,-0.022811509668827056884765625,0.0027506048791110515594482421875,-0.17529727518558502197265625,0.1423399746417999267578125,-0.13764081895351409912109375,0.252256333827972412109375,-0.087805680930614471435546875,-0.20632399618625640869140625,0.07599167525768280029296875,-0.0551635511219501495361328125,0.16280372440814971923828125,-0.099077321588993072509765625,-0.1214830577373504638671875,-0.091303564608097076416015625,-0.079950489103794097900390625,0.044172413647174835205078125,0.067096360027790069580078125,0.069930292665958404541015625,0.07664088904857635498046875,-0.10578246414661407470703125,-0.2900674641132354736328125,-0.0677735805511474609375,-0.055524326860904693603515625,-0.00373788061551749706268310546875,-0.0596663951873779296875,-0.00305727683007717132568359375,0.0505586303770542144775390625,-0.12800557911396026611328125,-0.02273234911262989044189453125,0.086078889667987823486328125,0.038813449442386627197265625,-0.05315424501895904541015625,-0.106660597026348114013671875,0.24502743780612945556640625,-0.0172630734741687774658203125,-0.24776363372802734375,-0.0363492704927921295166015625,0.14020381867885589599609375,0.2684410512447357177734375,0.212458550930023193359375,0.0446839518845081329345703125,-0.047989882528781890869140625,-0.18127571046352386474609375,0.0878086984157562255859375,-0.17464983463287353515625,0.0425285063683986663818359375,0.086323849856853485107421875,0.02853172086179256439208984375,0.066332161426544189453125,0.031786121428012847900390625,-0.12186205387115478515625,0.03222011029720306396484375,0.1321710050106048583984375,-0.1966898441314697265625,-0.04977656900882720947265625,0.089859418570995330810546875,-0.1071736514568328857421875,-0.01629436016082763671875,-0.13146005570888519287109375,0.3022999465465545654296875,0.09568749368190765380859375,-0.1431122124195098876953125,-0.096428073942661285400390625,0.1307968199253082275390625,-0.14437623322010040283203125,-0.099796883761882781982421875,0.072256989777088165283203125,-0.124740429222583770751953125,-0.13693161308765411376953125,-0.2240757644176483154296875,-0.046671368181705474853515625,0.522475421428680419921875,0.089618258178234100341796875,-0.17936004698276519775390625,0.02067559398710727691650390625,-0.0525093413889408111572265625,-0.02721739001572132110595703125,0.14236570894718170166015625,0.14844949543476104736328125,-0.0052020815201103687286376953125,-0.061516813933849334716796875,-0.0221930928528308868408203125,-0.01356247998774051666259765625,0.2041883170604705810546875,-0.0616592653095722198486328125,-0.064281962811946868896484375,0.1897275745868682861328125,-0.0459695756435394287109375,-0.009054251015186309814453125,0.0488150604069232940673828125,0.066978953778743743896484375,-0.172326624393463134765625,0.069939084351062774658203125,-0.18445159494876861572265625,-0.082922928035259246826171875,-0.0604630373418331146240234375,0.0039448351599276065826416015625,0.04066886007785797119140625,0.13330893218517303466796875,-0.23880355060100555419921875,0.17164440453052520751953125,0.0202997960150241851806640625,-0.0380460135638713836669921875,0.104337655007839202880859375,0.00339046423323452472686767578125,-0.0485665909945964813232421875,-0.091882936656475067138671875,0.1413812339305877685546875,-0.29404914379119873046875,0.10832853615283966064453125,0.0956355035305023193359375,0.026789732277393341064453125,0.17674170434474945068359375,0.049546368420124053955078125,0.14126758277416229248046875,0.0065073971636593341827392578125,0.0067426259629428386688232421875,-0.2214414775371551513671875,-0.0076842778362333774566650390625,0.106241919100284576416015625,-0.0393383093178272247314453125,0.13711683452129364013671875,-0.0029388698749244213104248046875],[-0.060930661857128143310546875,0.097362138330936431884765625,0.044650495052337646484375,-0.053086943924427032470703125,-0.04723958671092987060546875,-0.0765635073184967041015625,-0.0126793943345546722412109375,-0.0527347065508365631103515625,0.10258162021636962890625,0.0078087695874273777008056640625,0.22243344783782958984375,0.009905586950480937957763671875,-0.235555708408355712890625,-0.094445668160915374755859375,0.002989786677062511444091796875,0.113256521522998809814453125,-0.156818389892578125,-0.05669306218624114990234375,-0.1675709187984466552734375,-0.07591708004474639892578125,-0.032126009464263916015625,0.0689083635807037353515625,0.000939570018090307712554931640625,0.00437553413212299346923828125,-0.0371087901294231414794921875,-0.180845081806182861328125,-0.01799624226987361907958984375,-0.09422458708286285400390625,0.0464777983725070953369140625,-0.107209555804729461669921875,0.0322910957038402557373046875,0.062206089496612548828125,-0.19239054620265960693359375,-0.08591234683990478515625,0.02175118215382099151611328125,0.0466652400791645050048828125,-0.027704976499080657958984375,-0.0256973616778850555419921875,0.1371898353099822998046875,-0.0205366425216197967529296875,-0.12939865887165069580078125,-0.0372650958597660064697265625,0.008930423296988010406494140625,0.2752170264720916748046875,0.17646585404872894287109375,0.02915556728839874267578125,-0.036093480885028839111328125,-0.02347595803439617156982421875,0.069238655269145965576171875,-0.2829820215702056884765625,0.04620857536792755126953125,0.1304676234722137451171875,0.08997724950313568115234375,0.075654506683349609375,0.0435800813138484954833984375,-0.1668932735919952392578125,0.00316394143737852573394775390625,0.117687515914440155029296875,-0.18215866386890411376953125,0.0315422229468822479248046875,0.0457709096372127532958984375,-0.0998065173625946044921875,-0.090571917593479156494140625,-0.14033091068267822265625,0.20682768523693084716796875,0.09218360483646392822265625,-0.11490680277347564697265625,-0.120927937328815460205078125,0.17555443942546844482421875,-0.118318371474742889404296875,-0.070309817790985107421875,0.0539416112005710601806640625,-0.080298922955989837646484375,-0.120090283453464508056640625,-0.26634824275970458984375,0.0603077821433544158935546875,0.3103088438510894775390625,0.138798892498016357421875,-0.1698836386203765869140625,0.03026355989277362823486328125,-0.126713693141937255859375,-0.00346944178454577922821044921875,-0.032485894858837127685546875,-0.0032572220079600811004638671875,-0.048095144331455230712890625,0.02602692134678363800048828125,-0.046518959105014801025390625,0.003764276392757892608642578125,0.1231807768344879150390625,-0.065453656017780303955078125,0.01492255367338657379150390625,0.208161771297454833984375,-0.02642343007028102874755859375,-0.0492925234138965606689453125,-0.0073472824878990650177001953125,-0.043420903384685516357421875,-0.010946703143417835235595703125,0.00075536849908530712127685546875,-0.1065256893634796142578125,0.007822536863386631011962890625,0.071317486464977264404296875,-0.1668076813220977783203125,0.0526167713105678558349609375,0.100416578352451324462890625,-0.1645095348358154296875,0.1293559968471527099609375,0.0453222356736660003662109375,0.02634848840534687042236328125,0.073382556438446044921875,0.0367405973374843597412109375,-0.0476093105971813201904296875,-0.08619563281536102294921875,0.1927798688411712646484375,-0.2408629357814788818359375,0.28357779979705810546875,0.1721619665622711181640625,0.02371990121901035308837890625,0.11213968694210052490234375,0.008532918058335781097412109375,0.16069193184375762939453125,-0.035299502313137054443359375,-0.011906775645911693572998046875,-0.1203580200672149658203125,-0.103634893894195556640625,0.03541596233844757080078125,0.00364990928210318088531494140625,-0.01570588164031505584716796875,0.08098743855953216552734375],[-0.067322634160518646240234375,0.129274785518646240234375,0.10007123649120330810546875,-0.0580515302717685699462890625,-0.16004346311092376708984375,-0.00905782543122768402099609375,-0.022103093564510345458984375,-0.16854564845561981201171875,0.1457451879978179931640625,-0.15467618405818939208984375,0.3018286526203155517578125,-0.08634109795093536376953125,-0.2810958325862884521484375,0.089027680456638336181640625,-0.066747121512889862060546875,0.17253579199314117431640625,-0.13826115429401397705078125,-0.12281356751918792724609375,-0.0553815104067325592041015625,-0.063108794391155242919921875,0.0753903687000274658203125,0.089918263256549835205078125,0.054420538246631622314453125,0.0297714769840240478515625,-0.121835954487323760986328125,-0.3226869106292724609375,-0.078002393245697021484375,-0.063060499727725982666015625,-0.014850818552076816558837890625,-0.060828022658824920654296875,-0.00863420963287353515625,0.095383010804653167724609375,-0.113827429711818695068359375,-0.03042195923626422882080078125,0.0614168830215930938720703125,0.0611683987081050872802734375,-0.062639631330966949462890625,-0.112174712121486663818359375,0.202659189701080322265625,-0.0417176298797130584716796875,-0.239604771137237548828125,-0.0318705551326274871826171875,0.153960704803466796875,0.2296311855316162109375,0.17575903236865997314453125,0.011488757096230983734130859375,0.001774563104845583438873291015625,-0.24024283885955810546875,0.031095564365386962890625,-0.18128274381160736083984375,0.0384907536208629608154296875,0.09664712846279144287109375,0.06823344528675079345703125,0.085370890796184539794921875,0.043229587376117706298828125,-0.15573810040950775146484375,0.0461904667317867279052734375,0.1295926272869110107421875,-0.1835009157657623291015625,-0.053772985935211181640625,0.1393313109874725341796875,-0.0585201866924762725830078125,0.0052384953014552593231201171875,-0.1063679158687591552734375,0.29947745800018310546875,0.099440209567546844482421875,-0.123511366546154022216796875,-0.099244587123394012451171875,0.1603558063507080078125,-0.12566052377223968505859375,-0.12741710245609283447265625,0.103913135826587677001953125,-0.14017195999622344970703125,-0.177152097225189208984375,-0.2099706232547760009765625,-0.02336255647242069244384765625,0.484901964664459228515625,0.083229534327983856201171875,-0.16134192049503326416015625,0.0197211541235446929931640625,-0.0191889889538288116455078125,-0.0512031428515911102294921875,0.139450550079345703125,0.1571942865848541259765625,-0.02230391465127468109130859375,-0.099130518734455108642578125,-0.0448486097157001495361328125,0.02225874550640583038330078125,0.22111104428768157958984375,-0.065689019858837127685546875,-0.0313348472118377685546875,0.20254097878932952880859375,0.0211386047303676605224609375,0.007516686804592609405517578125,0.08349253237247467041015625,0.0905585587024688720703125,-0.14108912646770477294921875,0.06302739679813385009765625,-0.1811206340789794921875,-0.0413314662873744964599609375,-0.080087013542652130126953125,-0.02073420584201812744140625,-0.0241298973560333251953125,0.144751727581024169921875,-0.16979296505451202392578125,0.13909275829792022705078125,-0.00236897240392863750457763671875,-0.06456057727336883544921875,0.0588778220117092132568359375,-0.052318029105663299560546875,0.00298135168850421905517578125,-0.080234207212924957275390625,0.1359284818172454833984375,-0.2736296951770782470703125,0.0911304652690887451171875,0.095164276659488677978515625,0.025596000254154205322265625,0.185817182064056396484375,0.044439710676670074462890625,0.14721985161304473876953125,0.010439316742122173309326171875,-0.03014602325856685638427734375,-0.2660999596118927001953125,0.0092053674161434173583984375,0.12248061597347259521484375,-0.0789305865764617919921875,0.0734483897686004638671875,-0.009054784663021564483642578125]]', 3, 1, '2026-10-01 13:33:57', NULL),
(14, 12, '[[-0.078185014426708221435546875,0.0075193517841398715972900390625,-0.0543243847787380218505859375,-0.09134466946125030517578125,-0.081895746290683746337890625,0.062359489500522613525390625,-0.071987323462963104248046875,-0.1325841248035430908203125,0.1847183704376220703125,-0.15635497868061065673828125,0.2088610231876373291015625,0.0456202290952205657958984375,-0.2479331195354461669921875,0.01749036274850368499755859375,-0.0493522025644779205322265625,0.07903455197811126708984375,-0.13825412094593048095703125,-0.14976488053798675537109375,-0.0458881556987762451171875,-0.02565893717110157012939453125,0.007067681290209293365478515625,-0.008287490345537662506103515625,0.03973226249217987060546875,0.08639399707317352294921875,-0.076891236007213592529296875,-0.3084972798824310302734375,-0.0967433452606201171875,-0.115454681217670440673828125,0.128938853740692138671875,-0.08120127022266387939453125,-0.0414871871471405029296875,0.014239621348679065704345703125,-0.123145528137683868408203125,0.063127182424068450927734375,0.014196704141795635223388671875,0.07853911817073822021484375,-0.02589901722967624664306640625,-0.02154654078185558319091796875,0.2921100556850433349609375,0.053346402943134307861328125,-0.21049474179744720458984375,-0.024675138294696807861328125,-0.02210317738354206085205078125,0.22969029843807220458984375,0.12553073465824127197265625,0.045145355165004730224609375,0.069467604160308837890625,-0.110201917588710784912109375,0.12776730954647064208984375,-0.2176141440868377685546875,0.097421281039714813232421875,0.15668706595897674560546875,0.17068468034267425537109375,0.062539897859096527099609375,0.01826298236846923828125,-0.22403953969478607177734375,-0.0347628928720951080322265625,0.12042020261287689208984375,-0.1576500833034515380859375,0.13464106619358062744140625,-0.000541004468686878681182861328125,-0.0378888212144374847412109375,0.000690494780428707599639892578125,-0.047831259667873382568359375,0.30924618244171142578125,0.122468650341033935546875,-0.17725031077861785888671875,-0.14052300155162811279296875,0.2307606041431427001953125,-0.14877237379550933837890625,-0.067645370960235595703125,0.114536762237548828125,-0.126779258251190185546875,-0.184307038784027099609375,-0.18795596063137054443359375,0.03694076836109161376953125,0.450103700160980224609375,0.12897105515003204345703125,-0.1267760097980499267578125,0.047203205525875091552734375,-0.13089378178119659423828125,-0.098372042179107666015625,-0.0057351901195943355560302734375,0.1075685024261474609375,-0.10779856145381927490234375,0.005777495913207530975341796875,-0.01442618854343891143798828125,-0.0200051330029964447021484375,0.2462669909000396728515625,-0.010230931453406810760498046875,-0.0361182391643524169921875,0.18935699760913848876953125,-0.010503972880542278289794921875,0.12644065916538238525390625,0.01437978260219097137451171875,0.092026643455028533935546875,-0.07744884490966796875,-0.02696491219103336334228515625,-0.071569703519344329833984375,-0.03086797706782817840576171875,-0.0522347390651702880859375,-0.11205287277698516845703125,0.06477881968021392822265625,0.091181002557277679443359375,-0.20524537563323974609375,0.18926157057285308837890625,-0.01380879618227481842041015625,-0.03120122663676738739013671875,0.041706688702106475830078125,0.134164631366729736328125,-0.085006006062030792236328125,-0.0760643482208251953125,0.1712190210819244384765625,-0.352154314517974853515625,0.24612097442150115966796875,0.18280255794525146484375,0.14362551271915435791015625,0.157448232173919677734375,0.0626151859760284423828125,0.095748998224735260009765625,0.0462798215448856353759765625,-0.015168969519436359405517578125,-0.1683675348758697509765625,-0.073091290891170501708984375,0.02924022637307643890380859375,-0.0449826754629611968994140625,0.02439534664154052734375,0.061646401882171630859375],[-0.12645699083805084228515625,-0.0087569020688533782958984375,0.046486727893352508544921875,-0.052363164722919464111328125,-0.077563814818859100341796875,0.0300765447318553924560546875,-0.035013325512409210205078125,-0.07829554378986358642578125,0.2065252363681793212890625,-0.1456646621227264404296875,0.1741506159305572509765625,0.014957566745579242706298828125,-0.25811278820037841796875,-0.0058213216252624988555908203125,-0.07886207103729248046875,0.142210423946380615234375,-0.10634315013885498046875,-0.15620197355747222900390625,0.01338787563145160675048828125,-0.0496930591762065887451171875,0.010487739928066730499267578125,-0.0061272121965885162353515625,0.0040749986656010150909423828125,0.0590448081493377685546875,-0.1862361431121826171875,-0.2718190848827362060546875,-0.109169937670230865478515625,-0.13774178922176361083984375,-0.0444829426705837249755859375,-0.0619470737874507904052734375,-0.0133970417082309722900390625,0.01462647132575511932373046875,-0.15233273804187774658203125,0.0371613316237926483154296875,0.02786604128777980804443359375,0.135761678218841552734375,0.0064561027102172374725341796875,-0.0471739284694194793701171875,0.22863139212131500244140625,0.0372779108583927154541015625,-0.200025498867034912109375,-0.01715136133134365081787109375,0.032820008695125579833984375,0.24540193378925323486328125,0.14859704673290252685546875,0.011081666685640811920166015625,0.0515313632786273956298828125,-0.0589995197951793670654296875,0.1445943415164947509765625,-0.2752653658390045166015625,0.0450053475797176361083984375,0.107680797576904296875,0.13276584446430206298828125,0.038213111460208892822265625,0.049582637846469879150390625,-0.18117435276508331298828125,-0.00207405094988644123077392578125,0.108692787587642669677734375,-0.169151961803436279296875,0.08912451565265655517578125,-0.02132235281169414520263671875,-0.0482414402067661285400390625,-0.013427310623228549957275390625,-0.01947150193154811859130859375,0.2917924821376800537109375,0.097354166209697723388671875,-0.19279801845550537109375,-0.08549778163433074951171875,0.2509663105010986328125,-0.16673816740512847900390625,-0.022620804607868194580078125,0.1173056662082672119140625,-0.13291792571544647216796875,-0.20180301368236541748046875,-0.2697781622409820556640625,0.01975186169147491455078125,0.503267467021942138671875,0.12937049567699432373046875,-0.1276921331882476806640625,0.086287997663021087646484375,-0.1363474428653717041015625,-0.013979564420878887176513671875,-0.0339110754430294036865234375,0.13158930838108062744140625,-0.02562631107866764068603515625,0.062505401670932769775390625,-0.034663982689380645751953125,0.0077059678733348846435546875,0.268410503864288330078125,-0.0074415612034499645233154296875,-0.0449286513030529022216796875,0.1852761209011077880859375,-0.004133420996367931365966796875,0.07946576178073883056640625,0.006979979574680328369140625,0.0517435111105442047119140625,-0.038322679698467254638671875,-0.09450094401836395263671875,-0.075544111430644989013671875,-0.0246823541820049285888671875,-0.0527419149875640869140625,-0.089025847613811492919921875,0.02716549672186374664306640625,0.090171992778778076171875,-0.260422766208648681640625,0.15951769053936004638671875,-0.0055283582769334316253662109375,-0.063488684594631195068359375,-0.0377758778631687164306640625,0.0933675467967987060546875,-0.08256876468658447265625,0.029480375349521636962890625,0.17344574630260467529296875,-0.372433841228485107421875,0.1928423345088958740234375,0.16442646086215972900390625,0.04034771025180816650390625,0.16757728159427642822265625,0.033923946321010589599609375,0.0401769690215587615966796875,0.0089788250625133514404296875,-0.0425858795642852783203125,-0.13106153905391693115234375,-0.11635576188564300537109375,-0.01600406877696514129638671875,-0.0675452649593353271484375,0.105451174080371856689453125,0.0665316879749298095703125],[-0.045458622276782989501953125,-0.02766975574195384979248046875,0.00276394630782306194305419921875,-0.0451572425663471221923828125,-0.087903834879398345947265625,4.85494165332056581974029541015625e-5,-0.027502454817295074462890625,-0.14395909011363983154296875,0.22058637440204620361328125,-0.17013053596019744873046875,0.22965626418590545654296875,0.030298881232738494873046875,-0.23631478846073150634765625,-0.015614765696227550506591796875,-0.0408293791115283966064453125,0.083975188434123992919921875,-0.117823459208011627197265625,-0.151533544063568115234375,-0.021076984703540802001953125,-0.05372153222560882568359375,0.042701683938503265380859375,-0.0049449601210653781890869140625,0.0056883716024458408355712890625,0.08642165362834930419921875,-0.17710329592227935791015625,-0.2427642643451690673828125,-0.098327986896038055419921875,-0.12744979560375213623046875,0.10104216635227203369140625,-0.0858956277370452880859375,-0.0534075759351253509521484375,0.01335615478456020355224609375,-0.17789088189601898193359375,0.00885436870157718658447265625,0.0015337024815380573272705078125,0.086113773286342620849609375,-0.02141173742711544036865234375,-0.0726763308048248291015625,0.23514898121356964111328125,0.07334625720977783203125,-0.215464770793914794921875,0.0049580833874642848968505859375,-0.0282998122274875640869140625,0.220501720905303955078125,0.08615173399448394775390625,0.0454516075551509857177734375,0.0683619678020477294921875,-0.098593570291996002197265625,0.108872495591640472412109375,-0.26032364368438720703125,0.103109024465084075927734375,0.13096763193607330322265625,0.1622216999530792236328125,0.02750106155872344970703125,2.460696850903332233428955078125e-5,-0.271112740039825439453125,-0.0041741593740880489349365234375,0.071165822446346282958984375,-0.21153737604618072509765625,0.11551944911479949951171875,0.058831326663494110107421875,0.0078081525862216949462890625,-0.0284195654094219207763671875,0.01722019352018833160400390625,0.2707968652248382568359375,0.122087873518466949462890625,-0.1687462627887725830078125,-0.072648681700229644775390625,0.1866628825664520263671875,-0.17669582366943359375,-0.014841385185718536376953125,0.1157894432544708251953125,-0.106197632849216461181640625,-0.2215581238269805908203125,-0.1872996389865875244140625,0.0431230850517749786376953125,0.5045640468597412109375,0.122922830283641815185546875,-0.1427157223224639892578125,0.05938605964183807373046875,-0.1518267095088958740234375,-0.02145124040544033050537109375,0.0383381284773349761962890625,0.06930802762508392333984375,-0.061273388564586639404296875,0.0565063767135143280029296875,-0.0551686026155948638916015625,0.024544991552829742431640625,0.22537241876125335693359375,-0.016300790011882781982421875,-0.01578567363321781158447265625,0.22803111374378204345703125,0.02530220709741115570068359375,0.064862586557865142822265625,0.02045481838285923004150390625,0.0549208223819732666015625,-0.066008158028125762939453125,-0.0325822867453098297119140625,-0.039599604904651641845703125,-0.0127941183745861053466796875,-0.00504004396498203277587890625,-0.073233850300312042236328125,0.0347613655030727386474609375,0.0455032698810100555419921875,-0.2510483264923095703125,0.2100845277309417724609375,0.0244553871452808380126953125,-0.08390986919403076171875,0.0235404632985591888427734375,0.054832927882671356201171875,-0.11895017325878143310546875,-0.02861384861171245574951171875,0.15726898610591888427734375,-0.368422448635101318359375,0.21484251320362091064453125,0.16341479122638702392578125,0.11357696354389190673828125,0.19639046490192413330078125,0.0530678145587444305419921875,0.0473906360566616058349609375,0.0441412627696990966796875,-0.0562270842492580413818359375,-0.15530176460742950439453125,-0.090125478804111480712890625,0.021321989595890045166015625,-0.1001842319965362548828125,0.075691528618335723876953125,0.0365472845733165740966796875]]', 3, 1, '2026-10-01 13:34:09', NULL),
(15, 9, '[[-0.14802916347980499267578125,0.0668205320835113525390625,0.168908894062042236328125,-0.12954096496105194091796875,-0.080067157745361328125,-0.01583631895482540130615234375,-0.01779375411570072174072265625,-0.15761731564998626708984375,0.18545798957347869873046875,-0.132449626922607421875,0.15612773597240447998046875,-0.001181804458610713481903076171875,-0.19622181355953216552734375,0.044217862188816070556640625,0.08101238310337066650390625,0.1631238758563995361328125,-0.15185807645320892333984375,-0.114966832101345062255859375,-0.13505075871944427490234375,-0.091145567595958709716796875,-0.1211865246295928955078125,0.01844399236142635345458984375,0.053735606372356414794921875,0.0306261479854583740234375,-0.15594746172428131103515625,-0.2668316364288330078125,-0.09894500672817230224609375,-0.099179513752460479736328125,0.01874096877872943878173828125,0.032111443579196929931640625,-0.043481409549713134765625,0.0200247876346111297607421875,-0.16510419547557830810546875,-0.03954188525676727294921875,0.07483299076557159423828125,0.1446857750415802001953125,-0.0528267510235309600830078125,-0.057836949825286865234375,0.207401096820831298828125,-0.097673475742340087890625,-0.21553348004817962646484375,-0.007743212394416332244873046875,0.088238514959812164306640625,0.13383002579212188720703125,0.20591832697391510009765625,0.0554575361311435699462890625,0.0424698293209075927734375,-0.11670549213886260986328125,0.116369403898715972900390625,-0.262706696987152099609375,0.1013647615909576416015625,0.104164786636829376220703125,-0.0555550046265125274658203125,0.095021314918994903564453125,0.11133508384227752685546875,-0.191152632236480712890625,0.02108542807400226593017578125,0.18634091317653656005859375,-0.168304920196533203125,0.03040959499776363372802734375,0.079794727265834808349609375,-0.064607523381710052490234375,-0.028329126536846160888671875,-0.01970688998699188232421875,0.25737202167510986328125,0.21278347074985504150390625,-0.143709659576416015625,-0.16652609407901763916015625,0.17571294307708740234375,-0.12015275657176971435546875,-0.04165194928646087646484375,0.078145690262317657470703125,-0.14093561470508575439453125,-0.1395533978939056396484375,-0.2819943130016326904296875,0.0303455181419849395751953125,0.4180175364017486572265625,0.133672297000885009765625,-0.15349733829498291015625,0.0003815100644715130329132080078125,-0.102584011852741241455078125,-0.014054496772587299346923828125,0.1000282764434814453125,0.083616562187671661376953125,-0.0257847718894481658935546875,-0.06460054218769073486328125,-0.004459357820451259613037109375,0.0087143890559673309326171875,0.2241951525211334228515625,0.004574879072606563568115234375,-0.0041427831165492534637451171875,0.171045780181884765625,0.001554480870254337787628173828125,-0.00507714785635471343994140625,-0.04051880538463592529296875,0.111828722059726715087890625,-0.12590885162353515625,-0.036563493311405181884765625,-0.19418799877166748046875,-0.0534267313778400421142578125,0.06170523166656494140625,0.069281108677387237548828125,0.0420201607048511505126953125,0.1862843334674835205078125,-0.23108254373073577880859375,0.183238565921783447265625,-0.025864236056804656982421875,-0.058172143995761871337890625,-0.004731920547783374786376953125,0.01740337349474430084228515625,-0.0073241065256297588348388671875,-0.015591303817927837371826171875,0.16119517385959625244140625,-0.2535980641841888427734375,0.21924673020839691162109375,0.1871662139892578125,-0.07669545710086822509765625,0.13075268268585205078125,0.0421264171600341796875,0.0615398921072483062744140625,0.031446151435375213623046875,0.02695780806243419647216796875,-0.163033306598663330078125,-0.075648762285709381103515625,0.0693522393703460693359375,-0.01144794560968875885009765625,0.091720230877399444580078125,0.079199172556400299072265625],[-0.1500904858112335205078125,0.13519065082073211669921875,0.102130658924579620361328125,-0.078564994037151336669921875,-0.0559746287763118743896484375,-0.0099963881075382232666015625,-0.0310126952826976776123046875,-0.110673256218433380126953125,0.1595622599124908447265625,-0.15510357916355133056640625,0.20002625882625579833984375,-0.001282897661440074443817138671875,-0.2240001857280731201171875,0.03109955228865146636962890625,-0.0259882397949695587158203125,0.186760962009429931640625,-0.13101314008235931396484375,-0.1208019554615020751953125,-0.15280044078826904296875,-0.14719198644161224365234375,-0.011258947663009166717529296875,0.080733038485050201416015625,-0.008564357645809650421142578125,-0.0358042232692241668701171875,-0.031674630939960479736328125,-0.2903399765491485595703125,-0.075584195554256439208984375,-0.01463893614709377288818359375,0.0355549156665802001953125,-0.0442530773580074310302734375,-0.04005514085292816162109375,0.0368584431707859039306640625,-0.18432645499706268310546875,-0.02930548600852489471435546875,0.01576575078070163726806640625,0.083596706390380859375,-0.0472356937825679779052734375,-0.0624205954372882843017578125,0.1420495510101318359375,0.008436708711087703704833984375,-0.18863141536712646484375,-0.015545531176030635833740234375,0.109709076583385467529296875,0.230345785617828369140625,0.24568153917789459228515625,0.068731747567653656005859375,-0.0385880284011363983154296875,-0.087528802454471588134765625,0.1010805666446685791015625,-0.269818842411041259765625,0.0513339824974536895751953125,0.103304803371429443359375,0.053421221673488616943359375,0.086404316127300262451171875,0.109321914613246917724609375,-0.1751933395862579345703125,0.03366450965404510498046875,0.090709127485752105712890625,-0.116670794785022735595703125,-0.0251863636076450347900390625,0.07671652734279632568359375,-0.1257279217243194580078125,-0.0472393222153186798095703125,-0.05125986039638519287109375,0.20927478373050689697265625,0.12362746894359588623046875,-0.080326177179813385009765625,-0.13196553289890289306640625,0.20518721640110015869140625,-0.1193384826183319091796875,-0.054160974919795989990234375,0.0448462702333927154541015625,-0.09117090702056884765625,-0.139127075672149658203125,-0.27864730358123779296875,0.075997829437255859375,0.4407631456851959228515625,0.13622908294200897216796875,-0.0809006989002227783203125,0.07133090496063232421875,-0.02274974249303340911865234375,-0.01819893531501293182373046875,0.110976018011569976806640625,0.064118325710296630859375,-0.10063455998897552490234375,-0.07544457912445068359375,-0.056943871080875396728515625,0.00247416994534432888031005859375,0.21982085704803466796875,-0.00306408735923469066619873046875,-0.0466965325176715850830078125,0.16114385426044464111328125,-0.0401901714503765106201171875,-0.005276345647871494293212890625,0.01081015169620513916015625,0.0860958099365234375,-0.086410723626613616943359375,0.005082755349576473236083984375,-0.1582603752613067626953125,-0.03563384711742401123046875,0.0348333753645420074462890625,-0.1005940735340118408203125,-0.02681442163884639739990234375,0.14349336922168731689453125,-0.20588214695453643798828125,0.111095428466796875,-0.0227383933961391448974609375,-0.005224772728979587554931640625,0.010164930485188961029052734375,0.01119619794189929962158203125,-0.040114380419254302978515625,-0.0060760299675166606903076171875,0.105450533330440521240234375,-0.22636191546916961669921875,0.1792933940887451171875,0.206655919551849365234375,-0.0441918559372425079345703125,0.16144050657749176025390625,0.0953624546527862548828125,0.10846804082393646240234375,0.035912744700908660888671875,-0.014530674554407596588134765625,-0.19300232827663421630859375,-0.124311454594135284423828125,0.0588116385042667388916015625,0.01374720036983489990234375,0.02027027308940887451171875,0.088466644287109375],[-0.115238301455974578857421875,0.12531292438507080078125,0.1538102328777313232421875,-0.016668878495693206787109375,-0.10186989605426788330078125,-0.019626565277576446533203125,-0.0236615128815174102783203125,-0.080230809748172760009765625,0.1409101784229278564453125,-0.0130132734775543212890625,0.20284281671047210693359375,-0.010169955901801586151123046875,-0.3052145540714263916015625,0.0388663671910762786865234375,0.013443336822092533111572265625,0.1663675606250762939453125,-0.13988770544528961181640625,-0.1197488009929656982421875,-0.15191738307476043701171875,-0.0494390241801738739013671875,-0.006034164689481258392333984375,0.01759429462254047393798828125,0.096425078809261322021484375,0.0254298709332942962646484375,-0.118290416896343231201171875,-0.2941829264163970947265625,-0.073879234492778778076171875,-0.087400920689105987548828125,0.0455667339265346527099609375,-0.13555403053760528564453125,-0.0391495041549205780029296875,0.061437077820301055908203125,-0.16237311065196990966796875,-0.016736447811126708984375,0.01016075350344181060791015625,0.02873918227851390838623046875,-0.06751120090484619140625,-0.090320132672786712646484375,0.209110260009765625,-0.0307259075343608856201171875,-0.24188114702701568603515625,-0.01466643624007701873779296875,-0.0091844536364078521728515625,0.2102946937084197998046875,0.24842672049999237060546875,-0.00336015294305980205535888671875,0.035747669637203216552734375,-0.09500534832477569580078125,0.0112115256488323211669921875,-0.30776607990264892578125,0.062502108514308929443359375,0.181302011013031005859375,0.02464809454977512359619140625,0.10318620502948760986328125,0.045375443994998931884765625,-0.169486522674560546875,0.0070703313685953617095947265625,0.158586680889129638671875,-0.148338258266448974609375,0.01716946065425872802734375,0.11749394237995147705078125,-0.051649630069732666015625,-0.081963770091533660888671875,-0.10076038539409637451171875,0.19030666351318359375,0.14984972774982452392578125,-0.1553449928760528564453125,-0.15107166767120361328125,0.117477782070636749267578125,-0.121759690344333648681640625,-0.058000065386295318603515625,0.13611471652984619140625,-0.1492216587066650390625,-0.185262501239776611328125,-0.2500641345977783203125,0.020294986665248870849609375,0.4050150215625762939453125,0.123091243207454681396484375,-0.21148790419101715087890625,-0.02291528321802616119384765625,-0.11635361611843109130859375,0.0274502001702785491943359375,0.0051461230032145977020263671875,0.03831429779529571533203125,-0.120260260999202728271484375,-0.01136533729732036590576171875,-0.061074621975421905517578125,0.0291356481611728668212890625,0.15310283005237579345703125,-0.002943561412394046783447265625,-0.02052099071443080902099609375,0.2275295257568359375,0.028532303869724273681640625,0.001370431040413677692413330078125,0.02309104613959789276123046875,0.096644051373004913330078125,-0.0065095461905002593994140625,-0.049194224178791046142578125,-0.15597851574420928955078125,-0.0334094204008579254150390625,0.02656083367764949798583984375,-0.070394456386566162109375,-0.03081830777227878570556640625,0.1172761619091033935546875,-0.19164042174816131591796875,0.20551191270351409912109375,0.00950715877115726470947265625,0.0177596695721149444580078125,0.01841445825994014739990234375,-0.01409933529794216156005859375,-0.0534499473869800567626953125,0.01584325730800628662109375,0.199529230594635009765625,-0.2935054004192352294921875,0.18239404261112213134765625,0.22736132144927978515625,-0.00066149071790277957916259765625,0.068635247647762298583984375,0.0366888456046581268310546875,0.102167181670665740966796875,-0.0471542067825794219970703125,-0.012043003924190998077392578125,-0.18385879695415496826171875,-0.0386209748685359954833984375,0.108270905911922454833984375,-0.05347813665866851806640625,0.00545640476047992706298828125,0.0370883941650390625]]', 3, 1, '2026-10-01 13:35:15', NULL);
INSERT INTO `rrhh_rostros` (`id`, `usuario_id`, `descriptor_json`, `capturas`, `activo`, `fecha_enrolamiento`, `fecha_actualizacion`) VALUES
(16, 13, '[[-0.060076139867305755615234375,0.14489908516407012939453125,0.07488210499286651611328125,0.0518142879009246826171875,-0.01420831121504306793212890625,0.0327669419348239898681640625,0.03009471110999584197998046875,-0.083430729806423187255859375,0.2697989642620086669921875,-0.056334130465984344482421875,0.19181545078754425048828125,0.00452207215130329132080078125,-0.217380225658416748046875,-0.014101676642894744873046875,-0.003230035305023193359375,0.11195777356624603271484375,-0.1284769475460052490234375,-0.08748243749141693115234375,-0.043329916894435882568359375,0.014702706597745418548583984375,0.124268233776092529296875,0.0441504381597042083740234375,0.00819549895823001861572265625,0.0536494217813014984130859375,-0.053652577102184295654296875,-0.3810103237628936767578125,-0.0838326513767242431640625,-0.082442589104175567626953125,0.083142213523387908935546875,-0.047529153525829315185546875,0.0063257203437387943267822265625,0.05124978721141815185546875,-0.20434300601482391357421875,-0.05374698340892791748046875,-0.02985851652920246124267578125,-0.008425711654126644134521484375,-0.1023704707622528076171875,-0.047437898814678192138671875,0.18010567128658294677734375,0.0262877605855464935302734375,-0.2011368274688720703125,-0.0288411043584346771240234375,-0.034017026424407958984375,0.252224147319793701171875,0.109525978565216064453125,0.06217335164546966552734375,0.06139577925205230712890625,-0.1508184969425201416015625,0.07912011444568634033203125,-0.20245659351348876953125,0.00581612996757030487060546875,0.19426770508289337158203125,0.10994397103786468505859375,0.05828358232975006103515625,0.081725217401981353759765625,-0.153783380985260009765625,0.01733716018497943878173828125,0.043919913470745086669921875,-0.247939765453338623046875,0.09087084233760833740234375,0.0371807105839252471923828125,-0.039451897144317626953125,-0.010918841697275638580322265625,-0.0353573150932788848876953125,0.1658801734447479248046875,0.084044881165027618408203125,-0.03993831574916839599609375,-0.13861717283725738525390625,0.17554934322834014892578125,-0.16512839496135711669921875,-0.011038723401725292205810546875,0.118654668331146240234375,-0.08327533304691314697265625,-0.2767966687679290771484375,-0.23687641322612762451171875,0.006844458170235157012939453125,0.4282772541046142578125,0.11331807076930999755859375,-0.14817009866237640380859375,0.0643410384654998779296875,-0.0649025142192840576171875,-0.0485642738640308380126953125,0.12477792799472808837890625,0.13223604857921600341796875,-0.05553017556667327880859375,0.00326483137905597686767578125,-0.0754558145999908447265625,0.036924816668033599853515625,0.17888690531253814697265625,-0.0427334941923618316650390625,-0.013044568710029125213623046875,0.22864128649234771728515625,0.00778911449015140533447265625,-0.02569045312702655792236328125,-0.012953810393810272216796875,0.0164116583764553070068359375,-0.0622786618769168853759765625,0.069602549076080322265625,-0.13858093321323394775390625,-0.0470071621239185333251953125,-0.00375554151833057403564453125,-0.002546484582126140594482421875,0.0061130602844059467315673828125,0.0549285449087619781494140625,-0.19375514984130859375,0.14115206897258758544921875,0.0419475473463535308837890625,-0.0378257334232330322265625,0.026903040707111358642578125,-0.038326181471347808837890625,-0.13967649638652801513671875,-0.03264354169368743896484375,0.14679561555385589599609375,-0.2666512429714202880859375,0.18562056124210357666015625,0.11013402044773101806640625,-0.02518271841108798980712890625,0.15500660240650177001953125,-0.0118365399539470672607421875,0.11790944635868072509765625,0.009804992936551570892333984375,-0.095146931707859039306640625,-0.19362056255340576171875,-0.0196795426309108734130859375,0.096506573259830474853515625,-0.02036975510418415069580078125,-0.02098275534808635711669921875,-0.04551692306995391845703125],[-0.118306271731853485107421875,0.106025874614715576171875,0.1396448910236358642578125,-0.00081288604997098445892333984375,-0.10696868598461151123046875,-0.10451088845729827880859375,0.010793484747409820556640625,-0.11283336579799652099609375,0.19761489331722259521484375,-0.0298003815114498138427734375,0.24433462321758270263671875,0.0151352100074291229248046875,-0.16085787117481231689453125,-0.070320285856723785400390625,-0.0655078589916229248046875,0.11618031561374664306640625,-0.15284161269664764404296875,-0.106409303843975067138671875,-0.0512228198349475860595703125,-0.0982244312763214111328125,0.0348200984299182891845703125,-0.005879896692931652069091796875,0.012971202842891216278076171875,0.0306467525660991668701171875,-0.088236205279827117919921875,-0.289480030536651611328125,-0.0470581538975238800048828125,-0.1192352771759033203125,0.056198723614215850830078125,-0.10088028013706207275390625,0.02162961661815643310546875,0.0833466053009033203125,-0.20083820819854736328125,-0.07721675932407379150390625,-0.05679620802402496337890625,0.0284307301044464111328125,0.0218895971775054931640625,-0.0529828332364559173583984375,0.140616238117218017578125,-0.0400005094707012176513671875,-0.22265611588954925537109375,0.0025965278036892414093017578125,-0.02473654411733150482177734375,0.2562179863452911376953125,0.149659216403961181640625,-0.0446424782276153564453125,0.0590676851570606231689453125,-0.08254371583461761474609375,0.077124021947383880615234375,-0.13638798892498016357421875,0.0017899759113788604736328125,0.15749514102935791015625,0.118014328181743621826171875,-0.0438534915447235107421875,0.02290938794612884521484375,-0.1105361282825469970703125,0.0100934319198131561279296875,0.09400598704814910888671875,-0.182712495326995849609375,0.03985680639743804931640625,0.1428185999393463134765625,-0.079801626503467559814453125,-0.0262342877686023712158203125,-0.0244719125330448150634765625,0.2044636905193328857421875,0.087485097348690032958984375,-0.079345457255840301513671875,-0.114999711513519287109375,0.15316574275493621826171875,-0.118556700646877288818359375,-0.037059612572193145751953125,0.05757154524326324462890625,-0.11757840216159820556640625,-0.1715272963047027587890625,-0.2793690264225006103515625,0.07142388820648193359375,0.4523773491382598876953125,0.092035524547100067138671875,-0.18809600174427032470703125,0.069178082048892974853515625,-0.1937392652034759521484375,0.044289819896221160888671875,0.07142017781734466552734375,0.0743101537227630615234375,-0.107885830104351043701171875,0.064512737095355987548828125,-0.1552660167217254638671875,0.000396914780139923095703125,0.15565882623195648193359375,0.01405508816242218017578125,-0.0371575318276882171630859375,0.17933046817779541015625,0.00793787650763988494873046875,-0.055948622524738311767578125,0.014995173551142215728759765625,-0.0080378949642181396484375,-0.0969416201114654541015625,0.02455434761941432952880859375,-0.10575439035892486572265625,-0.0472435764968395233154296875,0.03799866139888763427734375,-0.07779227197170257568359375,0.0028234780766069889068603515625,0.09626807272434234619140625,-0.1929912567138671875,0.093643300235271453857421875,0.0139233767986297607421875,0.012613815255463123321533203125,0.011599771678447723388671875,0.0214182436466217041015625,-0.0511121414601802825927734375,-0.07905893027782440185546875,0.137797772884368896484375,-0.20489978790283203125,0.17831186950206756591796875,0.124654941260814666748046875,0.040485680103302001953125,0.1610148847103118896484375,0.078550375998020172119140625,0.08895333111286163330078125,-0.0426258407533168792724609375,-0.047839276492595672607421875,-0.0746524035930633544921875,-0.02108574099838733673095703125,0.063832424581050872802734375,-0.0514676533639430999755859375,0.098594792187213897705078125,0.03373508155345916748046875],[-0.07778434455394744873046875,0.0729620754718780517578125,0.05096752941608428955078125,-0.037606060504913330078125,-0.12663726508617401123046875,-0.0027382592670619487762451171875,-0.025222517549991607666015625,-0.1274193227291107177734375,0.2917523682117462158203125,-0.0594660229980945587158203125,0.215085685253143310546875,0.0584009625017642974853515625,-0.23286582529544830322265625,-0.03015292994678020477294921875,-0.07246337831020355224609375,0.095486320555210113525390625,-0.109980247914791107177734375,-0.12856252491474151611328125,-0.0304666124284267425537109375,-0.023023135960102081298828125,0.033945538103580474853515625,-0.021902166306972503662109375,0.03756439685821533203125,0.0784664452075958251953125,-0.10816420614719390869140625,-0.3373219966888427734375,-0.117756731808185577392578125,-0.12600140273571014404296875,0.066614396870136260986328125,-0.074394531548023223876953125,-0.023341305553913116455078125,0.053858391940593719482421875,-0.2027672231197357177734375,-0.061172984540462493896484375,-0.0603911466896533966064453125,0.06684397161006927490234375,-0.0507664382457733154296875,-0.10050897300243377685546875,0.17778982222080230712890625,-0.0180133171379566192626953125,-0.2302307188510894775390625,-0.029398001730442047119140625,-0.03422129154205322265625,0.23264364898204803466796875,0.14676003158092498779296875,0.02527778036892414093017578125,0.094508469104766845703125,-0.09691305458545684814453125,0.111101396381855010986328125,-0.221504688262939453125,0.07033295929431915283203125,0.1713478565216064453125,0.06608377397060394287109375,-0.0173651911318302154541015625,0.09795324504375457763671875,-0.1617172062397003173828125,0.02111308090388774871826171875,0.122613020241260528564453125,-0.20434378087520599365234375,0.082094602286815643310546875,0.071279585361480712890625,0.01967872865498065948486328125,-0.0403273515403270721435546875,-0.0586433820426464080810546875,0.22724427282810211181640625,0.17236493527889251708984375,-0.08726929128170013427734375,-0.11695449054241180419921875,0.2184767425060272216796875,-0.19059406220912933349609375,-0.0403662584722042083740234375,0.09245182573795318603515625,-0.128035366535186767578125,-0.23298047482967376708984375,-0.2598856389522552490234375,0.0375957228243350982666015625,0.4830491542816162109375,0.1251095831394195556640625,-0.144770920276641845703125,0.069654308259487152099609375,-0.08060692250728607177734375,-0.0133610703051090240478515625,0.082831464707851409912109375,0.0624713338911533355712890625,-0.09692968428134918212890625,0.0409315116703510284423828125,-0.1384138166904449462890625,0.0039217360317707061767578125,0.24748419225215911865234375,0.02043296210467815399169921875,-0.00197606137953698635101318359375,0.23166646063327789306640625,0.00290078110992908477783203125,-0.022475659847259521484375,0.0376321636140346527099609375,0.0874965488910675048828125,-0.061874091625213623046875,0.027337320148944854736328125,-0.13670708239078521728515625,0.01234739087522029876708984375,0.092315256595611572265625,-0.073430441319942474365234375,-0.0272745378315448760986328125,0.070021696388721466064453125,-0.19818176329135894775390625,0.1126917302608489990234375,0.005285968072712421417236328125,-0.0165048725903034210205078125,0.008922413922846317291259765625,-0.0409211255609989166259765625,-0.14122174680233001708984375,-0.0173061080276966094970703125,0.217315495014190673828125,-0.259683907032012939453125,0.22871254384517669677734375,0.0990457236766815185546875,0.02368483506143093109130859375,0.13840283453464508056640625,0.04501450061798095703125,0.07805621623992919921875,-0.00801520235836505889892578125,-0.106561072170734405517578125,-0.16681493818759918212890625,-0.077283926308155059814453125,0.054974712431430816650390625,-0.111830569803714752197265625,0.040050067007541656494140625,0.035190783441066741943359375]]', 3, 1, '2026-10-02 07:47:08', NULL),
(17, 11, '[[-0.00537814013659954071044921875,0.103596292436122894287109375,0.0580546446144580841064453125,0.0309732444584369659423828125,-0.0486362278461456298828125,-0.09315849840641021728515625,-0.010675848461687564849853515625,-0.195767819881439208984375,0.1525097787380218505859375,-0.15666581690311431884765625,0.16840149462223052978515625,-0.0604983977973461151123046875,-0.13860411942005157470703125,0.0007402435294352471828460693359375,-0.006698031909763813018798828125,0.1985939443111419677734375,-0.16865040361881256103515625,-0.178232133388519287109375,-0.09786237776279449462890625,0.013653500936925411224365234375,0.0426783263683319091796875,0.0058950423263013362884521484375,-0.033243857324123382568359375,0.066925399005413055419921875,-0.1741342842578887939453125,-0.30425035953521728515625,-0.0760711729526519775390625,-0.11109681427478790283203125,0.025150515139102935791015625,-0.0369197316467761993408203125,-0.066157825291156768798828125,0.081623695790767669677734375,-0.13353620469570159912109375,0.0008918712264858186244964599609375,0.057454831898212432861328125,0.066134832799434661865234375,-0.011733509600162506103515625,-0.0008977967663668096065521240234375,0.21318216621875762939453125,0.026273556053638458251953125,-0.2991297245025634765625,0.0877800285816192626953125,0.0484464466571807861328125,0.2309866249561309814453125,0.17630524933338165283203125,0.0386905781924724578857421875,0.0319322608411312103271484375,-0.0730935633182525634765625,0.08584757149219512939453125,-0.21516971290111541748046875,0.001146160648204386234283447265625,0.1126260459423065185546875,0.1150992214679718017578125,0.08576999604701995849609375,-0.0066881016828119754791259765625,-0.1736533343791961669921875,-0.0120338015258312225341796875,0.104397021234035491943359375,-0.254847466945648193359375,0.0409458614885807037353515625,0.11817319691181182861328125,-0.1264387071132659912109375,-0.02025462873280048370361328125,0.01807057671248912811279296875,0.2516604959964752197265625,0.116081573069095611572265625,-0.13841719925403594970703125,-0.0509290657937526702880859375,0.17670495808124542236328125,-0.20100305974483489990234375,-0.0305627845227718353271484375,-0.032716803252696990966796875,-0.093673191964626312255859375,-0.1767120063304901123046875,-0.24302695691585540771484375,0.0023680799640715122222900390625,0.42056334018707275390625,0.09579975903034210205078125,-0.20532478392124176025390625,0.0286449976265430450439453125,-0.0469365753233432769775390625,0.0126412175595760345458984375,0.082469590008258819580078125,0.084025032818317413330078125,-0.0350569300353527069091796875,-0.030727349221706390380859375,-0.0371003858745098114013671875,-0.02986799739301204681396484375,0.22675050795078277587890625,-0.0207864381372928619384765625,0.0628813803195953369140625,0.185388624668121337890625,-0.025274969637393951416015625,-0.027546346187591552734375,-0.0056169196031987667083740234375,-0.0156928598880767822265625,-0.111246295273303985595703125,-0.0372739844024181365966796875,-0.10888384282588958740234375,-0.02161283232271671295166015625,-0.10505659878253936767578125,-0.050576381385326385498046875,-0.0001125483031501062214374542236328125,0.12843668460845947265625,-0.2146534025669097900390625,0.18818040192127227783203125,-0.008631109260022640228271484375,-0.060561351478099822998046875,0.01448215357959270477294921875,0.121418111026287078857421875,-0.065759949386119842529296875,-0.116958700120449066162109375,0.12681968510150909423828125,-0.1911413669586181640625,0.192642390727996826171875,0.188255608081817626953125,0.012411843053996562957763671875,0.12901723384857177734375,0.014046589843928813934326171875,0.097279600799083709716796875,-0.01645718328654766082763671875,0.03977544605731964111328125,-0.20816348493099212646484375,-0.0725670158863067626953125,0.116068296134471893310546875,-0.08678923547267913818359375,0.0588988326489925384521484375,-0.00296630081720650196075439453125],[-0.03074998967349529266357421875,0.103641442954540252685546875,0.1261524260044097900390625,-0.02973164804279804229736328125,-0.1231791675090789794921875,-0.046444199979305267333984375,-0.0795155465602874755859375,-0.1717483997344970703125,0.1333174407482147216796875,-0.1280765235424041748046875,0.2129194736480712890625,-0.038295738399028778076171875,-0.21536873281002044677734375,-0.104115523397922515869140625,-0.015621219761669635772705078125,0.2030231058597564697265625,-0.1967987716197967529296875,-0.12476570904254913330078125,-0.039349786937236785888671875,-0.0375273227691650390625,-0.0070247761905193328857421875,0.0369456745684146881103515625,0.0480019748210906982421875,0.02303060330450534820556640625,-0.08293883502483367919921875,-0.32780826091766357421875,-0.0553197562694549560546875,-0.050244815647602081298828125,0.0158170051872730255126953125,-0.0560884140431880950927734375,-0.0003144419169984757900238037109375,0.15859664976596832275390625,-0.20580135285854339599609375,-0.02106771804392337799072265625,0.0102871917188167572021484375,0.112061582505702972412109375,-0.00792661122977733612060546875,-0.105967462062835693359375,0.16913239657878875732421875,-0.0433344282209873199462890625,-0.2574641406536102294921875,0.02745464257895946502685546875,0.0436537303030490875244140625,0.225852787494659423828125,0.2344805896282196044921875,-0.056948982179164886474609375,0.00494895316660404205322265625,-0.091687433421611785888671875,0.12648189067840576171875,-0.237748920917510986328125,-0.020004339516162872314453125,0.14402137696743011474609375,0.09596486389636993408203125,-0.0001656313543207943439483642578125,-0.007842230610549449920654296875,-0.1725512444972991943359375,0.0321904830634593963623046875,0.124137841165065765380859375,-0.213937342166900634765625,-0.02645867131650447845458984375,0.1160826981067657470703125,-0.095077328383922576904296875,0.0071763689629733562469482421875,-0.04475311934947967529296875,0.22554816305637359619140625,0.1250670850276947021484375,-0.12659679353237152099609375,-0.1381493508815765380859375,0.13723360002040863037109375,-0.141929924488067626953125,-0.01139109767973423004150390625,0.079625628888607025146484375,-0.14693380892276763916015625,-0.166889488697052001953125,-0.29942500591278076171875,0.0049034417606890201568603515625,0.4044093191623687744140625,0.0965265929698944091796875,-0.18168975412845611572265625,0.006437136791646480560302734375,-0.0883228480815887451171875,0.01569691114127635955810546875,0.044300027191638946533203125,0.102556444704532623291015625,-0.067672930657863616943359375,-0.0299141108989715576171875,-0.10637485980987548828125,0.0155598707497119903564453125,0.209688365459442138671875,-0.01770846731960773468017578125,-0.0113001167774200439453125,0.26437485218048095703125,0.0029997848905622959136962890625,-0.01619457267224788665771484375,-0.0044571175239980220794677734375,0.0058065089397132396697998046875,-0.075753383338451385498046875,0.0208489634096622467041015625,-0.1688125431537628173828125,-0.02061722613871097564697265625,-0.01843284256756305694580078125,-0.1051757037639617919921875,0.01837772317230701446533203125,0.170894563198089599609375,-0.20565666258335113525390625,0.14448164403438568115234375,-0.0189406983554363250732421875,0.01642693765461444854736328125,0.063132219016551971435546875,-0.015067450702190399169921875,-0.0779922306537628173828125,-0.0516433417797088623046875,0.17366506159305572509765625,-0.21385981142520904541015625,0.16521930694580078125,0.13950638473033905029296875,0.0578702352941036224365234375,0.14652286469936370849609375,0.095668137073516845703125,0.13861238956451416015625,-0.053058825433254241943359375,-0.075685866177082061767578125,-0.15215887129306793212890625,-0.0337451398372650146484375,0.08531989157199859619140625,-0.07254840433597564697265625,0.081906206905841827392578125,0.026569671928882598876953125],[-0.0361594893038272857666015625,0.115857422351837158203125,0.029785476624965667724609375,-0.03364217281341552734375,-0.10818497836589813232421875,0.02676437608897686004638671875,0.0063473717309534549713134765625,-0.19773463904857635498046875,0.25537455081939697265625,-0.15628397464752197265625,0.17620725929737091064453125,-0.0312085449695587158203125,-0.2611664235591888427734375,-0.069578848779201507568359375,0.0362538434565067291259765625,0.1319792270660400390625,-0.12429201602935791015625,-0.1830110251903533935546875,-0.0511820316314697265625,-0.0552377961575984954833984375,0.01334081403911113739013671875,0.0050368197262287139892578125,0.0562676489353179931640625,0.01735122501850128173828125,-0.1897496283054351806640625,-0.34839713573455810546875,-0.0792843401432037353515625,-0.1481128633022308349609375,0.0501090772449970245361328125,-0.038059890270233154296875,-0.0250821672379970550537109375,0.1261072456836700439453125,-0.111016444861888885498046875,-0.06308157742023468017578125,0.009601994417607784271240234375,0.02048023045063018798828125,-0.050581283867359161376953125,-0.02570624649524688720703125,0.2675171792507171630859375,-0.031487166881561279296875,-0.2681300342082977294921875,-0.010217748582363128662109375,0.070211239159107208251953125,0.21124611794948577880859375,0.16801820695400238037109375,0.0650584995746612548828125,0.066622860729694366455078125,-0.097118102014064788818359375,0.122580058872699737548828125,-0.2899949550628662109375,0.001895465771667659282684326171875,0.14351095259189605712890625,0.0526824556291103363037109375,-0.00175794656388461589813232421875,0.10532283782958984375,-0.204428195953369140625,-0.0162263847887516021728515625,0.0597880184650421142578125,-0.2291085720062255859375,0.071252055466175079345703125,0.110528118908405303955078125,-0.054258503019809722900390625,-0.05016954243183135986328125,-0.021178536117076873779296875,0.259660542011260986328125,0.10925233364105224609375,-0.07118885219097137451171875,-0.095133416354656219482421875,0.22034947574138641357421875,-0.194214403629302978515625,-0.0536049939692020416259765625,0.072586350142955780029296875,-0.106029920279979705810546875,-0.21890352666378021240234375,-0.2154165804386138916015625,-0.0030108108185231685638427734375,0.40517675876617431640625,0.1340227425098419189453125,-0.096760571002960205078125,0.088442601263523101806640625,-0.054153554141521453857421875,-0.0049658636562526226043701171875,0.08943188190460205078125,0.0177457220852375030517578125,-0.078856624662876129150390625,-0.064312033355236053466796875,-0.041300319135189056396484375,-0.05096586048603057861328125,0.2657978832721710205078125,-0.05133853852748870849609375,0.0389110147953033447265625,0.24371401965618133544921875,0.014295742847025394439697265625,0.02066123671829700469970703125,0.0185612849891185760498046875,0.0067390487529337406158447265625,-0.097924850881099700927734375,0.03060962818562984466552734375,-0.169297039508819580078125,0.02249196358025074005126953125,0.0357380472123622894287109375,-0.095521666109561920166015625,0.064284928143024444580078125,0.09822928905487060546875,-0.2670545876026153564453125,0.13806496560573577880859375,-0.0420185960829257965087890625,-0.053876243531703948974609375,0.02992595545947551727294921875,0.0209133587777614593505859375,-0.123763747513294219970703125,-0.03037155605852603912353515625,0.20655834674835205078125,-0.2683575451374053955078125,0.18738557398319244384765625,0.17772932350635528564453125,0.010759691707789897918701171875,0.15347273647785186767578125,0.095657415688037872314453125,0.06345085799694061279296875,0.040423214435577392578125,-0.0006887616473250091075897216796875,-0.2096933424472808837890625,-0.10284300148487091064453125,0.121825754642486572265625,-0.120104275643825531005859375,-0.0026397877372801303863525390625,0.03812755644321441650390625]]', 3, 1, '2026-10-02 08:22:41', '2026-10-02 08:22:41'),
(18, 15, '[[-0.120986975729465484619140625,0.06301176548004150390625,0.105089209973812103271484375,-0.0183351524174213409423828125,-0.07364083826541900634765625,-0.0534620583057403564453125,-0.0358229242265224456787109375,-0.1240012347698211669921875,0.13338564336299896240234375,-0.120176099240779876708984375,0.145711839199066162109375,-0.001006445847451686859130859375,-0.1624711453914642333984375,-0.0661422908306121826171875,0.0199917070567607879638671875,0.1023842394351959228515625,-0.1142740547657012939453125,-0.0776257812976837158203125,-0.17630155384540557861328125,-0.090906746685504913330078125,-0.00365035678260028362274169921875,0.009191115386784076690673828125,0.097138881683349609375,-0.072326339781284332275390625,-0.1223661601543426513671875,-0.3732314407825469970703125,-0.109918080270290374755859375,-0.097231023013591766357421875,0.0266028009355068206787109375,-0.00417665950953960418701171875,0.0245630443096160888671875,-0.044373802840709686279296875,-0.14873458445072174072265625,-0.088448889553546905517578125,-0.0002865925780497491359710693359375,0.06772805750370025634765625,-0.07946483790874481201171875,0.0152928829193115234375,0.18847580254077911376953125,-0.011035210452973842620849609375,-0.144178688526153564453125,0.0316608883440494537353515625,0.0235055871307849884033203125,0.2755371630191802978515625,0.245725154876708984375,0.107109911739826202392578125,0.0296617336571216583251953125,-0.078014098107814788818359375,0.079425700008869171142578125,-0.2989468872547149658203125,0.08880327641963958740234375,0.0871607363224029541015625,0.0134045369923114776611328125,0.035958163440227508544921875,0.1525065004825592041015625,-0.0405093170702457427978515625,0.0717016160488128662109375,0.089105539023876190185546875,-0.21515123546123504638671875,0.073602221906185150146484375,0.08499170839786529541015625,-0.0886255204677581787109375,-0.068653643131256103515625,-0.0008101906278170645236968994140625,0.21707020699977874755859375,0.1538819968700408935546875,-0.0447120256721973419189453125,-0.085144422948360443115234375,0.13587738573551177978515625,-0.18989671766757965087890625,0.006413321010768413543701171875,-0.013964413665235042572021484375,-0.10696561634540557861328125,-0.15235207974910736083984375,-0.31110608577728271484375,0.007202235050499439239501953125,0.51001489162445068359375,0.16602934896945953369140625,-0.12876348197460174560546875,-0.004206267185509204864501953125,-0.0676502883434295654296875,-0.02406293340027332305908203125,0.14638514816761016845703125,0.015117100439965724945068359375,-0.102244079113006591796875,-0.0534646473824977874755859375,-0.051755286753177642822265625,0.084698773920536041259765625,0.167750060558319091796875,-0.065552987158298492431640625,-0.02795701287686824798583984375,0.183606624603271484375,0.034726671874523162841796875,-0.01941367052495479583740234375,0.0369824878871440887451171875,-0.034025110304355621337890625,-0.10999535024166107177734375,-0.01974840648472309112548828125,-0.16267155110836029052734375,-0.04352767765522003173828125,0.0862502157688140869140625,-0.064236588776111602783203125,0.10558797419071197509765625,0.0747661590576171875,-0.18397398293018341064453125,0.16382353007793426513671875,-0.02274658344686031341552734375,-0.0656956136226654052734375,0.052233017981052398681640625,-0.0034871953539550304412841796875,-0.097703106701374053955078125,-0.0584758780896663665771484375,0.1831563413143157958984375,-0.14235822856426239013671875,0.16420744359493255615234375,0.23076702654361724853515625,-0.019081719219684600830078125,0.1439156830310821533203125,0.047597430646419525146484375,0.064723312854766845703125,-0.02919613756239414215087890625,0.109681494534015655517578125,-0.12044863402843475341796875,-0.0215347371995449066162109375,-0.03026447631418704986572265625,0.01683897338807582855224609375,0.088326610624790191650390625,0.059523470699787139892578125],[-0.13541398942470550537109375,0.104290790855884552001953125,0.093639872968196868896484375,-0.0043390044011175632476806640625,-0.081458546221256256103515625,-0.06204642355442047119140625,-0.05210964381694793701171875,-0.15432250499725341796875,0.11937262117862701416015625,-0.1130634844303131103515625,0.16875953972339630126953125,-0.009380281902849674224853515625,-0.1709809005260467529296875,-0.06831817328929901123046875,-0.000749919679947197437286376953125,0.105019129812717437744140625,-0.131267488002777099609375,-0.087837092578411102294921875,-0.16067720949649810791015625,-0.07926118373870849609375,0.0027747978456318378448486328125,0.0071541122160851955413818359375,0.094845294952392578125,-0.0581870377063751220703125,-0.123054482042789459228515625,-0.3758977949619293212890625,-0.1034458577632904052734375,-0.086671672761440277099609375,0.0265200249850749969482421875,0.0080570466816425323486328125,0.02553624473512172698974609375,-0.0226936042308807373046875,-0.15197025239467620849609375,-0.073669172823429107666015625,0.01105771958827972412109375,0.06409084796905517578125,-0.07489298284053802490234375,0.02036348171532154083251953125,0.1964547932147979736328125,-0.01766995526850223541259765625,-0.14785723388195037841796875,0.008303821086883544921875,0.02605476044118404388427734375,0.2752482891082763671875,0.2666651308536529541015625,0.08487837016582489013671875,0.0312030315399169921875,-0.06975972652435302734375,0.063702397048473358154296875,-0.29387676715850830078125,0.0578208006918430328369140625,0.10612554848194122314453125,0.0045855022035539150238037109375,0.0448004193603992462158203125,0.13501703739166259765625,-0.0593791194260120391845703125,0.0578657202422618865966796875,0.09507083892822265625,-0.19717879593372344970703125,0.0289905369281768798828125,0.064945995807647705078125,-0.10496230423450469970703125,-0.06290404498577117919921875,0.01668767072260379791259765625,0.23359487950801849365234375,0.15307320654392242431640625,-0.0529196746647357940673828125,-0.096981130540370941162109375,0.14804933965206146240234375,-0.18430702388286590576171875,-0.0044358805753290653228759765625,0.00435351766645908355712890625,-0.108199141919612884521484375,-0.142984211444854736328125,-0.3276191651821136474609375,-0.005391650833189487457275390625,0.50476276874542236328125,0.150412976741790771484375,-0.123054362833499908447265625,-0.0008152939262799918651580810546875,-0.07728530466556549072265625,-0.02299719117581844329833984375,0.13187907636165618896484375,0.001914354972541332244873046875,-0.10819803178310394287109375,-0.060564927756786346435546875,-0.073499388992786407470703125,0.074109971523284912109375,0.1768206655979156494140625,-0.0531590767204761505126953125,-0.045575357973575592041015625,0.18104241788387298583984375,0.0284596942365169525146484375,-0.0182877667248249053955078125,0.04899929463863372802734375,-0.0137701965868473052978515625,-0.100111193954944610595703125,-0.035347051918506622314453125,-0.16599185764789581298828125,-0.0516138970851898193359375,0.07385738193988800048828125,-0.0493720434606075286865234375,0.085099317133426666259765625,0.101227529346942901611328125,-0.18758581578731536865234375,0.1501646339893341064453125,-0.0201977603137493133544921875,-0.05401192605495452880859375,0.0260333307087421417236328125,-0.02512881718575954437255859375,-0.08960600197315216064453125,-0.03724467754364013671875,0.1724026501178741455078125,-0.160821497440338134765625,0.17080651223659515380859375,0.2151294648647308349609375,-0.014281435869634151458740234375,0.1465764343738555908203125,0.0530292652547359466552734375,0.02535326778888702392578125,-0.0376909933984279632568359375,0.080097459256649017333984375,-0.11359822750091552734375,-0.03926265239715576171875,-0.024321399629116058349609375,0.011044413782656192779541015625,0.087001018226146697998046875,0.0470138825476169586181640625],[-0.14685429632663726806640625,0.1027231514453887939453125,0.078048057854175567626953125,-0.015470802783966064453125,-0.088317982852458953857421875,-0.064802341163158416748046875,-0.054274939000606536865234375,-0.14315022528171539306640625,0.12989093363285064697265625,-0.110967077314853668212890625,0.15436987578868865966796875,-0.0049278549849987030029296875,-0.1708688437938690185546875,-0.0629633367061614990234375,0.013953882269561290740966796875,0.09929214417934417724609375,-0.1364021599292755126953125,-0.091212637722492218017578125,-0.1648857891559600830078125,-0.089627899229526519775390625,0.00331087596714496612548828125,0.010255753062665462493896484375,0.0821760594844818115234375,-0.06361983716487884521484375,-0.12908013164997100830078125,-0.3876554667949676513671875,-0.098778508603572845458984375,-0.093959532678127288818359375,0.01673323847353458404541015625,-0.0054292078129947185516357421875,0.0566099621355533599853515625,-0.035062313079833984375,-0.16085828840732574462890625,-0.07803452014923095703125,0.010309544391930103302001953125,0.073226727545261383056640625,-0.076397478580474853515625,0.014242985285818576812744140625,0.2024037837982177734375,-0.01880556903779506683349609375,-0.13567258417606353759765625,0.00064478185959160327911376953125,0.02876800857484340667724609375,0.281609714031219482421875,0.2569944560527801513671875,0.09641869366168975830078125,0.0287452749907970428466796875,-0.06196074187755584716796875,0.087029181420803070068359375,-0.2877785861492156982421875,0.07569682598114013671875,0.09640644490718841552734375,0.0124145448207855224609375,0.04051537811756134033203125,0.15169019997119903564453125,-0.0523007810115814208984375,0.07217283546924591064453125,0.08130075037479400634765625,-0.197501599788665771484375,0.046063877642154693603515625,0.06881771981716156005859375,-0.114194966852664947509765625,-0.07382981479167938232421875,0.013787082396447658538818359375,0.23049671947956085205078125,0.12995259463787078857421875,-0.0375871546566486358642578125,-0.076188623905181884765625,0.15636996924877166748046875,-0.17226593196392059326171875,-0.006274573504924774169921875,-0.008246990852057933807373046875,-0.106348820030689239501953125,-0.15102611482143402099609375,-0.318718492984771728515625,-0.00265170424245297908782958984375,0.5186002254486083984375,0.1532307565212249755859375,-0.13857339322566986083984375,-7.59019821998663246631622314453125e-5,-0.055024631321430206298828125,-0.0340132080018520355224609375,0.14264886081218719482421875,0.012692340649664402008056640625,-0.091477550566196441650390625,-0.07398881018161773681640625,-0.0752756595611572265625,0.09137414395809173583984375,0.192760884761810302734375,-0.0572707168757915496826171875,-0.049572192132472991943359375,0.178694784641265869140625,0.029548637568950653076171875,-0.0206346623599529266357421875,0.046105563640594482421875,-0.02941338159143924713134765625,-0.10223729908466339111328125,-0.0331776924431324005126953125,-0.150818169116973876953125,-0.058540619909763336181640625,0.109320528805255889892578125,-0.04933504760265350341796875,0.074316985905170440673828125,0.092577688395977020263671875,-0.18308447301387786865234375,0.15776218473911285400390625,-0.0076121981255710124969482421875,-0.0522091351449489593505859375,0.03091728687286376953125,-0.017031438648700714111328125,-0.094461686909198760986328125,-0.0459968931972980499267578125,0.18053306639194488525390625,-0.14188420772552490234375,0.1829377114772796630859375,0.2136104404926300048828125,-0.035159699618816375732421875,0.15773589909076690673828125,0.0340359508991241455078125,0.0369012653827667236328125,-0.0253639481961727142333984375,0.090529344975948333740234375,-0.121740825474262237548828125,-0.0543086640536785125732421875,-0.0344444327056407928466796875,0.0331864915788173675537109375,0.093960352241992950439453125,0.0558712072670459747314453125]]', 3, 1, '2026-10-08 10:56:23', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_semanas`
--

CREATE TABLE `rrhh_semanas` (
  `id` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `anio` int(11) NOT NULL,
  `num_semana` int(11) NOT NULL,
  `estado` enum('PREPARACION','PENDIENTE_JEFE','APLICADA','CERRADA') DEFAULT 'PREPARACION',
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_aprobacion` datetime DEFAULT NULL,
  `id_jefe_aprobador` int(11) DEFAULT NULL,
  `id_ultimo_editor_jefatura` int(11) DEFAULT NULL,
  `fecha_ultima_edicion_jefatura` datetime DEFAULT NULL,
  `bloqueada_edicion` tinyint(1) DEFAULT 0,
  `bloqueada_en` datetime DEFAULT NULL,
  `aprobacion_automatica` tinyint(1) DEFAULT 0,
  `comentario_aprobacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_semanas`
--

INSERT INTO `rrhh_semanas` (`id`, `fecha_inicio`, `fecha_fin`, `anio`, `num_semana`, `estado`, `fecha_creacion`, `fecha_aprobacion`, `id_jefe_aprobador`, `id_ultimo_editor_jefatura`, `fecha_ultima_edicion_jefatura`, `bloqueada_edicion`, `bloqueada_en`, `aprobacion_automatica`, `comentario_aprobacion`) VALUES
(1, '2026-10-12', '2026-10-17', 2026, 42, 'CERRADA', '2026-10-12 14:05:31', '2026-10-12 14:05:31', 15, 17, '2026-10-14 17:55:20', 0, NULL, 0, NULL),
(4, '2026-10-19', '2026-10-24', 2026, 43, 'CERRADA', '2026-10-16 13:30:47', '2026-10-19 07:42:20', 15, 17, '2026-10-21 13:41:56', 0, NULL, 0, NULL),
(5, '2026-10-26', '2026-10-31', 2026, 44, 'CERRADA', '2026-10-23 12:55:51', '2026-10-26 07:54:00', 15, NULL, NULL, 0, NULL, 0, NULL),
(6, '2026-11-02', '2026-11-07', 2026, 45, 'CERRADA', '2026-10-30 15:53:06', '2026-11-04 08:00:54', NULL, NULL, NULL, 0, NULL, 0, NULL),
(8, '2026-11-09', '2026-11-14', 2026, 46, 'APLICADA', '2026-11-09 08:24:51', NULL, NULL, NULL, NULL, 0, NULL, 0, NULL),
(9, '2026-11-16', '2026-11-21', 2026, 47, 'APLICADA', '2026-11-16 08:07:06', '2026-11-15 15:56:09', 15, 17, NULL, 0, NULL, 0, NULL),
(10, '2026-11-23', '2026-11-28', 2026, 48, 'APLICADA', '2026-11-23 07:11:14', '2026-11-23 07:58:58', 15, 17, NULL, 0, NULL, 0, NULL),
(11, '2026-11-30', '2026-12-05', 2026, 49, 'APLICADA', '2026-11-28 09:58:40', '2026-11-30 08:58:09', NULL, NULL, NULL, 0, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_solicitudes`
--

CREATE TABLE `rrhh_solicitudes` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('VACACIONES','PERMISO','JUSTIFICACION_ASISTENCIA') NOT NULL,
  `fecha_desde` date NOT NULL,
  `fecha_hasta` date NOT NULL,
  `dias_solicitados` decimal(6,2) NOT NULL DEFAULT 0.00,
  `motivo` varchar(255) NOT NULL,
  `estado` enum('PENDIENTE','APROBADO','RECHAZADO') NOT NULL DEFAULT 'PENDIENTE',
  `resuelto_por_usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `resuelto_en` datetime DEFAULT NULL,
  `comentario_aprobador` varchar(255) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_solicitudes`
--

INSERT INTO `rrhh_solicitudes` (`id`, `usuario_id`, `tipo`, `fecha_desde`, `fecha_hasta`, `dias_solicitados`, `motivo`, `estado`, `resuelto_por_usuario_id`, `resuelto_en`, `comentario_aprobador`, `creado_en`) VALUES
(10, 5, 'VACACIONES', '2026-10-03', '2026-10-07', 5.00, 'Vacaciones', 'APROBADO', 15, '2026-10-08 11:27:30', '', '2026-10-01 13:52:29'),
(12, 3, 'PERMISO', '2026-10-13', '2026-10-13', 1.00, 'Permiso con cargo a vacaciones · permiso #1 del año · ASUNTOS PERSONALES', 'APROBADO', 17, '2026-10-13 09:03:00', '', '2026-10-12 19:13:40'),
(14, 9, 'VACACIONES', '2026-10-24', '2026-10-26', 3.00, 'Vacaciones', 'RECHAZADO', 17, '2026-10-23 16:15:34', '', '2026-10-22 14:04:23'),
(15, 9, 'PERMISO', '2026-10-24', '2026-10-24', 1.00, 'Permiso con cargo a vacaciones · permiso #1 del año · Vacaciones', 'APROBADO', 17, '2026-10-23 16:15:40', '', '2026-10-22 18:00:47'),
(16, 9, 'PERMISO', '2026-10-26', '2026-10-26', 1.00, 'Permiso con cargo a vacaciones · permiso #2 del año · Vacaciones', 'APROBADO', 17, '2026-10-23 16:15:39', '', '2026-10-22 18:01:06'),
(17, 9, 'VACACIONES', '2026-10-25', '2026-10-25', 1.00, 'Vacaciones', 'APROBADO', 15, '2026-10-26 14:58:52', '', '2026-10-23 18:01:54'),
(18, 5, 'PERMISO', '2026-11-04', '2026-11-04', 1.00, 'Permiso con cargo a vacaciones · permiso #1 del año · Vacaciones', 'RECHAZADO', 15, '2026-10-30 08:58:20', '', '2026-10-29 19:58:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_ubicaciones`
--

CREATE TABLE `rrhh_ubicaciones` (
  `id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('OFICINA','DOMICILIO','EXTERNO') NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `oficina_id` int(10) UNSIGNED DEFAULT NULL,
  `nombre` varchar(120) NOT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `radio_metros` int(11) NOT NULL DEFAULT 20,
  `precision_max_metros` int(11) NOT NULL DEFAULT 30,
  `geocerca_activa` tinyint(1) NOT NULL DEFAULT 1,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_ubicaciones`
--

INSERT INTO `rrhh_ubicaciones` (`id`, `tipo`, `usuario_id`, `oficina_id`, `nombre`, `latitud`, `longitud`, `radio_metros`, `precision_max_metros`, `geocerca_activa`, `activo`, `creado_en`) VALUES
(2, 'OFICINA', NULL, 2, 'Quito 1', -0.2058264, -78.4950058, 100, 200, 1, 1, '2026-09-29 17:43:04'),
(3, 'OFICINA', NULL, 1, 'Oficina Alóag', -0.4687420, -78.5836000, 10, 250, 1, 1, '2026-09-29 17:48:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_usuario_ubicaciones`
--

CREATE TABLE `rrhh_usuario_ubicaciones` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `ubicacion_id` int(10) UNSIGNED NOT NULL,
  `tipo_asignacion` enum('BASE','SECUNDARIA','DOMICILIO','OTRA') NOT NULL DEFAULT 'BASE',
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_usuario_ubicaciones`
--

INSERT INTO `rrhh_usuario_ubicaciones` (`id`, `usuario_id`, `ubicacion_id`, `tipo_asignacion`, `activo`) VALUES
(1, 8, 1, 'DOMICILIO', 0),
(3, 8, 2, 'BASE', 1),
(4, 6, 2, 'BASE', 1),
(5, 15, 2, 'BASE', 1),
(6, 10, 2, 'BASE', 1),
(7, 16, 2, 'BASE', 0),
(8, 9, 2, 'BASE', 1),
(9, 1, 2, 'BASE', 1),
(10, 4, 2, 'BASE', 1),
(11, 3, 2, 'BASE', 1),
(12, 14, 2, 'BASE', 1),
(13, 12, 2, 'BASE', 1),
(14, 7, 2, 'BASE', 1),
(15, 13, 2, 'BASE', 1),
(16, 5, 2, 'BASE', 1),
(17, 11, 2, 'BASE', 1),
(18, 1, 1, 'DOMICILIO', 0),
(23, 1, 3, 'BASE', 1),
(25, 16, 3, 'BASE', 1),
(27, 8, 3, 'BASE', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_vacaciones_movimientos`
--

CREATE TABLE `rrhh_vacaciones_movimientos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo` enum('SALDO_INICIAL','AJUSTE','USO') NOT NULL,
  `dias` decimal(6,2) NOT NULL,
  `solicitud_id` int(10) UNSIGNED DEFAULT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_vacaciones_movimientos`
--

INSERT INTO `rrhh_vacaciones_movimientos` (`id`, `usuario_id`, `fecha`, `tipo`, `dias`, `solicitud_id`, `detalle`, `creado_en`) VALUES
(10, 5, '2026-09-30', 'AJUSTE', 22.00, NULL, 'Ajuste de saldo de vacaciones · Ajuste +22.00 días', '2026-09-30 13:50:25'),
(17, 1, '2026-10-08', 'AJUSTE', 20.00, NULL, 'Ajuste de saldo de vacaciones · Ajuste +20.00 días', '2026-10-08 11:19:04'),
(18, 5, '2026-10-08', 'USO', -5.00, 10, 'Vacaciones aprobadas · solicitud #10', '2026-10-08 11:27:30'),
(19, 1, '2026-10-08', 'USO', -4.00, 11, 'Vacaciones aprobadas · solicitud #11', '2026-10-08 11:27:37'),
(20, 3, '2026-10-12', 'AJUSTE', 6.00, NULL, 'Ajuste de saldo de vacaciones · Ajuste +6.00 días', '2026-10-12 19:12:42'),
(21, 6, '2026-10-12', 'AJUSTE', 17.00, NULL, 'Ajuste de saldo de vacaciones · Ajuste +17.00 días', '2026-10-12 19:13:58'),
(22, 8, '2026-10-12', 'AJUSTE', 15.00, NULL, 'Ajuste de saldo de vacaciones · Ajuste +15.00 días', '2026-10-12 19:14:13'),
(23, 9, '2026-10-12', 'AJUSTE', 3.00, NULL, 'Ajuste de saldo de vacaciones · Ajuste +3.00 días', '2026-10-12 19:14:39'),
(24, 10, '2026-10-12', 'AJUSTE', 15.00, NULL, 'Ajuste de saldo de vacaciones · Ajuste +15.00 días', '2026-10-12 19:14:57'),
(25, 3, '2026-10-13', 'USO', -1.00, 12, 'Permiso con cargo a vacaciones · solicitud #12', '2026-10-13 09:03:00'),
(27, 9, '2026-10-23', 'USO', -1.00, 16, 'Permiso con cargo a vacaciones · solicitud #16', '2026-10-23 16:15:39'),
(28, 9, '2026-10-23', 'USO', -1.00, 15, 'Permiso con cargo a vacaciones · solicitud #15', '2026-10-23 16:15:40'),
(29, 9, '2026-10-26', 'USO', -1.00, 17, 'Vacaciones aprobadas · solicitud #17', '2026-10-26 14:58:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_permisos`
--

CREATE TABLE `usuarios_permisos` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `modulo` varchar(50) NOT NULL,
  `permitido` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios_permisos`
--

INSERT INTO `usuarios_permisos` (`id`, `id_usuario`, `modulo`, `permitido`, `created_at`, `updated_at`) VALUES
(11, 15, 'rrhh.config.horarios', 1, '2026-09-30 17:48:24', '2026-09-30 17:48:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_sistema`
--

CREATE TABLE `usuarios_sistema` (
  `id_usuario` int(11) NOT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('administrador','supervisor','jefe_operaciones','jefatura_general','asistente_administrativo','ejecutivo') DEFAULT 'ejecutivo',
  `oficina_id` int(10) UNSIGNED DEFAULT NULL,
  `modalidad` enum('OFICINA','CAMPO','TELETRABAJO','HIBRIDO') NOT NULL DEFAULT 'OFICINA',
  `horas_extra_acumulables` tinyint(1) NOT NULL DEFAULT 0,
  `dias_vacaciones_acumulados` decimal(8,2) NOT NULL DEFAULT 0.00,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `ultimo_acceso` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios_sistema`
--

INSERT INTO `usuarios_sistema` (`id_usuario`, `cedula`, `nombre`, `apellido`, `usuario`, `correo`, `telefono`, `fecha_nacimiento`, `password_hash`, `rol`, `oficina_id`, `modalidad`, `horas_extra_acumulables`, `dias_vacaciones_acumulados`, `estado`, `fecha_creacion`, `ultimo_acceso`) VALUES
(1, '1722369251', 'ELVIS PAÚL', 'CENTENO DEFAS', 'epcenteno', 'elvis@cobrosec.ec', NULL, NULL, '$2y$10$4ILJtaCu/0LqodH42xsLzO6uLY8UDhLDoxIAIz4mufbs1KZXMfBX.', 'administrador', NULL, 'OFICINA', 0, 16.00, 'activo', '2026-08-13 16:42:51', '2026-11-30 08:26:28'),
(3, '1725779043', 'MARCELO VLADIMIR', 'GRANIZO BASTIDAS', 'mvgranizo', 'marcelogranizo1990@hotmail.es', '0963224393', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'supervisor', NULL, 'OFICINA', 0, 5.00, 'activo', '2026-09-28 23:20:29', '2026-11-30 08:59:09'),
(4, '1752698728', 'JOSE MATEO', 'GRANIZO BASTIDAS', 'jmgranizo', 'granizomateo@gmail.com', '0986912000', NULL, '$2y$10$trNnNfA/0b5dCT8TdNfpvuhNsE5PRBzGHcJ8MfIdFxdSCgp15eaIW', 'ejecutivo', NULL, 'OFICINA', 0, 0.00, 'activo', '2026-09-28 23:20:29', '2026-11-30 12:41:39'),
(5, '1721194171', 'KAREN DEL ROCIO', 'SALCEDO MARTINEZ', 'krsalcedo', 'karenmartinez30@houtlook.es', '0963815756', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'ejecutivo', NULL, 'OFICINA', 0, 17.00, 'inactivo', '2026-09-28 23:20:29', '2026-10-31 08:45:24'),
(6, '1724618200', 'MARIA ISABEL', 'ACOSTA JIJON', 'miacosta', 'isabelacosta.2013@hotmail.com', '0998305544', NULL, '$2y$10$TNLtR9NGW1fP5/ePicwNQeROZ4yb4NZbh5Frxd6K7w8XrZdtpZBqS', 'ejecutivo', NULL, 'OFICINA', 0, 17.00, 'inactivo', '2026-09-28 23:20:29', '2026-11-03 12:32:36'),
(7, '1718810938', 'BEATRIZ ROCIO', 'PALLANGO TAPIA', 'brpallango', 'beapall84@gmail.com', '0983517879', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'ejecutivo', NULL, 'OFICINA', 0, 0.00, 'inactivo', '2026-09-28 23:20:29', '2026-10-31 08:57:13'),
(8, '1725157109', 'ARIANA NICOLE', 'ACEVEDO ESCOBAR', 'anacevedo', 'ari123acevedo@gmail.com', '0983892329', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'ejecutivo', NULL, 'OFICINA', 0, 15.00, 'inactivo', '2026-09-28 23:20:29', '2026-10-31 08:48:28'),
(9, '1713970836', 'LORENA MARIBEL', 'CARVAJAL YEPEZ', 'lmcarvajal', 'lorenacarvajalyepez@gmail.com', '0960497553', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'ejecutivo', NULL, 'OFICINA', 0, 0.00, 'activo', '2026-09-28 23:20:29', '2026-11-30 12:33:29'),
(10, '1714582481', 'JUAN DANIEL', 'ARIAS CHASIPANTA', 'jdarias', 'danielarias23101981@gmail.com', '0999493861', NULL, '$2y$10$X/UoxuBtSQwybP4JIYjMzO.tC.OaU5OBPlmzA9m/ZUZKxKAg1.Nca', 'supervisor', NULL, 'OFICINA', 0, 15.00, 'inactivo', '2026-09-28 23:20:29', '2026-10-31 12:44:48'),
(11, '1721196366', 'PAOLA ALEXANDRA', 'VASQUEZ MOLINA', 'pavasquez', 'voikalex01@hotmail.com', '0984138704', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'ejecutivo', NULL, 'OFICINA', 0, 0.00, 'activo', '2026-09-28 23:20:29', '2026-10-27 15:46:21'),
(12, '1728738244', 'GIOVANNY SEBASTIAN', 'PAEZ ANDRADE', 'gspaez', 'sebpaez48@gmail.com', '0983911930', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'ejecutivo', NULL, 'OFICINA', 0, 0.00, 'activo', '2026-09-28 23:20:29', '2026-11-30 12:33:39'),
(13, '1721681953', 'DANIELA ELIZABETH', 'ROMAN BASTIDAS', 'deroman', 'dander2713@gmail.com', '0986912000', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'ejecutivo', NULL, 'OFICINA', 0, 0.00, 'inactivo', '2026-09-28 23:20:29', '2026-10-31 08:56:01'),
(14, '1750403048', 'REBECA MAYTE', 'ORDOÑEZ ORTIZ', 'rmordonez', 'rebecaordonez2@gmail.com', '0996140949', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'asistente_administrativo', NULL, 'OFICINA', 0, 0.00, 'activo', '2026-09-28 23:20:29', '2026-11-30 08:07:47'),
(15, '1710544683', 'JUAN FRANCISCO', 'ANDRADE LUNA', 'jfandrade', 'operaciones@edmacontactcenter.com', '0996089020', NULL, '$2a$12$2gPVNWbSm9vOBCakUdfQsOtc.jGxtjW8bGd.R46p0wQH..u5CHY7e', 'jefe_operaciones', NULL, 'OFICINA', 0, 0.00, 'activo', '2026-09-28 23:20:29', '2026-11-30 12:32:05'),
(17, '1722577291', 'NANCY XIMENA', 'ROSERO TIPAN', 'nxrosero', 'nancy@cobrosec.ec', NULL, NULL, '$2y$10$vMUFfkCy.PdUBb6M7ycMb.CB7zVxoak90IMRHOiDHozBM8j.O5.7e', 'jefatura_general', NULL, 'OFICINA', 0, 0.00, 'activo', '2026-10-02 10:31:17', '2026-11-17 09:23:37');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_rrhh_rostros_detalle`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_rrhh_rostros_detalle` (
`id` bigint(20) unsigned
,`usuario_id` int(10) unsigned
,`nombre_completo` varchar(201)
,`capturas` int(11)
,`activo` tinyint(1)
,`fecha_enrolamiento` datetime
);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cal_cuentas`
--
ALTER TABLE `cal_cuentas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cuenta_id` (`cuenta_id`);

--
-- Indices de la tabla `cal_logs`
--
ALTER TABLE `cal_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `campanas_envio`
--
ALTER TABLE `campanas_envio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario`),
  ADD KEY `idx_estado` (`estado`);

--
-- Indices de la tabla `cola_envios`
--
ALTER TABLE `cola_envios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_campana` (`campana_id`);

--
-- Indices de la tabla `configuracion_envio`
--
ALTER TABLE `configuracion_envio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `cuentas_correo`
--
ALTER TABLE `cuentas_correo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indices de la tabla `detalle_campana`
--
ALTER TABLE `detalle_campana`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_campana` (`campana_id`);

--
-- Indices de la tabla `oficinas`
--
ALTER TABLE `oficinas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indices de la tabla `plantillas_correo`
--
ALTER TABLE `plantillas_correo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rrhh_asignaciones_laborales`
--
ALTER TABLE `rrhh_asignaciones_laborales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario_activo` (`usuario_id`,`activo`);

--
-- Indices de la tabla `rrhh_asignaciones_semana`
--
ALTER TABLE `rrhh_asignaciones_semana`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_semana` (`semana_id`),
  ADD KEY `idx_usuario` (`usuario_id`),
  ADD KEY `idx_semana_usuario` (`semana_id`,`usuario_id`);

--
-- Indices de la tabla `rrhh_dias_no_laborables`
--
ALTER TABLE `rrhh_dias_no_laborables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- Indices de la tabla `rrhh_feriados`
--
ALTER TABLE `rrhh_feriados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_fecha` (`fecha`);

--
-- Indices de la tabla `rrhh_horarios`
--
ALTER TABLE `rrhh_horarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indices de la tabla `rrhh_horario_estado`
--
ALTER TABLE `rrhh_horario_estado`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rrhh_horario_excepciones`
--
ALTER TABLE `rrhh_horario_excepciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_usuario_fecha` (`usuario_id`,`fecha`);

--
-- Indices de la tabla `rrhh_horario_firmas`
--
ALTER TABLE `rrhh_horario_firmas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_semana_supervisor` (`semana_id`,`id_supervisor`);

--
-- Indices de la tabla `rrhh_horario_historial`
--
ALTER TABLE `rrhh_horario_historial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `idx_usuario` (`id_usuario`);

--
-- Indices de la tabla `rrhh_justificaciones`
--
ALTER TABLE `rrhh_justificaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rrhh_marcaciones`
--
ALTER TABLE `rrhh_marcaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario_fecha` (`usuario_id`,`fecha`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `idx_tipo` (`tipo`),
  ADD KEY `idx_estado` (`estado`);

--
-- Indices de la tabla `rrhh_notificaciones`
--
ALTER TABLE `rrhh_notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario_leida` (`id_usuario`,`leida`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- Indices de la tabla `rrhh_permisos_horario`
--
ALTER TABLE `rrhh_permisos_horario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario_fecha` (`usuario_id`,`fecha_permiso`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_fecha_permiso` (`fecha_permiso`);

--
-- Indices de la tabla `rrhh_rostros`
--
ALTER TABLE `rrhh_rostros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`),
  ADD KEY `idx_activo` (`activo`);

--
-- Indices de la tabla `rrhh_semanas`
--
ALTER TABLE `rrhh_semanas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_anio_semana` (`anio`,`num_semana`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_fecha_inicio` (`fecha_inicio`);

--
-- Indices de la tabla `rrhh_solicitudes`
--
ALTER TABLE `rrhh_solicitudes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`),
  ADD KEY `idx_estado` (`estado`);

--
-- Indices de la tabla `rrhh_ubicaciones`
--
ALTER TABLE `rrhh_ubicaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tipo_activo` (`tipo`,`activo`),
  ADD KEY `idx_usuario` (`usuario_id`);

--
-- Indices de la tabla `rrhh_usuario_ubicaciones`
--
ALTER TABLE `rrhh_usuario_ubicaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_usuario_ubicacion` (`usuario_id`,`ubicacion_id`);

--
-- Indices de la tabla `rrhh_vacaciones_movimientos`
--
ALTER TABLE `rrhh_vacaciones_movimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario_fecha` (`usuario_id`,`fecha`);

--
-- Indices de la tabla `usuarios_permisos`
--
ALTER TABLE `usuarios_permisos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_mod` (`id_usuario`,`modulo`),
  ADD KEY `idx_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD KEY `idx_oficina` (`oficina_id`),
  ADD KEY `idx_estado` (`estado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cal_cuentas`
--
ALTER TABLE `cal_cuentas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cal_logs`
--
ALTER TABLE `cal_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `campanas_envio`
--
ALTER TABLE `campanas_envio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT de la tabla `cola_envios`
--
ALTER TABLE `cola_envios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `configuracion_envio`
--
ALTER TABLE `configuracion_envio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `cuentas_correo`
--
ALTER TABLE `cuentas_correo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `detalle_campana`
--
ALTER TABLE `detalle_campana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=851;

--
-- AUTO_INCREMENT de la tabla `oficinas`
--
ALTER TABLE `oficinas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `plantillas_correo`
--
ALTER TABLE `plantillas_correo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT de la tabla `rrhh_asignaciones_laborales`
--
ALTER TABLE `rrhh_asignaciones_laborales`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT de la tabla `rrhh_asignaciones_semana`
--
ALTER TABLE `rrhh_asignaciones_semana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=578;

--
-- AUTO_INCREMENT de la tabla `rrhh_dias_no_laborables`
--
ALTER TABLE `rrhh_dias_no_laborables`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `rrhh_feriados`
--
ALTER TABLE `rrhh_feriados`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `rrhh_horarios`
--
ALTER TABLE `rrhh_horarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `rrhh_horario_estado`
--
ALTER TABLE `rrhh_horario_estado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `rrhh_horario_excepciones`
--
ALTER TABLE `rrhh_horario_excepciones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rrhh_horario_firmas`
--
ALTER TABLE `rrhh_horario_firmas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `rrhh_horario_historial`
--
ALTER TABLE `rrhh_horario_historial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rrhh_justificaciones`
--
ALTER TABLE `rrhh_justificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `rrhh_marcaciones`
--
ALTER TABLE `rrhh_marcaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1122;

--
-- AUTO_INCREMENT de la tabla `rrhh_notificaciones`
--
ALTER TABLE `rrhh_notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT de la tabla `rrhh_permisos_horario`
--
ALTER TABLE `rrhh_permisos_horario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `rrhh_rostros`
--
ALTER TABLE `rrhh_rostros`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `rrhh_semanas`
--
ALTER TABLE `rrhh_semanas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `rrhh_solicitudes`
--
ALTER TABLE `rrhh_solicitudes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `rrhh_ubicaciones`
--
ALTER TABLE `rrhh_ubicaciones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `rrhh_usuario_ubicaciones`
--
ALTER TABLE `rrhh_usuario_ubicaciones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `rrhh_vacaciones_movimientos`
--
ALTER TABLE `rrhh_vacaciones_movimientos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `usuarios_permisos`
--
ALTER TABLE `usuarios_permisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_rrhh_rostros_detalle`
--
DROP TABLE IF EXISTS `v_rrhh_rostros_detalle`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cobrosec`@`localhost` SQL SECURITY DEFINER VIEW `v_rrhh_rostros_detalle`  AS SELECT `r`.`id` AS `id`, `r`.`usuario_id` AS `usuario_id`, concat(`u`.`apellido`,' ',`u`.`nombre`) AS `nombre_completo`, `r`.`capturas` AS `capturas`, `r`.`activo` AS `activo`, `r`.`fecha_enrolamiento` AS `fecha_enrolamiento` FROM (`rrhh_rostros` `r` left join `usuarios_sistema` `u` on(`r`.`usuario_id` = `u`.`id_usuario`)) ;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_campana`
--
ALTER TABLE `detalle_campana`
  ADD CONSTRAINT `detalle_campana_ibfk_1` FOREIGN KEY (`campana_id`) REFERENCES `campanas_envio` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `rrhh_asignaciones_semana`
--
ALTER TABLE `rrhh_asignaciones_semana`
  ADD CONSTRAINT `rrhh_asignaciones_semana_ibfk_1` FOREIGN KEY (`semana_id`) REFERENCES `rrhh_semanas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `rrhh_horario_firmas`
--
ALTER TABLE `rrhh_horario_firmas`
  ADD CONSTRAINT `rrhh_horario_firmas_ibfk_1` FOREIGN KEY (`semana_id`) REFERENCES `rrhh_semanas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
