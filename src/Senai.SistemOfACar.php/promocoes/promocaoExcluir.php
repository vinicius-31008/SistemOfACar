<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) $conexao->query("UPDATE Promocao SET Ativa = 0 WHERE IdPromocao = $id");
header("Location: buscarPromocoes.php?msg=ok");
exit();
