<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: ../locacao/buscarLocacao.php"); exit(); }

$stmt = $conexao->prepare("
    SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.ValorPrevisto,
           c.Nome AS NomeCliente,
           v.IdVeiculo, v.Placa, v.Marca, v.Modelo,
           ca.Diarias, ca.ValorDiarias, ca.ValorSeguro, ca.ValorPromocao, ca.ValorTotal,
           ca.ValorDiarias / NULLIF(ca.Diarias,0) AS ValorDiaria
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    LEFT JOIN CalculoAluguel ca ON ca.IdLocacao = l.IdLocacao
    WHERE l.IdLocacao = ? AND l.Status IN ('Ativa','Atrasada','Agendada')
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo "<div style='font-family:sans-serif;padding:20px'><p>❌ Locação não encontrada ou já finalizada.</p><a href='../locacao/buscarLocacao.php'>← Voltar</a></div>";
    exit();
}
$d = $result->fetch_assoc();
$hoje = date('Y-m-d');
$diasAtraso = max(0, (int)ceil((strtotime($hoje) - strtotime($d['DataFimPrevista'])) / 86400));
$multaAtraso = $diasAtraso * (float)($d['ValorDiaria'] ?? 0) * 1.5;
$totalFinal  = (float)($d['ValorTotal'] ?? 0) + $multaAtraso;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devolução — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<div class="locacao-container">
    <h1><span class="accent"></span>Registrar Devolução</h1>

    <div class="info-card">
        <p><strong>Cliente:</strong> <?= htmlspecialchars($d['NomeCliente']) ?></p>
        <p><strong>Veículo:</strong> <?= htmlspecialchars($d['Placa'].' — '.$d['Marca'].' '.$d['Modelo']) ?></p>
        <p><strong>Locação #<?= $d['IdLocacao'] ?></strong> &nbsp;·&nbsp;
           Início: <?= date('d/m/Y', strtotime($d['DataInicio'])) ?> &nbsp;·&nbsp;
           Prevista: <?= date('d/m/Y', strtotime($d['DataFimPrevista'])) ?></p>
    </div>

    <?php if ($diasAtraso > 0): ?>
    <div class="alerta-banner">
        ⚠️ <?= $diasAtraso ?> dia(s) de atraso &mdash; Multa estimada: <strong>R$ <?= number_format($multaAtraso, 2, ',', '.') ?></strong>
    </div>
    <?php endif; ?>

    <form action="processaDevolucao.php" method="POST" id="formDevolucao">
        <input type="hidden" name="IdLocacao" value="<?= $d['IdLocacao'] ?>">
        <input type="hidden" name="IdVeiculo" value="<?= $d['IdVeiculo'] ?>">
        <input type="hidden" name="MultaAtraso" value="<?= number_format($multaAtraso, 2, '.', '') ?>">
        <input type="hidden" name="ValorFinal" value="<?= number_format($totalFinal, 2, '.', '') ?>">

        <label>Data de Devolução Real *</label>
        <input type="date" name="DataFimReal" id="devolucao_dataFim" value="<?= $hoje ?>" required>

        <label>Observações / Condições do veículo na devolução</label>
        <textarea name="Observacoes" rows="3" placeholder="Ex: Veículo devolvido sem avarias, tanque cheio..."></textarea>

        <label>Há sinistro a registrar nesta devolução?</label>
        <select name="TemSinistro">
            <option value="0">Não</option>
            <option value="1">Sim — registrar sinistro em seguida</option>
        </select>

        <hr>
        <div class="resumo-calculo">
            <h3>💰 Resumo Financeiro</h3>
            <div class="resumo-linha"><span>Valor base da locação</span><span>R$ <?= number_format((float)($d['ValorTotal'] ?? 0), 2, ',', '.') ?></span></div>
            <?php if ($multaAtraso > 0): ?>
            <div class="resumo-linha" style="color:#ff8a8a"><span>Multa por atraso (<?= $diasAtraso ?> dia(s) × 150%)</span><span>R$ <?= number_format($multaAtraso, 2, ',', '.') ?></span></div>
            <?php endif; ?>
            <div class="resumo-total"><span>Total Final</span><span class="valor">R$ <?= number_format($totalFinal, 2, ',', '.') ?></span></div>
        </div>

        <div id="devolucao_erros" class="msg-erro" style="display:none"></div>
        <button type="submit" class="btn-full" style="margin-top:20px">✅ Confirmar Devolução</button>
    </form>

    <a href="../locacao/buscarLocacao.php"><button class="btn-ghost" style="margin-top:8px;width:100%">Cancelar</button></a>
</div>
<script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body>
</html>
