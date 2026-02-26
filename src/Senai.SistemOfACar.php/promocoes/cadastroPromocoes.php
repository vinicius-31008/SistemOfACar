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
            <h1>Cadastro de Promoções</h1>
            <form method="post" action="processaPromocoes.php">
                <label for="descricao">Descrição:</label>
                <input type="text" name="descricao" required>

                <label for="tipo">Tipo:</label>
                <input type="text" name="tipo" required>

                <label for="valor">Valor:</label>
                <input type="text" name="valor" required>

                <label for="dataIni">Data de inicio:</label>
                <input type="date" name="dataIni" required>

                <label for="dataFim">Data de fim:</label>
                <input type="date" name="dataFim" required>

                <label for="ativo">Ativo:</label>
                <input type="text" name="ativo" required>

                <input type="submit" value="Enviar">
            </form>
            <form action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
                <input type="submit" value="Voltar">
            </form>
        </div>

    </body>
</html>