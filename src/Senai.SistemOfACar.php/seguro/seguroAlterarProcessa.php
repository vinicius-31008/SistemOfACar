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
        $nome = $_POST['Nome'];
        $descricao = $_POST['Descricao'];
        $ValorDiaria = $_POST['ValorDiaria'];
        

        $query = mysqli_query($conexao, "UPDATE seguro SET 
            Nome = '$nome', 
            descricao = '$descricao',
            ValorDiaria = '$ValorDiaria'         
            WHERE IdSeguro = '$cod'") or die("Erro ao atualizar o registro.");

        mysqli_close($conexao);

        echo "<h1>Registro alterado com sucesso!</h1>";
        ?>

        <a href="buscarSeguro.php"><button>Voltar</button></a>
    </div>
</body>
</html>