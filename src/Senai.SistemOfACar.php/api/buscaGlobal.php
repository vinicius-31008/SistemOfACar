<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) < 2) {
    echo json_encode(['clientes' => [], 'veiculos' => [], 'locacoes' => []]);
    exit();
}

$like = "%$q%";

// Clientes
$stmt1 = $conexao->prepare("SELECT IdCliente, Nome, CPF, Telefone FROM Cliente WHERE (Nome LIKE ? OR CPF LIKE ?) AND Ativo = 1 LIMIT 5");
$stmt1->bind_param("ss", $like, $like);
$stmt1->execute();
$clientes = $stmt1->get_result()->fetch_all(MYSQLI_ASSOC);

// Veículos
$stmt2 = $conexao->prepare("SELECT IdVeiculo, Placa, Marca, Modelo, Status FROM Veiculo WHERE (Placa LIKE ? OR Modelo LIKE ? OR Marca LIKE ?) AND Ativo = 1 LIMIT 5");
$stmt2->bind_param("sss", $like, $like, $like);
$stmt2->execute();
$veiculos = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

// Locações
$idBusca = (int)$q;
$stmt3 = $conexao->prepare("
    SELECT l.IdLocacao, c.Nome AS NomeCliente, v.Placa, l.Status
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE l.IdLocacao = ? OR c.Nome LIKE ? OR c.CPF LIKE ? OR v.Placa LIKE ?
    ORDER BY l.IdLocacao DESC LIMIT 5
");
$stmt3->bind_param("isss", $idBusca, $like, $like, $like);
$stmt3->execute();
$locacoes = $stmt3->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'clientes' => $clientes,
    'veiculos' => $veiculos,
    'locacoes' => $locacoes
]);
