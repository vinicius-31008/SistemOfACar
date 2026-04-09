<?php
require_once("conecta.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cpf   = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);
    $tipo  = trim($_POST['tipo']);

    $stmt = $conexao->prepare("SELECT Nome, Cargo, Senha FROM Funcionario WHERE CPF = ? AND Ativo = 1");
    $stmt->bind_param("s", $cpf);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $dados = $resultado->fetch_assoc();

        // Verifica senha: bcrypt ou fallback texto puro (legado)
        $senhaValida = false;
        $senhaHash = $dados['Senha'];

        if (substr($senhaHash, 0, 4) === '$2y$' || substr($senhaHash, 0, 4) === '$2b$') {
            $senhaValida = password_verify($senha, $senhaHash);
        } else {
            // Senha legada em texto puro
            $senhaValida = ($senha === $senhaHash);
        }

        if (!$senhaValida) {
            header("Location: ../Senai.SistemOfACar.html/index.php?erro=login");
            exit();
        }

        $cargo = $dados['Cargo'];

        if (strtolower($cargo) !== strtolower($tipo)) {
            header("Location: ../Senai.SistemOfACar.html/index.php?erro=cargo");
            exit();
        }

        // Migra automaticamente para bcrypt se necessário
        if (substr($senhaHash, 0, 4) !== '$2y$' || password_needs_rehash($senhaHash, PASSWORD_DEFAULT)) {
            $novoHash = password_hash($senha, PASSWORD_DEFAULT);
            $upd = $conexao->prepare("UPDATE Funcionario SET Senha = ? WHERE CPF = ?");
            $upd->bind_param("ss", $novoHash, $cpf);
            $upd->execute();
            $upd->close();
        }

        session_regenerate_id(true);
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
        header("Location: ../Senai.SistemOfACar.html/index.php?erro=login");
        exit();
    }
}
header("Location: ../Senai.SistemOfACar.html/index.php");
exit();
