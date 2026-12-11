<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin();
atualizarStatusLocacoes($conexao);

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

if ($busca !== '') {
    $like = "%$busca%";
    $idBusca = (int)$busca;
    $stmt = $conexao->prepare("
        SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.DataFimReal,
               l.Status, l.ValorPrevisto, l.ValorFinal,
               c.Nome AS NomeCliente, v.Placa, v.Marca, v.Modelo
        FROM Locacao l
        JOIN Cliente c ON c.IdCliente = l.IdCliente
        JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
        JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
        WHERE c.Nome LIKE ? OR c.CPF LIKE ? OR v.Placa LIKE ? OR l.IdLocacao = ?
        ORDER BY l.IdLocacao DESC
    ");
    $stmt->bind_param("sssi", $like, $like, $like, $idBusca);
    $stmt->execute();
    $query = $stmt->get_result();
} else {
    $query = $conexao->query("
        SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.DataFimReal,
               l.Status, l.ValorPrevisto, l.ValorFinal,
               c.Nome AS NomeCliente, v.Placa, v.Marca, v.Modelo
        FROM Locacao l
        JOIN Cliente c ON c.IdCliente = l.IdCliente
        JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
        JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
        ORDER BY l.IdLocacao DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locações — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso"><?= $_GET['msg'] === 'cancelado' ? 'Agendamento cancelado.' : 'Operação realizada com sucesso.' ?></div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>

    <h1><span class="accent"></span>Locações</h1>

    <div class="search-bar">
        <form method="get" style="display:contents">
            <input type="text" name="busca" placeholder="Buscar por cliente, CPF, placa ou nº da locação..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Buscar</button>
        </form>
        <a href="cadastroLocacao.php"><button class="btn-secondary">Nova Locação</button></a>
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu</button></a>
    </div>

    <div class="tabela-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Cliente</th><th>Veículo</th><th>Início</th>
                    <th>Devolução Prevista</th><th>Status</th><th>Valor</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($query && $query->num_rows > 0):
                while ($r = $query->fetch_assoc()):
                    $st = strtolower($r['Status']);
            ?>
            <tr>
                <td><?= $r['IdLocacao'] ?></td>
                <td><?= htmlspecialchars($r['NomeCliente']) ?></td>
                <td><?= htmlspecialchars($r['Placa'].' '.$r['Marca'].' '.$r['Modelo']) ?></td>
                <td><?= date('d/m/Y', strtotime($r['DataInicio'])) ?></td>
                <td><?= date('d/m/Y', strtotime($r['DataFimPrevista'])) ?></td>
                <td><span class="status-<?= $st ?>"><?= $r['Status'] ?></span></td>
                <td>R$&nbsp;<?= number_format((float)($r['ValorFinal'] ?? $r['ValorPrevisto']), 2, ',', '.') ?></td>
                <td class="td-actions">
                    <a href="contrato.php?id=<?= $r['IdLocacao'] ?>">Contrato</a>
                    <?php if (in_array($r['Status'], ['Ativa','Atrasada'])): ?>
                    <span class="sep">|</span>
                    <a href="../devolucao/devolucao.php?id=<?= $r['IdLocacao'] ?>">Devolver</a>
                    <span class="sep">|</span>
                    <a href="../sinistro/cadastroSinistro.php?id=<?= $r['IdLocacao'] ?>">Sinistro</a>
                    <?php elseif ($r['Status'] === 'Agendada'): ?>
                    <span class="sep">|</span>
                    <a href="../devolucao/devolucao.php?id=<?= $r['IdLocacao'] ?>">Cancelar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="8" style="text-align:center;color:var(--silver);padding:24px">Nenhuma locação encontrada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
