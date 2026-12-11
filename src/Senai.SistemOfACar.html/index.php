<?php require_once __DIR__ . '/../Senai.SistemOfACar.php/icones.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Of a Car — Login</title>
    <link rel="stylesheet" href="../Senai.SistemOfACar.css/style.css">
</head>
<body class="login-page">
<div style="width:100%;max-width:440px">
    <div class="container">
        <div class="brand-logo">
            <div class="logo-icon"><?= icone('carro', 28) ?></div>
            <div class="logo-name">System Of a Car</div>
            <div class="logo-sub">Locadora de Veículos</div>
        </div>
        <p class="login-title">Entre com suas credenciais para continuar</p>

        <?php if (isset($_GET['erro'])): ?>
            <div class="msg-erro">
                <?= $_GET['erro'] === 'cargo'
                    ? 'O tipo de acesso selecionado não corresponde ao cadastro.'
                    : 'CPF ou senha inválidos. Tente novamente.' ?>
            </div>
        <?php endif; ?>

        <form method="post" action="../Senai.SistemOfACar.php/index.php">
            <label for="usuario" style="margin-top:0">CPF</label>
            <input type="text" id="usuario" name="usuario" placeholder="000.000.000-00" required autocomplete="username" inputmode="numeric" autofocus>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="••••••••" required autocomplete="current-password">

            <label for="tipo">Tipo de acesso</label>
            <select name="tipo" id="tipo" required>
                <option value="">Selecione</option>
                <option value="Funcionario">Funcionário</option>
                <option value="Gerente">Gerente</option>
            </select>

            <button type="submit" class="btn-full" style="margin-top:24px;height:44px">Entrar <?= icone('seta', 16) ?></button>
        </form>
    </div>
    <p class="login-footer">© <?= date('Y') ?> System Of a Car · Sistema de gestão de locadora</p>
</div>
<script>
// Máscara de CPF no campo de login
document.getElementById('usuario').addEventListener('input', function() {
    var v = this.value.replace(/\D/g, '').substring(0, 11);
    if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
    else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
    else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
    this.value = v;
});
</script>
</body>
</html>
