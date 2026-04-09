<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conexao->prepare("UPDATE Promocao SET Ativa = 0 WHERE IdPromocao = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    registrarAuditoria($conexao, 'UPDATE', 'Promocao', $id, "Desativada");
}
header("Location: buscarPromocoes.php?msg=ok");
exit();
