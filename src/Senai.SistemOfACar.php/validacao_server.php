<?php
/**
 * validacao_server.php — Validações server-side para System Of A Car
 * Unicidade, sanitização, regras de formato e regras de negócio.
 */

/**
 * Verifica se um valor já existe em uma tabela/coluna (unicidade).
 * Em UPDATE, exclui o próprio registro da verificação.
 */
function campoJaExiste(mysqli $conexao, string $tabela, string $coluna, string $valor, ?int $excluirId = null, string $colunaId = ''): bool {
    if ($excluirId !== null && $colunaId !== '') {
        $stmt = $conexao->prepare("SELECT COUNT(*) AS total FROM $tabela WHERE $coluna = ? AND $colunaId != ?");
        $stmt->bind_param("si", $valor, $excluirId);
    } else {
        $stmt = $conexao->prepare("SELECT COUNT(*) AS total FROM $tabela WHERE $coluna = ?");
        $stmt->bind_param("s", $valor);
    }
    $stmt->execute();
    $resultado = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)$resultado['total'] > 0;
}

/**
 * Valida nome: mínimo 3 chars, apenas letras, espaços e acentos. Sem números.
 */
function validarNome(string $nome): ?string {
    $nome = trim($nome);
    if (mb_strlen($nome) < 3) return "Nome deve ter no mínimo 3 caracteres.";
    if (!preg_match('/^[\p{L}\s\'\.\-]+$/u', $nome)) return "Nome não pode conter números ou caracteres especiais.";
    return null; // OK
}

/**
 * Valida CPF: 11 dígitos, não todos iguais
 */
function validarCPF(string $cpf): ?string {
    $cpf = preg_replace('/\D/', '', $cpf);
    if (strlen($cpf) !== 11) return "CPF deve ter 11 dígitos.";
    if (preg_match('/^(\d)\1{10}$/', $cpf)) return "CPF inválido (todos os dígitos iguais).";
    return null;
}

/**
 * Valida placa: formato antigo (ABC-1234) ou Mercosul (ABC1D23)
 */
function validarPlaca(string $placa): ?string {
    $placa = strtoupper(preg_replace('/[\s\-]/', '', $placa));
    if (!preg_match('/^[A-Z]{3}\d{4}$/', $placa) && !preg_match('/^[A-Z]{3}\d[A-Z]\d{2}$/', $placa)) {
        return "Placa inválida. Use formato ABC-1234 ou ABC1D23.";
    }
    return null;
}

/**
 * Valida email (formato básico)
 */
function validarEmail(string $email): ?string {
    if ($email === '') return null; // email é opcional
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "E-mail inválido.";
    return null;
}

/**
 * Valida data de nascimento: data real, não futuro, não mais de 120 anos
 */
function validarDataNascimento(string $data): ?string {
    if (!dataValida($data)) return "Data de nascimento inválida.";
    $dataNasc = new DateTime($data);
    $hoje = new DateTime();
    if ($dataNasc > $hoje) return "Data de nascimento não pode ser no futuro.";
    $idade = (int)$hoje->diff($dataNasc)->y;
    if ($idade > 120) return "Data de nascimento inválida (mais de 120 anos).";
    if ($idade < 18) return "Cliente deve ter pelo menos 18 anos.";
    return null;
}

/**
 * Valida valor numérico positivo
 */
function validarValorPositivo($valor, string $campo = 'Valor'): ?string {
    if (!is_numeric($valor) || (float)$valor <= 0) return "$campo deve ser numérico e positivo.";
    return null;
}

/**
 * Valida datas de locação: fim > início, máximo de 365 dias
 */
function validarDatasLocacao(string $inicio, string $fim): ?string {
    if (!dataValida($inicio) || !dataValida($fim)) return "Datas inválidas.";
    $tsInicio = strtotime($inicio);
    $tsFim = strtotime($fim);
    if ($tsInicio === false || $tsFim === false) return "Datas inválidas.";
    if ($tsFim <= $tsInicio) return "Data de devolução deve ser posterior à data de retirada.";
    $dias = (int)ceil(($tsFim - $tsInicio) / 86400);
    if ($dias > 365) return "Locação não pode exceder 365 dias.";
    return null;
}

/**
 * Verifica se um registro está ativo
 */
function verificarAtivo(mysqli $conexao, string $tabela, string $colunaId, int $id): bool {
    $stmt = $conexao->prepare("SELECT Ativo FROM $tabela WHERE $colunaId = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row && (int)$row['Ativo'] === 1;
}

/**
 * Coleta erros de validação e redireciona se houver algum
 */
function redirecionarComErro(string $url, array $erros): void {
    $msg = implode(' | ', $erros);
    $sep = strpos($url, '?') === false ? '?' : '&';
    header("Location: {$url}{$sep}erro=" . urlencode($msg));
    exit();
}

/**
 * Normaliza CPF para o formato 000.000.000-00 (evita duplicidade entre
 * "52998224725" e "529.982.247-25").
 */
function formatarCPF(string $cpf): string {
    $d = preg_replace('/\D/', '', $cpf);
    if (strlen($d) !== 11) return trim($cpf);
    return substr($d, 0, 3) . '.' . substr($d, 3, 3) . '.' . substr($d, 6, 3) . '-' . substr($d, 9, 2);
}

/**
 * Valida data no formato AAAA-MM-DD.
 */
function dataValida(string $data): bool {
    $d = DateTime::createFromFormat('Y-m-d', $data);
    return $d && $d->format('Y-m-d') === $data;
}

/**
 * Verifica se o veículo já tem locação ativa/atrasada/agendada que se sobreponha ao período.
 */
function veiculoTemConflito(mysqli $conexao, int $idVeiculo, string $inicio, string $fim): bool {
    $stmt = $conexao->prepare("
        SELECT COUNT(*) AS total
        FROM LocacaoVeiculo lv
        JOIN Locacao l ON l.IdLocacao = lv.IdLocacao
        WHERE lv.IdVeiculo = ?
          AND l.Status IN ('Ativa','Atrasada','Agendada')
          AND l.DataInicio < ? AND l.DataFimPrevista > ?
    ");
    $stmt->bind_param("iss", $idVeiculo, $fim, $inicio);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)$row['total'] > 0;
}

/**
 * Busca o IdFuncionario do usuário logado (a partir do CPF da sessão).
 */
function idFuncionarioLogado(mysqli $conexao): int {
    if (!isset($_SESSION['cpf'])) return 0;
    $stmt = $conexao->prepare("SELECT IdFuncionario FROM Funcionario WHERE CPF = ?");
    $stmt->bind_param("s", $_SESSION['cpf']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ? (int)$row['IdFuncionario'] : 0;
}

/**
 * Atualiza automaticamente o status das locações:
 *  - Agendada cuja data de início chegou -> Ativa (veículo passa a Alugado)
 *  - Ativa com devolução vencida -> Atrasada (gera alerta)
 */
function atualizarStatusLocacoes(mysqli $conexao): void {
    // Agendamentos que começaram
    $agendadas = $conexao->query("
        SELECT l.IdLocacao, lv.IdVeiculo
        FROM Locacao l
        JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
        JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
        WHERE l.Status = 'Agendada' AND l.DataInicio <= NOW() AND v.Status = 'Disponivel'
    ");
    while ($a = $agendadas->fetch_assoc()) {
        $conexao->query("UPDATE Locacao SET Status = 'Ativa' WHERE IdLocacao = " . (int)$a['IdLocacao']);
        $conexao->query("UPDATE Veiculo SET Status = 'Alugado' WHERE IdVeiculo = " . (int)$a['IdVeiculo']);
    }

    // Atrasos
    $conexao->query("
        INSERT INTO AlertaAtraso (IdLocacao)
        SELECT l.IdLocacao FROM Locacao l
        WHERE l.Status IN ('Ativa','Atrasada') AND l.DataFimPrevista < NOW()
          AND NOT EXISTS (SELECT 1 FROM AlertaAtraso a WHERE a.IdLocacao = l.IdLocacao)
    ");
    $conexao->query("UPDATE Locacao SET Status = 'Atrasada' WHERE Status = 'Ativa' AND DataFimPrevista < NOW()");
}
