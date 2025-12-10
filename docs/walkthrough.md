# Walkthrough - Sistema Financeiro de Futebol

## Status Atual
O sistema está **completo em funcionalidades base**:
1. **Admin**: Autenticação, Gestão de Jogadores, Financeiro.
2. **Mensalidades**: Área dedicada com controle de pagamentos e Pix.
3. **Público**: Portal de Transparência por time.

## Acesso e Testes

### 1. Painel Admin (Restrito)
- **URL**: [http://localhost:8080](http://localhost:8080) (Login)

### 2. Mensalidades (Novo!)
- Vá em **Mensalidades** no menu superior.
- **Gerar**: Clique botão "Gerar Mês" para criar as cobranças.
- **Controlar**:
    - Marque **Pago?** na tabela para baixar.
    - Marque **Pix?** se foi via Pix.
    - A **Data** preenche sozinha (hoje) ao marcar pago.
- **Navegar**: Use as abas dos anos (2025, etc) para filtrar o histórico.

### 3. Portal de Transparência (Público)
- **URL**: [http://localhost:8080/time/tabajara](http://localhost:8080/time/tabajara)

## Comandos Úteis
```bash
./vendor/bin/sail up -d
```
