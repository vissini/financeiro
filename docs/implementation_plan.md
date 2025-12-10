# Plano de Implementação

## 1. Decisão Tecnológica
Precisamos definir se usaremos **Laravel** ou **PHP Puro/Micro-framework**.
**Recomendação**: **Laravel**.
- **Por que?**: Atende "Melhores Práticas", "PHP 8+", "SOLID" nativamente. Possui ferramentas robustas para Email, Banco de Dados e Segurança, economizando meses de desenvolvimento de "base".
- **Hospedagem**: É totalmente compatível com Hostinger (basta configurar o `.htaccess` e a pasta `public`).

## 2. Configuração do Ambiente Local
Usaremos **Laravel Sail** (Docker) para o desenvolvimento local. É simples e isolado.
**Pré-requisitos**: Ter Docker e Docker Compose instalados no Linux.
Se não tiver Docker, podemos usar o servidor embutido do PHP (`php -S`) + MySQL local.

## 3. Estrutura do Banco de Dados (Draft)
- `teams`: id, name, slug, subdomain, logo...
- `users`: id, name, email, password (Admin geral ou por time).
- `team_user`: (Relacionamento Admin <-> Time, se um admin puder ter vários times).
- `players`: id, team_id, name, phone, dob, status, ...
- `transactions`: id, team_id, player_id (nullable), type (income/expense), amount, date, payment_method, notes...

## 4. Próximos Passos Imediatos
1. Instalar Laravel no diretório de trabalho.
2. Configurar o `dce` (Docker Compose) ou usar o Sail.
3. Criar as Migrations iniciais.

## 5. Tarefas para o Usuário
- Confirmar uso do Laravel.
- Confirmar se possui Docker instalado.
