<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$id = (int)($_GET['id'] ?? 0);
$stmt = $conexao->prepare("SELECT IdFuncionario, Nome, CPF, Cargo, Telefone, Email, Ativo, DataAdmissao FROM Funcionario WHERE IdFuncionario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$f = $stmt->get_result()->fetch_assoc();
if (!$f) { header("Location: buscarFuncionario.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Funcionário — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Ficha do Funcionário</h1>
    <div class="info-card">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px 24px">
            <p><strong>Nome:</strong> <?= htmlspecialchars($f['Nome']) ?></p>
            <p><strong>Cargo:</strong> <?= htmlspecialchars($f['Cargo']) ?></p>
            <p><strong>CPF:</strong> <?= htmlspecialchars($f['CPF']) ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($f['Telefone'] ?: '—') ?></p>
            <p><strong>E-mail:</strong> <?= htmlspecialchars($f['Email'] ?: '—') ?></p>
            <p><strong>Admissão:</strong> <?= $f['DataAdmissao'] ? date('d/m/Y', strtotime($f['DataAdmissao'])) : '—' ?></p>
        </div>
        <p style="margin-top:8px"><span class="badge <?= $f['Ativo'] ? 'badge-ativo' : 'badge-inativo' ?>"><?= $f['Ativo'] ? 'Ativo' : 'Inativo' ?></span></p>
    </div>
    <div class="actions-bar">
        <a href="funcionarioAlterar.php?id=<?= $f['IdFuncionario'] ?>"><button>Editar</button></a>
        <a href="funcionarioExcluir.php?id=<?= $f['IdFuncionario'] ?>" onclick="return confirm('Desativar?')"><button class="btn-danger">Desativar</button></a>
        <a href="buscarFuncionario.php"><button class="btn-ghost">← Voltar</button></a>
    </div>
</div></body></html>
