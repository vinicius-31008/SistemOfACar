<?php
require_once "../auth.php";
exigirLogin();
header("Location: consultaLoteClientes.php");
exit();
