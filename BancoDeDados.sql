-- =====================================================
-- BANCO DE DADOS: sistemOfACar
-- MySQL
-- =====================================================

-- =========================
-- TABELA: CLIENTE
-- =========================
CREATE DATABASE sistemOfACar;

USE sistemOfACar;

    CREATE TABLE Cliente (
        IdCliente INT AUTO_INCREMENT PRIMARY KEY,
        Nome VARCHAR(150) NOT NULL,
        CPF VARCHAR(14) NOT NULL UNIQUE,
        CNH VARCHAR(20) NOT NULL,
        DataNascimento DATE,
        Telefone VARCHAR(20),
        Email VARCHAR(150),
        Endereco VARCHAR(255),
        Ativo BOOLEAN DEFAULT TRUE,
        DataCadastro DATETIME DEFAULT CURRENT_TIMESTAMP
    );

-- =========================
-- TABELA: FUNCIONARIO
-- =========================
CREATE TABLE Funcionario (
    IdFuncionario INT AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(150) NOT NULL,
    CPF VARCHAR(14) NOT NULL UNIQUE,
    Cargo VARCHAR(100),
    Telefone VARCHAR(20),
    Email VARCHAR(150),
    Ativo BOOLEAN DEFAULT TRUE,
    DataAdmissao DATE
);

-- =========================
-- TABELA: VEICULO
-- =========================
CREATE TABLE Veiculo (
    IdVeiculo INT AUTO_INCREMENT PRIMARY KEY,
    Placa VARCHAR(10) NOT NULL UNIQUE,
    Marca VARCHAR(100) NOT NULL,
    Modelo VARCHAR(100) NOT NULL,
    Ano INT NOT NULL,
    Cor VARCHAR(50),
    Categoria VARCHAR(50),
    ValorDiaria DECIMAL(10,2) NOT NULL,
    QuilometragemAtual INT DEFAULT 0,
    Status ENUM('Disponivel','Alugado','Manutencao') DEFAULT 'Disponivel',
    Ativo BOOLEAN DEFAULT TRUE
);

-- =========================
-- TABELA: PROMOCAO / REAJUSTE
-- =========================
CREATE TABLE Promocao (
    IdPromocao INT AUTO_INCREMENT PRIMARY KEY,
    Descricao VARCHAR(255),
    Tipo ENUM('Desconto','Acrescimo') NOT NULL,
    Valor DECIMAL(10,2) NOT NULL,
    DataInicio DATE,
    DataFim DATE,
    Ativa BOOLEAN DEFAULT TRUE
);

-- =========================
-- TABELA: LOCACAO
-- =========================
CREATE TABLE Locacao (
    IdLocacao INT AUTO_INCREMENT PRIMARY KEY,
    IdCliente INT NOT NULL,
    IdFuncionario INT NOT NULL,
    DataInicio DATETIME NOT NULL,
    DataFimPrevista DATETIME NOT NULL,
    DataFimReal DATETIME,
    Status ENUM('Ativa','Finalizada','Atrasada','Cancelada') DEFAULT 'Ativa',
    ValorPrevisto DECIMAL(10,2),
    ValorFinal DECIMAL(10,2),
    CONSTRAINT FK_Locacao_Cliente FOREIGN KEY (IdCliente) REFERENCES Cliente(IdCliente),
    CONSTRAINT FK_Locacao_Funcionario FOREIGN KEY (IdFuncionario) REFERENCES Funcionario(IdFuncionario)
);

-- =========================
-- TABELA: LOCACAO_VEICULO
-- =========================
CREATE TABLE LocacaoVeiculo (
    IdLocacaoVeiculo INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL,
    IdVeiculo INT NOT NULL,
    ValorDiaria DECIMAL(10,2) NOT NULL,
    KmInicial INT,
    KmFinal INT,
    CONSTRAINT FK_LocacaoVeiculo_Locacao FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao),
    CONSTRAINT FK_LocacaoVeiculo_Veiculo FOREIGN KEY (IdVeiculo) REFERENCES Veiculo(IdVeiculo)
);

-- =========================
-- TABELA: AGENDAMENTO (RESERVA)
-- =========================
CREATE TABLE Agendamento (
    IdAgendamento INT AUTO_INCREMENT PRIMARY KEY,
    IdCliente INT NOT NULL,
    IdVeiculo INT NOT NULL,
    DataInicio DATETIME NOT NULL,
    DataFim DATETIME NOT NULL,
    Status ENUM('Reservado','Convertido','Cancelado') DEFAULT 'Reservado',
    CONSTRAINT FK_Agendamento_Cliente FOREIGN KEY (IdCliente) REFERENCES Cliente(IdCliente),
    CONSTRAINT FK_Agendamento_Veiculo FOREIGN KEY (IdVeiculo) REFERENCES Veiculo(IdVeiculo)
);

-- =========================
-- TABELA: SINISTRO / OCORRENCIA
-- =========================
CREATE TABLE Sinistro (
    IdSinistro INT AUTO_INCREMENT PRIMARY KEY,
    IdVeiculo INT NOT NULL,
    IdLocacao INT,
    Tipo ENUM('Batida','Manutencao','Roubo','Revisao') NOT NULL,
    Descricao TEXT,
    DataOcorrencia DATETIME NOT NULL,
    Custo DECIMAL(10,2),
    CONSTRAINT FK_Sinistro_Veiculo FOREIGN KEY (IdVeiculo) REFERENCES Veiculo(IdVeiculo),
    CONSTRAINT FK_Sinistro_Locacao FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao)
);

-- =========================
-- TABELA: SEGURO
-- =========================
CREATE TABLE Seguro (
    IdSeguro INT AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    Descricao VARCHAR(255),
    ValorDiaria DECIMAL(10,2) NOT NULL
);

-- =========================
-- TABELA: LOCACAO_SEGURO
-- =========================
CREATE TABLE LocacaoSeguro (
    IdLocacaoSeguro INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL,
    IdSeguro INT NOT NULL,
    CONSTRAINT FK_LocacaoSeguro_Locacao FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao),
    CONSTRAINT FK_LocacaoSeguro_Seguro FOREIGN KEY (IdSeguro) REFERENCES Seguro(IdSeguro)
);

-- =========================
-- TABELA: ALERTA DE ATRASO
-- =========================
CREATE TABLE AlertaAtraso (
    IdAlerta INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL,
    DataAlerta DATETIME DEFAULT CURRENT_TIMESTAMP,
    Visualizado BOOLEAN DEFAULT FALSE,
    CONSTRAINT FK_Alerta_Locacao FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao)
);

-- =========================
-- TABELA: CALCULO DO ALUGUEL (HISTORICO)
-- =========================
CREATE TABLE CalculoAluguel (
    IdCalculo INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL,
    Diarias INT NOT NULL,
    ValorDiarias DECIMAL(10,2),
    ValorSeguro DECIMAL(10,2),
    ValorPromocao DECIMAL(10,2),
    MultaAtraso DECIMAL(10,2),
    ValorTotal DECIMAL(10,2),
    DataCalculo DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT FK_Calculo_Locacao FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao)
);

-- =========================
-- TABELA: CONTRATO
-- =========================
CREATE TABLE Contrato (
    IdContrato INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL UNIQUE,
    NumeroContrato VARCHAR(50) NOT NULL,
    DataGeracao DATETIME DEFAULT CURRENT_TIMESTAMP,
    CaminhoArquivo VARCHAR(255),
    CONSTRAINT FK_Contrato_Locacao FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao)
);