-- Dados (INSERTs) extraídos de 01_database_19_09_25.sql
-- Executar após 01_database_19_09_25.sql (schema)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

--
-- Dumping data for table `AREA_CONHECIMENTO`
--

INSERT INTO `AREA_CONHECIMENTO` (`idArea`, `sigla`, `nome`) VALUES
(1, 'CN', 'Ciências da Natureza'),
(2, 'COD', 'Codificação'),
(3, 'HUM', 'Humanas'),
(4, 'MAT', 'Matemática'),
(5, 'GERAL', 'Geral');

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_reset_tokens_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2023_03_16_205115_create_sessions_table',1),(6,'2023_04_05_180640_create_permission_tables',2),(7,'2023_05_22_171113_create_ALUNO_table',0),(8,'2023_05_22_171113_create_AREA_table',0),(9,'2023_05_22_171113_create_ASSUNTO_table',0),(10,'2023_05_22_171113_create_BANCA_table',0),(11,'2023_05_22_171113_create_CONCURSO_table',0),(12,'2023_05_22_171113_create_CONTABANCARIA_table',0),(13,'2023_05_22_171113_create_CORRECAO_table',0),(14,'2023_05_22_171113_create_CURSO_table',0),(15,'2023_05_22_171113_create_DISCIPLINA_table',0),(16,'2023_05_22_171113_create_FATURA_compra_table',0),(17,'2023_05_22_171113_create_MODULO_table',0),(18,'2023_05_22_171113_create_ORGAO_table',0),(19,'2023_05_22_171113_create_PDF_table',0),(20,'2023_05_22_171113_create_PEDIDOREEMBOLSO_table',0),(21,'2023_05_22_171113_create_POSICAO_table',0),(22,'2023_05_22_171113_create_PROFESSOR_table',0),(23,'2023_05_22_171113_create_PROVA_table',0),(24,'2023_05_22_171113_create_QUESTAO_table',0),(25,'2023_05_22_171113_create_RESUMO_table',0),(26,'2023_05_22_171113_create_VIDEO_table',0),(27,'2023_05_22_171113_create_abrange_table',0),(28,'2023_05_22_171113_create_acrescenta_table',0),(29,'2023_05_22_171113_create_agrega_table',0),(30,'2023_05_22_171113_create_agrupa_table',0),(31,'2023_05_22_171113_create_alternativa_table',0),(32,'2023_05_22_171113_create_categoriza_table',0),(33,'2023_05_22_171113_create_detalhada_table',0),(34,'2023_05_22_171113_create_emprega_table',0),(35,'2023_05_22_171113_create_endereco_table',0),(36,'2023_05_22_171113_create_engloba_table',0),(37,'2023_05_22_171113_create_escreve_table',0),(38,'2023_05_22_171113_create_especificada_table',0),(39,'2023_05_22_171113_create_explicada_table',0),(40,'2023_05_22_171113_create_failed_jobs_table',0),(41,'2023_05_22_171113_create_foca_table',0),(42,'2023_05_22_171113_create_focada_table',0),(43,'2023_05_22_171113_create_incorpora_table',0),(44,'2023_05_22_171113_create_integra_table',0),(45,'2023_05_22_171113_create_model_has_permissions_table',0),(46,'2023_05_22_171113_create_model_has_roles_table',0),(47,'2023_05_22_171113_create_organizada_table',0),(48,'2023_05_22_171113_create_password_reset_tokens_table',0),(49,'2023_05_22_171113_create_permissions_table',0),(50,'2023_05_22_171113_create_personal_access_tokens_table',0),(51,'2023_05_22_171113_create_qualificada_table',0),(52,'2023_05_22_171113_create_realiza_table',0),(53,'2023_05_22_171113_create_resposta_table',0),(54,'2023_05_22_171113_create_role_has_permissions_table',0),(55,'2023_05_22_171113_create_roles_table',0),(56,'2023_05_22_171113_create_rotulada_table',0),(57,'2023_05_22_171113_create_sessions_table',0),(58,'2023_05_22_171113_create_telefone_table',0),(59,'2023_05_22_171113_create_users_table',0),(60,'2023_05_22_171113_create_utiliza_table',0),(61,'2023_05_22_171116_add_foreign_keys_to_ALUNO_table',0),(62,'2023_05_22_171116_add_foreign_keys_to_ASSUNTO_table',0),(63,'2023_05_22_171116_add_foreign_keys_to_CONCURSO_table',0),(64,'2023_05_22_171116_add_foreign_keys_to_CONTABANCARIA_table',0),(65,'2023_05_22_171116_add_foreign_keys_to_CORRECAO_table',0),(66,'2023_05_22_171116_add_foreign_keys_to_CURSO_table',0),(67,'2023_05_22_171116_add_foreign_keys_to_FATURA_compra_table',0),(68,'2023_05_22_171116_add_foreign_keys_to_MODULO_table',0),(69,'2023_05_22_171116_add_foreign_keys_to_PEDIDOREEMBOLSO_table',0),(70,'2023_05_22_171116_add_foreign_keys_to_PROFESSOR_table',0),(71,'2023_05_22_171116_add_foreign_keys_to_QUESTAO_table',0),(72,'2023_05_22_171116_add_foreign_keys_to_abrange_table',0),(73,'2023_05_22_171116_add_foreign_keys_to_acrescenta_table',0),(74,'2023_05_22_171116_add_foreign_keys_to_agrega_table',0),(75,'2023_05_22_171116_add_foreign_keys_to_agrupa_table',0),(76,'2023_05_22_171116_add_foreign_keys_to_alternativa_table',0),(77,'2023_05_22_171116_add_foreign_keys_to_categoriza_table',0),(78,'2023_05_22_171116_add_foreign_keys_to_detalhada_table',0),(79,'2023_05_22_171116_add_foreign_keys_to_emprega_table',0),(80,'2023_05_22_171116_add_foreign_keys_to_endereco_table',0),(81,'2023_05_22_171116_add_foreign_keys_to_engloba_table',0),(82,'2023_05_22_171116_add_foreign_keys_to_escreve_table',0),(83,'2023_05_22_171116_add_foreign_keys_to_especificada_table',0),(84,'2023_05_22_171116_add_foreign_keys_to_explicada_table',0),(85,'2023_05_22_171116_add_foreign_keys_to_foca_table',0),(86,'2023_05_22_171116_add_foreign_keys_to_focada_table',0),(87,'2023_05_22_171116_add_foreign_keys_to_incorpora_table',0),(88,'2023_05_22_171116_add_foreign_keys_to_integra_table',0),(89,'2023_05_22_171116_add_foreign_keys_to_model_has_permissions_table',0),(90,'2023_05_22_171116_add_foreign_keys_to_model_has_roles_table',0),(91,'2023_05_22_171116_add_foreign_keys_to_organizada_table',0),(92,'2023_05_22_171116_add_foreign_keys_to_qualificada_table',0),(93,'2023_05_22_171116_add_foreign_keys_to_realiza_table',0),(94,'2023_05_22_171116_add_foreign_keys_to_resposta_table',0),(95,'2023_05_22_171116_add_foreign_keys_to_role_has_permissions_table',0),(96,'2023_05_22_171116_add_foreign_keys_to_rotulada_table',0),(97,'2023_05_22_171116_add_foreign_keys_to_telefone_table',0),(98,'2023_05_22_171116_add_foreign_keys_to_utiliza_table',0);

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` VALUES (53,'App\\Models\\User',1),(53,'App\\Models\\User',121),(55,'App\\Models\\User',117),(55,'App\\Models\\User',118),(55,'App\\Models\\User',119),(55,'App\\Models\\User',120),(55,'App\\Models\\User',122),(55,'App\\Models\\User',124),(55,'App\\Models\\User',125),(55,'App\\Models\\User',126),(55,'App\\Models\\User',127),(55,'App\\Models\\User',128),(55,'App\\Models\\User',129),(55,'App\\Models\\User',130),(55,'App\\Models\\User',131),(55,'App\\Models\\User',132),(55,'App\\Models\\User',133),(55,'App\\Models\\User',134),(55,'App\\Models\\User',135),(56,'App\\Models\\User',2),(56,'App\\Models\\User',122),(56,'App\\Models\\User',123);

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` VALUES ('admin@gmail.com','$2y$10$ONEJHxn.liOO7rLG11TkaOJeRnE6v8OmPg3JpiNCiVWfaEjqgU39a','2023-12-27 18:09:48'),('aluno6@gmail.com','$2y$10$sGKFaUS9DI4a.VxsdzFbDOurxY62mMeHgZkmBOuGSRLDqOraX7LH2','2023-12-23 19:03:14'),('staff@gmail.com','$2y$10$wu4ni2AHsaZ5FxdYCC.93ux6m2ENwjiZPZrB1554UMwMzkoDys56O','2023-12-23 19:15:41');

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `createdAt`, `updatedAt`) VALUES
(118,	'create role',	'web',	'2023-07-22 01:14:31',	'2023-07-22 01:14:31'),
(119,	'update role',	'web',	'2023-07-22 01:14:45',	'2023-07-22 01:14:45'),
(120,	'delete role',	'web',	'2023-07-22 01:14:52',	'2023-07-22 01:14:52'),
(121,	'read role',	'web',	'2023-07-22 04:14:44',	'2023-07-22 04:14:44'),
(122,	'create permission',	'web',	'2023-07-22 04:33:56',	'2023-07-22 04:33:56'),
(123,	'update permission',	'web',	'2023-07-22 04:34:05',	'2023-07-22 04:34:05'),
(124,	'delete permission',	'web',	'2023-07-22 04:34:16',	'2023-07-22 04:34:16'),
(125,	'read permission',	'web',	'2023-07-22 04:34:26',	'2023-07-22 04:34:26'),
(150,	'create usuario',	'web',	'2023-07-22 05:30:48',	'2023-07-22 05:30:48'),
(151,	'update usuario',	'web',	'2023-07-22 05:30:57',	'2025-03-13 10:03:04'),
(152,	'delete usuario',	'web',	'2023-07-22 05:31:08',	'2023-07-22 05:31:08'),
(153,	'read usuario',	'web',	'2023-07-22 05:31:14',	'2023-07-22 05:31:14'),
(168,	'read users/search',	'web',	'2025-05-06 08:41:33',	'2025-05-06 08:41:33'),
(169,	'read questao',	'web',	'2025-11-16 22:35:03',	'2025-11-16 22:35:03'),
(170,	'create questao',	'web',	'2025-11-16 22:35:13',	'2025-11-16 22:35:13'),
(171,	'delete questao',	'web',	'2025-11-16 22:35:22',	'2025-11-16 22:35:22'),
(172,	'create prova',	'web',	'2025-11-16 22:35:31',	'2025-11-16 22:35:31'),
(173,	'update prova',	'web',	'2025-11-16 22:35:38',	'2025-11-16 22:35:38'),
(174,	'read prova',	'web',	'2025-11-16 22:35:44',	'2025-11-16 22:35:44'),
(175,	'delete prova',	'web',	'2025-11-16 22:35:50',	'2025-11-16 22:35:50'),
(176,	'update questao',	'web',	'2025-11-17 00:42:56',	'2025-11-17 00:42:56'),
(177,	'read alternativa',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(178,	'create alternativa',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(179,	'update alternativa',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(180,	'delete alternativa',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(181,	'read questao student',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(182,	'answer questao',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(183,	'participate prova',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(184,	'view prova results',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(185,	'redo prova',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(186,	'read prova student',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05'),
(187,	'manage prova questions',	'web',	'2025-11-21 00:56:05',	'2025-11-21 00:56:05');

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(118,	53),
(119,	53),
(120,	53),
(121,	53),
(122,	53),
(123,	53),
(124,	53),
(125,	53),
(150,	53),
(151,	53),
(152,	53),
(153,	53),
(168,	53),
(169,	53),
(170,	53),
(171,	53),
(172,	53),
(173,	53),
(174,	53),
(175,	53),
(176,	53),
(177,	53),
(178,	53),
(179,	53),
(180,	53),
(181,	53),
(182,	53),
(183,	53),
(184,	53),
(185,	53),
(186,	53),
(187,	53),
(174,	55),
(181,	55),
(182,	55),
(183,	55),
(184,	55),
(185,	55),
(153,	56),
(169,	56),
(170,	56),
(172,	56),
(173,	56),
(174,	56),
(176,	56),
(177,	56),
(178,	56),
(179,	56),
(186,	56),
(187,	56);

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` VALUES (53,'admin','web','2023-07-16 09:24:47','2023-07-16 09:24:47'),(55,'client','web','2023-07-16 09:25:14','2025-04-18 21:14:33'),(56,'staff','web','2023-07-16 09:35:16','2023-07-16 09:35:16');

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `createdAt`, `updatedAt`, `cpf`, `dataNascimento`, `status`, `lastIpAddress`)
VALUES (121, 'admin', 'admin@gmail.com', '2023-12-27 19:22:54', '$2y$10$mTJIu/OyDFmetoBwWTswsulvWNpFkx8YiDdlZhEw/Vc/EzKUZV7ty', '2023-09-26 21:00:16', '2025-05-17 05:54:53', 03107625108, NULL, '1', NULL);

SET FOREIGN_KEY_CHECKS=1;
