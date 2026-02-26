<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Of a Car</title>
        <link rel="stylesheet" href="../../Senai.SisteOfACar.css">
    </head>
    <body>
        <div class="container">
        <form method="post" action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
            <h1>Cadastro de promoções realizado!</h1>
            <input type="submit" value="OK">
        </form>
    </div> 
    </body>
</html>

<?php
include "../conecta.php";
$descricao = $_POST["descricao"];
$tipo = $_POST["tipo"];
$valor = $_POST["valor"];
$dataIni = $_POST["dataIni"];
$dataFim = $_POST["dataFim"];
$ativo = $_POST["ativo"];

$query = mysqli_query($conexao, "INSERT INTO promocao (Descricao, Tipo, Valor, DataInicio, DataFim, Ativa)
VALUES ('$descricao', '$tipo', '$valor', '$dataIni', '$dataFim', '$ativo');");
mysqli_close($conexao);
?>