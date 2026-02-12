<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cadastro</title>
        <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    </head>
    <body>
        <div id="conteiner">
            <h1>Cadastro do cliente</h1>
            <form method="post" action="inclusaoCliente.php">
                Nome:  <input type="text" id="nome" name="nome" required>
                CPF: <input type="text" id="cpf" name="cpf" required>
                CNH: <input type="text" id="cnh" name="cnh" required>
                Data de nascimento: <input type="date" id="dataNasc" name="dataNasc" required>
                Telefone: <input type="text" id="telefone" name="telefone" required>
                Email: <input type="text" id="email" name="email" required>
                Endereço: <input type="text" id="endereco" name="endereco" required>
                <input type="submit" value="Cadastrar">
            </form>
        </div>
    </body>
</html>