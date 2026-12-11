<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$clientes  = $conexao->query("SELECT IdCliente, Nome, CPF FROM Cliente WHERE Ativo = 1 ORDER BY Nome");
$veiculos  = $conexao->query("SELECT IdVeiculo, Placa, Marca, Modelo, Ano, ValorDiaria FROM Veiculo WHERE Status = 'Disponivel' AND Ativo = 1 ORDER BY Marca");
$seguros   = $conexao->query("SELECT IdSeguro, Nome, ValorDiaria FROM Seguro ORDER BY Nome");
$hoje      = date('Y-m-d');
$stmtPromo = $conexao->prepare("SELECT IdPromocao, Descricao, Tipo, Valor FROM Promocao WHERE Ativa = 1 AND DataInicio <= ? AND DataFim >= ?");
$stmtPromo->bind_param("ss", $hoje, $hoje);
$stmtPromo->execute();
$promocoes = $stmtPromo->get_result();

$idFuncionario = 0;
if (isset($_SESSION['cpf'])) {
    $r = $conexao->prepare("SELECT IdFuncionario FROM Funcionario WHERE CPF = ?");
    $r->bind_param("s", $_SESSION['cpf']);
    $r->execute();
    $rf = $r->get_result();
    if ($rf && $rf->num_rows > 0) $idFuncionario = $rf->fetch_assoc()['IdFuncionario'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Locação — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Agendar Locação</h1>

    <?php if (!empty($_GET['erro'])): ?>
    <div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>

    <div class="alerta-banner" style="border-color:#818cf8;background:#eef2ff;color:#3730a3">
        O agendamento reserva o veículo com status <strong>Agendada</strong>. A locação começa na data selecionada.
    </div>

    <form action="processaAgendamento.php" method="POST" id="formAgend">
        <input type="hidden" name="IdFuncionario" value="<?= $idFuncionario ?>">

        <label>Cliente *</label>
        <select name="IdCliente" required>
            <option value="">— Selecione o cliente —</option>
            <?php while ($c = $clientes->fetch_assoc()): ?>
            <option value="<?= $c['IdCliente'] ?>"><?= htmlspecialchars($c['Nome']) ?> — CPF: <?= $c['CPF'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Veículo *</label>
        <select name="IdVeiculo" id="selVeiculo" required onchange="calculaPreview()">
            <option value="">— Selecione o veículo —</option>
            <?php while ($v = $veiculos->fetch_assoc()): ?>
            <option value="<?= $v['IdVeiculo'] ?>" data-diaria="<?= $v['ValorDiaria'] ?>">
                <?= htmlspecialchars($v['Placa'].' — '.$v['Marca'].' '.$v['Modelo'].' ('.$v['Ano'].') — R$ '.number_format($v['ValorDiaria'],2,',','.').'/dia') ?>
            </option>
            <?php endwhile; ?>
        </select>

        <div class="form-grid">
            <div>
                <label>Data de Início *</label>
                <input type="date" name="DataInicio" id="dtInicio" min="<?= $hoje ?>" required onchange="calculaPreview()">
            </div>
            <div>
                <label>Data de Devolução Prevista *</label>
                <input type="date" name="DataFimPrevista" id="dtFim" min="<?= $hoje ?>" required onchange="calculaPreview()">
            </div>
        </div>

        <label>Seguro (opcional)</label>
        <select name="IdSeguro" id="selSeguro" onchange="calculaPreview()">
            <option value="">Sem seguro</option>
            <?php while ($s = $seguros->fetch_assoc()): ?>
            <option value="<?= $s['IdSeguro'] ?>" data-valor="<?= $s['ValorDiaria'] ?>">
                <?= htmlspecialchars($s['Nome']) ?> — R$ <?= number_format($s['ValorDiaria'],2,',','.') ?>/dia
            </option>
            <?php endwhile; ?>
        </select>

        <label>Promoção (opcional)</label>
        <select name="IdPromocao" id="selPromocao" onchange="calculaPreview()">
            <option value="">Sem promoção</option>
            <?php while ($p = $promocoes->fetch_assoc()): ?>
            <option value="<?= $p['IdPromocao'] ?>" data-tipo="<?= $p['Tipo'] ?>" data-valor="<?= $p['Valor'] ?>">
                <?= htmlspecialchars($p['Descricao']) ?>
            </option>
            <?php endwhile; ?>
        </select>

        <div id="resumo" class="resumo-calculo" style="display:none">
            <h3>RESUMO DO CÁLCULO</h3>
            <div class="resumo-linha"><span>Diárias</span><span id="r-diarias">—</span></div>
            <div class="resumo-linha"><span>Valor veículo</span><span id="r-veiculo">—</span></div>
            <div class="resumo-linha"><span>Seguro</span><span id="r-seguro">—</span></div>
            <div class="resumo-linha"><span>Promoção</span><span id="r-promo">—</span></div>
            <div class="resumo-total"><span>Total Estimado</span><span class="valor" id="r-total">—</span></div>
        </div>

        <input type="hidden" name="ValorPrevisto" id="valorPrevisto">
        <button type="submit" class="btn-full" style="margin-top:20px">Confirmar Agendamento</button>
    </form>
    <a href="<?= voltarMenu() ?>"><button class="btn-ghost" style="width:100%;margin-top:8px">← Voltar</button></a>
</div>
<script>
function fmt(v){ return 'R$ '+v.toFixed(2).replace('.',','); }
function calculaPreview() {
    const dtI=document.getElementById('dtInicio').value;
    const dtF=document.getElementById('dtFim').value;
    const selV=document.getElementById('selVeiculo');
    if(!dtI||!dtF||!selV.value){document.getElementById('resumo').style.display='none';return;}
    const diarias=Math.max(1,Math.ceil((new Date(dtF)-new Date(dtI))/86400000));
    const diaria=parseFloat(selV.selectedOptions[0].dataset.diaria||0);
    const valorVeiculo=diaria*diarias;
    const segOpt=document.getElementById('selSeguro').selectedOptions[0];
    const valorSeguro=segOpt.value?parseFloat(segOpt.dataset.valor||0)*diarias:0;
    const pOpt=document.getElementById('selPromocao').selectedOptions[0];
    let valorPromo=0,promoLabel='—';
    if(pOpt.value){const pv=parseFloat(pOpt.dataset.valor||0);if(pOpt.dataset.tipo==='Desconto'){valorPromo=-pv;promoLabel='-'+fmt(pv);}else{valorPromo=pv;promoLabel='+'+fmt(pv);}}
    const total=Math.max(0,valorVeiculo+valorSeguro+valorPromo);
    document.getElementById('r-diarias').textContent=diarias+' dia(s)';
    document.getElementById('r-veiculo').textContent=fmt(valorVeiculo);
    document.getElementById('r-seguro').textContent=valorSeguro>0?fmt(valorSeguro):'—';
    document.getElementById('r-promo').textContent=promoLabel;
    document.getElementById('r-total').textContent=fmt(total);
    document.getElementById('valorPrevisto').value=total.toFixed(2);
    document.getElementById('resumo').style.display='block';
}
</script>
<script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body>
</html>
