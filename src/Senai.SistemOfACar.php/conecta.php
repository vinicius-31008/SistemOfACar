<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "sistemOfACar";

$conexao = mysqli_connect($host, $user, $password);

if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
}

mysqli_query($conexao, "CREATE DATABASE IF NOT EXISTS $database");

mysqli_select_db($conexao, $database);

return $conexao;