-- =============================================
-- NOVOS USUARIOS PARA PROVAS 2 e 3
-- =============================================
INSERT INTO users (id, name, email, password, cpf, dataNascimento, status, createdAt, updatedAt) VALUES
(16, 'Paulo Salave',     'paulo@aluno.com',    'hash', 16161616161, '2000-01-10', 1, NOW(), NOW()),
(17, 'Renata Assis',     'renata@aluno.com',   'hash', 17171717171, '2000-02-11', 1, NOW(), NOW()),
(18, 'Samuel Gomes',     'samuel@aluno.com',   'hash', 18181818181, '2000-03-12', 1, NOW(), NOW()),
(19, 'Tatiane Cruz',     'tatiane@aluno.com',  'hash', 19191919191, '2000-04-13', 1, NOW(), NOW()),
(20, 'Ulisses Prado',    'ulisses@aluno.com',  'hash', 20202020202, '2000-05-14', 1, NOW(), NOW()),
(21, 'Viviane Melo',     'viviane@aluno.com',  'hash', 21212121212, '2000-06-15', 1, NOW(), NOW()),
(22, 'Wagner Leal',      'wagner@aluno.com',   'hash', 22222222200, '2000-07-16', 1, NOW(), NOW()),
(23, 'Xuxa Barros',      'xuxa@aluno.com',     'hash', 23232323232, '2000-08-17', 1, NOW(), NOW()),
(24, 'Yara Fontes',      'yara@aluno.com',     'hash', 24242424242, '2000-09-18', 1, NOW(), NOW()),
(25, 'Zeca Moura',       'zeca@aluno.com',     'hash', 25252525252, '2000-10-19', 1, NOW(), NOW()),
(26, 'Alice Drummond',   'alice@aluno.com',    'hash', 26262626262, '2000-11-20', 1, NOW(), NOW()),
(27, 'Beto Cavalcanti',  'beto@aluno.com',     'hash', 27272727272, '2000-12-21', 1, NOW(), NOW()),
(28, 'Cintia Ramos',     'cintia@aluno.com',   'hash', 28282828282, '2001-01-22', 1, NOW(), NOW()),
(29, 'Davi Esteves',     'davi@aluno.com',     'hash', 29292929292, '2001-02-23', 1, NOW(), NOW()),
(30, 'Eduarda Neves',    'eduarda@aluno.com',  'hash', 30303030303, '2001-03-24', 1, NOW(), NOW());

-- =============================================
-- QUESTOES PARA PROVA 2 e 3 (Q6 a Q10)
-- =============================================

-- Q6
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(6, 'Qual o símbolo do Ouro?', 'Tabela periódica.', NULL, 'FACIL');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(21, 'Ag', 6),
(22, 'Au', 6),  -- CORRETA
(23, 'Fe', 6),
(24, 'Cu', 6);
UPDATE QUESTAO SET opcaoCorreta = 22 WHERE idQuestao = 6;

-- Q7
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(7, 'Quantos lados tem um hexágono?', 'Geometria básica.', NULL, 'FACIL');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(25, '5', 7),
(26, '6', 7),  -- CORRETA
(27, '7', 7),
(28, '8', 7);
UPDATE QUESTAO SET opcaoCorreta = 26 WHERE idQuestao = 7;

-- Q8
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(8, 'Quem escreveu Dom Casmurro?', 'Literatura brasileira.', NULL, 'MEDIA');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(29, 'José de Alencar',    8),
(30, 'Machado de Assis',   8),  -- CORRETA
(31, 'Clarice Lispector',  8),
(32, 'Graciliano Ramos',   8);
UPDATE QUESTAO SET opcaoCorreta = 30 WHERE idQuestao = 8;

-- Q9
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(9, 'Qual o resultado de raiz quadrada de 144?', 'Matemática.', NULL, 'MEDIA');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(33, '10', 9),
(34, '11', 9),
(35, '12', 9),  -- CORRETA
(36, '14', 9);
UPDATE QUESTAO SET opcaoCorreta = 35 WHERE idQuestao = 9;

-- Q10
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(10, 'Qual continente tem maior área?', 'Geografia.', NULL, 'FACIL');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(37, 'América', 10),
(38, 'África',  10),
(39, 'Ásia',    10),  -- CORRETA
(40, 'Europa',  10);
UPDATE QUESTAO SET opcaoCorreta = 39 WHERE idQuestao = 10;

-- =============================================
-- PROVA 2 — "Ordem Invertida"
-- Gabarito: Q6→22, Q7→26, Q8→30, Q9→35, Q10→39
-- =============================================
INSERT INTO PROVA (idProva, titulo, tempoMaximo, dataHoraAplicacao, dataHoraInicio, dataHoraFim, createdBy) VALUES
(2, 'Prova Conhecimentos Gerais - Turma B', 60, '2024-06-11', '2024-06-11 08:00:00', '2024-06-11 09:00:00', 121);

INSERT INTO contem (idProva, idQuestao) VALUES
(2, 6), (2, 7), (2, 8), (2, 9), (2, 10);

INSERT INTO realiza_prova (cpf, idProva, dataHoraInicio, dataHoraFim, finalizada) VALUES
-- Paulo: referência, ordem normal [6,7,8,9,10]
(16161616161, 2, '2024-06-11 08:02:00', '2024-06-11 08:46:00', TRUE),
-- Renata: ordem normal independente [6,7,8,9,10]
(17171717171, 2, '2024-06-11 08:03:00', '2024-06-11 08:50:00', TRUE),
-- Samuel: ordem completamente invertida [10,9,8,7,6], respostas idênticas a Paulo
(18181818181, 2, '2024-06-11 08:02:30', '2024-06-11 08:45:00', TRUE),
-- Tatiane: ordem completamente invertida [10,9,8,7,6], respostas idênticas a Paulo
(19191919191, 2, '2024-06-11 08:02:45', '2024-06-11 08:46:30', TRUE),
-- Ulisses: controle — ordem invertida MAS respostas diferentes (erros distintos)
(20202020202, 2, '2024-06-11 08:05:00', '2024-06-11 08:55:00', TRUE),
-- Beto: vizinhas invertidas — Q6 e Q7 trocadas no timestamp, respostas iguais a Paulo
(27272727272, 2, '2024-06-11 08:03:00', '2024-06-11 08:47:00', TRUE),
-- Cintia: 2 posições de diferença — bloco [Q8,Q9] respondido antes de [Q6,Q7], respostas iguais a Paulo
(28282828282, 2, '2024-06-11 08:04:00', '2024-06-11 08:48:00', TRUE);

-- Paulo — ordem normal, referência
-- Sequência de navegação: [6, 7, 8, 9, 10]
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(16161616161, 6,  2, 22, '2024-06-11 08:07:00'),
(16161616161, 7,  2, 26, '2024-06-11 08:16:00'),
(16161616161, 8,  2, 30, '2024-06-11 08:25:00'),
(16161616161, 9,  2, 35, '2024-06-11 08:34:00'),
(16161616161, 10, 2, 39, '2024-06-11 08:44:00');

-- Renata — ordem normal, independente, erra Q8
-- Sequência de navegação: [6, 7, 8, 9, 10]
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(17171717171, 6,  2, 22, '2024-06-11 08:09:00'),
(17171717171, 7,  2, 25, '2024-06-11 08:19:00'),  -- errou Q7
(17171717171, 8,  2, 30, '2024-06-11 08:30:00'),
(17171717171, 9,  2, 35, '2024-06-11 08:40:00'),
(17171717171, 10, 2, 38, '2024-06-11 08:48:00');  -- errou Q10

-- Samuel — ordem INVERTIDA [10,9,8,7,6], respostas 100% iguais às de Paulo
-- Distância de navegação vs Paulo = máxima (5 transposições)
-- Distância de respostas vs Paulo  = 0  ← combinação altamente suspeita
-- Sequência de navegação: [10, 9, 8, 7, 6]
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(18181818181, 10, 2, 39, '2024-06-11 08:08:00'),
(18181818181, 9,  2, 35, '2024-06-11 08:17:00'),
(18181818181, 8,  2, 30, '2024-06-11 08:26:00'),
(18181818181, 7,  2, 26, '2024-06-11 08:35:00'),
(18181818181, 6,  2, 22, '2024-06-11 08:43:00');

-- Tatiane — ordem INVERTIDA [10,9,8,7,6], respostas 100% iguais às de Paulo
-- Confirma o padrão: dois alunos com ordem invertida e respostas idênticas
-- Sequência de navegação: [10, 9, 8, 7, 6]
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(19191919191, 10, 2, 39, '2024-06-11 08:08:20'),
(19191919191, 9,  2, 35, '2024-06-11 08:17:30'),
(19191919191, 8,  2, 30, '2024-06-11 08:26:45'),
(19191919191, 7,  2, 26, '2024-06-11 08:35:50'),
(19191919191, 6,  2, 22, '2024-06-11 08:44:10');

-- Beto — vizinhas invertidas: Q7 respondida ANTES de Q6, resto igual a Paulo
-- Sequência de navegação por timestamp: [7, 6, 8, 9, 10]
-- Esperado: dist=1 (1 transposição adjacente vs Paulo), sim=0.8
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(27272727272, 7,  2, 26, '2024-06-11 08:08:00'),  -- respondeu Q7 primeiro
(27272727272, 6,  2, 22, '2024-06-11 08:17:00'),  -- depois Q6 (vizinhas trocadas)
(27272727272, 8,  2, 30, '2024-06-11 08:26:00'),
(27272727272, 9,  2, 35, '2024-06-11 08:35:00'),
(27272727272, 10, 2, 39, '2024-06-11 08:44:00');

-- Cintia — 2 posições de diferença: bloco [Q8,Q9] respondido antes de [Q6,Q7]
-- Sequência de navegação por timestamp: [8, 9, 6, 7, 10]
-- Esperado: dist=4 (bloco deslocado 2 posições vs Paulo), sim=0.2
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(28282828282, 8,  2, 30, '2024-06-11 08:08:00'),  -- respondeu Q8 primeiro
(28282828282, 9,  2, 35, '2024-06-11 08:17:00'),  -- depois Q9
(28282828282, 6,  2, 22, '2024-06-11 08:26:00'),  -- depois Q6 (2 posições depois do esperado)
(28282828282, 7,  2, 26, '2024-06-11 08:35:00'),  -- depois Q7 (2 posições depois do esperado)
(28282828282, 10, 2, 39, '2024-06-11 08:44:00');

-- Ulisses — controle: ordem invertida MAS erros distintos (não colou)
-- Sequência de navegação: [10, 9, 8, 7, 6]  — mesma ordem de Samuel/Tatiane
-- Respostas diferentes — deve ter score baixo de suspeita
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(20202020202, 10, 2, 38, '2024-06-11 08:10:00'),  -- errou Q10
(20202020202, 9,  2, 34, '2024-06-11 08:20:00'),  -- errou Q9
(20202020202, 8,  2, 30, '2024-06-11 08:32:00'),
(20202020202, 7,  2, 26, '2024-06-11 08:43:00'),
(20202020202, 6,  2, 22, '2024-06-11 08:53:00');

-- =============================================
-- PROVA 3 — "Ordem Aleatória"
-- Mesmas questões Q6–Q10
-- =============================================
INSERT INTO PROVA (idProva, titulo, tempoMaximo, dataHoraAplicacao, dataHoraInicio, dataHoraFim, createdBy) VALUES
(3, 'Prova Conhecimentos Gerais - Turma C', 60, '2024-06-12', '2024-06-12 08:00:00', '2024-06-12 09:00:00', 121);

INSERT INTO contem (idProva, idQuestao) VALUES
(3, 6), (3, 7), (3, 8), (3, 9), (3, 10);

INSERT INTO realiza_prova (cpf, idProva, dataHoraInicio, dataHoraFim, finalizada) VALUES
-- Viviane: referência, ordem normal
(21212121212, 3, '2024-06-12 08:01:00', '2024-06-12 08:47:00', TRUE),
-- Wagner: ordem aleatória [8,6,10,7,9], respostas idênticas a Viviane
(22222222200, 3, '2024-06-12 08:01:30', '2024-06-12 08:47:30', TRUE),
-- Xuxa: ordem aleatória diferente [9,6,8,10,7], respostas idênticas a Viviane
(23232323232, 3, '2024-06-12 08:01:45', '2024-06-12 08:48:00', TRUE),
-- Yara: ordem aleatória [7,10,6,9,8], respostas idênticas a Viviane
(24242424242, 3, '2024-06-12 08:02:00', '2024-06-12 08:46:00', TRUE),
-- Zeca: controle — ordem aleatória [8,6,10,7,9] igual a Wagner, mas respostas distintas
(25252525252, 3, '2024-06-12 08:03:00', '2024-06-12 08:50:00', TRUE),
-- Alice: controle — ordem normal, respostas distintas (negativo limpo)
(26262626262, 3, '2024-06-12 08:04:00', '2024-06-12 08:51:00', TRUE);

-- Viviane — ordem normal [6,7,8,9,10], referência
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(21212121212, 6,  3, 22, '2024-06-12 08:05:00'),
(21212121212, 7,  3, 26, '2024-06-12 08:14:00'),
(21212121212, 8,  3, 30, '2024-06-12 08:24:00'),
(21212121212, 9,  3, 35, '2024-06-12 08:35:00'),
(21212121212, 10, 3, 39, '2024-06-12 08:45:00');

-- Wagner — ordem aleatória [8,6,10,7,9], respostas 100% iguais a Viviane
-- Dist. navegação vs Viviane = 4 operações  |  Dist. respostas = 0
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(22222222200, 8,  3, 30, '2024-06-12 08:06:00'),
(22222222200, 6,  3, 22, '2024-06-12 08:15:00'),
(22222222200, 10, 3, 39, '2024-06-12 08:25:00'),
(22222222200, 7,  3, 26, '2024-06-12 08:36:00'),
(22222222200, 9,  3, 35, '2024-06-12 08:46:00');

-- Xuxa — ordem aleatória [9,6,8,10,7], respostas 100% iguais a Viviane
-- Dist. navegação vs Viviane = 4 operações  |  Dist. respostas = 0
-- Dist. navegação vs Wagner  = 3 operações  |  Dist. respostas = 0  ← cluster de 3
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(23232323232, 9,  3, 35, '2024-06-12 08:06:30'),
(23232323232, 6,  3, 22, '2024-06-12 08:15:30'),
(23232323232, 8,  3, 30, '2024-06-12 08:25:30'),
(23232323232, 10, 3, 39, '2024-06-12 08:36:30'),
(23232323232, 7,  3, 26, '2024-06-12 08:46:30');

-- Yara — ordem aleatória [7,10,6,9,8], respostas 100% iguais a Viviane
-- Mais um membro do cluster: 4 alunos com respostas idênticas, ordens distintas
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(24242424242, 7,  3, 26, '2024-06-12 08:07:00'),
(24242424242, 10, 3, 39, '2024-06-12 08:16:00'),
(24242424242, 6,  3, 22, '2024-06-12 08:26:00'),
(24242424242, 9,  3, 35, '2024-06-12 08:37:00'),
(24242424242, 8,  3, 30, '2024-06-12 08:47:00');

-- Zeca — controle parcial: MESMA ordem de Wagner [8,6,10,7,9], respostas ERRADAS
-- Testa se seu algoritmo não dispara falso positivo só por ordem parecida
-- Dist. navegação vs Wagner = 0  |  Dist. respostas = 4  → não deve ser suspeito
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(25252525252, 8,  3, 29, '2024-06-12 08:08:00'),  -- errou
(25252525252, 6,  3, 21, '2024-06-12 08:18:00'),  -- errou
(25252525252, 10, 3, 37, '2024-06-12 08:29:00'),  -- errou
(25252525252, 7,  3, 25, '2024-06-12 08:40:00'),  -- errou
(25252525252, 9,  3, 33, '2024-06-12 08:49:00');  -- errou

-- Alice — controle negativo limpo: ordem normal, respostas distintas com erros
-- Dist. navegação vs todos = variada  |  Dist. respostas vs Viviane = 2
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(26262626262, 6,  3, 22, '2024-06-12 08:09:00'),
(26262626262, 7,  3, 27, '2024-06-12 08:19:00'),  -- errou Q7
(26262626262, 8,  3, 30, '2024-06-12 08:31:00'),
(26262626262, 9,  3, 34, '2024-06-12 08:42:00'),  -- errou Q9
(26262626262, 10, 3, 39, '2024-06-12 08:50:00');

-- =============================================
-- NOVOS USUARIOS PARA PROVA 4
-- =============================================
INSERT INTO users (id, name, email, password, cpf, dataNascimento, status, createdAt, updatedAt) VALUES
(31, 'Fabio Duarte',   'fabio@aluno.com',   'hash', 31100000000, '2000-01-11', 1, NOW(), NOW()),
(32, 'Gisele Alves',   'gisele@aluno.com',  'hash', 32200000000, '2000-02-12', 1, NOW(), NOW()),
(33, 'Hugo Ferreira',  'hugo@aluno.com',    'hash', 33300000000, '2000-03-13', 1, NOW(), NOW()),
(34, 'Iris Campos',    'iris@aluno.com',    'hash', 34400000000, '2000-04-14', 1, NOW(), NOW()),
(35, 'Jonas Lima',     'jonas@aluno.com',   'hash', 35500000000, '2000-05-15', 1, NOW(), NOW()),
(36, 'Karen Nobre',    'karen@aluno.com',   'hash', 36600000000, '2000-06-16', 1, NOW(), NOW()),
(37, 'Leandro Pires',  'leandro@aluno.com', 'hash', 37700000000, '2000-07-17', 1, NOW(), NOW()),
(38, 'Marina Teles',   'marina@aluno.com',  'hash', 38800000000, '2000-08-18', 1, NOW(), NOW()),
(39, 'Neto Vieira',    'neto@aluno.com',    'hash', 39900000000, '2000-09-19', 1, NOW(), NOW()),
(40, 'Olga Mendes',    'olga@aluno.com',    'hash', 40000000040, '2000-10-20', 1, NOW(), NOW());

-- =============================================
-- PROVA 4 — "Casos de Teste DL por Timestamp"
-- Mesmas questões Q6–Q10
-- Gabarito: Q6→22, Q7→26, Q8→30, Q9→35, Q10→39
-- =============================================
INSERT INTO PROVA (idProva, titulo, tempoMaximo, dataHoraAplicacao, dataHoraInicio, dataHoraFim, createdBy) VALUES
(4, 'Prova Casos de Teste - Turma D', 60, '2024-06-13', '2024-06-13 08:00:00', '2024-06-13 09:00:00', 121);

INSERT INTO contem (idProva, idQuestao) VALUES
(4, 6), (4, 7), (4, 8), (4, 9), (4, 10);

INSERT INTO realiza_prova (cpf, idProva, dataHoraInicio, dataHoraFim, finalizada) VALUES
-- Caso 1: 3 respostas idênticas, ordens diferentes
(31100000000, 4, '2024-06-13 08:01:00', '2024-06-13 08:45:00', TRUE),  -- Fabio: referência (normal)
(32200000000, 4, '2024-06-13 08:01:30', '2024-06-13 08:45:30', TRUE),  -- Gisele: completamente invertida
(33300000000, 4, '2024-06-13 08:02:00', '2024-06-13 08:46:00', TRUE),  -- Hugo: embaralhada [8,10,6,9,7]
-- Caso 2: vizinha (dist=1) vs distância >= 2
(34400000000, 4, '2024-06-13 08:02:30', '2024-06-13 08:46:30', TRUE),  -- Iris: referência (normal)
(35500000000, 4, '2024-06-13 08:03:00', '2024-06-13 08:47:00', TRUE),  -- Jonas: vizinha trocada (Q9↔Q10, dist=1)
(36600000000, 4, '2024-06-13 08:03:30', '2024-06-13 08:47:30', TRUE),  -- Karen: any_swap dist=1 (Q6↔Q9 não-adjacente, custo 1 com any_swap)
-- Caso 3: outros casos importantes
(37700000000, 4, '2024-06-13 08:04:00', '2024-06-13 08:48:00', TRUE),  -- Leandro: mesma ordem, todas erradas
(38800000000, 4, '2024-06-13 08:04:30', '2024-06-13 08:44:30', TRUE),  -- Marina: incompleta (não respondeu Q8)
(39900000000, 4, '2024-06-13 08:05:00', '2024-06-13 08:49:00', TRUE),  -- Neto: cópia com 1 erro de resposta
(40000000040, 4, '2024-06-13 08:05:30', '2024-06-13 08:49:30', TRUE);  -- Olga: mesma ordem de Hugo, resp. erradas

-- ─── CASO 1: Três com respostas idênticas, ordens de timestamp diferentes ────

-- Fabio — referência, ordem NORMAL [6,7,8,9,10]
-- Sequência timestamp: [(6,22),(7,26),(8,30),(9,35),(10,39)]
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(31100000000, 6,  4, 22, '2024-06-13 08:05:00'),
(31100000000, 7,  4, 26, '2024-06-13 08:14:00'),
(31100000000, 8,  4, 30, '2024-06-13 08:23:00'),
(31100000000, 9,  4, 35, '2024-06-13 08:32:00'),
(31100000000, 10, 4, 39, '2024-06-13 08:41:00');

-- Gisele — ordem COMPLETAMENTE INVERTIDA [10,9,8,7,6], respostas idênticas a Fabio
-- Sequência timestamp: [(10,39),(9,35),(8,30),(7,26),(6,22)]
-- Esperado vs Fabio: dist=4, sim=0.2
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(32200000000, 10, 4, 39, '2024-06-13 08:05:30'),
(32200000000, 9,  4, 35, '2024-06-13 08:14:30'),
(32200000000, 8,  4, 30, '2024-06-13 08:23:30'),
(32200000000, 7,  4, 26, '2024-06-13 08:32:30'),
(32200000000, 6,  4, 22, '2024-06-13 08:41:30');

-- Hugo — ordem EMBARALHADA [8,10,6,9,7], respostas idênticas a Fabio
-- Sequência timestamp: [(8,30),(10,39),(6,22),(9,35),(7,26)]
-- Esperado vs Fabio: dist=4, sim=0.2
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(33300000000, 8,  4, 30, '2024-06-13 08:06:00'),
(33300000000, 10, 4, 39, '2024-06-13 08:15:00'),
(33300000000, 6,  4, 22, '2024-06-13 08:24:00'),
(33300000000, 9,  4, 35, '2024-06-13 08:33:00'),
(33300000000, 7,  4, 26, '2024-06-13 08:42:00');

-- ─── CASO 2: Respostas idênticas, uma questão fora de ordem ──────────────────

-- Iris — referência, ordem NORMAL [6,7,8,9,10]
-- Sequência timestamp: [(6,22),(7,26),(8,30),(9,35),(10,39)]
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(34400000000, 6,  4, 22, '2024-06-13 08:06:30'),
(34400000000, 7,  4, 26, '2024-06-13 08:15:30'),
(34400000000, 8,  4, 30, '2024-06-13 08:24:30'),
(34400000000, 9,  4, 35, '2024-06-13 08:33:30'),
(34400000000, 10, 4, 39, '2024-06-13 08:42:30');

-- Jonas — Q9 e Q10 trocadas (VIZINHAS adjacentes no timestamp)
-- Sequência timestamp: [(6,22),(7,26),(8,30),(10,39),(9,35)]
-- Esperado vs Iris: dist=1 (1 transposição adjacente), sim=0.8
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(35500000000, 6,  4, 22, '2024-06-13 08:07:00'),
(35500000000, 7,  4, 26, '2024-06-13 08:16:00'),
(35500000000, 8,  4, 30, '2024-06-13 08:25:00'),
(35500000000, 10, 4, 39, '2024-06-13 08:34:00'),  -- Q10 antes de Q9 (vizinhas trocadas)
(35500000000, 9,  4, 35, '2024-06-13 08:43:00');

-- Karen — Q6 e Q9 trocadas (3 POSIÇÕES de distância, não adjacentes)
-- Sequência timestamp: [(9,35),(7,26),(8,30),(6,22),(10,39)]
-- Esperado vs Iris (any_swap): dist=1 (qualquer transposição = custo 1), sim=0.8
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(36600000000, 9,  4, 35, '2024-06-13 08:07:30'),  -- Q9 na posição de Q6
(36600000000, 7,  4, 26, '2024-06-13 08:16:30'),
(36600000000, 8,  4, 30, '2024-06-13 08:25:30'),
(36600000000, 6,  4, 22, '2024-06-13 08:34:30'),  -- Q6 na posição de Q9
(36600000000, 10, 4, 39, '2024-06-13 08:43:30');

-- ─── CASO 3: Outros casos importantes ────────────────────────────────────────

-- Leandro — controle negativo puro: ordem NORMAL, TODAS as respostas erradas
-- Sequência timestamp: [(6,21),(7,25),(8,29),(9,34),(10,38)]
-- Esperado vs Iris: dist=5, sim=0.0 — não deve ser flagrado como suspeito
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(37700000000, 6,  4, 21, '2024-06-13 08:08:00'),  -- todas erradas
(37700000000, 7,  4, 25, '2024-06-13 08:17:00'),
(37700000000, 8,  4, 29, '2024-06-13 08:26:00'),
(37700000000, 9,  4, 34, '2024-06-13 08:35:00'),
(37700000000, 10, 4, 38, '2024-06-13 08:44:00');

-- Marina — sequência INCOMPLETA: não respondeu Q8 (4 de 5 questões)
-- Sequência timestamp: [(6,22),(7,26),(9,35),(10,39)]
-- Esperado vs Iris: dist=1 (1 deleção), sim=0.8 — testar robustez com tamanhos diferentes
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(38800000000, 6,  4, 22, '2024-06-13 08:08:30'),
(38800000000, 7,  4, 26, '2024-06-13 08:17:30'),
(38800000000, 9,  4, 35, '2024-06-13 08:26:30'),  -- pulou Q8
(38800000000, 10, 4, 39, '2024-06-13 08:35:30');

-- Neto — mesma ordem de Fabio, 1 resposta errada (Q10→38 em vez de 39)
-- Sequência timestamp: [(6,22),(7,26),(8,30),(9,35),(10,38)]
-- Esperado vs Fabio: dist=1 (1 substituição), sim=0.8 — suspeita moderada
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(39900000000, 6,  4, 22, '2024-06-13 08:09:00'),
(39900000000, 7,  4, 26, '2024-06-13 08:18:00'),
(39900000000, 8,  4, 30, '2024-06-13 08:27:00'),
(39900000000, 9,  4, 35, '2024-06-13 08:36:00'),
(39900000000, 10, 4, 38, '2024-06-13 08:45:00');  -- errou Q10

-- Olga — MESMA ordem embaralhada de Hugo [8,10,6,9,7], mas TODAS respostas erradas
-- Sequência timestamp: [(8,29),(10,38),(6,21),(9,34),(7,25)]
-- Esperado vs Hugo: dist=5, sim=0.0 — controle: ordem igual, respostas diferentes → não suspeito
-- Esperado vs Iris: dist alto, sim=0.0
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(40000000040, 8,  4, 29, '2024-06-13 08:09:30'),  -- mesma ordem de Hugo, todas erradas
(40000000040, 10, 4, 38, '2024-06-13 08:18:30'),
(40000000040, 6,  4, 21, '2024-06-13 08:27:30'),
(40000000040, 9,  4, 34, '2024-06-13 08:36:30'),
(40000000040, 7,  4, 25, '2024-06-13 08:45:30');

-- =============================================
-- USUARIOS
-- =============================================
INSERT INTO users (id, name, email, password, cpf, dataNascimento, status, createdAt, updatedAt) VALUES
(62,  'Ana Silva',         'ana@aluno.com',       'hash', 22222222299, '2000-03-15', 1, NOW(), NOW()),
(63,  'Bruno Costa',       'bruno@aluno.com',     'hash', 33333333399, '2000-04-20', 1, NOW(), NOW()),
(64,  'Carla Mendes',      'carla@aluno.com',     'hash', 44444444499, '1999-07-10', 1, NOW(), NOW()),
(65,  'Diego Rocha',       'diego@aluno.com',     'hash', 55555555599, '2001-01-05', 1, NOW(), NOW()),
(66,  'Elena Farias',      'elena@aluno.com',     'hash', 66666666699, '2000-09-30', 1, NOW(), NOW()),
(67,  'Felipe Nunes',      'felipe@aluno.com',    'hash', 77777777799, '1999-11-12', 1, NOW(), NOW()),
(68,  'Gabriela Lima',     'gabriela@aluno.com',  'hash', 88888888899, '2001-06-25', 1, NOW(), NOW()),
(69,  'Henrique Souza',    'henrique@aluno.com',  'hash', 99999999998, '2000-02-18', 1, NOW(), NOW()),
(61, 'Isabela Martins',   'isabela@aluno.com',    'hash', 10101010199, '1999-08-07', 1, NOW(), NOW());

-- =============================================
-- QUESTOES E ALTERNATIVAS
-- =============================================

-- Q1
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(1, 'Qual é a capital do Brasil?', 'Selecione a alternativa correta.', NULL, 'FACIL');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(1, 'São Paulo',  1),
(2, 'Brasília',   1),  -- CORRETA
(3, 'Rio de Janeiro', 1),
(4, 'Salvador',   1);
UPDATE QUESTAO SET opcaoCorreta = 2 WHERE idQuestao = 1;

-- Q2
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(2, 'Quanto é 15 x 8?', 'Calcule o resultado.', NULL, 'FACIL');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(5, '100', 2),
(6, '110', 2),
(7, '120', 2),  -- CORRETA
(8, '130', 2);
UPDATE QUESTAO SET opcaoCorreta = 7 WHERE idQuestao = 2;

-- Q3
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(3, 'Qual é a fórmula da água?', 'Química básica.', NULL, 'FACIL');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(9,  'CO2', 3),
(10, 'H2O', 3),  -- CORRETA
(11, 'NaCl', 3),
(12, 'O2',  3);
UPDATE QUESTAO SET opcaoCorreta = 10 WHERE idQuestao = 3;

-- Q4
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(4, 'Em que ano o Brasil foi descoberto?', 'História do Brasil.', NULL, 'MEDIA');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(13, '1498', 4),
(14, '1500', 4),  -- CORRETA
(15, '1502', 4),
(16, '1510', 4);
UPDATE QUESTAO SET opcaoCorreta = 14 WHERE idQuestao = 4;

-- Q5
INSERT INTO QUESTAO (idQuestao, nome, descricao, opcaoCorreta, dificuldade) VALUES
(5, 'Qual é o maior planeta do sistema solar?', 'Astronomia básica.', NULL, 'MEDIA');
INSERT INTO ALTERNATIVA (idAlternativa, descricao, idQuestao) VALUES
(17, 'Saturno', 5),
(18, 'Júpiter', 5),  -- CORRETA
(19, 'Urano',   5),
(20, 'Netuno',  5);
UPDATE QUESTAO SET opcaoCorreta = 18 WHERE idQuestao = 5;

-- =============================================
-- PROVA
-- =============================================
INSERT INTO PROVA (idProva, titulo, tempoMaximo, dataHoraAplicacao, dataHoraInicio, dataHoraFim, createdBy) VALUES
(1, 'Prova Geral - Turma A', 60, '2024-06-10', '2024-06-10 08:00:00', '2024-06-10 09:00:00', 121);

INSERT INTO contem (idProva, idQuestao) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5);

-- =============================================
-- REALIZAÇÕES DA PROVA
-- =============================================

-- 🟢 Alunos normais: tempo distribuído ao longo da prova
INSERT INTO realiza_prova (cpf, idProva, dataHoraInicio, dataHoraFim, finalizada) VALUES
-- Normal (termina com ~40min)
(22222222299, 1, '2024-06-10 08:01:00', '2024-06-10 08:42:00', TRUE),
-- Normal (termina com ~50min)
(55555555599, 1, '2024-06-10 08:03:00', '2024-06-10 08:53:00', TRUE),
-- Normal (termina com ~55min)
(66666666699, 1, '2024-06-10 08:02:00', '2024-06-10 08:57:00', TRUE),

-- 🔴 Grupo cola 1: Ana, Bruno, Carla — iniciam quase juntos, terminam quase juntos
(33333333399, 1, '2024-06-10 08:05:10', '2024-06-10 08:25:45', TRUE),
(44444444499, 1, '2024-06-10 08:05:22', '2024-06-10 08:26:10', TRUE),

-- 🔴 Grupo cola 2: Felipe, Gabriela, Henrique — entram tarde e terminam rápido demais
(77777777799, 1, '2024-06-10 08:30:00', '2024-06-10 08:38:00', TRUE),
(88888888899, 1, '2024-06-10 08:30:15', '2024-06-10 08:38:30', TRUE),
(99999999998, 1, '2024-06-10 08:30:05', '2024-06-10 08:37:55', TRUE),

-- 🟡 Suspeito isolado: Isabela — termina muito rápido sozinha
(10101010199, 1, '2024-06-10 08:10:00', '2024-06-10 08:13:00', TRUE);

-- =============================================
-- RESPOSTAS
-- Legenda de alternativas corretas:
--   Q1→2, Q2→7, Q3→10, Q4→14, Q5→18
-- =============================================

-- ✅ Ana — respostas normais, majoritariamente corretas
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(22222222299, 1, 1, 2,  '2024-06-10 08:05:00'),
(22222222299, 2, 1, 7,  '2024-06-10 08:12:00'),
(22222222299, 3, 1, 10, '2024-06-10 08:21:00'),
(22222222299, 4, 1, 13, '2024-06-10 08:30:00'),  -- errou
(22222222299, 5, 1, 18, '2024-06-10 08:40:00');

-- ✅ Diego — independente, ritmo constante, alguns erros
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(55555555599, 1, 1, 2,  '2024-06-10 08:10:00'),
(55555555599, 2, 1, 6,  '2024-06-10 08:20:00'),  -- errou
(55555555599, 3, 1, 10, '2024-06-10 08:30:00'),
(55555555599, 4, 1, 14, '2024-06-10 08:40:00'),
(55555555599, 5, 1, 17, '2024-06-10 08:50:00');  -- errou

-- ✅ Elena — independente, ritmo constante
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(66666666699, 1, 1, 2,  '2024-06-10 08:05:00'),
(66666666699, 2, 1, 7,  '2024-06-10 08:17:00'),
(66666666699, 3, 1, 11, '2024-06-10 08:28:00'),  -- errou
(66666666699, 4, 1, 14, '2024-06-10 08:42:00'),
(66666666699, 5, 1, 18, '2024-06-10 08:55:00');

-- 🔴 GRUPO COLA 1: Bruno e Carla
-- Respostas idênticas, timestamps com segundos de diferença

-- Bruno
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(33333333399, 1, 1, 2,  '2024-06-10 08:06:30'),
(33333333399, 2, 1, 7,  '2024-06-10 08:10:15'),
(33333333399, 3, 1, 10, '2024-06-10 08:14:40'),
(33333333399, 4, 1, 13, '2024-06-10 08:18:22'),  -- errou (igual ao colega)
(33333333399, 5, 1, 18, '2024-06-10 08:22:55');

-- Carla — mesmas respostas, timestamps ~10-30s depois
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(44444444499, 1, 1, 2,  '2024-06-10 08:06:50'),
(44444444499, 2, 1, 7,  '2024-06-10 08:10:40'),
(44444444499, 3, 1, 10, '2024-06-10 08:15:05'),
(44444444499, 4, 1, 13, '2024-06-10 08:18:50'),  -- errou igual ao Bruno
(44444444499, 5, 1, 18, '2024-06-10 08:23:20');

-- 🔴 GRUPO COLA 2: Felipe, Gabriela, Henrique
-- Respostas idênticas entre si, todos erram a mesma questão difícil

-- Felipe
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(77777777799, 1, 1, 2,  '2024-06-10 08:31:00'),
(77777777799, 2, 1, 7,  '2024-06-10 08:32:30'),
(77777777799, 3, 1, 10, '2024-06-10 08:33:45'),
(77777777799, 4, 1, 16, '2024-06-10 08:35:10'),  -- errou (igual ao grupo)
(77777777799, 5, 1, 18, '2024-06-10 08:36:50');

-- Gabriela — ~15-20s de diferença
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(88888888899, 1, 1, 2,  '2024-06-10 08:31:15'),
(88888888899, 2, 1, 7,  '2024-06-10 08:32:50'),
(88888888899, 3, 1, 10, '2024-06-10 08:34:05'),
(88888888899, 4, 1, 16, '2024-06-10 08:35:30'),  -- errou igual
(88888888899, 5, 1, 18, '2024-06-10 08:37:10');

-- Henrique — ~10s de diferença do Felipe
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(99999999998, 1, 1, 2,  '2024-06-10 08:31:10'),
(99999999998, 2, 1, 7,  '2024-06-10 08:32:40'),
(99999999998, 3, 1, 10, '2024-06-10 08:33:55'),
(99999999998, 4, 1, 16, '2024-06-10 08:35:20'),  -- errou igual
(99999999998, 5, 1, 18, '2024-06-10 08:37:00');

-- 🟡 SUSPEITO ISOLADO: Isabela
-- Terminou em 3 minutos, tudo certo (gabarito decorado?)
INSERT INTO RESPONDE (cpf, idQuestao, idProva, resposta, dataHoraResposta) VALUES
(10101010199, 1, 1, 2,  '2024-06-10 08:10:20'),
(10101010199, 2, 1, 7,  '2024-06-10 08:10:50'),
(10101010199, 3, 1, 10, '2024-06-10 08:11:15'),
(10101010199, 4, 1, 14, '2024-06-10 08:11:40'),
(10101010199, 5, 1, 18, '2024-06-10 08:12:05');