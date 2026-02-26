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
        <h1>Alterar funcionario</h1>
        <form method="POST" action="promocoesAlterarProcessa.php">
            <table border="1">
                <tr>
                    <th>Código</th>
                    <th>Descrição</th>
                    <th>Tipo</th>
                    <th>Valor</th>
                    <th>Data de inicio</th>
                    <th>Data de fim</th>
                    <th>Ativo</th>
                    <th>Concluir</th>
                </tr>
                <?php
                include "../conecta.php";

                $id = $_GET["id"];
                $query = mysqli_query($conexao, "SELECT IdPromocao, Descricao, Tipo, Valor, DataInicio, DataFim, Ativa FROM promocao WHERE IdPromocao = '$id'") or die("Erro1000");

                while ($saida = mysqli_fetch_array($query)) {
                    $codigo = $saida[0];
                    $desc = $saida[1];
                    $tipo = $saida[2];
                    $valor = $saida[3];
                    $dataIni = $saida[4];
                    $dataFim = $saida[5];
                    $ativo = $saida[6];

                    echo "<tr>";
                    echo "<input type='hidden' name='codigo' value='$codigo'>";
                    echo "<td><input type='text' value='$codigo' disabled></td>";
                    echo "<td><input type='text' name='desc' value='$desc'></td>";
                    echo "<td><input type='text' name='tipo' value='$tipo'></td>";
                    echo "<td><input type='text' name='valor' value='$valor'></td>";
                    echo "<td><input type='date' name='dataIni' value='$dataIni'></td>";
                    echo "<td><input type='date' name='dataFim' value='$dataFim'></td>";
                    echo "<td><input type='text' name='ativo' value='$ativo'></td>";
                    echo "<td><input type='submit' value='OK'></td>";
                    echo "</tr>";
                }

                mysqli_close($conexao);
                ?>
            </table>
        </form>
    </div>    
    
    </body>
</html>