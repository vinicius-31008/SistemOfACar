<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id       = (int)$_POST['id'];
$nome     = trim($_POST['nome']);
$cargo    = trim($_POST['cargo']);
$cpf      = trim($_POST['cpf']);
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$senha    = trim($_POST['senha'] ?? '');
if ($senha !== '') {
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $conexao->prepare("UPDATE Funcionario SET Nome=?, Cargo=?, CPF=?, Telefone=?, Email=?, Senha=? WHERE IdFuncionario=?");
    $stmt->bind_param("ssssssi", $nome, $cargo, $cpf, $telefone, $email, $hash, $id);
} else {
    $stmt = $conexao->prepare("UPDATE Funcionario SET Nome=?, Cargo=?, CPF=?, Telefone=?, Email=? WHERE IdFuncionario=?");
    $stmt->bind_param("sssssi", $nome, $cargo, $cpf, $telefone, $email, $id);
}
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Funcionario', $id, "Alteração: $nome");
header("Location: buscarFuncionario.php?msg=ok");
exit();
