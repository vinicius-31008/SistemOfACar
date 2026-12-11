<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/config.php';

// Erros do MySQL viram exceções (padrão do PHP 8.1+), deixando explícito para PHP 7.4/8.0.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db = dbConfig();
try {
    $conexao = new mysqli($db['host'], $db['user'], $db['pass'], $db['name'], $db['port']);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo "<div style='font-family:sans-serif;padding:20px;max-width:640px'>"
       . "<h2>Erro de conexão com o banco de dados</h2>"
       . "<p>" . htmlspecialchars($e->getMessage()) . "</p>"
       . "<p>Verifique se o MySQL está rodando, se as migrations foram executadas (<code>php Database/migrate.php</code>) "
       . "e as credenciais em <code>src/Senai.SistemOfACar.php/config.local.php</code> ou nas variáveis de ambiente DB_*.</p>"
       . "</div>";
    exit();
}

$conexao->set_charset("utf8mb4");

require_once __DIR__ . '/auditoria.php';
