<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM Veiculo WHERE IdVeiculo = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$v = $stmt->get_result()->fetch_assoc();
if (!$v) { header("Location: buscarVeiculo.php"); exit(); }

$stmtL = $conexao->prepare("
    SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.Status, c.Nome AS NomeCliente
    FROM LocacaoVeiculo lv
    JOIN Locacao l ON l.IdLocacao = lv.IdLocacao
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    WHERE lv.IdVeiculo = ? ORDER BY l.IdLocacao DESC LIMIT 8
");
$stmtL->bind_param("i", $id);
$stmtL->execute();
$locacoes = $stmtL->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Veículo — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <h1><span class="accent"></span><?= htmlspecialchars($v['Marca'].' '.$v['Modelo']) ?></h1>
    <div class="info-card">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px 24px">
            <p><strong>Placa:</strong> <?= htmlspecialchars($v['Placa']) ?></p>
            <p><strong>Marca:</strong> <?= htmlspecialchars($v['Marca']) ?></p>
            <p><strong>Modelo:</strong> <?= htmlspecialchars($v['Modelo']) ?></p>
            <p><strong>Ano:</strong> <?= $v['Ano'] ?></p>
            <p><strong>Cor:</strong> <?= htmlspecialchars($v['Cor']) ?></p>
            <p><strong>Categoria:</strong> <?= htmlspecialchars($v['Categoria'] ?: '—') ?></p>
            <p><strong>Diária:</strong> R$ <?= number_format($v['ValorDiaria'],2,',','.') ?></p>
            <p><strong>Status:</strong> <span class="badge badge-<?= strtolower($v['Status']) ?>"><?= $v['Status'] ?></span></p>
        </div>
    </div>
    <div class="actions-bar" style="margin-bottom:16px">
        <?php if (isGerente()): ?>
        <a href="veiculoAlterar.php?id=<?= $v['IdVeiculo'] ?>"><button>Editar</button></a>
        <a href="../sinistro/cadastroSinistro.php?veiculo=<?= $v['IdVeiculo'] ?>"><button class="btn-secondary">Registrar Sinistro</button></a>
        <?php endif; ?>
        <a href="buscarVeiculo.php"><button class="btn-ghost">← Frota</button></a>
    </div>
    <h1 style="font-size:18px;margin-bottom:12px"><span class="accent"></span>Últimas Locações</h1>
    <div class="tabela-wrap"><table>
        <thead><tr><th>#</th><th>Cliente</th><th>Início</th><th>Devolução Prevista</th><th>Status</th></tr></thead>
        <tbody>
        <?php if ($locacoes && $locacoes->num_rows > 0):
            while ($l = $locacoes->fetch_assoc()): ?>
        <tr>
            <td><?= $l['IdLocacao'] ?></td>
            <td><?= htmlspecialchars($l['NomeCliente']) ?></td>
            <td><?= date('d/m/Y', strtotime($l['DataInicio'])) ?></td>
            <td><?= date('d/m/Y', strtotime($l['DataFimPrevista'])) ?></td>
            <td><span class="status-<?= strtolower($l['Status']) ?>"><?= $l['Status'] ?></span></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="5" style="text-align:center;color:var(--silver);padding:20px">Nenhuma locação registrada.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
</div></body></html>
