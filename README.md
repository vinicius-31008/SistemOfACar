# System Of a Car — Locadora de Veículos

## Requisitos
- PHP 7.4+ com extensão mysqli
- MySQL 5.7+ ou MariaDB 10.3+
- Servidor web (Apache/Nginx) com mod_rewrite

## Instalação

1. Clone/copie a pasta `SistemOfACar_completo` para o DocumentRoot do servidor (ex: `htdocs/` ou `www/`)
2. Crie o banco de dados executando as migrations em ordem:
   ```
   php Database/migrate.php
   ```
   Ou execute manualmente os arquivos `.sql` em `Database/migrations/` na ordem numérica.
3. Ajuste as credenciais do banco em `src/Senai.SistemOfACar.php/conecta.php`
4. Acesse: `http://localhost/SistemOfACar_completo/src/Senai.SistemOfACar.html/index.html`

## Login padrão (após migration)
- **CPF:** `00000000000`
- **Senha:** `admin123`
- **Tipo:** Gerente

## Módulos implementados

### CRUD completo
| Módulo | Listar | Cadastrar | Alterar | Desativar |
|--------|--------|-----------|---------|-----------|
| Clientes | ✅ | ✅ | ✅ | ✅ |
| Funcionários | ✅ | ✅ | ✅ | ✅ |
| Veículos | ✅ | ✅ | ✅ | ✅ |
| Seguros | ✅ | ✅ | ✅ | ✅ |
| Promoções | ✅ | ✅ | ✅ | ✅ |

### Operacional
| Módulo | Status |
|--------|--------|
| Nova Locação (com cálculo ao vivo) | ✅ |
| Agendamento | ✅ |
| Devolução (com cálculo de multa) | ✅ |
| Impressão de Contrato | ✅ |
| Registro de Sinistros | ✅ |
| Busca de Locações (por cliente/CPF/placa/data) | ✅ |
| Alertas de Atraso (com multa estimada) | ✅ |

## Correções aplicadas na versão original
- `conecta.php` — variável `$conn` renomeada para `$conexao` (consistência)
- `processaFuncionarios.php` — `$_post` (bug fatal) corrigido para `$_POST`
- `inclusaoLocacao.php` — estava vazio; lógica completa implementada
- `consultaEscolhaLocacao.php` — variáveis `$Data inicio` com espaços corrigidas
- `processaSeguro.php` — caminho do CSS estava errado (Senai.SisteOfACar)
- Todos os INSERTs migraram de SQL concatenado para **prepared statements** (segurança)
- Login agora usa `session_start()` com controle de sessão adequado

## ⚠️ Nota de segurança

Este projeto é um sistema acadêmico/educacional. Para uso em produção, recomenda-se:

1. **Hash de senhas**: substituir armazenamento em texto plano por `password_hash()` no cadastro e `password_verify()` no login
2. **HTTPS**: servir sempre sob HTTPS
3. **Variáveis de ambiente**: mover credenciais do banco para `.env` ou variáveis de ambiente
4. **Validação de CPF/CNH**: adicionar validação de formato no backend

----------------------------------------------------------------------------------------------------
Rode esse comando:

& "C:\wamp64\bin\php\php8.2.26\php.exe" Database/migrate.php