<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>inclusao</title>
        <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    </head>
    <body>
        <h1>Voce foi cadastrado com sucesso</h1>
        <form method="POST" action="../../Senai.SistemOfACar.html/funcionario/inicialFuncionario.html">
            <input type="submit" value="Voltar">
        </form>
    </body>
</html>
<?php
include "../conecta.php";
$nome = $_POST["nome"];
$telefone = $_POST["telefone"];
$cpf = $_POST["cpf"];
$cnh = $_POST["cnh"];
$email = $_POST["email"];
$endereco = $_POST["endereco"];
$dataNasc = $_POST["dataNasc"];




$query = mysqli_query($conexao, "INSERT INTO Cliente (Nome, Telefone, CPF, CNH, Email, Endereco, DataNascimento) 
VALUES ('$nome', '$telefone', '$cpf', '$cnh', '$email', '$endereco', '$dataNasc');");
mysqli_close($conexao);
?>