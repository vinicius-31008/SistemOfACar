<?php
require_once "../auth.php";
exigirLogin();
$id = (int)($_GET['id'] ?? 0);
header("Location: alterarCliente.php?id=$id");
exit();
