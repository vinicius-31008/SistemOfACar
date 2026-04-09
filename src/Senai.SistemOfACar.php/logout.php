<?php
session_start();
session_destroy();
header("Location: ../Senai.SistemOfACar.html/index.php");
exit();
