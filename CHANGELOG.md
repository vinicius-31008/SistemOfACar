# CHANGELOG — System Of A Car v2 → v3

## Resumo das Alterações

Todas as 8 demandas foram implementadas conforme solicitado:

1. **Segurança — Senhas com hash bcrypt**
2. **SQL Injection — Prepared statements em todas as queries**
3. **Dashboard com gráficos reais (Chart.js)**
4. **Módulo financeiro / Relatórios**
5. **Notificações no dashboard (sino com dropdown)**
6. **Log de auditoria automático**
7. **Validação front-end com JavaScript**
8. **Busca global no cabeçalho**

---

## Arquivos Novos

| Arquivo | Descrição |
|---------|-----------|
| `Database/migrations/016_security_and_audit.sql` | Expande `Funcionario.Senha` para VARCHAR(255) (bcrypt), cria tabela `LogAuditoria`, adiciona `Locacao.IdPromocao` |
| `Database/migrate_passwords.php` | Script PHP para migrar senhas existentes de texto puro para bcrypt. Executar UMA VEZ após a migration 016 |
| `src/.../auditoria.php` | Função `registrarAuditoria()` que grava logs de INSERT/UPDATE/DELETE na tabela `LogAuditoria` |
| `src/.../header_interno.php` | Componente reutilizável com barra de busca global + sino de notificações. Incluído em dashboards |
| `src/.../api/notificacoes.php` | API JSON que retorna locações em atraso (para o sino de notificações) |
| `src/.../api/buscaGlobal.php` | API JSON de busca simultânea em clientes, veículos e locações (prepared statements) |
| `src/.../api/dashboardData.php` | API JSON com dados para os 3 gráficos: receita 6 meses, top 5 veículos, ocupação da frota |
| `src/.../relatorios/financeiro.php` | Módulo "Relatórios" do gerente: faturamento por período, promoções mais usadas, ticket médio, inadimplentes |
| `src/Senai.SistemOfACar.js/validacao.js` | Validação front-end: CPF (dígitos verificadores), campos obrigatórios, datas coerentes, valores numéricos, máscaras |

---

## Arquivos Modificados

### Segurança (Senhas)

| Arquivo | Alteração |
|---------|-----------|
| `src/.../index.php` (login) | `password_verify()` no login em vez de comparação direta; `password_needs_rehash()` para re-hash automático |
| `src/.../funcionarios/processaFuncionarios.php` | `password_hash()` no cadastro de funcionário |
| `src/.../funcionarios/funcionarioAlterarProcessa.php` | `password_hash()` ao alterar senha |

### SQL Injection — Prepared Statements

| Arquivo | Alteração |
|---------|-----------|
| `src/.../conecta.php` | Adicionado `require_once auditoria.php`; `session_start()` com verificação de status |
| `src/.../cliente/consultaLoteClientes.php` | `LIKE` com `bind_param` em vez de `real_escape_string` |
| `src/.../cliente/consultaEscolhaCliente.php` | Query de locações do cliente convertida para prepared statement |
| `src/.../cliente/excluirCliente.php` | Prepared statement para UPDATE |
| `src/.../cliente/inclusaoCliente.php` | Sem mudança SQL (já usava prepared), adicionado audit |
| `src/.../cliente/alterarClienteProcessa.php` | Sem mudança SQL (já usava prepared), adicionado audit |
| `src/.../veiculos/buscarVeiculo.php` | `LIKE` com `bind_param` |
| `src/.../veiculos/veiculoEspecifico.php` | Query de locações do veículo convertida para prepared statement |
| `src/.../veiculos/veiculoExcluir.php` | Prepared statement para UPDATE |
| `src/.../veiculos/processaVeiculos.php` | Adicionado audit |
| `src/.../veiculos/veiculoAlterarProcessa.php` | Adicionado audit |
| `src/.../funcionarios/buscarFuncionario.php` | `LIKE` com `bind_param` |
| `src/.../funcionarios/funcionarioExcluir.php` | Prepared statement para UPDATE |
| `src/.../locacao/buscarLocacao.php` | `LIKE` com `bind_param` |
| `src/.../locacao/contrato.php` | Query principal convertida para prepared statement |
| `src/.../locacao/inclusaoLocacao.php` | **Bug fix**: `$stmt3` não estava declarado (causava crash com seguro). Todas as sub-queries convertidas para prepared statements |
| `src/.../locacao/consultaEscolhaLocacao.php` | Prepared statement com `bind_param` |
| `src/.../locacao/cadastroLocacao.php` | Query de promoções convertida para prepared statement |
| `src/.../agendamento/processaAgendamento.php` | Todas as sub-queries convertidas para prepared statements |
| `src/.../agendamento/cadastroAgendamento.php` | Query de promoções convertida para prepared statement |
| `src/.../devolucao/devolucao.php` | Query principal convertida para prepared statement |
| `src/.../devolucao/processaDevolucao.php` | Todos os UPDATEs convertidos para prepared statements |
| `src/.../sinistro/processaSinistro.php` | UPDATE de status do veículo convertido para prepared statement com whitelist |
| `src/.../sinistro/cadastroSinistro.php` | Query de info da locação convertida para prepared statement |
| `src/.../promocoes/promocaoExcluir.php` | Prepared statement para UPDATE |
| `src/.../promocoes/processaPromocoes.php` | Adicionado audit |
| `src/.../promocoes/promocoesAlterarProcessa.php` | Adicionado audit |
| `src/.../seguro/seguroExcluir.php` | Prepared statement para DELETE |
| `src/.../seguro/processaSeguro.php` | Adicionado audit |
| `src/.../seguro/seguroAlterarProcessa.php` | Adicionado audit |

### Dashboard com Gráficos

| Arquivo | Alteração |
|---------|-----------|
| `src/.../gerente/inicialGerente.php` | Container ampliado para 900px; Chart.js via CDN; 3 gráficos (receita, top veículos, ocupação); header com busca global + sino; link para Relatórios |

### Notificações (Sino)

| Arquivo | Alteração |
|---------|-----------|
| `src/.../gerente/inicialGerente.php` | Include do `header_interno.php` com sino |
| `src/.../funcionario/inicialFuncionario.php` | Include do `header_interno.php` com sino |

### Validação Front-end

| Arquivo | Alteração |
|---------|-----------|
| `src/.../cliente/cadastroCliente.php` | `<script>` do `validacao.js` adicionado |
| `src/.../cliente/alterarCliente.php` | `<script>` do `validacao.js` adicionado |
| `src/.../veiculos/cadastroVeiculo.php` | `<script>` do `validacao.js` adicionado |
| `src/.../veiculos/veiculoAlterar.php` | `<script>` do `validacao.js` adicionado |
| `src/.../locacao/cadastroLocacao.php` | `<script>` do `validacao.js` adicionado |
| `src/.../agendamento/cadastroAgendamento.php` | `<script>` do `validacao.js` adicionado |
| `src/.../devolucao/devolucao.php` | `<script>` do `validacao.js` adicionado |
| `src/Senai.SistemOfACar.css/style.css` | Classes `.input-erro` e `.feedback-erro` adicionadas |

### Busca Global

| Arquivo | Alteração |
|---------|-----------|
| `src/.../gerente/inicialGerente.php` | Barra de busca via `header_interno.php` |
| `src/.../funcionario/inicialFuncionario.php` | Barra de busca via `header_interno.php` |

---

## Instruções de Deploy

1. **Rodar a migration 016:**
   ```bash
   php Database/migrate.php
   ```

2. **Migrar senhas para bcrypt (UMA VEZ):**
   ```bash
   php Database/migrate_passwords.php
   ```
   
3. A senha do admin padrão (`admin123`) será convertida para hash bcrypt. O login continua funcionando normalmente.

4. Novos funcionários cadastrados já terão senha com hash automaticamente.

---

## Bug Fixes Adicionais

- **`inclusaoLocacao.php`**: Corrigido bug onde `$stmt3` (insert LocacaoSeguro) não estava sendo declarado antes do `bind_param`, causando crash fatal ao selecionar seguro numa locação.
- **`conecta.php`**: `session_start()` agora verifica `session_status()` para evitar warnings de sessão já iniciada.
- **`processaSinistro.php`**: Novo status do veículo agora é validado contra whitelist (`Manutencao`, `Disponivel`) para evitar valores arbitrários.
