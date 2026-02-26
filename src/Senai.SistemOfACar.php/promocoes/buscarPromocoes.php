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

            <h1>Busca de Promoções</h1>

            <p>Para poder acessar mais funções clique no codigo especifico de cada Promoção</p>

            <?php
            include "../conecta.php";

            $query = mysqli_query($conexao, "SELECT IdPromocao, Descricao, Tipo, Valor, DataInicio, DataFim, Ativa FROM promocao");

            echo ("<table border=1>");
            echo ("<tr>
            <th>Código</th>
            <th>Descrição</th>
            <th>Tipo</th>
            <th>Valor</th>
            <th>Data de inicio</th>
            <th>Data de fim</th>
            <th>Ativo</th></tr>");

            while ($saida = mysqli_fetch_array($query)) {
                $codigo = $saida[0];
                $desc = $saida[1];
                $tipo = $saida[2];
                $valor = $saida[3];
                $dataIni = $saida[4];
                $dataFim = $saida[5];
                $ativo = $saida[6];

                echo ("<tr>");
                echo ("<td><a href='PromocaoEspecifica.php?id=".$codigo."'>".$codigo."</a></td>");
                echo ("<td>".$desc."</td>");
                echo ("<td>".$tipo."</td>");
                echo ("<td>".$valor."</td>");
                echo ("<td>".$dataIni."</td>");
                echo ("<td>".$dataFim."</td>");
                echo ("<td>".$ativo."</td>");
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