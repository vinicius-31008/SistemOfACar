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

// Contar alertas não visualizados
$resAlertas = $conexao->query("SELECT COUNT(*) as qtd FROM AlertaAtraso WHERE Visualizado = 0");
$qtdAlertas = $resAlertas ? (int)$resAlertas->fetch_assoc()['qtd'] : 0;

// Estatísticas rápidas
$totalAtivos    = $conexao->query("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada')")->fetch_assoc()['c'];
$totalDisponiveis = $conexao->query("SELECT COUNT(*) c FROM Veiculo WHERE Status = 'Disponivel' AND Ativo = 1")->fetch_assoc()['c'];
$totalClientes  = $conexao->query("SELECT COUNT(*) c FROM Cliente WHERE Ativo = 1")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Gerente — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    <style>
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
        .stat-card { background: var(--mist); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 12px 14px; text-align: center; }
        .stat-card .num { font-family: var(--font-cond); font-size: 28px; font-weight: 700; color: var(--red); line-height: 1; }
        .stat-card .lbl { font-size: 11px; color: var(--silver); text-transform: uppercase; letter-spacing: 1px; margin-top: 4px; }
    </style>
</head>
<body class="menu-admin-page">
<div class="menu-admin-container">
    <div class="logout-area">
        <a href="../../Senai.SistemOfACar.php/logout.php">Sair ↗</a>
    </div>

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
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/devolucao/devolucao.php"><span class="icon">↩️</span> Devolução</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/agendamento/cadastroAgendamento.php"><span class="icon">📅</span> Agendar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/alertasAtraso.php" style="<?= $qtdAlertas > 0 ? 'border-color:var(--red);color:var(--red)' : '' ?>"><span class="icon">⚠️</span> Atrasos <?= $qtdAlertas > 0 ? "($qtdAlertas)" : "" ?></a>
    </div>

    <!-- Financeiro -->
    <h3>💰 Financeiro</h3>
    <div class="menu-btn-grid">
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
</body>
</html>
