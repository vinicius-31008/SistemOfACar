<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$host     = "127.0.0.1";
$user     = "root";
$password = "";
$database = "sistemOfACar";

$conexao = new mysqli($host, $user, $password, $database);

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");

require_once __DIR__ . '/auditoria.php';
