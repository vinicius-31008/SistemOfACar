<?php
    session_start()
    $_SESSION('cargo') = 2
    $sql = "SELECT Nome FROM Funcionario 
            WHERE CPF = '$cpf'";
    $resultado = mysqli_query($conexao, $sql);
    $dados = mysqli_fetch_assoc($resultado);
    $_SESSION('nome') = $dados['Nome'];

?>