<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Of a Car</title>
        <link rel="stylesheet" href="../../Senai.SistemOfACar.css/">
    </head>
    <body>
        <div class="container">
            <h1> Buscar Seguro</h1>

            <p>Para cada informação mais especifíca clique no código de cada seguro</p>
            
            <?php
            include "../conecta.php";
            $query =mysqli_query($conexao, "SELECT IdSeguro,Nome,Descricao,ValorDiaria from seguro");
            echo ("<table border=1>");
            echo ("<tr><th>Código</th><th>Nome</th><th>Descrição</th><th>Valor da Diaria</th></tr>");

            while ($saida = mysqli_fetch_array($query)){
                $codigo = $saida[0];
                $nome = $saida[1];
                $descrição = $saida[2];
                $ValorDiaria = $saida[3];

                
                echo ("<tr>");
                echo ("<td><a href='seguroEspecifico.php?id=".$codigo."'>".$codigo."</a></td>");
                echo ("<td>".$nome."</td>");
                echo ("<td>".$descrição."</td>");
                echo ("<td>".$ValorDiaria."</td>");
                echo ("</tr>");
            }
            echo ("</table>");
            mysqli_close($conexao);
            ?>
            <form method="post" action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
                <input type="submit" value="Voltar">
        </div>
    </body>
</html>