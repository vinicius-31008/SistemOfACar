<?php
/**
 * auditoria.php — Registra ações no LogAuditoria
 * Usa try/catch para nunca interromper a operação principal caso a tabela não exista.
 */

function registrarAuditoria(mysqli $conexao, string $acao, string $tabela, ?int $idRegistro = null, ?string $detalhes = null): void {
    try {
        $cpf = $_SESSION['cpf'] ?? 'sistema';
        $stmt = $conexao->prepare("INSERT INTO LogAuditoria (CpfUsuario, Acao, TabelaAfetada, IdRegistro, Detalhes) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssis", $cpf, $acao, $tabela, $idRegistro, $detalhes);
            $stmt->execute();
            $stmt->close();
        }
    } catch (\Throwable $e) {
        // Silencia erro — auditoria não deve impedir a operação principal
    }
}
