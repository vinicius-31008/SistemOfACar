<?php
require_once '../../Senai.SistemOfACar.php/auth.php';
require_once '../../Senai.SistemOfACar.php/conecta.php';
exigirLogin();

$resAlertas = $conexao->query("SELECT COUNT(*) as qtd FROM AlertaAtraso WHERE Visualizado = 0");
$qtdAlertas = $resAlertas ? (int)$resAlertas->fetch_assoc()['qtd'] : 0;

$basePhp = '../../Senai.SistemOfACar.php';
$baseCss = '../../Senai.SistemOfACar.css';
$baseJs  = '../../Senai.SistemOfACar.js';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Funcionário — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="menu-page">
<div class="menu-container">
    <?php require_once '../../Senai.SistemOfACar.php/header_interno.php'; ?>

    <div class="menu-boas-vindas">
        <div class="logo-icon" style="width:44px;height:44px;font-size:20px;background:var(--red);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px">🚗</div>
        <div class="nome"><?= htmlspecialchars($_SESSION['nome']) ?></div>
        <div class="cargo">Funcionário</div>
    </div>

    <?php if ($qtdAlertas > 0): ?>
    <div class="alerta-banner">
        ⚠️ <?= $qtdAlertas ?> locação(ões) em atraso!
        <a href="../../Senai.SistemOfACar.php/locacao/alertasAtraso.php">Ver →</a>
    </div>
    <?php endif; ?>

    <h3>🧑 Clientes</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/cliente/cadastroCliente.php"><span class="icon">➕</span> Cadastrar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/cliente/consultaLoteClientes.php"><span class="icon">🔍</span> Buscar</a>
    </div>

    <h3>📋 Locações</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/cadastroLocacao.php"><span class="icon">🆕</span> Nova Locação</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/buscarLocacao.php"><span class="icon">🔍</span> Buscar</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/locacao/buscarLocacao.php"><span class="icon">↩️</span> Devolução</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/agendamento/cadastroAgendamento.php"><span class="icon">📅</span> Agendar</a>
    </div>

    <h3>🔧 Ocorrências</h3>
    <div class="menu-btn-grid">
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/sinistro/cadastroSinistro.php"><span class="icon">📝</span> Registrar Sinistro</a>
        <a class="menu-btn" href="../../Senai.SistemOfACar.php/sinistro/buscarSinistro.php"><span class="icon">🔍</span> Histórico</a>
    </div>

    <div style="margin-top: 24px;">
        <a href="../../Senai.SistemOfACar.php/logout.php"><button class="btn-sair btn-full">Sair do Sistema</button></a>
    </div>
</div>
</body>
</html>
