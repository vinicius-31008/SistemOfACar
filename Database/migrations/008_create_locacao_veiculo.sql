CREATE TABLE LocacaoVeiculo (
    IdLocacaoVeiculo INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL,
    IdVeiculo INT NOT NULL,
    ValorDiaria DECIMAL(10,2) NOT NULL,

    CONSTRAINT FK_LocacaoVeiculo_Locacao
        FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao),

    CONSTRAINT FK_LocacaoVeiculo_Veiculo
        FOREIGN KEY (IdVeiculo) REFERENCES Veiculo(IdVeiculo)
);