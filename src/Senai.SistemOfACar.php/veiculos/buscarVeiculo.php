<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
if ($busca !== '') {
    $like = "%$busca%";
    $stmt = $conexao->prepare("SELECT IdVeiculo, Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria, Status, Ativo FROM Veiculo WHERE Placa LIKE ? OR Marca LIKE ? OR Modelo LIKE ? OR Cor LIKE ? ORDER BY Marca, Modelo");
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $query = $stmt->get_result();
} else {
    $query = $conexao->query("SELECT IdVeiculo, Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria, Status, Ativo FROM Veiculo ORDER BY Marca, Modelo");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frota de Veículos — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Operação realizada com sucesso.</div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <h1><span class="accent"></span>Frota de Veículos</h1>
    <div class="search-bar">
        <form method="get" style="display:contents">
            <input type="text" name="busca" placeholder="Buscar por placa, marca, modelo ou cor..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Buscar</button>
        </form>
        <?php if (isGerente()): ?>
        <a href="cadastroVeiculo.php"><button class="btn-secondary">Novo Veículo</button></a>
        <?php endif; ?>
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu</button></a>
    </div>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Placa</th><th>Marca / Modelo</th><th>Ano</th>
                    <th>Cor</th><th>Categoria</th><th>Diária</th><th>Status</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($query && $query->num_rows > 0):
                while ($r = $query->fetch_assoc()):
                    $statusClass = 'badge-' . strtolower(str_replace('ã','a',$r['Status']));
            ?>
            <tr>
                <td><?= $r['IdVeiculo'] ?></td>
                <td><strong><?= htmlspecialchars($r['Placa']) ?></strong></td>
                <td><?= htmlspecialchars($r['Marca'] . ' ' . $r['Modelo']) ?></td>
                <td><?= $r['Ano'] ?></td>
                <td><?= htmlspecialchars($r['Cor']) ?></td>
                <td><?= htmlspecialchars($r['Categoria'] ?: '—') ?></td>
                <td>R$&nbsp;<?= number_format($r['ValorDiaria'], 2, ',', '.') ?></td>
                <td><span class="badge <?= $statusClass ?>"><?= $r['Status'] ?></span>
                    <?php if (!$r['Ativo']): ?><span class="badge badge-inativo">Inativo</span><?php endif; ?>
                </td>
                <td class="td-actions">
                    <a href="veiculoEspecifico.php?id=<?= $r['IdVeiculo'] ?>">Ver</a>
                    <?php if (isGerente()): ?>
                    <span class="sep">|</span>
                    <a href="veiculoAlterar.php?id=<?= $r['IdVeiculo'] ?>">Editar</a>
                    <span class="sep">|</span>
                    <a href="veiculoExcluir.php?id=<?= $r['IdVeiculo'] ?>" onclick="return confirm('Desativar este veículo?')">Desativar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="9" style="text-align:center;color:var(--silver);padding:24px">Nenhum veículo encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
