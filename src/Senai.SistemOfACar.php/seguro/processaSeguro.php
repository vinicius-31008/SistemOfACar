<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');
$nome       = trim($_POST['nome'] ?? '');
$descricao  = trim($_POST['descricao'] ?? '');
$valorDiaria= (float)($_POST['valorDiaria'] ?? 0);

$erros = [];
if (mb_strlen($nome) < 3) $erros[] = "Nome do seguro deve ter no mínimo 3 caracteres.";
if ($e = validarValorPositivo($valorDiaria, 'Valor da diária')) $erros[] = $e;
if (!empty($erros)) redirecionarComErro("cadastroSeguro.php", $erros);
$stmt = $conexao->prepare("INSERT INTO Seguro (Nome, Descricao, ValorDiaria) VALUES (?, ?, ?)");
$stmt->bind_param("ssd", $nome, $descricao, $valorDiaria);
$stmt->execute();
registrarAuditoria($conexao, 'INSERT', 'Seguro', $conexao->insert_id, "Cadastro: $nome");
header("Location: buscarSeguro.php?msg=ok");
exit();
