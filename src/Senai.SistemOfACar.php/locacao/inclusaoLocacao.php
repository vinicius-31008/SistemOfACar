<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>inclusao</title>
        <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    </head>
    <body>
        <h1>Conectado com sucesso</h1>
        <form method="POST" action="../../Senai.SistemOfACar.html/gerente/incialGerente.php">
            <input type="submit" value="Sair">
        </form>
    </body>
</html>
<?php
    include "../conecta.php";
    $dataInicio = $_POST["DataInicio"];
    $dataFimPrefista = $_POST["DataFimPrevista"];
    $dataFinal = $_POST["DataFimFinal"];
    $valorPrevisto = $_POST["ValorPrevisto"];
    $valorFinal = $_POST["ValorFinal"];
    




    $query = mysqli_query($conexao, "INSERT INTO locacao (DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal) 
    VALUES ('$dataInicio', '$dataFimPrefista', '$dataFinal', '$valorPrevisto', '$valorFinal');");
    mysqli_close($conexao);
?>