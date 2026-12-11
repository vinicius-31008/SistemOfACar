# System Of a Car — Locadora de Veículos

## Requisitos
- PHP 7.4+ com extensão mysqli (testado com PHP 8.3)
- MySQL 5.7+ ou MariaDB 10.3+ (testado com MySQL 8.0)

## Instalação

1. **Credenciais do banco.** O padrão é `root` sem senha em `127.0.0.1:3306` (WAMP/XAMPP).
   Se o seu MySQL tiver senha, copie
   `src/Senai.SistemOfACar.php/config.local.example.php` para
   `src/Senai.SistemOfACar.php/config.local.php` e ajuste os valores.
   (Também é possível usar as variáveis de ambiente `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`.)

2. **Criar o banco** (executa as migrations em `Database/migrations/` na ordem):
   ```
   php Database/migrate.php
   ```
   Para carregar também os dados de demonstração (`bancoParaDemo.sql`):
   ```
   php Database/migrate.php --demo
   ```

3. **Rodar a aplicação**, a partir da raiz do projeto:
   ```
   php -S localhost:8000
   ```
   e acesse `http://localhost:8000/`.

   Também funciona em Apache (WAMP/XAMPP): copie a pasta para o DocumentRoot (`www/` ou `htdocs/`)
   e acesse `http://localhost/<nome-da-pasta>/`.

## Login

Após `php Database/migrate.php` (sem demo):
- **CPF:** `000.000.000-00` · **Senha:** `admin123` · **Tipo:** Gerente

Após `php Database/migrate.php --demo` (o usuário admin acima deixa de existir):
- **Gerente:** CPF `529.982.247-25` · senha `senha123`
- **Funcionário:** CPF `111.444.777-35` · senha `senha123`

## Notas

- Senhas são armazenadas com `password_hash()` (bcrypt). Senhas antigas em texto puro são convertidas
  automaticamente no primeiro login (ou via `php Database/migrate_passwords.php`).
- Valores de locação, multa de atraso e total da devolução são sempre calculados no servidor.
- Agendamentos passam para "Ativa" automaticamente quando a data de início chega; um agendamento
  ainda não iniciado pode ser cancelado pela tela de devolução.
- Para produção: sirva sob HTTPS e mantenha as credenciais fora do código (config.local.php / variáveis de ambiente).
