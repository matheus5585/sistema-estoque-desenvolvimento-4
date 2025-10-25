# 📦 EstoqueHub - Sistema de Gerenciamento de Estoque

Um sistema completo de gerenciamento de estoque desenvolvido em **PHP puro, HTML, CSS, JavaScript e MySQL**.

## ✨ Funcionalidades

### 🔐 Autenticação e Segurança
- Login seguro com criptografia de senha (bcrypt)
- Controle de permissões (Admin e Usuário)
- Apenas administradores podem criar novos usuários
- Sessões seguras

### 📊 Dashboard
- Estatísticas em tempo real
- Produtos com estoque baixo
- Movimentações recentes
- Alertas de estoque

### 📦 Gestão de Produtos
- CRUD completo de produtos
- SKU único para cada produto
- Controle de quantidade (mínima e máxima)
- Preço de compra e venda
- Código de barras
- Filtros e busca avançada

### 🏷️ Categorias
- Criar, editar e deletar categorias
- Cores personalizadas para cada categoria
- Descrição detalhada

### 🚚 Fornecedores
- Cadastro completo de fornecedores
- Informações de contato
- Endereço e CNPJ
- Pessoa de contato

### 📊 Movimentações de Estoque
- Registrar entradas e saídas
- Tipos: Entrada, Saída, Ajuste, Devolução
- Histórico completo com data e usuário
- Atualização automática de quantidades

### 🚨 Alertas
- Alertas de estoque baixo
- Alertas de excesso de estoque
- Resolução de alertas
- Notificações em tempo real

### 👥 Gestão de Usuários
- Criar novos usuários (apenas admin)
- Editar dados de usuários
- Definir funções (Admin/Usuário)
- Ativar/desativar usuários

### 🎨 Interface
- Design responsivo e moderno
- Sidebar colapsável
- Compatível com desktop, tablet e mobile
- Temas com gradientes modernos
- Animações suaves

## 🚀 Instalação

### Pré-requisitos
- XAMPP (ou Apache + PHP 7.4+ + MySQL)
- Navegador moderno

### Passo 1: Preparar o Ambiente

1. **Copiar arquivos para XAMPP**
   - Extraia o arquivo ZIP
   - Copie a pasta `sistema_estoque` para `C:\xampp\htdocs\` (Windows) ou `/Applications/XAMPP/htdocs/` (Mac) ou `/opt/lampp/htdocs/` (Linux)

2. **Iniciar XAMPP**
   - Abra o XAMPP Control Panel
   - Inicie o Apache e MySQL

### Passo 2: Criar o Banco de Dados

1. **Acessar phpMyAdmin**
   - Abra o navegador e vá para `http://localhost/phpmyadmin`

2. **Criar banco de dados**
   - Clique em "Novo" no menu esquerdo
   - Digite o nome: `sistema_estoque`
   - Clique em "Criar"

3. **Importar SQL**
   - Selecione o banco `sistema_estoque`
   - Vá para a aba "Importar"
   - Clique em "Escolher arquivo"
   - Selecione o arquivo `database.sql` da pasta do projeto
   - Clique em "Importar"

### Passo 3: Acessar o Sistema

1. **Abrir no navegador**
   - Acesse: `http://localhost/sistema_estoque`

2. **Fazer login**
   - Email: `admin@estoque.com`
   - Senha: `admin123`

## 📁 Estrutura de Arquivos

```
sistema_estoque/
├── config.php              # Configurações e funções auxiliares
├── auth.php                # Verificação de autenticação
├── header.php              # Header com sidebar
├── footer.php              # Footer
├── login.php               # Página de login
├── dashboard.php           # Dashboard principal
├── produtos.php            # CRUD de produtos
├── categorias.php          # CRUD de categorias
├── fornecedores.php        # CRUD de fornecedores
├── movimentacoes.php       # Movimentações de estoque
├── alertas.php             # Alertas e notificações
├── usuarios.php            # Gestão de usuários (admin)
├── database.sql            # Script SQL para criar banco
├── css/
│   ├── style.css           # Estilos principais
│   ├── sidebar.css         # Estilos do sidebar
│   ├── forms.css           # Estilos de formulários
│   ├── tables.css          # Estilos de tabelas
│   └── modal.css           # Estilos de modais
├── js/
│   ├── main.js             # JavaScript principal
│   ├── sidebar.js          # Controle do sidebar
│   └── modal.js            # Controle de modais
└── README.md               # Este arquivo
```

## 🔧 Configuração

### Alterar Credenciais do Banco de Dados

Se você usar credenciais diferentes do padrão, edite o arquivo `config.php`:

```php
define('DB_HOST', 'localhost');  // Host do banco
define('DB_USER', 'root');       // Usuário MySQL
define('DB_PASS', '');           // Senha MySQL
define('DB_NAME', 'sistema_estoque');  // Nome do banco
```

## 📝 Guia de Uso

### Primeiro Acesso
1. Faça login com as credenciais padrão
2. Vá para "Usuários" para criar novos usuários
3. Crie categorias de produtos
4. Cadastre fornecedores
5. Comece a adicionar produtos

### Movimentações
1. Acesse "Movimentações"
2. Clique em "Nova Movimentação"
3. Selecione o produto, tipo e quantidade
4. O estoque será atualizado automaticamente

### Alertas
- O sistema cria alertas automaticamente quando:
  - Estoque fica abaixo do mínimo
  - Estoque ultrapassa o máximo
- Resolva alertas na página "Alertas"

## 🔐 Segurança

- Senhas criptografadas com bcrypt
- Proteção contra SQL Injection
- Validação de entrada de dados
- Verificação de permissões em todas as páginas
- Sessões seguras

## 🐛 Troubleshooting

### Erro de Conexão com Banco de Dados
- Verifique se MySQL está rodando
- Confirme as credenciais em `config.php`
- Verifique se o banco `sistema_estoque` existe

### Página em branco
- Ative o display de erros em `config.php`
- Verifique o arquivo `error.log` do Apache
- Confirme que PHP está instalado corretamente

### Problema com upload de arquivos
- Verifique as permissões da pasta `uploads`
- Aumente o `upload_max_filesize` em `php.ini`

## 📧 Suporte

Para dúvidas ou problemas, verifique:
1. Se todos os arquivos foram copiados corretamente
2. Se o banco de dados foi criado
3. Se Apache e MySQL estão rodando
4. As credenciais de login

## 📄 Licença

Este projeto é fornecido como está, para uso pessoal e comercial.

## 🎉 Desenvolvido com ❤️

EstoqueHub - Sistema de Gerenciamento de Estoque
Versão 1.0 - 2024

