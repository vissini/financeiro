# Esquema do Banco de Dados

## Tabelas Principais

### `teams`
Representa os times de futebol.
- `id` (PK, BigInt)
- `name` (String, required)
- `slug` (String, unique, required) - Para URL/Subdomínio (ex: `time-a`, `time-b`)
- `logo_path` (String, nullable)
- `created_at`, `updated_at`

### `users`
Administradores e financeiros.
- `id` (PK, BigInt)
- `name` (String)
- `email` (String, unique)
- `password` (String)
- `created_at`, `updated_at`

### `team_user`
Tabela pivô para relacionamento N:N entre Users e Teams.
- `id` (PK)
- `user_id` (FK -> users.id)
- `team_id` (FK -> teams.id)
- `role` (String) - ex: 'admin', 'financeiro' (default: 'admin')
- `created_at`, `updated_at`

### `players`
Jogadores vinculados a um time.
- `id` (PK, BigInt)
- `team_id` (FK -> teams.id)
- `name` (String)
- `phone` (String, nullable)
- `birth_date` (Date, nullable)
- `start_date` (Date, nullable)
- `end_date` (Date, nullable) - Para saída
- `status` (Enum/String: 'active', 'inactive', 'injured')
- `created_at`, `updated_at`

### `financial_records` (Transações)
Entradas e saídas financeiras.
- `id` (PK, BigInt)
- `team_id` (FK -> teams.id)
- `player_id` (FK -> players.id, nullable) - Nulo se for despesa geral ou receita não atrelada a jogador.
- `type` (Enum: 'income', 'expense')
- `category` (String, nullable) - ex: 'mensalidade', 'material', 'campo'
- `amount` (Decimal 10,2)
- `due_date` (Date) - Data de vencimento ou competência
- `paid_date` (Date, nullable) - Se null, está pendente
- `payment_method` (String, nullable) - ex: 'pix', 'cash', 'card'
- `description` (String, nullable)
- `notes` (Text, nullable)
- `attachment_path` (String, nullable) - Para fotos de notas/comprovantes
- `created_at`, `updated_at`

## Relacionamentos
- User belongsToMany Teams
- Team hasMany Players
- Team hasMany FinancialRecords
- Player hasMany FinancialRecords
