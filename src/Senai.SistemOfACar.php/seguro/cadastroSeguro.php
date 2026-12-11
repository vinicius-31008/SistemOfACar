<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Seguro — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Cadastrar Seguro</h1>
    <?php if (!empty($_GET['msg'])): ?><div class="msg-sucesso">Seguro cadastrado com sucesso!</div><?php endif; ?>
    <?php if (!empty($_GET['erro'])): ?><div class="msg-erro"><?= htmlspecialchars($_GET['erro']) ?></div><?php endif; ?>
    <form action="processaSeguro.php" method="POST">
        <label>Nome do Seguro *</label>
        <input type="text" name="nome" required placeholder="Ex: Seguro Básico, Seguro Completo">
        <label>Descrição</label>
        <textarea name="descricao" rows="3" placeholder="Descreva as coberturas deste seguro..."></textarea>
        <label>Valor da Diária (R$) *</label>
        <input type="number" name="valorDiaria" step="0.01" min="0" required placeholder="0,00">
        <button type="submit" class="btn-full" style="margin-top:20px">Cadastrar Seguro</button>
    </form>
    <a href="buscarSeguro.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Ver Seguros</button></a>
</div>
</body>
</html>
