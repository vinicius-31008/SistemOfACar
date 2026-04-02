<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) $conexao->query("UPDATE Cliente SET Ativo = 0 WHERE IdCliente = $id");
header("Location: consultaLoteClientes.php?msg=ok");
exit();
