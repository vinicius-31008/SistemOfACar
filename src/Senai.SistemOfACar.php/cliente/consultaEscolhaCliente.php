<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: consultaLoteClientes.php"); exit(); }
$stmt = $conexao->prepare("SELECT IdCliente, Nome, Telefone, CPF, Email, DataNascimento, CNH, Endereco, Ativo FROM Cliente WHERE IdCliente = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$c = $stmt->get_result()->fetch_assoc();
if (!$c) { header("Location: consultaLoteClientes.php"); exit(); }

$stmtL = $conexao->prepare("
    SELECT l.IdLocacao, l.DataInicio, l.DataFimPrevista, l.Status, l.ValorPrevisto, l.ValorFinal, v.Placa, v.Marca, v.Modelo
    FROM Locacao l
    JOIN LocacaoVeiculo lv ON lv.IdLocacao = l.IdLocacao
    JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
    WHERE l.IdCliente = ? ORDER BY l.IdLocacao DESC LIMIT 10
");
$stmtL->bind_param("i", $id);
$stmtL->execute();
$locacoes = $stmtL->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cliente — System Of a Car</title>
<link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css"></head>
<body style="padding:28px 20px">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="container-wide">
    <h1><span class="accent"></span>Ficha do Cliente</h1>
    <div class="info-card">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px 24px">
            <p><strong>Nome:</strong> <?= htmlspecialchars($c['Nome']) ?></p>
            <p><strong>CPF:</strong> <?= htmlspecialchars($c['CPF']) ?></p>
            <p><strong>CNH:</strong> <?= htmlspecialchars($c['CNH']) ?></p>
            <p><strong>Nascimento:</strong> <?= $c['DataNascimento'] ? date('d/m/Y', strtotime($c['DataNascimento'])) : '—' ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($c['Telefone'] ?: '—') ?></p>
            <p><strong>E-mail:</strong> <?= htmlspecialchars($c['Email'] ?: '—') ?></p>
            <p style="grid-column:1/-1"><strong>Endereço:</strong> <?= htmlspecialchars($c['Endereco'] ?: '—') ?></p>
        </div>
        <p style="margin-top:8px"><span class="badge <?= $c['Ativo'] ? 'badge-ativo' : 'badge-inativo' ?>"><?= $c['Ativo'] ? 'Ativo' : 'Inativo' ?></span></p>
    </div>
    <div class="actions-bar" style="margin-bottom:16px">
        <a href="alterarCliente.php?id=<?= $c['IdCliente'] ?>"><button>Editar</button></a>
        <?php if (isGerente()): ?>
        <a href="excluirCliente.php?id=<?= $c['IdCliente'] ?>" onclick="return confirm('Desativar?')"><button class="btn-danger">Desativar</button></a>
        <?php endif; ?>
        <a href="consultaLoteClientes.php"><button class="btn-ghost">← Voltar</button></a>
    </div>
    <h1 style="font-size:18px;margin-bottom:12px"><span class="accent"></span>Histórico de Locações</h1>
    <div class="tabela-wrap"><table>
        <thead><tr><th>#</th><th>Veículo</th><th>Início</th><th>Devolução Prevista</th><th>Status</th><th>Valor</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if ($locacoes && $locacoes->num_rows > 0):
            while ($l = $locacoes->fetch_assoc()): $st = strtolower($l['Status']); ?>
        <tr>
            <td><?= $l['IdLocacao'] ?></td>
            <td><?= htmlspecialchars($l['Placa'].' '.$l['Marca'].' '.$l['Modelo']) ?></td>
            <td><?= date('d/m/Y', strtotime($l['DataInicio'])) ?></td>
            <td><?= date('d/m/Y', strtotime($l['DataFimPrevista'])) ?></td>
            <td><span class="status-<?= $st ?>"><?= $l['Status'] ?></span></td>
            <td>R$&nbsp;<?= number_format((float)($l['ValorFinal'] ?? $l['ValorPrevisto']),2,',','.') ?></td>
            <td><a href="../locacao/contrato.php?id=<?= $l['IdLocacao'] ?>">Contrato</a></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="7" style="text-align:center;color:var(--silver);padding:20px">Nenhuma locação registrada.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
</div>
</body>
</html>
