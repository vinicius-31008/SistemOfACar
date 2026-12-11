<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: ../locacao/buscarLocacao.php"); exit(); }

$idLocacao   = (int)($_POST['IdLocacao'] ?? 0);
$dataFimReal = trim($_POST['DataFimReal'] ?? '');
$temSinistro = (int)($_POST['TemSinistro'] ?? 0);

// Busca a locação no banco (não confia em valores enviados pelo formulário)
$stmt = $conexao->prepare("
    SELECT l.IdLocacao, l.Status, l.DataInicio, l.DataFimPrevista, lv.IdVeiculo,
           ca.ValorTotal, ca.ValorDiarias / NULLIF(ca.Diarias,0) AS ValorDiaria
    FROM Locacao l
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    LEFT JOIN CalculoAluguel ca ON ca.IdLocacao = l.IdLocacao
    WHERE l.IdLocacao = ? AND l.Status IN ('Ativa','Atrasada','Agendada')
    LIMIT 1
");
$stmt->bind_param("i", $idLocacao);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();

if (!$d) {
    header("Location: ../locacao/buscarLocacao.php?erro=" . urlencode("Locação não encontrada ou já finalizada."));
    exit();
}

$idVeiculo = (int)$d['IdVeiculo'];

// Agendamento que ainda não começou: cancela, sem cobrança e sem mexer no veículo
if ($d['Status'] === 'Agendada') {
    $conexao->begin_transaction();
    $stmt = $conexao->prepare("UPDATE Locacao SET Status = 'Cancelada', ValorFinal = 0 WHERE IdLocacao = ?");
    $stmt->bind_param("i", $idLocacao);
    $stmt->execute();
    $stmt2 = $conexao->prepare("UPDATE CalculoAluguel SET ValorTotal = 0 WHERE IdLocacao = ?");
    $stmt2->bind_param("i", $idLocacao);
    $stmt2->execute();
    $conexao->commit();
    registrarAuditoria($conexao, 'UPDATE', 'Locacao', $idLocacao, "Agendamento cancelado");
    header("Location: ../locacao/buscarLocacao.php?msg=cancelado");
    exit();
}

if (!dataValida($dataFimReal) || $dataFimReal < substr($d['DataInicio'], 0, 10)) {
    header("Location: devolucao.php?id=$idLocacao&erro=" . urlencode("Data de devolução inválida (não pode ser anterior ao início da locação)."));
    exit();
}

// Multa: 150% da diária por dia de atraso em relação à data prevista
$diasAtraso  = max(0, (int)ceil((strtotime($dataFimReal) - strtotime(substr($d['DataFimPrevista'], 0, 10))) / 86400));
$multa       = round($diasAtraso * (float)($d['ValorDiaria'] ?? 0) * 1.5, 2);
$valorFinal  = round((float)($d['ValorTotal'] ?? 0) + $multa, 2);

$conexao->begin_transaction();
try {
    $stmt = $conexao->prepare("UPDATE Locacao SET DataFimReal = ?, ValorFinal = ?, Status = 'Finalizada' WHERE IdLocacao = ?");
    $stmt->bind_param("sdi", $dataFimReal, $valorFinal, $idLocacao);
    $stmt->execute();

    $stmt2 = $conexao->prepare("UPDATE CalculoAluguel SET MultaAtraso = ?, ValorTotal = ? WHERE IdLocacao = ?");
    $stmt2->bind_param("ddi", $multa, $valorFinal, $idLocacao);
    $stmt2->execute();

    $stmt3 = $conexao->prepare("UPDATE Veiculo SET Status = 'Disponivel' WHERE IdVeiculo = ? AND Status = 'Alugado'");
    $stmt3->bind_param("i", $idVeiculo);
    $stmt3->execute();

    $stmt4 = $conexao->prepare("UPDATE AlertaAtraso SET Visualizado = 1 WHERE IdLocacao = ?");
    $stmt4->bind_param("i", $idLocacao);
    $stmt4->execute();

    $conexao->commit();
} catch (mysqli_sql_exception $e) {
    $conexao->rollback();
    header("Location: devolucao.php?id=$idLocacao&erro=" . urlencode("Não foi possível registrar a devolução: " . $e->getMessage()));
    exit();
}

registrarAuditoria($conexao, 'UPDATE', 'Locacao', $idLocacao, "Devolução registrada. Valor final: $valorFinal");

if ($temSinistro) {
    header("Location: ../sinistro/cadastroSinistro.php?id=$idLocacao&origem=devolucao");
} else {
    header("Location: ../locacao/contrato.php?id=$idLocacao&msg=devolvido");
}
exit();
