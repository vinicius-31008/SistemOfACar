# System Of a Car — Locadora de Veículos

## Requisitos
- PHP 7.4+ com extensão mysqli
- MySQL 5.7+ ou MariaDB 10.3+
- Servidor web (Apache/Nginx) com mod_rewrite

## Instalação

1. Clone/copie a pasta `SistemOfACar_completo` para o DocumentRoot do servidor (ex: `htdocs/` ou `www/`)
2. Crie o banco de dados executando as migrations em ordem:
   ```
   & "C:\wamp64\bin\php\php8.2.26\php.exe" Database/migrate.php
   ```
   Ou execute manualmente os arquivos `.sql` em `Database/migrations/` na ordem numérica.
3. Ajuste as credenciais do banco em `src/Senai.SistemOfACar.php/conecta.php`
4. Acesse: `http://localhost/SistemOfACar_completo/src/Senai.SistemOfACar.html/index.html`

## Login padrão (após migration)
- **CPF:** `00000000000`
- **Senha:** `admin123`
- **Tipo:** Gerente

##  Nota de segurança

Este projeto é um sistema acadêmico/educacional. Para uso em produção, recomenda-se:

1. **Hash de senhas**: substituir armazenamento em texto plano por `password_hash()` no cadastro e `password_verify()` no login
2. **HTTPS**: servir sempre sob HTTPS
3. **Variáveis de ambiente**: mover credenciais do banco para `.env` ou variáveis de ambiente
4. **Validação de CPF/CNH**: adicionar validação de formato no backend

----------------------------------------------------------------------------------------------------

bancoParaDemo.sql Reinicia o banco, o adm padrão: 00000000000, admin123 deixa de existir. Funcionamento continua o mesmo.
