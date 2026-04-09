<?php
require_once '../../Senai.SistemOfACar.php/auth.php';
require_once '../../Senai.SistemOfACar.php/conecta.php';
exigirLogin('Gerente');

// Gerar alertas automáticos para locações atrasadas
$conexao->query("
    INSERT IGNORE INTO AlertaAtraso (IdLocacao)
    SELECT IdLocacao FROM Locacao
    WHERE Status = 'Ativa' AND DataFimPrevista < NOW()
    AND IdLocacao NOT IN (SELECT IdLocacao FROM AlertaAtraso)
");
$conexao->query("UPDATE Locacao SET Status = 'Atrasada' WHERE Status = 'Ativa' AND DataFimPrevista < NOW()");

$resAlertas = $conexao->query("SELECT COUNT(*) as qtd FROM AlertaAtraso WHERE Visualizado = 0");
$qtdAlertas = $resAlertas ? (int)$resAlertas->fetch_assoc()['qtd'] : 0;

$totalAtivos    = $conexao->query("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada')")->fetch_assoc()['c'];
$totalDisponiveis = $conexao->query("SELECT COUNT(*) c FROM Veiculo WHERE Status = 'Disponivel' AND Ativo = 1")->fetch_assoc()['c'];
$totalClientes  = $conexao->query("SELECT COUNT(*) c FROM Cliente WHERE Ativo = 1")->fetch_assoc()['c'];

$basePhp = '../../Senai.SistemOfACar.php';
$baseCss = '../../Senai.SistemOfACar.css';
$baseJs  = '../../Senai.SistemOfACar.js';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Gerente — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <style>
        body.menu-admin-page { align-items: flex-start; }
        .menu-admin-container { max-width: 900px; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
        .stat-card { background: var(--mist); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 12px 14px; text-align: center; }
        .stat-card .num { font-family: var(--font-cond); font-size: 28px; font-weight: 700; color: var(--red); line-height: 1; }
        .stat-card .lbl { font-size: 11px; color: var(--silver); text-transform: uppercase; letter-spacing: 1px; margin-top: 4px; }
        .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
        .chart-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px; }
        .chart-card h4 { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--silver); margin-bottom: 12px; }
        .chart-card canvas { max-height: 220px; }
        .chart-full { grid-column: 1 / -1; }
        @media(max-width:700px){ .charts-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body class="menu-admin-page">
<div class="menu-admin-container">
    <?php require_once '../../Senai.SistemOfACar.php/header_interno.php'; ?>

    <div class="menu-boas-vindas">
        <div class="logo-icon" style="width:44px;height:44px;font-size:20px;background:var(--red);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px">🚗</div>
        <div class="nome"><?= htmlspecialchars($_SESSION['nome']) ?></div>
        <div class="cargo">Gerente</div>
    </div>

    <!-- Estatísticas -->
    <div class="stats">
        <div class="stat-card">
            <div class="num"><?= $totalAtivos ?></div>
            <div class="lbl">Locações ativas</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $totalDisponiveis ?></div>
            <div class="lbl">Veículos livres</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $totalClientes ?></div>
            <div class="lbl">Clientes</div>
        </div>
    </div>

    <?php if ($qtdAlertas > 0): ?>
    <div class="alerta-banner">
        ⚠️ <?= $qtdAlertas ?> locação(ões) em atraso!
        <a href="../../Senai.SistemOfACar.php/locacao/alertasAtraso.php">Ver alertas →</a>
    </div>
    <?php endif; ?>

    <!-- Gráficos -->
    <div class="charts-grid">
        <div class="chart-card chart-full">
            <h4>📈 Receita — Últimos 6 Meses</h4>
            <canvas id="chartReceita"></canvas>
        </div>
        <div class="chart-card">
            <h4>🚗 Top 5 Veículos Mais Alugados</h4>
            <canvas id="chartTopVeiculos"></canvas>
        </div>
        <div class="chart-card">
            <h4>🔄 Ocupação Atual da Frota</h4>
            <canvas id="chartOcupacao"></canvas>
        </div>
    </div>

    <!-- Funcionários -->
    <h3>👤 Funcionários</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/funcionarios/cadastroFuncionario.php"><span class="icon">➕</span> Cadastrar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/funcionarios/buscarFuncionario.php"><span class="icon">🔍</span> Buscar</a>
    </div>

    <!-- Clientes -->
    <h3>🧑 Clientes</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/cliente/cadastroCliente.php"><span class="icon">➕</span> Cadastrar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/cliente/consultaLoteClientes.php"><span class="icon">🔍</span> Buscar</a>
    </div>

    <!-- Veículos -->
    <h3>🚗 Veículos</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/veiculos/cadastroVeiculo.php"><span class="icon">➕</span> Cadastrar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/veiculos/buscarVeiculo.php"><span class="icon">🔍</span> Buscar / Frota</a>
    </div>

    <!-- Locações -->
    <h3>📋 Locações</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/cadastroLocacao.php"><span class="icon">🆕</span> Nova Locação</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/buscarLocacao.php"><span class="icon">🔍</span> Buscar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/buscarLocacao.php"><span class="icon">↩️</span> Devolução</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/agendamento/cadastroAgendamento.php"><span class="icon">📅</span> Agendar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/alertasAtraso.php" style="<?= $qtdAlertas > 0 ? 'border-color:var(--red);color:var(--red)' : '' ?>"><span class="icon">⚠️</span> Atrasos <?= $qtdAlertas > 0 ? "($qtdAlertas)" : "" ?></a>
    </div>

    <!-- Financeiro -->
    <h3>💰 Financeiro & Relatórios</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/relatorios/financeiro.php" style="border-color:var(--red);color:var(--red)"><span class="icon">📊</span> Relatórios</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/promocoes/cadastroPromocoes.php"><span class="icon">🏷️</span> Nova Promoção</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/promocoes/buscarPromocoes.php"><span class="icon">🔍</span> Promoções</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/seguro/cadastroSeguro.php"><span class="icon">🛡️</span> Novo Seguro</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/seguro/buscarSeguro.php"><span class="icon">🔍</span> Seguros</a>
    </div>

    <!-- Ocorrências -->
    <h3>🔧 Ocorrências / Sinistros</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/sinistro/cadastroSinistro.php"><span class="icon">📝</span> Registrar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/sinistro/buscarSinistro.php"><span class="icon">🔍</span> Histórico</a>
    </div>

    <div style="margin-top: 24px;">
        <a href="../../Senai.SistemOfACar.php/logout.php"><button class="btn-sair btn-full">Sair do Sistema</button></a>
    </div>
</div>

<script>
const apiBase = '../../Senai.SistemOfACar.php/api/dashboardData.php';
const redColor = '#c8102e';
const charcoal = '#1a1a2e';

// Receita
fetch(apiBase+'?tipo=receita').then(r=>r.json()).then(d=>{
    new Chart(document.getElementById('chartReceita'),{
        type:'bar',
        data:{labels:d.labels,datasets:[{label:'Receita (R$)',data:d.values,backgroundColor:'rgba(200,16,46,0.75)',borderColor:redColor,borderWidth:1,borderRadius:6}]},
        options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'R$ '+v.toLocaleString('pt-BR')}}}}
    });
}).catch(function(){});

// Top veículos
fetch(apiBase+'?tipo=top_veiculos').then(r=>r.json()).then(d=>{
    const colors=['#c8102e','#16213e','#f59e0b','#059669','#6366f1'];
    new Chart(document.getElementById('chartTopVeiculos'),{
        type:'bar',
        data:{labels:d.labels,datasets:[{label:'Locações',data:d.values,backgroundColor:colors,borderRadius:6}]},
        options:{indexAxis:'y',responsive:true,plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,ticks:{stepSize:1}}}}
    });
}).catch(function(){});

// Ocupação
fetch(apiBase+'?tipo=ocupacao').then(r=>r.json()).then(d=>{
    new Chart(document.getElementById('chartOcupacao'),{
        type:'doughnut',
        data:{labels:d.labels,datasets:[{data:d.values,backgroundColor:['#f59e0b','#059669','#dc2626'],borderWidth:2,borderColor:'#fff'}]},
        options:{responsive:true,cutout:'60%',plugins:{legend:{position:'bottom',labels:{font:{size:12}}}}}
    });
}).catch(function(){});
</script>
</body>
</html>
