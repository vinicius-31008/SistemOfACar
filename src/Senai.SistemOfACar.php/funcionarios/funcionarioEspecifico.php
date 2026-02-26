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
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th>Email</th>
                    <th>Ativo</th>
                    <th>Data de admissão</th>
                    <th>Excluir</th>
                    <th>Alterar</th>
                </tr>
                <?php
                include "../conecta.php";

                $id = $_GET["id"];
                $query = mysqli_query($conexao, "SELECT IdFuncionario, Nome, CPF, Cargo, Telefone, Email, Ativo, DataAdmissao FROM funcionario WHERE IdFuncionario = '$id'") or die ("Erro na consulta.");

                while($saida = mysqli_fetch_array($query)){
                    $codigo = $saida[0];
                    $nome = $saida[1];
                    $cpf = $saida[2];
                    $cargo = $saida[3];
                    $telefone = $saida[4];
                    $email = $saida[5];
                    $ativo = $saida[6];
                    $dataAdmin = $saida[7];

                    echo "<tr>";
                    echo ("<td>".$nome."</td>");
                    echo ("<td>".$cpf."</td>");
                    echo ("<td>".$cargo."</td>");
                    echo ("<td>".$telefone."</td>");
                    echo ("<td>".$email."</td>");
                    echo ("<td>".$ativo."</td>");
                    echo ("<td>".$dataAdmin."</td>");
                    echo "<td><a class='sim' href='funcionarioExcluir.php?id=$codigo'>SIM</a></td>";
                    echo "<td><a class='sim' href='funcionarioAlterar.php?id=$codigo'>SIM</a></td>";
                    echo "</tr>";
                }

                mysqli_close($conexao);
                ?>
            </table>
        </div><br>

        <a href="buscarFuncionario.php"><button>Voltar</button></a>            
    </body>
</html>