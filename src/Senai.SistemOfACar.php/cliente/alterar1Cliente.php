<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alteração Realizada</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body>
    <div class="container">
        <?php
        include "../conecta.php";

        $codigo = $_POST['codigo'];
        $nome = $_POST['nome'];
        $telefone = $_POST['telefone'];
        $cpf = $_POST['cpf'];
        $email = $_POST['email'];
        $dataNascimento = $_POST['datanascimento'];
        $cnh = $_POST['cnh'];
        $endereco = $_POST['endereco'];
        

        $query = mysqli_query($conexao, "UPDATE Cliente SET 
            Nome = '$nome', 
            Telefone = '$telefone', 
            CPF = '$cpf', 
            Email = '$email',
            DataNascimento = '$dataNascimento',
            CNH = '$cnh',
            Endereco = '$endereco'
            WHERE IdCliente = '$codigo'") or die("Erro ao atualizar o registro.");

        mysqli_close($conexao);

        echo "<h1>Registro alterado com sucesso!</h1>";
        ?>

        
    </div>
</body>
</html>
