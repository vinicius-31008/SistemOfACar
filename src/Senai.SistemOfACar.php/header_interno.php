<?php
/**
 * header_interno.php — Barra lateral de navegação (layout da aplicação) com busca global.
 * Inclua logo após <body> em qualquer página interna:
 *   <?php require_once __DIR__ . '/../header_interno.php'; ?>
 * Requer auth.php (exigirLogin) já carregado.
 */
require_once __DIR__ . '/icones.php';

$__src  = caminhoParaSrc();
$__php  = $__src . 'Senai.SistemOfACar.php/';
$__html = $__src . 'Senai.SistemOfACar.html/';
$__ger  = isGerente();

$__script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
$__pasta  = basename(dirname($__script));
$__arq    = basename($__script);

// Quantidade de locações em atraso (badge do menu)
$__atrasos = 0;
if (isset($conexao) && $conexao instanceof mysqli) {
    try {
        $__r = $conexao->query("SELECT COUNT(*) c FROM Locacao WHERE Status IN ('Ativa','Atrasada') AND DataFimPrevista < NOW()");
        $__atrasos = (int)$__r->fetch_assoc()['c'];
    } catch (Throwable $e) { /* não impede a página */ }
}

// [rótulo, ícone, link, ativo?, badge, só gerente?]
$__secoes = [
    '' => [
        ['Painel', 'painel', $__html . ($__ger ? 'gerente/inicialGerente.php' : 'funcionario/inicialFuncionario.php'),
            in_array($__pasta, ['gerente', 'funcionario'], true), 0, false],
    ],
    'Operação' => [
        ['Nova locação', 'mais', $__php . 'locacao/cadastroLocacao.php', $__arq === 'cadastroLocacao.php', 0, false],
        ['Locações', 'chave', $__php . 'locacao/buscarLocacao.php',
            in_array($__arq, ['buscarLocacao.php', 'contrato.php'], true) || $__pasta === 'devolucao', 0, false],
        ['Agendamentos', 'calendario', $__php . 'agendamento/cadastroAgendamento.php', $__pasta === 'agendamento', 0, false],
        ['Atrasos', 'alerta', $__php . 'locacao/alertasAtraso.php', $__arq === 'alertasAtraso.php', $__atrasos, false],
    ],
    'Cadastros' => [
        ['Clientes', 'clientes', $__php . 'cliente/consultaLoteClientes.php', $__pasta === 'cliente', 0, false],
        ['Frota', 'carro', $__php . 'veiculos/buscarVeiculo.php', $__pasta === 'veiculos', 0, false],
        ['Funcionários', 'maleta', $__php . 'funcionarios/buscarFuncionario.php', $__pasta === 'funcionarios', 0, true],
        ['Sinistros', 'ferramenta', $__php . 'sinistro/buscarSinistro.php', $__pasta === 'sinistro', 0, false],
    ],
    'Gestão' => [
        ['Relatórios', 'grafico', $__php . 'relatorios/financeiro.php', $__pasta === 'relatorios', 0, true],
        ['Promoções', 'etiqueta', $__php . 'promocoes/buscarPromocoes.php', $__pasta === 'promocoes', 0, true],
        ['Seguros', 'escudo', $__php . 'seguro/buscarSeguro.php', $__pasta === 'seguro', 0, true],
    ],
];

$__nome    = $_SESSION['nome'] ?? '';
$__partes  = preg_split('/\s+/', trim($__nome));
$__inicias = mb_strtoupper(mb_substr($__partes[0] ?? '', 0, 1) . (count($__partes) > 1 ? mb_substr(end($__partes), 0, 1) : ''));
?>
<div class="mobile-topbar no-print">
    <button type="button" class="mobile-menu-btn" id="sidebarToggle" aria-label="Abrir menu"><?= icone('menu', 22) ?></button>
    <span class="brand-mark"><?= icone('carro', 18) ?></span>
    <span class="brand-text">System Of a Car</span>
</div>

<aside class="app-sidebar no-print" id="appSidebar">
    <a class="sidebar-brand" href="<?= htmlspecialchars($__secoes[''][0][2]) ?>">
        <span class="brand-mark"><?= icone('carro', 20) ?></span>
        <span>
            <span class="brand-text">System Of a Car</span>
            <span class="brand-sub">Locadora de veículos</span>
        </span>
    </a>

    <div class="global-search">
        <span class="search-icon"><?= icone('busca', 16) ?></span>
        <input type="text" id="globalSearchInput" placeholder="Buscar..." autocomplete="off" aria-label="Buscar clientes, veículos e locações">
        <div class="search-results" id="searchResults"></div>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($__secoes as $__titulo => $__itens):
            $__visiveis = array_filter($__itens, fn($i) => !$i[5] || $__ger);
            if (!$__visiveis) continue; ?>
            <?php if ($__titulo !== ''): ?><div class="nav-section"><?= $__titulo ?></div><?php endif; ?>
            <?php foreach ($__visiveis as [$__rot, $__ico, $__link, $__ativo, $__badge]): ?>
            <a class="nav-item<?= $__ativo ? ' active' : '' ?>" href="<?= htmlspecialchars($__link) ?>">
                <?= icone($__ico) ?>
                <span><?= $__rot ?></span>
                <?php if ($__badge > 0): ?><span class="nav-badge"><?= $__badge ?></span><?php endif; ?>
            </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-user">
        <span class="avatar"><?= htmlspecialchars($__inicias) ?></span>
        <span class="user-info">
            <strong><?= htmlspecialchars($__nome) ?></strong>
            <small><?= $__ger ? 'Gerente' : 'Funcionário' ?></small>
        </span>
        <a class="logout-btn" href="<?= htmlspecialchars($__php . 'logout.php') ?>" title="Sair do sistema"><?= icone('sair') ?></a>
    </div>
</aside>
<div class="sidebar-backdrop no-print" id="sidebarBackdrop"></div>

<script>
(function(){
    const basePhp = <?= json_encode(rtrim($__php, '/')) ?>;
    const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // ── Menu mobile ──
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggle = () => { sidebar.classList.toggle('open'); backdrop.classList.toggle('open'); };
    document.getElementById('sidebarToggle').addEventListener('click', toggle);
    backdrop.addEventListener('click', toggle);

    // ── Busca global ──
    const searchInput = document.getElementById('globalSearchInput');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;

    searchInput.addEventListener('input', function(){
        clearTimeout(searchTimeout);
        const q = this.value.trim();
        if(q.length<2){ searchResults.classList.remove('active'); return; }
        searchTimeout = setTimeout(()=>{
            fetch(basePhp + '/api/buscaGlobal.php?q=' + encodeURIComponent(q))
            .then(r=>r.json())
            .then(data=>{
                if(!data.clientes) return;
                let html='';
                if(data.clientes.length){
                    html+='<div class="sr-group"><div class="sr-group-title">Clientes</div>';
                    data.clientes.forEach(c=>{
                        html+=`<a class="sr-item" href="${basePhp}/cliente/consultaEscolhaCliente.php?id=${encodeURIComponent(c.IdCliente)}"><strong>${esc(c.Nome)}</strong><span>${esc(c.CPF)}</span></a>`;
                    });
                    html+='</div>';
                }
                if(data.veiculos.length){
                    html+='<div class="sr-group"><div class="sr-group-title">Veículos</div>';
                    data.veiculos.forEach(v=>{
                        html+=`<a class="sr-item" href="${basePhp}/veiculos/veiculoEspecifico.php?id=${encodeURIComponent(v.IdVeiculo)}"><strong>${esc(v.Placa)}</strong><span>${esc(v.Marca)} ${esc(v.Modelo)}</span><span class="badge badge-${esc(v.Status.toLowerCase())}">${esc(v.Status)}</span></a>`;
                    });
                    html+='</div>';
                }
                if(data.locacoes.length){
                    html+='<div class="sr-group"><div class="sr-group-title">Locações</div>';
                    data.locacoes.forEach(l=>{
                        html+=`<a class="sr-item" href="${basePhp}/locacao/contrato.php?id=${encodeURIComponent(l.IdLocacao)}"><strong>#${esc(l.IdLocacao)}</strong><span>${esc(l.NomeCliente)} · ${esc(l.Placa)}</span><span class="status-${esc(l.Status.toLowerCase())}">${esc(l.Status)}</span></a>`;
                    });
                    html+='</div>';
                }
                if(!html) html='<div class="sr-empty">Nenhum resultado para "'+esc(q)+'"</div>';
                searchResults.innerHTML=html;
                searchResults.classList.add('active');
            }).catch(()=>{});
        }, 250);
    });

    document.addEventListener('click', function(e){
        if(!searchInput.parentNode.contains(e.target)) searchResults.classList.remove('active');
    });
    searchInput.addEventListener('keydown', e => { if(e.key==='Escape'){ searchResults.classList.remove('active'); searchInput.blur(); } });
})();
</script>
