CREATE TABLE Contrato (
    IdContrato INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL UNIQUE,
    NumeroContrato VARCHAR(50) NOT NULL,
    DataGeracao DATETIME DEFAULT CURRENT_TIMESTAMP,
    CaminhoArquivo VARCHAR(255),

    CONSTRAINT FK_Contrato_Locacao
        FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao)
);