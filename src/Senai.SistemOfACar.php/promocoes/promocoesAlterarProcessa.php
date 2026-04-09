<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id         = (int)$_POST['id'];
$descricao  = trim($_POST['descricao']);
$tipo       = trim($_POST['tipo']);
$valor      = (float)$_POST['valor'];
$dataInicio = $_POST['dataInicio'];
$dataFim    = $_POST['dataFim'];
$ativa      = (int)$_POST['ativa'];
$stmt = $conexao->prepare("UPDATE Promocao SET Descricao=?, Tipo=?, Valor=?, DataInicio=?, DataFim=?, Ativa=? WHERE IdPromocao=?");
$stmt->bind_param("ssdssii", $descricao, $tipo, $valor, $dataInicio, $dataFim, $ativa, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Promocao', $id, "Alteração: $descricao");
header("Location: buscarPromocoes.php?msg=ok");
exit();
