<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conexao->prepare("DELETE FROM Seguro WHERE IdSeguro = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    registrarAuditoria($conexao, 'DELETE', 'Seguro', $id, "Excluído");
}
header("Location: buscarSeguro.php?msg=ok");
exit();
