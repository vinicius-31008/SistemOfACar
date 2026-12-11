<?php
/**
 * migrate.php — Executa as migrations em Database/migrations (em ordem).
 *
 * Uso:
 *   php Database/migrate.php          # aplica migrations pendentes
 *   php Database/migrate.php --demo   # aplica migrations e (re)carrega os dados de bancoParaDemo.sql
 *
 * Credenciais: src/Senai.SistemOfACar.php/config.php (variáveis DB_* ou config.local.php).
 */

require_once __DIR__ . '/../src/Senai.SistemOfACar.php/config.php';

// Desabilitar exceções para tratar erros manualmente no migrador
mysqli_report(MYSQLI_REPORT_OFF);

$db       = dbConfig();
$database = $db['name'];

$conexao = @new mysqli($db['host'], $db['user'], $db['pass'], '', $db['port']);
if ($conexao->connect_error) {
    fwrite(STDERR, "Erro de conexão: " . $conexao->connect_error . "\n");
    fwrite(STDERR, "Configure as credenciais em src/Senai.SistemOfACar.php/config.local.php ou nas variáveis DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME.\n");
    exit(1);
}
$conexao->set_charset("utf8mb4");

/**
 * Executa um script SQL com várias instruções.
 * Retorna null em caso de sucesso ou a mensagem de erro.
 */
function executarScript(mysqli $conexao, string $sql): ?string {
    if (!$conexao->multi_query($sql)) {
        return $conexao->error;
    }
    // Percorre todos os resultados: um erro em qualquer instrução intermediária
    // só aparece aqui (multi_query só reporta a primeira).
    do {
        if ($res = $conexao->store_result()) $res->free();
    } while ($conexao->more_results() && $conexao->next_result());

    return $conexao->errno ? $conexao->error : null;
}

// Criar banco se não existir
$conexao->query("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
if (!$conexao->select_db($database)) {
    fwrite(STDERR, "Não foi possível selecionar o banco `$database`: " . $conexao->error . "\n");
    exit(1);
}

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

    $stmt = $conexao->prepare("SELECT id FROM migrations WHERE migration = ?");
    $stmt->bind_param("s", $file);
    $stmt->execute();
    $jaExecutada = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    if ($jaExecutada) {
        echo "  [skip] $file (já executada)\n";
        $ignoradas++;
        continue;
    }

    $sql = file_get_contents($migrationsPath . "/" . $file);
    if (empty(trim($sql))) continue;

    $erro = executarScript($conexao, $sql);
    // Algumas migrations trocam o banco atual (USE ...); volta para o banco configurado.
    $conexao->select_db($database);

    if ($erro === null) {
        $stmt = $conexao->prepare("INSERT INTO migrations (migration) VALUES (?)");
        $stmt->bind_param("s", $file);
        $stmt->execute();
        $stmt->close();
        echo "  [ok]   $file\n";
        $executadas++;
    } else {
        echo "  [erro] $file: $erro\n";
        $erros++;
        break; // as próximas migrations dependem desta
    }
}

echo "\nMigrations: $executadas executada(s), $ignoradas ignorada(s), $erros erro(s).\n";

if ($erros === 0 && in_array('--demo', $argv ?? [], true)) {
    $demo = file_get_contents(__DIR__ . '/../bancoParaDemo.sql');
    // O script de demo usa "USE sistemOfACar;" — respeita o nome configurado.
    $demo = preg_replace('/^\s*USE\s+\w+\s*;/mi', '', $demo);
    $erro = executarScript($conexao, $demo);
    if ($erro === null) {
        echo "Dados de demonstração carregados (bancoParaDemo.sql). Senha de todos os funcionários: senha123\n";
    } else {
        echo "[erro] bancoParaDemo.sql: $erro\n";
        $erros++;
    }
}

$conexao->close();
exit($erros > 0 ? 1 : 0);
