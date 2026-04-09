<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

$stmt = $conexao->prepare("
    SELECT l.IdLocacao, c.Nome, v.Placa, l.DataInicio, l.DataFimPrevista, l.Status
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE c.Nome LIKE ? OR v.Placa LIKE ? OR c.CPF LIKE ? OR l.IdLocacao = ?
    ORDER BY l.IdLocacao DESC LIMIT 20
");
$like = "%$busca%";
$idBusca = (int)$busca;
$stmt->bind_param("sssi", $like, $like, $like, $idBusca);
$stmt->execute();
$result = $stmt->get_result();

header('Content-Type: application/json; charset=utf-8');
$rows = [];
while ($r = $result->fetch_assoc()) $rows[] = $r;
echo json_encode($rows);
exit();
