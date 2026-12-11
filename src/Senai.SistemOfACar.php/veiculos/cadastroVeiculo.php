<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Veículo — System Of a Car</title>
    <link rel="stylesheet" href="../../Senai.SistemOfACar.css/style.css">
</head>
<body class="locacao-page">
<?php require_once __DIR__ . '/../header_interno.php'; ?>
<div class="locacao-container">
    <h1><span class="accent"></span>Cadastrar Veículo</h1>

    <?php if (!empty($_GET['erro'])): ?>
    <div class="msg-erro">Erro: <?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['msg'])): ?>
    <div class="msg-sucesso">Veículo cadastrado com sucesso!</div>
    <?php endif; ?>

    <form action="processaVeiculos.php" method="POST">
        <div class="form-grid">
            <div>
                <label>Placa *</label>
                <input type="text" name="placa" placeholder="ABC-1234 ou ABC1D23" required maxlength="8" style="text-transform:uppercase">
            </div>
            <div>
                <label>Marca *</label>
                <input type="text" name="marca" placeholder="Ex: Toyota, Fiat, VW" required>
            </div>
            <div>
                <label>Modelo *</label>
                <select name="modelo" required>
                    <option value="">— Selecione —</option>
                    <option>Corolla</option><option>Hilux</option><option>Yaris</option>
                    <option>Uno</option><option>Palio</option><option>Strada</option>
                    <option>Gol</option><option>Polo</option><option>Virtus</option>
                    <option>HB20</option><option>Creta</option><option>Tucson</option>
                    <option>Onix</option><option>Cruze</option><option>S10</option>
                    <option>Sandero</option><option>Duster</option><option>Kwid</option>
                    <option value="Outro">Outro</option>
                </select>
            </div>
            <div>
                <label>Ano *</label>
                <input type="number" name="ano" min="1990" max="2027" required placeholder="2024">
            </div>
            <div>
                <label>Cor *</label>
                <input type="text" name="cor" required placeholder="Ex: Branco, Prata">
            </div>
            <div>
                <label>Categoria</label>
                <select name="categoria">
                    <option value="">— Selecione —</option>
                    <option>Econômico</option>
                    <option>Intermediário</option>
                    <option>SUV</option>
                    <option>Pickup</option>
                    <option>Luxo</option>
                    <option>Van / Utilitário</option>
                </select>
            </div>
            <div>
                <label>Valor da Diária (R$) *</label>
                <input type="number" name="valorDiaria" step="0.01" min="0" required placeholder="0,00">
            </div>
        </div>

        <button type="submit" class="btn-full" style="margin-top:20px">Cadastrar Veículo</button>
    </form>

    <a href="buscarVeiculo.php"><button class="btn-ghost" style="width:100%;margin-top:8px">← Ver Frota</button></a>
</div>
<script src="../../Senai.SistemOfACar.js/validacao.js"></script>
</body>
</html>
