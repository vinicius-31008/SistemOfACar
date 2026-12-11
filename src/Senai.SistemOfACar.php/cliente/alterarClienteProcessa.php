<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin();

$id       = (int)($_POST['id'] ?? 0);
$nome     = trim($_POST['nome'] ?? '');
$cpf      = formatarCPF($_POST['cpf'] ?? '');
$cnh      = trim($_POST['cnh'] ?? '');
$dataNasc = trim($_POST['dataNasc'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$endereco = trim($_POST['endereco'] ?? '');

// Verificar se cliente está ativo
if (!verificarAtivo($conexao, 'Cliente', 'IdCliente', $id)) {
    redirecionarComErro("consultaLoteClientes.php", ["Este cliente está desativado. Não é possível editar."]);
}

$erros = [];
if ($e = validarNome($nome)) $erros[] = $e;
if ($e = validarCPF($cpf)) $erros[] = $e;
if ($e = validarEmail($email)) $erros[] = $e;
if ($e = validarDataNascimento($dataNasc)) $erros[] = $e;
if (mb_strlen($cnh) < 5) $erros[] = "CNH deve ter no mínimo 5 caracteres.";

// Unicidade (excluindo próprio registro)
if (empty($erros)) {
    if (campoJaExiste($conexao, 'Cliente', 'CPF', $cpf, $id, 'IdCliente')) $erros[] = "Este CPF já está cadastrado para outro cliente.";
    if (campoJaExiste($conexao, 'Cliente', 'CNH', $cnh, $id, 'IdCliente')) $erros[] = "Esta CNH já está cadastrada para outro cliente.";
    if ($email !== '' && campoJaExiste($conexao, 'Cliente', 'Email', $email, $id, 'IdCliente')) $erros[] = "Este e-mail já está cadastrado para outro cliente.";
}

if (!empty($erros)) redirecionarComErro("alterarCliente.php?id=$id", $erros);

$stmt = $conexao->prepare("UPDATE Cliente SET Nome=?, CPF=?, CNH=?, DataNascimento=?, Telefone=?, Email=?, Endereco=? WHERE IdCliente=?");
$stmt->bind_param("sssssssi", $nome, $cpf, $cnh, $dataNasc, $telefone, $email, $endereco, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Cliente', $id, "Alteração: $nome");
header("Location: consultaLoteClientes.php?msg=ok");
exit();
