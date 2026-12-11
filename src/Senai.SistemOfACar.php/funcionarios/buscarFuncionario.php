<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
if ($busca !== '') {
    $like = "%$busca%";
    $stmt = $conexao->prepare("SELECT IdFuncionario, Nome, CPF, Cargo, Telefone, Email, Ativo FROM Funcionario WHERE Nome LIKE ? OR CPF LIKE ? OR Cargo LIKE ? ORDER BY Nome");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $query = $stmt->get_result();
} else {
    $query = $conexao->query("SELECT IdFuncionario, Nome, CPF, Cargo, Telefone, Email, Ativo FROM Funcionario ORDER BY Nome");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Operação realizada com sucesso.</div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <h1><span class="accent"></span>Funcionários</h1>
    <div class="search-bar">
        <form method="get" style="display:contents">
            <input type="text" name="busca" placeholder="Buscar por nome, CPF ou cargo..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Buscar</button>
        </form>
        <a href="cadastroFuncionario.php"><button class="btn-secondary">Novo Funcionário</button></a>
        <a href="<?= voltarMenu() ?>"><button class="btn-ghost">← Menu</button></a>
    </div>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Nome</th><th>CPF</th><th>Cargo</th><th>Telefone</th><th>E-mail</th><th>Status</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php if ($query && $query->num_rows > 0):
                while ($r = $query->fetch_assoc()):
            ?>
            <tr>
                <td><?= $r['IdFuncionario'] ?></td>
                <td><strong><?= htmlspecialchars($r['Nome']) ?></strong></td>
                <td><?= htmlspecialchars($r['CPF']) ?></td>
                <td><?= htmlspecialchars($r['Cargo']) ?></td>
                <td><?= htmlspecialchars($r['Telefone'] ?: '—') ?></td>
                <td><?= htmlspecialchars($r['Email'] ?: '—') ?></td>
                <td><span class="badge <?= $r['Ativo'] ? 'badge-ativo' : 'badge-inativo' ?>"><?= $r['Ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                <td class="td-actions">
                    <a href="funcionarioEspecifico.php?id=<?= $r['IdFuncionario'] ?>">Ver</a>
                    <span class="sep">|</span>
                    <a href="funcionarioAlterar.php?id=<?= $r['IdFuncionario'] ?>">Editar</a>
                    <span class="sep">|</span>
                    <a href="funcionarioExcluir.php?id=<?= $r['IdFuncionario'] ?>" onclick="return confirm('Desativar este funcionário?')">Desativar</a>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="8" style="text-align:center;color:var(--silver);padding:24px">Nenhum funcionário encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
