<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$idCliente     = (int)$_POST['IdCliente'];
$idFuncionario = (int)$_POST['IdFuncionario'];
$idVeiculo     = (int)$_POST['IdVeiculo'];
$dataInicio    = $_POST['DataInicio'];
$dataFim       = $_POST['DataFimPrevista'];
$valorPrevisto = (float)$_POST['ValorPrevisto'];
$idSeguro      = !empty($_POST['IdSeguro']) ? (int)$_POST['IdSeguro'] : null;
$idPromocao    = !empty($_POST['IdPromocao']) ? (int)$_POST['IdPromocao'] : null;
$diarias       = max(1, (int)ceil((strtotime($dataFim) - strtotime($dataInicio)) / 86400));

$stmt = $conexao->prepare("INSERT INTO Locacao (IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, Status) VALUES (?,?,?,?,?,'Agendada')");
$stmt->bind_param("iissd", $idCliente, $idFuncionario, $dataInicio, $dataFim, $valorPrevisto);
$stmt->execute();
$idLocacao = $conexao->insert_id;

$rv = $conexao->query("SELECT ValorDiaria FROM Veiculo WHERE IdVeiculo = $idVeiculo");
$valorDiaria = (float)$rv->fetch_assoc()['ValorDiaria'];
$stmt2 = $conexao->prepare("INSERT INTO LocacaoVeiculo (IdLocacao, IdVeiculo, ValorDiaria) VALUES (?, ?, ?)");
$stmt2->bind_param("iid", $idLocacao, $idVeiculo, $valorDiaria);
$stmt2->execute();

$valorSeguro = 0;
if ($idSeguro) {
    $stmt3 = $conexao->prepare("INSERT INTO LocacaoSeguro (IdLocacao, IdSeguro) VALUES (?, ?)");
    $stmt3->bind_param("ii", $idLocacao, $idSeguro);
    $stmt3->execute();
    $rs = $conexao->query("SELECT ValorDiaria FROM Seguro WHERE IdSeguro = $idSeguro");
    $valorSeguro = (float)$rs->fetch_assoc()['ValorDiaria'] * $diarias;
}

$valorPromo = 0;
if ($idPromocao) {
    $rp = $conexao->query("SELECT Tipo, Valor FROM Promocao WHERE IdPromocao = $idPromocao");
    $prom = $rp->fetch_assoc();
    $valorPromo = $prom['Tipo'] === 'Desconto' ? -(float)$prom['Valor'] : (float)$prom['Valor'];
}

$valorDiarias = $valorDiaria * $diarias;
$valorTotal   = max(0, $valorDiarias + $valorSeguro + $valorPromo);
$stmt4 = $conexao->prepare("INSERT INTO CalculoAluguel (IdLocacao, Diarias, ValorDiarias, ValorSeguro, ValorPromocao, MultaAtraso, ValorTotal) VALUES (?,?,?,?,?,0,?)");
$stmt4->bind_param("iidddd", $idLocacao, $diarias, $valorDiarias, $valorSeguro, $valorPromo, $valorTotal);
$stmt4->execute();

$numeroContrato = 'AGD-' . date('Y') . '-' . str_pad($idLocacao, 5, '0', STR_PAD_LEFT);
$stmt5 = $conexao->prepare("INSERT INTO Contrato (IdLocacao, NumeroContrato) VALUES (?, ?)");
$stmt5->bind_param("is", $idLocacao, $numeroContrato);
$stmt5->execute();

header("Location: ../locacao/contrato.php?id=$idLocacao");
exit();
