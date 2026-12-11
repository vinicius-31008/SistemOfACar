<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM Seguro WHERE IdSeguro = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) { header("Location: buscarSeguro.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Editar Seguro — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Editar Seguro</h1>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <form action="seguroAlterarProcessa.php" method="POST">
        <input type="hidden" name="id" value="<?= $r['IdSeguro'] ?>">
        <label>Nome *</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($r['Nome']) ?>" required>
        <label>Descrição</label>
        <textarea name="descricao" rows="3"><?= htmlspecialchars($r['Descricao']) ?></textarea>
        <label>Valor da Diária (R$) *</label>
        <input type="number" name="valorDiaria" step="0.01" min="0" value="<?= $r['ValorDiaria'] ?>" required>
        <button type="submit" class="btn-full" style="margin-top:20px">Salvar Alterações</button>
    </form>
    <a href="buscarSeguro.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Cancelar</button></a>
</div></body></html>
