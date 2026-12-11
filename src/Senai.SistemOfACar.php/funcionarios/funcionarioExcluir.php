<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id && $id === idFuncionarioLogado($conexao)) {
    redirecionarComErro("buscarFuncionario.php", ["Você não pode desativar a sua própria conta."]);
}
if ($id) {
    $stmt = $conexao->prepare("UPDATE Funcionario SET Ativo = 0 WHERE IdFuncionario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    registrarAuditoria($conexao, 'UPDATE', 'Funcionario', $id, "Desativado");
}
header("Location: buscarFuncionario.php?msg=ok");
exit();
