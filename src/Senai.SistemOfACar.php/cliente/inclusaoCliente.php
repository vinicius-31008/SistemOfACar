<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$nome      = trim($_POST['nome']);
$cpf       = trim($_POST['cpf']);
$cnh       = trim($_POST['cnh']);
$dataNasc  = $_POST['dataNasc'];
$telefone  = trim($_POST['telefone']);
$email     = trim($_POST['email'] ?? '');
$endereco  = trim($_POST['endereco'] ?? '');
$stmt = $conexao->prepare("INSERT INTO Cliente (Nome, CPF, CNH, DataNascimento, Telefone, Email, Endereco) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssssss", $nome, $cpf, $cnh, $dataNasc, $telefone, $email, $endereco);
if ($stmt->execute()) {
    registrarAuditoria($conexao, 'INSERT', 'Cliente', $conexao->insert_id, "Cadastro: $nome ($cpf)");
    header("Location: consultaLoteClientes.php?msg=ok");
} else {
    header("Location: cadastroCliente.php?erro=" . urlencode($conexao->error));
}
exit();
