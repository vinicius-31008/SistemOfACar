<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');

$nome         = trim($_POST['nome'] ?? '');
$cpf          = formatarCPF($_POST['cpf'] ?? '');
$cargo        = trim($_POST['cargo'] ?? '');
$telefone     = trim($_POST['telefone'] ?? '');
$email        = trim($_POST['email'] ?? '');
$dataAdmissao = trim($_POST['dataAdmissao'] ?? '');
if (!dataValida($dataAdmissao)) $dataAdmissao = date('Y-m-d');
$senhaRaw     = trim($_POST['senha'] ?? '');

$erros = [];
if ($e = validarNome($nome)) $erros[] = $e;
if ($e = validarCPF($cpf)) $erros[] = $e;
if ($e = validarEmail($email)) $erros[] = $e;
if (mb_strlen($senhaRaw) < 4) $erros[] = "Senha deve ter no mínimo 4 caracteres.";
if (!in_array($cargo, ['Gerente', 'Funcionario'])) $erros[] = "Cargo inválido.";

// Unicidade
if (empty($erros)) {
    if (campoJaExiste($conexao, 'Funcionario', 'CPF', $cpf)) $erros[] = "Este CPF já está cadastrado no sistema.";
    if ($email !== '' && campoJaExiste($conexao, 'Funcionario', 'Email', $email)) $erros[] = "Este e-mail já está cadastrado no sistema.";
}

if (!empty($erros)) redirecionarComErro("cadastroFuncionario.php", $erros);

$senha = password_hash($senhaRaw, PASSWORD_DEFAULT);
$stmt = $conexao->prepare("INSERT INTO Funcionario (Nome, CPF, Senha, Cargo, Telefone, Email, Ativo, DataAdmissao) VALUES (?,?,?,?,?,?,1,?)");
$stmt->bind_param("sssssss", $nome, $cpf, $senha, $cargo, $telefone, $email, $dataAdmissao);
try {
    $stmt->execute();
    registrarAuditoria($conexao, 'INSERT', 'Funcionario', $conexao->insert_id, "Cadastro: $nome ($cpf)");
    header("Location: buscarFuncionario.php?msg=ok");
} catch (mysqli_sql_exception $e) {
    header("Location: cadastroFuncionario.php?erro=" . urlencode($e->getMessage()));
}
exit();
