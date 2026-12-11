<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM Promocao WHERE IdPromocao = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header("Location: buscarPromocoes.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Promoção — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Editar Promoção</h1>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <form action="promocoesAlterarProcessa.php" method="POST">
        <input type="hidden" name="id" value="<?= $p['IdPromocao'] ?>">
        <label>Descrição *</label>
        <input type="text" name="descricao" value="<?= htmlspecialchars($p['Descricao']) ?>" required>
        <div class="form-grid">
            <div>
                <label>Tipo *</label>
                <select name="tipo" required>
                    <option value="Desconto"  <?= $p['Tipo']==='Desconto'?'selected':'' ?>>Desconto</option>
                    <option value="Acrescimo" <?= $p['Tipo']==='Acrescimo'?'selected':'' ?>>Acréscimo</option>
                </select>
            </div>
            <div>
                <label>Valor (R$) *</label>
                <input type="number" name="valor" step="0.01" min="0" value="<?= $p['Valor'] ?>" required>
            </div>
            <div>
                <label>Data Início *</label>
                <input type="date" name="dataInicio" value="<?= $p['DataInicio'] ?>" required>
            </div>
            <div>
                <label>Data Fim *</label>
                <input type="date" name="dataFim" value="<?= $p['DataFim'] ?>" required>
            </div>
            <div>
                <label>Status</label>
                <select name="ativa">
                    <option value="1" <?= $p['Ativa']?'selected':'' ?>>Ativa</option>
                    <option value="0" <?= !$p['Ativa']?'selected':'' ?>>Inativa</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-full" style="margin-top:20px">Salvar</button>
    </form>
    <a href="buscarPromocoes.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Cancelar</button></a>
</div></body></html>
