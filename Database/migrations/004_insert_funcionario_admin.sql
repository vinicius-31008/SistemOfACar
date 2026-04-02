INSERT INTO Funcionario (
    Nome, CPF, Senha, Cargo, Telefone, Email, Ativo, DataAdmissao
) VALUES (
    'Administrador do Sistema',
    '00000000000',
    'admin123',
    'Gerente',
    '(11) 99999-0000',
    'admin@locadora.com',
    TRUE,
    CURDATE()
);
