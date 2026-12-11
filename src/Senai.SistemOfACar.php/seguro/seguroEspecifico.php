<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM Seguro WHERE IdSeguro = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) { header("Location: buscarSeguro.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Seguro — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Detalhes do Seguro</h1>
    <div class="info-card">
        <p><strong>Nome:</strong> <?= htmlspecialchars($r['Nome']) ?></p>
        <p><strong>Descrição:</strong> <?= htmlspecialchars($r['Descricao'] ?: '—') ?></p>
        <p><strong>Valor da Diária:</strong> R$ <?= number_format($r['ValorDiaria'],2,',','.') ?></p>
    </div>
    <div class="actions-bar">
        <a href="seguroAlterar.php?id=<?= $r['IdSeguro'] ?>"><button>Editar</button></a>
        <a href="buscarSeguro.php"><button class="btn-ghost">← Voltar</button></a>
    </div>
</div></body></html>
