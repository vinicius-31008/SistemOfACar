<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Cliente</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body>
    <div class="container">
        <h1>Alterar Cliente</h1>
        <form method="POST" action="alterar1Cliente.php">
            <table border="1">
                <tr>
                    <th>Codigo</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>CPF</th>
                    <th>Email</th>
                    <th>Data Nascimento</th>
                    <th>CNH</th>
                    <th>Endereço</th>
                    <th>Confirmar</th>
                </tr>
                <?php
                include "../conecta.php";

                $id = $_GET["id"];
                $query = mysqli_query($conexao, "SELECT IdCliente, Nome, Telefone, CPF, Email, DataNascimento, CNH, Endereco FROM Cliente WHERE IdCliente = '$id'") or die("Erro1000");

                while ($saida = mysqli_fetch_array($query)) {
                    $codigo = $saida[0];
                    $nome = $saida[1];
                    $telefone = $saida[2];
                    $cpf = $saida[3];
                    $email = $saida[4];
                    $dataNascimento = $saida[5];
                    $cnh = $saida[6];
                    $endereco = $saida[7];
                    

                    echo "<tr>";
                    echo "<input type='hidden' name='codigo' value='$codigo'>";
                    echo "<td><input type='text' value='$codigo' disabled></td>";
                    echo "<td><input type='text' name='nome' value='$nome'></td>";
                    echo "<td><input type='text' name='telefone' value='$telefone'></td>";
                    echo "<td><input type='text' name='cpf' value='$cpf'></td>";
                    echo "<td><input type='text' name='email' value='$email'></td>";
                    echo "<td><input type='text' name='datanascimento' value='$dataNascimento'></td>";
                    echo "<td><input type='text' name='cnh' value='$cnh'></td>";
                    echo "<td><input type='text' name='endereco' value='$endereco'></td>";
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
