<?php 
require_once("conecta.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cpf = mysqli_real_escape_string($conexao, $_POST['usuario']);
    $senha = mysqli_real_escape_string($conexao, $_POST['senha']);

    $sql = "SELECT Cargo FROM Funcionario 
            WHERE CPF = '$cpf'
            AND Senha = '$senha'
            AND Ativo = 1";

    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {

        // Busca os dados do usuário
        $dados = mysqli_fetch_assoc($resultado);
        $cargo = $dados['Cargo'];

        if (strtolower($cargo) == "gerente") {
            header("Location: ../Senai.SistemOfACar.html/gerente/inicialGerente.php?cargo=$cpf");
            exit();
        }elseif((strtolower($cargo) == "funcionario")){
            header("Location: ../Senai.SistemOfACar.html/funcionario/inicialFuncionario.php?cargo=$cpf");
            exit();
        }
    } else {
        echo "Usuário ou senha inválidos";
    }
}
?>
