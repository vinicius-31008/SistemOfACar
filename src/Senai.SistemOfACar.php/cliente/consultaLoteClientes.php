<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>

<body>

    <div class="container">

        <h1>Busca de Clientes</h1>

        <p>Para poder acessar mais funções clique no código específico de cada cliente</p>

        <?php
        include "../conecta.php";

        $query = mysqli_query(
            $conexao,
            "SELECT IdCliente, Nome, CPF, Email, Endereco, Telefone, CNH, DataNascimento FROM Cliente"
        );

        echo "<table>";
        echo "<tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>CPF</th>
                <th>Email</th>
                <th>Data de Nascimento</th>
                <th>CNH</th>
                <th>Endereço</th>
            </tr>";

        while ($saida = mysqli_fetch_array($query)) {

            $codigo   = $saida[0];
            $nome     = $saida[1];
            $cpf      = $saida[2];
            $email    = $saida[3];
            $endereco = $saida[4];
            $telefone = $saida[5];
            $cnh      = $saida[6];
            $dataNasc = $saida[7];

            echo "<tr>";
            echo "<td><a href='consultaEscolhaCliente.php?id=$codigo'>$codigo</a></td>";
            echo "<td>$nome</td>";
            echo "<td>$telefone</td>";
            echo "<td>$cpf</td>";
            echo "<td>$email</td>";
            echo "<td>$dataNasc</td>";
            echo "<td>$cnh</td>";
            echo "<td>$endereco</td>";
            echo "</tr>";
        }

        echo "</table>";

        mysqli_close($conexao);
        ?>


         <form action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
            <input type="submit" value="Voltar">
        </form>
    </div>

  

    

</body>
</html>