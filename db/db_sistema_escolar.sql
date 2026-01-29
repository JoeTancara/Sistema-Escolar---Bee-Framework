/*
 Navicat Premium Data Transfer

 Source Server         : Local
 Source Server Type    : MySQL
 Source Server Version : 100424
 Source Host           : localhost:3306
 Source Schema         : db_sistema_escolar

 Target Server Type    : MySQL
 Target Server Version : 100424
 File Encoding         : 65001

 Date: 07/12/2022 14:43:58
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for cursos
-- ----------------------------
DROP TABLE IF EXISTS `cursos`;
CREATE TABLE `cursos`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero` varchar(8) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `nombre` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `horario` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `creado` datetime(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 32 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of cursos
-- ----------------------------
INSERT INTO `cursos` VALUES (1, '284270', 'PRIMERO A', 'BUENOS', 'nnabe82ss2fn-qsojghix9gd1-ljpp0yqyfzhd.jpg', '2022-10-26 14:00:54');
INSERT INTO `cursos` VALUES (3, '623232', 'PRIMERO B', '', 'zlqr2np3zkog-hupfv4z8e5n0-vnwtko1hwaig.jpg', '2022-10-27 21:30:32');
INSERT INTO `cursos` VALUES (7, '624771', 'SEGUNDO A', '', 'null', '2022-11-18 13:34:00');
INSERT INTO `cursos` VALUES (8, '606251', 'SEGUNDO B', '', 'null', '2022-11-18 13:34:05');
INSERT INTO `cursos` VALUES (12, '503303', 'TERCERO A', '', 'null', '2022-11-18 13:34:43');
INSERT INTO `cursos` VALUES (13, '189187', 'TERCERO B', '', 'null', '2022-11-18 13:34:51');
INSERT INTO `cursos` VALUES (17, '118922', 'CUARTO A', '', 'null', '2022-11-18 13:35:15');
INSERT INTO `cursos` VALUES (18, '553546', 'CUARTO B', '', 'null', '2022-11-18 13:35:21');
INSERT INTO `cursos` VALUES (22, '750407', 'QUINTO A', '', '7rma2jlf4jov-onxd86cksjnf-rvw0nudvqyqm.jpg', '2022-11-18 13:35:42');
INSERT INTO `cursos` VALUES (23, '353702', 'QUINTO B', '', 'ctp92h9aganx-gisjgg9j7wqo-szxshiggseby.jpg', '2022-11-18 13:35:48');
INSERT INTO `cursos` VALUES (27, '352951', 'SEXTO A', '', 'dvv2ydcjzyxs-qcckrq1equlc-p0u1b7ocic6j.jpg', '2022-11-18 13:36:08');
INSERT INTO `cursos` VALUES (28, '281542', 'SEXTO B', '', 'zro3eoaoxh4s-lnpscanjs3ah-r1xo5roviciz.jpg', '2022-11-18 13:36:13');

-- ----------------------------
-- Table structure for cursos_alumnos
-- ----------------------------
DROP TABLE IF EXISTS `cursos_alumnos`;
CREATE TABLE `cursos_alumnos`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_curso` int NOT NULL,
  `id_alumno` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_curso`(`id_curso`) USING BTREE,
  INDEX `id_alumno`(`id_alumno`) USING BTREE,
  CONSTRAINT `cursos_alumnos_ibfk_1` FOREIGN KEY (`id_curso`) REFERENCES `cursos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `cursos_alumnos_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 20 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of cursos_alumnos
-- ----------------------------
INSERT INTO `cursos_alumnos` VALUES (1, 1, 5);
INSERT INTO `cursos_alumnos` VALUES (2, 1, 6);
INSERT INTO `cursos_alumnos` VALUES (3, 3, 11);
INSERT INTO `cursos_alumnos` VALUES (4, 3, 12);
INSERT INTO `cursos_alumnos` VALUES (6, 1, 18);
INSERT INTO `cursos_alumnos` VALUES (8, 1, 20);

-- ----------------------------
-- Table structure for cursos_eliminados
-- ----------------------------
DROP TABLE IF EXISTS `cursos_eliminados`;
CREATE TABLE `cursos_eliminados`  (
  `id` int NOT NULL,
  `numero` int NOT NULL,
  `nombre` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `descripcion` varchar(580) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `horario` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `creado` date NULL DEFAULT NULL,
  `fecha_eliminacion` date NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cursos_eliminados
-- ----------------------------
INSERT INTO `cursos_eliminados` VALUES (31, 999152, '6to E', 'SEXTO E', '1mj2frlq4pnw-q9m1xr8kei4c-ak7lqiived1f.jpg', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (30, 454956, 'SEXTO D', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (29, 744143, 'SEXTO C', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (19, 624355, 'CUARTO C', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (26, 191719, 'QUINTO E', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (25, 166677, 'QUINTO D', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (24, 655813, 'QUINTO C', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (21, 471875, 'CUARTO E', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (20, 764365, 'CUARTO D', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (16, 948170, 'TERCERO E', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (15, 820517, 'TERCERO D', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (14, 658894, 'TERCERO C', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (11, 263884, 'SEGUNDO E', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (10, 302762, 'SEGUNDO D', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (4, 131472, 'PRIMERO C', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (9, 126501, 'SEGUNDO C', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (6, 808844, 'PRIMERO E', '', 'null', '2022-11-18', '2022-11-23');
INSERT INTO `cursos_eliminados` VALUES (5, 291531, 'PRIMERO D', '', 'null', '2022-11-18', '2022-11-23');

-- ----------------------------
-- Table structure for cursos_materias
-- ----------------------------
DROP TABLE IF EXISTS `cursos_materias`;
CREATE TABLE `cursos_materias`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_curso` int NOT NULL,
  `id_mp` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_mp`(`id_mp`) USING BTREE,
  INDEX `id_curso`(`id_curso`) USING BTREE,
  CONSTRAINT `cursos_materias_ibfk_1` FOREIGN KEY (`id_curso`) REFERENCES `cursos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 11 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of cursos_materias
-- ----------------------------
INSERT INTO `cursos_materias` VALUES (1, 1, 6);
INSERT INTO `cursos_materias` VALUES (2, 1, 7);
INSERT INTO `cursos_materias` VALUES (3, 1, 8);
INSERT INTO `cursos_materias` VALUES (4, 3, 7);
INSERT INTO `cursos_materias` VALUES (6, 3, 12);
INSERT INTO `cursos_materias` VALUES (7, 1, 13);
INSERT INTO `cursos_materias` VALUES (8, 3, 17);
INSERT INTO `cursos_materias` VALUES (9, 3, 20);
INSERT INTO `cursos_materias` VALUES (10, 1, 20);

-- ----------------------------
-- Table structure for lecciones
-- ----------------------------
DROP TABLE IF EXISTS `lecciones`;
CREATE TABLE `lecciones`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_materia` int NOT NULL DEFAULT 0,
  `id_profesor` int NOT NULL,
  `titulo` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `video` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `contenido` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `status` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `fecha_inicial` datetime(0) NULL DEFAULT NULL,
  `fecha_disponible` datetime(0) NULL DEFAULT NULL,
  `creado` datetime(0) NULL DEFAULT NULL,
  `actualizado` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_materia`(`id_materia`) USING BTREE,
  INDEX `id_profesor`(`id_profesor`) USING BTREE,
  CONSTRAINT `lecciones_ibfk_1` FOREIGN KEY (`id_profesor`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `lecciones_ibfk_2` FOREIGN KEY (`id_materia`) REFERENCES `materias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of lecciones
-- ----------------------------
INSERT INTO `lecciones` VALUES (1, 2, 4, 'continentes del munddsadsa', 'https://www.youtube.com/watch?v=MYSwC1LvGLw', 'dasdsadasdsadadasdwdksamdklmldkmksamdklsamdk', 'publica', '2022-10-28 05:00:00', '2022-10-29 00:00:00', '2022-10-26 17:56:59', NULL);
INSERT INTO `lecciones` VALUES (3, 3, 4, 'nueva tarea', 'https://www.youtube.com/watch?v=_NoU9fUDDLM', 'adsadsfasdasd', 'publica', '2021-10-01 01:00:00', '2022-11-24 00:00:00', '2022-11-01 13:53:13', NULL);
INSERT INTO `lecciones` VALUES (4, 2, 8, 'continentes del mundo', 'https://www.youtube.com/watch?v=_NoU9fUDDLM', '', 'borrador', '2022-11-24 00:00:00', '2022-11-27 00:00:00', '2022-11-11 09:47:48', NULL);

-- ----------------------------
-- Table structure for materias
-- ----------------------------
DROP TABLE IF EXISTS `materias`;
CREATE TABLE `materias`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `creado` datetime(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 16 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of materias
-- ----------------------------
INSERT INTO `materias` VALUES (2, 'COMPUTACION', '', '2022-10-26 14:49:51');
INSERT INTO `materias` VALUES (3, 'MATEMATICAS', '', '2022-10-26 17:32:37');
INSERT INTO `materias` VALUES (4, 'QUÍMICA', '', '2022-11-09 09:59:07');
INSERT INTO `materias` VALUES (5, 'FÍSICA', '', '2022-11-09 09:59:13');
INSERT INTO `materias` VALUES (6, 'RELIGIÓN', '', '2022-11-09 09:59:18');
INSERT INTO `materias` VALUES (7, 'EDUCACION FISICA Y DEPORTES', '', '2022-11-09 09:59:31');
INSERT INTO `materias` VALUES (8, 'FILOSOFÍA Y PSICOLOGÍA', '', '2022-11-09 09:59:39');
INSERT INTO `materias` VALUES (9, 'EDUACIÓN MUSICAL', '', '2022-11-09 09:59:48');
INSERT INTO `materias` VALUES (10, 'LENGUAJE', '', '2022-11-18 13:40:13');
INSERT INTO `materias` VALUES (11, 'INGLES', '', '2022-11-18 13:40:54');
INSERT INTO `materias` VALUES (12, 'CIENCIAS SOCIALES', '', '2022-11-18 13:41:11');
INSERT INTO `materias` VALUES (13, 'ARTES PLÁST. Y VISUALES', '', '2022-11-18 13:42:06');
INSERT INTO `materias` VALUES (14, 'MATEMÁTICA', '', '2022-11-18 13:42:20');

-- ----------------------------
-- Table structure for materias_profesores
-- ----------------------------
DROP TABLE IF EXISTS `materias_profesores`;
CREATE TABLE `materias_profesores`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_materia` int NOT NULL,
  `id_profesor` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_materia`(`id_materia`) USING BTREE,
  INDEX `id_profesor`(`id_profesor`) USING BTREE,
  CONSTRAINT `materias_profesores_ibfk_1` FOREIGN KEY (`id_materia`) REFERENCES `materias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `materias_profesores_ibfk_2` FOREIGN KEY (`id_profesor`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 21 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of materias_profesores
-- ----------------------------
INSERT INTO `materias_profesores` VALUES (7, 3, 4);
INSERT INTO `materias_profesores` VALUES (8, 2, 7);
INSERT INTO `materias_profesores` VALUES (17, 2, 8);
INSERT INTO `materias_profesores` VALUES (18, 3, 8);
INSERT INTO `materias_profesores` VALUES (19, 4, 8);
INSERT INTO `materias_profesores` VALUES (20, 5, 8);

-- ----------------------------
-- Table structure for post
-- ----------------------------
DROP TABLE IF EXISTS `post`;
CREATE TABLE `post`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `tipo` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `id_rol` int NULL DEFAULT NULL,
  `id_usuario` int NULL DEFAULT NULL,
  `titulo` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `contenido` longtext CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `permalink` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `creado` datetime(0) NULL DEFAULT NULL,
  `actualizado` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_rol`(`id_rol`) USING BTREE,
  INDEX `id_usuario`(`id_usuario`) USING BTREE,
  CONSTRAINT `post_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of post
-- ----------------------------

-- ----------------------------
-- Table structure for pt_alumnos
-- ----------------------------
DROP TABLE IF EXISTS `pt_alumnos`;
CREATE TABLE `pt_alumnos`  (
  `id_pt` int NOT NULL AUTO_INCREMENT,
  `ser` int NULL DEFAULT NULL,
  `saber` int NULL DEFAULT NULL,
  `hacer` int NULL DEFAULT NULL,
  `decidir` int NULL DEFAULT NULL,
  `autoevaluacion` int NULL DEFAULT NULL,
  `id_alumno` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_pt`) USING BTREE,
  INDEX `id_alumno`(`id_alumno`) USING BTREE,
  CONSTRAINT `pt_alumnos_ibfk_1` FOREIGN KEY (`id_alumno`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 14 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pt_alumnos
-- ----------------------------
INSERT INTO `pt_alumnos` VALUES (5, 10, 32, 32, 10, 10, 12);
INSERT INTO `pt_alumnos` VALUES (8, 10, 10, 10, 10, 10, 11);
INSERT INTO `pt_alumnos` VALUES (9, 1, 12, 12, 5, 5, 5);
INSERT INTO `pt_alumnos` VALUES (11, 5, 10, 35, 10, 9, 6);
INSERT INTO `pt_alumnos` VALUES (12, 9, 25, 20, 10, 9, 18);
INSERT INTO `pt_alumnos` VALUES (13, 4, 25, 10, 10, 5, 20);

-- ----------------------------
-- Table structure for st_alumnos
-- ----------------------------
DROP TABLE IF EXISTS `st_alumnos`;
CREATE TABLE `st_alumnos`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `ser` int NULL DEFAULT NULL,
  `saber` int NULL DEFAULT NULL,
  `hacer` int NULL DEFAULT NULL,
  `decidir` int NULL DEFAULT NULL,
  `autoevaluacion` int NULL DEFAULT NULL,
  `id_alumno` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_alumno`(`id_alumno`) USING BTREE,
  CONSTRAINT `st_alumnos_ibfk_1` FOREIGN KEY (`id_alumno`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of st_alumnos
-- ----------------------------
INSERT INTO `st_alumnos` VALUES (1, 0, 0, 0, 0, 0, 5);
INSERT INTO `st_alumnos` VALUES (2, 0, 0, 0, 0, 0, 6);
INSERT INTO `st_alumnos` VALUES (3, 0, 0, 0, 0, 0, 11);

-- ----------------------------
-- Table structure for tt_alumnos
-- ----------------------------
DROP TABLE IF EXISTS `tt_alumnos`;
CREATE TABLE `tt_alumnos`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `ser` int NULL DEFAULT NULL,
  `saber` int NULL DEFAULT NULL,
  `hacer` int NULL DEFAULT NULL,
  `decidir` int NULL DEFAULT NULL,
  `autoevaluacion` int NULL DEFAULT NULL,
  `id_alumno` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_alumno`(`id_alumno`) USING BTREE,
  CONSTRAINT `tt_alumnos_ibfk_1` FOREIGN KEY (`id_alumno`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tt_alumnos
-- ----------------------------
INSERT INTO `tt_alumnos` VALUES (1, 0, 0, 0, 0, 0, 5);
INSERT INTO `tt_alumnos` VALUES (2, 0, 0, 0, 0, 0, 6);
INSERT INTO `tt_alumnos` VALUES (3, 0, 0, 0, 0, 0, 11);

-- ----------------------------
-- Table structure for usuarios
-- ----------------------------
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero` varchar(8) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `nombres` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `apellidos` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `nombre_completo` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `telefono` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `ci` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `hash` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `rol` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `status` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `creado` datetime(0) NULL DEFAULT NULL,
  `actualizado` timestamp(0) NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 38 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of usuarios
-- ----------------------------
INSERT INTO `usuarios` VALUES (1, '112233', 'Joe', 'Tancara', 'Joe Tancara', 'jslocal@localhost.com', '$2y$10$R18ASm3k90ln7SkPPa7kLObcRCYl7SvIPCPtnKMawDhOT6wPXVxTS', '1122334455', NULL, NULL, 'root', 'activo', '2022-10-25 16:26:19', '2022-12-02 19:37:02');
INSERT INTO `usuarios` VALUES (4, '536150', 'Ariel rene', 'Tinta Mamani', 'Ariel rene Tinta Mamani', 'jslocal69@localhost.com', '$2y$10$eTvsviFGwGht/H625Bvvaed5Uuqj.8PFgu7EmxftHr8XOseAAEGs.', '12342134', '12345634 lp', 'dc0c6b64682ce0ae06a7868c3ca97ea7a3c3a23b3ee08146e06c993210c850ae', 'profesor', 'activo', '2022-10-26 15:32:29', '2022-12-02 18:18:21');
INSERT INTO `usuarios` VALUES (5, '327206', 'Omar', 'Quispe Villa', 'Omar Quispe Villa', 'jslocal3@localhost.com', '$2y$10$jrNyIEiJ3H2B9.nm8JEV6uZrMvGH2rZyGOtil/T1YjtNSFPNZDUSC', '12342132', '1111111 lp', 'cbc7e52eb93aa7d7f5a3f56e097870c81a9acb7672ab3f69182d6ffddb2b1984', 'alumno', 'activo', '2022-10-26 16:36:45', '2022-11-14 15:46:15');
INSERT INTO `usuarios` VALUES (6, '241575', 'Ariel', 'Quispe Villa', 'Ariel Quispe Villa', 'jslocal6@localhost.com', '$2y$10$Az2TP9FUg.KtYhN2MtH9Selg84eYQyxFx4J1H/cPEm1tuYC7Bocum', '12312312', '12431234 lp', '43a0eb05132fcefc05993fdba6284421af82d03b6a71dee64e8f9f846a688aa3', 'alumno', 'activo', '2022-11-01 08:18:45', '2022-12-02 18:18:16');
INSERT INTO `usuarios` VALUES (7, '870806', 'Alex Blade', 'Quispe Quispe', 'Alex Blade Quispe Quispe', 'jslocal4@localhost.com', '$2y$10$rVYs5ph/2a.NoveBlCm20ukbxApwhfUx7BgSlb.qcbcvkXD/YDlVC', '12342134', '12342123 lp', '9ae60747dc6b010701d46e8438793a1c6f33e5b613e6e3d6cd231a9aaaf8ae3c', 'profesor', 'activo', '2022-11-03 22:16:28', '2022-12-02 18:18:15');
INSERT INTO `usuarios` VALUES (8, '240160', 'Miguel', 'Machacaa', 'Miguel Machacaa', 'jslocal77@localhost.com', '$2y$10$v9BgE/9gVPy5aMT6LklsMuksTXutiZzmjnjhiJEDSphRmenJUAi4u', '34213412', '1232123 lp', '0926f9614afd8b6ef66f2ffbd214ddd7d66ea9ca6e8c0146fa0f41413fe3ad05', 'profesor', 'activo', '2022-11-05 07:07:23', '2022-12-02 18:18:12');
INSERT INTO `usuarios` VALUES (11, '148825', 'Juanito', 'Peres', 'Juanito Peres', 'jslocal1@localhost.com', '$2y$10$7HvD2y6PUNe9WRuA/e03o.4W/fDye8ZErRurEolnaEx19O8m3nf8i', '12312344', '123123123', 'e59911eb7686e7f3aef95f63296d41c751175aca2fb4b021d4abaccb422f5100', 'alumno', 'activo', '2022-11-09 10:07:32', '2022-12-02 18:18:13');
INSERT INTO `usuarios` VALUES (12, '437851', 'Ramiro', 'Ajata Gonzales', 'Ramiro Ajata Gonzales', 'jslocal16@localhost.com', '$2y$10$ZsdVF2w.F94pGqRZXg6QG.yVhGHntUr7S8mLYv9DBmAhWYpz0U5Hi', '67894565', '12432143 lp', 'a092d4a8b051f93c4d11132d3b27ca923d1ee1a51b86dfbf36fe2ccbff742247', 'alumno', 'activo', '2022-11-09 10:08:27', '2022-12-02 18:18:14');
INSERT INTO `usuarios` VALUES (18, '332880', 'Paola Alejandra', 'Flores Suñagua', 'Paola Alejandra Flores Suñagua', 'paolaflores@gmail.com', '$2y$10$z9Lzpkp.x8O41RBY/4E9p.r9Mf5f7F1nPF6JwcJfaa7uhe052atKe', '68588814', '11544545', '2614b20249cd9660d6d151bac99aff6f5d7babb986ac4ae922b2230df917cee7', 'alumno', 'activo', '2022-12-02 16:27:44', NULL);
INSERT INTO `usuarios` VALUES (20, '393430', 'ariellllll', 'Flores Suñagua', 'ariellllll Flores Suñagua', 'joelhernantancaras@gmail.com', '$2y$10$.F6VJAJIzIoXZ7HVRa9Eb.6sV1rcegUgUpuq/5TPmN65P2hzidbCi', '698034444', '11548448 lp', '69df70d0dadf6dfd1defb7c8240b167dae8099644fd38e4a86e9964a66ba8c90', 'alumno', 'pendiente', '2022-12-02 16:44:17', NULL);
INSERT INTO `usuarios` VALUES (36, '132541', 'Adalberto', 'Flores perez', 'Adalberto Flores perez', 'jslocal01@localhost.com', '$2y$10$VNh8ZR.1YMStMyCCiyrYh.2olpOeJ16KXZ7BZlqfAKGrH9jlYuX8a', '69222222', '1111111 LP', 'e74b11501d291e61f3ad78157139061ea356a05af5e0652b6829b9275d0da5ac', 'root', 'activo', '2022-12-02 17:24:48', '2022-12-02 19:36:34');

-- ----------------------------
-- View structure for alumnos_curso
-- ----------------------------
DROP VIEW IF EXISTS `alumnos_curso`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `alumnos_curso` AS SELECT cursos.nombre, usuarios.nombre_completo, usuarios.ci,usuarios.telefono,usuarios.email
FROM cursos INNER JOIN cursos_alumnos ON cursos.id = cursos_alumnos.id_curso INNER JOIN usuarios ON cursos_alumnos.id_alumno = usuarios.id ;

-- ----------------------------
-- View structure for lista_lecciones
-- ----------------------------
DROP VIEW IF EXISTS `lista_lecciones`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `lista_lecciones` AS SELECT 
    l.titulo,
    u.nombre_completo AS profesor,
    m.nombre AS materia
    FROM lecciones l 
    LEFT JOIN usuarios u ON u.id = l.id_profesor
    LEFT JOIN materias m ON m.id = l.id_materia
    ORDER BY id_materia DESC ;

-- ----------------------------
-- View structure for pa
-- ----------------------------
DROP VIEW IF EXISTS `pa`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `pa` AS select u.nombre_completo,t.ser,t.saber,t.hacer,t.decidir,t.autoevaluacion
from usuarios u 
inner join pt_alumnos t
on u.id = t.id_alumno
inner join cursos_alumnos ca
on t.id_alumno = ca.id_alumno
where ca.id_curso = 1 ;

-- ----------------------------
-- View structure for pb
-- ----------------------------
DROP VIEW IF EXISTS `pb`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `pb` AS select u.nombre_completo,t.ser,t.saber,t.hacer,t.decidir,t.autoevaluacion
from usuarios u 
inner join pt_alumnos t
on u.id = t.id_alumno
inner join cursos_alumnos ca
on t.id_alumno = ca.id_alumno
where ca.id_curso = 3 ;

-- ----------------------------
-- View structure for sb
-- ----------------------------
DROP VIEW IF EXISTS `sb`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `sb` AS select u.nombre_completo,t.ser,t.saber,t.hacer,t.decidir,t.autoevaluacion
from usuarios u 
inner join st_alumnos t
on u.id = t.id_alumno
inner join cursos_alumnos ca
on t.id_alumno = ca.id_alumno
where ca.id_curso = 3 ;

-- ----------------------------
-- View structure for tt
-- ----------------------------
DROP VIEW IF EXISTS `tt`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `tt` AS select u.nombre_completo,t.ser,t.saber,t.hacer,t.decidir,t.autoevaluacion
from usuarios u 
inner join tt_alumnos t
on u.id = t.id_alumno
inner join cursos_alumnos ca
on t.id_alumno = ca.id_alumno
where ca.id_curso = 1 ;

-- ----------------------------
-- View structure for view_lec
-- ----------------------------
DROP VIEW IF EXISTS `view_lec`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `view_lec` AS SELECT 
    l.titulo,
    u.nombre_completo AS profesor,
    m.nombre AS materia
    FROM lecciones l 
    LEFT JOIN usuarios u ON u.id = l.id_profesor
    LEFT JOIN materias m ON m.id = l.id_materia
    ORDER BY id_materia DESC ;

-- ----------------------------
-- Triggers structure for table cursos
-- ----------------------------
DROP TRIGGER IF EXISTS `eliminacion_cursos`;
delimiter ;;
CREATE TRIGGER `eliminacion_cursos` AFTER DELETE ON `cursos` FOR EACH ROW INSERT INTO cursos_eliminados (id,numero,nombre,descripcion, horario, creado,fecha_eliminacion) VALUES(OLD.id,OLD.numero,OLD.nombre, OLD.descripcion, OLD.horario, OLD.creado, NOW())
;;
delimiter ;

SET FOREIGN_KEY_CHECKS = 1;
