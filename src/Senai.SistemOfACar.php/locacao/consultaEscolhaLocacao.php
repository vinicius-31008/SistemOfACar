<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir / Alterar Cliente</title>
</head>
<body>
    <div class="container">
        <h1>Dados da Locação</h1>
        <table>
            <tr>
                <th>Código</th>
                <th>Data incio</th>
                <th>Data de fim prevista</th>
                <th>Data de fim real</th>
                <th>Valor previsto</th>
                <th>Valor final</th>
            </tr>
            <?php
            include "../conecta.php";

            $id = $_GET["id"];
            $query = mysqli_query($conexao, "SELECT IdLocacao, DataInicio, DataFimPrevista, DataFimReal, ValorPrevisto, ValorFinal FROM Locacao WHERE IdLocacao = '$id'") or die ("Erro na consulta.");

            while($saida = mysqli_fetch_array($query)){
                $codigo = $saida[0];
                $dataInicio = $saida[1];
                $dataFimPrevista = $saida[2];
                $dataFimReal = $saida[3];
                $valorPrevisto = $saida[4];
                $valorFinal = $saida[5];
                

                echo "<tr>";
                echo "<td>$codigo</td>";
                echo "<td>$Data inicio</td>";
                echo "<td>$Data fim prevista</td>";
                echo "<td>$Data fim real</td>";
                echo "<td>$Valor previsto</td>";
                echo "<td>$Valor final</td>";
                echo "<td><a class='sim' href='excluirCliente.php?id=$codigo'>SIM</a></td>";
                echo "<td><a class='sim' href='alterarCliente.php?id=$codigo'>SIM</a></td>";
                echo "</tr>";
            }

            mysqli_close($conexao);
            ?>
        </table>
        <a href=""><button>Voltar</button></a>
    </div>
</body>
</html>
