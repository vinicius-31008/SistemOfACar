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

    CONSTRAINT FK_Locacao_Cliente
        FOREIGN KEY (IdCliente) REFERENCES Cliente(IdCliente),

    CONSTRAINT FK_Locacao_Funcionario
        FOREIGN KEY (IdFuncionario) REFERENCES Funcionario(IdFuncionario)
);