<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusão de Cliente</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body>
    <div class="container">
        <?php
        include "../conecta.php";

        $id = $_GET["id"];

        $query = mysqli_query($conexao, "DELETE FROM Cliente WHERE IdCliente = '$id'") or die("Erro na exclusão.");

        echo "<h1>Cliente deletado com sucesso!</h1>";

        mysqli_close($conexao);
        ?>

        <a href=""><button>Voltar</button></a>
    </div>
</body>
</html>
