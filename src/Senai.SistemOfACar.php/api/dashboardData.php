<?php
require_once "../auth.php";
require_once "../conecta.php";
exigirLogin('Gerente');

header('Content-Type: application/json; charset=utf-8');

$tipo = $_GET['tipo'] ?? '';

switch ($tipo) {
    case 'receita':
        // Revenue last 6 months
        $rows = [];
        $query = $conexao->query("
            SELECT DATE_FORMAT(l.DataFimReal, '%Y-%m') AS mes,
                   SUM(COALESCE(l.ValorFinal, ca.ValorTotal, l.ValorPrevisto)) AS receita
            FROM Locacao l
            LEFT JOIN CalculoAluguel ca ON ca.IdLocacao = l.IdLocacao
            WHERE l.Status = 'Finalizada'
              AND l.DataFimReal >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY mes ORDER BY mes ASC
        ");
        if ($query) while ($r = $query->fetch_assoc()) $rows[] = $r;

        // Fill missing months
        $meses = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = date('Y-m', strtotime(date('Y-m-01') . " -$i months"));
            $meses[$m] = 0;
        }
        foreach ($rows as $r) {
            if (isset($meses[$r['mes']])) $meses[$r['mes']] = (float)$r['receita'];
        }
        $labels = [];
        $values = [];
        $mesesNome = ['01'=>'Jan','02'=>'Fev','03'=>'Mar','04'=>'Abr','05'=>'Mai','06'=>'Jun','07'=>'Jul','08'=>'Ago','09'=>'Set','10'=>'Out','11'=>'Nov','12'=>'Dez'];
        foreach ($meses as $k => $v) {
            $parts = explode('-', $k);
            $labels[] = ($mesesNome[$parts[1]] ?? $parts[1]) . '/' . $parts[0];
            $values[] = $v;
        }
        echo json_encode(['labels' => $labels, 'values' => $values]);
        break;

    case 'top_veiculos':
        // Top 5 most rented vehicles
        $rows = [];
        $query = $conexao->query("
            SELECT CONCAT(v.Marca, ' ', v.Modelo, ' (', v.Placa, ')') AS veiculo,
                   COUNT(*) AS total
            FROM LocacaoVeiculo lv
            JOIN Veiculo v ON v.IdVeiculo = lv.IdVeiculo
            GROUP BY lv.IdVeiculo ORDER BY total DESC LIMIT 5
        ");
        $labels = [];
        $values = [];
        if ($query) while ($r = $query->fetch_assoc()) {
            $labels[] = $r['veiculo'];
            $values[] = (int)$r['total'];
        }
        echo json_encode(['labels' => $labels, 'values' => $values]);
        break;

    case 'ocupacao':
        // Fleet occupancy rate
        $total = $conexao->query("SELECT COUNT(*) c FROM Veiculo WHERE Ativo = 1")->fetch_assoc()['c'];
        $alugados = $conexao->query("SELECT COUNT(*) c FROM Veiculo WHERE Status = 'Alugado' AND Ativo = 1")->fetch_assoc()['c'];
        $disponiveis = $conexao->query("SELECT COUNT(*) c FROM Veiculo WHERE Status = 'Disponivel' AND Ativo = 1")->fetch_assoc()['c'];
        $manutencao = $conexao->query("SELECT COUNT(*) c FROM Veiculo WHERE Status = 'Manutencao' AND Ativo = 1")->fetch_assoc()['c'];
        echo json_encode([
            'labels' => ['Alugados', 'Disponíveis', 'Manutenção'],
            'values' => [(int)$alugados, (int)$disponiveis, (int)$manutencao],
            'total'  => (int)$total
        ]);
        break;

    default:
        echo json_encode(['error' => 'Tipo inválido']);
}
