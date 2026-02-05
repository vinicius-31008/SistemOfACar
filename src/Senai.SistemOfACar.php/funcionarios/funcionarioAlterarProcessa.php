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
        <?php
        include "../conecta.php";

        $cod = $_POST['codigo'];
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf'];
        $cargo = $_POST['cargo'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $ativo = $_POST['ativo'];
        $dataAdmin = $_POST['data'];
        

        $query = mysqli_query($conexao, "UPDATE funcionario SET 
            Nome = '$nome', 
            CPF = '$cpf',
            Cargo = '$cargo',
            Telefone = '$telefone',
            Email = '$email', 
            Ativo = '$ativo',
            DataAdmissao = '$dataAdmin'             
            WHERE IdFuncionario = '$cod'") or die("Erro ao atualizar o registro.");

        mysqli_close($conexao);

        echo "<h1>Registro alterado com sucesso!</h1>";
        ?>

        <a href="buscarFuncionario.php"><button>Voltar</button></a>
    </div>
</body>
</html>