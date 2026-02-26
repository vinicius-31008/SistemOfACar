<?php
session_start();
require_once '../Senai.SistemOfACar.php/conecta.php';

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];
$tipo   = $_POST['tipo'];

$stmt = $conexao->prepare("SELECT CPF, Cargo, Senha FROM Funcionario WHERE CPF = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {

    $dados = $resultado->fetch_assoc();

    if ($senha !== $dados['Senha']) {
        echo "Login inválido.";
        exit();
    }

    if ($dados['Cargo'] !== $tipo) {
        echo "Cargo incorreto.";
        exit();
    }

    $_SESSION['cpf'] = $dados['CPF'];
    $_SESSION['cargo'] = $dados['Cargo'];

    if ($tipo === 'Gerente') {
        header("Location: ../Senai.SistemOfACar.html/gerente/inicialGerente.php");
    } else {
        header("Location: ../Senai.SistemOfACar.html/funcionario/inicialFuncionario.php");
    }

    exit();

} else {
    echo "Login inválido.";
}

?>