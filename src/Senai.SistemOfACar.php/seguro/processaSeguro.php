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
            <h1>Cadastro de cliente realizado!</h1>
            <input type="submit" value="OK">
        </form>
    </div> 
    </body>
</html>
<?php
include "../conecta.php";
$nome= $_POST['nome'];
$Descricao= $_POST['Descricao'];
$ValorDiaria= $_POST['ValorDiaria'];

$query = mysqli_query($conexao, "INSERT INTO seguro (Nome, Descricao, ValorDiaria) 
VALUES ('$nome', '$Descricao', '$ValorDiaria')");
mysqli_close($conexao);
?>