<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir / Alterar Cliente</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body>
    <div class="container">
        <h1>Dados do Cliente</h1>
        <table>
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>CPF</th>
                <th>Email</th>
                <th>Data de nascimento</th>
                <th>CNH</th>
                <th>Endereco</th>
                <th>Deletar</th>
                <th>Alterar</th>
            </tr>
            <?php
            include "../conecta.php";

            $id = $_GET["id"];
            $query = mysqli_query($conexao, "SELECT IdCliente, Nome, Telefone, CPF, Email, DataNascimento, CNH, Endereco FROM Cliente WHERE IdCliente = '$id'") or die ("Erro na consulta.");

            while($saida = mysqli_fetch_array($query)){
                $codigo = $saida[0];
                $nome = $saida[1];
                $telefone = $saida[2];
                $cpf = $saida[3];
                $email = $saida[4];
                $dataNasc = $saida[5];
                $cnh = $saida[6];
                $endereco = $saida[7];

                echo "<tr>";
                echo "<td>$codigo</td>";
                echo "<td>$nome</td>";
                echo "<td>$telefone</td>";
                echo "<td>$cpf</td>";
                echo "<td>$email</td>";
                echo "<td>$dataNasc</td>";
                echo "<td>$cnh</td>";
                echo "<td>$endereco</td>";
                echo "<td><a class='sim' href='excluirCliente.php?id=$codigo'>SIM</a></td>";
                echo "<td><a class='sim' href='alterarCliente.php?id=$codigo'>SIM</a></td>";
                echo "</tr>";
            }

            mysqli_close($conexao);
            ?>
        </table>
        <a href="consultaLoteClientes.php"><button>Voltar</button></a>
    </div>
</body>
</html>
