<?php
/**
 * auth.php — Funções de autenticação e autorização
 * CORREÇÃO: Este arquivo agora é incluído por todos os módulos internos.
 */

function exigirLogin(string $cargo = ''): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['cpf'])) {
        header("Location: " . str_repeat("../", substr_count($_SERVER['PHP_SELF'], '/') - 2) . "Senai.SistemOfACar.html/index.html");
        exit();
    }
    if ($cargo !== '' && strtolower($_SESSION['cargo']) !== strtolower($cargo)) {
        http_response_code(403);
        echo "<p style='font-family:sans-serif;padding:20px'>⛔ Acesso negado. Sua conta não tem permissão para acessar esta página.</p>";
        echo "<p style='font-family:sans-serif;padding:0 20px'><a href='" . voltarMenu() . "'>← Voltar ao menu</a></p>";
        exit();
    }
}

function voltarMenu(): string {
    if (!isset($_SESSION['cargo'])) return '../../Senai.SistemOfACar.html/index.html';
    return strtolower($_SESSION['cargo']) === 'gerente'
        ? '../../Senai.SistemOfACar.html/gerente/inicialGerente.php'
        : '../../Senai.SistemOfACar.html/funcionario/inicialFuncionario.php';
}

function nomeUsuario(): string {
    return htmlspecialchars($_SESSION['nome'] ?? 'Usuário');
}

function isGerente(): bool {
    return isset($_SESSION['cargo']) && strtolower($_SESSION['cargo']) === 'gerente';
}
