CREATE TABLE respostas_lake (
    id INT NOT NULL AUTO_INCREMENT,
    sourceId INT NOT NULL,
    contestId INT NULL,
    respondidaEm DATETIME NOT NULL,
    itemId INT NOT NULL,
    respostaUsuario VARCHAR(255),
    userId INT NOT NULL,

    CONSTRAINT respostas_lake_PK PRIMARY KEY (id),

    INDEX idx_respostas_lake_user_contest (sourceId, contestId)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE respostas_lake
    ADD COLUMN tipoProva ENUM('CN', 'COD', 'HUM', 'MAT', 'GERAL') NULL,
    ADD COLUMN dataHoraFim DATETIME NULL;

-- Cobre o padrao "ultima resposta por (userId, itemId) dentro de um contestId"
-- usado por select_user_questions no detection-service (evita full table scan)
ALTER TABLE respostas_lake
    ADD INDEX idx_respostas_lake_contest_user_item_id (contestId, userId, itemId, id);

-- Queries uteis para esta tabela
-- SELECT DISTINCT(itemId), COUNT(itemId) AS total FROM respostas_lake GROUP BY itemId ORDER BY  total DESC
-- DELETE FROM respostas_lake WHERE itemId NOT IN (5740,5239,1626,6501,1316,1536,3935,4317,6525,1917);
