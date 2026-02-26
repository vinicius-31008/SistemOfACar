<?php
// Inclui o arquivo de conexão (certifique-se de que o caminho está correto)
include "../conecta.php";

// Recebe os dados enviados via POST pelo formulário de veículos
$placa        = $_POST["placa"];
$marca        = $_POST["marca"];
$modelo       = $_POST["modelo"];
$ano          = $_POST["ano"];
$cor          = $_POST["cor"];
$categoria    = $_POST["categoria"];
$valorDiaria  = $_POST["valorDiaria"];

// Prepara a query de inserção seguindo a estrutura da sua tabela 'Veiculo'
// Note que não incluímos 'Status' nem 'Ativo' para que o MySQL use os valores DEFAULT
$query = mysqli_query($conexao, "INSERT INTO Veiculo (Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria) 
VALUES ('$placa', '$marca', '$modelo', '$ano', '$cor', '$categoria', '$valorDiaria');");

// Fecha a conexão após a execução
mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Of a Car - Sucesso</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body>
    <div class="container">
        <form method="post" action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
            <h1>Cadastro de Veículo realizado com sucesso!</h1>
            <p>O veículo de placa <strong><?php echo $placa; ?></strong> já está disponível no sistema.</p>
            <input type="submit" value="OK">
        </form>
    </div> 
</body>
</html>