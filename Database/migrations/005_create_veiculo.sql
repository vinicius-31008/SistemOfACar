CREATE TABLE Veiculo (
    IdVeiculo INT AUTO_INCREMENT PRIMARY KEY,
    Placa VARCHAR(10) NOT NULL UNIQUE,
    Marca VARCHAR(100) NOT NULL,
    Modelo VARCHAR(100) NOT NULL,
    Ano INT NOT NULL,
    Cor VARCHAR(50),
    Categoria VARCHAR(50),
    ValorDiaria DECIMAL(10,2) NOT NULL,
    Status ENUM('Disponivel','Alugado','Manutencao') DEFAULT 'Disponivel',
    Ativo BOOLEAN DEFAULT TRUE
);