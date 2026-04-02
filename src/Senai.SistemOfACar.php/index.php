<?php
session_start();
require_once("conecta.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cpf   = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);
    $tipo  = trim($_POST['tipo']);

    // CORREÇÃO: usar password_hash no futuro; por ora mantém compatível com dados existentes
    $stmt = $conexao->prepare("SELECT Nome, Cargo FROM Funcionario WHERE CPF = ? AND Senha = ? AND Ativo = 1");
    $stmt->bind_param("ss", $cpf, $senha);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $dados = $resultado->fetch_assoc();
        $cargo = $dados['Cargo'];

        if (strtolower($cargo) !== strtolower($tipo)) {
            header("Location: ../Senai.SistemOfACar.html/index.html?erro=cargo");
            exit();
        }

        session_regenerate_id(true); // Previne session fixation
        $_SESSION['cpf']   = $cpf;
        $_SESSION['cargo'] = $cargo;
        $_SESSION['nome']  = $dados['Nome'];

        if (strtolower($cargo) === "gerente") {
            header("Location: ../Senai.SistemOfACar.html/gerente/inicialGerente.php");
        } else {
            header("Location: ../Senai.SistemOfACar.html/funcionario/inicialFuncionario.php");
        }
        exit();
    } else {
        header("Location: ../Senai.SistemOfACar.html/index.html?erro=login");
        exit();
    }
}
// Acesso direto sem POST → redireciona para login
header("Location: ../Senai.SistemOfACar.html/index.html");
exit();
