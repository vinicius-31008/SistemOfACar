<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT IdPromocao, Descricao, Tipo, Valor, DataInicio, DataFim, Ativa FROM Promocao WHERE IdPromocao = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header("Location: buscarPromocoes.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Promoção — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Detalhes da Promoção</h1>
    <div class="info-card">
        <p><strong>Descrição:</strong> <?= htmlspecialchars($p['Descricao']) ?></p>
        <p><strong>Tipo:</strong> <?= $p['Tipo'] ?></p>
        <p><strong>Valor:</strong> R$ <?= number_format($p['Valor'],2,',','.') ?></p>
        <p><strong>Período:</strong> <?= date('d/m/Y',strtotime($p['DataInicio'])) ?> até <?= date('d/m/Y',strtotime($p['DataFim'])) ?></p>
        <p><span class="badge <?= $p['Ativa'] ? 'badge-ativa' : 'badge-inativo' ?>"><?= $p['Ativa'] ? 'Ativa' : 'Inativa' ?></span></p>
    </div>
    <div class="actions-bar">
        <a href="promocoesAlterar.php?id=<?= $p['IdPromocao'] ?>"><button>Editar</button></a>
        <a href="buscarPromocoes.php"><button class="btn-ghost">← Voltar</button></a>
    </div>
</div></body></html>
