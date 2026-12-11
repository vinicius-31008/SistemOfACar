<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$query = $conexao->query("SELECT IdSeguro, Nome, Descricao, ValorDiaria FROM Seguro ORDER BY Nome");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguros — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Operação realizada.</div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <h1><span class="accent"></span>Seguros</h1>
    <div class="actions-bar" style="margin-bottom:16px">
        <a href="cadastroSeguro.php"><button>Novo Seguro</button></a>
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu</button></a>
    </div>
    <div class="tabela-wrap"><table>
        <thead><tr><th>#</th><th>Nome</th><th>Descrição</th><th>Diária</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if ($query) while ($r = $query->fetch_assoc()): ?>
        <tr>
            <td><?= $r['IdSeguro'] ?></td>
            <td><strong><?= htmlspecialchars($r['Nome']) ?></strong></td>
            <td><?= htmlspecialchars($r['Descricao'] ?: '—') ?></td>
            <td>R$&nbsp;<?= number_format($r['ValorDiaria'],2,',','.') ?>/dia</td>
            <td class="td-actions">
                <a href="seguroEspecifico.php?id=<?= $r['IdSeguro'] ?>">Ver</a>
                <span class="sep">|</span>
                <a href="seguroAlterar.php?id=<?= $r['IdSeguro'] ?>">Editar</a>
                <span class="sep">|</span>
                <a href="seguroExcluir.php?id=<?= $r['IdSeguro'] ?>" onclick="return confirm('Excluir seguro?')">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table></div>
</div>
</body>
</html>
