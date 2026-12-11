<?php
/**
 * config.php — Configuração do banco de dados.
 *
 * Ordem de prioridade (o primeiro que existir vence):
 *   1. Variáveis de ambiente: DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME
 *   2. Arquivo config.local.php (nesta mesma pasta, NÃO versionado) retornando um array:
 *        <?php return ['host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'pass' => 'minhaSenha', 'name' => 'sistemOfACar'];
 *   3. Valores padrão abaixo (WAMP/XAMPP: root sem senha).
 */

function dbConfig(): array {
    static $cfg = null;
    if ($cfg !== null) return $cfg;

    $cfg = [
        'host' => '127.0.0.1',
        'port' => 3306,
        'user' => 'root',
        'pass' => '',
        'name' => 'sistemOfACar',
    ];

    $local = __DIR__ . '/config.local.php';
    if (is_file($local)) {
        $over = require $local;
        if (is_array($over)) $cfg = array_merge($cfg, $over);
    }

    $env = [
        'host' => 'DB_HOST',
        'port' => 'DB_PORT',
        'user' => 'DB_USER',
        'pass' => 'DB_PASS',
        'name' => 'DB_NAME',
    ];
    foreach ($env as $key => $var) {
        $val = getenv($var);
        if ($val !== false) $cfg[$key] = $val;
    }

    $cfg['port'] = (int)$cfg['port'];
    return $cfg;
}
