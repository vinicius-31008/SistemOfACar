<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM Cliente WHERE IdCliente = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$c = $stmt->get_result()->fetch_assoc();
if (!$c) { header("Location: consultaLoteClientes.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Cliente — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <?php if (!empty($_GET["erro"])): ?>
    <div class="msg-erro"><?= htmlspecialchars($_GET["erro"]) ?></div>
    <?php endif; ?>
    <h1><span class="accent"></span>Editar Cliente</h1>
    <form action="alterarClienteProcessa.php" method="POST">
        <input type="hidden" name="id" value="<?= $c['IdCliente'] ?>">
        <div class="form-grid">
            <div class="col-full">
                <label>Nome *</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($c['Nome']) ?>" required>
            </div>
            <div>
                <label>CPF *</label>
                <input type="text" name="cpf" value="<?= htmlspecialchars($c['CPF']) ?>" required>
            </div>
            <div>
                <label>CNH *</label>
                <input type="text" name="cnh" value="<?= htmlspecialchars($c['CNH']) ?>" required>
            </div>
            <div>
                <label>Data de Nascimento *</label>
                <input type="date" name="dataNasc" value="<?= $c['DataNascimento'] ?>" required>
            </div>
            <div>
                <label>Telefone *</label>
                <input type="text" name="telefone" value="<?= htmlspecialchars($c['Telefone']) ?>" required>
            </div>
            <div>
                <label>E-mail</label>
                <input type="email" name="email" value="<?= htmlspecialchars($c['Email']) ?>">
            </div>
            <div class="col-full">
                <label>Endereço</label>
                <input type="text" name="endereco" value="<?= htmlspecialchars($c['Endereco']) ?>">
            </div>
        </div>
        <button type="submit" class="btn-full" style="margin-top:20px">Salvar Alterações</button>
    </form>
    <a href="consultaLoteClientes.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Cancelar</button></a>
</div><script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body></html>
