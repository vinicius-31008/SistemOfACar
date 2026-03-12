<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "sistemOfACar";

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database");

mysqli_select_db($conn, $database);

return $conn;