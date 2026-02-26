<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Of a Car</title>
        <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    </head>
    <body>
        <div class="container">

            <h1>Busca de Funcionarios</h1>

            <p>Para poder acessar mais funções clique no codigo especifico de cada funcionario</p>

            <?php
            include "../conecta.php";

            $query = mysqli_query($conexao, "SELECT IdFuncionario, Nome, CPF, Cargo, Telefone, Email, Ativo, DataAdmissao FROM funcionario");

            echo ("<table border=1>");
            echo ("<tr><th>Código</th><th>Nome</th><th>CPF</th><th>Cargo</th><th>Telefone</th><th>Email</th><th>Ativo</th><th>Data de admissão</th></tr>");

            while ($saida = mysqli_fetch_array($query)) {
                $codigo = $saida[0];
                $nome = $saida[1];
                $cpf = $saida[2];
                $cargo = $saida[3];
                $telefone = $saida[4];
                $email = $saida[5];
                $ativo = $saida[6];
                $dataAdmin = $saida[7];

                echo ("<tr>");
                echo ("<td><a href='funcionarioEspecifico.php?id=".$codigo."'>".$codigo."</a></td>");
                echo ("<td>".$nome."</td>");
                echo ("<td>".$cpf."</td>");
                echo ("<td>".$cargo."</td>");
                echo ("<td>".$telefone."</td>");
                echo ("<td>".$email."</td>");
                echo ("<td>".$ativo."</td>");
                echo ("<td>".$dataAdmin."</td>");
                echo ("</tr>");
            }

            echo ("</table>");
            mysqli_close($conexao);
            ?><br>

            <form method="post" action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
                <input type="submit" value="Voltar">
            </form>
        </div>
    </body>
</html>