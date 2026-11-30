/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: escuela_primaria
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `alumnos`
--

DROP TABLE IF EXISTS `alumnos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumnos` (
  `idAlumno` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(20) NOT NULL,
  `apellidoPaterno` varchar(35) NOT NULL,
  `apellidoMaterno` varchar(45) NOT NULL,
  `fNac` date NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `fechaRegistro` date NOT NULL DEFAULT curdate(),
  `grupo_idGrupo` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idAlumno`),
  KEY `fk_alumno_grupo` (`grupo_idGrupo`),
  CONSTRAINT `fk_alumno_grupo` FOREIGN KEY (`grupo_idGrupo`) REFERENCES `grupos` (`idGrupo`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alumnos`
--

LOCK TABLES `alumnos` WRITE;
/*!40000 ALTER TABLE `alumnos` DISABLE KEYS */;
INSERT INTO `alumnos` VALUES
(1,'Andres','Novillo','Flores','2007-05-02',1,'2026-09-17',3,'2026-09-17 07:03:59','2026-10-05 21:33:56'),
(2,'Brandon','Suarez','Marroquin','2002-04-27',1,'2026-09-23',3,'2026-09-24 01:13:21','2026-10-05 21:33:51'),
(3,'Abraham','Martinez','Rivera','2015-06-18',1,'2026-10-20',1,'2026-10-20 13:05:31','2026-10-20 13:05:31'),
(4,'Sofía','Pérez','Hernánde','2016-06-09',1,'2026-10-20',2,'2026-10-20 21:33:58','2026-10-20 21:33:58'),
(5,'Sofía','Pérez','Hernández','2018-02-05',1,'2026-10-20',4,'2026-10-20 21:35:17','2026-10-20 21:35:17');
/*!40000 ALTER TABLE `alumnos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `asignacion_docente_asignaturas`
--

DROP TABLE IF EXISTS `asignacion_docente_asignaturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `asignacion_docente_asignaturas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `grupo_idGrupo` bigint(20) unsigned NOT NULL,
  `asignatura_idAsignatura` bigint(20) unsigned NOT NULL,
  `docente_idUsuario` bigint(20) unsigned NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asignacion_grupo_asignatura_unica` (`grupo_idGrupo`,`asignatura_idAsignatura`),
  KEY `fk_asignacion_asignatura` (`asignatura_idAsignatura`),
  KEY `fk_asignacion_docente` (`docente_idUsuario`),
  CONSTRAINT `fk_asignacion_asignatura` FOREIGN KEY (`asignatura_idAsignatura`) REFERENCES `asignaturas` (`idAsignatura`) ON UPDATE CASCADE,
  CONSTRAINT `fk_asignacion_docente` FOREIGN KEY (`docente_idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON UPDATE CASCADE,
  CONSTRAINT `fk_asignacion_grupo` FOREIGN KEY (`grupo_idGrupo`) REFERENCES `grupos` (`idGrupo`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asignacion_docente_asignaturas`
--

LOCK TABLES `asignacion_docente_asignaturas` WRITE;
/*!40000 ALTER TABLE `asignacion_docente_asignaturas` DISABLE KEYS */;
INSERT INTO `asignacion_docente_asignaturas` VALUES
(1,2,5,8,0,'2026-09-18 00:26:10','2026-11-17 01:16:16'),
(2,3,5,8,1,'2026-09-18 00:26:18','2026-10-05 21:34:25'),
(3,3,4,8,1,'2026-09-18 00:26:52','2026-10-14 13:13:55'),
(4,1,6,8,1,'2026-10-15 03:34:03','2026-10-15 03:34:03');
/*!40000 ALTER TABLE `asignacion_docente_asignaturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `asignaturas`
--

DROP TABLE IF EXISTS `asignaturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `asignaturas` (
  `idAsignatura` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(85) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `fechaRegistro` datetime NOT NULL DEFAULT current_timestamp(),
  `fechaActualizacion` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idAsignatura`),
  UNIQUE KEY `asignaturas_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asignaturas`
--

LOCK TABLES `asignaturas` WRITE;
/*!40000 ALTER TABLE `asignaturas` DISABLE KEYS */;
INSERT INTO `asignaturas` VALUES
(4,'Historia','Conocimiento de los hechos y personajes importantes de México y del mundo.',1,'2026-09-16 21:07:02','2026-10-20 06:49:47','2026-09-17 03:07:02','2026-10-20 12:49:47'),
(5,'Español','Desarrollo de la lectura, la escritura y la expresión oral.',1,'2026-09-17 18:25:52','2026-10-20 06:49:18','2026-09-18 00:25:52','2026-10-20 12:49:18'),
(6,'Ciencias naturales','Exploración del entorno, los seres vivos y el cuidado de la salud.',0,'2026-10-14 21:33:18','2026-10-24 03:30:34','2026-10-15 03:33:18','2026-10-24 09:30:34'),
(7,'Geografía','Estudio del espacio geográfico, el clima y los recursos naturales.',1,'2026-10-20 06:49:59','2026-10-20 06:49:59','2026-10-20 12:49:59','2026-10-20 12:49:59'),
(8,'Formación cívica y ética','Valores, convivencia, respeto y participación responsable.',1,'2026-10-20 06:50:14','2026-10-20 06:50:14','2026-10-20 12:50:14','2026-10-20 12:50:14'),
(9,'Inglés','Introducción al vocabulario y la comunicación básica en inglés.',1,'2026-10-20 06:50:33','2026-10-20 06:50:33','2026-10-20 12:50:33','2026-10-20 12:50:33');
/*!40000 ALTER TABLE `asignaturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES
('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4','i:1;',1794948979),
('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer','i:1794948979;',1794948979);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `calificaciones`
--

DROP TABLE IF EXISTS `calificaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `calificaciones` (
  `idCalificacion` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `valor` decimal(4,2) NOT NULL,
  `observacion` varchar(100) DEFAULT NULL,
  `fechaRegistro` datetime NOT NULL,
  `fechaLimiteEdicion` datetime NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `alumno_idAlumno` bigint(20) unsigned NOT NULL,
  `periodo_escolar_idPeriodo` bigint(20) unsigned NOT NULL,
  `asignatura_idAsignatura` bigint(20) unsigned NOT NULL,
  `usuario_idUsuario` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idCalificacion`),
  UNIQUE KEY `calificacion_unica` (`alumno_idAlumno`,`asignatura_idAsignatura`,`periodo_escolar_idPeriodo`),
  KEY `calificaciones_periodo_escolar_idperiodo_foreign` (`periodo_escolar_idPeriodo`),
  KEY `calificaciones_asignatura_idasignatura_foreign` (`asignatura_idAsignatura`),
  KEY `calificaciones_usuario_idusuario_foreign` (`usuario_idUsuario`),
  CONSTRAINT `calificaciones_alumno_idalumno_foreign` FOREIGN KEY (`alumno_idAlumno`) REFERENCES `alumnos` (`idAlumno`) ON UPDATE CASCADE,
  CONSTRAINT `calificaciones_asignatura_idasignatura_foreign` FOREIGN KEY (`asignatura_idAsignatura`) REFERENCES `asignaturas` (`idAsignatura`) ON UPDATE CASCADE,
  CONSTRAINT `calificaciones_periodo_escolar_idperiodo_foreign` FOREIGN KEY (`periodo_escolar_idPeriodo`) REFERENCES `periodos_escolares` (`idPeriodo`) ON UPDATE CASCADE,
  CONSTRAINT `calificaciones_usuario_idusuario_foreign` FOREIGN KEY (`usuario_idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calificaciones`
--

LOCK TABLES `calificaciones` WRITE;
/*!40000 ALTER TABLE `calificaciones` DISABLE KEYS */;
INSERT INTO `calificaciones` VALUES
(1,6.60,NULL,'2026-10-12 22:26:29','2026-10-01 00:00:00',1,1,2,5,8,'2026-10-13 04:26:29','2026-10-13 04:26:29'),
(2,8.90,NULL,'2026-10-12 22:26:29','2026-10-01 00:00:00',1,2,2,5,8,'2026-10-13 04:26:29','2026-10-13 04:26:29'),
(3,8.80,NULL,'2026-10-24 03:52:09','2026-10-31 03:52:09',1,4,2,5,8,'2026-10-24 09:52:09','2026-10-24 09:52:09');
/*!40000 ALTER TABLE `calificaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comunicados`
--

DROP TABLE IF EXISTS `comunicados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `comunicados` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `asignacion_id` bigint(20) unsigned NOT NULL,
  `docente_idUsuario` bigint(20) unsigned NOT NULL,
  `tipo` varchar(10) NOT NULL,
  `titulo` varchar(120) NOT NULL,
  `contenido` text NOT NULL,
  `fecha_entrega` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comunicados_asignacion_id_index` (`asignacion_id`),
  KEY `comunicados_docente_idusuario_index` (`docente_idUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comunicados`
--

LOCK TABLES `comunicados` WRITE;
/*!40000 ALTER TABLE `comunicados` DISABLE KEYS */;
INSERT INTO `comunicados` VALUES
(1,3,8,'tarea','Actividad de libro pagina 33','Favor de realizar las actividades que son las preguntas del libro de la pagina 33','2026-11-26','2026-11-18 02:55:20','2026-11-18 02:55:20',NULL),
(2,2,8,'anuncio','Requisito para el dia lunes','el dia lunes se llevara una actividad escolar por lo que la salida sera a las 11 am',NULL,'2026-11-27 12:54:09','2026-11-27 12:54:09',NULL),
(3,3,8,'aviso','Junta','el dia lunes 30 de noviembre se llevara a cabo junta general de padres de familia',NULL,'2026-11-27 12:54:51','2026-11-27 12:54:51',NULL);
/*!40000 ALTER TABLE `comunicados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `datos_tutores`
--

DROP TABLE IF EXISTS `datos_tutores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `datos_tutores` (
  `idDatosTutor` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_idUsuario` bigint(20) unsigned NOT NULL,
  `tipoResponsable` varchar(20) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `nombreReferencia` varchar(150) DEFAULT NULL,
  `telefonoReferencia` varchar(25) DEFAULT NULL,
  `relacionReferencia` varchar(45) DEFAULT NULL,
  `fRegistro` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idDatosTutor`),
  UNIQUE KEY `uq_datos_tutor_usuario` (`usuario_idUsuario`),
  CONSTRAINT `datos_tutores_usuario_idusuario_foreign` FOREIGN KEY (`usuario_idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `datos_tutores`
--

LOCK TABLES `datos_tutores` WRITE;
/*!40000 ALTER TABLE `datos_tutores` DISABLE KEYS */;
INSERT INTO `datos_tutores` VALUES
(1,7,'Madre','9613770370',NULL,NULL,NULL,'2026-10-02 12:55:28',1,'2026-10-03 00:55:28','2026-10-03 00:55:28');
/*!40000 ALTER TABLE `datos_tutores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `escuelas`
--

DROP TABLE IF EXISTS `escuelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `escuelas` (
  `idEscuela` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `claveCentroTrabajo` varchar(25) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `correo` varchar(45) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `municipio` varchar(80) NOT NULL,
  `codigoPostal` varchar(15) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `fechaRegistro` datetime NOT NULL DEFAULT current_timestamp(),
  `fechaActualizacion` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idEscuela`),
  UNIQUE KEY `escuelas_clavecentrotrabajo_unique` (`claveCentroTrabajo`),
  UNIQUE KEY `escuelas_correo_unique` (`correo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `escuelas`
--

LOCK TABLES `escuelas` WRITE;
/*!40000 ALTER TABLE `escuelas` DISABLE KEYS */;
INSERT INTO `escuelas` VALUES
(1,'escuela primaria 21 de octubre','1234','9613621586','misterio27042002@gmail.com','Avenida laguna','chiapa de corzo','29039',1,'2026-09-16 20:08:32','2026-10-08 21:28:46','2026-09-17 02:08:32','2026-10-09 03:28:46');
/*!40000 ALTER TABLE `escuelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grupos`
--

DROP TABLE IF EXISTS `grupos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `grupos` (
  `idGrupo` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `grado` tinyint(4) NOT NULL,
  `letraGrupo` char(1) NOT NULL,
  `cicloEsc` varchar(25) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `idMaestro` bigint(20) unsigned NOT NULL,
  `escuela_idEscuela` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idGrupo`),
  UNIQUE KEY `grupo_unico_por_escuela` (`grado`,`letraGrupo`,`cicloEsc`,`escuela_idEscuela`),
  KEY `fk_grupo_maestro` (`idMaestro`),
  KEY `fk_grupo_escuela` (`escuela_idEscuela`),
  CONSTRAINT `fk_grupo_escuela` FOREIGN KEY (`escuela_idEscuela`) REFERENCES `escuelas` (`idEscuela`) ON UPDATE CASCADE,
  CONSTRAINT `fk_grupo_maestro` FOREIGN KEY (`idMaestro`) REFERENCES `usuarios` (`idUsuario`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grupos`
--

LOCK TABLES `grupos` WRITE;
/*!40000 ALTER TABLE `grupos` DISABLE KEYS */;
INSERT INTO `grupos` VALUES
(1,5,'B','2026-2027',1,10,1,'2026-09-17 06:17:47','2026-10-15 03:11:52'),
(2,3,'A','2026-2027',1,2,1,'2026-09-17 07:03:02','2026-09-17 07:03:02'),
(3,6,'A','2026-2027',1,8,1,'2026-10-05 21:33:27','2026-10-05 21:33:27'),
(4,5,'A','2026-2027',1,10,1,'2026-10-20 21:34:30','2026-10-20 21:34:30');
/*!40000 ALTER TABLE `grupos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_09_14_180506_create_rols_table',1),
(5,'2026_09_15_175946_create_usuarios_table',1),
(6,'2026_09_16_054702_create_escuelas_table',2),
(7,'2026_09_16_060208_create_periodo_escolars_table',3),
(8,'2026_09_16_162535_create_asignaturas_table',4),
(9,'2026_09_16_163901_create_grupos_table',5),
(10,'2026_09_16_164634_create_alumnos_table',6),
(11,'2026_09_16_184212_create_tutor_alumnos_table',7),
(12,'2026_09_16_203820_add_unique_nombre_to_asignaturas_table',8),
(13,'2026_09_16_231840_change_correo_length_in_usuarios_table',9),
(14,'2026_09_17_014909_add_tutor_alumno_columns_to_tutor_alumnos_table',10),
(15,'2026_09_17_021927_create_asignacion_docente_asignaturas_table',11),
(16,'2026_09_18_200756_create_modulos_table',12),
(17,'2026_09_18_200852_create_permisos_table',12),
(18,'2026_09_18_200921_create_rol_permisos_table',12),
(19,'2026_09_24_053923_create_solicitudes_acceso_salon_table',13),
(20,'2026_09_24_054655_create_datos_tutores_table',13),
(21,'2026_09_24_060220_add_usuario_id_usuario_to_users_table',14),
(22,'2026_10_12_212214_create_calificaciones_table',15),
(23,'2026_11_17_190000_create_comunicados_table',16);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modulos`
--

DROP TABLE IF EXISTS `modulos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `modulos` (
  `idModulo` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `icono` varchar(45) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idModulo`),
  UNIQUE KEY `modulos_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modulos`
--

LOCK TABLES `modulos` WRITE;
/*!40000 ALTER TABLE `modulos` DISABLE KEYS */;
INSERT INTO `modulos` VALUES
(1,'Escuelas','Administración de datos de escuelas','school',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(2,'Periodos escolares','Administración de ciclos escolares','calendar',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(3,'Roles','Administración de roles del sistema','shield',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(4,'Usuarios','Administración de cuentas de usuario','users',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(5,'Asignaturas','Administración del catálogo de asignaturas','book-open',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(6,'Grupos','Administración de grupos escolares','layers',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(7,'Alumnos','Administración de alumnos','graduation-cap',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(8,'Tutores y alumnos','Relación entre tutores y alumnos','heart-handshake',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(9,'Asignación de materias','Asignación de materias a docentes por grupo','clipboard-list',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(12,'Calificaciones','Captura y consulta de calificaciones','chart-bar',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(13,'Avisos','Publicación y consulta de avisos escolares','megaphone',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(14,'Permisos por rol','Configuración de permisos por rol y módulo','key',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(15,'Inscripciones','Inscripción de alumnos por grupo y ciclo escolar','clipboard-check',1,'2026-09-21 06:33:50','2026-09-21 06:33:50'),
(16,'Asistencia','Registro y consulta de asistencia','calendar-check',1,'2026-09-21 06:33:50','2026-09-21 06:33:50'),
(17,'Perfil','Consulta y edición del perfil propio','user-circle',1,NULL,NULL),
(18,'Correcciones de calificaciones','Autorización y seguimiento de correcciones excepcionales','file-pen-line',1,NULL,NULL),
(19,'Comentarios','Consulta y moderación de comentarios','message-circle',1,NULL,NULL);
/*!40000 ALTER TABLE `modulos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES
('elena2000@gmail.com','$2y$12$j5HjoyRwftK1ia.0SUtIDehHgoFtsUch5hxPWZv38tlxVD4cwQkb6','2026-10-20 03:40:59');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `periodos_escolares`
--

DROP TABLE IF EXISTS `periodos_escolares`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `periodos_escolares` (
  `idPeriodo` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fechaInicio` date NOT NULL,
  `fechaFin` date NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `cicloEscolar` varchar(40) NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idPeriodo`),
  UNIQUE KEY `periodo_unico` (`cicloEscolar`,`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `periodos_escolares`
--

LOCK TABLES `periodos_escolares` WRITE;
/*!40000 ALTER TABLE `periodos_escolares` DISABLE KEYS */;
INSERT INTO `periodos_escolares` VALUES
(2,'2026-08-31','2026-11-13',1,'2026-2027','Primer trimestre','2026-10-10 01:57:49','2026-10-10 01:57:49'),
(3,'2026-11-16','2027-03-05',1,'2026-2027','Segundo trimestre','2026-10-10 01:59:22','2026-10-10 01:59:22');
/*!40000 ALTER TABLE `periodos_escolares` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permisos`
--

DROP TABLE IF EXISTS `permisos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permisos` (
  `idPermiso` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idPermiso`),
  UNIQUE KEY `permisos_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permisos`
--

LOCK TABLES `permisos` WRITE;
/*!40000 ALTER TABLE `permisos` DISABLE KEYS */;
INSERT INTO `permisos` VALUES
(1,'Consultar','Permite visualizar información y listados',1,'2026-09-19 02:25:00','2026-09-21 06:33:50'),
(2,'Registrar','Permite crear nuevos registros',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(3,'Editar','Permite modificar registros existentes',1,'2026-09-19 02:25:00','2026-09-19 02:25:00'),
(4,'Eliminar','Permite eliminar registros cuando aplique',1,'2026-09-19 02:25:00','2026-09-21 06:33:50'),
(5,'Activar/Inactivar','Permite cambiar el estado sin eliminar registros',1,'2026-09-21 06:33:50','2026-09-21 06:33:50'),
(6,'Asignar','Permite crear relaciones entre registros escolares',1,'2026-09-21 06:33:50','2026-09-21 06:33:50'),
(7,'Publicar','Permite publicar avisos institucionales o académicos',1,'2026-09-21 06:33:50','2026-09-21 06:33:50'),
(8,'Moderar','Permite moderar avisos y comentarios de otros usuarios',1,'2026-09-21 06:33:50','2026-09-21 06:33:50'),
(9,'Desbloquear','Permite autorizar correcciones excepcionales de calificaciones',1,'2026-09-21 06:33:50','2026-09-21 06:33:50');
/*!40000 ALTER TABLE `permisos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol_permisos`
--

DROP TABLE IF EXISTS `rol_permisos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol_permisos` (
  `idRolPermiso` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rol_idRol` bigint(20) unsigned NOT NULL,
  `modulo_idModulo` bigint(20) unsigned NOT NULL,
  `permiso_idPermiso` bigint(20) unsigned NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idRolPermiso`),
  UNIQUE KEY `rol_modulo_permiso_unico` (`rol_idRol`,`modulo_idModulo`,`permiso_idPermiso`),
  KEY `fk_rol_permiso_modulo` (`modulo_idModulo`),
  KEY `fk_rol_permiso_permiso` (`permiso_idPermiso`),
  CONSTRAINT `fk_rol_permiso_modulo` FOREIGN KEY (`modulo_idModulo`) REFERENCES `modulos` (`idModulo`) ON UPDATE CASCADE,
  CONSTRAINT `fk_rol_permiso_permiso` FOREIGN KEY (`permiso_idPermiso`) REFERENCES `permisos` (`idPermiso`) ON UPDATE CASCADE,
  CONSTRAINT `fk_rol_permiso_rol` FOREIGN KEY (`rol_idRol`) REFERENCES `roles` (`idRol`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol_permisos`
--

LOCK TABLES `rol_permisos` WRITE;
/*!40000 ALTER TABLE `rol_permisos` DISABLE KEYS */;
INSERT INTO `rol_permisos` VALUES
(1,3,17,1,1,NULL,NULL),
(2,3,17,3,1,NULL,NULL),
(3,3,1,1,1,NULL,NULL),
(4,3,1,2,1,NULL,NULL),
(5,3,1,3,1,NULL,NULL),
(6,3,1,5,1,NULL,NULL),
(7,3,2,1,1,NULL,NULL),
(8,3,2,2,1,NULL,NULL),
(9,3,2,3,1,NULL,NULL),
(10,3,2,5,1,NULL,NULL),
(11,3,3,1,1,NULL,NULL),
(12,3,3,2,1,NULL,NULL),
(13,3,3,3,1,NULL,NULL),
(14,3,3,5,1,NULL,NULL),
(15,3,4,1,1,NULL,NULL),
(16,3,4,2,1,NULL,NULL),
(17,3,4,3,1,NULL,NULL),
(18,3,4,5,1,NULL,NULL),
(19,3,4,6,1,NULL,NULL),
(20,3,5,1,1,NULL,NULL),
(21,3,5,2,1,NULL,NULL),
(22,3,5,3,1,NULL,NULL),
(23,3,5,5,1,NULL,NULL),
(24,3,6,1,1,NULL,NULL),
(25,3,6,2,1,NULL,NULL),
(26,3,6,3,1,NULL,NULL),
(27,3,6,5,1,NULL,NULL),
(28,3,7,1,1,NULL,NULL),
(29,3,7,2,1,NULL,NULL),
(30,3,7,3,1,NULL,NULL),
(31,3,7,5,1,NULL,NULL),
(32,3,8,1,1,NULL,NULL),
(33,3,8,2,1,NULL,NULL),
(34,3,8,3,1,NULL,NULL),
(35,3,8,5,1,NULL,NULL),
(36,3,8,6,1,NULL,NULL),
(37,3,9,1,1,NULL,NULL),
(38,3,9,2,1,NULL,NULL),
(39,3,9,3,1,NULL,NULL),
(40,3,9,5,1,NULL,NULL),
(41,3,9,6,1,NULL,NULL),
(42,3,15,1,1,NULL,NULL),
(43,3,15,2,1,NULL,NULL),
(44,3,15,3,1,NULL,NULL),
(45,3,15,5,1,NULL,NULL),
(46,3,16,1,1,NULL,NULL),
(47,3,12,1,1,NULL,NULL),
(48,3,12,9,1,NULL,NULL),
(49,3,18,1,1,NULL,NULL),
(50,3,18,9,1,NULL,NULL),
(51,3,13,1,1,NULL,NULL),
(52,3,13,2,1,NULL,NULL),
(53,3,13,3,1,NULL,NULL),
(54,3,13,7,1,NULL,NULL),
(55,3,13,8,1,NULL,NULL),
(56,3,19,1,1,NULL,NULL),
(57,3,19,8,1,NULL,NULL),
(58,3,14,1,1,NULL,NULL),
(59,3,14,2,1,NULL,NULL),
(60,3,14,3,1,NULL,NULL),
(61,3,14,5,1,NULL,NULL),
(62,4,17,1,1,NULL,NULL),
(63,4,17,3,1,NULL,NULL),
(64,4,1,1,1,NULL,NULL),
(65,4,2,1,1,NULL,NULL),
(66,4,4,1,1,NULL,NULL),
(67,4,5,1,1,NULL,NULL),
(68,4,6,1,1,NULL,NULL),
(69,4,7,1,1,NULL,NULL),
(70,4,8,1,1,NULL,NULL),
(71,4,9,1,1,NULL,NULL),
(72,4,12,1,1,NULL,NULL),
(73,4,18,1,1,NULL,NULL),
(74,4,13,1,1,NULL,NULL),
(75,4,13,2,1,NULL,NULL),
(76,4,13,3,1,NULL,NULL),
(77,4,13,7,1,NULL,NULL),
(78,4,19,1,1,NULL,NULL),
(79,4,19,8,1,NULL,NULL),
(80,3,4,4,1,'2026-10-09 21:08:41','2026-10-09 21:08:41'),
(81,3,5,4,1,NULL,NULL);
/*!40000 ALTER TABLE `rol_permisos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `idRol` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(25) NOT NULL,
  `descripcion` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idRol`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(3,'Administrador','Control general del sistema','2026-09-17 05:09:40','2026-09-17 05:48:22'),
(4,'Director','Supervisión académica y administrativa','2026-09-17 05:48:22','2026-09-17 05:48:22'),
(5,'Docente','Registro de asistencia y calificaciones','2026-09-17 05:48:22','2026-09-17 05:48:22'),
(6,'Tutor','Consulta de información de sus hijos','2026-09-17 05:48:22','2026-09-17 05:48:22');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('lnwshILEn0qtOcgsgulpgNb2xktFIDpTNy6Wspfu',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUzVQVnZPeElVdXltRG9taElZamExQU1HWGI3d2lvWDJzRm56bDNtSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kb2NlbnRlL2NhbGlmaWNhY2lvbmVzIjtzOjU6InJvdXRlIjtzOjI4OiJkb2NlbnRlLmNhbGlmaWNhY2lvbmVzLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9',1794898885),
('VHbDHOo08vaUiUiRlXJm7Lj58yHGjwuBoWoD0l2p',5,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUkpPYldtNnVrQXRSSVJ0RElMNkdZY2dteFpuMHF3Y245akpsNlM4eSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kb2NlbnRlL2Zvcm8iO3M6NToicm91dGUiO3M6MTg6ImRvY2VudGUuZm9yby5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjU7fQ==',1794949671);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitudes_acceso_salon`
--

DROP TABLE IF EXISTS `solicitudes_acceso_salon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitudes_acceso_salon` (
  `idSolicitudAccesoSalon` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tutor_idUsuario` bigint(20) unsigned NOT NULL,
  `alumno_idAlumno` bigint(20) unsigned NOT NULL,
  `docente_validador_idUsuario` bigint(20) unsigned DEFAULT NULL,
  `parentesco` varchar(45) NOT NULL,
  `esResponsable` tinyint(1) NOT NULL DEFAULT 0,
  `estadoSolicitud` varchar(20) NOT NULL DEFAULT 'pendiente',
  `fechaSolicitud` datetime NOT NULL,
  `fechaRespuesta` datetime DEFAULT NULL,
  `observacionRespuesta` text DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idSolicitudAccesoSalon`),
  UNIQUE KEY `uq_solicitud_tutor_alumno` (`tutor_idUsuario`,`alumno_idAlumno`),
  KEY `solicitudes_acceso_salon_alumno_idalumno_foreign` (`alumno_idAlumno`),
  KEY `solicitudes_acceso_salon_docente_validador_idusuario_foreign` (`docente_validador_idUsuario`),
  CONSTRAINT `solicitudes_acceso_salon_alumno_idalumno_foreign` FOREIGN KEY (`alumno_idAlumno`) REFERENCES `alumnos` (`idAlumno`) ON UPDATE CASCADE,
  CONSTRAINT `solicitudes_acceso_salon_docente_validador_idusuario_foreign` FOREIGN KEY (`docente_validador_idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `solicitudes_acceso_salon_tutor_idusuario_foreign` FOREIGN KEY (`tutor_idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitudes_acceso_salon`
--

LOCK TABLES `solicitudes_acceso_salon` WRITE;
/*!40000 ALTER TABLE `solicitudes_acceso_salon` DISABLE KEYS */;
INSERT INTO `solicitudes_acceso_salon` VALUES
(1,7,1,8,'Padre',1,'rechazada','2026-10-05 15:05:03','2026-10-05 15:41:42','no cumple con ningun vinculo de dicho alumno',1,'2026-10-05 21:05:03','2026-10-05 21:41:42');
/*!40000 ALTER TABLE `solicitudes_acceso_salon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tutor_alumnos`
--

DROP TABLE IF EXISTS `tutor_alumnos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tutor_alumnos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_idUsuario` bigint(20) unsigned NOT NULL,
  `alumno_idAlumno` bigint(20) unsigned NOT NULL,
  `parentesco` varchar(25) NOT NULL,
  `esResponsable` tinyint(1) NOT NULL DEFAULT 0,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tutor_alumno_unico` (`usuario_idUsuario`,`alumno_idAlumno`),
  KEY `fk_tutor_alumno_alumno` (`alumno_idAlumno`),
  CONSTRAINT `fk_tutor_alumno_alumno` FOREIGN KEY (`alumno_idAlumno`) REFERENCES `alumnos` (`idAlumno`) ON UPDATE CASCADE,
  CONSTRAINT `fk_tutor_alumno_usuario` FOREIGN KEY (`usuario_idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tutor_alumnos`
--

LOCK TABLES `tutor_alumnos` WRITE;
/*!40000 ALTER TABLE `tutor_alumnos` DISABLE KEYS */;
INSERT INTO `tutor_alumnos` VALUES
(2,7,1,'Madre',1,1,'2026-09-17 08:09:12','2026-10-10 03:13:20'),
(3,12,4,'Madre',1,1,'2026-10-20 21:38:10','2026-10-20 21:38:10'),
(4,13,5,'Padre',1,1,'2026-10-20 21:38:44','2026-10-20 21:38:44'),
(5,14,3,'Madre',1,1,'2026-10-20 21:39:05','2026-10-20 21:39:05');
/*!40000 ALTER TABLE `tutor_alumnos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_idUsuario` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_usuario_idusuario_unique` (`usuario_idUsuario`),
  CONSTRAINT `users_usuario_idusuario_foreign` FOREIGN KEY (`usuario_idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,1,'Suarez Marroquin Brandon','misterio27042002@gmail.com',NULL,'$2y$12$hKiQn4LzOPjoD6WkDcX0vOhB09Vl7r9dLV9z2xL9UOxMS5uJSEWk6',NULL,'2026-09-16 06:58:37','2026-09-16 06:58:37'),
(4,7,'Elena Martinez Lopez','elena2000@gmail.com',NULL,'$2y$12$s5PHjbdIhz2qKUb5soDD4ecEu8nu0E5iigyIXuH/PKvobSTAtMIZ2',NULL,'2026-10-03 00:55:28','2026-10-03 00:55:28'),
(5,8,'Carlos Santiago Gomez Gomez','carlosantiago@gmail.com',NULL,'$2y$12$BDRTHk1MykFBmFqwZHERQ.9lh7dLsCiu1rV7YzhITnhxDv7mqWYbm',NULL,'2026-10-05 21:32:51','2026-10-05 21:32:51'),
(7,10,'Raquel enrique S s','raquelS@gmail.com',NULL,'$2y$12$IUcx4sCn0jLUi.daMTvJDuJzVRVj596eummSnaSH1qYpmVlw0ZPUW',NULL,'2026-10-15 03:11:11','2026-10-15 03:11:11'),
(9,12,'Laura Hernández Cruz','lauraher@gmail.com',NULL,'$2y$12$lVuXizeuTwrnxFF6h71fqeWoLAZNniRbQWdWIRxK25ioTgJKl5ZmS',NULL,'2026-10-20 21:36:15','2026-10-20 21:36:15'),
(10,13,'Miguel Pérez Ruiz','MiguelRuiz@gmail.com',NULL,'$2y$12$EwoJTcfPuk4yv/hxalqEHeogUmrwdPlRWBWeKkDZPE.SwTfhYvimW',NULL,'2026-10-20 21:36:58','2026-10-20 21:36:58'),
(11,14,'Patricia Gómez López','lopezpatricia@gmail.com',NULL,'$2y$12$bB3u4rc/7qPdv2a.kwfaEOsSGBg9n8hb30gzFncWFB5xCmQ0O3WKm',NULL,'2026-10-20 21:37:38','2026-10-20 21:37:38'),
(12,15,'Ramon lopez lopez','ramonlopez@gmail.com',NULL,'$2y$12$JtuAZgWiKSdutpBVk0m/eOt62bFNrz2QBu6YaesMDCAqCubGayq9.',NULL,'2026-11-08 12:15:47','2026-11-08 12:15:47');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `idUsuario` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) NOT NULL,
  `apellidoPaterno` varchar(45) NOT NULL,
  `apellidoMaterno` varchar(45) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol_idRol` bigint(20) unsigned NOT NULL,
  `fRegistro` date NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `usuarios_correo_unique` (`correo`),
  KEY `usuarios_rol_idrol_foreign` (`rol_idRol`),
  CONSTRAINT `usuarios_rol_idrol_foreign` FOREIGN KEY (`rol_idRol`) REFERENCES `roles` (`idRol`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES
(1,'Brandon','Suarez','Marroquin','misterio27042002@gmail.com','$2y$12$/e34ad1v3GcoTsQbc5pPQuUQVGkWPWlIu25ioLNob7OYpbVLFxipq',3,'2026-09-16',1,'2026-09-17 05:36:08','2026-09-17 05:37:10'),
(2,'Alberto','De la cruz','perez','AlbertoCruz@escuela.edu.mx','$2y$12$rK27JEUj9T0wPmYBPEKgduJy0Ths2w/Cg2iRHQfFPu6ts7FebGTk.',4,'2026-09-17',1,'2026-09-17 06:14:21','2026-11-08 12:13:36'),
(7,'Elena','Martinez','Lopez','elena2000@gmail.com','$2y$12$s5PHjbdIhz2qKUb5soDD4ecEu8nu0E5iigyIXuH/PKvobSTAtMIZ2',6,'2026-10-02',1,'2026-10-03 00:55:28','2026-10-03 00:55:28'),
(8,'Carlos Santiago','Gomez','Gomez','carlosantiago@gmail.com','$2y$12$BDRTHk1MykFBmFqwZHERQ.9lh7dLsCiu1rV7YzhITnhxDv7mqWYbm',5,'2026-10-05',1,'2026-10-05 21:32:51','2026-10-05 21:32:51'),
(10,'Raquel enrique','S','s','raquelS@gmail.com','$2y$12$IUcx4sCn0jLUi.daMTvJDuJzVRVj596eummSnaSH1qYpmVlw0ZPUW',5,'2026-10-14',1,'2026-10-15 03:11:11','2026-10-15 04:08:09'),
(12,'Laura','Hernández','Cruz','lauraher@gmail.com','$2y$12$lVuXizeuTwrnxFF6h71fqeWoLAZNniRbQWdWIRxK25ioTgJKl5ZmS',6,'2026-10-20',1,'2026-10-20 21:36:15','2026-10-20 21:36:15'),
(13,'Miguel','Pérez','Ruiz','MiguelRuiz@gmail.com','$2y$12$EwoJTcfPuk4yv/hxalqEHeogUmrwdPlRWBWeKkDZPE.SwTfhYvimW',6,'2026-10-20',1,'2026-10-20 21:36:58','2026-10-20 21:36:58'),
(14,'Patricia','Gómez','López','lopezpatricia@gmail.com','$2y$12$bB3u4rc/7qPdv2a.kwfaEOsSGBg9n8hb30gzFncWFB5xCmQ0O3WKm',6,'2026-10-20',1,'2026-10-20 21:37:38','2026-10-20 21:37:38'),
(15,'Ramon','lopez','lopez','ramonlopez@gmail.com','$2y$12$JtuAZgWiKSdutpBVk0m/eOt62bFNrz2QBu6YaesMDCAqCubGayq9.',4,'2026-11-08',1,'2026-11-08 12:15:47','2026-11-08 12:15:47');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-28  0:05:10
