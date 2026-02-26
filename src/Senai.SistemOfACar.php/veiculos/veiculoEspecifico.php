<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/">
</head>
<body>
<div class="container">

    <h1>Busca de Veículos</h1>

    <p>Para poder acessar mais funções clique no código específico de cada veículo</p>

    <?php
    include "../conecta.php";

    $id = $_GET["id"];
    $query = mysqli_query(
        $conexao,
        "SELECT IdVeiculo, Placa, Marca, Modelo, Ano, Cor, Categoria, ValorDiaria, Status, Ativo 
         FROM Veiculo WHERE IdVeiculo = '$id'"
    );

    echo ("<table border='1'>");
    echo ("<tr>
            <th>Código</th>
            <th>Placa</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Ano</th>
            <th>Cor</th>
            <th>Categoria</th>
            <th>Valor Diária</th>
            <th>Status</th>
            <th>Ativo</th>
            <th>Excluir</th>
            <th>Alterar</th>
          </tr>");

    while ($saida = mysqli_fetch_array($query)) {

        $codigo      = $saida[0];
        $placa       = $saida[1];
        $marca       = $saida[2];
        $modelo      = $saida[3];
        $ano          = $saida[4];
        $cor          = $saida[5];
        $categoria    = $saida[6];
        $valorDiaria  = $saida[7];
        $status       = $saida[8];
        $ativo        = $saida[9];

        echo ("<tr>");
        echo ("<td>".$codigo."</td>");
        echo ("<td>".$placa."</td>");
        echo ("<td>".$marca."</td>");
        echo ("<td>".$modelo."</td>");
        echo ("<td>".$ano."</td>");
        echo ("<td>".$cor."</td>");
        echo ("<td>".$categoria."</td>");
        echo ("<td>R$ ".number_format($valorDiaria, 2, ',', '.')."</td>");
        echo ("<td>".$status."</td>");
        echo ("<td>".$ativo."</td>");
        echo "<td><a class='sim' href='veiculoExcluir.php?id=$codigo'>SIM</a></td>";
        echo "<td><a class='sim' href='veiculoAlterar.php?id=$codigo'>SIM</a></td>";
        echo ("</tr>");
    }

    echo ("</table>");
    mysqli_close($conexao);
    ?>

    <br>

    <form method="post" action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
        <input type="submit" value="Voltar">
    </form>

</div>
</body>
</html>
