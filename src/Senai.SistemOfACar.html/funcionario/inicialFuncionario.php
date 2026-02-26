<?php
session_start();
require_once '../../Senai.SistemOfACar.php/conecta.php';

/* 1️⃣ Verifica se está logado */
if (!isset($_SESSION['cpf']) || !isset($_SESSION['cargo'])) {
    header("Location: ../../Senai.SistemOfACar.html/index.html");
    exit();
}

/* 2️⃣ Verifica se o cargo é funcionario */
if ($_SESSION['cargo'] != 'Funcionario') {
    echo "Acesso negado.";
    exit();
}

$cpf = $_SESSION['cpf'];

/* 3️⃣ Busca dados no banco */
$stmt = $conexao->prepare("SELECT Nome FROM Funcionario WHERE CPF = ?");
$stmt->bind_param("s", $cpf);
$stmt->execute();
$resultado = $stmt->get_result();
$dados = $resultado->fetch_assoc();

if (!$dados) {
    echo "Funcionário não encontrado.";
    exit();
}

$_SESSION['nome'] = $dados['Nome'];
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Of a Car</title>
        <link rel="stylesheet" href="../Senai.SistemOfACar.css/style.css">
    </head>
    <body>

        <a href="cadastroCliente.php"><button>cadastro de cliente</button></a>
        <a href="buscaCliente.php"><button>busca de cliente</button></a>

        <a href="cadastroLocacao.php"><button>cadastro de locação</button></a>
        <a href="buscaLocacao.php"><button>busca de locação</button></a>
            
    </body>
</html>