<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
if ($busca !== '') {
    $like = "%$busca%";
    $stmt = $conexao->prepare("SELECT IdCliente, Nome, CPF, Telefone, Email, Ativo FROM Cliente WHERE Nome LIKE ? OR CPF LIKE ? OR Email LIKE ? OR Telefone LIKE ? ORDER BY Nome");
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $query = $stmt->get_result();
} else {
    $query = $conexao->query("SELECT IdCliente, Nome, CPF, Telefone, Email, Ativo FROM Cliente ORDER BY Nome");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Operação realizada com sucesso.</div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <h1><span class="accent"></span>Clientes</h1>
    <div class="search-bar">
        <form method="get" style="display:contents">
            <input type="text" name="busca" placeholder="Buscar por nome, CPF, e-mail ou telefone..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Buscar</button>
        </form>
        <a href="cadastroCliente.php"><button class="btn-secondary">Novo Cliente</button></a>
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu</button></a>
    </div>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Nome</th><th>CPF</th><th>Telefone</th><th>E-mail</th><th>Status</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php if ($query && $query->num_rows > 0):
                while ($r = $query->fetch_assoc()):
            ?>
            <tr>
                <td><?= $r['IdCliente'] ?></td>
                <td><strong><?= htmlspecialchars($r['Nome']) ?></strong></td>
                <td><?= htmlspecialchars($r['CPF']) ?></td>
                <td><?= htmlspecialchars($r['Telefone'] ?: '—') ?></td>
                <td><?= htmlspecialchars($r['Email'] ?: '—') ?></td>
                <td><span class="badge <?= $r['Ativo'] ? 'badge-ativo' : 'badge-inativo' ?>"><?= $r['Ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                <td class="td-actions">
                    <a href="consultaEscolhaCliente.php?id=<?= $r['IdCliente'] ?>">Ver</a>
                    <span class="sep">|</span>
                    <a href="alterarCliente.php?id=<?= $r['IdCliente'] ?>">Editar</a>
                    <?php if (isGerente()): ?>
                    <span class="sep">|</span>
                    <a href="excluirCliente.php?id=<?= $r['IdCliente'] ?>" onclick="return confirm('Desativar este cliente?')">Desativar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="7" style="text-align:center;color:var(--silver);padding:24px">Nenhum cliente encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
