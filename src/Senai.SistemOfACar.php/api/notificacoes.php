<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

header('Content-Type: application/json; charset=utf-8');

$query = $conexao->query("
    SELECT l.IdLocacao, c.Nome AS NomeCliente, v.Placa, v.Marca, v.Modelo,
           DATEDIFF(NOW(), l.DataFimPrevista) AS DiasAtraso
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE l.Status IN ('Ativa','Atrasada') AND l.DataFimPrevista < NOW()
    ORDER BY DiasAtraso DESC
    LIMIT 20
");

$rows = [];
if ($query) while ($r = $query->fetch_assoc()) $rows[] = $r;
echo json_encode(['total' => count($rows), 'items' => $rows]);
