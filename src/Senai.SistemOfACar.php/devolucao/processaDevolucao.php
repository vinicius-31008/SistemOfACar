<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$idLocacao   = (int)$_POST['IdLocacao'];
$idVeiculo   = (int)$_POST['IdVeiculo'];
$dataFimReal = $_POST['DataFimReal'];
$multa       = (float)$_POST['MultaAtraso'];
$valorFinal  = (float)$_POST['ValorFinal'];
$temSinistro = (int)($_POST['TemSinistro'] ?? 0);

$stmt = $conexao->prepare("UPDATE Locacao SET DataFimReal = ?, ValorFinal = ?, Status = 'Finalizada' WHERE IdLocacao = ?");
$stmt->bind_param("sdi", $dataFimReal, $valorFinal, $idLocacao);
$stmt->execute();

$stmt2 = $conexao->prepare("UPDATE CalculoAluguel SET MultaAtraso = ?, ValorTotal = ? WHERE IdLocacao = ?");
$stmt2->bind_param("ddi", $multa, $valorFinal, $idLocacao);
$stmt2->execute();

$stmt3 = $conexao->prepare("UPDATE Veiculo SET Status = 'Disponivel' WHERE IdVeiculo = ?");
$stmt3->bind_param("i", $idVeiculo);
$stmt3->execute();

$stmt4 = $conexao->prepare("UPDATE AlertaAtraso SET Visualizado = 1 WHERE IdLocacao = ?");
$stmt4->bind_param("i", $idLocacao);
$stmt4->execute();

registrarAuditoria($conexao, 'UPDATE', 'Locacao', $idLocacao, "Devolução registrada. Valor final: $valorFinal");

if ($temSinistro) {
    header("Location: ../sinistro/cadastroSinistro.php?id=$idLocacao&origem=devolucao");
} else {
    header("Location: ../locacao/contrato.php?id=$idLocacao&msg=devolvido");
}
exit();
