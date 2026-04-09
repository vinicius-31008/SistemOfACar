<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id          = (int)$_POST['id'];
$nome        = trim($_POST['nome']);
$descricao   = trim($_POST['descricao'] ?? '');
$valorDiaria = (float)$_POST['valorDiaria'];
$stmt = $conexao->prepare("UPDATE Seguro SET Nome=?, Descricao=?, ValorDiaria=? WHERE IdSeguro=?");
$stmt->bind_param("ssdi", $nome, $descricao, $valorDiaria, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Seguro', $id, "Alteração: $nome");
header("Location: buscarSeguro.php?msg=ok");
exit();
