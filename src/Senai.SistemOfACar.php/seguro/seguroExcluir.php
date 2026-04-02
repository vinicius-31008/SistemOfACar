<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) $conexao->query("DELETE FROM Seguro WHERE IdSeguro = $id");
header("Location: buscarSeguro.php?msg=ok");
exit();
