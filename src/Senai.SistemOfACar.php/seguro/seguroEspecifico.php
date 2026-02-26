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
            <h1>Dados do funcionario</h1>
            <table border=1>
                <tr>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Valor da Diaria</th>
                    <th>Excluir</th>
                    <th>Alterar</th>
                </tr>
                <?php
                include "../conecta.php";

                $id = $_GET["id"];
                $query = mysqli_query($conexao, "SELECT IdSeguro, Nome, descricao, ValorDiaria FROM seguro WHERE IdSeguro = '$id'") or die ("Erro na consulta.");

                while($saida = mysqli_fetch_array($query)){
                    $codigo = $saida[0];
                    $nome = $saida[1];
                    $descricao = $saida[2];
                    $ValorDiaria = $saida[3];

                    echo "<tr>";
                    echo ("<td>".$codigo."</td>");
                    echo ("<td>".$nome."</td>");
                    echo ("<td>".$descricao."</td>");
                    echo ("<td>".$ValorDiaria."</td>");
                    echo "<td><a class='sim' href='seguroExcluir.php?id=$codigo'>SIM</a></td>";
                    echo "<td><a class='sim' href='seguroAlterar.php?id=$codigo'>SIM</a></td>";
                    echo "</tr>";
                }

                mysqli_close($conexao);
                ?>
            </table>
        </div><br>

        <a href="buscarSeguro.php"><button>Voltar</button></a>            
    </body>
</html>