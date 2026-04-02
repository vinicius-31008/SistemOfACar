<?php
require_once "../auth.php";
exigirLogin();
header("Location: buscarLocacao.php");
exit();
