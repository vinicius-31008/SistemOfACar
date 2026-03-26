<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Of a Car</title>
        <link rel="stylesheet" href="../../Senai.SisteOfACar.css/style.css">
    </head>
    <body>
        <div class="container">
        <form method="post" action="../../Senai.SistemOfACar.html/gerente/inicialGerente.php">
            <h1>Cadastro do funcionario realizado!</h1>
            <input type="submit" value="OK">
        </form>
    </div>

</body>
</html>

<?php
include "../conecta.php";
$nome = $_POST["nome"];
$telefone = $_POST["telefone"];
$CPF = $_POST["cpf"];
$senha = $_POST['pass'];
$cargo = $_POST['cargo'];
$email = $_POST["email"];
$dataAtual = date("Y-m-d H:i:s");

$query = mysqli_query($conn, "INSERT INTO funcionario (Nome, Telefone, CPF, Senha, Email, Cargo, DataAdmissao) 
VALUES ('$nome', '$telefone', '$CPF', '$senha', '$email', '$cargo', '$dataAtual');");
mysqli_close($conn);
?>