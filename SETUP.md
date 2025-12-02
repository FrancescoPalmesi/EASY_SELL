# Guia de Configuração - Easy Sell

## Passo a Passo para Iniciar o Sistema

### 1. Configurar o Banco de Dados

Edite o arquivo `.env` na raiz do projeto e configure suas credenciais do MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=easy_sell
DB_USERNAME=root
DB_PASSWORD=sua_senha_aqui
```

### 2. Criar o Banco de Dados

Execute no MySQL:

```sql
CREATE DATABASE easy_sell CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Executar as Migrations

```bash
php artisan migrate
```

Isso criará todas as tabelas necessárias:
- suppliers (fornecedores)
- products (produtos)
- stock_movements (movimentações)
- sales (vendas)
- sale_items (itens de venda)

### 4. Iniciar o Servidor

```bash
php artisan serve
```

Acesse no navegador: `http://localhost:8000`

## Funcionalidades Implementadas

### ✅ Produtos
- [x] Listagem com busca
- [x] Cadastro completo
- [x] Edição
- [x] Visualização detalhada
- [x] Geração de código de barras
- [x] Busca por código de barras no PDV
- [x] Controle de estoque mínimo
- [x] Exclusão

### ✅ Fornecedores
- [x] Listagem com busca
- [x] Cadastro
- [x] Edição
- [x] Visualização detalhada
- [x] Exclusão (com validação)

### ✅ Movimentações de Estoque
- [x] Listagem com filtros
- [x] Entrada de produtos
- [x] Saída de produtos
- [x] Histórico completo
- [x] Atualização automática de estoque

### ✅ Vendas (PDV)
- [x] Interface de PDV
- [x] Busca por código de barras
- [x] Adição de múltiplos produtos
- [x] Cálculo de totais
- [x] Aplicação de descontos
- [x] Múltiplas formas de pagamento
- [x] Atualização automática de estoque
- [x] Visualização de vendas

### ✅ Relatórios em PDF
- [x] Relatório de vendas
- [x] Relatório de estoque
- [x] Relatório de movimentações
- [x] Relatório de produtos

### ✅ Dashboard
- [x] Estatísticas gerais
- [x] Alertas de estoque baixo
- [x] Movimentações recentes
- [x] Vendas recentes

## Próximos Passos (Opcional)

1. **Adicionar Autenticação**:
   ```bash
   php artisan make:auth
   ```

2. **Criar Usuário Administrador**:
   ```bash
   php artisan tinker
   ```
   Depois execute:
   ```php
   \App\Models\User::create([
       'name' => 'Admin',
       'email' => 'admin@admin.com',
       'password' => bcrypt('password'),
   ]);
   ```

3. **Configurar Permissões de Storage** (Linux/Mac):
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

## Estrutura de Arquivos Criados

### Models
- `app/Models/Product.php`
- `app/Models/Supplier.php`
- `app/Models/StockMovement.php`
- `app/Models/Sale.php`
- `app/Models/SaleItem.php`

### Controllers
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/ProductController.php`
- `app/Http/Controllers/SupplierController.php`
- `app/Http/Controllers/StockMovementController.php`
- `app/Http/Controllers/SaleController.php`
- `app/Http/Controllers/ReportController.php`

### Views
- Layout principal: `resources/views/layouts/app.blade.php`
- Dashboard: `resources/views/dashboard.blade.php`
- Produtos: `resources/views/products/`
- Fornecedores: `resources/views/suppliers/`
- Movimentações: `resources/views/stock-movements/`
- Vendas: `resources/views/sales/`
- Relatórios: `resources/views/reports/`

### Migrations
- `database/migrations/*_create_suppliers_table.php`
- `database/migrations/*_create_products_table.php`
- `database/migrations/*_create_stock_movements_table.php`
- `database/migrations/*_create_sales_table.php`
- `database/migrations/*_create_sale_items_table.php`

## Observações Importantes

1. **Autenticação**: O sistema está configurado para funcionar sem autenticação. Os campos `user_id` são opcionais e podem ser nulos.

2. **Código de Barras**: Se não informado no cadastro, será gerado automaticamente no formato `BC-00000001`.

3. **Validação de Estoque**: O sistema impede saídas/vendas quando o estoque é insuficiente.

4. **Relatórios**: Os relatórios em PDF podem ser acessados diretamente pela URL ou através do menu.

## Suporte

Em caso de dúvidas ou problemas:
1. Verifique os logs em `storage/logs/laravel.log`
2. Verifique se todas as dependências foram instaladas
3. Verifique as configurações do banco de dados

---

Sistema desenvolvido com Laravel 10 ❤️

