<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin();
$idVeiculo       = (int)($_POST['IdVeiculo'] ?? 0);
$idLocacao       = !empty($_POST['IdLocacao']) ? (int)$_POST['IdLocacao'] : null;
$tipo            = trim($_POST['Tipo'] ?? '');
$dataOcorrencia  = str_replace('T', ' ', trim($_POST['DataOcorrencia'] ?? ''));
$descricao       = trim($_POST['Descricao'] ?? '');
$custo           = (isset($_POST['Custo']) && $_POST['Custo'] !== '') ? (float)$_POST['Custo'] : null;
$novoStatus      = trim($_POST['NovoStatus'] ?? '');
$origem          = trim($_POST['origem'] ?? '');
$idLocacaoOrigem = (int)($_POST['idLocacaoOrigem'] ?? 0);

$erros = [];
$stmtV = $conexao->prepare("SELECT IdVeiculo FROM Veiculo WHERE IdVeiculo = ?");
$stmtV->bind_param("i", $idVeiculo);
$stmtV->execute();
if (!$stmtV->get_result()->fetch_assoc()) $erros[] = "Selecione um veículo válido.";
if (!in_array($tipo, ['Batida', 'Manutencao', 'Roubo', 'Revisao'], true)) $erros[] = "Tipo de ocorrência inválido.";
$dt = DateTime::createFromFormat('Y-m-d H:i', $dataOcorrencia) ?: DateTime::createFromFormat('Y-m-d H:i:s', $dataOcorrencia);
if (!$dt) $erros[] = "Data/hora da ocorrência inválida.";
if (mb_strlen($descricao) < 3) $erros[] = "Descreva a ocorrência.";
if ($custo !== null && $custo < 0) $erros[] = "Custo não pode ser negativo.";
if ($idLocacao) {
    // A locação vinculada precisa ser deste veículo
    $stmtL = $conexao->prepare("SELECT 1 FROM LocacaoVeiculo WHERE IdLocacao = ? AND IdVeiculo = ?");
    $stmtL->bind_param("ii", $idLocacao, $idVeiculo);
    $stmtL->execute();
    if (!$stmtL->get_result()->fetch_assoc()) $erros[] = "A locação selecionada não é deste veículo.";
}
if (!empty($erros)) {
    $volta = "cadastroSinistro.php" . ($idLocacaoOrigem ? "?id=$idLocacaoOrigem" . ($origem === 'devolucao' ? "&origem=devolucao" : "") : "");
    redirecionarComErro($volta, $erros);
}

$stmt = $conexao->prepare("INSERT INTO Sinistro (IdVeiculo, IdLocacao, Tipo, Descricao, DataOcorrencia, Custo) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iisssd", $idVeiculo, $idLocacao, $tipo, $descricao, $dataOcorrencia, $custo);
$stmt->execute();
$idSinistro = $conexao->insert_id;

if ($novoStatus !== '' && in_array($novoStatus, ['Manutencao', 'Disponivel'])) {
    $stmtU = $conexao->prepare("UPDATE Veiculo SET Status = ? WHERE IdVeiculo = ?");
    $stmtU->bind_param("si", $novoStatus, $idVeiculo);
    $stmtU->execute();
}

registrarAuditoria($conexao, 'INSERT', 'Sinistro', $idSinistro, "Tipo=$tipo, Veículo=$idVeiculo");

if ($origem === 'devolucao' && $idLocacaoOrigem) {
    header("Location: ../locacao/contrato.php?id=$idLocacaoOrigem&msg=devolvido");
} else {
    header("Location: buscarSinistro.php?msg=ok");
}
exit();
