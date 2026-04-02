<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$b = $conexao->real_escape_string($busca);
$query = $conexao->query("
    SELECT l.IdLocacao, c.Nome, v.Placa, l.DataInicio, l.DataFimPrevista, l.Status
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE c.Nome LIKE '%$b%' OR v.Placa LIKE '%$b%' OR l.IdLocacao = '$b'
    ORDER BY l.IdLocacao DESC LIMIT 20
");
header('Content-Type: application/json; charset=utf-8');
$rows = [];
if ($query) while ($r = $query->fetch_assoc()) $rows[] = $r;
echo json_encode($rows);
exit();
