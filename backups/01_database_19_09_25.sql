-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- ------------------------------------------------------
-- Server version	8.0.30
--
-- Schema unificado: 01_database_19_09_25.sql + 05_add_ultimaAnalise_to_prova.sql
-- Os ALTER TABLE originais foram incorporados diretamente nos respectivos CREATE TABLE.
-- Os INSERTs foram movidos para 01_database_19_09_25_inserts.sql

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  KEY `model_type` (`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `createdAt` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `createdAt` timestamp NULL DEFAULT NULL,
  `updatedAt` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `createdAt` timestamp NULL DEFAULT NULL,
  `updatedAt` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_fk` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_fk` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(125) COLLATE utf8mb4_unicode_ci NOT NULL,
  `createdAt` timestamp NULL DEFAULT NULL,
  `updatedAt` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `createdAt` timestamp NULL DEFAULT NULL,
  `updatedAt` timestamp NULL DEFAULT NULL,
  `cpf` bigint DEFAULT NULL,
  `dataNascimento` date DEFAULT NULL,
  `status` decimal(1,0) DEFAULT '1',
  `lastIpAddress` varchar(46) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefone` bigint DEFAULT NULL,
  `fotoPerfil` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deletedAt` timestamp NULL DEFAULT NULL,

  CONSTRAINT users_PK PRIMARY KEY (id),

  UNIQUE KEY `users_email_uk` (`email`),
  UNIQUE KEY `users_cpf_uk` (`cpf`)
) ENGINE=InnoDB AUTO_INCREMENT=136 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `AREA_CONHECIMENTO`
--

DROP TABLE IF EXISTS `AREA_CONHECIMENTO`;
CREATE TABLE AREA_CONHECIMENTO (
    idArea INT AUTO_INCREMENT,
    sigla VARCHAR(10) NOT NULL,
    nome VARCHAR(50) NOT NULL,

    CONSTRAINT AREA_CONHECIMENTO_PK PRIMARY KEY (idArea),

    CONSTRAINT AREA_CONHECIMENTO_SIGLA_UQ UNIQUE (sigla)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `PROVA`
--

DROP TABLE IF EXISTS `PROVA`;
CREATE TABLE PROVA (
    idProva INT AUTO_INCREMENT,
    titulo VARCHAR(100) NOT NULL,
    anoAplicacao SMALLINT NOT NULL,
    serie ENUM('1', '2', '3') NOT NULL,
    periodo ENUM('matutino', 'vespertino') NOT NULL,
    bimestre ENUM('1B', '2B') NOT NULL,
    tempoMaximo INT,
    salvarTempoResposta TINYINT,
    createdBy INT,
    ultimaAnalise LONGTEXT NULL DEFAULT NULL,

    CONSTRAINT PROVA_PK PRIMARY KEY (idProva),

    -- A prova é identificada por estes campos mais as turmas (PROVA_TURMA)
    KEY PROVA_IDENTIFICACAO_IDX (anoAplicacao, serie, periodo, bimestre),

    CONSTRAINT PROVA_users_FK
        FOREIGN KEY (createdBy)
        REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `PROVA_TURMA`
--

DROP TABLE IF EXISTS `PROVA_TURMA`;
CREATE TABLE PROVA_TURMA (
    idProva INT NOT NULL,
    letra   CHAR(1) NOT NULL,

    CONSTRAINT PROVA_TURMA_PK PRIMARY KEY (idProva, letra),

    CONSTRAINT PROVA_TURMA_PROVA_FK
        FOREIGN KEY (idProva) REFERENCES PROVA(idProva)
        ON DELETE CASCADE ON UPDATE CASCADE,

    -- ASCII evita a comparação sem distinção de maiúsculas da collation: só passam 'A' (65) a 'X' (88)
    CONSTRAINT PROVA_TURMA_LETRA_CK CHECK (ASCII(letra) BETWEEN 65 AND 88)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `QUESTAO`
--

DROP TABLE IF EXISTS `QUESTAO`;
CREATE TABLE QUESTAO (
    idQuestao INT AUTO_INCREMENT,
    descricao TEXT NOT NULL,
    observacao TEXT NOT NULL,
    dificuldade ENUM('FACIL', 'MEDIA', 'DIFICIL', 'MUITO_DIFICIL'),
    idArea INT NOT NULL,

    CONSTRAINT QUESTAO_PK PRIMARY KEY (idQuestao),

    CONSTRAINT QUESTAO_AREA_FK
        FOREIGN KEY (idArea)
        REFERENCES AREA_CONHECIMENTO(idArea)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `ALTERNATIVA`
--

DROP TABLE IF EXISTS `ALTERNATIVA`;
CREATE TABLE ALTERNATIVA (
    idAlternativa INT AUTO_INCREMENT,
    descricao TEXT NOT NULL,
    idQuestao INT NOT NULL,
    alternativaCorreta BOOLEAN NOT NULL DEFAULT FALSE,

    CONSTRAINT ALTERNATIVA_PK PRIMARY KEY (idAlternativa),

    CONSTRAINT ALTERNATIVA_QUESTAO_FK
        FOREIGN KEY (idQuestao)
        REFERENCES QUESTAO(idQuestao)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `contem`
--

DROP TABLE IF EXISTS `contem`;
CREATE TABLE contem (
    idProva INT NOT NULL,
    idQuestao INT NOT NULL,

    CONSTRAINT contem_PK PRIMARY KEY (idProva, idQuestao),

    CONSTRAINT contem_PROVA_FK
        FOREIGN KEY (idProva)
        REFERENCES PROVA(idProva)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT contem_QUESTAO_FK
        FOREIGN KEY (idQuestao)
        REFERENCES QUESTAO(idQuestao)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `APLICACAO_PROVA`
--

DROP TABLE IF EXISTS `APLICACAO_PROVA`;
CREATE TABLE APLICACAO_PROVA (
    idAplicacao    INT AUTO_INCREMENT,
    idProva        INT NOT NULL,
    idArea         INT NOT NULL,
    dataHoraInicio DATETIME NOT NULL,
    dataHoraFim    DATETIME NOT NULL,

    CONSTRAINT APLICACAO_PROVA_PK PRIMARY KEY (idAplicacao),

    CONSTRAINT APLICACAO_PROVA_PROVA_FK
        FOREIGN KEY (idProva) REFERENCES PROVA(idProva)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT APLICACAO_PROVA_AREA_FK
        FOREIGN KEY (idArea) REFERENCES AREA_CONHECIMENTO(idArea)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    CONSTRAINT APLICACAO_PROVA_AREA_UQ UNIQUE (idProva, idArea)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `RESPOSTA`
--

DROP TABLE IF EXISTS `RESPOSTA`;
CREATE TABLE RESPOSTA (
    idResposta INT AUTO_INCREMENT,
    cpf BIGINT NOT NULL,
    idQuestao INT NOT NULL,
    idAplicacao INT NOT NULL,
    resposta INT,
    dataHoraResposta DATETIME,

    CONSTRAINT RESPOSTA_PK PRIMARY KEY (idResposta),

    CONSTRAINT RESPOSTA_UQ UNIQUE (cpf, idQuestao, idAplicacao),

    CONSTRAINT RESPOSTA_users_FK
        FOREIGN KEY (cpf)
        REFERENCES users(cpf)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT RESPOSTA_QUESTAO_FK
        FOREIGN KEY (idQuestao)
        REFERENCES QUESTAO(idQuestao)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT RESPOSTA_APLICACAO_FK
        FOREIGN KEY (idAplicacao)
        REFERENCES APLICACAO_PROVA(idAplicacao)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT RESPOSTA_ALTERNATIVA_FK
        FOREIGN KEY (resposta)
        REFERENCES ALTERNATIVA(idAlternativa)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `realiza_prova`
--

DROP TABLE IF EXISTS `realiza_prova`;
CREATE TABLE realiza_prova (
    cpf BIGINT,
    idAplicacao INT NOT NULL,
    dataHoraInicio DATETIME,
    dataHoraFim DATETIME,
    finalizada BOOLEAN DEFAULT FALSE,
    pontuacao INT NULL,

    CONSTRAINT realiza_prova_PK PRIMARY KEY (cpf, idAplicacao),

    CONSTRAINT realiza_prova_users_FK
        FOREIGN KEY (cpf)
        REFERENCES users(cpf)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT realiza_prova_APLICACAO_FK
        FOREIGN KEY (idAplicacao)
        REFERENCES APLICACAO_PROVA(idAplicacao)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


CREATE TABLE `processamentos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `idProva` INT NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'pendente',
  `erro` TEXT NULL,
  `iniciado_em` TIMESTAMP NULL DEFAULT NULL,
  `concluido_em` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `processamentos_status_index` (`status`),
  KEY `processamentos_idprova_status_index` (`idProva`, `status`),
  CONSTRAINT `processamentos_idprova_foreign`
    FOREIGN KEY (`idProva`) REFERENCES `PROVA` (`idProva`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
