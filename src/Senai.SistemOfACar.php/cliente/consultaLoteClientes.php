<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Consulta</title>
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

        echo "<table border=1>";
        echo "<tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>CPF</th>
                <th>CNH</th>
                <th>Endereço</th>
                <th>Email</th>
                <th>Data de Nascimento</th>
            </tr>";

        while ($saida = mysqli_fetch_array($query)) {

            $codigo   = $saida[0]; // IdCliente
            $nome     = $saida[1]; // Nome
            $cpf      = $saida[2]; // CPF
            $cnh      = $saida[3]; // CNH
            $dataNasc = $saida[4]; // DataNascimento
            $telefone = $saida[5]; // Telefone
            $email    = $saida[6]; // Email
            $endereco = $saida[7]; // Endereco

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
        </div><br>

        <a href="../../Senai.SistemOfACar.html/gerente/inicialGerente.html"><button>Voltar</button></a>

    </body>
</html>