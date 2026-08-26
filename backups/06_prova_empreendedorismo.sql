-- ============================================================
-- 06_prova_empreendedorismo.sql
-- Setup para teste de uso da plataforma - TCC
-- Prova de Empreendedorismo com 10 questões de múltipla escolha
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'users'
      AND COLUMN_NAME  = 'cpf_fake'
);
SET @sql = IF(@col_exists = 0,
    'ALTER TABLE users ADD COLUMN `cpf_fake` TINYINT(1) NOT NULL DEFAULT 0',
    'SELECT ''coluna cpf_fake já existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS `survey_responses` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cpf`         BIGINT       NOT NULL,
    `idAplicacao` INT          NOT NULL,
    `respostas`   JSON         NOT NULL,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `survey_cpf_idx` (`cpf`),
    KEY `survey_aplicacao_idx` (`idAplicacao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE FROM contem      WHERE idQuestao BETWEEN 9001 AND 9010;
DELETE FROM RESPOSTA    WHERE idQuestao BETWEEN 9001 AND 9010;
DELETE FROM ALTERNATIVA WHERE idQuestao BETWEEN 9001 AND 9010;
DELETE FROM QUESTAO     WHERE idQuestao BETWEEN 9001 AND 9010;


INSERT INTO QUESTAO (idQuestao, nome, descricao, dificuldade, idArea) VALUES

-- 5 FÁCEIS
(9001,
 'O que é empreendedorismo?',
 'Assinale a alternativa que melhor define empreendedorismo.',
 'FACIL', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

(9002,
 'O que é um plano de negócios?',
 'Assinale a alternativa que melhor descreve um plano de negócios.',
 'FACIL', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

(9003,
 'O que significa a sigla MVP no contexto do empreendedorismo?',
 'Escolha a alternativa correta sobre o significado de MVP.',
 'FACIL', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

(9004,
 'O que é uma startup?',
 'Assinale a alternativa que melhor define uma startup.',
 'FACIL', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

(9005,
 'O que é pesquisa de mercado?',
 'Escolha a alternativa que melhor descreve pesquisa de mercado.',
 'FACIL', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

-- 3 MÉDIAS
(9006,
 'O que é fluxo de caixa (cash flow) em uma empresa?',
 'Assinale a alternativa que melhor define fluxo de caixa.',
 'MEDIA', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

(9007,
 'O que representa a análise SWOT?',
 'Escolha a alternativa correta sobre a análise SWOT.',
 'MEDIA', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

(9008,
 'O que significa o ponto de equilíbrio (break-even) de um negócio?',
 'Assinale a alternativa correta sobre ponto de equilíbrio.',
 'MEDIA', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

-- 2 DIFÍCEIS
(9009,
 'O que é capital de risco (venture capital)?',
 'Assinale a alternativa que melhor define capital de risco.',
 'DIFICIL', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL')),

(9010,
 'Qual a principal diferença entre custos fixos e custos variáveis?',
 'Escolha a alternativa que descreve corretamente a diferença entre custos fixos e variáveis.',
 'DIFICIL', (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL'));

-- ------------------------------------------------------------
-- 4. Alternativas (5 por questão, IDs 9001-9050)
--    alternativaCorreta = 1 para a opção certa
-- ------------------------------------------------------------
DELETE FROM ALTERNATIVA WHERE idAlternativa BETWEEN 9001 AND 9050;

INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao, alternativaCorreta) VALUES


(9001, 'O processo de criar e gerir um negócio assumindo riscos para obter lucro',         9001, 1),
(9002, 'A prática de investir em ações na bolsa de valores',                               9001, 0),
(9003, 'O estudo exclusivo de técnicas de marketing empresarial',                          9001, 0),
(9004, 'A administração de empresas públicas já consolidadas',                             9001, 0),
(9005, 'O processo de contratar funcionários para uma grande corporação',                  9001, 0),

(9006, 'Um documento que descreve os objetivos, estratégias e projeções de uma empresa',   9002, 1),
(9007, 'Um relatório de vendas gerado mensalmente pela equipe comercial',                  9002, 0),
(9008, 'Uma lista dos produtos disponíveis para venda no estoque',                         9002, 0),
(9009, 'Um contrato de sociedade entre os sócios fundadores da empresa',                   9002, 0),
(9010, 'Um formulário de abertura de empresa na Junta Comercial',                          9002, 0),

(9011, 'Produto Mínimo Viável (Minimum Viable Product)',                                   9003, 1),
(9012, 'Maior Valor Possível de um produto no mercado',                                    9003, 0),
(9013, 'Mercado de Vendas Potencial para novos produtos',                                  9003, 0),
(9014, 'Modelo de Vendas Prioritárias adotado pelas startups',                             9003, 0),
(9015, 'Máximo de Valor Percebido pelo consumidor final',                                  9003, 0),

(9016, 'Uma empresa jovem com modelo de negócio escalável e alto potencial de crescimento', 9004, 1),
(9017, 'Uma empresa tradicional de médio porte no setor industrial',                       9004, 0),
(9018, 'Uma filial de uma grande corporação multinacional',                                 9004, 0),
(9019, 'Um tipo específico de loja de varejo online',                                      9004, 0),
(9020, 'Uma organização sem fins lucrativos voltada à inovação social',                    9004, 0),


(9021, 'O processo de coletar informações sobre clientes, concorrentes e ambiente de negócios', 9005, 1),
(9022, 'A análise do desempenho de ações no mercado financeiro',                           9005, 0),
(9023, 'O estudo aprofundado de técnicas de publicidade e propaganda',                     9005, 0),
(9024, 'A pesquisa de satisfação aplicada exclusivamente aos funcionários',                 9005, 0),
(9025, 'A busca por fornecedores de matéria-prima com menor custo',                        9005, 0),

(9026, 'O registro de todas as entradas e saídas de dinheiro em um determinado período',   9006, 1),
(9027, 'A quantidade total de produtos disponíveis em estoque',                             9006, 0),
(9028, 'O lucro líquido obtido pela empresa ao final do exercício anual',                  9006, 0),
(9029, 'O número de transações comerciais realizadas por mês',                             9006, 0),
(9030, 'O saldo disponível apenas nas contas bancárias da empresa',                        9006, 0),

(9031, 'Análise de Forças, Fraquezas, Oportunidades e Ameaças do negócio',                9007, 1),
(9032, 'Sistemas, Workflows, Operações e Tecnologia da empresa',                           9007, 0),
(9033, 'Serviços, Web, Objetivos e Testes realizados pelo time',                           9007, 0),
(9034, 'Salários, Workload, Organização e Talentos do capital humano',                     9007, 0),
(9035, 'Soluções, Websites, Objetivos e Tendências do mercado digital',                    9007, 0),

(9036, 'O ponto em que as receitas cobrem exatamente todos os custos, sem lucro nem prejuízo', 9008, 1),
(9037, 'O momento em que a empresa registra o maior lucro do exercício',                   9008, 0),
(9038, 'O equilíbrio entre o número de gestores e funcionários operacionais',              9008, 0),
(9039, 'O ponto em que o negócio conquista 50% de participação no mercado',                9008, 0),
(9040, 'O momento em que os sócios dividem os lucros de forma igualitária',                9008, 0),

(9041, 'Investimento feito por fundos especializados em empresas de alto potencial e risco', 9009, 1),
(9042, 'Reserva financeira mantida em caixa para emergências da empresa',                  9009, 0),
(9043, 'Empréstimos bancários tradicionais concedidos a pequenas empresas',                9009, 0),
(9044, 'Capital obtido por meio da emissão de debêntures no mercado de capitais',         9009, 0),
(9045, 'Financiamento governamental exclusivo para startups de base tecnológica',           9009, 0),

(9046, 'Custos fixos não variam com o volume produzido; variáveis aumentam com a produção', 9010, 1),
(9047, 'Custos fixos são sempre maiores que os variáveis em qualquer empresa',             9010, 0),
(9048, 'Custos variáveis são sempre mais previsíveis do que os custos fixos',              9010, 0),
(9049, 'Custos fixos incluem matéria-prima; variáveis incluem aluguel e folha salarial',   9010, 0),
(9050, 'Não há diferença prática entre eles; ambos são registrados da mesma forma',        9010, 0);


DELETE FROM contem         WHERE idProva = 9001;
DELETE FROM APLICACAO_PROVA WHERE idProva = 9001;
DELETE FROM PROVA           WHERE idProva = 9001;

INSERT INTO PROVA (idProva, titulo, tempoMaximo, salvarTempoResposta, createdBy) VALUES
(9001, 'Prova de Empreendedorismo - TCC', NULL, 0,
 (SELECT id FROM users ORDER BY id LIMIT 1));


INSERT INTO contem (idProva, idQuestao) VALUES
(9001, 9001),
(9001, 9002),
(9001, 9003),
(9001, 9004),
(9001, 9005),
(9001, 9006),
(9001, 9007),
(9001, 9008),
(9001, 9009),
(9001, 9010);

DELETE FROM APLICACAO_PROVA WHERE idAplicacao = 9001;

INSERT INTO APLICACAO_PROVA (idAplicacao, idProva, idArea, dataHoraInicio, dataHoraFim) VALUES
(9001, 9001, (SELECT idArea FROM AREA_CONHECIMENTO WHERE sigla = 'GERAL'), '2026-01-01 00:00:00', '2099-12-31 23:59:59');

SET FOREIGN_KEY_CHECKS = 1;

SELECT 'PROVA' AS tabela, COUNT(*) AS registros FROM PROVA    WHERE idProva = 9001
UNION ALL
SELECT 'QUESTAO',  COUNT(*) FROM QUESTAO     WHERE idQuestao BETWEEN 9001 AND 9010
UNION ALL
SELECT 'ALTERNATIVA', COUNT(*) FROM ALTERNATIVA WHERE idAlternativa BETWEEN 9001 AND 9050
UNION ALL
SELECT 'contem', COUNT(*) FROM contem WHERE idProva = 9001
UNION ALL
SELECT 'APLICACAO_PROVA', COUNT(*) FROM APLICACAO_PROVA WHERE idAplicacao = 9001;
