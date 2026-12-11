<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$idLocacao = (int)($_GET['id'] ?? 0);
$origem    = htmlspecialchars($_GET['origem'] ?? '');

$locacaoInfo = null;
if ($idLocacao) {
    $stmtInfo = $conexao->prepare("
        SELECT l.IdLocacao, c.Nome AS NomeCliente, v.IdVeiculo, v.Placa, v.Marca, v.Modelo
        FROM Locacao l
        JOIN Cliente c ON c.IdCliente = l.IdCliente
        JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
        JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
        WHERE l.IdLocacao = ? LIMIT 1
    ");
    $stmtInfo->bind_param("i", $idLocacao);
    $stmtInfo->execute();
    $rInfo = $stmtInfo->get_result();
    if ($rInfo && $rInfo->num_rows > 0) $locacaoInfo = $rInfo->fetch_assoc();
}

$veiculos = $conexao->query("SELECT IdVeiculo, Placa, Marca, Modelo FROM Veiculo WHERE Ativo = 1 ORDER BY Placa");
$locacoes = $conexao->query("
    SELECT l.IdLocacao, c.Nome, v.Placa
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE l.Status IN ('Ativa','Atrasada') OR l.IdLocacao = $idLocacao
    ORDER BY l.IdLocacao DESC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Sinistro — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Registrar Ocorrência / Sinistro</h1>
    <?php if ($locacaoInfo): ?>
    <div class="alerta-banner">
        Registrando para: <strong><?= htmlspecialchars($locacaoInfo['Placa'].' '.$locacaoInfo['Marca'].' '.$locacaoInfo['Modelo']) ?></strong>
        — <?= htmlspecialchars($locacaoInfo['NomeCliente']) ?>
    </div>
    <?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <form action="processaSinistro.php" method="POST">
        <input type="hidden" name="origem" value="<?= htmlspecialchars($origem) ?>">
        <input type="hidden" name="idLocacaoOrigem" value="<?= $idLocacao ?>">
        <label>Veículo *</label>
        <select name="IdVeiculo" required>
            <option value="">— Selecione o veículo —</option>
            <?php while ($v = $veiculos->fetch_assoc()): ?>
            <option value="<?= $v['IdVeiculo'] ?>" <?= ($locacaoInfo && $locacaoInfo['IdVeiculo'] == $v['IdVeiculo']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($v['Placa'].' — '.$v['Marca'].' '.$v['Modelo']) ?>
            </option>
            <?php endwhile; ?>
        </select>
        <label>Vincular a Locação (opcional)</label>
        <select name="IdLocacao">
            <option value="">Sem vínculo com locação</option>
            <?php if ($locacoes) while ($lo = $locacoes->fetch_assoc()): ?>
            <option value="<?= $lo['IdLocacao'] ?>" <?= ($idLocacao == $lo['IdLocacao']) ? 'selected' : '' ?>>
                #<?= $lo['IdLocacao'] ?> — <?= htmlspecialchars($lo['Nome']) ?> / <?= htmlspecialchars($lo['Placa']) ?>
            </option>
            <?php endwhile; ?>
        </select>
        <div class="form-grid">
            <div>
                <label>Tipo de Ocorrência *</label>
                <select name="Tipo" required>
                    <option value="">— Selecione —</option>
                    <option value="Batida">Batida / Colisão</option>
                    <option value="Manutencao">Manutenção Corretiva</option>
                    <option value="Roubo">Roubo / Furto</option>
                    <option value="Revisao">Revisão Programada</option>
                </select>
            </div>
            <div>
                <label>Data e Hora da Ocorrência *</label>
                <input type="datetime-local" name="DataOcorrencia" value="<?= date('Y-m-d\TH:i') ?>" required>
            </div>
        </div>
        <label>Descrição detalhada *</label>
        <textarea name="Descricao" rows="4" required placeholder="Descreva o que aconteceu..."></textarea>
        <div class="form-grid">
            <div>
                <label>Custo Estimado (R$)</label>
                <input type="number" name="Custo" step="0.01" min="0" placeholder="0,00">
            </div>
            <div>
                <label>Alterar status do veículo para</label>
                <select name="NovoStatus">
                    <option value="">Manter status atual</option>
                    <option value="Manutencao">Em Manutenção</option>
                    <option value="Disponivel">Disponível</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-full" style="margin-top:20px">Registrar Ocorrência</button>
    </form>
    <a href="<?= voltarMenu() ?>"><button class="btn-ghost" style="width:100%;margin-top:8px">← Voltar</button></a>
</div>
</body>
</html>
