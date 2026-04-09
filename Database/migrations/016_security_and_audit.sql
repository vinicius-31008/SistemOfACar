-- 016: Security & Audit upgrades

-- 1) Remove UNIQUE constraint on Senha FIRST (before expanding, to avoid key-too-long error)
ALTER TABLE Funcionario DROP INDEX Senha;

-- 2) Now expand Senha to hold bcrypt hashes
ALTER TABLE Funcionario MODIFY Senha VARCHAR(255) NOT NULL;

-- 3) Add 'Agendada' to Locacao.Status ENUM
ALTER TABLE Locacao MODIFY Status ENUM('Ativa','Finalizada','Atrasada','Cancelada','Agendada') DEFAULT 'Ativa';

-- 4) Create audit log table
CREATE TABLE IF NOT EXISTS LogAuditoria (
    IdLog INT AUTO_INCREMENT PRIMARY KEY,
    CpfUsuario VARCHAR(14),
    Acao ENUM('INSERT','UPDATE','DELETE') NOT NULL,
    TabelaAfetada VARCHAR(100) NOT NULL,
    IdRegistro INT,
    Detalhes TEXT,
    DataHora DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cpf_usuario (CpfUsuario),
    INDEX idx_tabela (TabelaAfetada),
    INDEX idx_datahora (DataHora)
);

-- 5) Add IdPromocao to Locacao for financial reports
ALTER TABLE Locacao ADD COLUMN IdPromocao INT DEFAULT NULL;
