<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: ../locacao/buscarLocacao.php"); exit(); }

$stmt = $conexao->prepare("
    SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.ValorPrevisto, l.Status,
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
    echo "<div style='font-family:sans-serif;padding:20px'><p>Locação não encontrada ou já finalizada.</p><a href='../locacao/buscarLocacao.php'>← Voltar</a></div>";
    exit();
}
$d = $result->fetch_assoc();
$hoje = date('Y-m-d');
$diasAtraso = max(0, (int)ceil((strtotime($hoje) - strtotime($d['DataFimPrevista'])) / 86400));
$multaAtraso = $diasAtraso * (float)($d['ValorDiaria'] ?? 0) * 1.5;
$totalFinal  = (float)($d['ValorTotal'] ?? 0) + $multaAtraso;
$agendada    = $d['Status'] === 'Agendada';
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
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span><?= $agendada ? 'Cancelar Agendamento' : 'Registrar Devolução' ?></h1>

    <?php if (!empty($_GET['erro'])): ?>
    <div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>

    <div class="info-card">
        <p><strong>Cliente:</strong> <?= htmlspecialchars($d['NomeCliente']) ?></p>
        <p><strong>Veículo:</strong> <?= htmlspecialchars($d['Placa'].' — '.$d['Marca'].' '.$d['Modelo']) ?></p>
        <p><strong>Locação #<?= $d['IdLocacao'] ?></strong> &nbsp;·&nbsp;
           Início: <?= date('d/m/Y', strtotime($d['DataInicio'])) ?> &nbsp;·&nbsp;
           Prevista: <?= date('d/m/Y', strtotime($d['DataFimPrevista'])) ?></p>
    </div>

    <?php if ($agendada): ?>
    <div class="alerta-banner" style="border-color:#818cf8;background:#eef2ff;color:#3730a3">
        Esta locação ainda está <strong>agendada</strong> (o veículo não foi retirado). Confirmar irá <strong>cancelar</strong> o agendamento, sem cobrança.
    </div>
    <form action="processaDevolucao.php" method="POST" onsubmit="return confirm('Cancelar este agendamento?')">
        <input type="hidden" name="IdLocacao" value="<?= $d['IdLocacao'] ?>">
        <button type="submit" class="btn-full btn-danger" style="margin-top:20px">Cancelar Agendamento</button>
    </form>
    <?php else: ?>

    <?php if ($diasAtraso > 0): ?>
    <div class="alerta-banner" id="bannerAtraso">
        <?= $diasAtraso ?> dia(s) de atraso &mdash; Multa estimada: <strong>R$ <?= number_format($multaAtraso, 2, ',', '.') ?></strong>
    </div>
    <?php endif; ?>

    <form action="processaDevolucao.php" method="POST" id="formDevolucao">
        <input type="hidden" name="IdLocacao" value="<?= $d['IdLocacao'] ?>">

        <label>Data de Devolução Real *</label>
        <input type="date" name="DataFimReal" id="devolucao_dataFim" value="<?= $hoje ?>" min="<?= substr($d['DataInicio'], 0, 10) ?>" required onchange="recalculaDevolucao()">

        <label>Observações / Condições do veículo na devolução</label>
        <textarea name="Observacoes" rows="3" placeholder="Ex: Veículo devolvido sem avarias, tanque cheio..."></textarea>

        <label>Há sinistro a registrar nesta devolução?</label>
        <select name="TemSinistro">
            <option value="0">Não</option>
            <option value="1">Sim — registrar sinistro em seguida</option>
        </select>

        <hr>
        <div class="resumo-calculo">
            <h3>Resumo Financeiro</h3>
            <div class="resumo-linha"><span>Valor base da locação</span><span>R$ <?= number_format((float)($d['ValorTotal'] ?? 0), 2, ',', '.') ?></span></div>
            <div class="resumo-linha" id="linhaMulta" style="color:#ff8a8a;<?= $multaAtraso > 0 ? '' : 'display:none' ?>"><span>Multa por atraso (<span id="diasMulta"><?= $diasAtraso ?></span> dia(s) × 150%)</span><span id="valorMulta">R$ <?= number_format($multaAtraso, 2, ',', '.') ?></span></div>
            <div class="resumo-total"><span>Total Final</span><span class="valor" id="valorTotalFinal">R$ <?= number_format($totalFinal, 2, ',', '.') ?></span></div>
        </div>

        <div id="devolucao_erros" class="msg-erro" style="display:none"></div>
        <button type="submit" class="btn-full" style="margin-top:20px">Confirmar Devolução</button>
    </form>
    <?php endif; ?>

    <a href="../locacao/buscarLocacao.php"><button class="btn-ghost" style="margin-top:8px;width:100%">Cancelar</button></a>
</div>
<script>
function recalculaDevolucao() {
    var input = document.getElementById('devolucao_dataFim');
    if (!input || !input.value) return;
    var prevista = new Date('<?= substr($d['DataFimPrevista'], 0, 10) ?>T00:00:00');
    var real = new Date(input.value + 'T00:00:00');
    var dias = Math.max(0, Math.ceil((real - prevista) / 86400000));
    var multa = dias * <?= json_encode((float)($d['ValorDiaria'] ?? 0)) ?> * 1.5;
    var total = <?= json_encode((float)($d['ValorTotal'] ?? 0)) ?> + multa;
    var fmt = function (v) { return 'R$ ' + v.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); };
    document.getElementById('diasMulta').textContent = dias;
    document.getElementById('valorMulta').textContent = fmt(multa);
    document.getElementById('linhaMulta').style.display = multa > 0 ? '' : 'none';
    document.getElementById('valorTotalFinal').textContent = fmt(total);
}
</script>
<script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body>
</html>
