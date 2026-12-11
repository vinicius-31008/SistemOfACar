<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Promoção — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Cadastrar Promoção</h1>
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Promoção cadastrada com sucesso!</div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <form action="processaPromocoes.php" method="POST">
        <label>Descrição *</label>
        <input type="text" name="descricao" required placeholder="Ex: Desconto de Fim de Semana">
        <div class="form-grid">
            <div>
                <label>Tipo *</label>
                <select name="tipo" required>
                    <option value="">— Selecione —</option>
                    <option value="Desconto">Desconto (-)  </option>
                    <option value="Acrescimo">Acréscimo (+)</option>
                </select>
            </div>
            <div>
                <label>Valor (R$) *</label>
                <input type="number" name="valor" step="0.01" min="0" required placeholder="0,00">
            </div>
            <div>
                <label>Data Início *</label>
                <input type="date" name="dataInicio" required value="<?= date('Y-m-d') ?>">
            </div>
            <div>
                <label>Data Fim *</label>
                <input type="date" name="dataFim" required>
            </div>
        </div>
        <button type="submit" class="btn-full" style="margin-top:20px">Cadastrar Promoção</button>
    </form>
    <a href="buscarPromocoes.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Ver Promoções</button></a>
</div>
</body>
</html>
