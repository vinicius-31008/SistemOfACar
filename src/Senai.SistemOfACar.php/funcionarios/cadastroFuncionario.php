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
    <title>Cadastro de Funcionário — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Cadastrar Funcionário</h1>

    <?php if (!empty($_GET['erro'])): ?>
    <div class="msg-erro">Erro: <?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['msg'])): ?>
    <div class="msg-sucesso">Funcionário cadastrado com sucesso!</div>
    <?php endif; ?>

    <form action="processaFuncionarios.php" method="POST">
        <div class="form-grid">
            <div class="col-full">
                <label>Nome completo *</label>
                <input type="text" name="nome" required placeholder="Nome completo">
            </div>
            <div>
                <label>CPF *</label>
                <input type="text" name="cpf" placeholder="000.000.000-00" required maxlength="14">
            </div>
            <div>
                <label>Cargo *</label>
                <select name="cargo" required>
                    <option value="">— Selecione —</option>
                    <option value="Funcionario">Funcionário</option>
                    <option value="Gerente">Gerente</option>
                </select>
            </div>
            <div>
                <label>Telefone</label>
                <input type="tel" name="telefone" placeholder="(11) 99999-9999">
            </div>
            <div>
                <label>E-mail</label>
                <input type="email" name="email" placeholder="email@locadora.com">
            </div>
            <div>
                <label>Data de Admissão</label>
                <input type="date" name="dataAdmissao" value="<?= date('Y-m-d') ?>">
            </div>
            <div>
                <label>Senha *</label>
                <input type="password" name="senha" required placeholder="Senha de acesso">
            </div>
        </div>

        <button type="submit" class="btn-full" style="margin-top:20px">Cadastrar Funcionário</button>
    </form>

    <a href="<?= voltarMenu() ?>"><button class="btn-ghost" style="width:100%;margin-top:8px">← Voltar</button></a>
</div>
<script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body>
</html>
