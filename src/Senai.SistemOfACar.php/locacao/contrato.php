<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: buscarLocacao.php"); exit(); }

$stmt = $conexao->prepare("
    SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.DataFimReal, l.ValorPrevisto, l.ValorFinal, l.Status,
           c.Nome AS NomeCliente, c.CPF, c.CNH, c.Telefone, c.Email, c.Endereco,
           f.Nome AS NomeFuncionario,
           v.Placa, v.Marca, v.Modelo, v.Ano, v.Categoria,
           co.NumeroContrato, co.DataGeracao,
           ca.Diarias, ca.ValorDiarias, ca.ValorSeguro, ca.ValorPromocao, ca.MultaAtraso, ca.ValorTotal,
           s.Nome AS NomeSeguro
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN Funcionario f ON f.IdFuncionario = l.IdFuncionario
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    LEFT JOIN Contrato co ON co.IdLocacao = l.IdLocacao
    LEFT JOIN CalculoAluguel ca ON ca.IdLocacao = l.IdLocacao
    LEFT JOIN LocacaoSeguro ls ON ls.IdLocacao = l.IdLocacao
    LEFT JOIN Seguro s ON s.IdSeguro = ls.IdSeguro
    WHERE l.IdLocacao = ?
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo "<p style='font-family:sans-serif;padding:20px'>Locação não encontrada. <a href='buscarLocacao.php'>Voltar</a></p>"; exit();
}
$d = $result->fetch_assoc();
function fmt($v) { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function fmtData($dt) { return $dt ? date('d/m/Y', strtotime($dt)) : '—'; }
$valorExibido = $d['ValorFinal'] ?? $d['ValorTotal'] ?? $d['ValorPrevisto'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrato <?= htmlspecialchars($d['NumeroContrato'] ?? '#'.$id) ?> — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="background:var(--mist);padding:24px 16px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>

<?php if (!empty($_GET['msg'])): ?>
<div style="max-width:760px;margin:0 auto 16px" class="msg-sucesso">
    Devolução registrada com sucesso! Confira o contrato abaixo.
</div>
<?php endif; ?>

<div class="contrato" id="contrato">
    <h1><span style="color:var(--red)"></span> CONTRATO DE LOCAÇÃO DE VEÍCULO</h1>
    <p class="sub">
        Nº <?= htmlspecialchars($d['NumeroContrato'] ?? 'LOC-'.$id) ?> &nbsp;·&nbsp;
        Gerado em <?= fmtData($d['DataGeracao']) ?> &nbsp;·&nbsp;
        Status: <strong><?= $d['Status'] ?></strong>
    </p>

    <div class="secao">
        <h2>Locatário (Cliente)</h2>
        <div class="linha">
            <div class="campo"><strong>Nome</strong><span><?= htmlspecialchars($d['NomeCliente']) ?></span></div>
            <div class="campo"><strong>CPF</strong><span><?= htmlspecialchars($d['CPF']) ?></span></div>
            <div class="campo"><strong>CNH</strong><span><?= htmlspecialchars($d['CNH']) ?></span></div>
        </div>
        <div class="linha">
            <div class="campo"><strong>Telefone</strong><span><?= htmlspecialchars($d['Telefone']) ?></span></div>
            <div class="campo"><strong>E-mail</strong><span><?= htmlspecialchars($d['Email']) ?></span></div>
            <div class="campo"><strong>Endereço</strong><span><?= htmlspecialchars($d['Endereco'] ?: '—') ?></span></div>
        </div>
    </div>

    <div class="secao">
        <h2>Veículo Locado</h2>
        <div class="linha">
            <div class="campo"><strong>Placa</strong><span><?= htmlspecialchars($d['Placa']) ?></span></div>
            <div class="campo"><strong>Marca / Modelo</strong><span><?= htmlspecialchars($d['Marca'].' '.$d['Modelo']) ?></span></div>
            <div class="campo"><strong>Ano</strong><span><?= $d['Ano'] ?></span></div>
            <div class="campo"><strong>Categoria</strong><span><?= htmlspecialchars($d['Categoria'] ?: '—') ?></span></div>
        </div>
    </div>

    <div class="secao">
        <h2>Período de Locação</h2>
        <div class="linha">
            <div class="campo"><strong>Data de Início</strong><span><?= fmtData($d['DataInicio']) ?></span></div>
            <div class="campo"><strong>Devolução Prevista</strong><span><?= fmtData($d['DataFimPrevista']) ?></span></div>
            <?php if ($d['DataFimReal']): ?>
            <div class="campo"><strong>Devolução Real</strong><span><?= fmtData($d['DataFimReal']) ?></span></div>
            <?php endif; ?>
            <div class="campo"><strong>Duração</strong><span><?= $d['Diarias'] ?? '—' ?> dia(s)</span></div>
        </div>
    </div>

    <?php if ($d['NomeSeguro']): ?>
    <div class="secao">
        <h2>Seguro Contratado</h2>
        <p><?= htmlspecialchars($d['NomeSeguro']) ?> — <?= fmt($d['ValorSeguro']) ?></p>
    </div>
    <?php endif; ?>

    <div class="secao">
        <h2>Cálculo do Aluguel</h2>
        <table class="calculo">
            <tr><th>Descrição</th><th style="text-align:right">Valor</th></tr>
            <tr>
                <td>Diárias (<?= $d['Diarias'] ?> × <?= fmt($d['Diarias'] ? $d['ValorDiarias']/$d['Diarias'] : 0) ?>)</td>
                <td style="text-align:right"><?= fmt($d['ValorDiarias']) ?></td>
            </tr>
            <?php if ($d['ValorSeguro'] > 0): ?>
            <tr><td>Seguro</td><td style="text-align:right"><?= fmt($d['ValorSeguro']) ?></td></tr>
            <?php endif; ?>
            <?php if ($d['ValorPromocao'] != 0): ?>
            <tr><td>Promoção / Desconto</td><td style="text-align:right"><?= fmt($d['ValorPromocao']) ?></td></tr>
            <?php endif; ?>
            <?php if ($d['MultaAtraso'] > 0): ?>
            <tr><td style="color:var(--red)">Multa por atraso</td><td style="text-align:right;color:var(--red)"><?= fmt($d['MultaAtraso']) ?></td></tr>
            <?php endif; ?>
            <tr class="total"><td>TOTAL <?= $d['Status']==='Finalizada' ? 'FINAL' : 'PREVISTO' ?></td><td style="text-align:right"><?= fmt($valorExibido) ?></td></tr>
        </table>
    </div>

    <p style="font-size:12px;color:#666;margin-top:20px;line-height:1.7">
        O locatário declara estar ciente das condições de uso do veículo, responsabilizando-se por quaisquer danos
        causados durante o período de locação não cobertos pelo seguro contratado. A devolução deverá ocorrer até
        a data prevista acima. Atrasos sujeitam o locatário ao pagamento de multa equivalente a 150% do valor diário
        por cada dia de atraso.
    </p>

    <div class="assinaturas">
        <div class="assinatura">
            <?= htmlspecialchars($d['NomeCliente']) ?><br>Locatário
        </div>
        <div class="assinatura">
            <?= htmlspecialchars($d['NomeFuncionario']) ?><br>Responsável — Locadora
        </div>
    </div>
</div>

<div class="no-print" style="text-align:center;margin:20px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
    <button onclick="window.print()">Imprimir Contrato</button>
    <a href="buscarLocacao.php"><button class="btn-secondary">Ver todas as Locações</button></a>
    <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu Principal</button></a>
</div>
</body>
</html>
