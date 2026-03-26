<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Locação</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">

    <div class="locacao-container">
        <h1>Cadastro de Locação</h1>

        <form action="inclusaoLocacao.php" method="POST">

            <label>Data Início</label>
            <input type="date" name="DataInicio" required>

            <label>Data Fim Prevista</label>
            <input type="date" name="DataFimPrevista" required>

            <label>Data Fim Real</label>
            <input type="date" name="DataFimFinal" required>

            <label>Valor Previsto</label>
            <input type="number" step="0.01" name="ValorPrevisto">

            <label>Valor Final</label>
            <input type="number" step="0.01" name="ValorFinal">

            <button type="submit">Salvar</button>

        </form>
        <br>
        <form action="../../Senai.SistemOfACar.html/funcionario/inicialFuncionario.html">
            <input type="submit" value="Voltar">
        </form>
    </div>

</body>
</html>