<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$descricao  = trim($_POST['descricao']);
$tipo       = trim($_POST['tipo']);
$valor      = (float)$_POST['valor'];
$dataInicio = $_POST['dataInicio'];
$dataFim    = $_POST['dataFim'];
$stmt = $conexao->prepare("INSERT INTO Promocao (Descricao, Tipo, Valor, DataInicio, DataFim, Ativa) VALUES (?, ?, ?, ?, ?, 1)");
$stmt->bind_param("ssdss", $descricao, $tipo, $valor, $dataInicio, $dataFim);
$stmt->execute();
header("Location: buscarPromocoes.php?msg=ok");
exit();
