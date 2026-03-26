<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cadastro</title>
        <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
    </head>
    <body>
        <div id="conteiner">
            <h1>Cadastro do cliente</h1><br>
            <form method="post" action="inclusaoCliente.php">
                Nome:  <input type="text" id="nome" name="nome" required><br>
                CPF: <input type="text" id="cpf" name="cpf" required><br>
                CNH: <input type="text" id="cnh" name="cnh" required><br>
                Data de nascimento: <input type="date" id="dataNasc" name="dataNasc" required><br>
                Telefone: <input type="text" id="telefone" name="telefone" required><br>
                Email: <input type="text" id="email" name="email" required><br>
                Endereço: <input type="text" id="endereco" name="endereco" required><br>
                <input type="submit" value="Cadastrar">
            </form>
            <?php 
                if($_SESSION['cargo']=='gerente'){
                    echo '<a href="../../Senai.SistemOfACar.html/gerente/inicialGerente.html"><button>Voltar</button></a>';
                }else{
                    echo '<a href="../../Senai.SistemOfACar.html/funcionario/inicialFuncionario.html"><button>Voltar</button></a>';
                }
            ?>
        </div>
    </body>
</html>