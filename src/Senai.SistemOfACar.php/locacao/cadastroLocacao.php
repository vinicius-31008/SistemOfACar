<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <form action="inclusaoLocacao.php" method="POST">
        Data Início: <input type="date" name="DataInicio" required><br>
        Data Fim Prevista: <input type="date" name="DataFimPrevista" required><br>
        Data Fim Real: <input type="date" name="DataFimFinal" required><br>
        Valor Previsto: <input type="number" step="0.01" name="ValorPrevisto"><br>
        Valor Final: <input type="number" step="0.01" name="ValorFinal"><br>

        <button type="submit">Salvar</button>
        </form>
    </body>
</html>