<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');
$id         = (int)($_POST['id'] ?? 0);
$descricao  = trim($_POST['descricao'] ?? '');
$tipo       = trim($_POST['tipo'] ?? '');
$valor      = (float)($_POST['valor'] ?? 0);
$dataInicio = trim($_POST['dataInicio'] ?? '');
$dataFim    = trim($_POST['dataFim'] ?? '');
$ativa      = (int)($_POST['ativa'] ?? 1) ? 1 : 0;

$erros = [];
if (mb_strlen($descricao) < 3) $erros[] = "Descrição deve ter no mínimo 3 caracteres.";
if (!in_array($tipo, ['Desconto', 'Acrescimo'], true)) $erros[] = "Tipo inválido.";
if ($e = validarValorPositivo($valor, 'Valor')) $erros[] = $e;
if (!dataValida($dataInicio) || !dataValida($dataFim)) $erros[] = "Datas inválidas.";
elseif ($dataFim < $dataInicio) $erros[] = "A data final deve ser igual ou posterior à data inicial.";
if (!empty($erros)) redirecionarComErro("promocoesAlterar.php?id=$id", $erros);
$stmt = $conexao->prepare("UPDATE Promocao SET Descricao=?, Tipo=?, Valor=?, DataInicio=?, DataFim=?, Ativa=? WHERE IdPromocao=?");
$stmt->bind_param("ssdssii", $descricao, $tipo, $valor, $dataInicio, $dataFim, $ativa, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Promocao', $id, "Alteração: $descricao");
header("Location: buscarPromocoes.php?msg=ok");
exit();
