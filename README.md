# Sistema de Gestão Financeira de Times de Futebol

Sistema web desenvolvido em Laravel para gestão financeira e administrativa de múltiplos times de futebol amador/várzea. Focado na transparência e facilidade de gestão.

## 📋 Visão Geral

O sistema permite que administradores gerenciem jogadores, mensalidades, receitas e despesas de forma centralizada, mas independente para cada time (Multi-tenancy). Oferece também uma área pública para transparência financeira.

## 🚀 Funcionalidades Principais

### Área Administrativa (Privada)
- **Multi-tenancy**: Gestão de múltiplos times em uma única instalação.
- **Gestão de Jogadores**: Cadastro completo, status (Ativo, Lesionado, etc).
- **Controle Financeiro**:
  - Lançamento de Mensalidades e Pagamentos.
  - Registro de Despesas com comprovantes.
  - Balancetes Mensais e Anuais.
- **Comunicação**:
  - Geração de links para cobrança via WhatsApp.
  - Integração de e-mail.

### Área Pública
- Visualização da "Saúde do Time" (transparência financeira).
- Gráficos e resumos de caixa.

## 🛠️ Tecnologias Utilizadas

- **PHP 8.1+**
- **Laravel 10**
- **MySQL**
- **TailwindCSS** (via Breeze/Blade)
- **Hospedagem Alvo**: Compartilhada (Hostinger)

## 📦 Instalação Local

1. **Clone o repositório**
   ```bash
   git clone git@github.com:vissini/financeiro.git
   cd financeiro
   ```

2. **Instale as dependências**
   ```bash
   composer install
   npm install
   ```

3. **Configure o ambiente**
   Copies o arquivo de exemplo e gere a chave da aplicação:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Configure as credenciais do banco de dados no arquivo `.env`.

4. **Banco de Dados**
   Execute as migrações e seeders:
   ```bash
   php artisan migrate --seed
   ```

5. **Inicie o servidor**
   ```bash
   npm run dev
   # Em outro terminal:
   php artisan serve
   ```

## 📄 Licença

Este projeto é open-source e licenciado sob a [MIT license](https://opensource.org/licenses/MIT).
