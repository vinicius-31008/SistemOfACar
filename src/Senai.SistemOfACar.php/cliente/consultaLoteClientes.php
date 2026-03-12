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

            <h1>Busca de cliente</h1>

            <p>Para poder acessar mais funções clique no codigo especifico de cada cliente</p>

            <?php
            include "../conecta.php";

            $query = mysqli_query($conexao, "SELECT IdCliente, Nome, CPF, CNH, DataNascimento, Telefone, Email, Endereco, Ativo, DataCadastro FROM cliente");

            echo ("<table border=1>");
            echo ("<tr><th>Código</th><th>Nome</th><th>CPF</th><th>CNH</th><th>Data de nascimento</th><th>Telefone</th><th>Email</th><th>Endereço</th><th>Ativo</th><th>Data de cadastro</th></tr>");

            while ($saida = mysqli_fetch_array($query)) {
                $codigo = $saida[0];
                $nome = $saida[1];
                $cpf = $saida[2];
                $cnh = $saida[3];
                $datanasc = $saida[4];
                $telefone = $saida[5];
                $email = $saida[6];
                $endereço = $saida[7];
                $ativo = $saida[8];
                $dataCadastro = $saida[9];

                echo ("<tr>");
                echo ("<td><a href='funcionarioEspecifico.php?id=".$codigo."'>".$codigo."</a></td>");
                echo ("<td>".$nome."</td>");
                echo ("<td>".$cpf."</td>");
                echo ("<td>".$cnh."</td>");
                echo ("<td>".$datanasc."</td>");
                echo ("<td>".$telefone."</td>");
                echo ("<td>".$email."</td>");
                echo ("<td>".$endereço."</td>");
                echo ("<td>".$ativo."</td>");
                echo ("<td>".$dataCadastro."</td>");
                echo ("</tr>");
            }

            echo ("</table>");
            mysqli_close($conexao);
            ?><br>

            <form method="post" action="../../Senai.SistemOfACar.html/gerente/inicialGerente.php">
                <input type="submit" value="Voltar">
            </form>
        </div>
    </body>
</html>