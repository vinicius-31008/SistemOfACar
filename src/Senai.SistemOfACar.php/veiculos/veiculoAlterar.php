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

    <h1>Alterar Veículo</h1>

    <form method="POST" action="veiculoAlterarProcessa.php">
        <table border="1">

            <tr>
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
                <th>Concluir</th>
            </tr>

            <?php
            include "../conecta.php";

            $id = $_GET['id'];

            $sql = "
                SELECT 
                    IdVeiculo,
                    Placa,
                    Marca,
                    Modelo,
                    Ano,
                    Cor,
                    Categoria,
                    ValorDiaria,
                    Status,
                    Ativo
                FROM Veiculo
                WHERE IdVeiculo = '$id'
            ";

            $query = mysqli_query($conexao, $sql) or die("Erro ao buscar veículo");

            while ($saida = mysqli_fetch_array($query)) {

                $codigo      = $saida['IdVeiculo'];
                $placa       = $saida['Placa'];
                $marca       = $saida['Marca'];
                $modelo      = $saida['Modelo'];
                $ano         = $saida['Ano'];
                $cor         = $saida['Cor'];
                $categoria   = $saida['Categoria'];
                $valorDiaria = $saida['ValorDiaria'];
                $status      = $saida['Status'];
                $ativo       = $saida['Ativo'];

                echo "
                    <tr>
                        <input type='hidden' name='codigo' value='$codigo'>

                        <td><input type='text' value='$codigo' disabled></td>
                        <td><input type='text' name='placa' value='$placa'></td>
                        <td><input type='text' name='marca' value='$marca'></td>
                        <td><input type='text' name='modelo' value='$modelo'></td>
                        <td><input type='text' name='ano' value='$ano'></td>
                        <td><input type='text' name='cor' value='$cor'></td>
                        <td><input type='text' name='categoria' value='$categoria'></td>
                        <td><input type='text' name='valorDiaria' value='$valorDiaria'></td>
                        <td><input type='text' name='status' value='$status'></td>
                        <td><input type='text' name='ativo' value='$ativo'></td>

                        <td><input type='submit' value='OK'></td>
                    </tr>
                ";
            }

            mysqli_close($conexao);
            ?>

        </table>
    </form>

</div>
</body>
</html>
