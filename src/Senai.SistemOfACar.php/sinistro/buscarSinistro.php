<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$query = $conexao->query("
    SELECT s.IdSinistro, s.Tipo, s.DataOcorrencia, s.Custo, s.Descricao,
           v.Placa, v.Marca, v.Modelo,
           l.IdLocacao, c.Nome AS NomeCliente
    FROM Sinistro s
    JOIN Veiculo v ON v.IdVeiculo = s.IdVeiculo
    LEFT JOIN Locacao l ON l.IdLocacao = s.IdLocacao
    LEFT JOIN Cliente c ON c.IdCliente = l.IdCliente
    ORDER BY s.DataOcorrencia DESC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocorrências — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Ocorrência registrada com sucesso.</div><?php endif; ?>

    <h1><span class="accent"></span>Ocorrências / Sinistros</h1>

    <div class="actions-bar" style="margin-bottom:16px">
        <a href="cadastroSinistro.php"><button>Registrar Nova Ocorrência</button></a>
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu</button></a>
    </div>

    <div class="tabela-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Tipo</th><th>Veículo</th><th>Data</th><th>Locação / Cliente</th><th>Custo</th><th>Descrição</th></tr>
            </thead>
            <tbody>
            <?php
            $tipos = [
                'Batida'    => ['label'=>'Batida/Colisão',   'bg'=>'var(--danger-bg)','color'=>'var(--danger)'],
                'Manutencao'=> ['label'=>'Manutenção',       'bg'=>'var(--warn-bg)',  'color'=>'var(--warn)'],
                'Roubo'     => ['label'=>'Roubo/Furto',      'bg'=>'#f3e8ff',         'color'=>'#6b21a8'],
                'Revisao'   => ['label'=>'Revisão',          'bg'=>'var(--info-bg)',  'color'=>'var(--info)'],
            ];
            if ($query) while ($r = $query->fetch_assoc()):
                $tp = $tipos[$r['Tipo']] ?? ['label'=>$r['Tipo'],'bg'=>'var(--mist)','color'=>'var(--silver)'];
            ?>
            <tr>
                <td><?= $r['IdSinistro'] ?></td>
                <td><span class="badge" style="background:<?= $tp['bg'] ?>;color:<?= $tp['color'] ?>"><?= $tp['label'] ?></span></td>
                <td><?= htmlspecialchars($r['Placa'].' '.$r['Marca'].' '.$r['Modelo']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($r['DataOcorrencia'])) ?></td>
                <td><?= $r['NomeCliente'] ? htmlspecialchars($r['NomeCliente'].' (#'.$r['IdLocacao'].')') : '<span style="color:var(--silver)">—</span>' ?></td>
                <td><?= $r['Custo'] ? '<strong>R$ '.number_format((float)$r['Custo'],2,',','.').'</strong>' : '—' ?></td>
                <td style="max-width:260px;word-break:break-word"><?= htmlspecialchars(mb_substr($r['Descricao'],0,80)).(mb_strlen($r['Descricao'])>80?'…':'') ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
