<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Of a Car - Cadastro de Veículo</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body>

    <div class="container">
        <h1>Cadastro de Veículo</h1>
        <form method="post" action="processaVeiculos.php">
            
            <label for="placa">Placa (Formato Mercosul):</label>
            <input type="text" name="placa" 
                   pattern="[A-Z]{3}[0-9][A-Z][0-9]{2}" 
                   title="Formato LLLNLNN (ex: ABC1D23)" 
                   placeholder="ABC1D23" 
                   maxlength="7" required>

            <label for="marca">Marca:</label>
            <input type="text" name="marca" placeholder="Ex: Toyota, Fiat, VW" required>

            <label for="modelo">Tipo de Modelo:</label>
            <select name="modelo" required>
                <option value="" disabled selected>Selecione o tipo</option>
                <option value="Hatch">Hatch</option>
                <option value="Sedan">Sedan</option>
                <option value="Pickup">Pickup</option>
                <option value="SUV">SUV</option>
                <option value="Sport">Sport</option>
                <option value="Van">Van</option>
                <option value="Coupe">Coupe</option>
            </select>

            <label for="ano">Ano:</label>
            <input type="number" name="ano" min="1900" max="2027" required>

            <label for="cor">Cor:</label>
            <input type="text" name="cor" required>

            <label for="categoria">Categoria de Uso:</label>
            <input type="text" name="categoria" placeholder="Ex: Econômico, Luxo, Comercial">

            <label for="valorDiaria">Valor da Diária (R$):</label>
            <input type="number" name="valorDiaria" step="0.01" min="0" required>

            <input type="submit" value="Cadastrar Veículo">
        </form>
        <form action="../../Senai.SistemOfACar.html/gerente/inicialGerente.html">
                <input type="submit" value="Voltar">
            </form>
    </div>

</body>
</html>