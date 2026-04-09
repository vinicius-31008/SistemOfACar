<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$id       = (int)$_POST['id'];
$nome     = trim($_POST['nome']);
$cpf      = trim($_POST['cpf']);
$cnh      = trim($_POST['cnh']);
$dataNasc = $_POST['dataNasc'];
$telefone = trim($_POST['telefone']);
$email    = trim($_POST['email'] ?? '');
$endereco = trim($_POST['endereco'] ?? '');
$stmt = $conexao->prepare("UPDATE Cliente SET Nome=?, CPF=?, CNH=?, DataNascimento=?, Telefone=?, Email=?, Endereco=? WHERE IdCliente=?");
$stmt->bind_param("sssssssi", $nome, $cpf, $cnh, $dataNasc, $telefone, $email, $endereco, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Cliente', $id, "Alteração: $nome");
header("Location: consultaLoteClientes.php?msg=ok");
exit();
