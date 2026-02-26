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

        $cod = $_POST['codigo'];
        $desc = $_POST['desc'];
        $tipo = $_POST['tipo'];
        $valor = $_POST['valor'];
        $dataIni = $_POST['dataIni'];
        $dataFim = $_POST['dataFim'];
        $ativo = $_POST['ativo'];
        

        $query = mysqli_query($conexao, "UPDATE promocao SET
            Descricao = '$desc',
            Tipo = '$tipo',
            Valor = '$valor',
            DataInicio = '$dataIni', 
            DataFim = '$dataFim',
            Ativa = '$ativo'             
            WHERE IdPromocao = '$cod'") or die("Erro ao atualizar o registro.");

        mysqli_close($conexao);

        echo "<h1>Registro alterado com sucesso!</h1>";
        ?>

        <a href="buscarPromocoes.php"><button>Voltar</button></a>
    </div>
</body>
</html>