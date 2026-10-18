CREATE TABLE `migration` (
  `periodo` enum('matutino','vespertino') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semestre` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `turma_ano` int NOT NULL,
  `areaConhecimento` enum('CN','COD','HUM','MAT') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int NOT NULL,
  `resposta` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `questao` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `grupo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,   -- letras do arquivo (ex: ABCD, EFGH, D)
  `cluster` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL  -- grupo COD do aluno (preenchido por build_clusters())
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Movido de 01_database_19_09_25.sql (estava alterando `migration` fora do arquivo onde ela é criada)
ALTER TABLE migration ADD COLUMN pontuacao INT NULL;

CREATE INDEX idx_migration_join
    ON migration (user_id, periodo, semestre, turma_ano, areaConhecimento);


-- Bloco de importação legado (pré-APLICACAO_PROVA): hardcoded para periodo='matutino'/turma_ano=1,
/*
INSERT INTO PROVA (titulo, tempoMaximo, dataHoraAplicacao, dataHoraInicio, dataHoraFim, salvarTempoResposta, createdBy)
VALUES
  ('1 ano - Matutino',   90, '2024-01-01', '2024-01-01 07:00:00', '2024-01-01 23:59:59', 0, (SELECT id FROM users WHERE email = 'admin@admin.com')),
  ('1 ano - Vespertino', 90, '2024-01-01', '2024-01-01 07:00:00', '2024-01-01 23:59:59', 0, (SELECT id FROM users WHERE email = 'admin@admin.com')),
  ('2 ano - Matutino',   90, '2024-01-01', '2024-01-01 07:00:00', '2024-01-01 23:59:59', 0, (SELECT id FROM users WHERE email = 'admin@admin.com')),
  ('2 ano - Vespertino', 90, '2024-01-01', '2024-01-01 07:00:00', '2024-01-01 23:59:59', 0, (SELECT id FROM users WHERE email = 'admin@admin.com')),
  ('3 ano - Matutino',   90, '2024-01-01', '2024-01-01 07:00:00', '2024-01-01 23:59:59', 0, (SELECT id FROM users WHERE email = 'admin@admin.com')),
  ('3 ano - Vespertino', 90, '2024-01-01', '2024-01-01 07:00:00', '2024-01-01 23:59:59', 0, (SELECT id FROM users WHERE email = 'admin@admin.com'));


INSERT INTO QUESTAO (descricao)
SELECT DISTINCT
    m.questao
FROM migration m
WHERE m.periodo = 'matutino'
AND m.turma_ano = 1;

INSERT INTO ALTERNATIVA (idQuestao, descricao)
SELECT DISTINCT
    q.idQuestao,
    m.resposta
FROM migration m
JOIN QUESTAO q ON q.descricao = m.questao
WHERE m.periodo = 'matutino'
AND m.turma_ano = 1


INSERT INTO contem (idProva, idQuestao)
SELECT DISTINCT
    p.idProva,
    q.idQuestao
FROM migration m
JOIN QUESTAO q ON q.descricao = m.questao
JOIN PROVA p   ON p.titulo = '1 ano - Matutino'
WHERE m.periodo = 'matutino'
AND m.turma_ano = 1;


-- INSERT IGNORE INTO RESPOSTA (cpf, idQuestao, idProva, resposta, dataHoraResposta)
SELECT
    u.cpf,
    q.idQuestao,
    p.idProva,
    a.idAlternativa,
    NULL
FROM migration m
JOIN users u       ON u.id         = m.user_id
JOIN QUESTAO q     ON q.descricao  = m.questao
JOIN PROVA p       ON p.titulo     = '1 ano - Matutino'
JOIN ALTERNATIVA a ON a.idQuestao  = q.idQuestao
                   AND a.descricao = m.resposta
WHERE m.periodo   = 'matutino'
AND   m.turma_ano = 1;
*/

