<?php
require_once '../../Senai.SistemOfACar.php/auth.php';
require_once '../../Senai.SistemOfACar.php/conecta.php';
require_once '../../Senai.SistemOfACar.php/validacao_server.php';
require_once '../../Senai.SistemOfACar.php/icones.php';
exigirLogin('Gerente');

// Ativa agendamentos que começaram e gera alertas para locações atrasadas
atualizarStatusLocacoes($conexao);

$um = fn(string $sql) => $conexao->query($sql)->fetch_assoc();

$qtdAlertas       = (int)$um("SELECT COUNT(*) c FROM AlertaAtraso WHERE Visualizado = 0")['c'];
$totalAtivos      = (int)$um("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada')")['c'];
$totalAtrasadas   = (int)$um("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada') AND DataFimPrevista < NOW()")['c'];
$totalAgendadas   = (int)$um("SELECT COUNT(*) c FROM Locacao WHERE Status = 'Agendada'")['c'];
$totalDisponiveis = (int)$um("SELECT COUNT(*) c FROM Veiculo WHERE Status = 'Disponivel' AND Ativo = 1")['c'];
$totalFrota       = (int)$um("SELECT COUNT(*) c FROM Veiculo WHERE Ativo = 1")['c'];
$totalClientes    = (int)$um("SELECT COUNT(*) c FROM Cliente WHERE Ativo = 1")['c'];
$receitaMes       = (float)$um("SELECT COALESCE(SUM(ValorFinal),0) v FROM Locacao WHERE Status = 'Finalizada' AND DataFimReal >= DATE_FORMAT(CURDATE(), '%Y-%m-01')")['v'];

$proximas = $conexao->query("
    SELECT l.IdLocacao, l.DataFimPrevista, l.Status, c.Nome AS NomeCliente, v.Placa, v.Marca, v.Modelo
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE l.Status IN ('Ativa','Atrasada')
    ORDER BY l.DataFimPrevista ASC
    LIMIT 6
");

$dias  = ['domingo','segunda-feira','terça-feira','quarta-feira','quinta-feira','sexta-feira','sábado'];
$meses = [1=>'janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
$hojeExtenso = ucfirst($dias[(int)date('w')]) . ', ' . (int)date('j') . ' de ' . $meses[(int)date('n')] . ' de ' . date('Y');
$primeiroNome = explode(' ', trim($_SESSION['nome'] ?? ''))[0];
$base = '../../Senai.SistemOfACar.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>
<body>
<?php require_once '../../Senai.SistemOfACar.php/header_interno.php'; ?>

<main class="page">
    <div class="page-header">
        <div>
            <div class="eyebrow">Painel do gerente</div>
            <h1>Olá, <?= htmlspecialchars($primeiroNome) ?></h1>
            <div class="muted"><?= $hojeExtenso ?></div>
        </div>
        <div class="page-actions">
            <a class="btn btn-ghost" href="<?= $base ?>/agendamento/cadastroAgendamento.php"><?= icone('calendario', 16) ?> Agendar</a>
            <a class="btn" href="<?= $base ?>/locacao/cadastroLocacao.php"><?= icone('mais', 16) ?> Nova locação</a>
        </div>
    </div>

    <?php if ($qtdAlertas > 0): ?>
    <div class="alerta-banner">
        <?= $qtdAlertas ?> novo(s) alerta(s) de atraso de devolução.
        <a href="<?= $base ?>/locacao/alertasAtraso.php">Ver alertas →</a>
    </div>
    <?php endif; ?>

    <div class="stats-grid">
        <a class="kpi" href="<?= $base ?>/locacao/buscarLocacao.php">
            <div class="kpi-icon blue"><?= icone('chave', 20) ?></div>
            <div>
                <div class="kpi-label">Locações em andamento</div>
                <div class="kpi-value"><?= $totalAtivos ?></div>
                <div class="kpi-hint <?= $totalAtrasadas ? 'danger' : '' ?>"><?= $totalAtrasadas ? "$totalAtrasadas em atraso" : 'Nenhuma em atraso' ?></div>
            </div>
        </a>
        <a class="kpi" href="<?= $base ?>/veiculos/buscarVeiculo.php">
            <div class="kpi-icon green"><?= icone('carro', 20) ?></div>
            <div>
                <div class="kpi-label">Veículos disponíveis</div>
                <div class="kpi-value"><?= $totalDisponiveis ?></div>
                <div class="kpi-hint">de <?= $totalFrota ?> na frota ativa</div>
            </div>
        </a>
        <a class="kpi" href="<?= $base ?>/cliente/consultaLoteClientes.php">
            <div class="kpi-icon violet"><?= icone('clientes', 20) ?></div>
            <div>
                <div class="kpi-label">Clientes ativos</div>
                <div class="kpi-value"><?= $totalClientes ?></div>
                <div class="kpi-hint"><?= $totalAgendadas ?> agendamento(s) futuro(s)</div>
            </div>
        </a>
        <a class="kpi" href="<?= $base ?>/relatorios/financeiro.php">
            <div class="kpi-icon red"><?= icone('dinheiro', 20) ?></div>
            <div>
                <div class="kpi-label">Receita no mês</div>
                <div class="kpi-value sm">R$ <?= number_format($receitaMes, 2, ',', '.') ?></div>
                <div class="kpi-hint">Locações finalizadas</div>
            </div>
        </a>
    </div>

    <div class="grid-2">
        <div class="card span-2">
            <div class="card-title"><h4>Receita — últimos 6 meses</h4><a href="<?= $base ?>/relatorios/financeiro.php">Relatórios <?= icone('seta', 14) ?></a></div>
            <div class="chart-box tall"><canvas id="chartReceita"></canvas></div>
        </div>
        <div class="card">
            <div class="card-title"><h4>Veículos mais alugados</h4></div>
            <div class="chart-box"><canvas id="chartTopVeiculos"></canvas></div>
        </div>
        <div class="card">
            <div class="card-title"><h4>Ocupação da frota</h4></div>
            <div class="chart-box"><canvas id="chartOcupacao"></canvas></div>
        </div>
    </div>

    <div class="card">
        <div class="card-title"><h4>Próximas devoluções</h4><a href="<?= $base ?>/locacao/buscarLocacao.php">Ver todas <?= icone('seta', 14) ?></a></div>
        <div class="tabela-wrap">
            <table>
                <thead><tr><th>#</th><th>Cliente</th><th>Veículo</th><th>Devolução prevista</th><th>Situação</th><th></th></tr></thead>
                <tbody>
                <?php if ($proximas->num_rows === 0): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--silver);padding:22px">Nenhuma locação em andamento.</td></tr>
                <?php endif; while ($p = $proximas->fetch_assoc()):
                    $atrasada = strtotime($p['DataFimPrevista']) < time(); ?>
                <tr>
                    <td><?= $p['IdLocacao'] ?></td>
                    <td><strong><?= htmlspecialchars($p['NomeCliente']) ?></strong></td>
                    <td><?= htmlspecialchars($p['Placa'] . ' · ' . $p['Marca'] . ' ' . $p['Modelo']) ?></td>
                    <td><?= date('d/m/Y', strtotime($p['DataFimPrevista'])) ?></td>
                    <td><span class="status-<?= $atrasada ? 'atrasada' : 'ativa' ?>"><?= $atrasada ? 'Atrasada' : 'Em dia' ?></span></td>
                    <td class="td-actions" style="text-align:right"><a href="<?= $base ?>/devolucao/devolucao.php?id=<?= $p['IdLocacao'] ?>">Devolver</a></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
const apiBase = '<?= $base ?>/api/dashboardData.php';
if (window.Chart) {
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#64748b';
    Chart.defaults.plugins.tooltip.backgroundColor = '#161925';
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;
}
const moeda = v => 'R$ ' + Number(v).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
const grid = { color: '#eef0f4', drawTicks: false };

fetch(apiBase + '?tipo=receita').then(r => r.json()).then(d => {
    const ctx = document.getElementById('chartReceita');
    const grad = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
    grad.addColorStop(0, 'rgba(200,16,46,0.9)');
    grad.addColorStop(1, 'rgba(200,16,46,0.55)');
    new Chart(ctx, {
        type: 'bar',
        data: { labels: d.labels, datasets: [{ label: 'Receita', data: d.values, backgroundColor: grad, borderRadius: 8, borderSkipped: false, maxBarThickness: 56 }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => moeda(c.parsed.y) } } },
            scales: {
                y: { beginAtZero: true, grid, border: { display: false }, ticks: { padding: 8, callback: v => 'R$ ' + v.toLocaleString('pt-BR') } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });
}).catch(() => {});

fetch(apiBase + '?tipo=top_veiculos').then(r => r.json()).then(d => {
    new Chart(document.getElementById('chartTopVeiculos'), {
        type: 'bar',
        data: { labels: d.labels, datasets: [{ label: 'Locações', data: d.values, backgroundColor: ['#c8102e','#e4566d','#ef8d9c','#f5b8c2','#f9d6dc'], borderRadius: 6, borderSkipped: false, maxBarThickness: 22 }] },
        options: {
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, grid, border: { display: false }, ticks: { stepSize: 1, padding: 6 } }, y: { grid: { display: false }, border: { display: false } } }
        }
    });
}).catch(() => {});

fetch(apiBase + '?tipo=ocupacao').then(r => r.json()).then(d => {
    new Chart(document.getElementById('chartOcupacao'), {
        type: 'doughnut',
        data: { labels: d.labels, datasets: [{ data: d.values, backgroundColor: ['#f59e0b', '#10b981', '#ef4444'], borderWidth: 3, borderColor: '#fff', hoverOffset: 6 }] },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '68%',
            plugins: { legend: { position: 'right', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 14 } } }
        }
    });
}).catch(() => {});
</script>
</body>
</html>
