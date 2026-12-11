<?php
require_once '../../Senai.SistemOfACar.php/auth.php';
require_once '../../Senai.SistemOfACar.php/conecta.php';
require_once '../../Senai.SistemOfACar.php/validacao_server.php';
require_once '../../Senai.SistemOfACar.php/icones.php';
exigirLogin();

// Ativa agendamentos que começaram e gera alertas para locações atrasadas
atualizarStatusLocacoes($conexao);

$um = fn(string $sql) => $conexao->query($sql)->fetch_assoc();

$qtdAlertas       = (int)$um("SELECT COUNT(*) c FROM AlertaAtraso WHERE Visualizado = 0")['c'];
$totalAtivos      = (int)$um("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada')")['c'];
$totalAtrasadas   = (int)$um("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada') AND DataFimPrevista < NOW()")['c'];
$devolvemHoje     = (int)$um("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada') AND DATE(DataFimPrevista) = CURDATE()")['c'];
$totalAgendadas   = (int)$um("SELECT COUNT(*) c FROM Locacao WHERE Status = 'Agendada'")['c'];
$totalDisponiveis = (int)$um("SELECT COUNT(*) c FROM Veiculo WHERE Status = 'Disponivel' AND Ativo = 1")['c'];
$totalFrota       = (int)$um("SELECT COUNT(*) c FROM Veiculo WHERE Ativo = 1")['c'];

$proximas = $conexao->query("
    SELECT l.IdLocacao, l.DataFimPrevista, c.Nome AS NomeCliente, v.Placa, v.Marca, v.Modelo
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE l.Status IN ('Ativa','Atrasada')
    ORDER BY l.DataFimPrevista ASC
    LIMIT 8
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
</head>
<body>
<?php require_once '../../Senai.SistemOfACar.php/header_interno.php'; ?>

<main class="page">
    <div class="page-header">
        <div>
            <div class="eyebrow">Painel do funcionário</div>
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
        <a class="kpi" href="<?= $base ?>/locacao/buscarLocacao.php">
            <div class="kpi-icon amber"><?= icone('relogio', 20) ?></div>
            <div>
                <div class="kpi-label">Devoluções hoje</div>
                <div class="kpi-value"><?= $devolvemHoje ?></div>
                <div class="kpi-hint">Previstas para hoje</div>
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
        <a class="kpi" href="<?= $base ?>/locacao/buscarLocacao.php">
            <div class="kpi-icon violet"><?= icone('calendario', 20) ?></div>
            <div>
                <div class="kpi-label">Agendamentos</div>
                <div class="kpi-value"><?= $totalAgendadas ?></div>
                <div class="kpi-hint">Reservas futuras</div>
            </div>
        </a>
    </div>

    <div class="quick-grid">
        <a class="quick-action" href="<?= $base ?>/cliente/cadastroCliente.php"><span class="qa-icon"><?= icone('cliente-novo') ?></span><span>Novo cliente<small>Cadastrar locatário</small></span></a>
        <a class="quick-action" href="<?= $base ?>/locacao/cadastroLocacao.php"><span class="qa-icon"><?= icone('chave') ?></span><span>Nova locação<small>Retirada imediata</small></span></a>
        <a class="quick-action" href="<?= $base ?>/locacao/buscarLocacao.php"><span class="qa-icon"><?= icone('devolver') ?></span><span>Devolução<small>Encerrar locação</small></span></a>
        <a class="quick-action" href="<?= $base ?>/sinistro/cadastroSinistro.php"><span class="qa-icon"><?= icone('ferramenta') ?></span><span>Sinistro<small>Registrar ocorrência</small></span></a>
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
</body>
</html>
