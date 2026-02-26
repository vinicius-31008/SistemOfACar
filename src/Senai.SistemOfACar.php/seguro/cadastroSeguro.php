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
            <form method="post" action="processaSeguro.php">
                <label for="Nome">Nome:</label>
                <input type="text" name="nome" required>

                <label for="Descrição">Descrição:</label>
                <input type="text" name="Descricao" required>

                <label for="ValorDiaria">Valor da Diaria:</label>
                <input type="number" name="ValorDiaria" required>

                <input type="submit" value="Enviar">
            </form>
        </div>
    </body>
</html>