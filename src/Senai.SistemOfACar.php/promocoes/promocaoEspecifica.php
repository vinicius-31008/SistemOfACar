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
            <h1>Dados das promoções</h1>
            <table border=1>
                <tr>
                    <th>Código</th>
                    <th>Descrição</th>
                    <th>Tipo</th>
                    <th>Valor</th>
                    <th>Data de inicio</th>
                    <th>Data de fim</th>
                    <th>Ativo</th>
                    <th>Excluir</th>
                    <th>Alterar</th>
                </tr>
                <?php
                include "../conecta.php";

                $id = $_GET["id"];
                $query = mysqli_query($conexao, "SELECT IdPromocao, Descricao, Tipo, Valor, DataInicio, DataFim, Ativa FROM promocao WHERE IdPromocao = '$id'") or die ("Erro na consulta.");

                while($saida = mysqli_fetch_array($query)){
                    $codigo = $saida[0];
                    $desc = $saida[1];
                    $tipo = $saida[2];
                    $valor = $saida[3];
                    $dataIni = $saida[4];
                    $dataFim = $saida[5];
                    $ativo = $saida[6];

                    echo "<tr>";
                    echo ("<td>".$codigo."</td>");
                    echo ("<td>".$desc."</td>");
                    echo ("<td>".$tipo."</td>");
                    echo ("<td>".$valor."</td>");
                    echo ("<td>".$dataIni."</td>");
                    echo ("<td>".$dataFim."</td>");
                    echo ("<td>".$ativo."</td>");
                    echo "<td><a class='sim' href='promocaoExcluir.php?id=$codigo'>SIM</a></td>";
                    echo "<td><a class='sim' href='promocoesAlterar.php?id=$codigo'>SIM</a></td>";
                    echo "</tr>";
                }

                mysqli_close($conexao);
                ?>
            </table>
        </div><br>

        <a href="buscarPromocoes.php"><button>Voltar</button></a>            
    </body>
</html>