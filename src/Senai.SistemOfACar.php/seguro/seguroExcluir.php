<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    // Seguro já usado em locações não pode ser excluído (chave estrangeira)
    $stmtUso = $conexao->prepare("SELECT COUNT(*) AS total FROM LocacaoSeguro WHERE IdSeguro = ?");
    $stmtUso->bind_param("i", $id);
    $stmtUso->execute();
    if ((int)$stmtUso->get_result()->fetch_assoc()['total'] > 0) {
        header("Location: buscarSeguro.php?erro=" . urlencode("Este seguro já foi utilizado em locações e não pode ser excluído."));
        exit();
    }
    $stmt = $conexao->prepare("DELETE FROM Seguro WHERE IdSeguro = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    registrarAuditoria($conexao, 'DELETE', 'Seguro', $id, "Excluído");
}
header("Location: buscarSeguro.php?msg=ok");
exit();
