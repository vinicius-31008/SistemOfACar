<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');

$id          = (int)$_POST['id'];
$placa       = strtoupper(trim($_POST['placa']));
$marca       = trim($_POST['marca']);
$modelo      = trim($_POST['modelo']);
$ano         = (int)$_POST['ano'];
$cor         = trim($_POST['cor']);
$categoria   = trim($_POST['categoria'] ?? '');
$valorDiaria = (float)$_POST['valorDiaria'];
$status      = trim($_POST['status']);

$erros = [];
if ($e = validarPlaca($placa)) $erros[] = $e;
if ($e = validarNome($marca)) $erros[] = "Marca: $e";
if (mb_strlen($modelo) < 1) $erros[] = "Modelo é obrigatório.";
if ($ano < 1990 || $ano > (int)date('Y') + 1) $erros[] = "Ano inválido.";
if ($e = validarValorPositivo($valorDiaria, 'Valor da diária')) $erros[] = $e;

// Unicidade (excluindo próprio registro)
if (empty($erros)) {
    if (campoJaExiste($conexao, 'Veiculo', 'Placa', $placa, $id, 'IdVeiculo')) $erros[] = "Esta placa já está cadastrada para outro veículo.";
}

if (!empty($erros)) redirecionarComErro("veiculoAlterar.php?id=$id", $erros);

$stmt = $conexao->prepare("UPDATE Veiculo SET Placa=?, Marca=?, Modelo=?, Ano=?, Cor=?, Categoria=?, ValorDiaria=?, Status=? WHERE IdVeiculo=?");
$stmt->bind_param("sssissdsi", $placa, $marca, $modelo, $ano, $cor, $categoria, $valorDiaria, $status, $id);
$stmt->execute();
registrarAuditoria($conexao, 'UPDATE', 'Veiculo', $id, "Alteração: $placa");
header("Location: buscarVeiculo.php?msg=ok");
exit();
