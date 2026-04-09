<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$nome       = trim($_POST['nome']);
$descricao  = trim($_POST['descricao'] ?? '');
$valorDiaria= (float)$_POST['valorDiaria'];
$stmt = $conexao->prepare("INSERT INTO Seguro (Nome, Descricao, ValorDiaria) VALUES (?, ?, ?)");
$stmt->bind_param("ssd", $nome, $descricao, $valorDiaria);
$stmt->execute();
registrarAuditoria($conexao, 'INSERT', 'Seguro', $conexao->insert_id, "Cadastro: $nome");
header("Location: buscarSeguro.php?msg=ok");
exit();
