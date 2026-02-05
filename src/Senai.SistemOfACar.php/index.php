<?php
require_once("conecta.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cpf = mysqli_real_escape_string($conexao, $_POST['usuario']);
    $senha = mysqli_real_escape_string($conexao, $_POST['senha']);

    $sql = "SELECT * FROM Funcionario 
            WHERE CPF = '$cpf'
            AND Senha = '$senha'
            AND Ativo = 1";

    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {

        header("Location: ../Senai.SistemOfACar.html/inicial/inicial.html");
        exit();

    } else {

        header("Location: ../Senai.SistemOfACar.html/index.html?erro=1");
        exit();
    }
}
?>
