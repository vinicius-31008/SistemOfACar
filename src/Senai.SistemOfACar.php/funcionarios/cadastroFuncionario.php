<!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Of a Car</title>
        <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    </head>
    <body>

        <div class="container">
            <h1>Cadastro de Funcionarios</h1>
            <form method="post" action="processaFuncionarios.php">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" required>

                <label for="cargo">Cargo:</label>
                <input type="text" name="cargo" required>

                <label for="cpf">CPF:</label>
                <input type="text" name="cpf" required>

                <label for="pass">password:</label>
                <input type="text" name="pass" required>

                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" required>

                <label for="email">E-mail:</label>
                <input type="text" name="email" required>

                <input type="submit" value="Enviar">
            </form>
            <form action="../../Senai.SistemOfACar.html/gerente/inicialGerente.php">
                <input type="submit" value="Voltar">
            </form>
        </div>

    </body>
</html>