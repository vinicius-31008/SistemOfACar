<?php
require_once "../auth.php";
require_once "../conecta.php";
require_once "../validacao_server.php";
exigirLogin('Gerente');

$placa      = strtoupper(trim($_POST['placa'] ?? ''));
$marca      = trim($_POST['marca'] ?? '');
$modelo     = trim($_POST['modelo'] ?? '');
$ano        = (int)($_POST['ano'] ?? 0);
$cor        = trim($_POST['cor'] ?? '');
$categoria  = trim($_POST['categoria'] ?? '');
$valorDiaria= (float)($_POST['valorDiaria'] ?? 0);

$erros = [];
if ($e = validarPlaca($placa)) $erros[] = $e;
if ($e = validarNome($marca)) $erros[] = "Marca: $e";
if (mb_strlen($modelo) < 1) $erros[] = "Modelo é obrigatório.";
if ($ano < 1990 || $ano > (int)date('Y') + 1) $erros[] = "Ano inválido.";
if ($e = validarValorPositivo($valorDiaria, 'Valor da diária')) $erros[] = $e;
if (mb_strlen($cor) < 1) $erros[] = "Cor é obrigatória.";
if ($categoria !== '' && !in_array($categoria, ['Econômico','Intermediário','SUV','Pickup','Luxo','Van / Utilitário'], true)) $erros[] = "Categoria inválida.";

// Unicidade
if (empty($erros)) {
    if (campoJaExiste($conexao, 'Veiculo', 'Placa', $placa)) $erros[] = "Esta placa já está cadastrada no sistema.";
}

if (!empty($erros)) redirecionarComErro("cadastroVeiculo.php", $erros);

$stmt = $conexao->prepare("INSERT INTO Veiculo (Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssissd", $placa, $marca, $modelo, $ano, $cor, $categoria, $valorDiaria);
try {
    $stmt->execute();
    registrarAuditoria($conexao, 'INSERT', 'Veiculo', $conexao->insert_id, "Cadastro: $placa $marca $modelo");
    header("Location: buscarVeiculo.php?msg=ok");
} catch (mysqli_sql_exception $e) {
    header("Location: cadastroVeiculo.php?erro=" . urlencode($e->getMessage()));
}
exit();
