<?php
// Conecta diretamente sem usar conecta.php para evitar session_start
$host     = "127.0.0.1";
$user     = "root";
$password = "";
$database = "sistemOfACar";

$conexao = new mysqli($host, $user, $password);
if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}
$conexao->set_charset("utf8mb4");

// Desabilitar exceções para tratar erros manualmente no migrador
mysqli_report(MYSQLI_REPORT_OFF);

// Criar banco se não existir
$conexao->query("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conexao->select_db($database);

// Criar tabela de controle de migrations
$conexao->query("CREATE TABLE IF NOT EXISTS migrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(191) NOT NULL UNIQUE,
    executada_em DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$migrationsPath = __DIR__ . "/migrations";
$files = scandir($migrationsPath);
sort($files);

$executadas = 0;
$ignoradas  = 0;
$erros      = 0;

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== "sql") continue;

    $check = $conexao->query("SELECT id FROM migrations WHERE migration = '$file'");
    if ($check && $check->num_rows > 0) {
        echo "  [skip] $file (já executada)\n";
        $ignoradas++;
        continue;
    }

    $sql = file_get_contents($migrationsPath . "/" . $file);
    if (empty(trim($sql))) continue;

    if ($conexao->multi_query($sql)) {
        // Drenar todos os result sets do multi_query
        do { $conexao->store_result(); } while ($conexao->more_results() && $conexao->next_result());

        $conexao->query("INSERT INTO migrations (migration) VALUES ('$file')");
        echo "  [ok]   $file\n";
        $executadas++;
    } else {
        echo "  [erro] $file: " . $conexao->error . "\n";
        $erros++;
        // Drenar em caso de erro parcial
        while ($conexao->more_results() && $conexao->next_result()) { $conexao->store_result(); }
    }
}

echo "\nPronto! $executadas executada(s), $ignoradas ignorada(s), $erros erro(s).\n";
$conexao->close();
