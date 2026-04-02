<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$idVeiculo       = (int)$_POST['IdVeiculo'];
$idLocacao       = !empty($_POST['IdLocacao']) ? (int)$_POST['IdLocacao'] : null;
$tipo            = $conexao->real_escape_string($_POST['Tipo']);
$dataOcorrencia  = $conexao->real_escape_string($_POST['DataOcorrencia']);
$descricao       = trim($_POST['Descricao']);
$custo           = !empty($_POST['Custo']) ? (float)$_POST['Custo'] : null;
$novoStatus      = $conexao->real_escape_string($_POST['NovoStatus'] ?? '');
$origem          = $conexao->real_escape_string($_POST['origem'] ?? '');
$idLocacaoOrigem = (int)($_POST['idLocacaoOrigem'] ?? 0);

$stmt = $conexao->prepare("INSERT INTO Sinistro (IdVeiculo, IdLocacao, Tipo, Descricao, DataOcorrencia, Custo) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iisssd", $idVeiculo, $idLocacao, $tipo, $descricao, $dataOcorrencia, $custo);
$stmt->execute();

if ($novoStatus) {
    $conexao->query("UPDATE Veiculo SET Status = '$novoStatus' WHERE IdVeiculo = $idVeiculo");
}

if ($origem === 'devolucao' && $idLocacaoOrigem) {
    header("Location: ../locacao/contrato.php?id=$idLocacaoOrigem&msg=devolvido");
} else {
    header("Location: buscarSinistro.php?msg=ok");
}
exit();
