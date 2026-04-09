<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$idVeiculo       = (int)$_POST['IdVeiculo'];
$idLocacao       = !empty($_POST['IdLocacao']) ? (int)$_POST['IdLocacao'] : null;
$tipo            = trim($_POST['Tipo']);
$dataOcorrencia  = $_POST['DataOcorrencia'];
$descricao       = trim($_POST['Descricao']);
$custo           = !empty($_POST['Custo']) ? (float)$_POST['Custo'] : null;
$novoStatus      = trim($_POST['NovoStatus'] ?? '');
$origem          = trim($_POST['origem'] ?? '');
$idLocacaoOrigem = (int)($_POST['idLocacaoOrigem'] ?? 0);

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
