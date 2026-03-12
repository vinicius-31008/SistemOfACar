CREATE TABLE Sinistro (
    IdSinistro INT AUTO_INCREMENT PRIMARY KEY,
    IdVeiculo INT NOT NULL,
    IdLocacao INT,
    Tipo ENUM('Batida','Manutencao','Roubo','Revisao') NOT NULL,
    Descricao TEXT,
    DataOcorrencia DATETIME NOT NULL,
    Custo DECIMAL(10,2),

    CONSTRAINT FK_Sinistro_Veiculo
        FOREIGN KEY (IdVeiculo) REFERENCES Veiculo(IdVeiculo),

    CONSTRAINT FK_Sinistro_Locacao
        FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao)
);