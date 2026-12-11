<?php
/**
 * auth.php — Funções de autenticação e autorização
 * CORREÇÃO: Este arquivo agora é incluído por todos os módulos internos.
 */

function exigirLogin(string $cargo = ''): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['cpf'])) {
        // Chamadas AJAX (pastas api/) recebem 401 em JSON em vez de redirecionamento
        if (strpos(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? ''), '/api/') !== false) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Sessão expirada']);
            exit();
        }
        header("Location: " . caminhoParaSrc() . "Senai.SistemOfACar.html/index.php");
        exit();
    }
    if ($cargo !== '' && strtolower($_SESSION['cargo']) !== strtolower($cargo)) {
        http_response_code(403);
        $css = htmlspecialchars(caminhoParaSrc() . 'Senai.SistemOfACar.css/style.css');
        $menu = htmlspecialchars(voltarMenu());
        echo "<!DOCTYPE html><html lang='pt-br'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'>"
           . "<title>Acesso negado — System Of a Car</title><link rel='stylesheet' href='$css'></head>"
           . "<body class='locacao-page' style='display:flex;align-items:center;min-height:100vh'>"
           . "<div class='locacao-container' style='max-width:460px;text-align:center'>"
           . "<h1 style='justify-content:center'>Acesso negado</h1>"
           . "<p class='muted' style='margin-bottom:22px'>Sua conta não tem permissão para acessar esta página. Ela é restrita a gerentes.</p>"
           . "<a class='btn' href='$menu'>← Voltar ao painel</a>"
           . "</div></body></html>";
        exit();
    }
}

/**
 * Caminho relativo (ex: "../../") do script atual até a pasta src/,
 * independente de onde o projeto esteja instalado no servidor.
 */
function caminhoParaSrc(): string {
    $src    = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $script = str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME'])) ?: '');
    if ($script === '' || strpos($script, $src) !== 0) return '../../';
    $resto = trim(substr($script, strlen($src)), '/');
    return $resto === '' ? '' : str_repeat('../', substr_count($resto, '/') + 1);
}

function voltarMenu(): string {
    if (!isset($_SESSION['cargo'])) return '../../Senai.SistemOfACar.html/index.php';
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
