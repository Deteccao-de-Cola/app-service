CREATE TABLE lake_source (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    createdAt DATETIME NOT NULL,
    updatedAt DATETIME NOT NULL,
    
    CONSTRAINT lake_source_PK PRIMARY KEY (id),
    
    UNIQUE KEY lake_source_name_UK (name)
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE respostas_lake (
    id INT NOT NULL AUTO_INCREMENT,
    sourceId INT NOT NULL,
    contestId INT NULL,
    respondidaEm DATETIME NOT NULL,
    itemId INT NOT NULL,
    respostaUsuario VARCHAR(255),
    userId INT NOT NULL,
    
    CONSTRAINT respostas_lake_PK PRIMARY KEY (id),
    
    INDEX idx_respostas_lake_user_contest (sourceId, contestId),
    
    CONSTRAINT respostas_lake_lake_source_FK 
        FOREIGN KEY (sourceId) 
        REFERENCES lake_source(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
        
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Queries uteis para esta tabela
-- SELECT DISTINCT(itemId), COUNT(itemId) AS total FROM respostas_lake GROUP BY itemId ORDER BY  total DESC
-- DELETE FROM respostas_lake WHERE itemId NOT IN (5740,5239,1626,6501,1316,1536,3935,4317,6525,1917);
