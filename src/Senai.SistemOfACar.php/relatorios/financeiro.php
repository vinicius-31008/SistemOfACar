<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');

require_once "../validacao_server.php";
$dataInicio = $_GET['di'] ?? date('Y-m-01');
$dataFim    = $_GET['df'] ?? date('Y-m-d');
if (!dataValida($dataInicio)) $dataInicio = date('Y-m-01');
if (!dataValida($dataFim))    $dataFim    = date('Y-m-d');

// 1) Faturamento por período
$stmtFat = $conexao->prepare("
    SELECT COUNT(*) AS totalLocacoes,
           COALESCE(SUM(COALESCE(l.ValorFinal, ca.ValorTotal)), 0) AS faturamento
    FROM Locacao l
    LEFT JOIN CalculoAluguel ca ON ca.IdLocacao = l.IdLocacao
    WHERE l.Status = 'Finalizada'
      AND DATE(l.DataFimReal) BETWEEN ? AND ?
");
$stmtFat->bind_param("ss", $dataInicio, $dataFim);
$stmtFat->execute();
$fat = $stmtFat->get_result()->fetch_assoc();

// 2) Ticket médio
$ticketMedio = $fat['totalLocacoes'] > 0 ? $fat['faturamento'] / $fat['totalLocacoes'] : 0;

// 3) Promoções mais utilizadas
$promos = $conexao->query("
    SELECT p.Descricao, p.Tipo, p.Valor, COUNT(*) AS usos
    FROM Locacao l
    JOIN Promocao p ON p.IdPromocao = l.IdPromocao
    WHERE l.IdPromocao IS NOT NULL
    GROUP BY l.IdPromocao
    ORDER BY usos DESC
    LIMIT 10
");

// 4) Locações em aberto / inadimplentes
$abertas = $conexao->query("
    SELECT l.IdLocacao, c.Nome AS NomeCliente, c.CPF, c.Telefone,
           v.Placa, v.Marca, v.Modelo,
           l.DataFimPrevista, l.Status,
           DATEDIFF(NOW(), l.DataFimPrevista) AS DiasAtraso,
           COALESCE(ca.ValorTotal, l.ValorPrevisto) AS ValorPendente
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    LEFT JOIN CalculoAluguel ca ON ca.IdLocacao = l.IdLocacao
    WHERE l.Status IN ('Ativa', 'Atrasada')
    ORDER BY l.DataFimPrevista ASC
");

$basePhp = '../../Senai.SistemOfACar.php';
$baseCss = '../../Senai.SistemOfACar.css';
$baseJs  = '../../Senai.SistemOfACar.js';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios Financeiros — System Of a Car</title>
    <link rel="stylesheet" href="<?= $baseCss ?>/style.css">
</head>
<body style="padding:20px 16px;background:var(--mist)">
<?php require_once __DIR__ . '/../header_interno.php'; ?>

<div class="container-wide">
    <h1><span class="accent"></span>Relatórios Financeiros</h1>

    <!-- Filtro de período -->
    <form method="get" class="search-bar" style="margin-bottom:20px">
        <label style="margin:0;font-size:13px;white-space:nowrap;display:flex;align-items:center;gap:6px">
            De: <input type="date" name="di" value="<?= htmlspecialchars($dataInicio) ?>" style="width:auto">
        </label>
        <label style="margin:0;font-size:13px;white-space:nowrap;display:flex;align-items:center;gap:6px">
            Até: <input type="date" name="df" value="<?= htmlspecialchars($dataFim) ?>" style="width:auto">
        </label>
        <button type="submit">Filtrar</button>
        <a href="<?= voltarMenu() ?>"><button type="button" class="btn-ghost">← Menu</button></a>
    </form>

    <!-- Cards resumo -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:24px">
        <div class="stat-card" style="background:var(--mist);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;text-align:center">
            <div style="font-family:var(--font-cond);font-size:28px;font-weight:700;color:var(--red)">
                R$ <?= number_format((float)$fat['faturamento'], 2, ',', '.') ?>
            </div>
            <div style="font-size:11px;color:var(--silver);text-transform:uppercase;letter-spacing:1px;margin-top:4px">
                Faturamento no Período
            </div>
        </div>
        <div class="stat-card" style="background:var(--mist);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;text-align:center">
            <div style="font-family:var(--font-cond);font-size:28px;font-weight:700;color:var(--charcoal)">
                <?= (int)$fat['totalLocacoes'] ?>
            </div>
            <div style="font-size:11px;color:var(--silver);text-transform:uppercase;letter-spacing:1px;margin-top:4px">
                Locações Finalizadas
            </div>
        </div>
        <div class="stat-card" style="background:var(--mist);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;text-align:center">
            <div style="font-family:var(--font-cond);font-size:28px;font-weight:700;color:#059669">
                R$ <?= number_format($ticketMedio, 2, ',', '.') ?>
            </div>
            <div style="font-size:11px;color:var(--silver);text-transform:uppercase;letter-spacing:1px;margin-top:4px">
                Ticket Médio
            </div>
        </div>
    </div>

    <!-- Promoções mais utilizadas -->
    <h2 style="font-size:18px;text-align:left;margin-bottom:12px"><span class="accent"></span> Promoções Mais Utilizadas</h2>
    <div class="tabela-wrap" style="margin-bottom:24px">
        <table>
            <thead><tr><th>Promoção</th><th>Tipo</th><th>Valor</th><th>Vezes Utilizada</th></tr></thead>
            <tbody>
            <?php if ($promos && $promos->num_rows > 0):
                while ($p = $promos->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($p['Descricao']) ?></strong></td>
                <td><span class="badge" style="background:<?= $p['Tipo']==='Desconto'?'var(--success-bg);color:var(--success)':'var(--warn-bg);color:var(--warn)' ?>"><?= $p['Tipo'] ?></span></td>
                <td>R$&nbsp;<?= number_format((float)$p['Valor'], 2, ',', '.') ?></td>
                <td><strong><?= $p['usos'] ?></strong></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="4" style="text-align:center;color:var(--silver);padding:16px">Nenhuma promoção utilizada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Locações em aberto / inadimplentes -->
    <h2 style="font-size:18px;text-align:left;margin-bottom:12px"><span class="accent"></span> Locações em Aberto / Inadimplentes</h2>
    <div class="tabela-wrap">
        <table>
            <thead><tr><th>#</th><th>Cliente</th><th>Contato</th><th>Veículo</th><th>Devolução Prevista</th><th>Situação</th><th>Valor</th><th>Ação</th></tr></thead>
            <tbody>
            <?php if ($abertas && $abertas->num_rows > 0):
                while ($a = $abertas->fetch_assoc()):
                    $atrasado = (int)$a['DiasAtraso'] > 0;
            ?>
            <tr class="<?= $atrasado ? 'atraso-grave' : '' ?>">
                <td><?= $a['IdLocacao'] ?></td>
                <td><strong><?= htmlspecialchars($a['NomeCliente']) ?></strong><br><small><?= htmlspecialchars($a['CPF']) ?></small></td>
                <td><?= htmlspecialchars($a['Telefone'] ?: '—') ?></td>
                <td><?= htmlspecialchars($a['Placa'].' '.$a['Marca'].' '.$a['Modelo']) ?></td>
                <td><?= date('d/m/Y', strtotime($a['DataFimPrevista'])) ?></td>
                <td>
                    <?php if ($atrasado): ?>
                    <span class="badge badge-atrasada"><?= $a['DiasAtraso'] ?>d atraso</span>
                    <?php else: ?>
                    <span class="badge badge-ativa">Em dia</span>
                    <?php endif; ?>
                </td>
                <td>R$&nbsp;<?= number_format((float)$a['ValorPendente'], 2, ',', '.') ?></td>
                <td><a href="../devolucao/devolucao.php?id=<?= $a['IdLocacao'] ?>" class="btn btn-sm">Devolver</a></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="8" style="text-align:center;color:var(--silver);padding:16px">Nenhuma locação em aberto.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
