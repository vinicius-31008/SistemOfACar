<?php
session_start();
session_destroy();
header("Location: ../Senai.SistemOfACar.html/index.html");
exit();
