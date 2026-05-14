<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');

$placa      = strtoupper(trim($_POST['placa']));
$marca      = trim($_POST['marca']);
$modelo     = trim($_POST['modelo']);
$ano        = (int)$_POST['ano'];
$cor        = trim($_POST['cor']);
$categoria  = trim($_POST['categoria'] ?? '');
$valorDiaria= (float)$_POST['valorDiaria'];

$erros = [];
if ($e = validarPlaca($placa)) $erros[] = $e;
if ($e = validarNome($marca)) $erros[] = "Marca: $e";
if (mb_strlen($modelo) < 1) $erros[] = "Modelo é obrigatório.";
if ($ano < 1990 || $ano > (int)date('Y') + 1) $erros[] = "Ano inválido.";
if ($e = validarValorPositivo($valorDiaria, 'Valor da diária')) $erros[] = $e;

// Unicidade
if (empty($erros)) {
    if (campoJaExiste($conexao, 'Veiculo', 'Placa', $placa)) $erros[] = "Esta placa já está cadastrada no sistema.";
}

if (!empty($erros)) redirecionarComErro("cadastroVeiculo.php", $erros);

$stmt = $conexao->prepare("INSERT INTO Veiculo (Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssissd", $placa, $marca, $modelo, $ano, $cor, $categoria, $valorDiaria);
if ($stmt->execute()) {
    registrarAuditoria($conexao, 'INSERT', 'Veiculo', $conexao->insert_id, "Cadastro: $placa $marca $modelo");
    header("Location: buscarVeiculo.php?msg=ok");
} else {
    header("Location: cadastroVeiculo.php?erro=" . urlencode($conexao->error));
}
exit();
