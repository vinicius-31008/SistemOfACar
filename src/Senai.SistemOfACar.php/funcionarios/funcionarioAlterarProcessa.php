<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');

$id       = (int)($_POST['id'] ?? 0);
$nome     = trim($_POST['nome'] ?? '');
$cargo    = trim($_POST['cargo'] ?? '');
$cpf      = formatarCPF($_POST['cpf'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$senha    = trim($_POST['senha'] ?? '');

// Verificar se funcionário está ativo
if (!verificarAtivo($conexao, 'Funcionario', 'IdFuncionario', $id)) {
    redirecionarComErro("buscarFuncionario.php", ["Este funcionário está desativado. Não é possível editar."]);
}

$erros = [];
if ($e = validarNome($nome)) $erros[] = $e;
if ($e = validarCPF($cpf)) $erros[] = $e;
if ($e = validarEmail($email)) $erros[] = $e;
if (!in_array($cargo, ['Gerente', 'Funcionario'])) $erros[] = "Cargo inválido.";
if ($senha !== '' && mb_strlen($senha) < 4) $erros[] = "Senha deve ter no mínimo 4 caracteres.";

// Unicidade (excluindo próprio registro)
if (empty($erros)) {
    if (campoJaExiste($conexao, 'Funcionario', 'CPF', $cpf, $id, 'IdFuncionario')) $erros[] = "Este CPF já está cadastrado para outro funcionário.";
    if ($email !== '' && campoJaExiste($conexao, 'Funcionario', 'Email', $email, $id, 'IdFuncionario')) $erros[] = "Este e-mail já está cadastrado para outro funcionário.";
}

if (!empty($erros)) redirecionarComErro("funcionarioAlterar.php?id=$id", $erros);

// Se o gerente está editando a própria conta, mantém a sessão consistente
$editandoProprio = idFuncionarioLogado($conexao) === $id;

if ($senha !== '') {
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $conexao->prepare("UPDATE Funcionario SET Nome=?, Cargo=?, CPF=?, Telefone=?, Email=?, Senha=? WHERE IdFuncionario=?");
    $stmt->bind_param("ssssssi", $nome, $cargo, $cpf, $telefone, $email, $hash, $id);
} else {
    $stmt = $conexao->prepare("UPDATE Funcionario SET Nome=?, Cargo=?, CPF=?, Telefone=?, Email=? WHERE IdFuncionario=?");
    $stmt->bind_param("sssssi", $nome, $cargo, $cpf, $telefone, $email, $id);
}
$stmt->execute();
if ($editandoProprio) {
    $_SESSION['cpf']   = $cpf;
    $_SESSION['nome']  = $nome;
    $_SESSION['cargo'] = $cargo;
}
registrarAuditoria($conexao, 'UPDATE', 'Funcionario', $id, "Alteração: $nome");
header("Location: buscarFuncionario.php?msg=ok");
exit();
