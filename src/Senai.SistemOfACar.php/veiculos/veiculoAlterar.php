<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM Veiculo WHERE IdVeiculo = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$v = $stmt->get_result()->fetch_assoc();
if (!$v) { header("Location: buscarVeiculo.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Veículo — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <?php if (!empty($_GET["erro"])): ?>
    <div class="msg-erro"><?= htmlspecialchars($_GET["erro"]) ?></div>
    <?php endif; ?>
    <h1><span class="accent"></span>Editar Veículo</h1>
    <form action="veiculoAlterarProcessa.php" method="POST">
        <input type="hidden" name="id" value="<?= $v['IdVeiculo'] ?>">
        <div class="form-grid">
            <div>
                <label>Placa *</label>
                <input type="text" name="placa" value="<?= htmlspecialchars($v['Placa']) ?>" required>
            </div>
            <div>
                <label>Marca *</label>
                <input type="text" name="marca" value="<?= htmlspecialchars($v['Marca']) ?>" required>
            </div>
            <div>
                <label>Modelo *</label>
                <input type="text" name="modelo" value="<?= htmlspecialchars($v['Modelo']) ?>" required>
            </div>
            <div>
                <label>Ano *</label>
                <input type="number" name="ano" value="<?= $v['Ano'] ?>" min="1990" max="2027" required>
            </div>
            <div>
                <label>Cor *</label>
                <input type="text" name="cor" value="<?= htmlspecialchars($v['Cor']) ?>" required>
            </div>
            <div>
                <label>Categoria</label>
                <select name="categoria">
                    <option value="">— Selecione —</option>
                    <?php foreach(['Econômico','Intermediário','SUV','Pickup','Luxo','Van / Utilitário'] as $cat): ?>
                    <option <?= $v['Categoria']===$cat?'selected':'' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Diária (R$) *</label>
                <input type="number" name="valorDiaria" step="0.01" value="<?= $v['ValorDiaria'] ?>" required>
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="Disponivel" <?= $v['Status']==='Disponivel'?'selected':'' ?>>Disponível</option>
                    <option value="Alugado"    <?= $v['Status']==='Alugado'?'selected':'' ?>>Alugado</option>
                    <option value="Manutencao" <?= $v['Status']==='Manutencao'?'selected':'' ?>>Manutenção</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-full" style="margin-top:20px">Salvar Alterações</button>
    </form>
    <a href="buscarVeiculo.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Cancelar</button></a>
</div><script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body></html>
