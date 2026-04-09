<?php
/**
 * header_interno.php — Cabeçalho reutilizável com sino de notificações e busca global
 * Include em qualquer página interna com: require_once 'caminho/header_interno.php';
 * Antes de incluir, defina $basePhp (caminho relativo para a pasta Senai.SistemOfACar.php)
 */

if (!isset($basePhp)) $basePhp = '../../Senai.SistemOfACar.php';
if (!isset($baseCss)) $baseCss = '../../Senai.SistemOfACar.css';
if (!isset($baseJs))  $baseJs  = '../../Senai.SistemOfACar.js';
?>
<style>
.header-bar{display:flex;align-items:center;gap:12px;padding:10px 16px;background:var(--charcoal);border-radius:var(--radius);margin-bottom:16px;position:relative;flex-wrap:wrap}
.header-bar .brand{font-family:var(--font-cond);color:var(--white);font-size:16px;font-weight:700;white-space:nowrap;display:flex;align-items:center;gap:6px}
.header-bar .brand span{font-size:18px}
.global-search{flex:1;min-width:200px;position:relative}
.global-search input{width:100%;padding:7px 12px 7px 32px;border-radius:20px;border:1.5px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.08);color:var(--white);font-size:13px;font-family:var(--font);outline:none;transition:all .2s}
.global-search input::placeholder{color:rgba(255,255,255,0.4)}
.global-search input:focus{background:rgba(255,255,255,0.15);border-color:var(--red)}
.global-search .search-icon{position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:14px;opacity:.5}
.search-results{position:absolute;top:100%;left:0;right:0;background:var(--white);border-radius:var(--radius-sm);box-shadow:var(--shadow-lg);z-index:1000;max-height:360px;overflow-y:auto;display:none;margin-top:4px}
.search-results.active{display:block}
.sr-group{padding:6px 0}
.sr-group-title{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--silver);padding:4px 14px}
.sr-item{display:block;padding:8px 14px;color:var(--slate);text-decoration:none;font-size:13px;transition:background .1s}
.sr-item:hover{background:var(--red-light)}
.sr-item strong{color:var(--charcoal)}
.sr-empty{padding:12px 14px;color:var(--silver);font-size:13px;text-align:center}
.notif-bell{position:relative;cursor:pointer;color:var(--white);font-size:20px;padding:4px;transition:color .2s}
.notif-bell:hover{color:var(--red-light)}
.notif-count{position:absolute;top:-4px;right:-6px;background:var(--red);color:var(--white);font-size:10px;font-weight:700;min-width:18px;height:18px;border-radius:9px;display:flex;align-items:center;justify-content:center;padding:0 4px}
.notif-count.hidden{display:none}
.notif-dropdown{position:absolute;top:100%;right:0;width:360px;background:var(--white);border-radius:var(--radius-sm);box-shadow:var(--shadow-lg);z-index:1000;max-height:340px;overflow-y:auto;display:none;margin-top:8px}
.notif-dropdown.active{display:block}
.notif-dropdown .nd-title{font-size:12px;font-weight:700;color:var(--charcoal);padding:12px 14px 6px;border-bottom:1px solid var(--border)}
.notif-item{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-bottom:1px solid var(--border);font-size:13px;gap:8px}
.notif-item:last-child{border-bottom:none}
.notif-item .ni-info{flex:1}
.notif-item .ni-info strong{color:var(--charcoal);display:block;font-size:13px}
.notif-item .ni-info small{color:var(--silver)}
.notif-item .ni-days{background:var(--danger-bg);color:var(--danger);font-size:11px;font-weight:700;padding:3px 8px;border-radius:12px;white-space:nowrap}
.notif-empty{padding:20px;text-align:center;color:var(--silver);font-size:13px}
.header-user{color:rgba(255,255,255,0.6);font-size:12px;white-space:nowrap}
</style>

<div class="header-bar no-print">
    <div class="brand"><span>🚗</span> System Of a Car</div>

    <div class="global-search">
        <span class="search-icon">🔍</span>
        <input type="text" id="globalSearchInput" placeholder="Buscar clientes, veículos, locações..." autocomplete="off">
        <div class="search-results" id="searchResults"></div>
    </div>

    <div class="notif-bell" id="notifBell" title="Notificações">
        🔔<span class="notif-count hidden" id="notifCount">0</span>
        <div class="notif-dropdown" id="notifDropdown">
            <div class="nd-title">⚠️ Locações em Atraso</div>
            <div id="notifList"></div>
        </div>
    </div>

    <div class="header-user"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></div>
</div>

<script>
(function(){
    const basePhp = '<?= $basePhp ?>';

    // ── Notifications ──
    const bell = document.getElementById('notifBell');
    const dropdown = document.getElementById('notifDropdown');
    const countEl = document.getElementById('notifCount');
    const listEl = document.getElementById('notifList');

    function loadNotifs(){
        fetch(basePhp + '/api/notificacoes.php')
        .then(r=>r.json())
        .then(data=>{
            if(data.total>0){
                countEl.textContent=data.total;
                countEl.classList.remove('hidden');
            } else {
                countEl.classList.add('hidden');
            }
            if(data.items.length===0){
                listEl.innerHTML='<div class="notif-empty">✅ Nenhuma locação em atraso!</div>';
                return;
            }
            listEl.innerHTML=data.items.map(i=>`
                <div class="notif-item">
                    <div class="ni-info">
                        <strong>${i.NomeCliente}</strong>
                        <small>${i.Placa} ${i.Marca} ${i.Modelo} · #${i.IdLocacao}</small>
                    </div>
                    <span class="ni-days">${i.DiasAtraso}d</span>
                </div>
            `).join('');
        }).catch(()=>{});
    }
    loadNotifs();
    setInterval(loadNotifs, 60000);

    bell.addEventListener('click', function(e){
        e.stopPropagation();
        dropdown.classList.toggle('active');
        document.getElementById('searchResults').classList.remove('active');
    });

    // ── Global Search ──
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
                let html='';
                if(data.clientes.length){
                    html+='<div class="sr-group"><div class="sr-group-title">🧑 Clientes</div>';
                    data.clientes.forEach(c=>{
                        html+=`<a class="sr-item" href="${basePhp}/cliente/consultaEscolhaCliente.php?id=${c.IdCliente}"><strong>${c.Nome}</strong> — ${c.CPF}</a>`;
                    });
                    html+='</div>';
                }
                if(data.veiculos.length){
                    html+='<div class="sr-group"><div class="sr-group-title">🚗 Veículos</div>';
                    data.veiculos.forEach(v=>{
                        html+=`<a class="sr-item" href="${basePhp}/veiculos/veiculoEspecifico.php?id=${v.IdVeiculo}"><strong>${v.Placa}</strong> — ${v.Marca} ${v.Modelo} <span class="badge badge-${v.Status.toLowerCase()}" style="font-size:10px;margin-left:4px">${v.Status}</span></a>`;
                    });
                    html+='</div>';
                }
                if(data.locacoes.length){
                    html+='<div class="sr-group"><div class="sr-group-title">📋 Locações</div>';
                    data.locacoes.forEach(l=>{
                        html+=`<a class="sr-item" href="${basePhp}/locacao/contrato.php?id=${l.IdLocacao}">#${l.IdLocacao} — ${l.NomeCliente} / ${l.Placa} <span class="status-${l.Status.toLowerCase()}" style="font-size:10px;margin-left:4px">${l.Status}</span></a>`;
                    });
                    html+='</div>';
                }
                if(!html) html='<div class="sr-empty">Nenhum resultado para "'+q+'"</div>';
                searchResults.innerHTML=html;
                searchResults.classList.add('active');
                dropdown.classList.remove('active');
            }).catch(()=>{});
        }, 300);
    });

    // Close dropdowns on outside click
    document.addEventListener('click', function(e){
        if(!bell.contains(e.target)) dropdown.classList.remove('active');
        if(!searchInput.parentNode.contains(e.target)) searchResults.classList.remove('active');
    });
})();
</script>
