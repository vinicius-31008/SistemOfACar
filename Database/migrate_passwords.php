<?php
/**
 * migrate_passwords.php
 * Run ONCE after applying migration 016 to hash all existing plaintext passwords.
 * Usage: php Database/migrate_passwords.php
 * (Opcional: o login já converte senhas em texto puro para bcrypt automaticamente.)
 */

require_once __DIR__ . '/../src/Senai.SistemOfACar.php/config.php';
mysqli_report(MYSQLI_REPORT_OFF);

$db = dbConfig();
$conexao = @new mysqli($db['host'], $db['user'], $db['pass'], $db['name'], $db['port']);
if ($conexao->connect_error) die("Erro: " . $conexao->connect_error . "\n");
$conexao->set_charset("utf8mb4");

$result = $conexao->query("SELECT IdFuncionario, Senha FROM Funcionario");
if (!$result) die("Erro: " . $conexao->error . "\n");
$count = 0;

while ($row = $result->fetch_assoc()) {
    $senhaAtual = $row['Senha'];

    // Skip if already hashed (bcrypt hashes start with $2y$)
    if (substr($senhaAtual, 0, 4) === '$2y$') {
        echo "  [skip] ID {$row['IdFuncionario']} — já está com hash\n";
        continue;
    }

    $hash = password_hash($senhaAtual, PASSWORD_DEFAULT);
    $stmt = $conexao->prepare("UPDATE Funcionario SET Senha = ? WHERE IdFuncionario = ?");
    $stmt->bind_param("si", $hash, $row['IdFuncionario']);
    $stmt->execute();
    $count++;
    echo "  [ok]   ID {$row['IdFuncionario']} — senha migrada para bcrypt\n";
}

echo "\nPronto! $count senha(s) migrada(s).\n";
$conexao->close();
