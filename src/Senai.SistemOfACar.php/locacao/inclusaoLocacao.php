<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: cadastroLocacao.php"); exit(); }

$idCliente      = (int)($_POST['IdCliente'] ?? 0);
$idFuncionario  = idFuncionarioLogado($conexao);
$idVeiculo      = (int)($_POST['IdVeiculo'] ?? 0);
$dataInicio     = trim($_POST['DataInicio'] ?? '');
$dataFim        = trim($_POST['DataFimPrevista'] ?? '');
$idSeguro       = !empty($_POST['IdSeguro']) ? (int)$_POST['IdSeguro'] : null;
$idPromocao     = !empty($_POST['IdPromocao']) ? (int)$_POST['IdPromocao'] : null;

$erros = [];

// Regras de negócio: datas
if ($e = validarDatasLocacao($dataInicio, $dataFim)) $erros[] = $e;

// Regras de negócio: status ativo
if (!verificarAtivo($conexao, 'Cliente', 'IdCliente', $idCliente)) $erros[] = "Este cliente está desativado. Não é possível criar locação.";
if (!verificarAtivo($conexao, 'Funcionario', 'IdFuncionario', $idFuncionario)) $erros[] = "Este funcionário está desativado.";

// Veículo disponível
$stmtCheck = $conexao->prepare("SELECT ValorDiaria FROM Veiculo WHERE IdVeiculo = ? AND Status = 'Disponivel' AND Ativo = 1");
$stmtCheck->bind_param("i", $idVeiculo);
$stmtCheck->execute();
$veiculo = $stmtCheck->get_result()->fetch_assoc();
if (!$veiculo) $erros[] = "Veículo não está disponível ou está desativado.";
elseif (empty($erros) && veiculoTemConflito($conexao, $idVeiculo, $dataInicio, $dataFim)) $erros[] = "Veículo já possui locação/agendamento nesse período.";

// Seguro
$seguro = null;
if ($idSeguro) {
    $stmtS = $conexao->prepare("SELECT ValorDiaria FROM Seguro WHERE IdSeguro = ?");
    $stmtS->bind_param("i", $idSeguro);
    $stmtS->execute();
    $seguro = $stmtS->get_result()->fetch_assoc();
    if (!$seguro) $erros[] = "Seguro inválido.";
}

// Promoção (precisa estar ativa e vigente)
$prom = null;
if ($idPromocao) {
    $hoje = date('Y-m-d');
    $stmtP = $conexao->prepare("SELECT Tipo, Valor FROM Promocao WHERE IdPromocao = ? AND Ativa = 1 AND DataInicio <= ? AND DataFim >= ?");
    $stmtP->bind_param("iss", $idPromocao, $hoje, $hoje);
    $stmtP->execute();
    $prom = $stmtP->get_result()->fetch_assoc();
    if (!$prom) $erros[] = "Promoção inválida ou fora do período de vigência.";
}

if (!empty($erros)) redirecionarComErro("cadastroLocacao.php", $erros);

// Cálculo (sempre no servidor)
$diarias      = max(1, (int)ceil((strtotime($dataFim) - strtotime($dataInicio)) / 86400));
$valorDiaria  = (float)$veiculo['ValorDiaria'];
$valorDiarias = $valorDiaria * $diarias;
$valorSeguro  = $seguro ? (float)$seguro['ValorDiaria'] * $diarias : 0.0;
$valorPromo   = $prom ? ($prom['Tipo'] === 'Desconto' ? -(float)$prom['Valor'] : (float)$prom['Valor']) : 0.0;
$valorTotal   = max(0, $valorDiarias + $valorSeguro + $valorPromo);

$conexao->begin_transaction();
try {
    // Inserir locação
    $stmt = $conexao->prepare("INSERT INTO Locacao (IdCliente, IdFuncionario, DataInicio, DataFimPrevista, ValorPrevisto, IdPromocao, Status) VALUES (?,?,?,?,?,?,'Ativa')");
    $stmt->bind_param("iissdi", $idCliente, $idFuncionario, $dataInicio, $dataFim, $valorTotal, $idPromocao);
    $stmt->execute();
    $idLocacao = $conexao->insert_id;

    // Vincular veículo
    $stmt2 = $conexao->prepare("INSERT INTO LocacaoVeiculo (IdLocacao, IdVeiculo, ValorDiaria) VALUES (?, ?, ?)");
    $stmt2->bind_param("iid", $idLocacao, $idVeiculo, $valorDiaria);
    $stmt2->execute();

    $stmtUV = $conexao->prepare("UPDATE Veiculo SET Status = 'Alugado' WHERE IdVeiculo = ?");
    $stmtUV->bind_param("i", $idVeiculo);
    $stmtUV->execute();

    // Seguro
    if ($idSeguro) {
        $stmt3 = $conexao->prepare("INSERT INTO LocacaoSeguro (IdLocacao, IdSeguro) VALUES (?, ?)");
        $stmt3->bind_param("ii", $idLocacao, $idSeguro);
        $stmt3->execute();
    }

    // Cálculo
    $stmt4 = $conexao->prepare("INSERT INTO CalculoAluguel (IdLocacao, Diarias, ValorDiarias, ValorSeguro, ValorPromocao, MultaAtraso, ValorTotal) VALUES (?,?,?,?,?,0,?)");
    $stmt4->bind_param("iidddd", $idLocacao, $diarias, $valorDiarias, $valorSeguro, $valorPromo, $valorTotal);
    $stmt4->execute();

    // Contrato
    $numeroContrato = 'LOC-' . date('Y') . '-' . str_pad($idLocacao, 5, '0', STR_PAD_LEFT);
    $stmt5 = $conexao->prepare("INSERT INTO Contrato (IdLocacao, NumeroContrato) VALUES (?, ?)");
    $stmt5->bind_param("is", $idLocacao, $numeroContrato);
    $stmt5->execute();

    $conexao->commit();
} catch (mysqli_sql_exception $e) {
    $conexao->rollback();
    redirecionarComErro("cadastroLocacao.php", ["Não foi possível registrar a locação: " . $e->getMessage()]);
}

registrarAuditoria($conexao, 'INSERT', 'Locacao', $idLocacao, "Nova locação. Cliente=$idCliente, Veículo=$idVeiculo, Valor=$valorTotal");

header("Location: contrato.php?id=$idLocacao");
exit();
