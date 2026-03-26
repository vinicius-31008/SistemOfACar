CREATE TABLE Promocao (
    IdPromocao INT AUTO_INCREMENT PRIMARY KEY,
    Descricao VARCHAR(255),
    Tipo ENUM('Desconto','Acrescimo') NOT NULL,
    Valor DECIMAL(10,2) NOT NULL,
    DataInicio DATE,
    DataFim DATE,
    Ativa BOOLEAN DEFAULT TRUE
);