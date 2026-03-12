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

    CONSTRAINT FK_Calculo_Locacao
        FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao)
);