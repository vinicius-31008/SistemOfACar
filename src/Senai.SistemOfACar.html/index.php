<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Of a Car — Login</title>
    <link rel="stylesheet" href="../Senai.SistemOfACar.css/style.css">
</head>
<body class="login-page">
<div class="container">
    <div class="brand-logo">
        <div class="logo-icon">🚗</div>
        <div class="logo-name">System Of a Car</div>
        <div class="logo-sub">Locadora de Veículos</div>
    </div>

    <?php if (isset($_GET['erro'])): ?>
        <div class="msg-erro">
            <?= $_GET['erro'] === 'cargo'
                ? '⚠️ Cargo selecionado não corresponde ao cadastro.'
                : '❌ CPF ou senha inválidos. Tente novamente.' ?>
        </div>
    <?php endif; ?>

    <form method="post" action="../Senai.SistemOfACar.php/index.php">
        <label for="usuario">CPF</label>
        <input type="text" id="usuario" name="usuario" placeholder="000.000.000-00" required autocomplete="username">

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required autocomplete="current-password">

        <label for="tipo">Tipo de acesso</label>
        <select name="tipo" id="tipo" required>
            <option value="">— Selecione —</option>
            <option value="Funcionario">Funcionário</option>
            <option value="Gerente">Gerente</option>
        </select>

        <button type="submit" class="btn-full" style="margin-top:20px">Entrar →</button>
    </form>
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
