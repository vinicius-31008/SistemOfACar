<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) $conexao->query("UPDATE Funcionario SET Ativo = 0 WHERE IdFuncionario = $id");
header("Location: buscarFuncionario.php?msg=ok");
exit();
