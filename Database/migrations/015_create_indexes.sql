-- Índices para melhorar performance das buscas
ALTER TABLE Locacao ADD INDEX idx_status (Status);
ALTER TABLE Locacao ADD INDEX idx_data_fim (DataFimPrevista);
ALTER TABLE AlertaAtraso ADD INDEX idx_visualizado (Visualizado);
ALTER TABLE Veiculo ADD INDEX idx_status_veiculo (Status);
ALTER TABLE Cliente ADD INDEX idx_cpf (CPF);
