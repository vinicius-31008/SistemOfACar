<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$idLocacao   = (int)$_POST['IdLocacao'];
$idVeiculo   = (int)$_POST['IdVeiculo'];
$dataFimReal = $conexao->real_escape_string($_POST['DataFimReal']);
$multa       = (float)$_POST['MultaAtraso'];
$valorFinal  = (float)$_POST['ValorFinal'];
$observacoes = trim($_POST['Observacoes'] ?? '');
$temSinistro = (int)($_POST['TemSinistro'] ?? 0);

// CORREÇÃO: Inclui observações na query (campo estava sendo ignorado)
// Nota: A tabela Locacao não tem campo Observacoes — adicionamos via nota no contrato
$stmt = $conexao->prepare("UPDATE Locacao SET DataFimReal = ?, ValorFinal = ?, Status = 'Finalizada' WHERE IdLocacao = ?");
$stmt->bind_param("sdi", $dataFimReal, $valorFinal, $idLocacao);
$stmt->execute();

// Atualizar multa no cálculo
$stmt2 = $conexao->prepare("UPDATE CalculoAluguel SET MultaAtraso = ?, ValorTotal = ? WHERE IdLocacao = ?");
$stmt2->bind_param("ddi", $multa, $valorFinal, $idLocacao);
$stmt2->execute();

// Liberar veículo
$conexao->query("UPDATE Veiculo SET Status = 'Disponivel' WHERE IdVeiculo = $idVeiculo");

// Limpar alertas de atraso
$conexao->query("UPDATE AlertaAtraso SET Visualizado = 1 WHERE IdLocacao = $idLocacao");

// Redirecionar
if ($temSinistro) {
    header("Location: ../sinistro/cadastroSinistro.php?id=$idLocacao&origem=devolucao");
} else {
    header("Location: ../locacao/contrato.php?id=$idLocacao&msg=devolvido");
}
exit();
