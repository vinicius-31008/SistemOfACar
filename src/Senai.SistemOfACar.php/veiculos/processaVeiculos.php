<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
$placa      = strtoupper(trim($_POST['placa']));
$marca      = trim($_POST['marca']);
$modelo     = trim($_POST['modelo']);
$ano        = (int)$_POST['ano'];
$cor        = trim($_POST['cor']);
$categoria  = trim($_POST['categoria'] ?? '');
$valorDiaria= (float)$_POST['valorDiaria'];
$stmt = $conexao->prepare("INSERT INTO Veiculo (Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssissd", $placa, $marca, $modelo, $ano, $cor, $categoria, $valorDiaria);
if ($stmt->execute()) {
    registrarAuditoria($conexao, 'INSERT', 'Veiculo', $conexao->insert_id, "Cadastro: $placa $marca $modelo");
    header("Location: buscarVeiculo.php?msg=ok");
} else {
    header("Location: cadastroVeiculo.php?erro=" . urlencode($conexao->error));
}
exit();
