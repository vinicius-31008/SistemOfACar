<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');
$id          = (int)($_POST['id'] ?? 0);
$nome        = trim($_POST['nome'] ?? '');
$descricao   = trim($_POST['descricao'] ?? '');
$valorDiaria = (float)($_POST['valorDiaria'] ?? 0);

$erros = [];
if (mb_strlen($nome) < 3) $erros[] = "Nome do seguro deve ter no mínimo 3 caracteres.";
if ($e = validarValorPositivo($valorDiaria, 'Valor da diária')) $erros[] = $e;
if (!empty($erros)) redirecionarComErro("seguroAlterar.php?id=$id", $erros);
$stmt = $conexao->prepare("UPDATE Seguro SET Nome=?, Descricao=?, ValorDiaria=? WHERE IdSeguro=?");
$stmt->bind_param("ssdi", $nome, $descricao, $valorDiaria, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Seguro', $id, "Alteração: $nome");
header("Location: buscarSeguro.php?msg=ok");
exit();
