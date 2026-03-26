CREATE TABLE LocacaoSeguro (
    IdLocacaoSeguro INT AUTO_INCREMENT PRIMARY KEY,
    IdLocacao INT NOT NULL,
    IdSeguro INT NOT NULL,

    CONSTRAINT FK_LocacaoSeguro_Locacao
        FOREIGN KEY (IdLocacao) REFERENCES Locacao(IdLocacao),

    CONSTRAINT FK_LocacaoSeguro_Seguro
        FOREIGN KEY (IdSeguro) REFERENCES Seguro(IdSeguro)
);