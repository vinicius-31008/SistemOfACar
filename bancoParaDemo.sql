-- ============================================================
-- DADOS COMPLETOS PARA DEMO — System Of A Car v3
-- Execute APÓS rodar: php Database/migrate.php
-- 
-- TODAS AS DATAS SÃO RELATIVAS A CURDATE() — funciona
-- independente de quando você executa este script.
--
-- Senha de todos: senha123
-- ============================================================

USE sistemOfACar;

SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM LogAuditoria;
DELETE FROM AlertaAtraso;
DELETE FROM Contrato;
DELETE FROM CalculoAluguel;
DELETE FROM LocacaoSeguro;
DELETE FROM LocacaoVeiculo;
DELETE FROM Sinistro;
DELETE FROM Locacao;
DELETE FROM Promocao;
DELETE FROM Seguro;
DELETE FROM Veiculo;
DELETE FROM Cliente;
DELETE FROM Funcionario;
SET FOREIGN_KEY_CHECKS = 1;

-- ══════════════════════════════════════════════════════════════
-- 1. FUNCIONÁRIOS (5) — senha: senha123
-- ══════════════════════════════════════════════════════════════
INSERT INTO Funcionario (IdFuncionario, Nome, CPF, Senha, Cargo, Telefone, Email, Ativo, DataAdmissao) VALUES
(1, 'Carlos Eduardo Silva',   '529.982.247-25', 'senha123', 'Gerente',     '(19) 98765-4321', 'carlos.gerente@locadora.com', 1, '2023-01-15'),
(2, 'Ana Paula Oliveira',     '111.444.777-35', 'senha123', 'Funcionario', '(19) 91234-5678', 'ana.oliveira@locadora.com',   1, '2023-03-20'),
(3, 'Roberto Santos Lima',    '347.066.120-98', 'senha123', 'Funcionario', '(19) 94567-8901', 'roberto.lima@locadora.com',   1, '2023-06-10'),
(4, 'Juliana Costa Mendes',   '693.549.290-44', 'senha123', 'Funcionario', '(19) 97890-1234', 'juliana.mendes@locadora.com', 1, '2024-01-08'),
(5, 'Fernando Almeida Rocha', '261.538.460-40', 'senha123', 'Gerente',     '(19) 93456-7890', 'fernando.rocha@locadora.com', 0, '2024-02-14');

-- ══════════════════════════════════════════════════════════════
-- 2. CLIENTES (10)
-- ══════════════════════════════════════════════════════════════
INSERT INTO Cliente (IdCliente, Nome, CPF, CNH, DataNascimento, Telefone, Email, Endereco, Ativo) VALUES
(1,  'Marcos Vinícius Pereira',  '412.637.980-10', '04851236789', '1990-05-12', '(19) 99876-5432', 'marcos.pereira@email.com',  'Rua das Flores, 123 - Santa Bárbara d\'Oeste, SP',    1),
(2,  'Camila Rodrigues Souza',   '753.214.860-53', '06298734512', '1988-11-03', '(19) 98765-1234', 'camila.souza@email.com',    'Av. Corifeu de Azevedo, 1500 - Americana, SP',        1),
(3,  'Lucas Gabriel Ferreira',   '824.195.370-04', '09173456289', '1995-08-22', '(19) 97654-3210', 'lucas.ferreira@email.com',  'Rua Quinze de Novembro, 800 - Piracicaba, SP',        1),
(4,  'Beatriz Helena Martins',   '936.287.410-72', '07584623190', '1992-02-14', '(19) 96543-2109', 'beatriz.martins@email.com', 'Rua Regente Feijó, 450 - Limeira, SP',                1),
(5,  'Pedro Henrique Alves',     '518.463.790-61', '08365147823', '1987-07-30', '(19) 95432-1098', 'pedro.alves@email.com',     'Av. Brasil, 2200 - Nova Odessa, SP',                  1),
(6,  'Larissa Monteiro Costa',   '174.852.960-33', '05692148730', '1993-09-18', '(13) 98123-4567', 'larissa.costa@email.com',   'Rua São Paulo, 55 - Praia Grande, SP',                1),
(7,  'Rafael Augusto Nunes',     '629.041.580-17', '03847562190', '1985-12-05', '(13) 97012-3456', 'rafael.nunes@email.com',    'Av. Ana Costa, 320 - Santos, SP',                     1),
(8,  'Gabriela Ferraz Lima',     '485.716.230-92', '07123698450', '1998-04-27', '(19) 99901-2345', 'gabriela.lima@email.com',   'Rua Barão de Jaguara, 789 - Campinas, SP',            1),
(9,  'Thiago Ribeiro Pinto',     '302.974.150-68', '08456237190', '1991-01-09', '(19) 98890-1234', 'thiago.pinto@email.com',    'Rua Visconde do Rio Branco, 142 - Sumaré, SP',       1),
(10, 'Renata Dias Oliveira',     '741.358.620-05', '06739482510', '1996-06-21', '(19) 97789-0123', 'renata.oliveira@email.com', 'Av. Santa Bárbara, 900 - Santa Bárbara d\'Oeste, SP', 0);

-- ══════════════════════════════════════════════════════════════
-- 3. VEÍCULOS (10)
-- ══════════════════════════════════════════════════════════════
INSERT INTO Veiculo (IdVeiculo, Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria, Status, Ativo) VALUES
(1,  'BRA-2E19', 'Toyota',     'Corolla',  2024, 'Branco',   'Intermediário', 189.90, 'Alugado',    1),
(2,  'RIO-4F32', 'Fiat',       'Strada',   2023, 'Vermelho', 'Pickup',        149.90, 'Alugado',    1),
(3,  'SPO-7A45', 'Volkswagen', 'Polo',     2024, 'Prata',    'Econômico',     119.90, 'Disponivel', 1),
(4,  'CAM-1B78', 'Hyundai',    'Creta',    2024, 'Preto',    'SUV',           229.90, 'Alugado',    1),
(5,  'LIM-3C56', 'Chevrolet',  'Onix',     2023, 'Cinza',    'Econômico',     109.90, 'Disponivel', 1),
(6,  'AME-5D23', 'Honda',      'Civic',    2024, 'Azul',     'Intermediário', 199.90, 'Disponivel', 1),
(7,  'PIR-8E67', 'Jeep',       'Renegade', 2023, 'Verde',    'SUV',           209.90, 'Manutencao', 1),
(8,  'SBC-2F89', 'Fiat',       'Mobi',     2024, 'Branco',   'Econômico',      89.90, 'Disponivel', 1),
(9,  'SBA-6G12', 'Toyota',     'Hilux',    2023, 'Prata',    'Pickup',        289.90, 'Alugado',    1),
(10, 'NOD-9H34', 'Renault',    'Kwid',     2022, 'Amarelo',  'Econômico',      79.90, 'Disponivel', 0);

-- ══════════════════════════════════════════════════════════════
-- 4. PROMOÇÕES (5) — período amplo para sempre aparecer
-- ══════════════════════════════════════════════════════════════
INSERT INTO Promocao (IdPromocao, Descricao, Tipo, Valor, DataInicio, DataFim, Ativa) VALUES
(1, 'Desconto Fim de Semana',      'Desconto',   30.00, DATE_SUB(CURDATE(), INTERVAL 6 MONTH), DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 1),
(2, 'Promoção Primeira Locação',   'Desconto',   50.00, DATE_SUB(CURDATE(), INTERVAL 6 MONTH), DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 1),
(3, 'Taxa de Alta Temporada',      'Acrescimo',  40.00, DATE_ADD(CURDATE(), INTERVAL 1 MONTH),  DATE_ADD(CURDATE(), INTERVAL 3 MONTH), 1),
(4, 'Desconto Locação Semanal',    'Desconto',   80.00, DATE_SUB(CURDATE(), INTERVAL 6 MONTH), DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 1),
(5, 'Promoção Cliente Fidelidade', 'Desconto',   25.00, DATE_SUB(CURDATE(), INTERVAL 3 MONTH), DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 1);

-- ══════════════════════════════════════════════════════════════
-- 5. SEGUROS (5)
-- ══════════════════════════════════════════════════════════════
INSERT INTO Seguro (IdSeguro, Nome, Descricao, ValorDiaria) VALUES
(1, 'Seguro Básico',          'Cobertura contra terceiros e danos parciais',                           15.90),
(2, 'Seguro Completo',        'Cobertura total: colisão, roubo, terceiros e assistência 24h',          34.90),
(3, 'Seguro contra Roubo',    'Proteção exclusiva contra roubo e furto do veículo',                    19.90),
(4, 'Seguro Vidros e Faróis', 'Cobertura para vidros, retrovisores, faróis e lanternas',               12.50),
(5, 'Seguro Premium',         'Cobertura completa + carro reserva + guincho ilimitado + APP ocupantes', 49.90);

-- ══════════════════════════════════════════════════════════════
-- 6. LOCAÇÕES (12) — DATAS RELATIVAS a CURDATE()
--
-- FINALIZADAS (6): espalhadas nos últimos 6 meses para os gráficos
-- ATIVAS (2): devolvem nos próximos dias (em dia)
-- ATRASADAS (2): venceram há dias (multa + alertas)
-- AGENDADAS (2): começam no futuro
-- ══════════════════════════════════════════════════════════════

-- Finalizada 1: ~1 mês atrás, 7 dias, sem atraso
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal, IdPromocao, Status) VALUES
(1, 1, 2,
 DATE_SUB(CURDATE(), INTERVAL 35 DAY),
 DATE_SUB(CURDATE(), INTERVAL 28 DAY),
 DATE_SUB(CURDATE(), INTERVAL 28 DAY),
 1410.60, 1410.60, 1, 'Finalizada');

-- Finalizada 2: ~2 meses atrás, 7 dias, 3 dias de atraso
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal, IdPromocao, Status) VALUES
(2, 2, 3,
 DATE_SUB(CURDATE(), INTERVAL 70 DAY),
 DATE_SUB(CURDATE(), INTERVAL 63 DAY),
 DATE_SUB(CURDATE(), INTERVAL 60 DAY),
 839.30, 1328.85, 2, 'Finalizada');

-- Finalizada 3: ~3 meses atrás, 7 dias, sem atraso
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal, Status) VALUES
(3, 5, 2,
 DATE_SUB(CURDATE(), INTERVAL 100 DAY),
 DATE_SUB(CURDATE(), INTERVAL 93 DAY),
 DATE_SUB(CURDATE(), INTERVAL 93 DAY),
 1643.60, 1643.60, 'Finalizada');

-- Finalizada 4: ~4 meses atrás
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal, IdPromocao, Status) VALUES
(4, 7, 4,
 DATE_SUB(CURDATE(), INTERVAL 130 DAY),
 DATE_SUB(CURDATE(), INTERVAL 123 DAY),
 DATE_SUB(CURDATE(), INTERVAL 123 DAY),
 689.30, 689.30, 4, 'Finalizada');

-- Finalizada 5: ~5 meses atrás
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal, Status) VALUES
(5, 8, 3,
 DATE_SUB(CURDATE(), INTERVAL 160 DAY),
 DATE_SUB(CURDATE(), INTERVAL 150 DAY),
 DATE_SUB(CURDATE(), INTERVAL 150 DAY),
 899.00, 899.00, 'Finalizada');

-- Finalizada 6: ~6 meses atrás
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal, IdPromocao, Status) VALUES
(6, 9, 2,
 DATE_SUB(CURDATE(), INTERVAL 180 DAY),
 DATE_SUB(CURDATE(), INTERVAL 170 DAY),
 DATE_SUB(CURDATE(), INTERVAL 170 DAY),
 1874.00, 1874.00, 5, 'Finalizada');

-- ATIVA 1: começou há 3 dias, devolve em 5 dias (EM DIA)
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, IdPromocao, Status) VALUES
(7, 1, 2,
 DATE_SUB(CURDATE(), INTERVAL 3 DAY),
 DATE_ADD(CURDATE(), INTERVAL 5 DAY),
 1993.20, 1, 'Ativa');

-- ATRASADA 1: venceu há 8 dias (multa visível)
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, Status) VALUES
(8, 3, 3,
 DATE_SUB(CURDATE(), INTERVAL 20 DAY),
 DATE_SUB(CURDATE(), INTERVAL 8 DAY),
 1823.80, 'Atrasada');

-- ATRASADA 2: venceu há 15 dias (multa maior)
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, IdPromocao, Status) VALUES
(9, 4, 2,
 DATE_SUB(CURDATE(), INTERVAL 30 DAY),
 DATE_SUB(CURDATE(), INTERVAL 15 DAY),
 3892.20, 5, 'Atrasada');

-- ATIVA 2: começou há 2 dias, devolve em 8 dias (EM DIA)
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, Status) VALUES
(10, 6, 4,
 DATE_SUB(CURDATE(), INTERVAL 2 DAY),
 DATE_ADD(CURDATE(), INTERVAL 8 DAY),
 3098.00, 'Ativa');

-- AGENDADA 1: começa em 3 dias
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, Status) VALUES
(11, 8, 2,
 DATE_ADD(CURDATE(), INTERVAL 3 DAY),
 DATE_ADD(CURDATE(), INTERVAL 10 DAY),
 839.30, 'Agendada');

-- AGENDADA 2: começa em 15 dias
INSERT INTO Locacao (IdLocacao, IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, IdPromocao, Status) VALUES
(12, 9, 3,
 DATE_ADD(CURDATE(), INTERVAL 15 DAY),
 DATE_ADD(CURDATE(), INTERVAL 22 DAY),
 1593.60, 2, 'Agendada');

-- ══════════════════════════════════════════════════════════════
-- 7. LOCAÇÃO ↔ VEÍCULO
-- ══════════════════════════════════════════════════════════════
INSERT INTO LocacaoVeiculo (IdLocacao, IdVeiculo, ValorDiaria) VALUES
(1,  1, 189.90), (2,  3, 119.90), (3,  6, 199.90), (4,  5, 109.90),
(5,  8,  89.90), (6,  1, 189.90), (7,  1, 189.90), (8,  2, 149.90),
(9,  4, 229.90), (10, 9, 289.90), (11, 3, 119.90), (12, 6, 199.90);

-- ══════════════════════════════════════════════════════════════
-- 8. LOCAÇÃO ↔ SEGURO
-- ══════════════════════════════════════════════════════════════
INSERT INTO LocacaoSeguro (IdLocacao, IdSeguro) VALUES
(1, 1), (3, 2), (7, 2), (8, 1), (9, 5), (10, 3), (12, 2);

-- ══════════════════════════════════════════════════════════════
-- 9. CÁLCULOS DE ALUGUEL
-- ══════════════════════════════════════════════════════════════
INSERT INTO CalculoAluguel (IdLocacao, Diarias, ValorDiarias, ValorSeguro, ValorPromocao, MultaAtraso, ValorTotal) VALUES
(1,   7, 1329.30, 111.30, -30.00,   0.00, 1410.60),
(2,   7,  839.30,   0.00, -50.00, 539.55, 1328.85),
(3,   7, 1399.30, 244.30,   0.00,   0.00, 1643.60),
(4,   7,  769.30,   0.00, -80.00,   0.00,  689.30),
(5,  10,  899.00,   0.00,   0.00,   0.00,  899.00),
(6,  10, 1899.00,   0.00, -25.00,   0.00, 1874.00),
(7,   8, 1519.20, 279.20, -30.00,   0.00, 1768.40),
(8,  12, 1798.80, 190.80,   0.00,   0.00, 1989.60),
(9,  15, 3448.50, 748.50, -25.00,   0.00, 4172.00),
(10, 10, 2899.00, 199.00,   0.00,   0.00, 3098.00),
(11,  7,  839.30,   0.00,   0.00,   0.00,  839.30),
(12,  7, 1399.30, 244.30, -50.00,   0.00, 1593.60);

-- ══════════════════════════════════════════════════════════════
-- 10. CONTRATOS
-- ══════════════════════════════════════════════════════════════
INSERT INTO Contrato (IdLocacao, NumeroContrato) VALUES
(1,  'LOC-2025-00001'), (2,  'LOC-2025-00002'), (3,  'LOC-2025-00003'),
(4,  'LOC-2025-00004'), (5,  'LOC-2025-00005'), (6,  'LOC-2025-00006'),
(7,  'LOC-2025-00007'), (8,  'LOC-2025-00008'), (9,  'LOC-2025-00009'),
(10, 'LOC-2025-00010'), (11, 'AGD-2025-00011'), (12, 'AGD-2025-00012');

-- ══════════════════════════════════════════════════════════════
-- 11. SINISTROS
-- ══════════════════════════════════════════════════════════════
INSERT INTO Sinistro (IdVeiculo, IdLocacao, Tipo, Descricao, DataOcorrencia, Custo) VALUES
(7, NULL, 'Manutencao', 'Suspensão dianteira com problema na revisão de 40.000 km.', DATE_SUB(NOW(), INTERVAL 20 DAY), 1850.00),
(2, 8,    'Batida',     'Colisão traseira leve em estacionamento. Para-choque amassado.', DATE_SUB(NOW(), INTERVAL 5 DAY), 2300.00);

-- ══════════════════════════════════════════════════════════════
-- 12. ALERTAS DE ATRASO
-- ══════════════════════════════════════════════════════════════
INSERT INTO AlertaAtraso (IdLocacao, Visualizado) VALUES (8, 0), (9, 0);

-- ══════════════════════════════════════════════════════════════
-- 13. LOG DE AUDITORIA
-- ══════════════════════════════════════════════════════════════
INSERT INTO LogAuditoria (CpfUsuario, Acao, TabelaAfetada, IdRegistro, Detalhes, DataHora) VALUES
('529.982.247-25', 'INSERT', 'Cliente',      1, 'Cadastro: Marcos Vinícius Pereira',          DATE_SUB(NOW(), INTERVAL 60 DAY)),
('529.982.247-25', 'INSERT', 'Veiculo',      1, 'Cadastro: BRA-2E19 Toyota Corolla',          DATE_SUB(NOW(), INTERVAL 90 DAY)),
('111.444.777-35', 'INSERT', 'Locacao',      1, 'Nova locação. Cliente=1, Veículo=1',         DATE_SUB(NOW(), INTERVAL 35 DAY)),
('347.066.120-98', 'INSERT', 'Locacao',      2, 'Nova locação. Cliente=2, Veículo=3',         DATE_SUB(NOW(), INTERVAL 70 DAY)),
('111.444.777-35', 'UPDATE', 'Locacao',      1, 'Devolução registrada. Valor final: 1410.60', DATE_SUB(NOW(), INTERVAL 28 DAY)),
('529.982.247-25', 'INSERT', 'Sinistro',     1, 'Tipo=Manutencao, Veículo=7',                 DATE_SUB(NOW(), INTERVAL 20 DAY)),
('693.549.290-44', 'INSERT', 'Locacao',     10, 'Nova locação. Cliente=6, Veículo=9',         DATE_SUB(NOW(), INTERVAL 2 DAY)),
('529.982.247-25', 'UPDATE', 'Funcionario',  5, 'Desativado',                                  DATE_SUB(NOW(), INTERVAL 10 DAY)),
('529.982.247-25', 'UPDATE', 'Cliente',     10, 'Desativado',                                  DATE_SUB(NOW(), INTERVAL 10 DAY));

