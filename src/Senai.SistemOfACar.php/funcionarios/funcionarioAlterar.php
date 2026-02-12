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
        <form method="POST" action="funcionarioAlterarProcessa.php">
            <table border="1">
                <tr>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Cargo</th>
                    <th>Telefone</th>
                    <th>Email</th>
                    <th>Ativo</th>
                    <th>Data de admissão</th>
                    <th>Concluir</th>
                </tr>
                <?php
                include "../conecta.php";

                $id = $_GET["id"];
                $query = mysqli_query($conexao, "SELECT IdFuncionario, Nome, CPF, Cargo, Telefone, Email, Ativo, DataAdmissao FROM funcionario WHERE IdFuncionario = '$id'") or die("Erro1000");

                while ($saida = mysqli_fetch_array($query)) {
                    $codigo = $saida[0];
                    $nome = $saida[1];
                    $cpf = $saida[2];
                    $cargo = $saida[3];
                    $telefone = $saida[4];
                    $email = $saida[5];
                    $ativo = $saida[6];
                    $dataAdmin = $saida[7];

                    echo "<tr>";
                    echo "<input type='hidden' name='codigo' value='$codigo'>";
                    echo "<td><input type='text' value='$codigo' disabled></td>";
                    echo "<td><input type='text' name='nome' value='$nome'></td>";
                    echo "<td><input type='text' name='cpf' value='$cpf'></td>";
                    echo "<td><input type='text' name='cargo' value='$cargo'></td>";
                    echo "<td><input type='text' name='telefone' value='$telefone'></td>";
                    echo "<td><input type='text' name='email' value='$email'></td>";
                    echo "<td><input type='text' name='ativo' value='$ativo'></td>";
                    echo "<td><input type='text' name='data' value='$dataAdmin'></td>";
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