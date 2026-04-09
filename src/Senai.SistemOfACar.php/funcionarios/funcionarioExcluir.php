<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conexao->prepare("UPDATE Funcionario SET Ativo = 0 WHERE IdFuncionario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    registrarAuditoria($conexao, 'UPDATE', 'Funcionario', $id, "Desativado");
}
header("Location: buscarFuncionario.php?msg=ok");
exit();
