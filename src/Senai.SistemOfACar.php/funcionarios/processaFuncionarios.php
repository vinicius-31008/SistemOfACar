<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$nome         = trim($_POST['nome']);
$cpf          = trim($_POST['cpf']);
$cargo        = trim($_POST['cargo']);
$telefone     = trim($_POST['telefone'] ?? '');
$email        = trim($_POST['email'] ?? '');
$dataAdmissao = $_POST['dataAdmissao'] ?? date('Y-m-d');
$senha        = password_hash(trim($_POST['senha']), PASSWORD_DEFAULT);
$stmt = $conexao->prepare("INSERT INTO Funcionario (Nome, CPF, Senha, Cargo, Telefone, Email, Ativo, DataAdmissao) VALUES (?,?,?,?,?,?,1,?)");
$stmt->bind_param("sssssss", $nome, $cpf, $senha, $cargo, $telefone, $email, $dataAdmissao);
if ($stmt->execute()) {
    registrarAuditoria($conexao, 'INSERT', 'Funcionario', $conexao->insert_id, "Cadastro: $nome ($cpf)");
    header("Location: buscarFuncionario.php?msg=ok");
} else {
    header("Location: cadastroFuncionario.php?erro=" . urlencode($conexao->error));
}
exit();
