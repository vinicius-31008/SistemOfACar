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
        <form method="POST" action="seguroAlterarProcessa.php">
            <table border="1">
                <tr>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Valor da Diaria</th>
                    <th>Concluir</th>
                </tr>
                <?php
                include "../conecta.php";

                $id = $_GET["id"];
                $query = mysqli_query($conexao, "SELECT IdSeguro, Nome, Descricao, ValorDiaria FROM seguro WHERE IdSeguro = '$id'") or die("Erro1000");

                while ($saida = mysqli_fetch_array($query)) {
                    $codigo = $saida[0];
                    $nome = $saida[1];
                    $descricao = $saida[2];
                    $ValorDiaria = $saida[3];

                    echo "<tr>";
                    echo "<input type='hidden' name='codigo' value='$codigo'>";
                    echo "<td><input type='text' value='$codigo' disabled></td>";
                    echo "<td><input type='text' name='Nome' value='$nome'></td>";
                    echo "<td><input type='text' name='Descricao' value='$descricao'></td>";
                    echo "<td><input type='text' name='ValorDiaria' value='$ValorDiaria'></td>";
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