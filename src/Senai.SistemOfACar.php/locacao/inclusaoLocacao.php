<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin();

$idCliente      = (int)$_POST['IdCliente'];
$idFuncionario  = (int)$_POST['IdFuncionario'];
$idVeiculo      = (int)$_POST['IdVeiculo'];
$dataInicio     = $_POST['DataInicio'];
$dataFim        = $_POST['DataFimPrevista'];
$valorPrevisto  = (float)$_POST['ValorPrevisto'];
$idSeguro       = !empty($_POST['IdSeguro']) ? (int)$_POST['IdSeguro'] : null;
$idPromocao     = !empty($_POST['IdPromocao']) ? (int)$_POST['IdPromocao'] : null;

$erros = [];

// Regras de negócio: datas
if ($e = validarDatasLocacao($dataInicio, $dataFim)) $erros[] = $e;

// Regras de negócio: status ativo
if (!verificarAtivo($conexao, 'Cliente', 'IdCliente', $idCliente)) $erros[] = "Este cliente está desativado. Não é possível criar locação.";
if (!verificarAtivo($conexao, 'Funcionario', 'IdFuncionario', $idFuncionario)) $erros[] = "Este funcionário está desativado.";

// Veículo disponível
$stmtCheck = $conexao->prepare("SELECT Status FROM Veiculo WHERE IdVeiculo = ? AND Status = 'Disponivel' AND Ativo = 1");
$stmtCheck->bind_param("i", $idVeiculo);
$stmtCheck->execute();
if ($stmtCheck->get_result()->num_rows === 0) $erros[] = "Veículo não está disponível ou está desativado.";

if (!empty($erros)) redirecionarComErro("cadastroLocacao.php", $erros);

$diarias = max(1, (int)ceil((strtotime($dataFim) - strtotime($dataInicio)) / 86400));

// Inserir locação
$stmt = $conexao->prepare("INSERT INTO Locacao (IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, IdPromocao, Status) VALUES (?,?,?,?,?,?,'Ativa')");
$stmt->bind_param("iissdi", $idCliente, $idFuncionario, $dataInicio, $dataFim, $valorPrevisto, $idPromocao);
$stmt->execute();
$idLocacao = $conexao->insert_id;

// Vincular veículo
$stmtV = $conexao->prepare("SELECT ValorDiaria FROM Veiculo WHERE IdVeiculo = ?");
$stmtV->bind_param("i", $idVeiculo);
$stmtV->execute();
$valorDiaria = (float)$stmtV->get_result()->fetch_assoc()['ValorDiaria'];

$stmt2 = $conexao->prepare("INSERT INTO LocacaoVeiculo (IdLocacao, IdVeiculo, ValorDiaria) VALUES (?, ?, ?)");
$stmt2->bind_param("iid", $idLocacao, $idVeiculo, $valorDiaria);
$stmt2->execute();

$stmtUV = $conexao->prepare("UPDATE Veiculo SET Status = 'Alugado' WHERE IdVeiculo = ?");
$stmtUV->bind_param("i", $idVeiculo);
$stmtUV->execute();

// Seguro
$valorSeguro = 0;
if ($idSeguro) {
    $stmt3 = $conexao->prepare("INSERT INTO LocacaoSeguro (IdLocacao, IdSeguro) VALUES (?, ?)");
    $stmt3->bind_param("ii", $idLocacao, $idSeguro);
    $stmt3->execute();
    $stmtS = $conexao->prepare("SELECT ValorDiaria FROM Seguro WHERE IdSeguro = ?");
    $stmtS->bind_param("i", $idSeguro);
    $stmtS->execute();
    $valorSeguro = (float)$stmtS->get_result()->fetch_assoc()['ValorDiaria'] * $diarias;
}

// Promoção
$valorPromo = 0;
if ($idPromocao) {
    $stmtP = $conexao->prepare("SELECT Tipo, Valor FROM Promocao WHERE IdPromocao = ?");
    $stmtP->bind_param("i", $idPromocao);
    $stmtP->execute();
    $prom = $stmtP->get_result()->fetch_assoc();
    $valorPromo = $prom['Tipo'] === 'Desconto' ? -(float)$prom['Valor'] : (float)$prom['Valor'];
}

// Cálculo
$valorDiarias = $valorDiaria * $diarias;
$valorTotal   = max(0, $valorDiarias + $valorSeguro + $valorPromo);
$stmt4 = $conexao->prepare("INSERT INTO CalculoAluguel (IdLocacao, Diarias, ValorDiarias, ValorSeguro, ValorPromocao, MultaAtraso, ValorTotal) VALUES (?,?,?,?,?,0,?)");
$stmt4->bind_param("iidddd", $idLocacao, $diarias, $valorDiarias, $valorSeguro, $valorPromo, $valorTotal);
$stmt4->execute();

// Contrato
$numeroContrato = 'LOC-' . date('Y') . '-' . str_pad($idLocacao, 5, '0', STR_PAD_LEFT);
$stmt5 = $conexao->prepare("INSERT INTO Contrato (IdLocacao, NumeroContrato) VALUES (?, ?)");
$stmt5->bind_param("is", $idLocacao, $numeroContrato);
$stmt5->execute();

registrarAuditoria($conexao, 'INSERT', 'Locacao', $idLocacao, "Nova locação. Cliente=$idCliente, Veículo=$idVeiculo, Valor=$valorTotal");

header("Location: contrato.php?id=$idLocacao");
exit();
