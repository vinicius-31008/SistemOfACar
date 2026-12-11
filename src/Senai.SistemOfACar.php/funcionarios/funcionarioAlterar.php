<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM Funcionario WHERE IdFuncionario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$f = $stmt->get_result()->fetch_assoc();
if (!$f) { header("Location: buscarFuncionario.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Funcionário — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <?php if (!empty($_GET["erro"])): ?>
    <div class="msg-erro"><?= htmlspecialchars($_GET["erro"]) ?></div>
    <?php endif; ?>
    <h1><span class="accent"></span>Editar Funcionário</h1>
    <form action="funcionarioAlterarProcessa.php" method="POST">
        <input type="hidden" name="id" value="<?= $f['IdFuncionario'] ?>">
        <div class="form-grid">
            <div class="col-full">
                <label>Nome *</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($f['Nome']) ?>" required>
            </div>
            <div>
                <label>Cargo *</label>
                <select name="cargo" required>
                    <option value="Funcionario" <?= $f['Cargo']==='Funcionario'?'selected':'' ?>>Funcionário</option>
                    <option value="Gerente"     <?= $f['Cargo']==='Gerente'?'selected':'' ?>>Gerente</option>
                </select>
            </div>
            <div>
                <label>CPF *</label>
                <input type="text" name="cpf" value="<?= htmlspecialchars($f['CPF']) ?>" required>
            </div>
            <div>
                <label>Telefone</label>
                <input type="tel" name="telefone" value="<?= htmlspecialchars($f['Telefone']) ?>">
            </div>
            <div>
                <label>E-mail</label>
                <input type="email" name="email" value="<?= htmlspecialchars($f['Email']) ?>">
            </div>
            <div>
                <label>Nova Senha <small style="color:var(--silver)">(deixe vazio para manter)</small></label>
                <input type="password" name="senha" placeholder="••••••••">
            </div>
        </div>
        <button type="submit" class="btn-full" style="margin-top:20px">Salvar Alterações</button>
    </form>
    <a href="buscarFuncionario.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Cancelar</button></a>
</div><script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body></html>
