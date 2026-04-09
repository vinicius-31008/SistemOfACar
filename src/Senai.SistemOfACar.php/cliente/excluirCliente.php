<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conexao->prepare("UPDATE Cliente SET Ativo = 0 WHERE IdCliente = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    registrarAuditoria($conexao, 'UPDATE', 'Cliente', $id, "Desativado");
}
header("Location: consultaLoteClientes.php?msg=ok");
exit();
