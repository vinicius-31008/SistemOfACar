<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Cadastrar Cliente</h1>

    <?php if (!empty($_GET['erro'])): ?>
    <div class="msg-erro">Erro: <?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['msg'])): ?>
    <div class="msg-sucesso">Cliente cadastrado com sucesso!</div>
    <?php endif; ?>

    <form action="inclusaoCliente.php" method="POST">
        <div class="form-grid">
            <div class="col-full">
                <label>Nome completo *</label>
                <input type="text" name="nome" required placeholder="Nome completo do cliente">
            </div>
            <div>
                <label>CPF *</label>
                <input type="text" name="cpf" required placeholder="000.000.000-00" maxlength="14">
            </div>
            <div>
                <label>CNH *</label>
                <input type="text" name="cnh" required placeholder="Número da CNH">
            </div>
            <div>
                <label>Data de Nascimento *</label>
                <input type="date" name="dataNasc" required>
            </div>
            <div>
                <label>Telefone *</label>
                <input type="tel" name="telefone" required placeholder="(11) 99999-9999">
            </div>
            <div>
                <label>E-mail</label>
                <input type="email" name="email" placeholder="email@exemplo.com">
            </div>
            <div class="col-full">
                <label>Endereço</label>
                <input type="text" name="endereco" placeholder="Rua, número, bairro, cidade">
            </div>
        </div>

        <button type="submit" class="btn-full" style="margin-top:20px">Cadastrar Cliente</button>
    </form>

    <a href="<?= voltarMenu() ?>"><button class="btn-ghost" style="width:100%;margin-top:8px">← Voltar</button></a>
</div>
<script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body>
</html>
