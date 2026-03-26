 <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
<?php
session_start();
require_once '../../Senai.SistemOfACar.php/conecta.php';

/* 1️⃣ Verifica se está logado */
if (!isset($_SESSION['cpf']) || !isset($_SESSION['cargo'])) {
    header("Location: ../../Senai.SistemOfACar.html/index.html");
    exit();
}

/* 2️⃣ Verifica se o cargo é gerente */
if ($_SESSION['cargo'] != 'Gerente') {
    echo "Acesso negado.";
    header("Location: ../../Senai.SistemOfACar.html/funcionario/inicialFuncionario");
    exit();
}

$cpf = $_SESSION['cpf'];

/* 3️⃣ Busca dados no banco */
$stmt = $conn->prepare("SELECT Nome FROM Funcionario WHERE CPF = ?");
$stmt->bind_param("s", $cpf);
$stmt->execute();
$resultado = $stmt->get_result();
$dados = $resultado->fetch_assoc();

if (!$dados) {
    echo "Funcionário não encontrado.";
    exit();
}

$_SESSION['nome'] = $dados['Nome'];
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Of a Car</title>
        <link rel="stylesheet" href="../Senai.SistemOfACar.css/style.css">
    </head>
    <body class="menu-gerente">
    <div class="menu-gerente-container">
        <a href="../../Senai.SistemOfACar.php/funcionarios/cadastroFuncionario.php"><button>Cadastro de Funcionário</button></a>
        <a href="../../Senai.SistemOfACar.php/funcionarios/buscaFuncionario.php"><button>Busca de Funcionário</button></a>

        <a href="../../Senai.SistemOfACar.php/cliente/cadastroCliente.php"><button>Cadastro de Cliente</button></a>
        <a href="../../Senai.SistemOfACar.php/cliente/consulta.php"><button>Busca de Cliente</button></a>

        <a href="../../Senai.SistemOfACar.php/veiculos/cadastroVeiculo.php"><button>Cadastro de Veículos</button></a>
        <a href="../../Senai.SistemOfACar.php/veiculos/buscaVeiculo.php"><button>Busca de Veículos</button></a>

        <a href="../../Senai.SistemOfACar.php/locacao/cadastroLocacao.php"><button>Cadastro de Locação</button></a>
        <a href="../../Senai.SistemOfACar.php/locacao/consultaLocacao.php"><button>Busca de Locação</button></a>

        <a href="../../Senai.SistemOfACar.php/promocoes/cadastroPromocoes.php"><button>Cadastro de Promoção</button></a>
        <a href="../../Senai.SistemOfACar.php/promocoes/buscaPromocao.php"><button>Busca de Promoção</button></a>
    </div>
       

    </div>

</body>
</html>