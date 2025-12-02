# Easy Sell - Sistema de Estoque / PDV WEB

Sistema completo de gestão de estoque e ponto de venda (PDV) desenvolvido com Laravel 10 e MySQL.

## 📋 Funcionalidades

### ✅ Produtos
- Cadastro completo de produtos
- Controle de estoque (quantidade, mínimo)
- Gestão de preços (custo e venda)
- Integração com código de barras
- Geração automática de código de barras
- Busca por nome, código de barras ou SKU
- Relatório de produtos

### ✅ Fornecedores
- Cadastro de fornecedores
- Vinculação com produtos
- Controle de documentos (CNPJ/CPF)
- Histórico de compras

### ✅ Entradas/Saídas de Estoque
- Registro de entradas (compras)
- Registro de saídas (vendas/perdas)
- Histórico completo de movimentações
- Filtros por data, produto e tipo
- Controle automático de estoque

### ✅ Histórico de Movimentações
- Visualização completa de todas as movimentações
- Filtros avançados
- Relatório em PDF

### ✅ Vendas Simples (PDV)
- Interface de PDV completa
- Busca por código de barras
- Cálculo automático de totais
- Aplicação de descontos
- Múltiplas formas de pagamento
- Atualização automática de estoque
- Geração de número de venda

### 🎯 Diferenciais

- **Integração com Código de Barras**: Busca rápida de produtos via código de barras no PDV
- **Geração de Código de Barras**: Geração automática e visualização de código de barras
- **Relatórios em PDF**: Geração de relatórios em PDF para vendas, estoque, movimentações e produtos
- **Dashboard Completo**: Visão geral com estatísticas e alertas de estoque baixo

## 🚀 Requisitos

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Extensões PHP: mbstring, xml, curl, gd, zip

## 📦 Instalação

### 1. Clone o repositório ou acesse o diretório do projeto

```bash
cd EASY_SELL
```

### 2. Instale as dependências (já instaladas)

```bash
composer install
```

### 3. Configure o arquivo .env

Copie o arquivo `.env.example` para `.env` (já feito) e configure as seguintes variáveis:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=easy_sell
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Crie o banco de dados

```sql
CREATE DATABASE easy_sell;
```

### 5. Execute as migrations

```bash
php artisan migrate
```

### 6. Gere a chave da aplicação (já gerada)

```bash
php artisan key:generate
```

### 7. Configure as permissões (se necessário)

```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 🗄️ Estrutura do Banco de Dados

O sistema cria automaticamente as seguintes tabelas:

- `suppliers` - Fornecedores
- `products` - Produtos
- `stock_movements` - Movimentações de estoque
- `sales` - Vendas
- `sale_items` - Itens das vendas
- `users` - Usuários do sistema

## 🎨 Uso do Sistema

### Dashboard

Acesse a página inicial para ver:
- Estatísticas gerais
- Produtos com estoque baixo
- Movimentações recentes
- Vendas recentes

### Produtos

1. **Cadastrar Produto**: Acesse "Produtos" > "Novo Produto"
2. **Buscar Produto**: Use a barra de busca na listagem
3. **Código de Barras**: Clique no botão "Código" para ver/baixar o código de barras
4. **Editar/Excluir**: Use os botões de ação na listagem

### Fornecedores

1. **Cadastrar**: Acesse "Fornecedores" > "Novo Fornecedor"
2. **Gerenciar**: Edite ou exclua fornecedores pela listagem

### Movimentações de Estoque

1. **Nova Entrada**: Adicione produtos ao estoque
2. **Nova Saída**: Remova produtos do estoque
3. **Filtrar**: Use os filtros para encontrar movimentações específicas

### PDV - Vendas

1. **Nova Venda**: Acesse "Vendas" > "Nova Venda"
2. **Buscar Produto**: Digite ou escaneie o código de barras
3. **Adicionar Itens**: Os produtos aparecem automaticamente na lista
4. **Aplicar Desconto**: Digite o valor do desconto
5. **Finalizar**: Escolha a forma de pagamento e finalize a venda

### Relatórios

Acesse o menu "Relatórios" para gerar PDFs de:
- Vendas (com filtros de data)
- Estoque (produtos e alertas)
- Movimentações (com filtros)
- Produtos (lista completa)

## 🔧 Configuração Adicional

### Código de Barras

O sistema utiliza a biblioteca `picqer/php-barcode-generator` para gerar códigos de barras. Os códigos são gerados automaticamente se não informados no cadastro.

### Relatórios PDF

O sistema utiliza `barryvdh/laravel-dompdf` para gerar relatórios em PDF.

### Autenticação

O sistema está configurado para trabalhar sem autenticação por padrão. Para adicionar autenticação:

1. Execute: `php artisan make:auth`
2. Configure as rotas protegidas no arquivo `routes/web.php`

## 📝 Rotas Principais

- `/` - Dashboard
- `/products` - Listagem de produtos
- `/suppliers` - Listagem de fornecedores
- `/stock-movements` - Movimentações de estoque
- `/sales` - Vendas
- `/reports/sales` - Relatório de vendas (PDF)
- `/reports/stock` - Relatório de estoque (PDF)
- `/reports/movements` - Relatório de movimentações (PDF)
- `/reports/products` - Relatório de produtos (PDF)

## 🐛 Troubleshooting

### Erro ao executar migrations

Certifique-se de que:
- O banco de dados foi criado
- As credenciais no `.env` estão corretas
- O usuário do MySQL tem permissões necessárias

### Erro ao gerar PDF

Verifique se as extensões PHP necessárias estão instaladas:
```bash
php -m | grep -i gd
php -m | grep -i mbstring
```

### Produto não encontrado no PDV

- Verifique se o produto tem código de barras cadastrado
- Verifique se o produto tem estoque disponível

## 📚 Tecnologias Utilizadas

- **Laravel 10** - Framework PHP
- **MySQL** - Banco de dados
- **Bootstrap 5** - Framework CSS
- **jQuery** - Biblioteca JavaScript
- **DomPDF** - Geração de PDFs
- **Picqer Barcode Generator** - Geração de códigos de barras

## 👨‍💻 Desenvolvimento

Para desenvolvimento local:

```bash
php artisan serve
```

Acesse: `http://localhost:8000`

## 📄 Licença

Este projeto foi desenvolvido como sistema de gestão de estoque/PDV.

## 🔄 Próximas Melhorias Sugeridas

- [ ] Sistema de autenticação completo
- [ ] Múltiplos usuários com permissões
- [ ] Impressão de cupom fiscal
- [ ] Relatórios gráficos
- [ ] Exportação para Excel
- [ ] Integração com leitor de código de barras físico
- [ ] App mobile

---

Desenvolvido com ❤️ usando Laravel
