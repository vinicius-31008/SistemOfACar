<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin();

$nome      = trim($_POST['nome'] ?? '');
$cpf       = formatarCPF($_POST['cpf'] ?? '');
$cnh       = trim($_POST['cnh'] ?? '');
$dataNasc  = trim($_POST['dataNasc'] ?? '');
$telefone  = trim($_POST['telefone'] ?? '');
$email     = trim($_POST['email'] ?? '');
$endereco  = trim($_POST['endereco'] ?? '');

$erros = [];

// Sanitização e formato
if ($e = validarNome($nome)) $erros[] = $e;
if ($e = validarCPF($cpf)) $erros[] = $e;
if ($e = validarEmail($email)) $erros[] = $e;
if ($e = validarDataNascimento($dataNasc)) $erros[] = $e;
if (mb_strlen($cnh) < 5) $erros[] = "CNH deve ter no mínimo 5 caracteres.";

// Unicidade
if (empty($erros)) {
    if (campoJaExiste($conexao, 'Cliente', 'CPF', $cpf)) $erros[] = "Este CPF já está cadastrado no sistema.";
    if (campoJaExiste($conexao, 'Cliente', 'CNH', $cnh)) $erros[] = "Esta CNH já está cadastrada no sistema.";
    if ($email !== '' && campoJaExiste($conexao, 'Cliente', 'Email', $email)) $erros[] = "Este e-mail já está cadastrado no sistema.";
}

if (!empty($erros)) redirecionarComErro("cadastroCliente.php", $erros);

$stmt = $conexao->prepare("INSERT INTO Cliente (Nome, CPF, CNH, DataNascimento, Telefone, Email, Endereco) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssssss", $nome, $cpf, $cnh, $dataNasc, $telefone, $email, $endereco);
try {
    $stmt->execute();
    registrarAuditoria($conexao, 'INSERT', 'Cliente', $conexao->insert_id, "Cadastro: $nome ($cpf)");
    header("Location: consultaLoteClientes.php?msg=ok");
} catch (mysqli_sql_exception $e) {
    header("Location: cadastroCliente.php?erro=" . urlencode($e->getMessage()));
}
exit();
