<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conexao->prepare("UPDATE Veiculo SET Ativo = 0 WHERE IdVeiculo = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    registrarAuditoria($conexao, 'UPDATE', 'Veiculo', $id, "Desativado");
}
header("Location: buscarVeiculo.php?msg=ok");
exit();
