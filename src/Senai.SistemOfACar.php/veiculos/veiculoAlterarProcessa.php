<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Of a Car</title>
    <link rel="stylesheet" href="../Senai.SistemOfACar.css/style.css">
</head>

<body>
<div class="container">

    <?php
    include "../conecta.php";

    // Dados vindos do formulário
    $codigo      = $_POST['codigo'];
    $placa       = $_POST['placa'];
    $marca       = $_POST['marca'];
    $modelo      = $_POST['modelo'];
    $ano         = $_POST['ano'];
    $cor         = $_POST['cor'];
    $categoria   = $_POST['categoria'];
    $valorDiaria = $_POST['valorDiaria'];
    $status      = $_POST['status'];
    $ativo       = $_POST['ativo'];

    // Atualização do veículo
    $sql = "
        UPDATE Veiculo SET
            Placa = '$placa',
            Marca = '$marca',
            Modelo = '$modelo',
            Ano = '$ano',
            Cor = '$cor',
            Categoria = '$categoria',
            ValorDiaria = '$valorDiaria',
            Status = '$status',
            Ativo = '$ativo'
        WHERE IdVeiculo = '$codigo'
    ";

    $query = mysqli_query($conexao, $sql) or die("Erro ao atualizar o veículo.");

    mysqli_close($conexao);

    echo "<h1>Veículo alterado com sucesso!</h1>";
    ?>

    <a href="buscarVeiculo.php">
        <button>Voltar</button>
    </a>

</div>
</body>
</html>
