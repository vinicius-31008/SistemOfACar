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
            require_once("conecta.php"); // importa a conexão

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $cpf = mysqli_real_escape_string($conexao, $_POST['usuario']);
                $senha = mysqli_real_escape_string($conexao, $_POST['senha']);

                $sql = "SELECT * FROM Funcionario 
                        WHERE CPF = '$cpf'
                        AND Senha = '$senha'
                        AND Ativo = 1";

                $resultado = mysqli_query($conexao, $sql);

                if (mysqli_num_rows($resultado) > 0) {

                    // Login correto
                    header("Location: ../Senai.SistemOfACar.html/inicial.html");
                    exit();

                } else {

                    // Login incorreto
                    echo "<script>
                            alert('CPF ou senha incorretos!');
                            window.location.href='../Senai.SistemOfACar.html/index.html';
                        </script>";
                    exit();
                }
            }
        ?>
            
        </div>
        
    </body>
</html>