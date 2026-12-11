<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

// Marcar todos como visualizados
$conexao->query("UPDATE AlertaAtraso SET Visualizado = 1 WHERE Visualizado = 0");

$query = $conexao->query("
    SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.Status,
           c.Nome AS NomeCliente, c.Telefone, c.Email,
           v.Placa, v.Marca, v.Modelo,
           DATEDIFF(NOW(), l.DataFimPrevista) AS DiasAtraso,
           ca.ValorDiarias / NULLIF(ca.Diarias,0) AS ValorDiaria
    FROM Locacao l
    JOIN Cliente c ON c.IdCliente = l.IdCliente
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    LEFT JOIN CalculoAluguel ca ON ca.IdLocacao = l.IdLocacao
    WHERE l.Status IN ('Ativa','Atrasada') AND l.DataFimPrevista < NOW()
    ORDER BY DiasAtraso DESC
");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas de Atraso — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <h1><span class="accent"></span>Alertas de Atraso</h1>

    <?php if ($query && $query->num_rows > 0): ?>
    <div class="alerta-banner"><?= $query->num_rows ?> locação(ões) com devolução em atraso.</div>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Cliente</th><th>Contato</th><th>Veículo</th>
                    <th>Devolução Prevista</th><th>Dias em Atraso</th><th>Multa Estimada</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($r = $query->fetch_assoc()):
                $dias   = (int)$r['DiasAtraso'];
                $multa  = $dias * (float)($r['ValorDiaria'] ?? 0) * 1.5;
                $classe = $dias >= 3 ? 'atraso-grave' : 'atraso-medio';
            ?>
            <tr class="<?= $classe ?>">
                <td><?= $r['IdLocacao'] ?></td>
                <td><strong><?= htmlspecialchars($r['NomeCliente']) ?></strong></td>
                <td>
                    <?= htmlspecialchars($r['Telefone']) ?>
                    <?php if ($r['Email']): ?><br><small style="color:var(--silver)"><?= htmlspecialchars($r['Email']) ?></small><?php endif; ?>
                </td>
                <td><?= htmlspecialchars($r['Placa'].' '.$r['Marca'].' '.$r['Modelo']) ?></td>
                <td><?= date('d/m/Y', strtotime($r['DataFimPrevista'])) ?></td>
                <td class="multa"><?= $dias ?> dia(s)</td>
                <td class="multa">R$&nbsp;<?= number_format($multa, 2, ',', '.') ?></td>
                <td>
                    <a href="../devolucao/devolucao.php?id=<?= $r['IdLocacao'] ?>" class="btn btn-sm">Devolver</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="msg-sucesso">Nenhuma locação em atraso no momento. Tudo em ordem!</div>
    <?php endif; ?>

    <div class="actions-bar" style="margin-top:16px">
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Voltar ao Menu</button></a>
        <a href="buscarLocacao.php"><button class="btn-secondary">Ver todas as locações</button></a>
    </div>
</div>
</body>
</html>
