<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');
$descricao  = trim($_POST['descricao'] ?? '');
$tipo       = trim($_POST['tipo'] ?? '');
$valor      = (float)($_POST['valor'] ?? 0);
$dataInicio = trim($_POST['dataInicio'] ?? '');
$dataFim    = trim($_POST['dataFim'] ?? '');

$erros = [];
if (mb_strlen($descricao) < 3) $erros[] = "Descrição deve ter no mínimo 3 caracteres.";
if (!in_array($tipo, ['Desconto', 'Acrescimo'], true)) $erros[] = "Tipo inválido.";
if ($e = validarValorPositivo($valor, 'Valor')) $erros[] = $e;
if (!dataValida($dataInicio) || !dataValida($dataFim)) $erros[] = "Datas inválidas.";
elseif ($dataFim < $dataInicio) $erros[] = "A data final deve ser igual ou posterior à data inicial.";
if (!empty($erros)) redirecionarComErro("cadastroPromocoes.php", $erros);
$stmt = $conexao->prepare("INSERT INTO Promocao (Descricao, Tipo, Valor, DataInicio, DataFim, Ativa) VALUES (?, ?, ?, ?, ?, 1)");
$stmt->bind_param("ssdss", $descricao, $tipo, $valor, $dataInicio, $dataFim);
$stmt->execute();
registrarAuditoria($conexao, 'INSERT', 'Promocao', $conexao->insert_id, "Cadastro: $descricao");
header("Location: buscarPromocoes.php?msg=ok");
exit();
