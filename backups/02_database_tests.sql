CREATE TABLE lake_source (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
);


CREATE TABLE respostas_lake (
    id INT AUTO_INCREMENT PRIMARY KEY,
    source_id INT NOT NULL,
    contest_id INT NULL DEFAULT 0,
    respondida_em DATETIME NOT NULL,
    item_id INT NOT NULL,
    resposta_usuario VARCHAR(255),
    user_id INT NOT NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_item_id (item_id),
    CONSTRAINT lake_source_respostas_fk FOREIGN KEY (source_id) REFERENCES lake_source(id)
);

-- Queries uteis para esta tabela
-- SELECT DISTINCT(item_id), COUNT(item_id) AS total FROM respostas_lake GROUP BY item_id ORDER BY  total DESC
-- DELETE FROM respostas_lake WHERE item_id NOT IN (5740,5239,1626,6501,1316,1536,3935,4317,6525,1917);
