<?php
require_once("conecta.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cpfRaw = trim($_POST['usuario'] ?? '');
    $senha  = trim($_POST['senha'] ?? '');
    $tipo   = trim($_POST['tipo'] ?? '');

    // Normaliza CPF: remove pontos, traços, espaços
    $cpfLimpo = preg_replace('/\D/', '', $cpfRaw);
    // Formato com máscara para compatibilidade
    $cpfFormatado = '';
    if (strlen($cpfLimpo) === 11) {
        $cpfFormatado = substr($cpfLimpo,0,3).'.'.substr($cpfLimpo,3,3).'.'.substr($cpfLimpo,6,3).'-'.substr($cpfLimpo,9,2);
    }

    // Busca por CPF limpo OU formatado (compatibilidade com dados antigos)
    $stmt = $conexao->prepare("SELECT CPF, Nome, Cargo, Senha FROM Funcionario WHERE (CPF = ? OR CPF = ?) AND Ativo = 1");
    $stmt->bind_param("ss", $cpfLimpo, $cpfFormatado);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $dados = $resultado->fetch_assoc();
        $cpfReal = $dados['CPF']; // CPF como está no banco

        // Verifica senha: bcrypt ou fallback texto puro (legado)
        $senhaValida = false;
        $senhaHash = $dados['Senha'];

        if (substr($senhaHash, 0, 4) === '$2y$' || substr($senhaHash, 0, 4) === '$2b$') {
            $senhaValida = password_verify($senha, $senhaHash);
        } else {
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
            $upd->bind_param("ss", $novoHash, $cpfReal);
            $upd->execute();
            $upd->close();
        }

        session_regenerate_id(true);
        $_SESSION['cpf']   = $cpfReal;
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
