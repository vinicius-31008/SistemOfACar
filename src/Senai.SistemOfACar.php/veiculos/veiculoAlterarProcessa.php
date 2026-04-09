<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id          = (int)$_POST['id'];
$placa       = strtoupper(trim($_POST['placa']));
$marca       = trim($_POST['marca']);
$modelo      = trim($_POST['modelo']);
$ano         = (int)$_POST['ano'];
$cor         = trim($_POST['cor']);
$categoria   = trim($_POST['categoria'] ?? '');
$valorDiaria = (float)$_POST['valorDiaria'];
$status      = trim($_POST['status']);
$stmt = $conexao->prepare("UPDATE Veiculo SET Placa=?, Marca=?, Modelo=?, Ano=?, Cor=?, Categoria=?, ValorDiaria=?, Status=? WHERE IdVeiculo=?");
$stmt->bind_param("sssissdsi", $placa, $marca, $modelo, $ano, $cor, $categoria, $valorDiaria, $status, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Veiculo', $id, "Alteração: $placa");
header("Location: buscarVeiculo.php?msg=ok");
exit();
