<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$query = $conexao->query("SELECT IdPromocao, Descricao, Tipo, Valor, DataInicio, DataFim, Ativa FROM Promocao ORDER BY Ativa DESC, DataFim DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promoções — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Operação realizada.</div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <h1><span class="accent"></span>Promoções</h1>
    <div class="actions-bar" style="margin-bottom:16px">
        <a href="cadastroPromocoes.php"><button>Nova Promoção</button></a>
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu</button></a>
    </div>
    <div class="tabela-wrap"><table>
        <thead><tr><th>#</th><th>Descrição</th><th>Tipo</th><th>Valor</th><th>Início</th><th>Fim</th><th>Status</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if ($query) while ($r = $query->fetch_assoc()): ?>
        <tr>
            <td><?= $r['IdPromocao'] ?></td>
            <td><?= htmlspecialchars($r['Descricao']) ?></td>
            <td><span class="badge" style="background:<?= $r['Tipo']==='Desconto'?'var(--success-bg);color:var(--success)':'var(--warn-bg);color:var(--warn)' ?>"><?= $r['Tipo'] ?></span></td>
            <td>R$&nbsp;<?= number_format($r['Valor'],2,',','.') ?></td>
            <td><?= date('d/m/Y',strtotime($r['DataInicio'])) ?></td>
            <td><?= date('d/m/Y',strtotime($r['DataFim'])) ?></td>
            <td><span class="badge <?= $r['Ativa'] ? 'badge-ativa' : 'badge-inativo' ?>"><?= $r['Ativa'] ? 'Ativa' : 'Inativa' ?></span></td>
            <td class="td-actions">
                <a href="promocaoEspecifica.php?id=<?= $r['IdPromocao'] ?>">Ver</a>
                <span class="sep">|</span>
                <a href="promocoesAlterar.php?id=<?= $r['IdPromocao'] ?>">Editar</a>
                <span class="sep">|</span>
                <a href="promocaoExcluir.php?id=<?= $r['IdPromocao'] ?>" onclick="return confirm('Desativar promoção?')">Desativar</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table></div>
</div>
</body>
</html>
