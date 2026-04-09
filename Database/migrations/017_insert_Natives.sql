-- ============================================================
-- DADOS DE EXEMPLO — System Of A Car
-- Execute após rodar: php Database/migrate.php
-- Senhas dos funcionários: "senha123" (todas com hash bcrypt)
-- ============================================================

USE sistemOfACar;

-- ── 5 Funcionários ──
-- Senha para todos: senha123
-- Hash bcrypt gerado com password_hash('senha123', PASSWORD_DEFAULT)
INSERT INTO Funcionario (Nome, CPF, Senha, Cargo, Telefone, Email, Ativo, DataAdmissao) VALUES
('Carlos Eduardo Silva',   '529.982.247-25', '$2y$10$8KzQYx5q3X5VJ1K2J0XQ5eR7nM3F4wGhI6bP1cD9aE2fH8kL0mN4q', 'Gerente',      '(11) 98765-4321', 'carlos.gerente@locadora.com', 1, '2023-01-15'),
('Ana Paula Oliveira',     '111.444.777-35', '$2y$10$8KzQYx5q3X5VJ1K2J0XQ5eR7nM3F4wGhI6bP1cD9aE2fH8kL0mN4q', 'Funcionario',  '(11) 91234-5678', 'ana.oliveira@locadora.com',   1, '2023-03-20'),
('Roberto Santos Lima',    '347.066.120-98', '$2y$10$8KzQYx5q3X5VJ1K2J0XQ5eR7nM3F4wGhI6bP1cD9aE2fH8kL0mN4q', 'Funcionario',  '(11) 94567-8901', 'roberto.lima@locadora.com',   1, '2023-06-10'),
('Juliana Costa Mendes',   '693.549.290-44', '$2y$10$8KzQYx5q3X5VJ1K2J0XQ5eR7nM3F4wGhI6bP1cD9aE2fH8kL0mN4q', 'Funcionario',  '(11) 97890-1234', 'juliana.mendes@locadora.com', 1, '2024-01-08'),
('Fernando Almeida Rocha', '261.538.460-40', '$2y$10$8KzQYx5q3X5VJ1K2J0XQ5eR7nM3F4wGhI6bP1cD9aE2fH8kL0mN4q', 'Gerente',      '(11) 93456-7890', 'fernando.rocha@locadora.com', 1, '2024-02-14');

-- ── 5 Clientes ──
INSERT INTO Cliente (Nome, CPF, CNH, DataNascimento, Telefone, Email, Endereco, Ativo) VALUES
('Marcos Vinícius Pereira', '412.637.980-10', '04851236789', '1990-05-12', '(11) 99876-5432', 'marcos.pereira@email.com',  'Rua das Flores, 123 - Vila Madalena, SP',       1),
('Camila Rodrigues Souza',  '753.214.860-53', '06298734512', '1988-11-03', '(11) 98765-1234', 'camila.souza@email.com',    'Av. Paulista, 1500 - Bela Vista, SP',            1),
('Lucas Gabriel Ferreira',  '824.195.370-04', '09173456289', '1995-08-22', '(11) 97654-3210', 'lucas.ferreira@email.com',  'Rua Augusta, 800 - Consolação, SP',              1),
('Beatriz Helena Martins',  '936.287.410-72', '07584623190', '1992-02-14', '(11) 96543-2109', 'beatriz.martins@email.com', 'Rua Oscar Freire, 450 - Jardins, SP',            1),
('Pedro Henrique Alves',    '518.463.790-61', '08365147823', '1987-07-30', '(11) 95432-1098', 'pedro.alves@email.com',     'Av. Brasil, 2200 - Jardim América, SP',          1);

-- ── 5 Veículos ──
INSERT INTO Veiculo (Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria, Status, Ativo) VALUES
('ABC-1234', 'Toyota',   'Corolla',  2024, 'Branco',   'Intermediário', 189.90, 'Disponivel', 1),
('DEF-5678', 'Fiat',     'Strada',   2023, 'Vermelho', 'Pickup',        149.90, 'Disponivel', 1),
('GHI-9012', 'VW',       'Polo',     2024, 'Prata',    'Econômico',     119.90, 'Disponivel', 1),
('JKL-3456', 'Hyundai',  'Creta',    2024, 'Preto',    'SUV',           229.90, 'Disponivel', 1),
('MNO-7890', 'Chevrolet','Onix',     2023, 'Cinza',    'Econômico',     109.90, 'Disponivel', 1);

-- ── 5 Promoções ──
INSERT INTO Promocao (Descricao, Tipo, Valor, DataInicio, DataFim, Ativa) VALUES
('Desconto Fim de Semana',        'Desconto',   30.00, '2025-01-01', '2025-12-31', 1),
('Promoção Primeira Locação',     'Desconto',   50.00, '2025-01-01', '2025-12-31', 1),
('Taxa de Alta Temporada',        'Acrescimo',  40.00, '2025-06-01', '2025-08-31', 1),
('Desconto Locação Semanal',      'Desconto',   80.00, '2025-01-01', '2025-12-31', 1),
('Promoção Cliente Fidelidade',   'Desconto',   25.00, '2025-03-01', '2025-12-31', 1);

-- ── 5 Seguros ──
INSERT INTO Seguro (Nome, Descricao, ValorDiaria) VALUES
('Seguro Básico',          'Cobertura contra terceiros e danos parciais',                           15.90),
('Seguro Completo',        'Cobertura total: colisão, roubo, terceiros e assistência 24h',          34.90),
('Seguro contra Roubo',    'Proteção exclusiva contra roubo e furto do veículo',                    19.90),
('Seguro Vidros e Faróis', 'Cobertura para vidros, retrovisores, faróis e lanternas',               12.50),
('Seguro Premium',         'Cobertura completa + carro reserva + guincho ilimitado + APP ocupantes', 49.90);